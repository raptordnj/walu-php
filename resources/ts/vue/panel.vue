<template>
  <div class="panel panel-vue">
    <div class="panel-title">Vue Canvas</div>
    <div class="panel-subtitle">Composable state with a silky UI loop.</div>

    <div class="stack">
      <div class="stack-row">
        <span>Pulse</span>
        <strong>{{ pulse }}%</strong>
      </div>
      <div class="stack-row">
        <span>Theme</span>
        <strong>{{ theme }}</strong>
      </div>
      <div class="stack-row">
        <span>Route</span>
        <strong>{{ route }}</strong>
      </div>
    </div>

    <button class="button ghost" type="button" @click="cycle">
      Shuffle vibe
    </button>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';

const themes = ['Aurora', 'Coastal', 'Nightfall', 'Saffron'];
const routes = ['alpha', 'beta', 'gamma', 'delta'];
const index = ref(0);

const pulse = computed(() => 72 + index.value * 3);
const theme = computed(() => themes[index.value % themes.length]);
const route = computed(() => routes[index.value % routes.length]);

const cycle = () => {
  index.value = (index.value + 1) % themes.length;
};
</script>
