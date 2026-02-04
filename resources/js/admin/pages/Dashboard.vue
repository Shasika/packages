<template>
  <div class="min-h-screen">
    <!-- Loading State -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-32">
      <div class="relative">
        <div class="w-16 h-16 border-4 border-indigo-200 rounded-full animate-spin border-t-indigo-600"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="w-8 h-8 bg-indigo-600 rounded-full animate-pulse"></div>
        </div>
      </div>
      <p class="mt-4 text-gray-600 font-medium">Loading dashboard...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="flex flex-col items-center justify-center py-32">
      <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mb-4">
        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Failed to load dashboard</h3>
      <p class="text-gray-500 mb-4">{{ error }}</p>
      <button
        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
        @click="fetchDashboard"
      >
        Try Again
      </button>
    </div>

    <template v-else>
      <!-- Header Section -->
      <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
          <div>
            <div class="flex items-center gap-3 mb-2">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-indigo-500/30">
                {{ userInitials }}
              </div>
              <div>
                <p class="text-sm text-gray-500">Welcome back,</p>
                <h1 class="text-2xl font-bold text-gray-900">{{ userName }}</h1>
              </div>
            </div>
            <p class="text-gray-500 mt-2">Here's what's happening with your platform today.</p>
          </div>
          <div class="flex items-center gap-4">
            <div class="flex items-center px-4 py-2 bg-white rounded-xl border border-gray-200 shadow-sm">
              <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm font-medium text-gray-700">{{ currentDate }}</span>
            </div>
            <button
              class="p-2 bg-white rounded-xl border border-gray-200 shadow-sm hover:bg-gray-50 transition-colors"
              @click="fetchDashboard"
              title="Refresh"
            >
              <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-8">
        <!-- Total Users -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 group hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-500/10 to-purple-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197V21" />
                </svg>
              </div>
              <div v-if="stats.user_growth !== 0" class="flex items-center text-sm font-medium" :class="stats.user_growth > 0 ? 'text-green-600' : 'text-red-600'">
                <svg v-if="stats.user_growth > 0" class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                <svg v-else class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                </svg>
                {{ Math.abs(stats.user_growth) }}%
              </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Users</p>
            <p class="text-3xl font-bold text-gray-900">{{ animatedStats.total_users }}</p>
            <div class="mt-3 flex items-center gap-3 text-sm">
              <span class="flex items-center text-green-600">
                <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5"></span>
                {{ stats.active_users }} active
              </span>
              <span class="flex items-center text-gray-400">
                <span class="w-2 h-2 rounded-full bg-gray-300 mr-1.5"></span>
                {{ stats.inactive_users }} inactive
              </span>
            </div>
          </div>
        </div>

        <!-- Pending Approvals -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 group hover:shadow-lg hover:shadow-amber-500/10 transition-all duration-300">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <span v-if="stats.pending_users > 0" class="flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
              </span>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Pending Approvals</p>
            <p class="text-3xl font-bold text-gray-900">{{ animatedStats.pending_users }}</p>
            <div class="mt-3">
              <router-link
                to="/admin/users?status=pending"
                class="inline-flex items-center text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors"
              >
                Review pending
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </router-link>
            </div>
          </div>
        </div>

        <!-- Active Users -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 group hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-300">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-500/10 to-green-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-green-500 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Active Users</p>
            <p class="text-3xl font-bold text-gray-900">{{ animatedStats.active_users }}</p>
            <div class="mt-3">
              <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                <span>Activity rate</span>
                <span class="font-medium text-emerald-600">{{ activePercentage }}%</span>
              </div>
              <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                <div
                  class="h-full bg-gradient-to-r from-emerald-500 to-green-400 rounded-full transition-all duration-1000 ease-out"
                  :style="{ width: activePercentage + '%' }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Admins -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 group hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-lg shadow-purple-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Admins</p>
            <p class="text-3xl font-bold text-gray-900">{{ animatedStats.total_admins }}</p>
            <div class="mt-3">
              <router-link
                to="/admin/admins"
                class="inline-flex items-center text-sm font-medium text-purple-600 hover:text-purple-700 transition-colors"
              >
                Manage admins
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Registration Trends Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Registration Trends</h3>
              <p class="text-sm text-gray-500">New user registrations over the last 7 days</p>
            </div>
            <div class="flex items-center gap-2 text-sm">
              <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 mr-1.5"></span>
                Users
              </span>
            </div>
          </div>
          <div class="h-64">
            <canvas ref="trendChart"></canvas>
          </div>
        </div>

        <!-- User Distribution Doughnut -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
          <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900">User Status</h3>
            <p class="text-sm text-gray-500">Distribution by status</p>
          </div>
          <div class="h-48 flex items-center justify-center">
            <canvas ref="doughnutChart"></canvas>
          </div>
          <div class="mt-4 space-y-2">
            <div v-for="item in charts.user_distribution" :key="item.label" class="flex items-center justify-between">
              <div class="flex items-center">
                <span class="w-3 h-3 rounded-full mr-2" :style="{ backgroundColor: item.color }"></span>
                <span class="text-sm text-gray-600">{{ item.label }}</span>
              </div>
              <span class="text-sm font-medium text-gray-900">{{ item.value }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Content Grid -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Recent Users -->
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center mr-3 shadow-lg shadow-indigo-500/20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <div>
                <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
                <p class="text-sm text-gray-500">Latest registered users</p>
              </div>
            </div>
            <router-link
              to="/admin/users"
              class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors"
            >
              View all
            </router-link>
          </div>
          <div class="divide-y divide-gray-50">
            <div
              v-for="(user, index) in recentUsers"
              :key="user.id"
              class="px-6 py-4 hover:bg-gray-50/50 transition-colors"
              :style="{ animationDelay: index * 100 + 'ms' }"
            >
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-sm font-semibold shadow-lg shadow-indigo-500/20">
                    {{ user.initials }}
                  </div>
                  <div class="ml-4">
                    <p class="text-sm font-semibold text-gray-900">{{ user.name }}</p>
                    <p class="text-xs text-gray-500">{{ user.email }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <span
                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                    :class="{
                      'bg-emerald-100 text-emerald-700': user.status === 'active',
                      'bg-amber-100 text-amber-700': user.status === 'pending',
                      'bg-gray-100 text-gray-600': user.status === 'inactive'
                    }"
                  >
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="{
                      'bg-emerald-500': user.status === 'active',
                      'bg-amber-500': user.status === 'pending',
                      'bg-gray-400': user.status === 'inactive'
                    }"></span>
                    {{ user.status }}
                  </span>
                  <span class="text-xs text-gray-400">{{ user.created_at_human }}</span>
                </div>
              </div>
            </div>
            <div v-if="recentUsers.length === 0" class="px-6 py-12 text-center">
              <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197V21" />
                </svg>
              </div>
              <p class="text-gray-500">No users registered yet.</p>
            </div>
          </div>
        </div>

        <!-- Activity & Pending -->
        <div class="space-y-6">
          <!-- Pending Approvals -->
          <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-white">
              <div class="flex items-center">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center mr-3 shadow-lg shadow-amber-500/20">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <h2 class="text-base font-semibold text-gray-900">Pending</h2>
                  <p class="text-xs text-gray-500">Awaiting approval</p>
                </div>
              </div>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                {{ pendingApprovals.length }}
              </span>
            </div>
            <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
              <div
                v-for="user in pendingApprovals"
                :key="user.id"
                class="px-6 py-3 hover:bg-gray-50/50 transition-colors"
              >
                <div class="flex items-center justify-between">
                  <div class="flex items-center min-w-0">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xs font-semibold flex-shrink-0">
                      {{ user.initials }}
                    </div>
                    <div class="ml-3 min-w-0">
                      <p class="text-sm font-medium text-gray-900 truncate">{{ user.name }}</p>
                      <p class="text-xs text-gray-500 truncate">{{ user.email }}</p>
                    </div>
                  </div>
                  <button
                    class="ml-3 px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-emerald-500 to-green-500 rounded-lg hover:from-emerald-600 hover:to-green-600 transition-all shadow-sm hover:shadow-md disabled:opacity-50 flex-shrink-0"
                    :disabled="approveLoading === user.id"
                    @click="approveUser(user)"
                  >
                    <span v-if="approveLoading === user.id" class="flex items-center">
                      <svg class="animate-spin h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                      </svg>
                    </span>
                    <span v-else>Approve</span>
                  </button>
                </div>
              </div>
              <div v-if="pendingApprovals.length === 0" class="px-6 py-8 text-center">
                <div class="w-14 h-14 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-3">
                  <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <p class="text-sm font-medium text-gray-900">All caught up!</p>
                <p class="text-xs text-gray-500 mt-1">No pending approvals</p>
              </div>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
              <h2 class="text-base font-semibold text-gray-900">Recent Activity</h2>
              <p class="text-xs text-gray-500">Latest platform activity</p>
            </div>
            <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
              <div
                v-for="activity in recentActivity.slice(0, 5)"
                :key="activity.id"
                class="px-6 py-3 hover:bg-gray-50/50 transition-colors"
              >
                <div class="flex items-start">
                  <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" :class="{
                    'bg-green-100': activity.action === 'registered',
                    'bg-blue-100': activity.action === 'updated'
                  }">
                    <svg v-if="activity.action === 'registered'" class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <svg v-else class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </div>
                  <div class="ml-3 min-w-0 flex-1">
                    <p class="text-sm text-gray-900">
                      <span class="font-medium">{{ activity.name }}</span>
                      <span class="text-gray-500"> {{ activity.action }}</span>
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ activity.time }}</p>
                  </div>
                </div>
              </div>
              <div v-if="recentActivity.length === 0" class="px-6 py-8 text-center">
                <p class="text-sm text-gray-500">No recent activity</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="mt-8 bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl shadow-xl p-6 text-white">
        <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <router-link
            to="/admin/users"
            class="flex flex-col items-center p-4 rounded-xl bg-white/10 hover:bg-white/20 transition-colors group"
          >
            <div class="w-12 h-12 rounded-xl bg-indigo-500 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <span class="text-sm font-medium text-white/90">Manage Users</span>
          </router-link>

          <router-link
            to="/admin/admins"
            class="flex flex-col items-center p-4 rounded-xl bg-white/10 hover:bg-white/20 transition-colors group"
          >
            <div class="w-12 h-12 rounded-xl bg-purple-500 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <span class="text-sm font-medium text-white/90">Manage Admins</span>
          </router-link>

          <router-link
            to="/admin/profile"
            class="flex flex-col items-center p-4 rounded-xl bg-white/10 hover:bg-white/20 transition-colors group"
          >
            <div class="w-12 h-12 rounded-xl bg-emerald-500 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <span class="text-sm font-medium text-white/90">My Profile</span>
          </router-link>

          <button
            class="flex flex-col items-center p-4 rounded-xl bg-white/10 hover:bg-red-500/30 transition-colors group"
            @click="handleLogout"
          >
            <div class="w-12 h-12 rounded-xl bg-red-500 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </div>
            <span class="text-sm font-medium text-white/90">Logout</span>
          </button>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import axios from 'axios';
