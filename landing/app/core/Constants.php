<?php

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$appRoot = preg_replace('#/landing/public$#', '', $scriptDir);
$basePath = rtrim($scriptDir, '/');
$rootPath = rtrim($appRoot, '/');

define('BASEURL', $scheme . '://' . $host . ($basePath === '' ? '' : $basePath));
define('ALUMNI_URL', 'http://localhost:8002');
define('ADMIN_URL', $scheme . '://' . $host . $rootPath . '/admin/public');
