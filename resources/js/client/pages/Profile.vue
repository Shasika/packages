<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="text-center">
        <div class="w-16 h-16 border-4 border-indigo-200 rounded-full animate-spin border-t-indigo-600 mx-auto"></div>
        <p class="mt-4 text-gray-600">Loading profile...</p>
      </div>
    </div>

    <template v-else>
      <!-- Hero Section -->
      <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
          <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
          <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
          <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-indigo-400/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-2xl"></div>

          <!-- Floating Shapes -->
          <div class="absolute top-10 right-20 w-16 h-16 border border-white/20 rounded-2xl rotate-12 animate-float"></div>
          <div class="absolute bottom-10 left-20 w-12 h-12 border border-white/10 rounded-full animate-float-delayed"></div>
          <div class="absolute top-1/3 right-1/4 w-10 h-10 bg-white/5 rounded-xl rotate-45 animate-float"></div>
        </div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
          <div class="flex flex-col sm:flex-row items-center gap-6">
            <!-- Avatar -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-3xl sm:text-4xl font-bold border-2 border-white/30 shadow-xl shadow-indigo-900/20">
              {{ userInitials }}
            </div>

            <!-- User Info -->
            <div class="text-center sm:text-left">
              <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">{{ profile.name }}</h1>
              <p class="text-blue-100/90 mt-2 text-lg">{{ profile.email }}</p>
              <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mt-4">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white/10 backdrop-blur-sm text-white border border-white/20">
                  <span class="w-2 h-2 rounded-full bg-green-400 mr-2 animate-pulse"></span>
                  {{ profile.status }}
                </span>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white/10 backdrop-blur-sm text-white border border-white/20">
                  Member since {{ profile.created_at }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-6">

          <!-- Profile Information Card -->
          <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-indigo-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-110 transition-transform">
                  <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Profile Information</h2>
                  <p class="text-sm text-gray-600">Update your name and email address</p>
                </div>
              </div>
            </div>

            <form class="p-6 lg:p-8" @submit.prevent="updateProfile">
              <!-- Success Message -->
              <div v-if="profileSuccess" class="mb-6 flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-500/30">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <span class="text-green-700 font-medium">{{ profileSuccess }}</span>
              </div>

              <div class="grid sm:grid-cols-2 gap-5">
                <!-- Name -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                  <input
                    v-model="form.name"
                    type="text"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow text-gray-900 placeholder-gray-400"
                    :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': profileErrors.name }"
                    placeholder="Enter your name"
                  />
                  <p v-if="profileErrors.name" class="mt-1.5 text-sm text-red-600">{{ profileErrors.name[0] }}</p>
                </div>

                <!-- Email -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                  <input
                    v-model="form.email"
                    type="email"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow text-gray-900 placeholder-gray-400"
                    :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': profileErrors.email }"
                    placeholder="Enter your email"
                  />
                  <p v-if="profileErrors.email" class="mt-1.5 text-sm text-red-600">{{ profileErrors.email[0] }}</p>
                </div>
              </div>

              <div class="mt-6 flex justify-end">
                <button
                  type="submit"
                  class="group inline-flex items-center px-8 py-3.5 bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-semibold rounded-2xl hover:from-indigo-700 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-300 disabled:opacity-50"
                  :disabled="profileLoading"
                >
                  <svg v-if="profileLoading" class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                  {{ profileLoading ? 'Saving...' : 'Save Changes' }}
                  <svg v-if="!profileLoading" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </button>
              </div>
            </form>
          </div>

          <!-- Change Password Card -->
          <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-purple-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                  <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </div>
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Change Password</h2>
                  <p class="text-sm text-gray-600">Update your password to keep your account secure</p>
                </div>
              </div>
            </div>

            <form class="p-6 lg:p-8" @submit.prevent="updatePassword">
              <!-- Success Message -->
              <div v-if="passwordSuccess" class="mb-6 flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-500/30">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <span class="text-green-700 font-medium">{{ passwordSuccess }}</span>
              </div>

              <div class="space-y-5">
                <!-- Current Password -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
                  <input
                    v-model="passwordForm.current_password"
                    type="password"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow text-gray-900 placeholder-gray-400"
                    :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': passwordErrors.current_password }"
                    placeholder="Enter current password"
                  />
                  <p v-if="passwordErrors.current_password" class="mt-1.5 text-sm text-red-600">{{ passwordErrors.current_password[0] }}</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                  <!-- New Password -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                    <input
                      v-model="passwordForm.password"
                      type="password"
                      class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow text-gray-900 placeholder-gray-400"
                      :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': passwordErrors.password }"
                      placeholder="Enter new password"
                    />
                    <p v-if="passwordErrors.password" class="mt-1.5 text-sm text-red-600">{{ passwordErrors.password[0] }}</p>
                  </div>

                  <!-- Confirm Password -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
                    <input
                      v-model="passwordForm.password_confirmation"
                      type="password"
                      class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow text-gray-900 placeholder-gray-400"
                      placeholder="Confirm new password"
                    />
                  </div>
                </div>

                <!-- Password hint -->
                <p class="text-sm text-gray-500">Password must be at least 8 characters long.</p>
              </div>

              <div class="mt-6 flex justify-end">
                <button
                  type="submit"
                  class="group inline-flex items-center px-8 py-3.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-2xl hover:from-purple-700 hover:to-pink-700 shadow-lg shadow-purple-500/30 hover:shadow-xl hover:shadow-purple-500/40 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-300 disabled:opacity-50"
                  :disabled="passwordLoading"
                >
                  <svg v-if="passwordLoading" class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                  {{ passwordLoading ? 'Updating...' : 'Update Password' }}
                  <svg v-if="!passwordLoading" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </button>
              </div>
            </form>
          </div>

          <!-- Account Info Card -->
          <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-emerald-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                  <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Account Information</h2>
                  <p class="text-sm text-gray-600">Your account details and status</p>
                </div>
              </div>
            </div>

            <div class="p-6 lg:p-8">
              <div class="grid sm:grid-cols-3 gap-6">
                <div class="text-center p-6 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 hover:shadow-lg hover:shadow-indigo-100 transition-all duration-300">
                  <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <p class="text-sm text-gray-500 mb-1">Member Since</p>
                  <p class="font-bold text-gray-900">{{ profile.created_at }}</p>
                </div>

                <div class="text-center p-6 bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl border border-emerald-100 hover:shadow-lg hover:shadow-emerald-100 transition-all duration-300">
                  <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <p class="text-sm text-gray-500 mb-1">Status</p>
                  <p class="font-bold text-gray-900 capitalize">{{ profile.status }}</p>
                </div>

                <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border border-purple-100 hover:shadow-lg hover:shadow-purple-100 transition-all duration-300">
                  <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-purple-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                  <p class="text-sm text-gray-500 mb-1">Account Type</p>
                  <p class="font-bold text-gray-900">{{ profile.role || 'User' }}</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </template>
  </div>
</template>

<script>
import axios from 'axios';
import auth from '../services/auth';

export default {
  name: 'ProfilePage',

  data: function () {
    return {
      loading: true,
      profile: {
        name: '',
        email: '',
        status: '',
        role: '',
        created_at: '',
        member_since: '',
      },
      form: {
        name: '',
        email: '',
      },
      passwordForm: {
        current_password: '',
        password: '',
        password_confirmation: '',
      },
      profileLoading: false,
      profileErrors: {},
      profileSuccess: '',
      passwordLoading: false,
      passwordErrors: {},
      passwordSuccess: '',
    };
  },

  computed: {
    userInitials: function () {
      if (this.profile.name) {
        var words = this.profile.name.split(' ');
        var initials = '';
        for (var i = 0; i < Math.min(words.length, 2); i++) {
          initials += words[i].charAt(0).toUpperCase();
        }
        return initials;
      }
      return 'U';
    },
  },

  mounted: function () {
    this.fetchProfile();
  },

  methods: {
    fetchProfile: function () {
      var self = this;
      this.loading = true;

      axios.get('/api/client/profile')
        .then(function (response) {
          self.profile = response.data.user;
          self.form.name = response.data.user.name;
          self.form.email = response.data.user.email;
          self.loading = false;
        })
        .catch(function () {
          self.loading = false;
        });
    },

    updateProfile: function () {
      var self = this;
      this.profileLoading = true;
      this.profileErrors = {};
      this.profileSuccess = '';

      axios.put('/api/client/profile', this.form)
        .then(function (response) {
          self.profile = response.data.user;
          self.profileSuccess = response.data.message;
          self.profileLoading = false;

          if (auth.user) {
            auth.user.name = response.data.user.name;
            auth.user.email = response.data.user.email;
          }

          setTimeout(function () {
            self.profileSuccess = '';
          }, 5000);
        })
        .catch(function (error) {
          self.profileLoading = false;
          if (error.response && error.response.data.errors) {
            self.profileErrors = error.response.data.errors;
          }
        });
    },

    updatePassword: function () {
      var self = this;
      this.passwordLoading = true;
      this.passwordErrors = {};
      this.passwordSuccess = '';

      axios.put('/api/client/profile/password', this.passwordForm)
        .then(function (response) {
          self.passwordSuccess = response.data.message;
          self.passwordLoading = false;
          self.passwordForm = {
            current_password: '',
            password: '',
            password_confirmation: '',
          };

          setTimeout(function () {
            self.passwordSuccess = '';
          }, 5000);
        })
        .catch(function (error) {
          self.passwordLoading = false;
          if (error.response && error.response.data.errors) {
            self.passwordErrors = error.response.data.errors;
          }
        });
    },
  },
};
</script>

<style scoped>
@keyframes float {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

@keyframes float-delayed {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-15px);
  }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}

.animate-float-delayed {
  animation: float-delayed 4s ease-in-out infinite;
  animation-delay: 1s;
}

/* Respect user's motion preferences for better performance */
@media (prefers-reduced-motion: reduce) {
  .animate-float,
  .animate-float-delayed {
    animation: none;
  }
}
</style>
