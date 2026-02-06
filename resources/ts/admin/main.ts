import '../../css/admin.css';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import AdminApp from './app.vue';

const mount = () => {
  const el = document.getElementById('admin-root');
  if (!el) return;

  const app = createApp(AdminApp);
  app.use(createPinia());
  app.use(router);
  app.mount(el);
};

mount();
