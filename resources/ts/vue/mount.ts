import { createApp } from 'vue';
import VuePanel from './panel.vue';

export const mountVue = () => {
  const el = document.getElementById('vue-root');
  if (!el) return;

  createApp(VuePanel).mount(el);
};
