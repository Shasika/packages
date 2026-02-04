<template>
  <div class="min-h-screen flex flex-col bg-gray-50">
    <!-- Mobile Menu Backdrop -->
    <transition
      enter-active-class="transition-opacity ease-out duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="mobileMenuOpen"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden"
        @click="closeMobileMenu"
      ></div>
    </transition>

    <!-- Top Navigation Bar -->
    <nav
      class="fixed w-full top-0 z-50 transition-all duration-300"
      :class="[
        scrolled ? 'bg-white/95 backdrop-blur-md' : 'bg-transparent',
        scrolled ? 'shadow-md shadow-gray-900/5' : ''
      ]"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 lg:h-20">
          <!-- Logo / Brand -->
          <router-link to="/" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:shadow-indigo-500/50 group-hover:scale-105 transition-all duration-300">
              <svg class="h-6 w-6 text-white group-hover:rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <span class="text-xl font-bold transition-colors duration-200" :class="scrolled || !hasGradientHero ? 'text-gray-900' : 'text-white'">
              ClientHub
            </span>
          </router-link>

          <!-- Desktop Nav Links -->
          <div class="hidden md:flex items-center space-x-1">
            <!-- Navigation Links with Active Indicator -->
            <router-link
              to="/"
              exact
              class="nav-link relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
              :class="[getNavLinkClass, { 'nav-link-light': !scrolled && hasGradientHero }]"
              active-class="nav-link-active"
            >
              <span class="relative z-10">Home</span>
              <span class="nav-link-indicator" :class="!scrolled && hasGradientHero ? 'nav-link-indicator-light' : ''"></span>
            </router-link>
            <router-link
              to="/packages"
              class="nav-link relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
              :class="[getNavLinkClass, { 'nav-link-light': !scrolled && hasGradientHero }]"
              active-class="nav-link-active"
            >
              <span class="relative z-10">Pricing</span>
              <span class="nav-link-indicator" :class="!scrolled && hasGradientHero ? 'nav-link-indicator-light' : ''"></span>
            </router-link>
            <!-- Divider -->
            <div class="w-px h-6 mx-2" :class="scrolled || !hasGradientHero ? 'bg-gray-200' : 'bg-white/20'"></div>

            <template v-if="!authenticated">
              <router-link
                to="/login"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
                :class="getNavLinkClass"
              >
                Login
              </router-link>
              <router-link
                to="/register"
                class="group ml-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              >
                <span class="flex items-center">
                  Get Started Free
                  <svg class="ml-1.5 w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </span>
              </router-link>
            </template>

            <template v-else>
              <!-- User Dropdown -->
              <div class="relative ml-2" v-click-outside="closeUserMenu">
                <button
                  @click="toggleUserMenu"
                  class="flex items-center space-x-3 px-3 py-2 rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
                  :class="scrolled || !hasGradientHero ? 'hover:bg-gray-100' : 'hover:bg-white/10'"
                  aria-haspopup="true"
                  :aria-expanded="userMenuOpen"
                >
                  <div class="relative">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-semibold shadow-md ring-2 ring-white/20">
                      {{ userInitials }}
                    </div>
                    <!-- Online indicator -->
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>
                  </div>
                  <span class="text-sm font-medium max-w-[100px] truncate" :class="scrolled || !hasGradientHero ? 'text-gray-700' : 'text-white'">
                    {{ userName }}
                  </span>
                  <svg
                    class="w-4 h-4 transition-transform duration-200"
                    :class="[userMenuOpen ? 'rotate-180' : '', scrolled || !hasGradientHero ? 'text-gray-500' : 'text-white/70']"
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
                    v-if="userMenuOpen"
                    class="absolute right-0 mt-2 w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl shadow-gray-900/10 border border-gray-100 py-2 z-50"
                  >
                    <!-- User Info Header -->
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
                    <!-- Menu Items -->
                    <div class="py-1">
                      <router-link
                        to="/profile"
                        class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors group"
                        @click.native="closeUserMenu"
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
                    <!-- Logout -->
                    <div class="border-t border-gray-100 pt-1">
                      <button
                        @click="handleLogout"
                        class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group"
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
            </template>
          </div>

          <!-- Mobile Hamburger Button -->
          <div class="md:hidden">
            <button
              @click="toggleMobileMenu"
              class="relative inline-flex items-center justify-center p-2 rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
              :class="scrolled || !hasGradientHero ? 'text-gray-600 hover:bg-gray-100' : 'text-white hover:bg-white/10'"
              style="min-width: 44px; min-height: 44px;"
              aria-label="Toggle menu"
              :aria-expanded="mobileMenuOpen"
            >
              <!-- Animated Hamburger Icon -->
              <div class="w-6 h-5 relative flex flex-col justify-between">
                <span
                  class="w-full h-0.5 rounded-full transition-all duration-300 origin-center"
                  :class="[
                    scrolled || !hasGradientHero ? 'bg-gray-600' : 'bg-white',
                    mobileMenuOpen ? 'rotate-45 translate-y-2' : ''
                  ]"
                ></span>
                <span
                  class="w-full h-0.5 rounded-full transition-all duration-300"
                  :class="[
                    scrolled || !hasGradientHero ? 'bg-gray-600' : 'bg-white',
                    mobileMenuOpen ? 'opacity-0 scale-0' : 'opacity-100 scale-100'
                  ]"
                ></span>
                <span
                  class="w-full h-0.5 rounded-full transition-all duration-300 origin-center"
                  :class="[
                    scrolled || !hasGradientHero ? 'bg-gray-600' : 'bg-white',
                    mobileMenuOpen ? '-rotate-45 -translate-y-2' : ''
                  ]"
                ></span>
              </div>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu Slide-in Panel -->
      <transition
        enter-active-class="transition ease-out duration-300"
        enter-from-class="opacity-0 translate-x-full"
        enter-to-class="opacity-100 translate-x-0"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="opacity-100 translate-x-0"
        leave-to-class="opacity-0 translate-x-full"
      >
        <div
          v-if="mobileMenuOpen"
          class="fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-white shadow-2xl z-50 md:hidden overflow-y-auto"
        >
          <!-- Mobile Menu Header -->
          <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div class="flex items-center space-x-3">
              <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-md">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <span class="text-lg font-bold text-gray-900">Menu</span>
            </div>
            <button
              @click="closeMobileMenu"
              class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
              aria-label="Close menu"
            >
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Mobile Menu Content -->
          <div class="px-4 py-4">
            <!-- Navigation Links -->
            <div class="space-y-1">
              <router-link
                to="/"
                exact
                class="mobile-nav-link flex items-center px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all"
                active-class="mobile-nav-link-active text-indigo-600 bg-indigo-50 border-l-4 border-indigo-600"
                @click.native="closeMobileMenu"
              >
                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Home
              </router-link>
              <router-link
                to="/packages"
                class="mobile-nav-link flex items-center px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all"
                active-class="mobile-nav-link-active text-indigo-600 bg-indigo-50 border-l-4 border-indigo-600"
                @click.native="closeMobileMenu"
              >
                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Pricing
              </router-link>
            </div>

            <!-- Auth Section -->
            <template v-if="!authenticated">
              <div class="mt-6 pt-6 border-t border-gray-100 space-y-3">
                <router-link
                  to="/login"
                  class="flex items-center justify-center px-4 py-3 rounded-xl text-base font-medium text-gray-700 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all"
                  @click.native="closeMobileMenu"
                >
                  <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                  </svg>
                  Login
                </router-link>
                <router-link
                  to="/register"
                  class="flex items-center justify-center px-4 py-3 rounded-xl text-base font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all"
                  @click.native="closeMobileMenu"
                >
                  Get Started Free
                  <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </router-link>
              </div>
            </template>

            <template v-else>
              <div class="mt-6 pt-6 border-t border-gray-100">
                <!-- User Info Card -->
                <div class="flex items-center px-4 py-4 mb-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl">
                  <div class="relative">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-base font-bold shadow-md">
                      {{ userInitials }}
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                  </div>
                  <div class="ml-3 flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ userName }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ userEmail }}</p>
                  </div>
                </div>
                <!-- User Actions -->
                <div class="space-y-1">
                  <router-link
                    to="/profile"
                    class="mobile-nav-link flex items-center px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all"
                    active-class="mobile-nav-link-active text-indigo-600 bg-indigo-50"
                    @click.native="closeMobileMenu"
                  >
                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    My Profile
                    <svg class="w-4 h-4 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                  </router-link>
                  <button
                    @click="handleLogout"
                    class="flex items-center w-full px-4 py-3 rounded-xl text-base font-medium text-red-600 hover:bg-red-50 transition-all"
                  >
                    <svg class="w-5 h-5 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sign Out
                  </button>
                </div>
              </div>
            </template>
          </div>
        </div>
      </transition>
    </nav>

    <!-- Spacer for fixed nav -->
    <div :class="hasGradientHero ? '' : 'h-16 lg:h-20'"></div>

    <!-- Main Content -->
    <main class="flex-1">
      <router-view />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white relative overflow-hidden">
      <!-- Gradient Line at Top -->
      <div class="h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

      <!-- Background Decoration -->
      <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-500/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
      <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Footer Content -->
        <div class="py-12 lg:py-16">
          <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 lg:gap-12">
            <!-- Brand Column -->
            <div class="col-span-2 md:col-span-4 lg:col-span-2">
              <router-link to="/" class="flex items-center gap-3 group mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:shadow-indigo-500/50 transition-shadow">
                  <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                  </svg>
                </div>
                <span class="text-xl font-bold">ClientHub</span>
              </router-link>
              <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-sm">
                Streamline your projects, collaborate seamlessly, and achieve more with our intuitive platform designed for modern teams.
              </p>
              <!-- Social Links -->
              <div class="flex gap-3">
                <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-indigo-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300 group">
                  <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                  </svg>
                </a>
                <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gray-700 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300 group">
                  <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                  </svg>
                </a>
                <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-blue-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300 group">
                  <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                  </svg>
                </a>
                <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-pink-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300 group">
                  <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                  </svg>
                </a>
              </div>
            </div>

            <!-- Product Column -->
            <div>
              <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Product</h3>
              <ul class="space-y-3">
                <li>
                  <router-link to="/" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Features</span>
                  </router-link>
                </li>
                <li>
                  <router-link to="/packages" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Pricing</span>
                  </router-link>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Integrations</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Changelog</span>
                  </a>
                </li>
              </ul>
            </div>

            <!-- Company Column -->
            <div>
              <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Company</h3>
              <ul class="space-y-3">
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">About Us</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Careers</span>
                    <span class="ml-2 px-1.5 py-0.5 text-xs bg-indigo-500/20 text-indigo-400 rounded">Hiring</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Blog</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Contact</span>
                  </a>
                </li>
              </ul>
            </div>

            <!-- Support Column -->
            <div>
              <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Support</h3>
              <ul class="space-y-3">
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Help Center</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Documentation</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">API Reference</span>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors inline-flex items-center group">
                    <span class="group-hover:translate-x-1 transition-transform">Status</span>
                    <span class="ml-2 w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="py-6 border-t border-gray-800">
          <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <!-- Copyright -->
            <p class="text-gray-500 text-sm">
              &copy; {{ currentYear }} ClientHub. All rights reserved.
            </p>

            <!-- Legal Links -->
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
              <a href="#" class="text-gray-500 hover:text-gray-300 text-sm transition-colors">Privacy Policy</a>
              <a href="#" class="text-gray-500 hover:text-gray-300 text-sm transition-colors">Terms of Service</a>
              <a href="#" class="text-gray-500 hover:text-gray-300 text-sm transition-colors">Cookie Policy</a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import auth from '../services/auth';

