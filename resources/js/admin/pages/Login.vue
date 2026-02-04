<template>
  <div class="w-full max-w-md">
    <!-- Logo / Title -->
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white bg-opacity-20 mb-4">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
      </div>
      <h1 class="text-2xl font-bold text-white">Admin Panel</h1>
      <p class="text-indigo-200 mt-1 text-sm">Sign in to your admin account</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl shadow-2xl p-8">
      <form @submit.prevent="handleLogin">
        <!-- General Error -->
        <div v-if="generalError" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
          {{ generalError }}
        </div>

        <!-- Email -->
        <div class="mb-5">
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            placeholder="admin@example.com"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-shadow"
            :class="{ 'border-red-400 focus:ring-red-500 focus:border-red-500': errors.email }"
          />
          <p v-if="errors.email" class="mt-1.5 text-xs text-red-500">{{ errors.email }}</p>
        </div>

        <!-- Password -->
        <div class="mb-5">
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            placeholder="Enter your password"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-shadow"
            :class="{ 'border-red-400 focus:ring-red-500 focus:border-red-500': errors.password }"
          />
          <p v-if="errors.password" class="mt-1.5 text-xs text-red-500">{{ errors.password }}</p>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mb-6">
          <label class="flex items-center cursor-pointer">
            <input
              v-model="form.remember"
              type="checkbox"
              class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
            />
            <span class="ml-2 text-sm text-gray-600">Remember me</span>
          </label>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
          :disabled="loading"
        >
          <span v-if="loading" class="inline-flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Signing in...
          </span>
          <span v-else>Sign In</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import auth from '../services/auth';

export default {
  name: 'Login',

  data: function () {
    return {
      form: {
        email: '',
        password: '',
        remember: false,
      },
      errors: {
        email: '',
        password: '',
      },
      generalError: '',
      loading: false,
    };
  },

  methods: {
    validate: function () {
      this.errors = { email: '', password: '' };
      this.generalError = '';
      var valid = true;

      if (!this.form.email) {
        this.errors.email = 'Email address is required.';
        valid = false;
      } else if (!/\S+@\S+\.\S+/.test(this.form.email)) {
        this.errors.email = 'Please enter a valid email address.';
        valid = false;
      }

      if (!this.form.password) {
        this.errors.password = 'Password is required.';
        valid = false;
      } else if (this.form.password.length < 6) {
        this.errors.password = 'Password must be at least 6 characters.';
        valid = false;
      }

      return valid;
    },

    handleLogin: function () {
      if (!this.validate()) {
        return;
      }

      var self = this;
      this.loading = true;
      this.generalError = '';

      auth.login({
        email: this.form.email,
        password: this.form.password,
        remember: this.form.remember,
      }).then(function () {
        self.$router.push('/admin/dashboard');
      }).catch(function (error) {
        self.loading = false;
        if (error.response && error.response.status === 422) {
          var data = error.response.data;
          if (data.errors) {
            self.errors.email = data.errors.email ? data.errors.email[0] : '';
            self.errors.password = data.errors.password ? data.errors.password[0] : '';
          }
          if (data.message && !data.errors) {
            self.generalError = data.message;
          }
        } else if (error.response && error.response.data && error.response.data.message) {
          self.generalError = error.response.data.message;
        } else {
          self.generalError = 'An unexpected error occurred. Please try again.';
        }
      });
    },
  },
};
</script>
