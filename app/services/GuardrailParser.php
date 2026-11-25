<?php
declare(strict_types=1);

namespace App\Services;

/**
 * GuardrailParser (UI-03: Guardrail IA) — Sprint 3 (T3.2)
 * Validador determinista de esquemas JSON, filtro antialucinación contra MySQL CNOF,
 * validador matemático de horas/créditos (HU-08 RN-04) y validador cronológico de sesiones (HU-09 RN-01).
 */
class GuardrailParser
{
    /**
     * Valida integralmente la estructura, fidelidad CNOF (antialucinación) y cuadre de horas/créditos de un Sílabo (HU-08).
     *
     * @param array $silaboData JSON decodificado del sílabo generado o editado
     * @param array $unitContext Datos oficiales de Unidades_Didacticas desde MySQL
     * @param array $officialIndicators Lista de Indicadores_Logro oficiales desde MySQL para la unidad
     * @return array ['valid' => bool, 'errors' => string[], 'hallucination_detected' => bool, 'hours_mismatch' => bool]
     */
    public static function validateSilabo(array $silaboData, array $unitContext, array $officialIndicators): array
    {
        $errors = [];
        $hallucinationDetected = false;
        $hoursMismatch = false;

        // 1. Validar apartados obligatorios institucionales IESTP "Todas las Artes" (HU-08 Escenario 1)
        $requiredKeys = [
            'sumilla',
            'capacidad',
            'competencias_transversales',
            'indicadores',
            'programacion_semanal',
            'evaluacion'
        ];

        foreach ($requiredKeys as $key) {
            if (!isset($silaboData[$key]) || (is_string($silaboData[$key]) && trim($silaboData[$key]) === '') || (is_array($silaboData[$key]) && empty($silaboData[$key]))) {
                $errors[] = "Falta el apartado obligatorio del formato institucional IESTP: '{$key}'.";
            }
        }

        // 2. Validar RN-01 (Inmutabilidad del CNOF): Unidad de Competencia, Créditos y Total de Horas
        if (isset($silaboData['creditos_oficiales']) && (int)$silaboData['creditos_oficiales'] !== (int)$unitContext['creditos']) {
            $errors[] = 'RN-01 Violación de inmutabilidad CNOF: Los créditos oficiales no pueden ser alterados.';
        }
        if (isset($silaboData['horas_oficiales']) && (int)$silaboData['horas_oficiales'] !== (int)$unitContext['horas']) {
            $errors[] = 'RN-01 Violación de inmutabilidad CNOF: El total de horas oficiales no puede ser alterado.';
        }

        // 3. Filtro Antialucinación (HU-08 Escenario 3): Verificar que todos los indicadores existan en MySQL CNOF
        $validDescriptions = [];
        $validCodes = [];
        foreach ($officialIndicators as $ind) {
            $validDescriptions[] = mb_strtolower(trim((string)$ind['descripcion']), 'UTF-8');
            $validCodes[] = mb_strtoupper(trim((string)$ind['codigo_indicador']), 'UTF-8');
        }

        if (!empty($silaboData['indicadores']) && is_array($silaboData['indicadores'])) {
            foreach ($silaboData['indicadores'] as $item) {
                $code = mb_strtoupper(trim((string)($item['codigo'] ?? $item['codigo_indicador'] ?? '')), 'UTF-8');
                $desc = mb_strtolower(trim((string)($item['descripcion'] ?? '')), 'UTF-8');

                $codeOk = in_array($code, $validCodes, true);
                $descOk = in_array($desc, $validDescriptions, true);

                if (!$codeOk || !$descOk) {
                    $hallucinationDetected = true;
                    $errors[] = 'Reintentando prompt por alucinación detectada.';
                    break;
                }
            }
        }

        // Verificar también los indicadores referenciados en la programación de las 18 semanas (16 lectivas + 2 EFSRT)
        if (!$hallucinationDetected && !empty($silaboData['programacion_semanal']) && is_array($silaboData['programacion_semanal'])) {
            if (count($silaboData['programacion_semanal']) !== 18) {
                $errors[] = 'La programación semanal debe contener exactamente 18 semanas (16 semanas lectivas + 2 semanas de EFSRT).';
            }

            foreach ($silaboData['programacion_semanal'] as $sem) {
                $indCode = mb_strtoupper(trim((string)($sem['codigo_indicador'] ?? '')), 'UTF-8');
                if ($indCode !== '' && $indCode !== 'EFSRT' && !in_array($indCode, $validCodes, true)) {
                    $hallucinationDetected = true;
                    $errors[] = 'Reintentando prompt por alucinación detectada.';
                    break;
                }
            }
        }

        // 4. Validación Matemática de Horas y Créditos (HU-08 RN-04 / UI-03: promedio_horas)
        $expectedTotalHours = (int)($unitContext['horas'] ?? 90);
        $expectedTeoricas = (int)($unitContext['horas_teoricas'] ?? 36);
        $expectedPracticas = (int)($unitContext['horas_practicas'] ?? 54);

        $sumTeoricas = 0;
        $sumPracticas = 0;

        if (!empty($silaboData['programacion_semanal']) && is_array($silaboData['programacion_semanal'])) {
            foreach ($silaboData['programacion_semanal'] as $sem) {
                $semanaNum = (int)($sem['semana'] ?? 0);
                // Las 16 semanas lectivas concentran las horas teóricas y prácticas del curso
                if ($semanaNum >= 1 && $semanaNum <= 16) {
                    $sumTeoricas += (int)($sem['horas_teoricas'] ?? 0);
                    $sumPracticas += (int)($sem['horas_practicas'] ?? 0);
                }
            }
        } elseif (isset($silaboData['horas_teoricas_programadas'], $silaboData['horas_practicas_programadas'])) {
            $sumTeoricas = (int)$silaboData['horas_teoricas_programadas'];
            $sumPracticas = (int)$silaboData['horas_practicas_programadas'];
        } else {
            $sumTeoricas = $expectedTeoricas;
            $sumPracticas = $expectedPracticas;
        }

        $totalProgrammed = $sumTeoricas + $sumPracticas;
        if ($totalProgrammed !== $expectedTotalHours || $sumTeoricas !== $expectedTeoricas || $sumPracticas !== $expectedPracticas) {
            $hoursMismatch = true;
            $errors[] = 'Los créditos no coinciden con las horas programadas.';
        }

        // 5. Validar matriz de evaluación institucional (EP, ET, EF, PC = 100%)
        if (!empty($silaboData['evaluacion']) && is_array($silaboData['evaluacion'])) {
            $ep = (int)($silaboData['evaluacion']['EP'] ?? 0);
            $et = (int)($silaboData['evaluacion']['ET'] ?? 0);
            $ef = (int)($silaboData['evaluacion']['EF'] ?? 0);
            $pc = (int)($silaboData['evaluacion']['PC'] ?? 0);
            if (($ep + $et + $ef + $pc) !== 100) {
                $errors[] = 'La ponderación de la Matriz de Evaluación (EP + ET + EF + PC) debe sumar exactamente 100%.';
            }
        }

        return [
            'valid'                  => empty($errors),
            'errors'                 => array_values(array_unique($errors)),
            'hallucination_detected' => $hallucinationDetected,
            'hours_mismatch'         => $hoursMismatch,
            'sum_teoricas'           => $sumTeoricas,
            'sum_practicas'          => $sumPracticas,
            'total_programmed'       => $totalProgrammed,
            'expected_hours'         => $expectedTotalHours,
        ];
    }

