# Avance Hito 3

| Funcionalidad | Peso | Cumplimiento | Aporte | Commit o PR |
|---------------|------|--------------|--------|-------------|
| Registro e inicio de sesión | 10% | 100% | 10% | Hito 1 |
| Acceso por tipo de usuario (middleware de roles) | 5% | 100% | 5% | Hito 1 |
| Listado de mascotas con filtros | 10% | 100% | 10% | Hito 2 |
| Registro de solicitud de adopción | 10% | 100% | 10% | Hito 2 |
| Mis solicitudes | 5% | 100% | 5% | Hito 2 |
| Dashboard del usuario | 5% | 100% | 5% | Hito 2 |
| Publicar mascota (refugio) | 10% | 100% | 10% | 020ca8e, 1b07167 |
| Listado de mascotas del refugio | 5% | 100% | 5% | 1b07167 |
| Dashboard del refugio | 5% | 100% | 5% | d8e2479 |
| Aprobar o rechazar solicitudes (administrador) | 10% | 100% | 10% | be85b58 |
| Dashboard del administrador | 5% | 100% | 5% | 97e70c4 |
| Programar visitas y entrevistas | 10% | 25% | 2.5% | be85b58 |
| Editar y eliminar mascotas del refugio | 5% | 0% | 0% | - |
| Solicitudes recibidas por el refugio | 5% | 0% | 0% | - |
| **Total** | **100%** | | **Avance: 82.5%** | |

## Funcionalidades nuevas desde el Hito 2

| Funcionalidad | Commit |
|---------------|--------|
| Columnas requisitos y foto en mascotas | 020ca8e |
| El refugio lista y publica mascotas en la base de datos | 1b07167 |
| Dashboard del refugio con datos reales | d8e2479 |
| El administrador aprueba o rechaza solicitudes en la base de datos | be85b58 |
| Dashboard del administrador con datos reales | 97e70c4 |

## Observaciones

- Programar visitas: el formulario ya lista las solicitudes aprobadas de la base de datos y valida los datos, pero la visita todavía no se guarda.
- Al aprobar una solicitud la mascota pasa a Adoptada; al rechazarla vuelve a Disponible.
