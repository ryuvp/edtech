# Dashboard UI Polish - Post MVP

## Objetivos
1) Reemplazar menú textual por avatar dropdown de usuario.
2) Mejorar cards del dashboard para que sean más vivas y accionables.
3) Mantener diseño sobrio, moderno y profesional.

## Navbar (User Menu)
- Mostrar avatar circular a la derecha:
  - Si user.avatar existe → usar imagen
  - Si no → iniciales del nombre
- Al hacer click:
  - Mostrar dropdown con:
    - Nombre del usuario
    - Email
    - Acción: Salir
- Inspiración visual: Google account menu.

## Dashboard Header
- Mostrar saludo corto: "Hola, {nombre}"
- Título: "Tus exámenes"
- Botón primario: "Crear examen"

## Exam Cards
- Cards con:
  - Borde redondeado (rounded-xl)
  - Sombra suave
  - Hover effect
- Mostrar:
  - Nivel (A1, A2, etc.)
  - Título
  - Estado con badge de color
- Toda la card o botón visible debe abrir el editor.

## Estados visuales
- draft → gris
- generating → azul
- ready → verde
- exported → violeta

## Empty State
- Si no hay exámenes:
  - Mensaje amigable
  - Botón "Crear examen"

## No objetivos
- No dark mode
- No animaciones complejas
- No filtros avanzados todavía

## Exam Cards - Acciones rápidas

Si exam.status === "exported" y el examen tiene assets asociados:

- Mostrar iconos de descarga dentro de la card:
  - PDF → icono documento
  - Audio → icono speaker
- Cada icono debe:
  - abrir o descargar el archivo vía asset.url
  - tener tooltip descriptivo

Reglas:
- No mostrar iconos si el examen no está exportado.
- No mostrar iconos si el asset no existe.
- Las acciones no deben interferir con el click principal de la card (abrir editor).

