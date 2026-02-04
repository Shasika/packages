<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Top Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-30 bg-white shadow h-16 flex items-center justify-between px-4 lg:px-6">
      <div class="flex items-center space-x-4">
        <!-- Hamburger (mobile) -->
        <button
          class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100 focus:outline-none"
          @click="toggleSidebar"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <!-- App Name -->
        <router-link to="/admin/dashboard" class="text-xl font-bold text-indigo-600 tracking-tight">
          Admin Panel
        </router-link>
      </div>

      <!-- User Dropdown -->
      <div class="relative">
        <button
          class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 focus:outline-none"
          @click="showUserMenu = !showUserMenu"
        >
          <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-sm font-semibold">
            {{ userInitials }}
          </div>
          <span class="hidden sm:inline text-sm font-medium text-gray-700">{{ userName }}</span>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Dropdown Menu -->
        <transition
          enter-active-class="transition ease-out duration-100"
          enter-class="transform opacity-0 scale-95"
          enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75"
          leave-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95"
        >
          <div
            v-if="showUserMenu"
            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50"
          >
            <router-link
              to="/admin/profile"
              class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
              @click.native="showUserMenu = false"
            >
              <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              Profile
            </router-link>
            <button
              class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
              @click="handleLogout"
            >
              <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Logout
            </button>
          </div>
        </transition>
      </div>
    </nav>

    <!-- Mobile Overlay -->
    <transition
      enter-active-class="transition-opacity ease-linear duration-300"
      enter-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-linear duration-300"
      leave-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
        @click="sidebarOpen = false"
      ></div>
    </transition>

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed top-16 left-0 z-20 h-[calc(100vh-4rem)] w-64 bg-slate-800 transform transition-transform duration-300 ease-in-out overflow-y-auto',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <nav class="mt-4 px-3 space-y-1">
        <router-link
          v-for="item in navItems"
          :key="item.route"
          :to="item.route"
          class="flex items-center px-3 py-3 rounded-lg text-sm font-medium transition-colors duration-150"
          :class="isActive(item.route)
            ? 'bg-indigo-600 text-white'
            : 'text-slate-300 hover:bg-slate-700 hover:text-white'"
          @click.native="closeSidebarOnMobile"
        >
          <span class="w-5 h-5 mr-3 flex-shrink-0" v-html="item.icon"></span>
          {{ item.label }}
        </router-link>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="pt-16 lg:pl-64 min-h-screen">
      <div class="p-4 sm:p-6 lg:p-8">
        <router-view />
      </div>
    </main>
  </div>
</template>

<script>
import auth from '../services/auth';

export default {
  name: 'AdminLayout',

  data: function () {
    return {
      sidebarOpen: false,
      showUserMenu: false,
      navItems: [
        {
          label: 'Dashboard',
          route: '/admin/dashboard',
          icon: '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z" /></svg>',
        },
        {
          label: 'Users',
          route: '/admin/users',
          icon: '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197V21" /></svg>',
        },
        {
          label: 'Admins',
          route: '/admin/admins',
          icon: '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
        },
        {
          label: 'Profile',
          route: '/admin/profile',
          icon: '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>',
        },
      ],
    };
  },

  computed: {
    userName: function () {
      return auth.user ? auth.user.name : 'Admin';
    },
    userInitials: function () {
      if (!auth.user || !auth.user.name) return 'AD';
      var parts = auth.user.name.split(' ');
      if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
      }
      return auth.user.name.substring(0, 2).toUpperCase();
    },
  },

  methods: {
    toggleSidebar: function () {
      this.sidebarOpen = !this.sidebarOpen;
    },

    closeSidebarOnMobile: function () {
      if (window.innerWidth < 1024) {
        this.sidebarOpen = false;
      }
    },

    isActive: function (route) {
      return this.$route.path === route;
    },

    handleLogout: function () {
      var self = this;
      this.showUserMenu = false;
      auth.logout().then(function () {
        self.$router.push('/admin/login');
      }).catch(function () {
        self.$router.push('/admin/login');
      });
    },
  },

  created: function () {
    var self = this;
    document.addEventListener('click', function (e) {
      var dropdown = self.$el ? self.$el.querySelector('.relative') : null;
      if (dropdown && !dropdown.contains(e.target)) {
        self.showUserMenu = false;
      }
    });
  },
};
</script>
