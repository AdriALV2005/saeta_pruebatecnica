<?php
/**
 * Punto de entrada principal de la API RESTful
 * Maneja el enrutamiento y la inicialización de la aplicación
 */

// Incluir configuración
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Incluir helpers
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/JWT.php';
require_once __DIR__ . '/../helpers/Validator.php';

// Incluir modelos
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Document.php';

// Incluir middlewares
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';

// Incluir controladores
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/DocumentController.php';

// Incluir rutas
require_once __DIR__ . '/../routes/api.php';

// Configurar headers CORS
if (CORS_ENABLED) {
    header('Access-Control-Allow-Origin: ' . CORS_ORIGIN);
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Max-Age: 86400');
}

// Manejar solicitudes OPTIONS para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Configurar headers de respuesta
header('Content-Type: application/json; charset=utf-8');

try {
    // Inicializar la base de datos
    $db = new Database();
    
    // Obtener método y ruta
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace('/public', '', $path);
    
    // Enrutamiento
    $router = new ApiRouter($db);
    $router->handleRequest($method, $path);
    
} catch (Exception $e) {
    Response::error('Error interno del servidor: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
}