    /**
     * Valida la secuencia pedagógica, alineamiento de evaluación y consistencia cronológica de una Sesión (HU-09).
     *
     * @param array $sesionData JSON decodificado de la sesión generada o editada
     * @param int $expectedDurationMinutos Duración total configurada (ej. 180 min)
     * @param array $officialIndicator Indicador de logro heredado del sílabo aprobado
     * @return array ['valid' => bool, 'errors' => string[], 'time_mismatch' => bool, 'total_minutos' => int]
     */
    public static function validateSesion(array $sesionData, int $expectedDurationMinutos, array $officialIndicator): array
    {
        $errors = [];
        $timeMismatch = false;

        // 1. Escenario 1: Secuencia Pedagógica Estricta (Inicio, Desarrollo, Cierre)
        $momentos = $sesionData['momentos'] ?? [];
        if (empty($momentos['inicio']) || empty($momentos['desarrollo']) || empty($momentos['cierre'])) {
            $errors[] = 'La sesión debe contener obligatoriamente los 3 momentos pedagógicos: Inicio, Desarrollo y Cierre.';
        } else {
            // Subbloques de Inicio
            foreach (['motivacion', 'saberes_previos', 'conflicto_cognitivo'] as $sub) {
                if (empty(trim((string)($momentos['inicio'][$sub] ?? '')))) {
                    $errors[] = "El momento de INICIO requiere completar el bloque '{$sub}'.";
                }
            }
            // Subbloques de Desarrollo
            foreach (['construccion', 'aplicacion'] as $sub) {
                if (empty(trim((string)($momentos['desarrollo'][$sub] ?? '')))) {
                    $errors[] = "El momento de DESARROLLO requiere completar el bloque '{$sub}'.";
                }
            }
            // Subbloques de Cierre
            foreach (['reflexion', 'evaluacion', 'retroalimentacion'] as $sub) {
                if (empty(trim((string)($momentos['cierre'][$sub] ?? '')))) {
                    $errors[] = "El momento de CIERRE requiere completar el bloque '{$sub}'.";
                }
            }
        }

        // 2. Escenario 3 y RN-01: Consistencia Cronológica (Inicio + Desarrollo + Cierre == Duración Total)
        $minInicio = (int)($momentos['inicio']['minutos'] ?? 0);
        $minDesarrollo = (int)($momentos['desarrollo']['minutos'] ?? 0);
        $minCierre = (int)($momentos['cierre']['minutos'] ?? 0);
        $totalMinutos = $minInicio + $minDesarrollo + $minCierre;

        if ($totalMinutos !== $expectedDurationMinutos || $minInicio <= 0 || $minDesarrollo <= 0 || $minCierre <= 0) {
            $timeMismatch = true;
            $errors[] = 'Descuadre de tiempos pedagógicos.';
        }

        // 3. Escenario 4: Alineamiento de Evaluación con el Indicador de Logro oficial
        $eval = $sesionData['evaluacion_aprendizaje'] ?? [];
        if (empty($eval['criterio']) || empty($eval['tecnica']) || empty($eval['instrumento'])) {
            $errors[] = 'El apartado de Evaluación de los Aprendizajes debe especificar Criterio, Técnica e Instrumento alineados al Indicador de Logro.';
        }
        $puntaje = (int)($eval['puntaje'] ?? 20);
        if ($puntaje !== 20) {
            $errors[] = 'El puntaje de la Evaluación en la Sesión de Aprendizaje debe estar en escala vigesimal (20 pts).';
        }

        // Verificar que el indicador de logro heredado no haya sido suplantado
        $expectedIndDesc = trim((string)($officialIndicator['descripcion'] ?? ''));
        $currentIndDesc = trim((string)($sesionData['indicador_logro'] ?? ''));
        if ($expectedIndDesc !== '' && $currentIndDesc !== '' && mb_strtolower($expectedIndDesc, 'UTF-8') !== mb_strtolower($currentIndDesc, 'UTF-8')) {
            $errors[] = 'El Indicador de Logro de la sesión no coincide con el Indicador oficial heredado del Sílabo aprobado (RN-02).';
        }

        return [
            'valid'            => empty($errors),
            'errors'           => array_values(array_unique($errors)),
            'time_mismatch'    => $timeMismatch,
            'min_inicio'       => $minInicio,
            'min_desarrollo'   => $minDesarrollo,
            'min_cierre'       => $minCierre,
            'total_minutos'    => $totalMinutos,
            'expected_minutos' => $expectedDurationMinutos,
        ];
    }

