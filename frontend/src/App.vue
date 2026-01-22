<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const authStore = useAuthStore()
const router = useRouter()
const menuOpen = ref(false)

const initials = computed(() => {
  const name = authStore.user?.name?.trim()
  if (!name) return 'U'
  const parts = name.split(/\s+/).slice(0, 2)
  return parts.map((part) => part[0]?.toUpperCase()).join('')
})

function toggleMenu() {
  menuOpen.value = !menuOpen.value
}

function closeMenu() {
  menuOpen.value = false
}

function handleOutsideClick(event: MouseEvent) {
  const target = event.target as HTMLElement
  if (!target.closest('[data-user-menu]')) {
    closeMenu()
  }
}

async function handleLogout() {
  await authStore.logout()
  closeMenu()
  await router.push('/login')
}

onMounted(() => {
  document.addEventListener('click', handleOutsideClick)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick)
})
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-[hsl(var(--background))] via-white to-[hsl(var(--muted))]">
    <header class="sticky top-0 z-10 border-b border-border bg-white/80 backdrop-blur">
      <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
        <RouterLink to="/dashboard" class="text-lg font-semibold tracking-tight">
          Language Quiz
        </RouterLink>
        <nav class="flex items-center gap-4 text-sm text-muted-foreground">
          <RouterLink v-if="!authStore.isAuthenticated" to="/login" class="hover:text-foreground">
            Iniciar sesion
          </RouterLink>
          <div v-else class="relative" data-user-menu>
            <button
              class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-white text-sm font-semibold text-primary shadow-sm"
              type="button"
              @click="toggleMenu"
            >
              {{ initials }}
            </button>
            <div
              v-if="menuOpen"
              class="absolute right-0 mt-3 w-56 rounded-2xl border border-border bg-white p-3 shadow-xl"
            >
              <div class="border-b border-border pb-3">
                <p class="text-sm font-semibold text-foreground">{{ authStore.user?.name || 'Docente' }}</p>
                <p class="text-xs text-muted-foreground">{{ authStore.user?.email }}</p>
              </div>
              <div class="mt-3 grid gap-2 text-sm">
                <RouterLink to="/dashboard" class="rounded-lg px-3 py-2 hover:bg-muted" @click="closeMenu">
                  Dashboard
                </RouterLink>
                <RouterLink to="/exams/new" class="rounded-lg px-3 py-2 hover:bg-muted" @click="closeMenu">
                  Nuevo examen
                </RouterLink>
                <button class="rounded-lg px-3 py-2 text-left text-red-600 hover:bg-red-50" @click="handleLogout">
                  Salir
                </button>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-6 py-10">
      <RouterView />
    </main>
  </div>
</template>
