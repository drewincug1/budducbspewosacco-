<?php
/**
 * Database - PDO Singleton Connection
 * All queries MUST use stored procedures via CALL statement
 */
class Database {
    private static $instance = null;
    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_SERVER . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // enforce real prepared statements
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4, time_zone='+03:00'",
            ];
            self::$instance = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        }
        return self::$instance;
    }
}
