<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import Button from '@/components/ui/button/Button.vue'
import Input from '@/components/ui/input/Input.vue'
import { exportExam, fetchExam, generateExam, type Asset, type Exam, type ExamSection } from '@/services/exams'
import { updateOption, updateQuestion } from '@/services/questions'

const route = useRoute()
const exam = ref<Exam | null>(null)
const sections = ref<ExamSection[]>([])
const assets = ref<Asset[]>([])
const loading = ref(false)
const errorMessage = ref('')
const poller = ref<number | null>(null)
const includeAnswerKey = ref(false)
const exporting = ref(false)
const pdfUrl = ref('')

const examId = computed(() => Number(route.params.id))
const isDraft = computed(() => exam.value?.status === 'draft')
const isGenerating = computed(() => exam.value?.status === 'generating')
const canEdit = computed(() => ['ready', 'edited'].includes(exam.value?.status ?? ''))

function setExamData(response: { exam: Exam; sections: ExamSection[]; assets: Asset[] }) {
  exam.value = response.exam
  sections.value = response.sections
  assets.value = response.assets
}

async function loadExam() {
  loading.value = true
  errorMessage.value = ''
  try {
    const response = await fetchExam(examId.value)
    setExamData(response)
    if (response.exam.status === 'generating') {
      startPolling()
    }
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo cargar el examen'
  } finally {
    loading.value = false
  }
}

async function onGenerate() {
  if (!exam.value) return
  errorMessage.value = ''
  try {
    await generateExam(exam.value.id)
    exam.value.status = 'generating'
    startPolling()
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo generar el examen'
  }
}

async function onExport() {
  if (!exam.value) return
  errorMessage.value = ''
  exporting.value = true
  try {
    const response = await exportExam(exam.value.id, {
      include_answer_key: includeAnswerKey.value,
    })
    pdfUrl.value = response.pdf_url
    exam.value.status = 'exported'
    window.open(response.pdf_url, '_blank')
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo exportar el PDF'
  } finally {
    exporting.value = false
  }
}

async function onSaveQuestion(question: ExamSection['questions'][number]) {
  try {
    await updateQuestion(question.id, {
      question: question.question,
      answer_index: question.answer_index,
    })
    if (exam.value?.status === 'ready') {
      exam.value.status = 'edited'
    }
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo guardar la pregunta'
  }
}

async function onSaveOption(option: ExamSection['questions'][number]['options'][number]) {
  try {
    await updateOption(option.id, {
      text: option.text,
    })
    if (exam.value?.status === 'ready') {
      exam.value.status = 'edited'
    }
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo guardar la opcion'
  }
}

function startPolling() {
  if (poller.value) return
  poller.value = window.setInterval(async () => {
    try {
      const response = await fetchExam(examId.value)
      setExamData(response)
      if (response.exam.status === 'ready') {
        stopPolling()
      }
    } catch {
      stopPolling()
    }
  }, 3000)
}

function stopPolling() {
  if (poller.value) {
    window.clearInterval(poller.value)
    poller.value = null
  }
}

onMounted(loadExam)
onBeforeUnmount(stopPolling)
</script>

<template>
  <section class="space-y-6">
    <div class="rounded-2xl border border-border bg-white p-6 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <p class="text-xs uppercase tracking-[0.3em] text-muted-foreground">Editor</p>
          <h1 class="mt-2 text-3xl font-semibold">
            {{ exam?.title || 'Examen en revision' }}
          </h1>
          <p class="mt-2 text-sm text-muted-foreground">
            Estado: {{ exam?.status || '...' }}
          </p>
        </div>
        <div class="flex items-center gap-3">
          <Button v-if="isDraft" variant="outline" :disabled="loading || isGenerating" @click="onGenerate">
            {{ isGenerating ? 'Generando...' : 'Generar con IA' }}
          </Button>
          <Button v-else variant="outline" :disabled="true">Generar con IA</Button>
          <Button :disabled="exporting || isGenerating" @click="onExport">
            {{ exporting ? 'Exportando...' : 'Exportar PDF' }}
          </Button>
        </div>
      </div>
      <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
        <label class="flex items-center gap-2">
          <input v-model="includeAnswerKey" type="checkbox" class="h-4 w-4 rounded border-border" />
          Incluir clave de respuestas
        </label>
        <a v-if="pdfUrl" :href="pdfUrl" class="text-primary underline" target="_blank" rel="noreferrer">
          Abrir PDF
        </a>
      </div>
      <p v-if="errorMessage" class="mt-4 text-sm text-red-600">{{ errorMessage }}</p>
    </div>

    <div v-if="isGenerating" class="rounded-2xl border border-dashed border-border bg-white/60 p-6">
      <p class="text-sm text-muted-foreground">Generando contenido... actualizando automaticamente.</p>
    </div>

    <div v-if="assets.length" class="rounded-2xl border border-border bg-white p-6 shadow-sm">
      <h2 class="text-lg font-semibold">Assets</h2>
      <ul class="mt-3 space-y-2 text-sm text-muted-foreground">
        <li v-for="asset in assets" :key="asset.id">
          {{ asset.type }}: <a :href="asset.url" class="text-primary underline">abrir</a>
        </li>
      </ul>
    </div>

    <div v-if="sections.length" class="space-y-6">
      <article
        v-for="section in sections"
        :key="section.id"
        class="rounded-2xl border border-border bg-white p-6 shadow-sm"
      >
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold capitalize">{{ section.type }}</h2>
          <span class="text-xs uppercase tracking-[0.2em] text-muted-foreground">
            {{ section.questions.length }} preguntas
          </span>
        </div>
        <p v-if="section.content" class="mt-3 text-sm text-muted-foreground">{{ section.content }}</p>

        <div v-if="section.questions.length" class="mt-5 space-y-6">
          <div v-for="question in section.questions" :key="question.id" class="rounded-xl border border-border p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <p class="text-sm font-semibold">Pregunta {{ question.sort_order }}</p>
              <Button size="sm" :disabled="!canEdit" @click="onSaveQuestion(question)">Guardar</Button>
            </div>
            <div class="mt-3 grid gap-3">
              <Input v-model="question.question" :disabled="!canEdit" />
              <label class="text-xs uppercase tracking-[0.2em] text-muted-foreground">
                Respuesta correcta
                <select v-model="question.answer_index" class="mt-2 h-9 rounded-md border border-border bg-transparent px-2 text-sm">
                  <option :value="0">Opcion 1</option>
                  <option :value="1">Opcion 2</option>
                  <option :value="2">Opcion 3</option>
                  <option :value="3">Opcion 4</option>
                </select>
              </label>
            </div>

            <div class="mt-4 grid gap-2">
              <div
                v-for="option in question.options"
                :key="option.id"
                class="flex flex-wrap items-center gap-3"
              >
                <Input v-model="option.text" class="flex-1" :disabled="!canEdit" />
                <Button size="sm" variant="outline" :disabled="!canEdit" @click="onSaveOption(option)">
                  Guardar opcion
                </Button>
              </div>
            </div>
          </div>
        </div>
      </article>
    </div>

    <div v-else-if="!loading" class="rounded-2xl border border-dashed border-border bg-white/60 p-6 text-center">
      <p class="text-sm text-muted-foreground">Aun no hay contenido generado.</p>
    </div>
  </section>
</template>
