# AI Execution Prompts (MVP) - Language Quiz
Estos prompts se ejecutan UNO por UNO. Antes de cada prompt, la IA debe leer TODO el directorio `/specs` y respetar el alcance del MVP.

Reglas globales (aplican a todos los prompts):
- No agregar features fuera de `specs/08_mvp_scope.md`.
- No cambiar contratos sin actualizar specs.
- Entregar siempre:
  1) lista de archivos creados/modificados (ruta)
  2) contenido completo de archivos nuevos/modificados
  3) comandos propuestos a ejecutar (YO los ejecutaré)
  4) verificación (curl / artisan / rutas)
- No ejecutar comandos destructivos.
- Todo debe funcionar en Docker Compose.

---

## PROMPT 000 - Confirmación de lectura de specs
**Objetivo:** asegurar que la IA entiende el alcance y stack antes de tocar código.

**Prompt a la IA:**
Lee todos los archivos del directorio `/specs`. Devuélveme:
1) resumen de 10 líneas del MVP (qué incluye / qué excluye),
2) lista de endpoints Laravel que implementarás primero,
3) lista de entidades y estados del examen.
NO escribas código aún.

**Verificación humana:**
- Debe mencionar Sanctum Bearer tokens, Vue+Pinia, FastAPI, Postgres+Redis.
- Debe listar estados: draft/generating/ready/edited/exported.

---

## PROMPT 001 - Backend: Instalar Sanctum y crear endpoints Auth
**Objetivo:** Auth completa en Laravel (register/login/logout/me) con Sanctum Bearer tokens.

**Prompt a la IA:**
Implementa `Ticket 001` según `specs/11_auth_and_roles.md` y `specs/04_api_laravel.md`:
- Instala Laravel Sanctum.
- Crea endpoints:
  - POST /api/auth/register
  - POST /api/auth/login
  - POST /api/auth/logout (auth:sanctum)
  - GET /api/auth/me (auth:sanctum)
- El login/register deben retornar:
  { token, token_type: "Bearer", user }
- Logout debe revocar el token actual.
- Usa validación de request.
- No agregues roles avanzados.
- Entregar archivos, código completo y comandos propuestos.

**Comandos a ejecutar:**
- composer require laravel/sanctum
- php artisan install:api
- php artisan migrate

**Verificación:**
- `php artisan route:list | grep auth`
- `curl` register/login y luego `curl -H "Authorization: Bearer ..."` a /auth/me
- logout revoca (me debe devolver 401 si reuso el token)

---

## PROMPT 002 - Backend: Middleware y manejo consistente de errores Auth
**Objetivo:** respuestas de error consistentes y protección correcta.

**Prompt a la IA:**
Mejora el Auth del Prompt 001:
- Asegura que rutas protegidas usan `auth:sanctum`.
- Devuelve 401 en token inválido.
- Mensajes JSON consistentes para 401/422.
- No cambies contratos.
- Entrega solo los cambios necesarios.

**Verificación:**
- Request a /auth/me sin token => 401 JSON
- Password incorrecto => 422 o 401 (definir y mantener consistente)

---

## PROMPT 003 - Backend: Migraciones y modelo Exam (draft)
**Objetivo:** crear base de datos mínima para exams.

**Prompt a la IA:**
Implementa tablas según `specs/06_database_schema.md`:
- exams
- exam_sections
- questions
- options
- generation_requests
- assets
Crea modelos Eloquent básicos: Exam, ExamSection, Question, Option, GenerationRequest, Asset.
Incluye enums o constantes para estados.
No implementes generación IA aún.
Entrega migraciones completas y modelos.

**Comandos propuestos:**
- php artisan make:migration ...
- php artisan migrate

**Verificación:**
- `php artisan migrate`
- Inspeccionar tablas (psql) opcional

---

## PROMPT 004 - Backend: Policies de ownership (seguridad mínima)
**Objetivo:** un usuario solo accede a sus propios exams.

**Prompt a la IA:**
Implementa ownership según specs:
- Policy para Exam (view/update/export/generate).
- Asegura 403 cuando user intenta acceder a exam de otro usuario.
- No agregues RBAC avanzado.
Entrega policy, registro en AuthServiceProvider o auto-discovery, y uso en controllers.

**Verificación:**
- crear exam con user A, intentar GET con token user B => 403

