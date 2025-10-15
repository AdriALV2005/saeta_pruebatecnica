<?php
/**
 * Helper para validaciones de datos
 */

class Validator {
    
    public static function validateRequired($data, $fields) {
        $errors = [];
        
        foreach ($fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                $errors[$field] = "El campo {$field} es requerido";
            }
        }
        
        return $errors;
    }
    
    public static function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "El formato del email no es válido";
        }
        return null;
    }
    
    public static function validateFile($file, $allowedTypes = [], $maxSize = 0) {
        $errors = [];
        
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors['file'] = "Error en la subida del archivo";
            return $errors;
        }
        
        // Validar tamaño
        if ($maxSize > 0 && $file['size'] > $maxSize) {
            $errors['size'] = "El archivo excede el tamaño máximo permitido (" . self::formatBytes($maxSize) . ")";
        }
        
        // Validar tipo de archivo
        if (!empty($allowedTypes)) {
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedTypes)) {
                $errors['type'] = "Tipo de archivo no permitido. Tipos permitidos: " . implode(', ', $allowedTypes);
            }
        }
        
        // Validar tipo MIME (sin fileinfo)
        $allowedMimeTypes = MIME_TYPES;
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset($allowedMimeTypes[$extension])) {
            $errors['mime'] = "Tipo MIME no permitido";
        }
        
        return $errors;
    }
    
    public static function sanitizeString($string) {
        return trim(htmlspecialchars($string, ENT_QUOTES, 'UTF-8'));
    }
    
    public static function sanitizeArray($data) {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = self::sanitizeString($value);
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
    }
    
    private static function formatBytes($bytes, $precision = 2) {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}