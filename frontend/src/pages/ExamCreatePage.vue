<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Input from '@/components/ui/input/Input.vue'
import Button from '@/components/ui/button/Button.vue'
import { useExamStore } from '@/stores/examStore'

const router = useRouter()
const examStore = useExamStore()

const title = ref('')
const topic = ref('')
const level = ref<'A1' | 'A2' | 'B1'>('A1')
const examType = ref<'practice' | 'evaluation'>('practice')
const errorMessage = ref('')

async function onSubmit() {
  errorMessage.value = ''
  try {
    const exam = await examStore.createExam({
      title: title.value || null,
      topic: topic.value,
      level: level.value,
      exam_type: examType.value,
    })
    await router.push(`/exams/${exam.id}`)
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo crear el examen'
  }
}
</script>

<template>
  <section class="max-w-3xl space-y-6">
    <div>
      <p class="text-xs uppercase tracking-[0.3em] text-muted-foreground">Nuevo examen</p>
      <h1 class="mt-2 text-3xl font-semibold">Configura la evaluacion</h1>
    </div>

    <form class="grid gap-4 rounded-2xl border border-border bg-white p-6 shadow-sm" @submit.prevent="onSubmit">
      <label class="grid gap-2 text-sm">
        Titulo (opcional)
        <Input v-model="title" type="text" placeholder="Unit 5 - Routines" />
      </label>
      <label class="grid gap-2 text-sm">
        Tema
        <Input v-model="topic" type="text" placeholder="Daily life" />
      </label>
      <div class="grid gap-4 md:grid-cols-2">
        <label class="grid gap-2 text-sm">
          Nivel
          <select v-model="level" class="h-10 rounded-lg border border-border bg-transparent px-3 text-sm">
            <option value="A1">A1</option>
            <option value="A2">A2</option>
            <option value="B1">B1</option>
          </select>
        </label>
        <label class="grid gap-2 text-sm">
          Tipo
          <select v-model="examType" class="h-10 rounded-lg border border-border bg-transparent px-3 text-sm">
            <option value="practice">practice</option>
            <option value="evaluation">evaluation</option>
          </select>
        </label>
      </div>
      <p v-if="errorMessage" class="text-sm text-red-600">{{ errorMessage }}</p>
      <Button class="mt-2 w-full md:w-auto" :disabled="examStore.loading || !topic">
        {{ examStore.loading ? 'Creando...' : 'Crear examen' }}
      </Button>
    </form>
  </section>
</template>