---

## PROMPT 005 - Backend: CRUD Exams endpoints
**Objetivo:** endpoints de examen funcionando.

**Prompt a la IA:**
Implementa endpoints en Laravel según `specs/04_api_laravel.md`:
- GET /api/exams
- POST /api/exams
- GET /api/exams/{id}
- PATCH /api/exams/{id}
Reglas:
- POST crea exam en status `draft`
- Validar level (A1/A2/B1) y exam_type (practice/evaluation)
- Respuestas JSON limpias
- Protegido con auth:sanctum
Entrega controllers, requests, rutas y pruebas mínimas si aplica.

**Verificación:**
- route:list
- curl create/list/show/update

---

## PROMPT 006 - AI Service: FastAPI base + Pydantic schema del contrato v1
**Objetivo:** tener /health y schema listos.

**Prompt a la IA:**
En `ai-service`, crea:
- GET /health -> {status:"ok"}
- Pydantic models que representen EXACTAMENTE `specs/03_exam_contract.json.md`
- Endpoint POST /generate-exam que por ahora devuelve un JSON MOCK válido (sin LLM) y pasa validación.
No agregues lógica extra.
Entrega archivos completos y comandos propuestos.

**Comandos propuestos:**
- pip install -r requirements.txt
- uvicorn app.main:app --host 0.0.0.0 --port 8000

**Verificación:**
- curl /health
- curl POST /generate-exam y validar estructura

---

## PROMPT 007 - Backend: Integración generación (mock) + Job + estados
**Objetivo:** draft -> generating -> ready usando AI mock.

**Prompt a la IA:**
Implementa:
- POST /api/exams/{id}/generate
- Job `GenerateExamJob`:
  - marca generation_request (running/succeeded/failed)
  - llama a AI Service /generate-exam
  - persiste exam_sections, questions, options
  - guarda raw_response_json en generation_requests
  - marca exam.status = ready
- Manejar errores con retry limitado.
- No implementar TTS aún.
Entrega código completo.

**Verificación:**
- Crear exam draft, llamar generate => status generating
- Esperar job => status ready
- GET exam/{id} devuelve sections/questions/options

---

## PROMPT 008 - AI Service: Endpoint TTS (mock) + contrato response
**Objetivo:** preparar audio_url sin integración real todavía.

**Prompt a la IA:**
Implementa POST /generate-tts en FastAPI:
- Request: {text, voice, format}
- Response: {audio_url, duration_sec}
En MVP, permitir audio_url mock (ej: http://storage.local/mock/....mp3).
Entrega implementación y pruebas simples.

**Verificación:**
- curl POST /generate-tts devuelve url y duration_sec

---

## PROMPT 009 - Backend: Integrar TTS en GenerateExamJob + Asset audio
**Objetivo:** guardar audio_url asociado al exam.

**Prompt a la IA:**
Modifica GenerateExamJob:
- Extrae listening.script
- Llama a AI Service /generate-tts
- Guarda Asset tipo audio con url + metadata (voice, duration)
- Devuelve exam listo con assets
No implementar storage real todavía (solo guardar url).

**Verificación:**
- generate exam => assets incluye audio

---

## PROMPT 010 - Backend: Export PDF (mínimo)
**Objetivo:** exportar examen a PDF y devolver pdf_url (mock o real).

**Prompt a la IA:**
Implementa POST /api/exams/{id}/export:
- Request: {include_answer_key: boolean}
- Genera PDF (puede ser mínimo) y devuelve pdf_url.
En MVP se permite pdf_url mock si aún no hay storage.
Guarda Asset tipo pdf + metadata include_answer_key.
Marca status exported.
Entrega código y comandos.

**Verificación:**
- export exam => status exported y assets pdf

---

## PROMPT 011 - Frontend: Setup base (router + shadcn-vue + tailwind + pinia)
**Objetivo:** base del frontend estable.

**Prompt a la IA:**
En `frontend`:
- Configura Tailwind + shadcn-vue
- Instala y configura Pinia
- Configura Vue Router con rutas:
  /login, /dashboard, /exams/new, /exams/:id
- Crea layout simple.
Entrega archivos modificados y comandos.

**Verificación:**
- `npm run dev`
- navegar rutas sin errores

---

## PROMPT 012 - Frontend: authStore + login page (Sanctum Bearer)
**Objetivo:** login funcional.

**Prompt a la IA:**
Implementa:
- authStore (Pinia): token, user, login(), register(), logout(), fetchMe()
- api client con interceptor que agrega Authorization Bearer
- Login page con shadcn-vue components
- Guardar token en localStorage (MVP)
- Redirigir a /dashboard al autenticar
No implementar roles avanzados.
Entrega código y comandos.

**Verificación:**
- login => token guardado, /dashboard accesible
- refresh => fetchMe funciona

---

## PROMPT 013 - Frontend: Dashboard (lista de exams) + crear examen
**Objetivo:** flujo docente base.

**Prompt a la IA:**
Implementa:
- ExamStore (Pinia) para listar/crear
- Dashboard con lista simple de exams
- Página /exams/new con formulario (level, topic, exam_type, title opcional)
- Botón crear y redirigir a /exams/:id
Entrega código.

**Verificación:**
- crear examen desde UI, se ve en lista

---

## PROMPT 014 - Frontend: Exam editor (ready) + generate button
**Objetivo:** generar y editar.

**Prompt a la IA:**
Implementa:
- Página /exams/:id
- Si status=draft: botón "Generar con IA" -> POST /exams/{id}/generate
- Polling hasta status=ready
- Mostrar secciones reading/grammar/listening + preguntas/options
- Permitir edición mínima (PATCH questions/options)
Entrega código.

**Verificación:**
- generar y ver contenido
- editar pregunta y persistir

---

## PROMPT 015 - Frontend: Export PDF + Descarga de Audio (Assets)

Objetivo:
Permitir desde la UI:
1) Exportar el examen a PDF, y
2) Descargar/abrir el PDF generado y el audio de listening (si existe) como assets del examen.

