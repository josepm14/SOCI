<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function view(string $viewPath, array $data = [], ?string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = APP_PATH . '/views/' . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vista no encontrada: {$viewPath}");
        }

        if ($layout === null) {
            require $viewFile;
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require APP_PATH . '/views/layouts/' . $layout . '.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function json(array $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message
        ];
    }

    protected function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * Retorna el usuario autenticado en la sesión activa
     */
    protected function currentUser(): array
    {
        return $_SESSION['user'] ?? [];
    }

    /**
     * Renderiza una vista inyectando automáticamente $user y $flash para el layout maestro
     */
    protected function render(string $viewPath, array $data = [], ?string $layout = 'main'): void
    {
        if (!isset($data['user'])) {
            $data['user'] = $this->currentUser();
        }
        if (!isset($data['flash'])) {
            $data['flash'] = $this->getFlash();
        }
        $this->view($viewPath, $data, $layout);
    }
}
