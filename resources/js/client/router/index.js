import VueRouter from 'vue-router';
import auth from '../services/auth';
import MainLayout from '../layouts/MainLayout.vue';
import Home from '../pages/Home.vue';

// Lazy load non-critical pages for faster initial load
var Login = function () {
    return import(/* webpackChunkName: "auth" */ '../pages/Login.vue');
};
var Register = function () {
    return import(/* webpackChunkName: "auth" */ '../pages/Register.vue');
};
var Profile = function () {
    return import(/* webpackChunkName: "profile" */ '../pages/Profile.vue');
};
var Packages = function () {
    return import(/* webpackChunkName: "packages" */ '../pages/Packages.vue');
};

const routes = [
    {
        path: '/',
        component: MainLayout,
        children: [
            {
                path: '',
                name: 'home',
                component: Home,
            },
            {
                path: 'packages',
                name: 'packages',
                component: Packages,
            },
            {
                path: 'login',
                name: 'login',
                component: Login,
                meta: { guest: true },
            },
            {
                path: 'register',
                name: 'register',
                component: Register,
                meta: { guest: true },
            },
            {
                path: 'profile',
                name: 'profile',
                component: Profile,
                meta: { auth: true },
            },
        ],
    },
];

const router = new VueRouter({
    mode: 'history',
    routes,
    scrollBehavior() {
        return { x: 0, y: 0 };
    },
});

router.beforeEach(function (to, from, next) {
    var isGuest = to.matched.some(function (record) {
        return record.meta.guest;
    });
    var requiresAuth = to.matched.some(function (record) {
        return record.meta.auth;
    });

    if (!auth.loaded) {
        auth.fetchUser().then(function () {
            proceed();
        });
    } else {
        proceed();
    }

    function proceed() {
        if (isGuest && auth.authenticated) {
            next('/');
        } else if (requiresAuth && !auth.authenticated) {
            next('/login');
        } else {
            next();
        }
    }
});

export default router;
