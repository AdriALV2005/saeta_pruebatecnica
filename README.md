# 📚 Documentación API - Proyecto SAETA

## 🚀 Inicio Rápido

### Iniciar el Servidor
Para iniciar el servidor de desarrollo, ejecuta el siguiente comando en la terminal desde el directorio `public`:

```bash
cd public
php -S localhost:8000
```

El servidor estará disponible en: `http://localhost:8000`

---

## ⚙️ Configuración Base

| Parámetro | Valor |
|-----------|-------|
| **URL Base** | `http://localhost:8000/` |
| **Autenticación** | JWT Token en header `Authorization: Bearer <token>` |
| **Formato de respuesta** | JSON |
| **CORS** | Habilitado para todos los orígenes |

---

## 🔐 Autenticación (Sin token requerido)

### 1. Iniciar Sesión

Obtiene un token JWT para autenticar peticiones posteriores.

**Endpoint:** `POST /login`

**Headers:**
```
Content-Type: application/json
```

**Body:**
```json
{
  "username": "nombre_usuario",
  "password": "contraseña"
}
```

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "message": "Inicio de sesión exitoso",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
      "id": 1,
      "username": "nombre_usuario",
      "email": "usuario@ejemplo.com"
    }
  }
}
```

---

### 2. Registrar Usuario

Crea una nueva cuenta de usuario en el sistema.

**Endpoint:** `POST /register`

**Headers:**
```
Content-Type: application/json
```

**Body:**
```json
{
  "username": "nuevo_usuario",
  "email": "nuevo@ejemplo.com",
  "password": "contraseña_segura"
}
```

**Respuesta exitosa (201):**
```json
{
  "success": true,
  "message": "Usuario creado exitosamente",
  "data": {
    "id": 2,
    "username": "nuevo_usuario",
    "email": "nuevo@ejemplo.com"
  }
}
```

---

## 📄 Gestión de Documentos (Token requerido)

Todas las rutas de documentos requieren el header de autenticación:
```
Authorization: Bearer <token>
```

### 3. Listar Todos los Documentos

Obtiene la lista completa de documentos disponibles.

**Endpoint:** `GET /documentos`

**Headers:**
```
Authorization: Bearer <token>
```

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "message": "Documentos obtenidos exitosamente",
  "data": [
    {
      "id": 1,
      "nombre": "Documento de prueba",
      "autor": "Juan Pérez",
      "area": "Ventas",
      "empresa": "Empresa ABC",
      "file_name": "documento_123.pdf",
      "file_size": 1024000,
      "file_type": "pdf",
      "uploaded_by": "admin",
      "created_at": "2024-01-15 10:30:00"
    }
  ]
}
```

---

### 4. Obtener Documento Específico

Obtiene los detalles de un documento por su ID.

**Endpoint:** `GET /documentos/{id}`

**Headers:**
```
Authorization: Bearer <token>
```

**Parámetros:**
- `id` (integer): ID del documento

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "message": "Documento obtenido exitosamente",
  "data": {
    "id": 1,
    "nombre": "Documento de prueba",
    "autor": "Juan Pérez",
    "area": "Ventas",
    "empresa": "Empresa ABC",
    "file_name": "documento_123.pdf",
    "file_size": 1024000,
    "file_type": "pdf",
    "uploaded_by": "admin",
    "created_at": "2024-01-15 10:30:00"
  }
}
```

---

### 5. Descargar Documento

Descarga el archivo físico del documento.

**Endpoint:** `GET /documentos/{id}/download`

**Headers:**
```
Authorization: Bearer <token>
```

**Parámetros:**
- `id` (integer): ID del documento

**Respuesta:**
Archivo binario con headers de descarga

---

### 6. Subir Nuevo Documento

Sube un nuevo documento al sistema.

**Endpoint:** `POST /documentos`

**Headers:**
```
Authorization: Bearer <token>
Content-Type: multipart/form-data
```

**Body (form-data):**
- `document` (file): Archivo a subir (pdf, docx, txt, jpg, png)
- `nombre` (string): Nombre del documento
- `autor` (string): Autor del documento
- `area` (string): Área del documento
- `empresa` (string): Empresa del documento

**Respuesta exitosa (201):**
```json
{
  "success": true,
  "message": "Documento subido exitosamente",
  "data": {
    "id": 2,
    "nombre": "Nuevo documento",
    "autor": "María García",
    "area": "Marketing",
    "empresa": "Empresa XYZ",
    "file_name": "nuevo_doc_456.pdf",
    "file_size": 2048000,
    "file_type": "pdf",
    "uploaded_by": "maria_garcia",
    "created_at": "2024-01-15 11:00:00"
  }
}
```

---

### 7. Actualizar Documento

Actualiza un documento existente (metadatos y/o archivo).

**Endpoint:** `PUT /documentos/{id}`

**Headers:**
```
Authorization: Bearer <token>
```

**Parámetros:**
- `id` (integer): ID del documento

#### Opción A - Solo Metadatos (JSON)

**Headers adicionales:**
```
Content-Type: application/json
```

**Body:**
```json
{
  "nombre": "Documento actualizado",
  "autor": "Nuevo autor",
  "area": "Nueva área",
  "empresa": "Nueva empresa"
}
```

#### Opción B - Metadatos + Archivo (multipart)

**Headers adicionales:**
```
Content-Type: multipart/form-data
```

**Body (form-data):**
- `document` (file, opcional): Nuevo archivo
- `nombre` (string, opcional): Nombre del documento
- `autor` (string, opcional): Autor del documento
- `area` (string, opcional): Área del documento
- `empresa` (string, opcional): Empresa del documento

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "message": "Documento actualizado exitosamente",
  "data": {
    "id": 1,
    "nombre": "Documento actualizado",
    "autor": "Nuevo autor",
    "area": "Nueva área",
    "empresa": "Nueva empresa",
    "file_name": "documento_123.pdf",
    "file_size": 1024000,
    "file_type": "pdf",
    "uploaded_by": "admin",
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 12:00:00"
  }
}
```

---

### 8. Eliminar Documento

Elimina un documento del sistema.

**Endpoint:** `DELETE /documentos/{id}`

**Headers:**
```
Authorization: Bearer <token>
```

**Parámetros:**
- `id` (integer): ID del documento

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "message": "Documento eliminado exitosamente",
  "data": null
}
```

---

## 📋 Códigos de Estado HTTP

| Código | Descripción |
|--------|-------------|
| **200** | ✅ Operación exitosa |
| **201** | ✅ Recurso creado exitosamente |
| **400** | ❌ Error en la petición |
| **401** | ❌ No autorizado (token inválido/faltante) |
| **404** | ❌ Recurso no encontrado |
| **405** | ❌ Método HTTP no permitido |
| **422** | ❌ Error de validación de datos |
| **500** | ❌ Error interno del servidor |

---

## ⚠️ Limitaciones y Configuración

| Parámetro | Valor |
|-----------|-------|
| **Tamaño máximo de archivo** | 2 MB |
| **Tipos de archivo permitidos** | pdf, docx, txt, jpg, png |
| **Timeout de ejecución** | 300 segundos |
| **Límite de memoria** | 256 MB |
| **CORS** | Habilitado para todos los orígenes |

---
## Prueba técnica hecha por Adribell Montes
---
