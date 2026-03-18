<?php
/**
 * Public Front Controller
 * Buddu CBS PEWOSA Sacco Limited
 */
require_once __DIR__ . '/config.php';
require_once base_app . 'core/Router.php';
Router::dispatch(false);