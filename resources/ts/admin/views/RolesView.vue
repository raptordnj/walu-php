<template>
  <div class="space-y-8">
    <section class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-xl font-semibold text-white">Roles</h2>
          <p class="text-sm text-slate-400">Curate role bundles for admin operators.</p>
        </div>
        <button class="action-pill" @click="refresh">Refresh</button>
      </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
      <div class="rounded-3xl border border-slate-800 bg-slate-950/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">Role list</div>
        <div class="space-y-3">
          <div
            v-for="role in store.roles"
            :key="role.id"
            class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4"
          >
            <div class="flex items-center justify-between">
              <div>
                <div class="text-base font-semibold text-white">{{ role.name }}</div>
                <div class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ role.slug }}</div>
              </div>
              <div class="text-xs text-slate-400">{{ role.permissions.length }} perms</div>
            </div>
            <div class="mt-3 text-xs text-slate-400">
              {{ role.description || 'No description yet.' }}
            </div>
          </div>
          <div v-if="store.roles.length === 0" class="text-sm text-slate-500">
            No roles found.
          </div>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">New role</div>
        <form class="space-y-4" @submit.prevent="createRole">
          <div>
            <label class="label">Name</label>
            <input v-model="form.name" class="field" placeholder="Support Admin" />
          </div>
          <div>
            <label class="label">Slug</label>
            <input v-model="form.slug" class="field" placeholder="support-admin" />
          </div>
          <div>
            <label class="label">Permissions</label>
            <div class="flex flex-wrap gap-2">
              <label v-for="permission in store.permissions" :key="permission.id" class="chip">
                <input v-model="form.permissions" type="checkbox" :value="permission.slug" />
                <span>{{ permission.slug }}</span>
              </label>
            </div>
          </div>
          <div v-if="error" class="rounded-2xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200">
            {{ error }}
          </div>
          <button class="action-button" type="submit">Create role</button>
        </form>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue';
import { api } from '../api';
import { useAdminStore } from '../stores/admin';

const store = useAdminStore();
const error = ref('');

const form = reactive({
  name: '',
  slug: '',
  permissions: [] as string[],
});

const refresh = async () => {
  await Promise.all([store.fetchRoles(), store.fetchPermissions()]);
};

const createRole = async () => {
  error.value = '';
  try {
    await api('/admin/api/roles', {
      method: 'POST',
      body: JSON.stringify(form),
    });
    form.name = '';
    form.slug = '';
    form.permissions = [];
    await store.fetchRoles();
  } catch (err: any) {
    error.value = err?.message ?? 'Failed to create role.';
  }
};

onMounted(refresh);
</script>

<style scoped>
.field {
  width: 100%;
  border-radius: 12px;
  border: 1px solid rgba(148, 163, 184, 0.2);
  background: rgba(15, 23, 42, 0.8);
  padding: 10px 12px;
  color: #e2e8f0;
}

.label {
  display: block;
  margin-bottom: 6px;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.16em;
  color: #64748b;
}

.chip {
  display: inline-flex;
  gap: 8px;
  align-items: center;
  border-radius: 999px;
  border: 1px solid rgba(129, 140, 248, 0.3);
  padding: 6px 12px;
  font-size: 12px;
  color: #e0e7ff;
  background: rgba(129, 140, 248, 0.12);
}

.action-button {
  width: 100%;
  border-radius: 14px;
  border: 1px solid rgba(56, 189, 248, 0.4);
  background: rgba(56, 189, 248, 0.16);
  color: #e0f2fe;
  padding: 12px 16px;
  transition: all 200ms ease;
}

.action-button:hover {
  background: rgba(56, 189, 248, 0.28);
}

.action-pill {
  border-radius: 999px;
  border: 1px solid rgba(99, 102, 241, 0.4);
  padding: 8px 16px;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.12em;
  color: #c7d2fe;
}
</style>
