<template>
  <div class="space-y-8">
    <section class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
      <h2 class="text-xl font-semibold text-white">Settings</h2>
      <p class="text-sm text-slate-400">
        Centralize platform toggles, guard scopes, and environment safety rails.
      </p>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
      <div class="rounded-3xl border border-slate-800 bg-slate-950/60 p-6">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-500">Guards</div>
        <div class="mt-4 space-y-3 text-sm text-slate-300">
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3">
            <span>Web guard</span>
            <span class="text-emerald-300">Active</span>
          </div>
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3">
            <span>API guard</span>
            <span class="text-emerald-300">Token</span>
          </div>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-950/60 p-6">
        <div class="text-xs uppercase tracking-[0.2em] text-slate-500">Security</div>
        <div class="mt-4 space-y-3 text-sm text-slate-300">
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3">
            <span>Session driver</span>
            <span class="text-emerald-300">Configured</span>
          </div>
          <div class="flex items-center justify-between rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3">
            <span>Permission matrix</span>
            <span class="text-emerald-300">Granular</span>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
