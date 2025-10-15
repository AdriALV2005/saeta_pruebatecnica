<?php

function loadEnv($path) {
    if (!file_exists($path)) {
        die('Error: Archivo .env no encontrado');
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            $_ENV[$key] = $value;
            if (!defined($key)) {
                define($key, $value);
            }
        }
    }
}

$envPath = __DIR__ . '/../.env';
loadEnv($envPath);

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

date_default_timezone_set(APP_TIMEZONE);

define('DB_CONFIG', [
    'host' => DB_HOST,
    'port' => DB_PORT,
    'dbname' => DB_NAME,
    'user' => DB_USER,
    'password' => DB_PASSWORD
]);

define('JWT_CONFIG', [
    'secret' => JWT_SECRET,
    'expiration' => (int)JWT_EXPIRATION,
    'algorithm' => 'HS256'
]);

define('UPLOAD_CONFIG', [
    'max_size' => (int)UPLOAD_MAX_SIZE,
    'allowed_extensions' => explode(',', ALLOWED_EXTENSIONS),
    'storage_path' => __DIR__ . '/' . STORAGE_PATH
]);

define('CORS_ENABLED', true);
define('CORS_ORIGIN', '*'); 

define('HTTP_STATUS', [
    'OK' => 200,
    'CREATED' => 201,
    'BAD_REQUEST' => 400,
    'UNAUTHORIZED' => 401,
    'FORBIDDEN' => 403,
    'NOT_FOUND' => 404,
    'METHOD_NOT_ALLOWED' => 405,
    'UNPROCESSABLE_ENTITY' => 422,
    'INTERNAL_SERVER_ERROR' => 500
]);

$storagePath = UPLOAD_CONFIG['storage_path'];
if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
}

define('MIME_TYPES', [
    'pdf' => 'application/pdf',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
]);