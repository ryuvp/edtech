# Frontend UI (MVP)

## Librerías
- Vue 3 + Vite + TypeScript
- Pinia para estado global
- TailwindCSS
- shadcn-vue como librería de componentes
- Prohibido instalar otras UI frameworks (Vuetify, PrimeVue, Quasar) en MVP

## Estilo
- Dashboard sobrio, orientado a docentes
- Componentes: Button, Input, Select, Textarea, Card, Tabs, Table, Dialog, Toast
- Formularios claros, sin gamificación

## Estructura recomendada
src/
  pages/ (Login, Dashboard, ExamCreate, ExamEditor)
  components/ (reutilizables)
  stores/ (authStore, examStore)
  services/ (api client, auth api, exams api)
  router/

## Estado global
- authStore: token + user
- examStore: lista de exams y exam actual

## Navegación MVP
- /login
- /dashboard
- /exams/new
- /exams/:id
