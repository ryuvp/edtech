# UI Polish (Login + Navbar + Branding) - Post MVP

## Objetivos
1) Corregir branding: nombre de app en pestaña + favicon.
2) Evitar que el Navbar muestre navegación interna si no hay sesión.
3) Mejorar look&feel: evitar “blanco y negro muerto” con un estilo sobrio y moderno.

## Branding
- El title base debe ser: "Language Quiz"
- Debe existir favicon (svg o ico) en frontend/public y referenciado en frontend/index.html

## Navbar behavior (Auth gating)
- Si NO está autenticado:
  - Mostrar solo: logo/nombre (izquierda)
  - Opcional: link "Iniciar sesión"
  - NO mostrar: Dashboard, Nuevo examen, Salir
- Si SÍ está autenticado:
  - Mostrar: Dashboard, Nuevo examen, Salir

## Router guards (Auth protection)
- Rutas protegidas deben requerir sesión:
  - /dashboard
  - /exams/new
  - /exams/:id
- Si usuario NO autenticado intenta acceder a rutas protegidas -> redirigir a /login
- Si usuario autenticado visita /login -> redirigir a /dashboard

## UI theme (MVP polish)
- Mantener Tailwind + shadcn-vue
- Agregar una estética “sobria con acento”:
  - Fondo: gradiente suave (slate-50 -> white)
  - Cards: borde sutil + shadow suave + rounded-2xl
  - Acento: 1 color (indigo recomendado)
- No introducir frameworks UI adicionales.

## No objetivos
- No rediseño completo
- No dark mode todavía
- No animaciones complejas
