<template>
  <div>
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 overflow-hidden">
      <!-- Animated Background Elements -->
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-indigo-400/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-2xl"></div>

        <!-- Floating Shapes -->
        <div class="absolute top-20 right-20 w-20 h-20 border border-white/20 rounded-2xl rotate-12 animate-float"></div>
        <div class="absolute bottom-32 left-20 w-16 h-16 border border-white/10 rounded-full animate-float-delayed"></div>
        <div class="absolute top-1/3 right-1/4 w-12 h-12 bg-white/5 rounded-xl rotate-45 animate-float"></div>

        <!-- Floating Particles -->
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white/30 rounded-full animate-particle-1"></div>
        <div class="absolute top-3/4 left-1/3 w-1.5 h-1.5 bg-white/20 rounded-full animate-particle-2"></div>
        <div class="absolute top-1/2 right-1/3 w-2 h-2 bg-white/25 rounded-full animate-particle-3"></div>
        <div class="absolute bottom-1/4 right-1/4 w-1 h-1 bg-white/30 rounded-full animate-particle-1"></div>
        <div class="absolute top-1/3 left-1/2 w-1.5 h-1.5 bg-white/20 rounded-full animate-particle-2"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-40">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
          <!-- Left Content -->
          <div class="text-center lg:text-left">
            <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6">
              <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
              New: AI-powered insights now available
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
              Simplify Your
              <span class="block bg-gradient-to-r from-blue-200 via-purple-200 to-pink-200 bg-clip-text text-transparent">
                <span class="typing-text">{{ typedText }}</span><span class="typing-cursor">|</span>
              </span>
            </h1>

            <p class="mt-6 text-lg sm:text-xl text-blue-100/90 leading-relaxed max-w-xl mx-auto lg:mx-0">
              Streamline your projects, collaborate seamlessly, and achieve more with our intuitive platform designed for modern teams.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
              <router-link
                to="/register"
                class="group inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-2xl text-indigo-700 bg-white hover:bg-blue-50 shadow-xl shadow-indigo-900/20 hover:shadow-2xl hover:shadow-indigo-900/30 transition-all duration-300"
              >
                Start Free Trial
                <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </router-link>
              <a
                href="#how-it-works"
                class="group inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-2xl text-white border-2 border-white/30 hover:bg-white/10 backdrop-blur-sm transition-all duration-300"
                @click.prevent="scrollToSection('how-it-works')"
              >
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8 5v14l11-7z"/>
                </svg>
                Watch Demo
              </a>
            </div>

            <!-- Trust Badges -->
            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-6 text-white/70">
              <div class="flex items-center">
                <div class="flex -space-x-2">
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-400 to-pink-600 border-2 border-white/20"></div>
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-white/20"></div>
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-green-600 border-2 border-white/20"></div>
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 border-2 border-white/20"></div>
                </div>
                <span class="ml-3 text-sm">10k+ happy users</span>
              </div>
              <div class="flex items-center">
                <div class="flex">
                  <svg v-for="i in 5" :key="i" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                </div>
                <span class="ml-2 text-sm">4.9/5 rating</span>
              </div>
            </div>
          </div>

          <!-- Right Content - Dashboard Preview -->
          <div class="relative hidden lg:block">
            <div class="relative">
              <!-- Main Dashboard Card -->
              <div class="bg-white/10 backdrop-blur-xl rounded-3xl p-6 border border-white/20 shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                  <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                  </div>
                  <div class="text-white/60 text-sm">Dashboard</div>
                </div>

                <!-- Mini Stats -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                  <div class="bg-white/10 rounded-xl p-4">
                    <div class="text-2xl font-bold text-white">248</div>
                    <div class="text-xs text-white/60">Projects</div>
                  </div>
                  <div class="bg-white/10 rounded-xl p-4">
                    <div class="text-2xl font-bold text-white">12k</div>
                    <div class="text-xs text-white/60">Tasks</div>
                  </div>
                  <div class="bg-white/10 rounded-xl p-4">
                    <div class="text-2xl font-bold text-white">98%</div>
                    <div class="text-xs text-white/60">Complete</div>
                  </div>
                </div>

                <!-- Mini Chart -->
                <div class="bg-white/10 rounded-xl p-4">
                  <div class="flex items-end justify-between h-24 gap-2">
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 40%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 60%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 45%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 80%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 65%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 90%"></div>
                    <div class="w-full bg-gradient-to-t from-indigo-400 to-purple-400 rounded-t-lg" style="height: 75%"></div>
                  </div>
                </div>
              </div>

              <!-- Floating Notification Card -->
              <div class="absolute -right-8 top-1/4 bg-white rounded-2xl p-4 shadow-xl animate-float">
                <div class="flex items-center space-x-3">
                  <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-gray-900">Task Completed</div>
                    <div class="text-xs text-gray-500">Just now</div>
                  </div>
                </div>
              </div>

              <!-- Floating Stats Card -->
              <div class="absolute -left-8 bottom-1/4 bg-white rounded-2xl p-4 shadow-xl animate-float-delayed">
                <div class="flex items-center space-x-3">
                  <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-gray-900">+24% Growth</div>
                    <div class="text-xs text-gray-500">This month</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Scroll Indicator -->
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/60 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
      </div>
    </section>

    <!-- Logos Section -->
    <section class="py-6 bg-white border-b border-gray-100">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center items-center gap-x-10 gap-y-4 text-gray-400">
          <span class="text-xs uppercase tracking-wider">Trusted by</span>
          <span class="text-lg font-bold hover:text-gray-600 transition-colors cursor-default">Spotify</span>
          <span class="text-lg font-bold hover:text-gray-600 transition-colors cursor-default">Slack</span>
          <span class="text-lg font-bold hover:text-gray-600 transition-colors cursor-default">Notion</span>
          <span class="text-lg font-bold hover:text-gray-600 transition-colors cursor-default">Figma</span>
          <span class="text-lg font-bold hover:text-gray-600 transition-colors cursor-default">Linear</span>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-gray-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Everything you need to <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">succeed</span>
          </h2>
          <p class="mt-3 text-gray-600">
            All the tools to manage your projects effectively.
          </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
          <!-- Feature 1 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-indigo-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:via-indigo-500/10 group-hover:to-purple-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors">Lightning Fast</h3>
              <p class="text-sm text-gray-600">Optimized infrastructure for instant data loading.</p>
            </div>
          </div>

          <!-- Feature 2 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }" style="animation-delay: 0.1s">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/0 via-pink-500/0 to-rose-500/0 group-hover:from-purple-500/10 group-hover:via-pink-500/10 group-hover:to-rose-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-purple-600 transition-colors">Secure by Default</h3>
              <p class="text-sm text-gray-600">Enterprise-grade encryption keeps data safe.</p>
            </div>
          </div>

          <!-- Feature 3 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }" style="animation-delay: 0.2s">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/0 via-teal-500/0 to-cyan-500/0 group-hover:from-emerald-500/10 group-hover:via-teal-500/10 group-hover:to-cyan-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-emerald-600 transition-colors">Team Collaboration</h3>
              <p class="text-sm text-gray-600">Real-time collaboration with your entire team.</p>
            </div>
          </div>

          <!-- Feature 4 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }" style="animation-delay: 0.3s">
            <div class="absolute inset-0 bg-gradient-to-r from-amber-500/0 via-orange-500/0 to-red-500/0 group-hover:from-amber-500/10 group-hover:via-orange-500/10 group-hover:to-red-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-amber-600 transition-colors">Analytics</h3>
              <p class="text-sm text-gray-600">Actionable insights for data-driven decisions.</p>
            </div>
          </div>

          <!-- Feature 5 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }" style="animation-delay: 0.4s">
            <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/0 via-blue-500/0 to-indigo-500/0 group-hover:from-cyan-500/10 group-hover:via-blue-500/10 group-hover:to-indigo-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-cyan-600 transition-colors">Custom Workflows</h3>
              <p class="text-sm text-gray-600">Automate repetitive tasks effortlessly.</p>
            </div>
          </div>

          <!-- Feature 6 -->
          <div class="feature-card group relative bg-white rounded-2xl p-5 sm:p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden" :class="{ 'animate-fade-in-up': featuresVisible }" style="animation-delay: 0.5s">
            <div class="absolute inset-0 bg-gradient-to-r from-rose-500/0 via-pink-500/0 to-purple-500/0 group-hover:from-rose-500/10 group-hover:via-pink-500/10 group-hover:to-purple-500/10 transition-all duration-500"></div>
            <div class="relative">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-500 to-pink-600 flex items-center justify-center mb-4 shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
                </svg>
              </div>
              <h3 class="font-bold text-gray-900 mb-1 group-hover:text-rose-600 transition-colors">100+ Integrations</h3>
              <p class="text-sm text-gray-600">Connect with Slack, GitHub, and more.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-14 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Get started in <span class="bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">3 steps</span>
          </h2>
        </div>

        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <!-- Step 1 -->
          <div class="flex-1 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0 shadow-md">
              <span class="text-lg font-bold text-white">1</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900">Create Account</h3>
              <p class="text-sm text-gray-600">Sign up free in seconds</p>
            </div>
          </div>

          <!-- Arrow -->
          <div class="hidden md:block text-gray-300">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </div>

          <!-- Step 2 -->
          <div class="flex-1 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center flex-shrink-0 shadow-md">
              <span class="text-lg font-bold text-white">2</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900">Setup Workspace</h3>
              <p class="text-sm text-gray-600">Create projects & invite team</p>
            </div>
          </div>

          <!-- Arrow -->
          <div class="hidden md:block text-gray-300">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </div>

          <!-- Step 3 -->
          <div class="flex-1 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center flex-shrink-0 shadow-md">
              <span class="text-lg font-bold text-white">3</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900">Start Working</h3>
              <p class="text-sm text-gray-600">Collaborate & track progress</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section ref="statsSection" class="py-12 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-700 relative overflow-hidden">
      <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 20px 20px;"></div>
      <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
          <div class="group">
            <div class="text-3xl sm:text-4xl font-bold text-white mb-1 tabular-nums">
              <span>{{ animatedStats.users }}</span>K+
            </div>
            <div class="text-sm text-white/70 group-hover:text-white transition-colors">Active Users</div>
          </div>
          <div class="group">
            <div class="text-3xl sm:text-4xl font-bold text-white mb-1 tabular-nums">
              <span>{{ animatedStats.tasks }}</span>M+
            </div>
            <div class="text-sm text-white/70 group-hover:text-white transition-colors">Tasks Done</div>
          </div>
          <div class="group">
            <div class="text-3xl sm:text-4xl font-bold text-white mb-1 tabular-nums">
              <span>{{ animatedStats.uptime }}</span>%
            </div>
            <div class="text-sm text-white/70 group-hover:text-white transition-colors">Uptime</div>
          </div>
          <div class="group">
            <div class="text-3xl sm:text-4xl font-bold text-white mb-1">
              24/7
            </div>
            <div class="text-sm text-white/70 group-hover:text-white transition-colors">Support</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-14 bg-gray-50">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Loved by teams <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">everywhere</span>
          </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
          <!-- Testimonial 1 -->
          <div class="group bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-lg hover:border-indigo-100 transition-all duration-300 relative">
            <div class="absolute -top-3 -left-2 text-6xl text-indigo-100 font-serif leading-none select-none">"</div>
            <div class="relative">
              <div class="flex gap-0.5 mb-3">
                <svg v-for="i in 5" :key="i" class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
              </div>
              <p class="text-sm text-gray-600 mb-4 italic">Increased our productivity by 40% since switching to ClientHub.</p>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-semibold ring-2 ring-white shadow-md">SJ</div>
                <div>
                  <div class="text-sm font-semibold text-gray-900">Sarah Johnson</div>
                  <div class="text-xs text-gray-500">PM, TechCorp</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Testimonial 2 -->
          <div class="group bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-lg hover:border-emerald-100 transition-all duration-300 relative">
            <div class="absolute -top-3 -left-2 text-6xl text-emerald-100 font-serif leading-none select-none">"</div>
            <div class="relative">
              <div class="flex gap-0.5 mb-3">
                <svg v-for="i in 5" :key="i" class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
              </div>
              <p class="text-sm text-gray-600 mb-4 italic">The best project management tool. Intuitive interface and perfect features.</p>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-xs font-semibold ring-2 ring-white shadow-md">MC</div>
                <div>
                  <div class="text-sm font-semibold text-gray-900">Michael Chen</div>
                  <div class="text-xs text-gray-500">CEO, StartupXYZ</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Testimonial 3 -->
          <div class="group bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-lg hover:border-amber-100 transition-all duration-300 relative">
            <div class="absolute -top-3 -left-2 text-6xl text-amber-100 font-serif leading-none select-none">"</div>
            <div class="relative">
              <div class="flex gap-0.5 mb-3">
                <svg v-for="i in 5" :key="i" class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
              </div>
              <p class="text-sm text-gray-600 mb-4 italic">Outstanding support and constant improvements. Gets better every update.</p>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white text-xs font-semibold ring-2 ring-white shadow-md">EP</div>
                <div>
                  <div class="text-sm font-semibold text-gray-900">Emily Parker</div>
                  <div class="text-xs text-gray-500">Design Lead, Creative Co</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-14 bg-white">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Frequently Asked <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Questions</span>
          </h2>
        </div>

        <div class="space-y-3">
          <div v-for="(faq, index) in faqs" :key="index" class="border border-gray-200 rounded-xl overflow-hidden">
            <button
              @click="toggleFaq(index)"
              class="w-full px-5 py-4 text-left flex items-center justify-between bg-white hover:bg-gray-50 transition-colors"
            >
              <span class="font-medium text-gray-900">{{ faq.question }}</span>
              <svg
                class="w-5 h-5 text-gray-500 transition-transform duration-300"
                :class="{ 'rotate-180': faq.open }"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div
              class="overflow-hidden transition-all duration-300"
              :style="{ maxHeight: faq.open ? '200px' : '0' }"
            >
              <p class="px-5 pb-4 text-sm text-gray-600">{{ faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 relative overflow-hidden">
      <!-- Background decoration -->
      <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
      </div>

      <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-4">
          Ready to transform your workflow?
        </h2>
        <p class="text-lg text-blue-100 mb-8 max-w-xl mx-auto">
          Join thousands of teams using ClientHub. Start free today.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
          <router-link
            to="/register"
            class="group inline-flex items-center justify-center px-6 py-3 text-base font-semibold rounded-xl text-indigo-700 bg-white hover:bg-blue-50 shadow-lg hover:shadow-xl transition-all duration-300"
          >
            Get Started Free
            <svg class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </router-link>
          <router-link
            to="/login"
            class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold rounded-xl text-white border-2 border-white/30 hover:bg-white/10 transition-all duration-300"
          >
            Sign In
          </router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'HomePage',

  data: function () {
    return {
      // Typing animation
      typedText: '',
      textOptions: ['Workflow Today', 'Team Productivity', 'Project Success'],
      currentTextIndex: 0,
      isDeleting: false,
      typingSpeed: 100,

      // Animated stats
      animatedStats: {
        users: 0,
        tasks: 0,
        uptime: 0,
      },
      statsAnimated: false,

      // Features visibility
      featuresVisible: false,

      // FAQ
      faqs: [
        {
          question: 'How do I get started with ClientHub?',
          answer: 'Simply sign up for a free account, create your first workspace, and invite your team members. Our onboarding wizard will guide you through the setup process in under 5 minutes.',
          open: false,
        },
        {
          question: 'Is there a free trial available?',
          answer: 'Yes! We offer a 14-day free trial with full access to all features. No credit card required to start.',
          open: false,
        },
        {
          question: 'Can I integrate with other tools?',
          answer: 'Absolutely! ClientHub integrates with 100+ popular tools including Slack, GitHub, Google Workspace, Jira, and many more.',
          open: false,
        },
        {
          question: 'Is my data secure?',
          answer: 'Security is our top priority. We use enterprise-grade encryption, SOC 2 compliance, and regular security audits to keep your data safe.',
          open: false,
        },
      ],
    };
  },

  mounted: function () {
    this.typeText();
    this.setupScrollObserver();
  },

  beforeDestroy: function () {
    if (this.typingTimeout) {
      clearTimeout(this.typingTimeout);
    }
  },

  methods: {
    scrollToSection: function (sectionId) {
      var element = document.getElementById(sectionId);
      if (element) {
        var offset = 80;
        var top = element.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    },

    typeText: function () {
      var self = this;
      var currentWord = this.textOptions[this.currentTextIndex];
      var currentLength = this.typedText.length;

      if (this.isDeleting) {
        this.typedText = currentWord.substring(0, currentLength - 1);
      } else {
        this.typedText = currentWord.substring(0, currentLength + 1);
      }

      var speed = this.isDeleting ? 50 : this.typingSpeed;

      if (!this.isDeleting && this.typedText === currentWord) {
        speed = 2000;
        this.isDeleting = true;
      } else if (this.isDeleting && this.typedText === '') {
        this.isDeleting = false;
        this.currentTextIndex = (this.currentTextIndex + 1) % this.textOptions.length;
        speed = 500;
      }

      this.typingTimeout = setTimeout(function () {
        self.typeText();
      }, speed);
    },

    setupScrollObserver: function () {
      var self = this;

      // Observe stats section
      var statsObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting && !self.statsAnimated) {
            self.animateStats();
            self.statsAnimated = true;
          }
        });
      }, { threshold: 0.5 });

      if (this.$refs.statsSection) {
        statsObserver.observe(this.$refs.statsSection);
      }

      // Observe features section
      var featuresObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            self.featuresVisible = true;
          }
        });
      }, { threshold: 0.2 });

      var featuresSection = document.getElementById('features');
      if (featuresSection) {
        featuresObserver.observe(featuresSection);
      }
    },

    animateStats: function () {
      var self = this;
      var duration = 2000;
      var steps = 60;
      var stepTime = duration / steps;

      var targets = { users: 10, tasks: 50, uptime: 99.9 };
      var current = { users: 0, tasks: 0, uptime: 0 };
      var step = 0;

      var interval = setInterval(function () {
        step++;
        var progress = step / steps;
        var easeProgress = 1 - Math.pow(1 - progress, 3);

        self.animatedStats.users = Math.round(targets.users * easeProgress);
        self.animatedStats.tasks = Math.round(targets.tasks * easeProgress);
        self.animatedStats.uptime = (targets.uptime * easeProgress).toFixed(1);

        if (step >= steps) {
          clearInterval(interval);
          self.animatedStats.users = targets.users;
          self.animatedStats.tasks = targets.tasks;
          self.animatedStats.uptime = targets.uptime;
        }
      }, stepTime);
    },

    toggleFaq: function (index) {
      this.faqs[index].open = !this.faqs[index].open;
    },
  },
};
</script>

