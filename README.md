# Plataforma de Adopción de Mascotas

Proyecto del curso Lenguaje de Programación III (UDH) - Hito 1.
Laravel con autenticación (Laravel Fortify), vistas con datos estáticos y navegación por tipo de usuario.

## Instalación

```
git clone https://github.com/ManuelUDH/adopcion-mascotas.git
cd adopcion-mascotas
composer install
copy .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env` (MySQL, base `adopcion_mascotas`) y ejecutar:

```
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

## Credenciales de prueba

| Tipo | Correo | Contraseña |
|------|--------|------------|
| Administrador | admin@adopcion.test | password |
| Refugio | refugio@adopcion.test | password |
| Usuario | usuario@adopcion.test | password |

Un visitante sin sesión solo ve la página de bienvenida, el login y el registro.

## Documentación

- Matriz de navegación: `docs/navegacion.md`
- Branding (paleta de colores): `docs/branding.md`
- Bitácora: `docs/bitacora.md`
- Capturas de evidencia: `docs/evidencias/`
- Hito 3: `docs/hito3/`
