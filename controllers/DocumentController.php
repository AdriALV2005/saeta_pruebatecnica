<?php
/**
 * Controlador para manejo de documentos
 */

class DocumentController {
    private $documentModel;
    private $userModel;
    
    public function __construct($database) {
        $this->documentModel = new Document($database);
        $this->userModel = new User($database);
    }
    
    public function getAll() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            Response::methodNotAllowed();
        }
        
        try {
            $documents = $this->documentModel->getAll();
            
            // Formatear datos para respuesta
            $formattedDocuments = array_map(function($doc) {
                return [
                    'id' => (int)$doc['id'],
                    'nombre' => $doc['nombre'],
                    'autor' => $doc['autor'],
                    'area' => $doc['area'],
                    'empresa' => $doc['empresa'],
                    'file_name' => $doc['file_name'],
                    'file_size' => (int)$doc['file_size'],
                    'file_type' => $doc['file_type'],
                    'uploaded_by' => $doc['uploaded_by_user'],
                    'created_at' => $doc['created_at']
                ];
            }, $documents);
            
            Response::success($formattedDocuments, 'Documentos obtenidos exitosamente');
            
        } catch (Exception $e) {
            Response::error('Error al obtener documentos: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    
    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::methodNotAllowed();
        }
        
        try {
            // Verificar que se envió un archivo
            if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
                Response::error('No se proporcionó un archivo válido');
            }
            
            // Validar archivo
            $uploadConfig = UPLOAD_CONFIG;
            $fileErrors = Validator::validateFile(
                $_FILES['document'], 
                $uploadConfig['allowed_extensions'], 
                $uploadConfig['max_size']
            );
            
            if (!empty($fileErrors)) {
                Response::validationError($fileErrors);
            }
            
            // Validar campos requeridos
            $requiredFields = ['nombre', 'autor', 'area', 'empresa'];
            $errors = Validator::validateRequired($_POST, $requiredFields);
            
            if (!empty($errors)) {
                Response::validationError($errors);
            }
            
            // Sanitizar datos
            $data = Validator::sanitizeArray($_POST);
            
            // Obtener información del archivo
            $file = $_FILES['document'];
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fileName = uniqid() . '_' . time() . '.' . $extension;
            $filePath = $uploadConfig['storage_path'] . '/' . $fileName;
            
            // Mover archivo al directorio de almacenamiento
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                Response::error('Error al guardar el archivo en el servidor');
            }
            
            // Obtener usuario del token
            $token = JWT::getTokenFromHeader();
            $payload = JWT::decode($token);
            
            // Preparar datos para la base de datos
            $documentData = [
                'nombre' => $data['nombre'],
                'autor' => $data['autor'],
                'area' => $data['area'],
                'empresa' => $data['empresa'],
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_size' => $file['size'],
                'file_type' => $extension,
                'uploaded_by' => $payload['user_id']
            ];
            
            // Guardar en base de datos
            $documentId = $this->documentModel->create($documentData);
            
            // Obtener documento creado
            $document = $this->documentModel->findById($documentId);
            
            Response::success([
                'id' => (int)$document['id'],
                'nombre' => $document['nombre'],
                'autor' => $document['autor'],
                'area' => $document['area'],
                'empresa' => $document['empresa'],
                'file_name' => $document['file_name'],
                'file_size' => (int)$document['file_size'],
                'file_type' => $document['file_type'],
                'uploaded_by' => $document['uploaded_by_user'],
                'created_at' => $document['created_at']
            ], 'Documento subido exitosamente', HTTP_STATUS['CREATED']);
            
        } catch (Exception $e) {
            Response::error('Error al subir documento: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    
    public function getById($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            Response::methodNotAllowed();
        }
        
        try {
            $document = $this->documentModel->findById($id);
            
            if (!$document) {
                Response::notFound('Documento no encontrado');
            }
            
            Response::success([
                'id' => (int)$document['id'],
                'nombre' => $document['nombre'],
                'autor' => $document['autor'],
                'area' => $document['area'],
                'empresa' => $document['empresa'],
                'file_name' => $document['file_name'],
                'file_size' => (int)$document['file_size'],
                'file_type' => $document['file_type'],
                'uploaded_by' => $document['uploaded_by_user'],
                'created_at' => $document['created_at']
            ], 'Documento obtenido exitosamente');
            
        } catch (Exception $e) {
            Response::error('Error al obtener documento: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    
    public function download($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            Response::methodNotAllowed();
        }
        
        try {
            $document = $this->documentModel->findById($id);
            
            if (!$document) {
                Response::notFound('Documento no encontrado');
            }
            
            if (!file_exists($document['file_path'])) {
                Response::error('El archivo no existe en el servidor');
            }
            
            // Configurar headers para descarga
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $document['file_name'] . '"');
            header('Content-Length: ' . filesize($document['file_path']));
            header('Cache-Control: no-cache, must-revalidate');
            
            // Leer y enviar archivo
            readfile($document['file_path']);
            exit();
            
        } catch (Exception $e) {
            Response::error('Error al descargar documento: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            Response::methodNotAllowed();
        }
        
        try {
            // Verificar que el documento existe
            $document = $this->documentModel->findById($id);
            if (!$document) {
                Response::notFound('Documento no encontrado');
            }
            
            $uploadConfig = UPLOAD_CONFIG;
            $data = [];
            $fileData = null;
            
            // Parsear multipart/form-data en PUT
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            
            if (strpos($contentType, 'multipart/form-data') !== false) {
                // Obtener el boundary
                preg_match('/boundary=(.*)$/', $contentType, $matches);
                if (!isset($matches[1])) {
                    Response::error('Boundary no encontrado en Content-Type', HTTP_STATUS['BAD_REQUEST']);
                }
                
                $boundary = $matches[1];
                $rawData = file_get_contents('php://input');
                
                // Dividir por boundary
                $parts = array_slice(explode('--' . $boundary, $rawData), 1, -1);
                
                foreach ($parts as $part) {
                    // Separar headers del contenido
                    if (empty(trim($part))) continue;
                    
                    list($rawHeaders, $content) = explode("\r\n\r\n", $part, 2);
                    $content = substr($content, 0, -2); // Remover \r\n final
                    
                    // Parsear Content-Disposition header
                    preg_match('/Content-Disposition: form-data; name="([^"]+)"(?:; filename="([^"]+)")?/', $rawHeaders, $matches);
                    
                    if (!isset($matches[1])) continue;
                    
                    $fieldName = $matches[1];
                    $fileName = isset($matches[2]) ? $matches[2] : null;
                    
                    // Si es un archivo
                    if ($fileName) {
                        // Extraer Content-Type del archivo
                        preg_match('/Content-Type: (.+)/', $rawHeaders, $typeMatches);
                        $mimeType = isset($typeMatches[1]) ? trim($typeMatches[1]) : 'application/octet-stream';
                        
                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        
                        // Validar extensión
                        if (!in_array($extension, $uploadConfig['allowed_extensions'])) {
                            Response::error('Tipo de archivo no permitido. Solo se permiten: ' . 
                                implode(', ', $uploadConfig['allowed_extensions']));
                        }
                        
                        // Validar tamaño
                        $fileSize = strlen($content);
                        if ($fileSize > $uploadConfig['max_size']) {
                            Response::error('El archivo excede el tamaño máximo permitido de ' . 
                                ($uploadConfig['max_size'] / 1024 / 1024) . ' MB');
                        }
                        
                        // Guardar información del archivo
                        $fileData = [
                            'content' => $content,
                            'original_name' => $fileName,
                            'extension' => $extension,
                            'size' => $fileSize,
                            'mime_type' => $mimeType
                        ];
                    } else {
                        // Es un campo de texto
                        $data[$fieldName] = $content;
                    }
                }
            } 
            // Si es JSON (solo metadatos)
            elseif (strpos($contentType, 'application/json') !== false) {
                $input = file_get_contents('php://input');
                $jsonData = json_decode($input, true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Response::error('JSON inválido', HTTP_STATUS['BAD_REQUEST']);
                }
                
                $data = $jsonData;
            }
            else {
                Response::error('Content-Type no soportado. Use multipart/form-data o application/json', 
                    HTTP_STATUS['BAD_REQUEST']);
            }
            
            // Sanitizar datos
            $data = Validator::sanitizeArray($data);
            
            // Si se envió un archivo nuevo
            if ($fileData) {
                // Eliminar archivo anterior
                if (file_exists($document['file_path'])) {
                    unlink($document['file_path']);
                }
                
                // Generar nombre único para el nuevo archivo
                $newFileName = uniqid() . '_' . time() . '.' . $fileData['extension'];
                $newFilePath = $uploadConfig['storage_path'] . '/' . $newFileName;
                
                // Guardar el archivo en el servidor
                if (file_put_contents($newFilePath, $fileData['content']) === false) {
                    Response::error('Error al guardar el archivo en el servidor');
                }
                
                // Actualizar datos del archivo
                $data['file_name'] = $newFileName;
                $data['file_path'] = $newFilePath;
                $data['file_size'] = $fileData['size'];
                $data['file_type'] = $fileData['extension'];
            }
            
            // Actualizar metadatos (la fecha de actualización se registra automáticamente en el modelo)
            $this->documentModel->update($id, $data);
            
            // Obtener documento actualizado
            $updatedDocument = $this->documentModel->findById($id);
            
            Response::success([
                'id' => (int)$updatedDocument['id'],
                'nombre' => $updatedDocument['nombre'],
                'autor' => $updatedDocument['autor'],
                'area' => $updatedDocument['area'],
                'empresa' => $updatedDocument['empresa'],
                'file_name' => $updatedDocument['file_name'],
                'file_size' => (int)$updatedDocument['file_size'],
                'file_type' => $updatedDocument['file_type'],
                'uploaded_by' => $updatedDocument['uploaded_by_user'],
                'created_at' => $updatedDocument['created_at'],
                'updated_at' => $updatedDocument['updated_at']
            ], 'Documento actualizado exitosamente');
            
        } catch (Exception $e) {
            Response::error('Error al actualizar documento: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            Response::methodNotAllowed();
        }
        
        try {
            $document = $this->documentModel->findById($id);
            
            if (!$document) {
                Response::notFound('Documento no encontrado');
            }
            
            $this->documentModel->delete($id);
            
            Response::success(null, 'Documento eliminado exitosamente');
            
        } catch (Exception $e) {
            Response::error('Error al eliminar documento: ' . $e->getMessage(), HTTP_STATUS['INTERNAL_SERVER_ERROR']);
        }
    }
}