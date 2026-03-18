<?php
/**
 * Router - Front Controller
 * Maps URL params to Controller/Action pairs
 * Whitelist-only routing — no dynamic includes from user input
 */
class Router {

    // Public routes: ?p=<key>
    private static array $publicRoutes = [
        ''         => ['HomeController', 'index'],
        'home'     => ['HomeController', 'index'],
        'about'    => ['HomeController', 'about'],
        'services' => ['HomeController', 'services'],
        'events'   => ['HomeController', 'events'],
        'event'    => ['HomeController', 'viewEvent'],
        'blog'     => ['HomeController', 'blog'],
        'post'     => ['HomeController', 'viewPost'],
        'contact'  => ['HomeController', 'contact'],
        'search'   => ['HomeController', 'search'],
        'offices'    => ['HomeController', 'offices'],
        'savings'    => ['HomeController', 'savings'],
        'loans'      => ['HomeController', 'loans'],
        'literacy'   => ['HomeController', 'literacy'],
        'school_pay' => ['HomeController', 'schoolPay'],
        'mobile'     => ['HomeController', 'mobileBanking'],
        'login'      => ['AuthController', 'showLogin'],
        'register' => ['AuthController', 'showRegister'],
        'logout'   => ['AuthController', 'logout'],
        'apply'    => ['HomeController', 'loanCalculator'],
        'shares'   => ['HomeController', 'shares'],
    ];

    // AJAX / POST endpoints: ?action=<key>
    private static array $ajaxRoutes = [
        'login'              => ['AuthController', 'login'],
        'login_member'       => ['AuthController', 'loginMember'],
        'register'           => ['AuthController', 'register'],
        'contact'            => ['HomeController', 'submitContact'],
        'chatbot_ask'        => ['ChatbotController', 'ask'],
        'rsvp'               => ['HomeController', 'submitRSVP'],
    ];

    // Admin routes: ?page=<key>
    private static array $adminRoutes = [
        ''             => ['AdminController', 'dashboard'],
        'home'         => ['AdminController', 'dashboard'],
        'dashboard'    => ['AdminController', 'dashboard'],
        'members'      => ['AdminController', 'members'],
        'member_form'  => ['AdminController', 'memberForm'],
        'loans'        => ['AdminController', 'loans'],
        'savings'      => ['AdminController', 'savings'],
        'events'       => ['AdminController', 'events'],
        'blogs'        => ['AdminController', 'blogs'],
        'notices'      => ['AdminController', 'notices'],
        'appointments' => ['AdminController', 'appointments'],
        'settings'     => ['AdminController', 'settings'],
        'admins'       => ['AdminController', 'admins'],
        'chatbot_faqs' => ['ChatbotController', 'adminFaqs'],
        'chatbot_suggestions' => ['ChatbotController', 'adminSuggestions'],
        'profile'      => ['AdminController', 'profile'],
        'products'     => ['AdminController', 'products'],
        'language'     => ['AdminController', 'language'],
        'exports'      => ['AdminController', 'exports'],
        'download_export' => ['AdminController', 'downloadExport'],
    ];

    // Admin AJAX endpoints: ?admin_action=<key>
    private static array $adminAjaxRoutes = [
        'save_member'         => ['AdminController', 'saveMember'],
        'delete_member'       => ['AdminController', 'deleteMember'],
        'save_event'          => ['AdminController', 'saveEvent'],
        'delete_event'        => ['AdminController', 'deleteEvent'],
        'save_blog'           => ['AdminController', 'saveBlog'],
        'delete_blog'         => ['AdminController', 'deleteBlog'],
        'save_notice'         => ['AdminController', 'saveNotice'],
        'delete_notice'       => ['AdminController', 'deleteNotice'],
        'approve_loan'        => ['AdminController', 'approveLoan'],
        'reject_loan'         => ['AdminController', 'rejectLoan'],
        'record_deposit'      => ['AdminController', 'recordDeposit'],
        'record_withdrawal'   => ['AdminController', 'recordWithdrawal'],
        'record_repayment'    => ['AdminController', 'recordRepayment'],
        'update_appointment'  => ['AdminController', 'updateAppointment'],
        'save_settings'       => ['AdminController', 'saveSettings'],
        'save_product'        => ['AdminController', 'saveProduct'],
        'delete_product'      => ['AdminController', 'deleteProduct'],
        'save_language'       => ['AdminController', 'saveLanguage'],
        'save_admin'          => ['AdminController', 'saveAdmin'],
        'delete_admin'        => ['AdminController', 'deleteAdmin'],
        'save_faq'            => ['ChatbotController', 'saveFaq'],
        'delete_faq'          => ['ChatbotController', 'deleteFaq'],
        'promote_suggestion'  => ['ChatbotController', 'promoteSuggestion'],
        'dismiss_suggestion'  => ['ChatbotController', 'dismissSuggestion'],
        'admin_logout'        => ['AuthController', 'adminLogout'],
    ];

    public static function dispatch(bool $isAdmin = false): void {
        if ($isAdmin) {
            self::dispatchAdmin();
        } else {
            self::dispatchPublic();
        }
    }

    private static function dispatchPublic(): void {
        // AJAX action
        if (isset($_GET['action'])) {
            $action = strtolower($_GET['action']);
            if (isset(self::$ajaxRoutes[$action])) {
                [$class, $method] = self::$ajaxRoutes[$action];
                self::invoke($class, $method);
                return;
            }
            http_response_code(404);
            echo json_encode(['status' => 'error', 'msg' => 'Unknown action']);
            return;
        }

        $page = strtolower($_GET['p'] ?? '');
        if (isset(self::$publicRoutes[$page])) {
            [$class, $method] = self::$publicRoutes[$page];
            self::invoke($class, $method);
        } else {
            http_response_code(404);
            include base_app . 'app/views/errors/404.php';
        }
    }

    private static function dispatchAdmin(): void {
        // Admin AJAX
        if (isset($_GET['admin_action'])) {
            $action = strtolower($_GET['admin_action']);
            if (isset(self::$adminAjaxRoutes[$action])) {
                [$class, $method] = self::$adminAjaxRoutes[$action];
                self::invoke($class, $method);
                return;
            }
            http_response_code(404);
            echo json_encode(['status' => 'error', 'msg' => 'Unknown action']);
            return;
        }

        $page = strtolower($_GET['page'] ?? '');
        // Login page doesn't require auth
        if ($page === 'login') {
            self::invoke('AuthController', 'showAdminLogin');
            return;
        }
        if ($page === 'do_login') {
            self::invoke('AuthController', 'adminLogin');
            return;
        }

        // All other admin pages require auth
        Security::requireLogin('admin');

        if (isset(self::$adminRoutes[$page])) {
            [$class, $method] = self::$adminRoutes[$page];
            self::invoke($class, $method);
        } else {
            http_response_code(404);
            include base_app . 'app/views/errors/404.php';
        }
    }

    private static function invoke(string $class, string $method): void {
        $file = base_app . 'app/controllers/' . $class . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            die("Controller {$class} not found.");
        }
        require_once $file;
        $controller = new $class();
        if (!method_exists($controller, $method)) {
            http_response_code(500);
            die("Method {$method} not found in {$class}.");
        }
        $controller->$method();
    }
}
