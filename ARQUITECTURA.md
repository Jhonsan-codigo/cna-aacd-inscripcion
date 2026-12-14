# Arquitectura del Sistema de Inscripción CNA - IESTP AACD

## Descripción
Sistema de inscripción para el proceso de admisión del IESTP AACD, con validación de DNI (vía API Decolecta) y registro de postulantes.

## Estructura de Directorios
- `D:\Inscripción\`
  - `database.sql`: Esquema SQL y datos base (poblados).
  - `api/`
    - `conexion.php`: Conector PDO global.
    - `consultar_dni.php`: Endpoint para consumo de API externa (Bearer token incluido).
    - `ubigeo.php`: Endpoint para carga de ubigeo en cascada.
    - `guardar_postulante.php`: Registro y validación de formulario + foto.
  - `uploads/`: Carpeta para almacenamiento de fotos de postulantes.

## Endpoints API

### 1. Consultar DNI
- **URL**: `/api/consultar_dni.php`
- **Método**: `GET`
- **Parámetro**: `dni` (string, 8 dígitos)
- **Respuesta**: JSON con datos del postulante (nombres, apellidos, sexo, fecha nacimiento).

### 2. Cargar Ubigeos
- **URL**: `/api/ubigeo.php`
- **Método**: `GET`
- **Parámetros**:
  - `action`: `departamentos` | `provincias` | `distritos` | `todos`
  - `id_departamento`: (requerido para provincias)
  - `id_provincia`: (requerido para distritos)
- **Respuesta**: Lista de registros (id, nombre).

### 3. Guardar Postulante
- **URL**: `/api/guardar_postulante.php`
- **Método**: `POST`
- **Requisitos**:
  - Campos de formulario completos.
  - Archivo `foto`: 10 KB - 50 KB (JPEG/PNG).
- **Respuesta**: Éxito (JSON con código generado) o error con validaciones.

## Configuración de Base de Datos
- **Base de datos**: `cna_aacd`
- **Usuario**: `root`
- **Password**: (vacío)
- **Charset**: `utf8mb4`
