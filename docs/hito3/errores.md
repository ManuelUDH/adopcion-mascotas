# Registro de errores corregidos - Hito 3

| N° | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|----|------------------|-----------------|------------------|--------|
| 1 | Al aprobar o rechazar una solicitud con un número que no existe (por ejemplo /admin/solicitudes/999) se mostraba mensaje de éxito | Prueba manual enviando la decisión sobre una solicitud inexistente | El controlador no buscaba la solicitud. Ahora se busca entre las pendientes con findOrFail y responde 404 si no existe o ya fue resuelta | be85b58 |
| 2 | El formulario de visita aceptaba cualquier número de solicitud | Prueba manual eligiendo una solicitud pendiente | La validación solo pedía un número entero. Se agregó Rule::exists para aceptar solo solicitudes aprobadas | be85b58 |
| 3 | Las pruebas fallaban con "No application encryption key has been specified" | Al ejecutar php artisan test | El .env no tenía APP_KEY. Se generó con php artisan key:generate | - |
| 4 | composer install fallaba porque las dependencias pedían PHP 8.4 | Al instalar el proyecto en un equipo con PHP 8.3 | El composer.lock se generó con PHP 8.4. Se usa PHP 8.4 o se ejecuta composer update solo en local | - |
