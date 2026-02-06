@extends('layouts/base')

@section('content')
  <section class="hero">
    <div>
      <div class="eyebrow">Walu PHP Framework</div>
      <h1 class="title">Ship fast with a handcrafted PHP core.</h1>
      <p class="subtitle">A lean framework with Laravel-style ergonomics, now layered with Vite, React, Vue 3, TypeScript, and a designer-grade UI system.</p>
      <div class="hero-actions">
        <a class="button" href="/posts">Explore demo</a>
        <a class="button ghost" href="/register">Create account</a>
      </div>
      <div class="hero-meta">
        <div class="stat">
          <strong>8ms</strong>
          <span>Avg response</span>
        </div>
        <div class="stat">
          <strong>3 stacks</strong>
          <span>React + Vue + Blade</span>
        </div>
        <div class="stat">
          <strong>1 core</strong>
          <span>Unified routing</span>
        </div>
      </div>
    </div>
    <div class="card">
      <h3>Make it yours</h3>
      <p class="subtitle">A composable foundation that feels familiar yet refreshingly nimble. No scaffolding fatigue.</p>
      <ul>
        <li>Laravel-style auth, migrations, seeders, and helpers.</li>
        <li>Sanctum-like tokens for APIs.</li>
        <li>Symfony components under the hood for stability.</li>
      </ul>
    </div>
  </section>

  <section class="grid">
    <div class="card feature-card">
      <h3>Instant UX</h3>
      <p>Brand-forward UI tokens, responsive layout, and smooth gradients baked in.</p>
    </div>
    <div class="card feature-card">
      <h3>Hybrid UI</h3>
      <p>Mix Blade pages with React/Vue islands without complex bridges.</p>
    </div>
    <div class="card feature-card">
      <h3>API ready</h3>
      <p>Sanctum-inspired personal access tokens for secure API access.</p>
    </div>
  </section>

  <section class="showcase">
    <div id="react-root"></div>
    <div id="vue-root"></div>
  </section>
@endsection
