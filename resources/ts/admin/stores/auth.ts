import { defineStore } from 'pinia';
import { ref } from 'vue';
import { api } from '../api';
import type { AdminUser } from '../types';

type MeResponse = {
  user: AdminUser;
  roles: string[];
  permissions: string[];
};

export const useAuthStore = defineStore('auth', () => {
  const user = ref<AdminUser | null>(null);
  const roles = ref<string[]>([]);
  const permissions = ref<string[]>([]);
  const ready = ref(false);

  const hydrate = async () => {
    try {
      const data = await api<MeResponse>('/admin/api/me');
      user.value = data.user;
      roles.value = data.roles || [];
      permissions.value = data.permissions || [];
      ready.value = true;
    } catch (error) {
      user.value = null;
      roles.value = [];
      permissions.value = [];
      ready.value = true;
    }
  };

  const hasPermission = (required: string | string[]) => {
    const list = Array.isArray(required) ? required : [required];
    if (permissions.value.includes('admin.*')) {
      return true;
    }

    return list.some((perm) => {
      if (permissions.value.includes(perm)) return true;
      if (perm.includes('*')) {
        const regex = new RegExp(`^${perm.replace('.', '\\.').replace('*', '.*')}$`, 'i');
        return permissions.value.some((candidate) => regex.test(candidate));
      }
      return permissions.value.some((candidate) => candidate.startsWith(`${perm}.`) || candidate === perm);
    });
  };

  return {
    user,
    roles,
    permissions,
    ready,
    hydrate,
    hasPermission,
  };
});
