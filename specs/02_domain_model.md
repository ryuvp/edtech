# Modelo de Dominio (MVP)

## Entidades principales
- User (docente)
- Exam (examen)
- ExamSection (reading | grammar | listening)
- Question (MCQ)
- Option (opción)
- GenerationRequest (trazabilidad de IA)
- Asset (audio/pdf)

## Reglas del dominio
- Un User crea muchos Exams.
- Un Exam tiene 3 secciones: reading, grammar, listening.
- Cada sección contiene preguntas MCQ.
- Listening incluye script + audio asociado (Asset tipo audio).
- El docente puede editar todo el contenido luego de generar IA.
- El docente puede exportar a PDF el examen y opcionalmente la clave.

## Roles (MVP)
- Rol único por defecto: teacher
- No hay jerarquías adicionales en MVP
