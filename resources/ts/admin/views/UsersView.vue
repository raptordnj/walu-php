<template>
  <div class="space-y-8">
    <section class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-xl font-semibold text-white">Users</h2>
          <p class="text-sm text-slate-400">
            Create and manage accounts with granular role and permission access.
          </p>
        </div>
        <button class="action-pill" @click="refresh">Refresh</button>
      </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
      <div class="rounded-3xl border border-slate-800 bg-slate-950/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">Directory</div>
        <div class="overflow-hidden rounded-2xl border border-slate-800">
          <table class="w-full text-sm">
            <thead class="bg-slate-900/80 text-left text-xs uppercase tracking-[0.2em] text-slate-400">
              <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Roles</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in store.users" :key="user.id" class="border-t border-slate-800">
                <td class="px-4 py-3 text-slate-100">{{ user.name }}</td>
                <td class="px-4 py-3 text-slate-400">{{ user.email }}</td>
                <td class="px-4 py-3 text-slate-300">
                  <span v-if="user.roles.length === 0" class="text-slate-600">—</span>
                  <span v-else>{{ user.roles.join(', ') }}</span>
                </td>
              </tr>
              <tr v-if="store.users.length === 0">
                <td colspan="3" class="px-4 py-6 text-center text-slate-500">
                  No users found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
        <div class="mb-4 text-sm uppercase tracking-[0.2em] text-slate-500">New user</div>
        <form class="space-y-4" @submit.prevent="createUser">
          <div>
            <label class="label">Name</label>
            <input v-model="form.name" class="field" placeholder="Admin Jane" />
          </div>
          <div>
            <label class="label">Email</label>
            <input v-model="form.email" class="field" placeholder="jane@walu.local" />
          </div>
          <div>
            <label class="label">Password</label>
            <input v-model="form.password" type="password" class="field" placeholder="••••••••" />
          </div>
          <div>
            <label class="label">Roles</label>
            <div class="flex flex-wrap gap-2">
              <label v-for="role in store.roles" :key="role.id" class="chip">
                <input v-model="form.roles" type="checkbox" :value="role.slug" />
                <span>{{ role.name }}</span>
              </label>
            </div>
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

          <button class="action-button" type="submit">Create user</button>
        </form>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref, onMounted } from 'vue';
import { api } from '../api';
import { useAdminStore } from '../stores/admin';

const store = useAdminStore();
const error = ref('');

const form = reactive({
  name: '',
  email: '',
  password: '',
  roles: [] as string[],
  permissions: [] as string[],
});

const refresh = async () => {
  await Promise.all([store.fetchUsers(), store.fetchRoles(), store.fetchPermissions()]);
};

const createUser = async () => {
  error.value = '';
  try {
    await api('/admin/api/users', {
      method: 'POST',
      body: JSON.stringify(form),
    });
    form.name = '';
    form.email = '';
    form.password = '';
    form.roles = [];
    form.permissions = [];
    await store.fetchUsers();
  } catch (err: any) {
    error.value = err?.message ?? 'Failed to create user.';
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
  border: 1px solid rgba(99, 102, 241, 0.3);
  padding: 6px 12px;
  font-size: 12px;
  color: #e0e7ff;
  background: rgba(99, 102, 241, 0.12);
}

.action-button {
  width: 100%;
  border-radius: 14px;
  border: 1px solid rgba(45, 212, 191, 0.4);
  background: rgba(20, 184, 166, 0.16);
  color: #ccfbf1;
  padding: 12px 16px;
  transition: all 200ms ease;
}

.action-button:hover {
  background: rgba(20, 184, 166, 0.28);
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