    /**
     * Valida un Instrumento de Evaluación (Lista de Cotejo o Rúbrica Analítica) en escala vigesimal de 20 puntos (HU-10).
     *
     * @param array $instrumentoData JSON decodificado del instrumento generado o editado
     * @param array $sesionPadre Datos de la Sesión de Aprendizaje vinculada (HU-10 Escenario 1 y RN-02)
     * @return array ['valid' => bool, 'errors' => string[], 'score_mismatch' => bool, 'total_puntaje' => int]
     */
    public static function validateInstrumento(array $instrumentoData, array $sesionPadre = []): array
    {
        $errors = [];
        $scoreMismatch = false;

        $subtipo = (string)($instrumentoData['subtipo_instrumento'] ?? 'Lista_Cotejo');
        if (!in_array($subtipo, ['Lista_Cotejo', 'Rubrica_Analitica'], true)) {
            $errors[] = 'El tipo de instrumento debe ser "Lista_Cotejo" o "Rubrica_Analitica" (HU-10 Escenario 2).';
        }

        $criterios = $instrumentoData['criterios'] ?? [];
        if (empty($criterios) || !is_array($criterios)) {
            $errors[] = 'El instrumento de evaluación debe contener criterios de desempeño alineados a la sesión.';
        }

        $sumaPuntaje = 0;
        foreach ($criterios as $idx => $crit) {
            $num = $idx + 1;
            $desc = trim((string)($crit['criterio'] ?? ''));
            $pts = (int)($crit['puntaje_maximo'] ?? 0);

            if ($desc === '') {
                $errors[] = "El criterio N.° {$num} no puede tener descripción vacía.";
            }
            if ($pts <= 0) {
                $errors[] = "El criterio N.° {$num} debe tener un puntaje máximo mayor a 0.";
            }
            if ($subtipo === 'Rubrica_Analitica') {
                $niveles = $crit['niveles'] ?? [];
                if (empty($niveles['inicio']) || empty($niveles['proceso']) || empty($niveles['logrado'])) {
                    $errors[] = "El criterio N.° {$num} de la Rúbrica Analítica requiere descriptores para los niveles Inicio, Proceso y Logrado.";
                }
            }
            $sumaPuntaje += $pts;
        }

        // HU-10 Escenario 4 y RN-01: Sistema Vigesimal Obligatorio (20 puntos exactos)
        if ($sumaPuntaje !== 20) {
            $scoreMismatch = true;
            $errors[] = 'El instrumento de evaluación debe totalizar 20 puntos.';
        }

        // HU-10 Escenario 1 y RN-02: Alineamiento constructivo con el Indicador de Logro de la Sesión
        if (!empty($sesionPadre['indicador_logro'])) {
            $expectedInd = trim((string)$sesionPadre['indicador_logro']);
            $currentInd = trim((string)($instrumentoData['indicador_logro'] ?? ''));
            if ($expectedInd !== '' && $currentInd !== '' && mb_strtolower($expectedInd, 'UTF-8') !== mb_strtolower($currentInd, 'UTF-8')) {
                $errors[] = 'RN-02 Violación Antialucinación: El indicador de logro del instrumento no coincide con el de la Sesión de Aprendizaje vinculada.';
            }
        }

        return [
            'valid'          => empty($errors),
            'errors'         => array_values(array_unique($errors)),
            'score_mismatch' => $scoreMismatch,
            'total_puntaje'  => $sumaPuntaje,
            'expected_score' => 20,
        ];
    }
}
