<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useExamStore } from '@/stores/examStore'
import { useAuthStore } from '@/stores/authStore'

const examStore = useExamStore()
const authStore = useAuthStore()

const greetingName = computed(() => authStore.user?.name?.split(' ')[0] || 'docente')

const statusStyles: Record<string, string> = {
  draft: 'bg-gray-100 text-gray-600',
  generating: 'bg-blue-100 text-blue-700',
  ready: 'bg-emerald-100 text-emerald-700',
  edited: 'bg-amber-100 text-amber-700',
  exported: 'bg-violet-100 text-violet-700',
}

function getAssetsByType(exam: (typeof examStore.exams)[number], type: 'pdf' | 'audio') {
  const assets = (exam as { assets?: Array<{ type: string; url: string }> }).assets
  return assets?.find((asset) => asset.type === type)
}

onMounted(() => {
  examStore.loadExams()
})
</script>

<template>
  <section class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm text-muted-foreground">Hola, {{ greetingName }}</p>
        <h1 class="mt-1 text-3xl font-semibold">Tus examenes</h1>
      </div>
      <RouterLink
        to="/exams/new"
        class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
      >
        Crear examen
      </RouterLink>
    </div>

    <div v-if="examStore.exams.length" class="grid gap-5 md:grid-cols-3">
      <article
        v-for="exam in examStore.exams"
        :key="exam.id"
        class="group relative rounded-xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
      >
        <RouterLink :to="`/exams/${exam.id}`" class="absolute inset-0 z-0" aria-label="Abrir examen" />
        <div class="relative z-10 flex items-center justify-between">
          <p class="text-xs uppercase tracking-[0.2em] text-muted-foreground">Nivel {{ exam.level }}</p>
          <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="statusStyles[exam.status]">
            {{ exam.status }}
          </span>
        </div>
        <h2 class="relative z-10 mt-4 text-lg font-semibold">
          {{ exam.title || 'Examen sin titulo' }}
        </h2>
        <p class="relative z-10 mt-2 text-sm text-muted-foreground">
          Tema: {{ exam.topic }}
        </p>

        <div v-if="exam.status === 'exported'" class="relative z-10 mt-4 flex items-center gap-3">
          <a
            v-if="getAssetsByType(exam, 'pdf')"
            :href="getAssetsByType(exam, 'pdf')?.url"
            class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-white text-primary shadow-sm hover:bg-muted"
            title="Descargar PDF"
            target="_blank"
            rel="noreferrer"
          >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z" />
              <path d="M14 3v5h5" />
              <path d="M9 17h6" />
              <path d="M9 13h6" />
            </svg>
          </a>
          <a
            v-if="getAssetsByType(exam, 'audio')"
            :href="getAssetsByType(exam, 'audio')?.url"
            class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-white text-primary shadow-sm hover:bg-muted"
            title="Escuchar audio"
            target="_blank"
            rel="noreferrer"
          >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M11 5l6-2v16l-6-2V5z" />
              <path d="M5 9v6h6V9H5z" />
              <path d="M19 8a4 4 0 0 1 0 8" />
            </svg>
          </a>
        </div>
        <div class="relative z-10 mt-4 text-sm font-medium text-primary">
          Abrir editor →
        </div>
      </article>
    </div>
    <div v-else class="rounded-2xl border border-dashed border-border bg-white/60 p-10 text-center">
      <p class="text-sm text-muted-foreground">Todavia no tienes examenes. Crea el primero.</p>
      <RouterLink
        to="/exams/new"
        class="mt-4 inline-flex rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
      >
        Crear examen
      </RouterLink>
    </div>
  </section>
</template>
