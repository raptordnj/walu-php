<template>
  <div class="space-y-8">
    <section class="rounded-3xl border border-slate-800 bg-slate-900/60 p-8">
      <div class="flex flex-wrap items-center justify-between gap-6">
        <div>
          <div class="text-xs uppercase tracking-[0.2em] text-slate-400">System pulse</div>
          <h2 class="mt-2 text-3xl font-semibold text-white">Admin heartbeat</h2>
          <p class="mt-3 max-w-xl text-sm text-slate-400">
            Keep a steady watch over users, roles, and permissions. These metrics update in real time from the admin API.
          </p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-gradient-to-br from-indigo-500/20 to-cyan-500/10 px-6 py-4">
          <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Status</div>
          <div class="mt-2 text-lg font-semibold text-white">All systems nominal</div>
        </div>
      </div>
    </section>

    <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
      <div class="stat-card">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Users</div>
        <div class="mt-3 text-3xl font-semibold">{{ stats?.users ?? 0 }}</div>
      </div>
      <div class="stat-card">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Roles</div>
        <div class="mt-3 text-3xl font-semibold">{{ stats?.roles ?? 0 }}</div>
      </div>
      <div class="stat-card">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Permissions</div>
        <div class="mt-3 text-3xl font-semibold">{{ stats?.permissions ?? 0 }}</div>
      </div>
      <div class="stat-card">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Posts</div>
        <div class="mt-3 text-3xl font-semibold">{{ stats?.posts ?? 0 }}</div>
      </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
      <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
        <h3 class="text-lg font-semibold text-white">Admin activity</h3>
        <p class="mt-2 text-sm text-slate-400">
          Permissions and roles are granular. Keep the surface area tight and every action intentional.
        </p>
        <div class="mt-6 grid gap-3 text-sm">
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-950/70 px-4 py-3">
            <span>Permission grants</span>
            <span class="text-emerald-300">Locked</span>
          </div>
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-950/70 px-4 py-3">
            <span>Role assignments</span>
            <span class="text-emerald-300">Active</span>
          </div>
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-950/70 px-4 py-3">
            <span>API tokens</span>
            <span class="text-emerald-300">Protected</span>
          </div>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
        <h3 class="text-lg font-semibold text-white">Quick actions</h3>
        <div class="mt-4 space-y-3 text-sm">
          <button class="action-button">Invite a new admin</button>
          <button class="action-button">Review permission matrix</button>
          <button class="action-button">Export audit snapshot</button>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue';
import { useAdminStore } from '../stores/admin';

const store = useAdminStore();

onMounted(() => {
  store.fetchStats();
});

const stats = computed(() => store.stats);
</script>

<style scoped>
.stat-card {
  border: 1px solid rgba(148, 163, 184, 0.2);
  border-radius: 24px;
  padding: 20px;
  background: rgba(15, 23, 42, 0.5);
}

.action-button {
  width: 100%;
  padding: 12px 16px;
  border-radius: 14px;
  border: 1px solid rgba(99, 102, 241, 0.3);
  background: rgba(99, 102, 241, 0.12);
  color: #e0e7ff;
  transition: all 200ms ease;
}

.action-button:hover {
  background: rgba(99, 102, 241, 0.22);
}
</style>
