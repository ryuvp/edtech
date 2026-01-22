# Reglas para desarrollar con IA (obligatorio)

## Reglas generales
1. Antes de escribir código, leer TODO el directorio /specs.
2. No agregar features fuera de specs/08_mvp_scope.md.
3. No cambiar contratos JSON (specs/03) sin actualizar specs y el schema.
4. Frontend sin lógica de negocio (solo UX y estado UI).
5. Laravel controla estados, seguridad, persistencia y rate-limit.
6. FastAPI devuelve JSON válido (sin texto adicional) y valida con Pydantic.
7. Manejar errores y timeouts en llamadas a IA/TTS.
8. No refactors globales no solicitados.
9. Todo debe ejecutar en Docker Compose (modo dev permitido).

## Convenciones
- Rutas API bajo /api (Laravel).
- Auth vía Bearer token en header:
  Authorization: Bearer <token>
- Estados del examen solo según specs/07.
- Nombres consistentes: exam, section, question, option, asset.

## Política de comandos (IA)
La IA puede PROPONER comandos, pero NO ejecutar acciones destructivas sin autorización explícita.
Comandos permitidos (propuestos):
- composer require / composer install / php artisan ...
- npm install / npm run ...
- pip install ...
- migraciones y seeders (artisan)
Comandos prohibidos sin confirmación explícita:
- rm -rf, drop database, prune volumes, operaciones destructivas del host