Alcance:
- Mantener MVP: sin LMS, sin pagos, sin gamificación.
- No implementar reproductor avanzado; solo abrir/descargar el archivo por URL.
- Usar `assets` devueltos por `GET /api/exams/{id}`.

Requisitos funcionales:
A) Exportar PDF
- En la pantalla /exams/:id agregar sección "Exportar".
- Checkbox `include_answer_key` (default false).
- Botón "Generar PDF" que llama:
  POST /api/exams/{id}/export
  body: { "include_answer_key": boolean }
- Mostrar feedback (toast) éxito/error.
- Tras exportar, refrescar el examen (GET /api/exams/{id}) para obtener el asset pdf.

B) Descargar PDF
- Si existe asset con type="pdf":
  - Mostrar botón "Descargar PDF"
  - Acción: abrir `asset.url` en nueva pestaña o forzar descarga (según navegador).
  - Mostrar metadata si existe (include_answer_key).

C) Audio (Listening)
- Si existe asset con type="audio":
  - Mostrar botón "Descargar Audio"
  - Acción: abrir `asset.url` en nueva pestaña o descargar.
  - Mostrar metadata si existe (duration_sec, voice, format).

Requisitos técnicos:
- Usar Pinia examStore para:
  - fetchExam(id)
  - exportPdf(id, includeAnswerKey)
- Asegurar que las llamadas usan Authorization Bearer.
- Manejo de errores:
  - 401 => redirigir a /login
  - 422/409 => mostrar mensaje claro

Entrega esperada:
1) Archivos modificados (rutas).
2) Código completo de componentes/páginas afectados.
3) Servicios API (exams.ts) con métodos:
   - exportPdf(examId, includeAnswerKey)
   - fetchExam(examId)
4) Verificación manual paso a paso.

Verificación:
- Exportar PDF desde UI => se recibe `pdf_url` (o se refresca assets) y aparece botón "Descargar PDF".
- Si el examen tiene asset audio => aparece botón "Descargar Audio" y abre/descarga URL.


---

## PROMPT 016 - Hardening MVP (rate limit + basic logging)
**Objetivo:** control de costos y estabilidad.

**Prompt a la IA:**
Implementa rate limit simple:
- límite de generaciones por usuario por mes (configurable)
- cache opcional por fingerprint
- logs de latency y estado en generation_requests
Entrega cambios mínimos.

**Verificación:**
- exceder límite => 429 o 403 con mensaje claro

## PROMPT 017 - Frontend: Branding (Title + Favicon)

