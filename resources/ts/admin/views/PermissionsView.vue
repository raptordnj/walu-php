<template>
  <div class="space-y-8">
    <section class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-xl font-semibold text-white">Permissions</h2>
          <p class="text-sm text-slate-400">Define granular actions across the admin surface.</p>
        </div>
        <button class="action-pill" @click="refresh">Refresh</button>
      </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
      <div class="rounded-3xl border border-slate-800 bg-slate-950/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">Permission list</div>
        <div class="grid gap-3">
          <div
            v-for="permission in store.permissions"
            :key="permission.id"
            class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 text-sm"
          >
            <div class="text-slate-200">{{ permission.slug }}</div>
            <div class="text-xs text-slate-500">{{ permission.name }}</div>
          </div>
          <div v-if="store.permissions.length === 0" class="text-sm text-slate-500">
            No permissions found.
          </div>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">New permission</div>
        <form class="space-y-4" @submit.prevent="createPermission">
          <div>
            <label class="label">Name</label>
            <input v-model="form.name" class="field" placeholder="Manage audit log" />
          </div>
          <div>
            <label class="label">Slug</label>
            <input v-model="form.slug" class="field" placeholder="admin.audit.view" />
          </div>
          <div v-if="error" class="rounded-2xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200">
            {{ error }}
          </div>
          <button class="action-button" type="submit">Create permission</button>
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
});

const refresh = async () => {
  await store.fetchPermissions();
};

const createPermission = async () => {
  error.value = '';
  try {
    await api('/admin/api/permissions', {
      method: 'POST',
      body: JSON.stringify(form),
    });
    form.name = '';
    form.slug = '';
    await store.fetchPermissions();
  } catch (err: any) {
    error.value = err?.message ?? 'Failed to create permission.';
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

.action-button {
  width: 100%;
  border-radius: 14px;
  border: 1px solid rgba(248, 113, 113, 0.4);
  background: rgba(248, 113, 113, 0.12);
  color: #fee2e2;
  padding: 12px 16px;
  transition: all 200ms ease;
}

.action-button:hover {
  background: rgba(248, 113, 113, 0.22);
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
