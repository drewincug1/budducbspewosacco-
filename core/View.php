<?php
/**
 * View Renderer
 */
class View {
    public function render(string $template, array $data = []): void {
        // Extract data into local variables for the view
        extract($data);
        $templateFile = base_app . 'app/views/' . $template . '.php';
        if (!file_exists($templateFile)) {
            http_response_code(404);
            include base_app . 'app/views/errors/404.php';
            return;
        }
        include $templateFile;
    }

    public function partial(string $template, array $data = []): void {
        extract($data);
        $file = base_app . 'app/views/' . $template . '.php';
        if (file_exists($file)) include $file;
    }
}