Objetivo:
Configurar el nombre de la app en la pestaña y el favicon, según `specs/14_ui_polish_login_nav.md`.

Tareas:
1) Asegurar que el title base sea "Language Quiz" en `frontend/index.html`.
2) Agregar favicon (preferible `favicon.ico` o `favicon.svg`) en `frontend/public/`.
3) Referenciar favicon desde `frontend/index.html`.
4) No agregar librerías nuevas.

Entrega:
- Archivos modificados/creados con contenido completo.
- Comandos de verificación.

Verificación:
- Abrir http://localhost:5173/login
- Ver title correcto en la pestaña.
- Ver favicon visible.

## PROMPT 018 - Frontend: Navbar Auth Gating + Router Guards + Login UI Polish

Objetivo:
Corregir navegación visible sin sesión y mejorar el look&feel de la página de login, según `specs/14_ui_polish_login_nav.md`.

Tareas obligatorias:
A) Navbar gating:
- El Navbar debe mostrar links internos (Dashboard/Nuevo examen/Salir) SOLO si authStore.isAuthenticated = true.
- Si NO autenticado, ocultar esos links.

B) Router guards:
- Marcar rutas protegidas con meta.requiresAuth = true:
  - /dashboard
  - /exams/new
  - /exams/:id
- Implementar beforeEach:
  - si requiresAuth y no autenticado -> /login
  - si va a /login y autenticado -> /dashboard

C) Login page UI polish:
- Ajustar estilos Tailwind/shadcn-vue:
  - fondo con gradiente suave
  - cards con border + shadow + rounded-2xl
  - botón primario con acento (indigo recomendado)
- No introducir nuevas librerías ni cambiar arquitectura.

Requisitos técnicos:
- Usar Pinia (authStore) como fuente de verdad del estado de sesión.
- No mover lógica de auth al frontend (solo UI + redirect).
- No cambiar endpoints backend.

Entrega:
1) Lista de archivos modificados con rutas.
2) Contenido completo de cada archivo modificado.
3) Pasos de verificación manual.

Verificación:
- En /login sin token:
  - Navbar NO muestra Dashboard/Nuevo examen/Salir.
- Login exitoso:
  - redirige a /dashboard
  - Navbar muestra Dashboard/Nuevo examen/Salir.
- Acceder manualmente a /dashboard sin token:
  - redirige a /login.
- UI login se ve con acento y profundidad (no B/N plano).

## PROMPT 019 - Frontend: Dashboard UI + User Avatar Dropdown + Asset Actions

Objetivo:
Mejorar la experiencia visual y funcional del dashboard según:
- specs/15_ui_dashboard_polish.md

Tareas:

A) Navbar:
- Reemplazar botones por avatar dropdown de usuario.
- Avatar con imagen o iniciales.
- Dropdown con:
  - Nombre
  - Email
  - Dashboard
  - Nuevo examen
  - Salir

B) Dashboard Header:
- Saludo personalizado ("Hola, {nombre}")
- Título "Tus exámenes"
- Botón primario "Crear examen"

C) Exam Cards:
- Estilo más vivo:
  - rounded-xl
  - shadow suave
  - hover effect
- Mostrar:
  - Nivel
  - Título
  - Estado con badge de color semántico
- Card o CTA claramente clickeable para abrir editor

D) Acciones rápidas por asset:
- Si exam.status === "exported":
  - Si existe asset type="pdf":
    - mostrar icono de PDF
    - al click abrir/descargar asset.url
  - Si existe asset type="audio":
    - mostrar icono de audio
    - al click abrir/descargar asset.url
- Agregar tooltip descriptivo a cada icono.
- No mostrar iconos si el examen no está exportado.

E) Empty State:
- Mostrar mensaje amigable y botón "Crear examen" si no hay exams.

Requisitos:
- Usar Pinia (authStore, examStore).
- Usar assets devueltos por GET /api/exams.
- No cambiar backend.
- No agregar nuevas librerías UI.

Entrega:
1) Archivos modificados.
2) Código completo.
3) Verificación manual paso a paso.

Verificación:
- Dashboard muestra avatar dropdown.
- Cards muestran badges de estado.
- Exams exportados muestran iconos de descarga PDF/audio.
- Click en iconos descarga/abre archivo correctamente.


## PROMPT 020 - AI Service: Preparación para IA real (sin activar)

