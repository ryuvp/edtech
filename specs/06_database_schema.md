# Esquema de Base de Datos (MVP)

## Tabla: users
Campos base de Laravel + (opcional) role (si no usas tabla de roles en MVP).

## Tabla: exams
- id (pk)
- user_id (fk users)
- title (nullable)
- topic (string)
- level (enum A1|A2|B1)
- exam_type (enum practice|evaluation)
- status (enum draft|generating|ready|edited|exported)
- created_at, updated_at

## Tabla: exam_sections
- id (pk)
- exam_id (fk exams)
- type (enum reading|grammar|listening)
- content (TEXT)   # reading.passage o listening.script; grammar puede quedar null
- created_at, updated_at

## Tabla: questions
- id (pk)
- exam_id (fk exams)
- section_type (enum reading|grammar|listening)
- external_id (string) # id del JSON (opcional pero recomendado)
- question (TEXT)
- answer_index (smallint 0..3)
- sort_order (int)
- created_at, updated_at

## Tabla: options
- id (pk)
- question_id (fk questions)
- text (TEXT)
- sort_order (int 0..3)
- created_at, updated_at

## Tabla: generation_requests
- id (pk)
- exam_id (fk exams)
- status (queued|running|succeeded|failed)
- prompt_version (string)
- latency_ms (int nullable)
- raw_response_json (JSONB nullable)
- tokens_used (int nullable)
- cost_estimate (numeric nullable)
- error_message (TEXT nullable)
- created_at, updated_at

## Tabla: assets
- id (pk)
- exam_id (fk exams)
- type (audio|pdf)
- url (TEXT)
- metadata (JSONB nullable) # duration, voice, include_answer_key, etc.
- created_at, updated_at

## Índices recomendados (MVP)
- exams.user_id
- questions.exam_id
- generation_requests.exam_id
- assets.exam_id
