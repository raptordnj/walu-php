<template>
  <div class="min-h-screen bg-slate-950 text-slate-100">
    <div class="flex min-h-screen">
      <aside class="w-72 border-r border-slate-800 bg-slate-950/90 backdrop-blur">
        <div class="p-6">
          <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Walu</div>
          <div class="mt-2 text-2xl font-semibold text-white">Admin Console</div>
          <p class="mt-3 text-sm text-slate-400">
            Granular control over users, roles, and permissions.
          </p>
        </div>

        <nav class="px-4 pb-6">
          <div class="mb-2 text-xs uppercase tracking-[0.2em] text-slate-500">
            Workspace
          </div>
          <RouterLink class="nav-item" to="/">
            <span>Dashboard</span>
          </RouterLink>
          <RouterLink v-if="can('admin.users.view')" class="nav-item" to="/users">
            <span>Users</span>
          </RouterLink>
          <RouterLink v-if="can('admin.roles.view')" class="nav-item" to="/roles">
            <span>Roles</span>
          </RouterLink>
          <RouterLink v-if="can('admin.permissions.view')" class="nav-item" to="/permissions">
            <span>Permissions</span>
          </RouterLink>
          <RouterLink v-if="can('admin.settings.view')" class="nav-item" to="/settings">
            <span>Settings</span>
          </RouterLink>
        </nav>

        <div class="mt-auto px-6 pb-6">
          <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-4">
            <div class="text-xs uppercase tracking-[0.2em] text-slate-500">Session</div>
            <div class="mt-2 text-sm text-slate-200">
              {{ authStore.user?.name ?? 'Guest' }}
            </div>
            <div class="text-xs text-slate-500">
              {{ authStore.user?.email ?? 'Not signed in' }}
            </div>
            <a class="mt-3 inline-flex items-center text-xs text-emerald-300 hover:text-emerald-200" href="/">
              Back to site
            </a>
          </div>
        </div>
      </aside>

      <main class="flex-1">
        <header class="border-b border-slate-800 bg-slate-950/80 px-8 py-6 backdrop-blur">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs uppercase tracking-[0.2em] text-slate-500">
                Admin
              </div>
              <h1 class="text-2xl font-semibold text-white">
                {{ pageTitle }}
              </h1>
            </div>
            <div class="flex items-center gap-3">
              <span
                v-for="tag in authStore.roles"
                :key="tag"
                class="rounded-full border border-slate-700 bg-slate-900 px-3 py-1 text-xs text-slate-200"
              >
                {{ tag }}
              </span>
            </div>
          </div>
        </header>

        <div class="px-8 py-8">
          <RouterView />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from './stores/auth';

const authStore = useAuthStore();
const route = useRoute();

const pageTitle = computed(() => (route.meta.title as string) ?? 'Dashboard');

const can = (permission: string) => authStore.hasPermission(permission);

onMounted(() => {
  authStore.hydrate();
});
</script>

<style scoped>
.nav-item {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  border-radius: 12px;
  color: #d4d4d8;
  transition: all 200ms ease;
}

.nav-item.router-link-active {
  background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(14, 165, 233, 0.15));
  border: 1px solid rgba(99, 102, 241, 0.4);
  color: #fff;
}

.nav-item:hover {
  background: rgba(148, 163, 184, 0.08);
}
</style>
