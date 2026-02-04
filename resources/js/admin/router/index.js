import Vue from 'vue';
import VueRouter from 'vue-router';
import auth from '../services/auth';

import AdminLayout from '../layouts/AdminLayout.vue';
import AuthLayout from '../layouts/AuthLayout.vue';

import Login from '../pages/Login.vue';
import Dashboard from '../pages/Dashboard.vue';
import Users from '../pages/Users.vue';
import Admins from '../pages/Admins.vue';
import Profile from '../pages/Profile.vue';

Vue.use(VueRouter);

var routes = [
  {
    path: '/admin/login',
    component: AuthLayout,
    children: [
      {
        path: '',
        name: 'admin.login',
        component: Login,
        meta: { guest: true },
      },
    ],
  },
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: 'dashboard',
        name: 'admin.dashboard',
        component: Dashboard,
      },
      {
        path: 'users',
        name: 'admin.users',
        component: Users,
      },
      {
        path: 'admins',
        name: 'admin.admins',
        component: Admins,
      },
      {
        path: 'profile',
        name: 'admin.profile',
        component: Profile,
      },
    ],
  },
  {
    path: '/admin/*',
    redirect: '/admin/dashboard',
  },
];

var router = new VueRouter({
  mode: 'history',
  routes: routes,
});

router.beforeEach(function (to, from, next) {
  var requiresAuth = to.matched.some(function (record) {
    return record.meta.requiresAuth;
  });
  var isGuest = to.matched.some(function (record) {
    return record.meta.guest;
  });

  if (!auth.loaded) {
    auth.fetchUser().then(function () {
      proceed();
    });
  } else {
    proceed();
  }

  function proceed() {
    if (requiresAuth && !auth.authenticated) {
      next('/admin/login');
    } else if (isGuest && auth.authenticated) {
      next('/admin/dashboard');
    } else {
      next();
    }
  }
});

export default router;
