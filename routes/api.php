<?php
/**
 * Router principal de la API
 */

class ApiRouter {
    private $db;
    private $authController;
    private $documentController;
    
    public function __construct($database) {
        $this->db = $database;
        $this->authController = new AuthController($database);
        $this->documentController = new DocumentController($database);
    }
    
    public function handleRequest($method, $path) {
        // Eliminar barras iniciales y finales
        $path = trim($path, '/');
        $pathSegments = explode('/', $path);
        
        // Rutas públicas (sin autenticación)
        if ($pathSegments[0] === 'login') {
            $this->authController->login();
            return;
        }

        if ($pathSegments[0] === 'register') {
            $this->authController->register();
            return;
        }
        
        // Rutas protegidas
        $middleware = new AuthMiddleware($this->db);
        $middleware->verifyToken();
        
        switch ($pathSegments[0]) {
            case 'documentos':
                $this->handleDocumentRoutes($method, $pathSegments);
                break;
                
            case 'verify-token':
                $this->authController->verifyToken();
                break;
                
            default:
                Response::notFound('Ruta no encontrada');
                break;
        }
    }
    
    private function handleDocumentRoutes($method, $pathSegments) {
        switch ($method) {
            case 'GET':
                if (count($pathSegments) === 1) {
                    // GET /documentos - Listar todos los documentos
                    $this->documentController->getAll();
                } elseif (count($pathSegments) === 3 && $pathSegments[2] === 'download') {
                    // GET /documentos/{id}/download - Descargar documento
                    $id = (int)$pathSegments[1];
                    $this->documentController->download($id);
                } else {
                    // GET /documentos/{id} - Obtener documento específico
                    $id = (int)$pathSegments[1];
                    $this->documentController->getById($id);
                }
                break;
                
            case 'POST':
                if (count($pathSegments) === 1) {
                    // POST /documentos - Subir documento
                    $this->documentController->upload();
                } else {
                    Response::notFound('Ruta no encontrada');
                }
                break;
                
            case 'DELETE':
                if (count($pathSegments) === 2) {
                    // DELETE /documentos/{id} - Eliminar documento
                    $id = (int)$pathSegments[1];
                    $this->documentController->delete($id);
                } else {
                    Response::notFound('Ruta no encontrada');
                }
                break;
            case 'PUT':
                if (count($pathSegments) === 2) {
                        // PUT /documentos/{id} - Actualizar documento
                    $id = (int)$pathSegments[1];
                    $this->documentController->update($id);
                } else {
                    Response::notFound('Ruta no encontrada');
                }
                break;
                
            default:
                Response::methodNotAllowed();
                break;
        }
    }
}