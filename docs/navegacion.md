# Matriz de navegación

| Ruta | Método | Invitado | Usuario | Refugio | Administrador |
|------|--------|----------|---------|---------|---------------|
| / | GET | Permitido | Permitido | Permitido | Permitido |
| /login | GET/POST | Permitido | Redirige a /dashboard | Redirige a /dashboard | Redirige a /dashboard |
| /register | GET/POST | Permitido | Redirige a /dashboard | Redirige a /dashboard | Redirige a /dashboard |
| /logout | POST | Login | Permitido | Permitido | Permitido |
| /dashboard | GET | Redirige a login | Dashboard usuario | Dashboard refugio | Dashboard administrador |
| /usuario/mascotas | GET | Redirige a login | Permitido | 403 | 403 |
| /usuario/solicitar | GET/POST | Redirige a login | Permitido | 403 | 403 |
| /usuario/solicitudes | GET | Redirige a login | Permitido | 403 | 403 |
| /refugio/mascotas | GET | Redirige a login | 403 | Permitido | 403 |
| /refugio/mascotas/crear | GET | Redirige a login | 403 | Permitido | 403 |
| /refugio/mascotas | POST | Redirige a login | 403 | Permitido | 403 |
| /admin/solicitudes | GET | Redirige a login | 403 | 403 | Permitido |
| /admin/solicitudes/{id} | POST | Redirige a login | 403 | 403 | Permitido |
| /admin/visitas | GET | Redirige a login | 403 | 403 | Permitido |
| /admin/visitas/crear | GET | Redirige a login | 403 | 403 | Permitido |
| /admin/visitas | POST | Redirige a login | 403 | 403 | Permitido |

## Menú por tipo de usuario

| Tipo | Opciones |
|------|----------|
| Invitado | Inicio, Iniciar sesión, Registrarse |
| Usuario | Inicio, Dashboard, Mascotas, Solicitar adopción, Mis solicitudes, Cerrar sesión |
| Refugio | Inicio, Dashboard, Mis mascotas, Publicar mascota, Cerrar sesión |
| Administrador | Inicio, Dashboard, Solicitudes, Visitas, Programar visita, Cerrar sesión |

## Protección

- Rutas privadas: middleware `auth`.
- Rutas por rol: middleware `App\Http\Middleware\RoleMiddleware` con el rol permitido.
- Rol incorrecto: respuesta 403.