<style scoped>
/* Floating animations */
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

@keyframes float-delayed {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}

.animate-float-delayed {
  animation: float-delayed 4s ease-in-out infinite;
  animation-delay: 1s;
}

/* Particle animations */
@keyframes particle-1 {
  0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
  50% { transform: translate(20px, -30px) scale(1.5); opacity: 0.6; }
}

@keyframes particle-2 {
  0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.2; }
  50% { transform: translate(-15px, -25px) scale(1.3); opacity: 0.5; }
}

@keyframes particle-3 {
  0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.25; }
  50% { transform: translate(10px, -20px) scale(1.4); opacity: 0.55; }
}

.animate-particle-1 {
  animation: particle-1 4s ease-in-out infinite;
}

.animate-particle-2 {
  animation: particle-2 5s ease-in-out infinite;
  animation-delay: 0.5s;
}

.animate-particle-3 {
  animation: particle-3 6s ease-in-out infinite;
  animation-delay: 1s;
}

/* Typing cursor */
.typing-cursor {
  animation: blink 1s infinite;
  font-weight: 100;
}

@keyframes blink {
  0%, 50% { opacity: 1; }
  51%, 100% { opacity: 0; }
}

/* Fade in up animation */
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.6s ease-out forwards;
}

.feature-card {
  opacity: 0;
}

.feature-card.animate-fade-in-up {
  opacity: 1;
}

/* Gradient border glow effect */
.feature-card::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 1rem;
  padding: 2px;
  background: linear-gradient(135deg, transparent, transparent);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  opacity: 0;
  transition: opacity 0.5s;
}

.feature-card:hover::before {
  background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899);
  opacity: 1;
}

/* Respect user's motion preferences */
@media (prefers-reduced-motion: reduce) {
  .animate-float,
  .animate-float-delayed,
  .animate-particle-1,
  .animate-particle-2,
  .animate-particle-3,
  .typing-cursor,
  .animate-fade-in-up {
    animation: none;
  }

  .feature-card {
    opacity: 1;
  }
}
</style>
