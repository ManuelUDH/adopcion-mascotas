# Pruebas manuales - Hito 2

Usuario de prueba: usuario@adopcion.test / password

| N° | Caso | Pasos | Resultado esperado | Resultado |
|----|------|-------|--------------------|-----------|
| 1 | Listar mascotas | Iniciar sesión y abrir Mascotas | Se muestran las 6 mascotas de la base de datos | Correcto |
| 2 | Filtrar por especie | En Mascotas elegir Gato y Filtrar | Solo aparecen los gatos | Correcto |
| 3 | Validación del formulario | En Solicitar adopción enviar sin llenar | El formulario pide completar los campos obligatorios | Correcto |
| 4 | Registrar solicitud | Llenar el formulario con Luna y enviar | Mensaje de éxito, la solicitud aparece en Mis solicitudes y se guarda en la tabla solicitudes | Correcto |
| 5 | Ruta privada sin sesión | Cerrar sesión y abrir /usuario/mascotas | Redirige al login | Por verificar |
| 6 | Acceso con otro rol | Iniciar sesión como refugio@adopcion.test y abrir /usuario/mascotas | Respuesta 403 | Por verificar |
