# Auth y Roles (MVP)

## Auth: Laravel Sanctum (Bearer tokens)
- Se usará Sanctum con tokens tipo "Personal Access Token" (Bearer).
- Frontend almacenará el token en localStorage (MVP) y lo enviará en cada request.
- No se usará auth por cookies en MVP.

## Endpoints
- POST /api/auth/register -> retorna token + user
- POST /api/auth/login -> retorna token + user
- POST /api/auth/logout -> revoca token actual
- GET /api/auth/me -> retorna user actual

## Header requerido
Authorization: Bearer <token>

## Roles (MVP)
- Rol único: teacher.
- Asignación automática en register:
  - user.role = teacher (en MVP simple), o
  - si se instala Spatie en etapa posterior, se asigna rol "teacher" por defecto.

## Reglas de seguridad
- Un usuario solo puede acceder a sus propios exams (owner policy).
- Cualquier intento de acceso cruzado: 403.

## Frontend (Pinia)
- authStore:
  - token (string|null)
  - user (object|null)
  - isAuthenticated (computed)
  - login(), register(), logout(), fetchMe()
- Interceptor HTTP (Axios o fetch wrapper):
  - añade Authorization header si token existe
  - maneja 401 (limpia token y redirige a login)

## Nota MVP
- No hay refresh tokens en MVP.
- Si se requiere más adelante, se planifica como mejora post-validación.
