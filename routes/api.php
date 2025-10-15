<?php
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
        $path = trim($path, '/');
        $pathSegments = explode('/', $path);
        
        if ($pathSegments[0] === 'login') {
            $this->authController->login();
            return;
        }

        if ($pathSegments[0] === 'register') {
            $this->authController->register();
            return;
        }
        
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
                    $this->documentController->getAll();
                } elseif (count($pathSegments) === 3 && $pathSegments[2] === 'download') {
                    $id = (int)$pathSegments[1];
                    $this->documentController->download($id);
                } else {
                    $id = (int)$pathSegments[1];
                    $this->documentController->getById($id);
                }
                break;
                
            case 'POST':
                if (count($pathSegments) === 1) {
                    $this->documentController->upload();
                } else {
                    Response::notFound('Ruta no encontrada');
                }
                break;
                
            case 'DELETE':
                if (count($pathSegments) === 2) {
                    $id = (int)$pathSegments[1];
                    $this->documentController->delete($id);
                } else {
                    Response::notFound('Ruta no encontrada');
                }
                break;
            case 'PUT':
                if (count($pathSegments) === 2) {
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