Objetivo:
Preparar `ai-service` (FastAPI) para poder usar un proveedor de LLM real en el futuro, SIN activarlo aún.
Debe mantenerse el comportamiento actual (mock) por defecto, pero con arquitectura lista y configurable por .env.

Referencias obligatorias:
- specs/03_exam_contract.json.md (contrato JSON v1)
- specs/05_api_ai_service.md (endpoints)
- specs/09_coding_rules.md (reglas)
- specs/10_tasks_backlog.md (tickets)
- specs/11_auth_and_roles.md (solo referencia general)
- specs/08_mvp_scope.md

Requisitos:
1) Mantener endpoints existentes:
   - GET /health
   - POST /generate-exam
   - POST /generate-tts
2) Mantener salida EXACTA del contrato v1 para /generate-exam.
3) Implementar estructura de proyecto para prompts versionados:
   ai-service/app/core/prompts/v1/
     - exam_prompt.md
     - exam_constraints.md (o json/yaml si prefieres)
4) Implementar una capa de abstracción para LLM:
   - `app/core/services/llm_client.py` con interfaz simple:
     - generate(prompt: str) -> str
   - Dos implementaciones:
     - MockLLMClient (por defecto)
     - RealLLMClient (placeholder, NO debe llamar a internet todavía)
5) Implementar configuración por variables de entorno:
   - LLM_PROVIDER (default: "mock")
   - LLM_MODEL (default: "unset")
   - LLM_TEMPERATURE (default: 0.2)
   - LLM_MAX_TOKENS (default: 1200)
   - LLM_TIMEOUT_SEC (default: 30)
   - LLM_API_KEY (vacío por defecto)
6) Implementar logging/telemetría mínima por request:
   - latency_ms
   - prompt_version
   - provider usado (mock/real)
   - errores (si ocurren)
   Nota: por ahora solo logs en consola (stdout). No DB.
7) Validación estricta:
   - El resultado final del /generate-exam debe validarse con Pydantic (schema v1).
   - Si falla validación, devolver 422 con detalle.
8) Agregar un "feature flag" para activar modo real:
   - Si LLM_PROVIDER != "mock" pero LLM_API_KEY está vacío -> retornar 500 con mensaje claro:
     "LLM provider configured but API key missing"
   - No implementar llamadas reales a proveedores todavía (solo preparar el código).
9) No agregar librerías innecesarias.
   - Se permite agregar una librería de settings (pydantic-settings) si es útil, pero no obligatorio.
10) No romper compatibilidad con el mock actual.

Entrega:
A) Lista de archivos creados/modificados (ruta).
B) Contenido completo de archivos nuevos/modificados.
C) Explicación breve de cómo cambiar entre mock y real (solo variables de entorno).
D) Comandos propuestos para ejecutar/verificar:
   - curl a /health
   - curl POST /generate-exam
   - logs visibles con provider=mock

Verificación:
1) Con LLM_PROVIDER=mock (default), /generate-exam sigue funcionando como antes.
2) Logs muestran:
   - provider=mock
   - prompt_version=v1
   - latency_ms
3) Si LLM_PROVIDER=real y LLM_API_KEY vacío:
   - /generate-exam responde error claro (500) indicando falta API key.
4) El JSON final siempre cumple el contrato v1 (Pydantic).

## PROMPT 021 - AI Service: Activar IA real para generación de exámenes (v1)

Objetivo:
Implementar generación real de exámenes usando un proveedor LLM (OpenAI o Azure OpenAI),
reemplazando el mock cuando LLM_PROVIDER != "mock", sin romper el contrato JSON v1.

Alcance:
- Activar únicamente generación de texto (/generate-exam).
- Mantener TTS como mock (no tocar).
- Usar prompts versionados existentes (v1).
- NO modificar backend Laravel.
- NO cambiar el contrato JSON.

Proveedor:
- Implementar soporte para OpenAI (API oficial).
- El código debe permitir Azure OpenAI con cambios mínimos (comentados).

Modelo recomendado:
- gpt-4.1-mini (o equivalente estable)
- Usar JSON mode o instrucciones estrictas para salida estructurada.

Requisitos técnicos obligatorios:

1) Implementar RealLLMClient:
   - Leer variables:
     - LLM_PROVIDER
     - LLM_MODEL
     - LLM_API_KEY
     - LLM_TEMPERATURE
     - LLM_MAX_TOKENS
     - LLM_TIMEOUT_SEC
   - Usar timeout y manejo de excepciones.
   - NO hardcodear API key.

