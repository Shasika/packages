<template>
  <div class="max-w-4xl mx-auto">
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-20">
      <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
      </svg>
      <span class="ml-3 text-gray-600">Loading profile...</span>
    </div>

    <template v-else>
      <!-- Profile Header Card -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <!-- Banner -->
        <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

        <!-- Profile Info -->
        <div class="px-6 pb-6">
          <!-- Avatar - pulls up into banner -->
          <div class="w-24 h-24 rounded-2xl bg-white p-1 shadow-lg -mt-12">
            <div class="w-full h-full rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold">
              {{ initials }}
            </div>
          </div>

          <!-- Name & Role - stays in white area -->
          <div class="mt-4">
            <h1 class="text-2xl font-bold text-gray-900">{{ profile.name }}</h1>
            <div class="flex items-center mt-2 space-x-2">
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                :class="profile.role_slug === 'super_admin'
                  ? 'bg-purple-100 text-purple-800'
                  : 'bg-indigo-100 text-indigo-800'">
                {{ profile.role }}
              </span>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 capitalize">
                {{ profile.status }}
              </span>
            </div>
          </div>

          <!-- Quick Info -->
          <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center text-gray-600">
              <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <span class="text-sm">{{ profile.email }}</span>
            </div>
            <div class="flex items-center text-gray-600">
              <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm">Joined {{ profile.created_at }}</span>
            </div>
            <div class="flex items-center text-gray-600">
              <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
              <span class="text-sm">Account Verified</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Forms Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Edit Profile Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center mr-4">
              <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
              <p class="text-sm text-gray-500">Update your personal details</p>
            </div>
          </div>

          <!-- Success Message -->
          <transition
            enter-active-class="transition ease-out duration-300"
            enter-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200"
            leave-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
          >
            <div v-if="profileSuccess" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm text-green-700">Profile updated successfully!</span>
            </div>
          </transition>

          <form @submit.prevent="saveProfile">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                <input
                  v-model="profileForm.name"
                  type="text"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-colors"
                  :class="{ 'border-red-400': profileErrors.name }"
                  placeholder="Enter your full name"
                />
                <p v-if="profileErrors.name" class="mt-1.5 text-xs text-red-500">{{ profileErrors.name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                <input
                  v-model="profileForm.email"
                  type="email"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-colors"
                  :class="{ 'border-red-400': profileErrors.email }"
                  placeholder="Enter your email"
                />
                <p v-if="profileErrors.email" class="mt-1.5 text-xs text-red-500">{{ profileErrors.email }}</p>
              </div>
            </div>
            <div class="mt-6">
              <button
                type="submit"
                class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="profileLoading"
              >
                <span v-if="profileLoading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                  Saving...
                </span>
                <span v-else>Save Changes</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Change Password Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center mb-6">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center mr-4">
              <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Security</h3>
              <p class="text-sm text-gray-500">Change your password</p>
            </div>
          </div>

          <!-- Success Message -->
          <transition
            enter-active-class="transition ease-out duration-300"
            enter-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200"
            leave-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
          >
            <div v-if="passwordSuccess" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm text-green-700">Password updated successfully!</span>
            </div>
          </transition>

          <form @submit.prevent="changePassword">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
                <input
                  v-model="passwordForm.current_password"
                  type="password"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-colors"
                  :class="{ 'border-red-400': passwordErrors.current_password }"
                  placeholder="Enter current password"
                />
                <p v-if="passwordErrors.current_password" class="mt-1.5 text-xs text-red-500">{{ passwordErrors.current_password }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                <input
                  v-model="passwordForm.password"
                  type="password"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-colors"
                  :class="{ 'border-red-400': passwordErrors.password }"
                  placeholder="Enter new password"
                />
                <p v-if="passwordErrors.password" class="mt-1.5 text-xs text-red-500">{{ passwordErrors.password }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
                <input
                  v-model="passwordForm.password_confirmation"
                  type="password"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-colors"
                  :class="{ 'border-red-400': passwordErrors.password_confirmation }"
                  placeholder="Confirm new password"
                />
                <p v-if="passwordErrors.password_confirmation" class="mt-1.5 text-xs text-red-500">{{ passwordErrors.password_confirmation }}</p>
              </div>
            </div>
            <div class="mt-6">
              <button
                type="submit"
                class="w-full sm:w-auto px-6 py-3 bg-amber-600 text-white text-sm font-medium rounded-xl hover:bg-amber-700 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="passwordLoading"
              >
                <span v-if="passwordLoading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                  Updating...
                </span>
                <span v-else>Update Password</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Account Info Card -->
      <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-6">
          <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center mr-4">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Account Information</h3>
            <p class="text-sm text-gray-500">Your account details and permissions</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="p-4 bg-gray-50 rounded-xl">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Account ID</p>
            <p class="text-sm font-semibold text-gray-900">#{{ profile.id }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-xl">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Role</p>
            <p class="text-sm font-semibold text-gray-900">{{ profile.role }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-xl">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Status</p>
            <p class="text-sm font-semibold text-green-600 capitalize">{{ profile.status }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-xl">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Member Since</p>
            <p class="text-sm font-semibold text-gray-900">{{ profile.created_at }}</p>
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
  name: 'Profile',

  data: function () {
    return {
      loading: true,
      profile: {
        id: null,
        name: '',
        email: '',
        status: '',
        role: '',
        role_slug: '',
        created_at: '',
      },
      profileForm: {
        name: '',
        email: '',
      },
      profileErrors: {
        name: '',
        email: '',
      },
      profileLoading: false,
      profileSuccess: false,
      passwordForm: {
        current_password: '',
        password: '',
        password_confirmation: '',
      },
      passwordErrors: {
        current_password: '',
        password: '',
        password_confirmation: '',
      },
      passwordLoading: false,
      passwordSuccess: false,
    };
  },

  computed: {
    initials: function () {
      if (!this.profile.name) return '';
      var parts = this.profile.name.trim().split(' ');
      if (parts.length >= 2) {
        return parts[0][0].toUpperCase() + parts[parts.length - 1][0].toUpperCase();
      }
      return parts[0].substring(0, 2).toUpperCase();
    },
  },

  mounted: function () {
    this.fetchProfile();
  },

  methods: {
    fetchProfile: function () {
      var self = this;
      this.loading = true;

      axios.get('/api/admin/profile')
        .then(function (response) {
          self.profile = response.data.user;
          self.profileForm.name = response.data.user.name;
          self.profileForm.email = response.data.user.email;
          self.loading = false;
        })
        .catch(function () {
          self.loading = false;
        });
    },

    saveProfile: function () {
      var self = this;
      this.profileErrors = { name: '', email: '' };
      this.profileSuccess = false;

      // Client validation
      var valid = true;
      if (!this.profileForm.name.trim()) {
        this.profileErrors.name = 'Name is required.';
        valid = false;
      }
      if (!this.profileForm.email.trim()) {
        this.profileErrors.email = 'Email is required.';
        valid = false;
      } else if (!/\S+@\S+\.\S+/.test(this.profileForm.email)) {
        this.profileErrors.email = 'Please enter a valid email.';
        valid = false;
      }

      if (!valid) return;

      this.profileLoading = true;

      axios.put('/api/admin/profile', {
        name: this.profileForm.name.trim(),
        email: this.profileForm.email.trim(),
      })
        .then(function (response) {
          self.profile = response.data.user;
          self.profileLoading = false;
          self.profileSuccess = true;

          // Update auth service user
          if (auth.user) {
            auth.user.name = response.data.user.name;
            auth.user.email = response.data.user.email;
          }

          setTimeout(function () {
            self.profileSuccess = false;
          }, 3000);
        })
        .catch(function (err) {
          self.profileLoading = false;
          if (err.response && err.response.status === 422 && err.response.data.errors) {
            var errors = err.response.data.errors;
            self.profileErrors.name = errors.name ? errors.name[0] : '';
            self.profileErrors.email = errors.email ? errors.email[0] : '';
          }
        });
    },

    changePassword: function () {
      var self = this;
      this.passwordErrors = { current_password: '', password: '', password_confirmation: '' };
      this.passwordSuccess = false;

      // Client validation
      var valid = true;
      if (!this.passwordForm.current_password) {
        this.passwordErrors.current_password = 'Current password is required.';
        valid = false;
      }
      if (!this.passwordForm.password) {
        this.passwordErrors.password = 'New password is required.';
        valid = false;
      } else if (this.passwordForm.password.length < 8) {
        this.passwordErrors.password = 'Password must be at least 8 characters.';
        valid = false;
      }
      if (!this.passwordForm.password_confirmation) {
        this.passwordErrors.password_confirmation = 'Please confirm your new password.';
        valid = false;
      } else if (this.passwordForm.password !== this.passwordForm.password_confirmation) {
        this.passwordErrors.password_confirmation = 'Passwords do not match.';
        valid = false;
      }

      if (!valid) return;

      this.passwordLoading = true;

      axios.put('/api/admin/profile/password', {
        current_password: this.passwordForm.current_password,
        password: this.passwordForm.password,
        password_confirmation: this.passwordForm.password_confirmation,
      })
        .then(function () {
          self.passwordLoading = false;
          self.passwordSuccess = true;
          self.passwordForm = { current_password: '', password: '', password_confirmation: '' };

          setTimeout(function () {
            self.passwordSuccess = false;
          }, 3000);
        })
        .catch(function (err) {
          self.passwordLoading = false;
          if (err.response && err.response.status === 422 && err.response.data.errors) {
            var errors = err.response.data.errors;
            self.passwordErrors.current_password = errors.current_password ? errors.current_password[0] : '';
            self.passwordErrors.password = errors.password ? errors.password[0] : '';
            self.passwordErrors.password_confirmation = errors.password_confirmation ? errors.password_confirmation[0] : '';
          }
        });
    },
  },
};
</script>
