import { defineStore } from 'pinia';
import { ref } from 'vue';
import { api } from '../api';
import type { AdminPermission, AdminRole, AdminStats, AdminUser } from '../types';

type StatsResponse = { stats: AdminStats };
type UsersResponse = { users: AdminUser[] };
type RolesResponse = { roles: AdminRole[] };
type PermissionsResponse = { permissions: AdminPermission[] };

export const useAdminStore = defineStore('admin', () => {
  const stats = ref<AdminStats | null>(null);
  const users = ref<AdminUser[]>([]);
  const roles = ref<AdminRole[]>([]);
  const permissions = ref<AdminPermission[]>([]);
  const loading = ref(false);

  const fetchStats = async () => {
    stats.value = (await api<StatsResponse>('/admin/api/stats')).stats;
  };

  const fetchUsers = async () => {
    users.value = (await api<UsersResponse>('/admin/api/users')).users;
  };

  const fetchRoles = async () => {
    roles.value = (await api<RolesResponse>('/admin/api/roles')).roles;
  };

  const fetchPermissions = async () => {
    permissions.value = (await api<PermissionsResponse>('/admin/api/permissions')).permissions;
  };

  const refreshAll = async () => {
    loading.value = true;
    try {
      await Promise.all([fetchStats(), fetchUsers(), fetchRoles(), fetchPermissions()]);
    } finally {
      loading.value = false;
    }
  };

  return {
    stats,
    users,
    roles,
    permissions,
    loading,
    fetchStats,
    fetchUsers,
    fetchRoles,
    fetchPermissions,
    refreshAll,
  };
});
