<?php
/**
 * Security Helper
 * CSRF, input sanitization, rate limiting, session security
 */
class Security {

    // ---- CSRF ----
    public static function generateToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateToken(string $token): bool {
        if (empty($_SESSION['csrf_token'])) return false;
        $valid = hash_equals($_SESSION['csrf_token'], $token);
        if ($valid) {
            // Regenerate token after use
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $valid;
    }

    public static function csrfField(): string {
        return '<input type="hidden" name="csrf_token" value="' . self::generateToken() . '">';
    }

    // ---- Input Sanitization ----
    public static function clean(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    public static function cleanInt($value): int {
        return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function cleanFloat($value): float {
        return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public static function cleanEmail(string $email): string {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }

    public static function cleanPost(string $key, string $default = ''): string {
        return self::clean($_POST[$key] ?? $default);
    }

    public static function cleanGet(string $key, string $default = ''): string {
        return self::clean($_GET[$key] ?? $default);
    }

    // ---- Password ----
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    // ---- Rate Limiting (session-based) ----
    public static function checkRateLimit(string $key, int $maxAttempts = 5, int $windowSeconds = 900): bool {
        $now = time();
        if (!isset($_SESSION['rate_limit'][$key])) {
            $_SESSION['rate_limit'][$key] = ['attempts' => 0, 'window_start' => $now];
        }
        $rl = &$_SESSION['rate_limit'][$key];
        if ($now - $rl['window_start'] > $windowSeconds) {
            $rl = ['attempts' => 0, 'window_start' => $now];
        }
        return $rl['attempts'] < $maxAttempts;
    }

    public static function incrementRateLimit(string $key): void {
        $_SESSION['rate_limit'][$key]['attempts'] = ($_SESSION['rate_limit'][$key]['attempts'] ?? 0) + 1;
    }

    public static function getRemainingAttempts(string $key, int $maxAttempts = 5): int {
        $attempts = $_SESSION['rate_limit'][$key]['attempts'] ?? 0;
        return max(0, $maxAttempts - $attempts);
    }

    // ---- Session ----
    public static function requireLogin(string $type = 'admin'): void {
        if ($type === 'admin') {
            if (empty($_SESSION['admin_logged_in'])) {
                header('Location: ' . base_url . 'admin/?page=login');
                exit;
            }
        } else {
            if (empty($_SESSION['member_logged_in'])) {
                header('Location: ' . base_url . '?p=login');
                exit;
            }
        }
    }

    public static function getIP(): string {
        return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // ---- XSS output escaping ----
    public static function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
