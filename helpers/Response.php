<?php
/**
 * Helper para manejo de respuestas HTTP en formato JSON
 */

class Response {
    
    public static function success($data = null, $message = 'Operación exitosa', $statusCode = 200) {
        http_response_code($statusCode);
        
        $response = [
            'success' => true,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    public static function error($message = 'Error en la operación', $statusCode = 400, $errors = null) {
        http_response_code($statusCode);
        
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    public static function validationError($errors) {
        self::error('Error de validación', HTTP_STATUS['UNPROCESSABLE_ENTITY'], $errors);
    }
    
    public static function unauthorized($message = 'No autorizado') {
        self::error($message, HTTP_STATUS['UNAUTHORIZED']);
    }
    
    public static function forbidden($message = 'Acceso prohibido') {
        self::error($message, HTTP_STATUS['FORBIDDEN']);
    }
    
    public static function notFound($message = 'Recurso no encontrado') {
        self::error($message, HTTP_STATUS['NOT_FOUND']);
    }
    
    public static function methodNotAllowed($message = 'Método no permitido') {
        self::error($message, HTTP_STATUS['METHOD_NOT_ALLOWED']);
    }
}