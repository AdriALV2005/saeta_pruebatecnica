<?php

class AuthMiddleware {
    private $userModel;
    
    public function __construct($database) {
        $this->userModel = new User($database);
    }
    
    public function verifyToken() {
        try {
            $token = JWT::getTokenFromHeader();
            $payload = JWT::decode($token);
            
            $user = $this->userModel->findById($payload['user_id']);
            if (!$user) {
                Response::unauthorized('Usuario no encontrado');
            }
            
            $_REQUEST['auth_user'] = $user;
            $_REQUEST['auth_payload'] = $payload;
            
            return $payload;
            
        } catch (Exception $e) {
            Response::unauthorized($e->getMessage());
        }
    }
    
    public static function requireAuth($database, $callback) {
        $middleware = new AuthMiddleware($database);
        $middleware->verifyToken();
        return $callback();
    }
}