<?php
/**
 * Base Controller
 */
class Controller {
    protected $view;
    protected $_settings;

    public function __construct() {
        $this->view = new View();
        global $_settings;
        $this->_settings = $_settings;
    }

    protected function render(string $template, array $data = []): void {
        $data['_settings'] = $this->_settings;
        $data['csrf_field'] = Security::csrfField();
        $this->view->render($template, $data);
    }

    protected function json(array $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void {
        header('Location: ' . base_url . ltrim($url, '/'));
        exit;
    }

    protected function requireAdmin(): void {
        Security::requireLogin('admin');
    }

    protected function requireMember(): void {
        Security::requireLogin('member');
    }

    protected function validateCsrf(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (!Security::validateToken($token)) {
            $this->json(['status' => 'error', 'msg' => 'Invalid security token. Please refresh the page.'], 403);
        }
    }

    protected function adminUser(): ?array {
        return $_SESSION['admin_user'] ?? null;
    }

    protected function memberUser(): ?array {
        return $_SESSION['member_user'] ?? null;
    }

    protected function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
