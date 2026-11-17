# Bitácora

| Fecha | Actividad | Responsable | Tiempo | Dificultades y solución |
|-------|-----------|-------------|--------|-------------------------|
| | Definición del proyecto, requisitos y diagramas UML | Manuel | | |
| | Creación del proyecto Laravel con Composer y configuración de MySQL en Laragon | Manuel | | |
| | Subida del repositorio privado a GitHub | Manuel | | El push fallaba con "Repository not found" porque gh tenía iniciada otra cuenta. Se cerró sesión con gh auth logout y se inició con la cuenta correcta con gh auth login. |
| 10/11/2026 | Hito 1: autenticación, roles, middleware, vistas por rol y branding | Manuel | | |
| 10/11/2026 | Hito 2: migraciones, modelos y seeders de mascotas y solicitudes | Manuel | | Laravel estaba guardando en SQLite y no en MySQL. Se cambió DB_CONNECTION a mysql en el .env y se ejecutó migrate:fresh --seed. |
| 10/11/2026 | Hito 2: listado con filtros, formulario de solicitud y Mis solicitudes conectados a la base de datos | Manuel | | |
| 10/11/2026 | Hito 2: capturas de evidencia e informe | Manuel | | Las capturas se guardaron con doble extensión (.png.png) porque Windows oculta la extensión. Se eliminaron los duplicados. |
| 12/11/2026 | Hito 2: documentos de avance, pruebas y bitácora | Manuel | | |
| 17/11/2026 | Hito 3: módulo de refugio con base de datos (publicar mascota con foto, listado y dashboard) | Manuel | | Composer pedía PHP 8.4 y el equipo tenía PHP 8.3. Se ejecutó composer update solo en local para probar, sin subir el composer.lock. |
| 17/11/2026 | Hito 3: módulo de administrador con base de datos (aprobar o rechazar solicitudes y dashboard) | Manuel | | Al correr las pruebas salía "No application encryption key". El .env no tenía APP_KEY; se generó con php artisan key:generate. |
| 17/11/2026 | Hito 3: capturas, tabla de avance, plan e informe | Manuel | | |
