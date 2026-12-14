@echo off
chcp 65001 > nul
cd /d "D:\Inscripción"

echo ========================================================
echo FASE 1: BASE DE DATOS MYSQL, UBIGEO Y API RENIEC
echo ========================================================
call "C:\Users\USER\OneDrive\Desktop\Codex Gratis.bat" exec --full-auto "Estamos en D:\Inscripción. Crea un proyecto web limpio y profesional en PHP y MySQL (listo para XAMPP) para registrar las inscripciones al Ciclo de Nivelacion Academica (CNA) del IESTP Andres Avelino Caceres Dorregaray (AACD). Haz lo siguiente en orden: 1) Crea 'database.sql' con la base de datos 'cna_aacd' que contenga las tablas 'departamentos', 'provincias', 'distritos' (pobladas con departamentos, provincias y distritos reales del Peru, incluyendo Junin/Huancayo/San Agustin de Cajas) y la tabla 'postulantes_cna' con todos los campos de la ficha: codigo, proceso, modalidad, primera_opcion, segunda_opcion, turno, foto_ruta, dni, apellido_paterno, apellido_materno, nombres, sexo, correo, telefono, estado_civil, discapacidad, lengua_materna, trabaja, ocupacion, fecha_nacimiento, edad, nacionalidad, ubigeo_nacimiento, lugar_nacimiento, direccion, referencia, ubigeo_domicilio, ubigeo_colegio, nombre_colegio, anio_egreso, observaciones. 2) Si existe D:\xampp\mysql\bin\mysql.exe, importa 'database.sql' automaticamente. 3) Crea en '/api/' los archivos PHP: 'conexion.php', 'consultar_dni.php' (conectado a https://decolecta.com usando Bearer token 'sk_17095.ZTbV20wBZQAOqXtkQ0LwYMyhRnUJcyNg'), 'ubigeo.php' (cascada de departamentos, provincias y distritos) y 'guardar_postulante.php' (validando foto entre 10KB y 50KB e insertando en MySQL). 4) Documenta la estructura en ARQUITECTURA.md."

echo ========================================================
echo FASE 2: FORMULARIO WEB, CASCADAS UBIGEO Y VERIFICACION
echo ========================================================
call "C:\Users\USER\OneDrive\Desktop\Codex Gratis.bat" exec --full-auto "Lee ARQUITECTURA.md en D:\Inscripción. Crea el frontend completo en 'index.php' y un listado en 'inscritos.php' con diseno moderno, institucional y limpio (Bootstrap 5) dividido en pasos o secciones claras para que no se vea amontonado. Implementa en JavaScript: 1) Boton 'Buscar RENIEC' junto al DNI conectado a 'api/consultar_dni.php' para llenar Apellido Paterno, Apellido Materno y Nombres. 2) Los 3 selectores en cascada de Ubigeo (Nacimiento, Domicilio y Colegio) conectados a 'api/ubigeo.php'. 3) Calculo automatico de edad desde Fecha de Nacimiento. 4) Vista previa y validacion de foto (10KB a 50KB). 5) Los programas de estudio reales del IESTP AACD en 1ra y 2da opcion. Verifica que no haya errores de sintaxis PHP."

echo ========================================================
echo PROYECTO TERMINADO. Revisa D:\Inscripción
echo ========================================================
pause
