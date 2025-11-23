const routes = [
  {
    path: '/login',
    children: [
      { path: '', component: () => import('pages/auth/LoginPage.vue') }
    ]
  },
  {
    path: '/reset-password',
    children: [
      { path: '', component: () => import('pages/auth/ResetPasswordPage.vue') }
    ]
  },
  {
    path: '/new-password/:token',
    children: [
      { path: '', component: () => import('pages/auth/NewPasswordPage.vue') }
    ]
  },
  {
    path: '/',
    component: () => import('layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', component: () => import('pages/IndexPage.vue') }
    ]
  },
  {
    path: '/users',
    component: () => import('layouts/MainLayout.vue'),
    meta: { requiresAuth: true, requiresRole: "admin" },
    children: [
      { path: '', component: () => import('pages/UsuarioPage.vue') }
    ]
  },

  {
    path: '/:catchAll(.)',
    component: () => import('pages/ErrorNotFound.vue')
  }
];

export default routes;
