<?php
// -- Configuration --
if(!defined('base_url'))    define('base_url', 'http://localhost/budducbspewosacco/');
if(!defined('base_app'))    define('base_app', str_replace('\\','/',__DIR__).'/');
if(!defined('DB_SERVER'))   define('DB_SERVER',   'localhost');
if(!defined('DB_USERNAME')) define('DB_USERNAME', 'root');
if(!defined('DB_PASSWORD')) define('DB_PASSWORD', '');
if(!defined('DB_NAME'))     define('DB_NAME',     'bcps');
if(!defined('DB_CHARSET'))  define('DB_CHARSET',  'utf8mb4');

// Timezone
date_default_timezone_set('Africa/Nairobi');
ini_set('date.timezone', 'Africa/Nairobi');

// App paths
if(!defined('CORE_PATH'))  define('CORE_PATH',  base_app.'core/');
if(!defined('APP_PATH'))   define('APP_PATH',   base_app.'app/');
if(!defined('VIEW_PATH'))  define('VIEW_PATH',  base_app.'app/views/');