export default {
  name: 'MainLayout',

  data: function () {
    return {
      mobileMenuOpen: false,
      userMenuOpen: false,
      scrolled: false,
    };
  },

  computed: {
    currentYear: function () {
      return new Date().getFullYear();
    },
    authenticated: function () {
      return auth.authenticated;
    },
    userName: function () {
      return auth.user ? auth.user.name : '';
    },
    userEmail: function () {
      return auth.user ? auth.user.email : '';
    },
    userInitials: function () {
      if (auth.user && auth.user.name) {
        var words = auth.user.name.split(' ');
        var initials = '';
        for (var i = 0; i < Math.min(words.length, 2); i++) {
          initials += words[i].charAt(0).toUpperCase();
        }
        return initials;
      }
      return 'U';
    },
    isHomePage: function () {
      return this.$route.path === '/';
    },
    hasGradientHero: function () {
      return this.$route.path === '/' || this.$route.path === '/packages';
    },
    getNavLinkClass: function () {
      if (this.scrolled || !this.hasGradientHero) {
        return 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50';
      }
      return 'text-white/90 hover:text-white hover:bg-white/10';
    },
  },

  watch: {
    mobileMenuOpen: function (isOpen) {
      // Prevent body scroll when mobile menu is open
      if (isOpen) {
        document.body.style.overflow = 'hidden';
      } else {
        document.body.style.overflow = '';
      }
    },
  },

  mounted: function () {
    window.addEventListener('scroll', this.handleScroll);
    window.addEventListener('keydown', this.handleEscape);
    this.handleScroll();
  },

  beforeDestroy: function () {
    window.removeEventListener('scroll', this.handleScroll);
    window.removeEventListener('keydown', this.handleEscape);
    document.body.style.overflow = '';
  },

  methods: {
    handleScroll: function () {
      this.scrolled = window.scrollY > 20;
    },

    handleEscape: function (e) {
      if (e.key === 'Escape') {
        this.closeMobileMenu();
        this.closeUserMenu();
      }
    },

    toggleMobileMenu: function () {
      this.mobileMenuOpen = !this.mobileMenuOpen;
    },

    closeMobileMenu: function () {
      this.mobileMenuOpen = false;
    },

    toggleUserMenu: function () {
      this.userMenuOpen = !this.userMenuOpen;
    },

    closeUserMenu: function () {
      this.userMenuOpen = false;
    },

    scrollToSection: function (sectionId) {
      var element = document.getElementById(sectionId);
      if (element) {
        var offset = 80;
        var top = element.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    },

    handleLogout: function () {
      var self = this;
      this.closeMobileMenu();
      this.closeUserMenu();
      auth.logout().then(function () {
        self.$router.push('/login');
      }).catch(function () {
        self.$router.push('/login');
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

<style scoped>
/* Desktop nav link active indicator */
.nav-link-indicator {
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 0;
  height: 2px;
  background: linear-gradient(to right, #6366f1, #a855f7);
  border-radius: 1px;
  transform: translateX(-50%);
  transition: width 0.3s ease, background 0.3s ease;
}

/* Light variant for gradient hero backgrounds */
.nav-link-indicator-light {
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
}

.nav-link:hover .nav-link-indicator,
.nav-link-active .nav-link-indicator {
  width: 60%;
}

.nav-link-active .nav-link-indicator {
  width: 80%;
}

/* Active state styling for light background (gradient hero) */
.nav-link-light.nav-link-active {
  background: rgba(255, 255, 255, 0.15);
}

/* Mobile nav link active state */
.mobile-nav-link-active {
  position: relative;
}

.mobile-nav-link-active svg {
  color: #6366f1 !important;
}

/* Smooth transitions */
.nav-link {
  position: relative;
  overflow: hidden;
}

.nav-link::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
  opacity: 0;
  transition: opacity 0.3s ease;
  border-radius: 0.5rem;
}

.nav-link:hover::before {
  opacity: 1;
}

/* Light variant hover effect */
.nav-link-light::before {
  background: rgba(255, 255, 255, 0.1);
}

/* Respect reduced motion preference */
@media (prefers-reduced-motion: reduce) {
  .nav-link-indicator,
  .nav-link::before,
  * {
    transition: none !important;
    animation: none !important;
  }
}
</style>
