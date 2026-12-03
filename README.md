# Plataforma de Adopción de Mascotas

Proyecto del curso **Lenguaje de Programación III** (Universidad de Huánuco - UDH) - **Hito Final**.
Aplicación web desarrollada en Laravel con arquitectura MVC, autenticación (Laravel Fortify), control de acceso por roles y persistencia en base de datos relacional.

## Instalación y ejecución desde cero

```bash
git clone https://github.com/ManuelUDH/adopcion-mascotas.git
cd adopcion-mascotas
composer install
copy .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=adopcion_mascotas`) y ejecutar las migraciones con datos de prueba (o importar `database/adopcion_mascotas.sql`):

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

## Credenciales de prueba

| Tipo de usuario | Correo | Contraseña |
|-----------------|--------|------------|
| Administrador | `admin@adopcion.test` | `password` |
| Refugio | `refugio@adopcion.test` | `password` |
| Usuario (Adoptante) | `usuario@adopcion.test` | `password` |

## Documentación del Hito Final

- Documento Word oficial (Análisis y Diseño Reformulados + Evidencias): `docs/Analisis_Diseno_Reformulado_Hito_Final.docx`
- Script SQL completo de la base de datos: `database/adopcion_mascotas.sql`
- Matriz de navegación: `docs/navegacion.md`
- Branding (paleta de colores): `docs/branding.md`
- Bitácora de desarrollo: `docs/bitacora.md`
