<?php
// Configuration settings

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'erp_crm_db');

define('APPROOT', dirname(dirname(dirname(__FILE__))));
// Dynamic URLROOT
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('URLROOT', $protocol . "://" . $host);
define('SITENAME', 'Arterion ERP');

// Default Dark Theme Settings
define('THEME', 'dark');
