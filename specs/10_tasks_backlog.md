# Backlog (MVP)

## Ticket 001 - Backend Auth (Sanctum Bearer)
- [ ] Instalar Sanctum
- [ ] Endpoints: register/login/logout/me
- [ ] Middleware auth:sanctum en rutas protegidas
- [ ] Generación de token y revocación en logout

## Ticket 002 - Backend CRUD Exams (draft)
- [ ] Migración exams
- [ ] Exam model + policies (owner)
- [ ] Endpoints: index/store/show/update

## Ticket 003 - AI Service base (mock)
- [ ] GET /health
- [ ] POST /generate-exam (mock JSON válido v1)
- [ ] Pydantic schema validation

## Ticket 004 - Generación end-to-end (mock)
- [ ] POST /exams/{id}/generate
- [ ] Job GenerateExamJob llama AI mock y persiste sections/questions/options
- [ ] Estado: draft->generating->ready

## Ticket 005 - TTS (mock->real)
- [ ] POST /generate-tts (mock)
- [ ] Guardar Asset audio_url
- [ ] Integración storage (MinIO/S3)

## Ticket 006 - Editor (frontend)
- [ ] Login page
- [ ] Dashboard list
- [ ] Create exam form
- [ ] Exam editor sections + questions/options
- [ ] Export PDF action

## Ticket 007 - Export PDF (backend)
- [ ] Generación PDF
- [ ] Guardar en storage y retornar pdf_url
