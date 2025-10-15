<?php
/**
 * Controlador para manejo de autenticación
 */

class AuthController {
    private $userModel;
    
    public function __construct($database) {
        $this->userModel = new User($database);
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::methodNotAllowed();
        }
        
        // Obtener datos del cuerpo de la petición
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            Response::error('Datos JSON inválidos');
        }
        
        // Validar campos requeridos
        $errors = Validator::validateRequired($input, ['username', 'password']);
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        // Sanitizar datos
        $username = Validator::sanitizeString($input['username']);
        $password = $input['password'];
        
        try {
            // Buscar usuario
            $user = $this->userModel->findByUsername($username);
            
            if (!$user) {
                Response::unauthorized('Credenciales inválidas');
            }
            
            // Verificar contraseña
            if (!$this->userModel->verifyPassword($password, $user['password'])) {
                Response::unauthorized('Credenciales inválidas');
            }
            
            // Generar token JWT
            $payload = [
                'user_id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email']
            ];
            
            $token = JWT::encode($payload);
            
            Response::success([
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email']
                ]
            ], 'Inicio de sesión exitoso');
            
        } catch (Exception $e) {
            Response::error('Error en el servidor: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::methodNotAllowed();
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            Response::error('Datos JSON inválidos');
        }
        
        $errors = Validator::validateRequired($input, ['username', 'email', 'password']);
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        $data = Validator::sanitizeArray($input);
        
        try {
            // Verificar si el usuario ya existe
            if ($this->userModel->findByUsername($data['username'])) {
                Response::validationError(['username' => 'El nombre de usuario ya existe']);
            }
            
            if ($this->userModel->findByEmail($data['email'])) {
                Response::validationError(['email' => 'El email ya está registrado']);
            }
            
            // Crear usuario
            $userId = $this->userModel->create([
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $this->userModel->hashPassword($data['password'])
            ]);
            
            Response::success([
                'id' => $userId,
                'username' => $data['username'],
                'email' => $data['email']
            ], 'Usuario creado exitosamente', HTTP_STATUS['CREATED']);
            
        } catch (Exception $e) {
            Response::error('Error al crear usuario: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    public function verifyToken() {
        try {
            $token = JWT::getTokenFromHeader();
            $payload = JWT::decode($token);
            
            // Verificar que el usuario aún existe
            $user = $this->userModel->findById($payload['user_id']);
            if (!$user) {
                Response::unauthorized('Usuario no encontrado');
            }
            
            Response::success([
                'user' => $user,
                'payload' => $payload
            ], 'Token válido');
            
        } catch (Exception $e) {
            Response::unauthorized($e->getMessage());
        }
    }
}