# API AI Service (FastAPI)

Base URL interna: / (expuesta como /ai/ por el reverse proxy si aplica)

## GET /health
Response:
{ "status": "ok" }

## POST /generate-exam
Request:
{
  "level": "A1|A2|B1",
  "topic": "string",
  "exam_type": "practice|evaluation",
  "prompt_version": "v1"
}

Response:
- JSON conforme a specs/03_exam_contract.json.md (sin texto extra)

Reglas:
- Siempre devolver JSON válido.
- Validar con Pydantic antes de responder.
- Si falla, responder 422 con detalle.

## POST /generate-tts
Request:
{
  "text": "string",
  "voice": "string (default)",
  "format": "mp3"
}

Response:
{
  "audio_url": "string",
  "duration_sec": number
}

Notas:
- Guardar audio en storage (S3/MinIO) o devolver URL a un bucket.
- En MVP se permite "mock audio_url" si aún no hay integración real.
