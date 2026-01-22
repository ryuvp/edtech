# Arquitectura Técnica (MVP)

## Stack no negociable
- Frontend: Vue 3 + Vite + TypeScript + Pinia
- UI: Tailwind + shadcn-vue (sin otras librerías UI)
- Backend API: Laravel 11 (REST)
- Auth: Laravel Sanctum (Bearer tokens)
- IA: Python + FastAPI (microservicio separado)
- DB: PostgreSQL
- Cache/Queue: Redis (Laravel queues)
- Storage: S3 compatible (MinIO local) para audios y PDFs
- Infra MVP: Docker Compose + Nginx reverse proxy (modo dev permitido)

## Principios de arquitectura
1. Velocidad de desarrollo > perfección
2. Contratos estables entre servicios (no romper JSON)
3. IA encapsulada en FastAPI (prompts + schema validation + normalización)
4. Laravel es la fuente de verdad (estados, persistencia, seguridad, rate-limit)
5. Frontend NO contiene lógica de negocio (solo UX/estado UI)

## Responsabilidades
- Vue: UI docente, flujo de creación/edición/exportación, manejo de token y estado local
- Laravel: auth, CRUD, estados, jobs de IA, persistencia, export PDF, rate limiting
- FastAPI: generación de examen (LLM), generación de audio (TTS), validación de schema, versionado de prompts

## Flujo: Generación de examen (alto nivel)
1) Vue crea examen (draft)
2) Vue solicita generación IA
3) Laravel marca "generating" + encola Job (Redis)
4) Worker llama FastAPI /generate-exam (LLM) y /generate-tts (TTS)
5) Worker persiste secciones/preguntas/opciones y guarda assets (audio_url)
6) Laravel marca "ready"
7) Vue permite editar y exportar
