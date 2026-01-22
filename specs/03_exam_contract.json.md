# Contrato JSON del Examen (v1)

## Reglas generales
- El AI Service debe devolver JSON válido (sin texto adicional, sin markdown).
- Debe cumplir exactamente con este contrato.
- Idioma del contenido: inglés (en).
- Niveles permitidos (MVP): A1, A2, B1
- Tipos permitidos (MVP): practice, evaluation
- Cantidades fijas (MVP):
  - Reading: 1 passage + 5 preguntas (MCQ)
  - Grammar: 5 preguntas (MCQ)
  - Listening: 1 script + 3 preguntas (MCQ)

## Esquema (v1)
```json
{
  "meta": {
    "language": "en",
    "level": "A1",
    "topic": "Travel",
    "exam_type": "practice",
    "version": "v1"
  },
  "reading": {
    "passage": "string",
    "questions": [
      {
        "id": "string",
        "question": "string",
        "options": ["string", "string", "string", "string"],
        "answer_index": 0
      }
    ]
  },
  "grammar": {
    "questions": [
      {
        "id": "string",
        "question": "string",
        "options": ["string", "string", "string", "string"],
        "answer_index": 0
      }
    ]
  },
  "listening": {
    "script": "string",
    "questions": [
      {
        "id": "string",
        "question": "string",
        "options": ["string", "string", "string", "string"],
        "answer_index": 0
      }
    ]
  }
}
