<template>
    <div class="min-h-[calc(100vh-10rem)] flex items-center justify-center bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-10 sm:px-10">
                <!-- Logo / Title -->
                <div class="text-center mb-8">
                    <div class="mx-auto w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-4">
                        <svg
                            class="h-6 w-6 text-indigo-600"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                            />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Create your account
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Get started with a free account today.
                    </p>
                </div>

                <!-- Success Message -->
                <transition
                    enter-active-class="transition ease-out duration-200"
                    enter-class="opacity-0 -translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition ease-in duration-150"
                    leave-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-1"
                >
                    <div
                        v-if="successMessage"
                        class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl"
                    >
                        <div class="flex items-start">
                            <svg
                                class="h-5 w-5 text-green-500 mt-0.5 mr-3 flex-shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            <p class="text-sm text-green-700">{{ successMessage }}</p>
                        </div>
                    </div>
                </transition>

                <!-- Error Message -->
                <transition
                    enter-active-class="transition ease-out duration-200"
                    enter-class="opacity-0 -translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition ease-in duration-150"
                    leave-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-1"
                >
                    <div
                        v-if="errorMessage"
                        class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl"
                    >
                        <div class="flex items-start">
                            <svg
                                class="h-5 w-5 text-red-500 mt-0.5 mr-3 flex-shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            <p class="text-sm text-red-700">{{ errorMessage }}</p>
                        </div>
                    </div>
                </transition>

                <!-- Register Form -->
                <form @submit.prevent="handleRegister" class="space-y-5">
                    <!-- Full Name Field -->
                    <div>
                        <label
                            for="name"
                            class="block text-sm font-medium text-gray-700 mb-1.5"
                        >
                            Full Name
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            required
                            placeholder="John Doe"
                            class="block w-full px-4 py-3 rounded-xl border text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-sm"
                            :class="errors.name ? 'border-red-300' : 'border-gray-300'"
                            style="min-height: 44px;"
                            @input="clearError('name')"
                        />
                        <p v-if="errors.name" class="mt-1.5 text-xs text-red-600">
                            {{ errors.name }}
                        </p>
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label
                            for="email"
                            class="block text-sm font-medium text-gray-700 mb-1.5"
                        >
                            Email address
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            required
                            placeholder="you@example.com"
                            class="block w-full px-4 py-3 rounded-xl border text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-sm"
                            :class="errors.email ? 'border-red-300' : 'border-gray-300'"
                            style="min-height: 44px;"
                            @input="clearError('email')"
                        />
                        <p v-if="errors.email" class="mt-1.5 text-xs text-red-600">
                            {{ errors.email }}
                        </p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label
                            for="password"
                            class="block text-sm font-medium text-gray-700 mb-1.5"
                        >
                            Password
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            required
                            placeholder="Create a password"
                            class="block w-full px-4 py-3 rounded-xl border text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-sm"
                            :class="errors.password ? 'border-red-300' : 'border-gray-300'"
                            style="min-height: 44px;"
                            @input="clearError('password')"
                        />
                        <p v-if="errors.password" class="mt-1.5 text-xs text-red-600">
                            {{ errors.password }}
                        </p>
                    </div>

                    <!-- Confirm Password Field -->
                    <div>
                        <label
                            for="password_confirmation"
                            class="block text-sm font-medium text-gray-700 mb-1.5"
                        >
                            Confirm Password
                        </label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            placeholder="Confirm your password"
                            class="block w-full px-4 py-3 rounded-xl border text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-sm"
                            :class="errors.password_confirmation ? 'border-red-300' : 'border-gray-300'"
                            style="min-height: 44px;"
                            @input="clearError('password_confirmation')"
                        />
                        <p
                            v-if="errors.password_confirmation"
                            class="mt-1.5 text-xs text-red-600"
                        >
                            {{ errors.password_confirmation }}
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="w-full flex items-center justify-center px-6 py-3 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-200 shadow-sm"
                        style="min-height: 44px;"
                    >
                        <svg
                            v-if="isSubmitting"
                            class="animate-spin -ml-1 mr-2 h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                            ></path>
                        </svg>
                        {{ isSubmitting ? 'Creating account...' : 'Create account' }}
                    </button>
                </form>

                <!-- Login Link -->
                <p class="mt-8 text-center text-sm text-gray-600">
                    Already have an account?
                    <router-link
                        to="/login"
                        class="font-semibold text-indigo-600 hover:text-indigo-700 transition-colors duration-200"
                    >
                        Login
                    </router-link>
                </p>
            </div>
        </div>
    </div>
</template>

<script>
import auth from '../services/auth';

export default {
    name: 'RegisterPage',

    data() {
        return {
            form: {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
            },
            errors: {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
            },
            isSubmitting: false,
            successMessage: '',
            errorMessage: '',
        };
    },

    methods: {
        clearError(field) {
            this.errors[field] = '';
            this.errorMessage = '';
        },

        validate() {
            let isValid = true;

            // Reset errors
            this.errors = {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
            };

            if (!this.form.name.trim()) {
                this.errors.name = 'Full name is required.';
                isValid = false;
            }

            if (!this.form.email.trim()) {
                this.errors.email = 'Email address is required.';
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
                this.errors.email = 'Please enter a valid email address.';
                isValid = false;
            }

            if (!this.form.password) {
                this.errors.password = 'Password is required.';
                isValid = false;
            } else if (this.form.password.length < 8) {
                this.errors.password =
                    'Password must be at least 8 characters long.';
                isValid = false;
            }

            if (!this.form.password_confirmation) {
                this.errors.password_confirmation =
                    'Please confirm your password.';
                isValid = false;
            } else if (
                this.form.password !== this.form.password_confirmation
            ) {
                this.errors.password_confirmation =
                    'Passwords do not match.';
                isValid = false;
            }

            return isValid;
        },

        handleRegister() {
            var self = this;
            this.successMessage = '';
            this.errorMessage = '';

            if (!this.validate()) {
                return;
            }

            this.isSubmitting = true;

            auth.register({
                name: this.form.name,
                email: this.form.email,
                password: this.form.password,
                password_confirmation: this.form.password_confirmation,
            }).then(function (response) {
                self.isSubmitting = false;
                self.successMessage = response.data.message;
                self.form = {
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                };
            }).catch(function (error) {
                self.isSubmitting = false;
                if (error.response && error.response.status === 422 && error.response.data.errors) {
                    var errors = error.response.data.errors;
                    self.errors.name = errors.name ? errors.name[0] : '';
                    self.errors.email = errors.email ? errors.email[0] : '';
                    self.errors.password = errors.password ? errors.password[0] : '';
                    self.errors.password_confirmation = errors.password_confirmation ? errors.password_confirmation[0] : '';
                } else if (error.response && error.response.data && error.response.data.message) {
                    self.errorMessage = error.response.data.message;
                } else {
                    self.errorMessage = 'An unexpected error occurred. Please try again.';
                }
            });
        },
    },
};
</script>
