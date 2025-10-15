<?php
/**
 * Modelo para manejo de documentos
 */

class Document {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getAll() {
        $sql = "SELECT d.id, d.nombre, d.autor, d.area, d.empresa, d.file_name, 
                       d.file_size, d.file_type, d.created_at, u.username as uploaded_by_user
                FROM documents d 
                LEFT JOIN users u ON d.uploaded_by = u.id 
                WHERE d.deleted_at IS NULL
                ORDER BY d.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $sql = "SELECT d.*, u.username as uploaded_by_user
                FROM documents d 
                LEFT JOIN users u ON d.uploaded_by = u.id 
                WHERE d.id = :id AND d.deleted_at IS NULL
                LIMIT 1";
        $stmt = $this->db->query($sql, ['id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO documents (nombre, autor, area, empresa, file_name, file_path, 
                                     file_size, file_type, uploaded_by) 
                VALUES (:nombre, :autor, :area, :empresa, :file_name, :file_path, 
                        :file_size, :file_type, :uploaded_by)";
        $this->db->query($sql, $data);
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        if (isset($data['nombre']) && !empty($data['nombre'])) {
            $fields[] = 'nombre = :nombre';
            $params['nombre'] = $data['nombre'];
        }
        if (isset($data['autor']) && !empty($data['autor'])) {
            $fields[] = 'autor = :autor';
            $params['autor'] = $data['autor'];
        }
        if (isset($data['area']) && !empty($data['area'])) {
            $fields[] = 'area = :area';
            $params['area'] = $data['area'];
        }
        if (isset($data['empresa']) && !empty($data['empresa'])) {
            $fields[] = 'empresa = :empresa';
            $params['empresa'] = $data['empresa'];
        }
        if (isset($data['file_name']) && !empty($data['file_name'])) {
            $fields[] = 'file_name = :file_name';
            $params['file_name'] = $data['file_name'];
        }
        if (isset($data['file_path']) && !empty($data['file_path'])) {
            $fields[] = 'file_path = :file_path';
            $params['file_path'] = $data['file_path'];
        }
        if (isset($data['file_size']) && !empty($data['file_size'])) {
            $fields[] = 'file_size = :file_size';
            $params['file_size'] = $data['file_size'];
        }
        if (isset($data['file_type']) && !empty($data['file_type'])) {
            $fields[] = 'file_type = :file_type';
            $params['file_type'] = $data['file_type'];
        }
        
        // Agregar updated_at siempre
        $fields[] = 'updated_at = CURRENT_TIMESTAMP';
        
        $sql = "UPDATE documents SET " . implode(', ', $fields) . " WHERE id = :id";
        $this->db->query($sql, $params);
        return true;
    }
    
    public function delete($id) {
        $sql = "UPDATE documents SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        $this->db->query($sql, ['id' => $id]);
        return true;
    }
    
    public function getByArea($area) {
        $sql = "SELECT d.id, d.nombre, d.autor, d.area, d.empresa, d.file_name, 
                       d.file_size, d.file_type, d.created_at, u.username as uploaded_by_user
                FROM documents d 
                LEFT JOIN users u ON d.uploaded_by = u.id 
                WHERE d.area = :area 
                ORDER BY d.created_at DESC";
        $stmt = $this->db->query($sql, ['area' => $area]);
        return $stmt->fetchAll();
    }
    
    public function getByEmpresa($empresa) {
        $sql = "SELECT d.id, d.nombre, d.autor, d.area, d.empresa, d.file_name, 
                       d.file_size, d.file_type, d.created_at, u.username as uploaded_by_user
                FROM documents d 
                LEFT JOIN users u ON d.uploaded_by = u.id 
                WHERE d.empresa = :empresa 
                ORDER BY d.created_at DESC";
        $stmt = $this->db->query($sql, ['empresa' => $empresa]);
        return $stmt->fetchAll();
    }
    
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total_documents,
                    COUNT(CASE WHEN file_type = 'pdf' THEN 1 END) as pdf_count,
                    COUNT(CASE WHEN file_type = 'docx' THEN 1 END) as docx_count,
                    SUM(file_size) as total_size
                FROM documents";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}