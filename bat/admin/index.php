<?php
/**
 * Admin Front Controller
 * Buddu CBS PEWOSA Sacco Limited
 */
error_log("Legacy Admin entry point reached: " . $_SERVER['REQUEST_URI']);
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once base_app . 'core/Router.php';
Router::dispatch(true);
