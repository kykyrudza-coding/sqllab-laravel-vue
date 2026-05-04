<script setup>
import { computed, onMounted } from 'vue'
import { darkTheme } from 'naive-ui'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'
import { useSettingsStore } from './stores/settings'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const settings = useSettingsStore()

const showShell = computed(() => auth.isAuthenticated() && route.meta.appShell)
const userInitial = computed(() => auth.user?.name?.charAt(0)?.toUpperCase() ?? '?')

const navLinkClass = 'min-h-9 inline-flex items-center rounded-lg px-3 text-sm font-semibold text-[var(--muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)]'
const activeNavClass = 'bg-[var(--surface-2)] text-[var(--text)]'

onMounted(async () => {
  if (auth.isAuthenticated() && !auth.user) {
    await auth.fetchMe().catch(() => auth.logout())
  }
})

async function logout() {
  await auth.logout()
  router.push('/')
}
</script>

<template>
  <n-config-provider :theme="settings.isDark ? darkTheme : null">
    <n-message-provider>
      <div :data-theme="settings.theme" class="min-h-screen bg-[var(--bg)] text-[var(--text)]">
        <template v-if="showShell">
          <header
            class="grid min-h-16 grid-cols-[auto_1fr_auto] items-center gap-6 border-b border-[var(--border)] bg-[color-mix(in_srgb,var(--surface)_88%,transparent)] px-7 backdrop-blur max-[1100px]:grid-cols-[auto_auto] max-[1100px]:px-5 max-[1100px]:py-3"
          >
            <button class="inline-flex items-center gap-2.5 bg-transparent p-0 text-[var(--text)]" type="button" @click="router.push('/exercises')">
              <span class="inline-flex size-8 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--accent)] shadow-sm">
                <svg class="size-[18px]" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M4 7h16M4 12h16M4 17h10" />
                </svg>
              </span>
              <span class="text-[17px] font-extrabold tracking-normal">SQL<span class="text-[var(--accent)]">ab</span></span>
            </button>

            <nav
              class="flex items-center gap-1 max-[1100px]:order-3 max-[1100px]:col-span-2 max-[1100px]:overflow-x-auto"
              aria-label="Головна навігація"
            >
              <router-link to="/exercises" :class="navLinkClass" :active-class="activeNavClass">Завдання</router-link>
              <router-link to="/exercises/new" :class="navLinkClass" :active-class="activeNavClass">Створити</router-link>
              <router-link to="/profile" :class="navLinkClass" :active-class="activeNavClass">Профіль</router-link>
              <router-link to="/settings" :class="navLinkClass" :active-class="activeNavClass">Налаштування</router-link>
            </nav>

            <div class="flex items-center gap-2.5">
              <button
                class="inline-flex size-[38px] items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
                type="button"
                :aria-label="settings.isDark ? 'Увімкнути світлу тему' : 'Увімкнути темну тему'"
                @click="settings.toggleTheme()"
              >
                <svg v-if="settings.isDark" class="size-4" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.05 16.95l-1.41 1.41m12.72 0-1.42-1.41M7.05 7.05 5.64 5.64" />
                  <circle cx="12" cy="12" r="4" />
                </svg>
                <svg v-else class="size-4" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M21 12.79A8.5 8.5 0 1 1 11.21 3 6.7 6.7 0 0 0 21 12.79Z" />
                </svg>
              </button>

              <button
                class="inline-flex h-[38px] items-center gap-2 rounded-full border border-[var(--border)] bg-[var(--surface)] py-0 pr-3 pl-1 text-[var(--text)] max-[760px]:pr-1"
                type="button"
                @click="router.push('/profile')"
              >
                <span class="inline-flex size-[30px] items-center justify-center rounded-full bg-[var(--accent-soft)] text-xs font-extrabold text-[var(--accent-strong)]">{{ userInitial }}</span>
                <span class="max-w-32 overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold max-[760px]:hidden">{{ auth.user?.name || 'Користувач' }}</span>
              </button>

              <button
                class="inline-flex min-h-9 items-center rounded-lg px-3 text-sm font-bold text-[var(--muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)] max-[760px]:hidden"
                type="button"
                @click="logout"
              >
                Вийти
              </button>
            </div>
          </header>

          <main class="h-[calc(100vh-64px)] overflow-hidden max-[1100px]:h-[calc(100vh-116px)]">
            <router-view />
          </main>
        </template>

        <main v-else class="min-h-screen">
          <router-view />
        </main>
      </div>
    </n-message-provider>
  </n-config-provider>
</template>
