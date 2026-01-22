<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Button from '../components/ui/button/Button.vue'
import Input from '../components/ui/input/Input.vue'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const errorMessage = ref('')

async function onSubmit() {
  errorMessage.value = ''
  try {
    await authStore.login({ email: email.value, password: password.value })
    await authStore.fetchMe()
    await router.push('/dashboard')
  } catch (error) {
    const message = (error as { message?: string }).message
    errorMessage.value = message ?? 'No se pudo iniciar sesion'
  }
}
</script>

<template>
  <section class="grid gap-8 md:grid-cols-[1.2fr_0.8fr]">
    <div class="rounded-2xl border border-border bg-white/80 p-10 shadow-lg shadow-black/5">
      <p class="text-xs uppercase tracking-[0.3em] text-muted-foreground">MVP docente</p>
      <h1 class="mt-4 text-4xl font-semibold text-foreground">
        Examenes en segundos, control total en minutos.
      </h1>
      <p class="mt-4 text-base text-muted-foreground">
        Genera Reading, Grammar y Listening con audio TTS. Edita antes de exportar.
      </p>
      <div class="mt-8 flex flex-wrap gap-3">
        <Button>Iniciar sesion</Button>
        <Button variant="outline">Crear cuenta</Button>
      </div>
    </div>

    <form class="rounded-2xl border border-border bg-white p-8 shadow-lg shadow-black/5" @submit.prevent="onSubmit">
      <h2 class="text-lg font-semibold">Acceso docente</h2>
      <p class="mt-2 text-sm text-muted-foreground">
        Usa tu email institucional.
      </p>
      <div class="mt-6 grid gap-4">
        <label class="grid gap-2 text-sm">
          Email
          <Input v-model="email" type="email" placeholder="docente@colegio.edu" />
        </label>
        <label class="grid gap-2 text-sm">
          Password
          <Input v-model="password" type="password" placeholder="••••••••" />
        </label>
        <p v-if="errorMessage" class="text-sm text-red-600">{{ errorMessage }}</p>
        <Button class="w-full" :disabled="authStore.loading">
          {{ authStore.loading ? 'Ingresando...' : 'Entrar' }}
        </Button>
      </div>
    </form>
  </section>
</template>
