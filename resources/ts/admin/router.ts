import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router';
import { useAuthStore } from './stores/auth';
import DashboardView from './views/DashboardView.vue';
import UsersView from './views/UsersView.vue';
import RolesView from './views/RolesView.vue';
import PermissionsView from './views/PermissionsView.vue';
import SettingsView from './views/SettingsView.vue';
import ForbiddenView from './views/ForbiddenView.vue';

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'dashboard',
    component: DashboardView,
    meta: { title: 'Dashboard', permission: 'admin.access' },
  },
  {
    path: '/users',
    name: 'users',
    component: UsersView,
    meta: { title: 'Users', permission: 'admin.users.view' },
  },
  {
    path: '/roles',
    name: 'roles',
    component: RolesView,
    meta: { title: 'Roles', permission: 'admin.roles.view' },
  },
  {
    path: '/permissions',
    name: 'permissions',
    component: PermissionsView,
    meta: { title: 'Permissions', permission: 'admin.permissions.view' },
  },
  {
    path: '/settings',
    name: 'settings',
    component: SettingsView,
    meta: { title: 'Settings', permission: 'admin.settings.view' },
  },
  {
    path: '/forbidden',
    name: 'forbidden',
    component: ForbiddenView,
    meta: { title: 'Access denied' },
  },
];

const router = createRouter({
  history: createWebHistory('/admin'),
  routes,
});

router.beforeEach(async (to) => {
  const auth = useAuthStore();
  if (!auth.ready) {
    await auth.hydrate();
  }

  const required = to.meta.permission as string | undefined;
  if (required && !auth.hasPermission(required)) {
    return { name: 'forbidden' };
  }

  return true;
});

export default router;
