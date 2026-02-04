<template>
  <div class="min-h-screen bg-gray-100 overflow-x-hidden">
    <!-- Mobile Sidebar Backdrop -->
    <transition
      enter-active-class="transition-opacity ease-out duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden"
        @click="sidebarOpen = false"
      ></div>
    </transition>

    <!-- Top Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-30 bg-white shadow-sm h-16 flex items-center justify-between px-4 lg:px-6">
      <div class="flex items-center space-x-4">
        <!-- Animated Hamburger (mobile) -->
        <button
          class="lg:hidden relative p-2 rounded-xl text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors"
          @click="toggleSidebar"
          aria-label="Toggle menu"
          :aria-expanded="sidebarOpen"
          style="min-width: 44px; min-height: 44px;"
        >
          <div class="w-5 h-4 relative flex flex-col justify-between">
            <span
              class="w-full h-0.5 bg-gray-600 rounded-full transition-all duration-300 origin-center"
              :class="sidebarOpen ? 'rotate-45 translate-y-1.5' : ''"
            ></span>
            <span
              class="w-full h-0.5 bg-gray-600 rounded-full transition-all duration-300"
              :class="sidebarOpen ? 'opacity-0 scale-0' : 'opacity-100 scale-100'"
            ></span>
            <span
              class="w-full h-0.5 bg-gray-600 rounded-full transition-all duration-300 origin-center"
              :class="sidebarOpen ? '-rotate-45 -translate-y-1.5' : ''"
            ></span>
          </div>
        </button>
        <!-- App Name -->
        <router-link to="/admin/dashboard" class="flex items-center space-x-2 group">
          <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <span class="text-lg font-bold text-gray-900">Admin Panel</span>
        </router-link>
      </div>

      <!-- User Dropdown -->
      <div class="relative" v-click-outside="closeUserMenu">
        <button
          class="flex items-center space-x-3 p-2 rounded-xl hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors"
          @click="showUserMenu = !showUserMenu"
          aria-haspopup="true"
          :aria-expanded="showUserMenu"
        >
          <div class="relative">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-semibold shadow-md">
              {{ userInitials }}
            </div>
            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>
          </div>
          <span class="hidden sm:inline text-sm font-medium text-gray-700 max-w-[120px] truncate">{{ userName }}</span>
          <svg
            class="w-4 h-4 text-gray-400 transition-transform duration-200"
            :class="showUserMenu ? 'rotate-180' : ''"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Dropdown Menu -->
        <transition
          enter-active-class="transition ease-out duration-200"
          enter-from-class="opacity-0 scale-95 -translate-y-2"
          enter-to-class="opacity-100 scale-100 translate-y-0"
          leave-active-class="transition ease-in duration-150"
          leave-from-class="opacity-100 scale-100 translate-y-0"
          leave-to-class="opacity-0 scale-95 -translate-y-2"
        >
          <div
            v-if="showUserMenu"
            class="absolute right-0 mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl shadow-gray-900/10 border border-gray-100 py-2 z-50"
          >
            <div class="px-4 py-3 border-b border-gray-100">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-md">
                  {{ userInitials }}
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-semibold text-gray-900 truncate">{{ userName }}</p>
                  <p class="text-xs text-gray-500 truncate">{{ userEmail }}</p>
                </div>
              </div>
            </div>
            <div class="py-1">
              <router-link
                to="/admin/profile"
                class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors group"
                @click.native="showUserMenu = false"
              >
                <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                My Profile
                <svg class="w-4 h-4 ml-auto text-gray-300 group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </router-link>
            </div>
            <div class="border-t border-gray-100 pt-1">
              <button
                class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group"
                @click="handleLogout"
              >
                <svg class="w-5 h-5 mr-3 text-red-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Sign Out
              </button>
            </div>
          </div>
        </transition>
      </div>
    </nav>

    <!-- Mobile Sidebar Slide-in Panel -->
    <transition
      enter-active-class="transition ease-out duration-300"
      enter-from-class="-translate-x-full"
      enter-to-class="translate-x-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="translate-x-0"
      leave-to-class="-translate-x-full"
    >
      <aside
        v-if="sidebarOpen"
        class="fixed top-0 left-0 h-full w-72 max-w-[85vw] bg-slate-800 shadow-2xl z-50 lg:hidden overflow-y-auto"
      >
        <!-- Mobile Sidebar Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-700">
          <div class="flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-md">
              <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <span class="text-lg font-bold text-white">Menu</span>
          </div>
          <button
            @click="sidebarOpen = false"
            class="p-2 rounded-xl text-slate-400 hover:bg-slate-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
            aria-label="Close menu"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Mobile Sidebar Navigation -->
        <nav class="py-4 px-3 space-y-3">
          <router-link
            v-for="item in navItems"
            :key="item.route"
            :to="item.route"
            class="flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
            :class="isActive(item.route)
              ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30'
              : 'text-slate-300 hover:bg-slate-700 hover:text-white'"
            @click.native="closeSidebarOnMobile"
          >
            <span class="w-5 h-5 mr-3 flex-shrink-0" v-html="item.icon"></span>
            {{ item.label }}
            <svg
              v-if="isActive(item.route)"
              class="w-4 h-4 ml-auto text-white/70"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </router-link>
        </nav>

        <!-- Mobile Sidebar Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
          <div class="flex items-center px-3 py-3 bg-slate-700/50 rounded-xl">
            <div class="relative">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-md">
                {{ userInitials }}
              </div>
              <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-slate-700 rounded-full"></span>
            </div>
            <div class="ml-3 flex-1 min-w-0">
              <p class="text-sm font-semibold text-white truncate">{{ userName }}</p>
              <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
            </div>
          </div>
        </div>
      </aside>
    </transition>

    <!-- Desktop Sidebar -->
    <aside v-if="isDesktop" class="fixed top-16 left-0 z-20 h-[calc(100vh-4rem)] w-64 bg-slate-800 overflow-y-auto">
      <nav class="mt-4 px-3 space-y-3">
        <router-link
          v-for="item in navItems"
          :key="'desktop-' + item.route"
          :to="item.route"
          class="flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
          :class="isActive(item.route)
            ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30'
            : 'text-slate-300 hover:bg-slate-700 hover:text-white'"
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
      isDesktop: window.innerWidth >= 1024,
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
    userEmail: function () {
      return auth.user ? auth.user.email : '';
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

  watch: {
    sidebarOpen: function (isOpen) {
      if (isOpen) {
        document.body.style.overflow = 'hidden';
      } else {
        document.body.style.overflow = '';
      }
    },
  },

  mounted: function () {
    window.addEventListener('keydown', this.handleEscape);
  },

  beforeDestroy: function () {
    window.removeEventListener('keydown', this.handleEscape);
    document.body.style.overflow = '';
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

    closeUserMenu: function () {
      this.showUserMenu = false;
    },

    handleEscape: function (e) {
      if (e.key === 'Escape') {
        this.sidebarOpen = false;
        this.showUserMenu = false;
      }
    },

    isActive: function (route) {
      return this.$route.path === route;
    },

    handleLogout: function () {
      var self = this;
      this.showUserMenu = false;
      this.sidebarOpen = false;
      auth.logout().then(function () {
        self.$router.push('/admin/login');
      }).catch(function () {
        self.$router.push('/admin/login');
      });
    },
  },

  directives: {
    'click-outside': {
      bind: function (el, binding) {
        el._clickOutside = function (event) {
          if (!(el === event.target || el.contains(event.target))) {
            binding.value();
          }
        };
        document.addEventListener('click', el._clickOutside);
      },
      unbind: function (el) {
        document.removeEventListener('click', el._clickOutside);
      },
    },
  },
};
</script>
