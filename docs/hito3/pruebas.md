# Pruebas manuales - Hito 3

| N° | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|----|----------------|-------|-------------------------------|--------|
| 1 | Publicar mascota con campos vacíos | Como refugio, abrir Publicar mascota y enviar sin llenar | Muestra los errores de cada campo obligatorio / Igual | Aprobado |
| 2 | Publicar mascota válida | Llenar todos los campos, adjuntar foto y guardar | Mensaje de éxito y la mascota aparece en Mis mascotas y en la tabla mascotas / Igual | Aprobado |
| 3 | Foto con formato inválido | Adjuntar un PDF en el campo Foto y guardar | Error indicando que la foto debe ser una imagen / Igual | Aprobado |
| 4 | El refugio solo ve sus mascotas | Ingresar como refugio@adopcion.test y abrir Mis mascotas | Solo aparecen Luna y Michi (Refugio Patitas) / Igual | Aprobado |
| 5 | Aprobar solicitud | Como administrador, abrir Solicitudes y pulsar Aprobar | La solicitud queda Aprobada y la mascota Adoptada / Igual | Aprobado |
| 6 | Rechazar solicitud | Como administrador, pulsar Rechazar en una solicitud pendiente | La solicitud queda Rechazada y la mascota vuelve a Disponible / Igual | Aprobado |
| 7 | Resolver una solicitud ya resuelta | Enviar de nuevo la decisión sobre una solicitud aprobada | Respuesta 404, no cambia el estado / Igual | Aprobado |
| 8 | Acceso con otro rol | Como usuario, abrir /admin/solicitudes y /refugio/mascotas | Respuesta 403 / Igual | Aprobado |
| 9 | Programar visita con solicitud no aprobada | Enviar el formulario de visita con una solicitud pendiente | Error de validación en Solicitud / Igual | Aprobado |
| 10 | Ruta privada sin sesión | Cerrar sesión y abrir /refugio/mascotas | Redirige al login / Igual | Aprobado |