import auth from '../services/auth';
import Chart from 'chart.js/auto';

export default {
  name: 'Dashboard',

  data: function () {
    return {
      loading: true,
      error: null,
      stats: {
        total_users: 0,
        active_users: 0,
        pending_users: 0,
        inactive_users: 0,
        total_admins: 0,
        user_growth: 0,
      },
      animatedStats: {
        total_users: 0,
        active_users: 0,
        pending_users: 0,
        inactive_users: 0,
        total_admins: 0,
      },
      charts: {
        registration_trends: [],
        user_distribution: [],
      },
      recentUsers: [],
      pendingApprovals: [],
      recentActivity: [],
      approveLoading: null,
      trendChartInstance: null,
      doughnutChartInstance: null,
    };
  },

  computed: {
    userName: function () {
      if (auth.user && auth.user.name) {
        return auth.user.name.split(' ')[0];
      }
      return 'Admin';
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
      return 'A';
    },

    currentDate: function () {
      var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      return new Date().toLocaleDateString('en-US', options);
    },

    activePercentage: function () {
      if (this.stats.total_users === 0) return 0;
      return Math.round((this.stats.active_users / this.stats.total_users) * 100);
    },
  },

  mounted: function () {
    this.fetchDashboard();
  },

  beforeDestroy: function () {
    if (this.trendChartInstance) {
      this.trendChartInstance.destroy();
    }
    if (this.doughnutChartInstance) {
      this.doughnutChartInstance.destroy();
    }
  },

  methods: {
    fetchDashboard: function () {
      var self = this;
      this.loading = true;
      this.error = null;

      axios.get('/api/admin/dashboard')
        .then(function (response) {
          self.stats = response.data.stats;
          self.charts = response.data.charts;
          self.recentUsers = response.data.recent_users;
          self.pendingApprovals = response.data.pending_approvals;
          self.recentActivity = response.data.recent_activity || [];
          self.loading = false;

          self.$nextTick(function () {
            self.animateStats();
            self.initCharts();
          });
        })
        .catch(function (error) {
          self.loading = false;
          self.error = error.response?.data?.message || 'Failed to load dashboard data';
        });
    },

    animateStats: function () {
      var self = this;
      var duration = 1000;
      var steps = 30;
      var stepTime = duration / steps;

      var targets = {
        total_users: self.stats.total_users,
        active_users: self.stats.active_users,
        pending_users: self.stats.pending_users,
        inactive_users: self.stats.inactive_users,
        total_admins: self.stats.total_admins,
      };

      var current = {
        total_users: 0,
        active_users: 0,
        pending_users: 0,
        inactive_users: 0,
        total_admins: 0,
      };

      var step = 0;
      var interval = setInterval(function () {
        step++;
        var progress = step / steps;
        var easeProgress = 1 - Math.pow(1 - progress, 3);

        for (var key in targets) {
          current[key] = Math.round(targets[key] * easeProgress);
        }

        self.animatedStats = Object.assign({}, current);

        if (step >= steps) {
          clearInterval(interval);
          self.animatedStats = Object.assign({}, targets);
        }
      }, stepTime);
    },

    initCharts: function () {
      this.initTrendChart();
      this.initDoughnutChart();
    },

    initTrendChart: function () {
      var self = this;
      var canvas = this.$refs.trendChart;
      if (!canvas) return;

      if (this.trendChartInstance) {
        this.trendChartInstance.destroy();
      }

      var ctx = canvas.getContext('2d');
      var gradient = ctx.createLinearGradient(0, 0, 0, 250);
      gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
      gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

      this.trendChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
          labels: self.charts.registration_trends.map(function (item) { return item.day; }),
          datasets: [{
            label: 'Registrations',
            data: self.charts.registration_trends.map(function (item) { return item.count; }),
            fill: true,
            backgroundColor: gradient,
            borderColor: '#6366F1',
            borderWidth: 3,
            tension: 0.4,
            pointBackgroundColor: '#6366F1',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: '#1F2937',
              titleColor: '#F9FAFB',
              bodyColor: '#D1D5DB',
              padding: 12,
              cornerRadius: 8,
              displayColors: false,
            }
          },
          scales: {
            x: {
              grid: {
                display: false
              },
              ticks: {
                color: '#9CA3AF',
                font: {
                  size: 12
                }
              }
            },
            y: {
              beginAtZero: true,
              grid: {
                color: '#F3F4F6'
              },
              ticks: {
                color: '#9CA3AF',
                font: {
                  size: 12
                },
                stepSize: 1
              }
            }
          }
        }
      });
    },

    initDoughnutChart: function () {
      var self = this;
      var canvas = this.$refs.doughnutChart;
      if (!canvas) return;

      if (this.doughnutChartInstance) {
        this.doughnutChartInstance.destroy();
      }

      var ctx = canvas.getContext('2d');

      this.doughnutChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: self.charts.user_distribution.map(function (item) { return item.label; }),
          datasets: [{
            data: self.charts.user_distribution.map(function (item) { return item.value; }),
            backgroundColor: self.charts.user_distribution.map(function (item) { return item.color; }),
            borderWidth: 0,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '70%',
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: '#1F2937',
              titleColor: '#F9FAFB',
              bodyColor: '#D1D5DB',
              padding: 12,
              cornerRadius: 8,
            }
          }
        }
      });
    },

    approveUser: function (user) {
      var self = this;
      this.approveLoading = user.id;

      axios.put('/api/admin/users/' + user.id + '/approve')
        .then(function () {
          self.pendingApprovals = self.pendingApprovals.filter(function (u) {
            return u.id !== user.id;
          });

          self.stats.pending_users--;
          self.stats.active_users++;
          self.animatedStats.pending_users--;
          self.animatedStats.active_users++;

          var recentIndex = self.recentUsers.findIndex(function (u) { return u.id === user.id; });
          if (recentIndex !== -1) {
            self.recentUsers[recentIndex].status = 'active';
          }

          // Update doughnut chart
          self.$nextTick(function () {
            self.charts.user_distribution = [
              { label: 'Active', value: self.stats.active_users, color: '#10B981' },
              { label: 'Pending', value: self.stats.pending_users, color: '#F59E0B' },
              { label: 'Inactive', value: self.stats.inactive_users, color: '#6B7280' },
            ];
            self.initDoughnutChart();
          });

          self.approveLoading = null;
        })
        .catch(function () {
          self.approveLoading = null;
          alert('Failed to approve user.');
        });
    },

    handleLogout: function () {
      var self = this;
      auth.logout().then(function () {
        self.$router.push('/admin/login');
      });
    },
  },
};
</script>