2) Prompt construction:
   - Combinar:
     - exam_prompt.md
     - exam_constraints.md
     - JSON schema v1
   - Incluir instrucciones explícitas:
     - "Return ONLY valid JSON"
     - "No markdown"
     - "No explanations"

3) Llamada a LLM:
   - Usar temperatura baja (0.2–0.4).
   - max_tokens configurable.
   - Reintentos: máximo 2 (solo en errores transitorios).
   - Medir latency_ms.

4) Validación:
   - Parsear respuesta como JSON.
   - Validar con Pydantic schema v1.
   - Si falla:
     - loggear error
     - devolver HTTP 422 con detalle
     - NO retornar texto crudo al cliente

5) Logging mínimo (stdout):
   - provider
   - model
   - latency_ms
   - tokens_used (si disponible)
   - prompt_version
   - error (si ocurre)

6) Feature flag:
   - Si LLM_PROVIDER == "mock" → usar MockLLMClient
   - Si LLM_PROVIDER != "mock" y API key válida → usar RealLLMClient
   - Si API key falta → error claro (500)

7) Seguridad:
   - Nunca loggear el API key.
   - Nunca retornar prompts al cliente.

Entrega:
A) Archivos modificados/creados (rutas).
B) Código completo de RealLLMClient.
C) Ejemplo de configuración `.env` para activar IA real.
D) Pasos de verificación manual.

Verificación:
1) Con LLM_PROVIDER=mock → comportamiento idéntico al actual.
2) Con LLM_PROVIDER=openai y API key válida:
   - /generate-exam genera contenido real.
   - JSON cumple contrato v1.
3) Logs muestran:
   - provider=openai
   - model usado
   - latency_ms
4) Si IA devuelve basura:
   - el endpoint responde 422 (no 200).

## PROMPT 022 — TTS real + guardar audio

Objetivo:
Reemplazar el TTS mock y generar audio MP3 real usando OpenAI Text-to-Speech.
El endpoint /generate-tts debe devolver una URL real reproducible (no mock).

Referencias:
- specs/05_api_ai_service.md (contract: audio_url, duration_sec)
- main.py actual (FastAPI)
- Mantener response_model GenerateTTSResponse

Requisitos:
1) Instalar dependencia `openai` en requirements.txt.
2) Leer API key desde env (OPENAI_API_KEY).
3) Implementar TTS real usando OpenAI Text-to-Speech (speech endpoint).
4) Guardar el mp3 generado en `app/public/audio/` con nombre único:
   - listening_<uuid>.mp3
5) Exponer archivos estáticos:
   - montar StaticFiles en /static para directory "app/public"
   - URL final debe ser: http://localhost:8000/static/audio/<file>.mp3
6) /generate-tts debe devolver:
   { "audio_url": "...", "duration_sec": <estimado o calculado> }
   (duración puede ser estimada por palabras si no hay metadata)
7) Manejo de errores:
   - si falta OPENAI_API_KEY -> 500 claro
   - si falla la llamada -> 502 o 500 con detalle, sin exponer secretos
8) No romper /generate-exam.

Entrega:
- Archivos modificados con contenido completo.
- Comandos propuestos:
  - pip install -r requirements.txt
  - levantar uvicorn
  - curl de prueba
- Verificación:
  - POST /generate-tts devuelve audio_url real
  - abrir audio_url reproduce y tiene duración > 0 (no 0:00)


## PROMPT 023 — PDF real desde contenido del examen

Objetivo: reemplazar export mock por PDF real guardado en /storage.

Tareas:
- Instalar barryvdh/laravel-dompdf.
- Crear vista resources/views/pdf/exam.blade.php con contenido del examen.
- Modificar ExamController@export:
  - renderizar PDF real desde DB (sections/questions/options)
  - guardar en storage/app/public/exams/{uuid}.pdf
  - retornar url pública: {APP_URL}/storage/exams/{uuid}.pdf
  - crear Asset tipo pdf con esa url
  - mantener metadata include_answer_key
- Asegurar php artisan storage:link.

Verificación:
- export retorna pdf_url que abre un PDF con contenido real (no “Mock Exam PDF”).

