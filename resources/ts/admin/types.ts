export type AdminUser = {
  id: number | string;
  name: string;
  email: string;
  roles: string[];
  permissions: string[];
};

export type AdminRole = {
  id: number | string;
  name: string;
  slug: string;
  guard: string;
  permissions: string[];
  description?: string | null;
};

export type AdminPermission = {
  id: number | string;
  name: string;
  slug: string;
  guard: string;
  description?: string | null;
};

export type AdminStats = {
  users: number;
  roles: number;
  permissions: number;
  posts: number;
};
