# Estados del Examen (MVP)

## Estados
- draft: creado, sin IA
- generating: IA en proceso (job en cola o corriendo)
- ready: IA generada y persistida
- edited: docente modificó contenido
- exported: PDF generado

## Transiciones
- draft -> generating: POST /api/exams/{id}/generate
- generating -> ready: GenerateExamJob termina OK
- generating -> draft: NO permitido (sin rollback en MVP)
- ready -> edited: cualquier PATCH de preguntas/opciones/secciones
- ready -> exported: POST /api/exams/{id}/export
- edited -> exported: POST /api/exams/{id}/export

## Restricciones
- No se puede generar IA si status != draft (retornar 409).
- Solo el dueño (user_id) puede ver/editar/exportar su examen (403 si no).
