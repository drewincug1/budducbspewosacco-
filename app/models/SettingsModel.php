<?php
/**
 * SettingsModel
 * Wraps system settings - used globally by all views
 */
class SettingsModel extends Model {

    private ?array $data = null;

    public function __construct() {
        parent::__construct();
        $this->data = $this->callSPRow('sp_get_system_settings');
    }

    public function info(string $key): string {
        return $this->data[$key] ?? '';
    }

    public function all(): array {
        return $this->data ?? [];
    }

    public function save(array $params): bool {
        return $this->callSPExec('sp_update_system_settings', $params);
    }

    // Flash messages
    public function set_flashdata(string $key, string $value): void {
        $_SESSION['flash'][$key] = $value;
    }

    public function chk_flashdata(string $key): bool {
        return !empty($_SESSION['flash'][$key]);
    }

    public function flashdata(string $key): string {
        $val = $_SESSION['flash'][$key] ?? '';
        unset($_SESSION['flash'][$key]);
        return $val;
    }

    // Session user data
    public function set_userdata(string $key, $value): void {
        $_SESSION['userdata'][$key] = $value;
    }

    public function userdata(string $key): mixed {
        return $_SESSION['userdata'][$key] ?? null;
    }

    public function sess_des(): bool {
        session_unset();
        session_destroy();
        return true;
    }
}
