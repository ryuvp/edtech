
# API Laravel (MVP)

Base URL: /api

## Auth (Sanctum Bearer tokens)
- POST /auth/register
  Request:
  { "name": "string", "email": "string", "password": "string", "password_confirmation": "string" }
  Response:
  { "token": "string", "token_type": "Bearer", "user": {..} }

- POST /auth/login
  Request:
  { "email": "string", "password": "string" }
  Response:
  { "token": "string", "token_type": "Bearer", "user": {..} }

- POST /auth/logout (auth required)
  Response:
  { "ok": true }

- GET /auth/me (auth required)
  Response:
  { "user": {..} }

## Exams (auth required)
- GET /exams
  Response: lista paginada o simple (MVP simple permitido)

- POST /exams
  Request:
  { "level": "A1|A2|B1", "exam_type": "practice|evaluation", "topic": "string", "title": "string|null" }
  Response:
  { "exam": {..} }

- GET /exams/{id}
  Response:
  { "exam": {..}, "sections": [...], "assets": [...] }

- PATCH /exams/{id}
  Request (MVP):
  { "title": "string|null", "topic": "string", "level": "...", "exam_type": "..." }
  Response:
  { "exam": {..} }

## Generación IA (auth required)
- POST /exams/{id}/generate
  Comportamiento:
  - Si exam.status != draft -> 409
  - exam.status = generating
  - crear generation_request (queued)
  - encolar GenerateExamJob
  Response:
  { "status": "generating" }

## Edición de preguntas (auth required)
- PATCH /questions/{id}
  Request:
  { "question": "string", "answer_index": 0..3 }
  Response:
  { "question": {..} }

- PATCH /options/{id}
  Request:
  { "text": "string" }
  Response:
  { "option": {..} }

## Export PDF (auth required)
- POST /exams/{id}/export
  Request:
  { "include_answer_key": true|false }
  Response:
  { "pdf_url": "string" }

## Errores estándar
- 401 Unauthorized: sin token o token inválido
- 403 Forbidden: recurso no pertenece al usuario
- 404 Not Found: id inexistente
- 409 Conflict: estado inválido (ej: generar dos veces)
- 422 Unprocessable Entity: validación
