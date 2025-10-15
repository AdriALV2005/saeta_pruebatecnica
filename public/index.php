<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/JWT.php';
require_once __DIR__ . '/../helpers/Validator.php';

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Document.php';

require_once __DIR__ . '/../middlewares/AuthMiddleware.php';

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/DocumentController.php';

require_once __DIR__ . '/../routes/api.php';

if (CORS_ENABLED) {
    header('Access-Control-Allow-Origin: ' . CORS_ORIGIN);
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Max-Age: 86400');
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();
    
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace('/public', '', $path);
    
    $router = new ApiRouter($db);
    $router->handleRequest($method, $path);
    
} catch (Exception $e) {
    Response::error('Error interno del servidor: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
}