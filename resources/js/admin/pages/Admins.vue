<template>
  <div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900 mb-4 sm:mb-0">Admin Management</h1>
      <button
        v-if="isSuperAdmin"
        class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        @click="showAddModal = true"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add Admin
      </button>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3 mb-6 relative isolate">
      <div class="flex-1">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search by name or email..."
          class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
          @input="debouncedSearch"
        />
      </div>
      <div class="relative w-full sm:w-auto">
        <select
          v-model="statusFilter"
          class="w-full sm:w-auto px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white appearance-none pr-10"
          @change="onFilterChange"
        >
          <option value="all">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
      </svg>
      <span class="ml-3 text-gray-600">Loading admins...</span>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
      <div class="flex items-center">
        <svg class="h-5 w-5 text-red-500 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-red-700">{{ error }}</span>
      </div>
      <button
        class="mt-4 px-4 py-2 text-sm font-medium text-red-700 bg-red-100 rounded-lg hover:bg-red-200 transition-colors"
        @click="fetchAdmins"
      >
        Try Again
      </button>
    </div>

    <template v-else>
      <!-- Desktop Table -->
      <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="bg-gray-50">
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="admin in admins" :key="admin.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 text-xs font-semibold mr-3">
                      {{ admin.initials }}
                    </div>
                    <span class="font-medium text-gray-900">{{ admin.name }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ admin.email }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <status-badge :status="admin.role_slug === 'super_admin' ? 'Super Admin' : 'Admin'" />
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <status-badge :status="admin.status" />
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div v-if="isSuperAdmin && admin.role_slug !== 'super_admin'" class="flex items-center justify-end space-x-2">
                    <button
                      v-if="admin.status === 'active'"
                      class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === admin.id"
                      @click="confirmDeactivate(admin)"
                    >
                      Deactivate
                    </button>
                    <button
                      v-if="admin.status === 'inactive'"
                      class="px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === admin.id"
                      @click="activateAdmin(admin)"
                    >
                      <span v-if="actionLoading === admin.id">...</span>
                      <span v-else>Activate</span>
                    </button>
                    <button
                      class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === admin.id"
                      @click="confirmRemove(admin)"
                    >
                      Remove
                    </button>
                  </div>
                  <span v-else class="text-xs text-gray-400">-</span>
                </td>
              </tr>
              <tr v-if="admins.length === 0">
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                  No admins found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Mobile Cards -->
      <div class="md:hidden space-y-3 mb-6">
        <div
          v-for="admin in admins"
          :key="'mobile-' + admin.id"
          class="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
        >
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center">
              <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 text-sm font-semibold mr-3">
                {{ admin.initials }}
              </div>
              <div>
                <p class="font-medium text-gray-900">{{ admin.name }}</p>
                <p class="text-xs text-gray-500">{{ admin.email }}</p>
              </div>
            </div>
          </div>
          <div class="flex items-center space-x-2 mb-3">
            <status-badge :status="admin.role_slug === 'super_admin' ? 'Super Admin' : 'Admin'" />
            <status-badge :status="admin.status" />
          </div>
          <div v-if="isSuperAdmin && admin.role_slug !== 'super_admin'" class="flex space-x-2">
            <button
              v-if="admin.status === 'active'"
              class="flex-1 px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 disabled:opacity-50"
              :disabled="actionLoading === admin.id"
              @click="confirmDeactivate(admin)"
            >
              Deactivate
            </button>
            <button
              v-if="admin.status === 'inactive'"
              class="flex-1 px-3 py-2 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 disabled:opacity-50"
              :disabled="actionLoading === admin.id"
              @click="activateAdmin(admin)"
            >
              <span v-if="actionLoading === admin.id">...</span>
              <span v-else>Activate</span>
            </button>
            <button
              class="flex-1 px-3 py-2 text-xs font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 disabled:opacity-50"
              :disabled="actionLoading === admin.id"
              @click="confirmRemove(admin)"
            >
              Remove
            </button>
          </div>
        </div>
        <div v-if="admins.length === 0" class="text-center py-12 text-gray-500">
          No admins found.
        </div>
      </div>

      <!-- Pagination -->
      <pagination
        :pagination="pagination"
        @page-change="onPageChange"
      />
    </template>

    <!-- Add Admin Modal -->
    <modal :show="showAddModal" title="Add New Admin" @close="closeAddModal">
      <form @submit.prevent="addAdmin">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
            <input
              v-model="addForm.name"
              type="text"
              placeholder="Enter full name"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
              :class="{ 'border-red-400': addErrors.name }"
            />
            <p v-if="addErrors.name" class="mt-1 text-xs text-red-500">{{ addErrors.name }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <input
              v-model="addForm.email"
              type="email"
              placeholder="Enter email address"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
              :class="{ 'border-red-400': addErrors.email }"
            />
            <p v-if="addErrors.email" class="mt-1 text-xs text-red-500">{{ addErrors.email }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Temporary Password</label>
            <input
              v-model="addForm.password"
              type="password"
              placeholder="Set a temporary password"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
              :class="{ 'border-red-400': addErrors.password }"
            />
            <p v-if="addErrors.password" class="mt-1 text-xs text-red-500">{{ addErrors.password }}</p>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button
            type="button"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
            @click="closeAddModal"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50"
            :disabled="addLoading"
          >
            <span v-if="addLoading">Adding...</span>
            <span v-else>Add Admin</span>
          </button>
        </div>
      </form>
    </modal>

    <!-- Deactivate Confirmation Modal -->
    <modal :show="showDeactivateModal" title="Confirm Deactivation" @close="showDeactivateModal = false">
      <div v-if="selectedAdmin">
        <p class="text-gray-600 mb-6">
          Are you sure you want to deactivate <strong>{{ selectedAdmin.name }}</strong>?
        </p>
        <div class="flex justify-end space-x-3">
          <button
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
            @click="showDeactivateModal = false"
          >
            Cancel
          </button>
          <button
            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50"
            :disabled="actionLoading === selectedAdmin.id"
            @click="deactivateAdmin"
          >
            <span v-if="actionLoading === selectedAdmin.id">Deactivating...</span>
            <span v-else>Deactivate</span>
          </button>
        </div>
      </div>
    </modal>

    <!-- Remove Confirmation Modal -->
    <modal :show="showRemoveModal" title="Confirm Removal" @close="showRemoveModal = false">
      <div v-if="selectedAdmin">
        <p class="text-gray-600 mb-6">
          Are you sure you want to remove <strong>{{ selectedAdmin.name }}</strong>?
          This action cannot be undone.
        </p>
        <div class="flex justify-end space-x-3">
          <button
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
            @click="showRemoveModal = false"
          >
            Cancel
          </button>
          <button
            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50"
            :disabled="actionLoading === selectedAdmin.id"
            @click="removeAdmin"
          >
            <span v-if="actionLoading === selectedAdmin.id">Removing...</span>
            <span v-else>Remove</span>
          </button>
        </div>
      </div>
    </modal>
  </div>
</template>

<script>
import axios from 'axios';
import auth from '../services/auth';
import StatusBadge from '../components/StatusBadge.vue';
import Modal from '../components/Modal.vue';
import Pagination from '../components/Pagination.vue';

export default {
  name: 'Admins',

  components: {
    StatusBadge: StatusBadge,
    Modal: Modal,
    Pagination: Pagination,
  },

  data: function () {
    return {
      searchQuery: '',
      statusFilter: 'all',
      perPage: 10,
      showAddModal: false,
      showDeactivateModal: false,
      showRemoveModal: false,
      selectedAdmin: null,
      addForm: {
        name: '',
        email: '',
        password: '',
      },
      addErrors: {
        name: '',
        email: '',
        password: '',
      },
      admins: [],
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: null,
        to: null,
      },
      loading: true,
      error: null,
      actionLoading: null,
      addLoading: false,
      searchTimeout: null,
    };
  },

  computed: {
    currentUser: function () {
      return auth.user;
    },
    isSuperAdmin: function () {
      return this.currentUser && this.currentUser.role && this.currentUser.role.slug === 'super_admin';
    },
  },

  mounted: function () {
    this.fetchAdmins();
  },

  methods: {
    fetchAdmins: function (page) {
      var self = this;
      this.loading = true;
      this.error = null;

      var params = {
        page: page || 1,
        per_page: this.perPage,
      };

      if (this.searchQuery) {
        params.search = this.searchQuery;
      }

      if (this.statusFilter !== 'all') {
        params.status = this.statusFilter;
      }

      axios.get('/api/admin/admins', { params: params })
        .then(function (response) {
          self.admins = response.data.admins;
          self.pagination = response.data.pagination;
          self.loading = false;
        })
        .catch(function (err) {
          self.loading = false;
          if (err.response && err.response.data && err.response.data.message) {
            self.error = err.response.data.message;
          } else {
            self.error = 'Failed to load admins. Please try again.';
          }
        });
    },

    onPageChange: function (page) {
      this.fetchAdmins(page);
    },

    onFilterChange: function () {
      this.fetchAdmins(1);
    },

    debouncedSearch: function () {
      var self = this;
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(function () {
        self.fetchAdmins(1);
      }, 300);
    },

    validateAddForm: function () {
      this.addErrors = { name: '', email: '', password: '' };
      var valid = true;

      if (!this.addForm.name.trim()) {
        this.addErrors.name = 'Name is required.';
        valid = false;
      }
      if (!this.addForm.email.trim()) {
        this.addErrors.email = 'Email is required.';
        valid = false;
      } else if (!/\S+@\S+\.\S+/.test(this.addForm.email)) {
        this.addErrors.email = 'Please enter a valid email.';
        valid = false;
      }
      if (!this.addForm.password) {
        this.addErrors.password = 'Password is required.';
        valid = false;
      } else if (this.addForm.password.length < 8) {
        this.addErrors.password = 'Password must be at least 8 characters.';
        valid = false;
      }

      return valid;
    },

    addAdmin: function () {
      var self = this;
      if (!this.validateAddForm()) {
        return;
      }

      this.addLoading = true;

      axios.post('/api/admin/admins', {
        name: this.addForm.name.trim(),
        email: this.addForm.email.trim(),
        password: this.addForm.password,
      })
        .then(function (response) {
          self.addLoading = false;
          self.admins.unshift(response.data.admin);
          self.pagination.total++;
          self.closeAddModal();
        })
        .catch(function (err) {
          self.addLoading = false;
          if (err.response && err.response.status === 422 && err.response.data.errors) {
            var errors = err.response.data.errors;
            self.addErrors.name = errors.name ? errors.name[0] : '';
            self.addErrors.email = errors.email ? errors.email[0] : '';
            self.addErrors.password = errors.password ? errors.password[0] : '';
          } else if (err.response && err.response.data && err.response.data.message) {
            alert(err.response.data.message);
          } else {
            alert('Failed to add admin. Please try again.');
          }
        });
    },

    closeAddModal: function () {
      this.showAddModal = false;
      this.addForm = { name: '', email: '', password: '' };
      this.addErrors = { name: '', email: '', password: '' };
    },

    confirmDeactivate: function (admin) {
      this.selectedAdmin = admin;
      this.showDeactivateModal = true;
    },

    deactivateAdmin: function () {
      var self = this;
      if (!this.selectedAdmin) return;

      this.actionLoading = this.selectedAdmin.id;

      axios.put('/api/admin/admins/' + this.selectedAdmin.id + '/deactivate')
        .then(function (response) {
          var index = self.admins.findIndex(function (a) { return a.id === self.selectedAdmin.id; });
          if (index !== -1) {
            self.admins.splice(index, 1, response.data.admin);
          }
          self.actionLoading = null;
          self.showDeactivateModal = false;
          self.selectedAdmin = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to deactivate admin.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },

    activateAdmin: function (admin) {
      var self = this;
      this.actionLoading = admin.id;

      axios.put('/api/admin/admins/' + admin.id + '/activate')
        .then(function (response) {
          var index = self.admins.findIndex(function (a) { return a.id === admin.id; });
          if (index !== -1) {
            self.admins.splice(index, 1, response.data.admin);
          }
          self.actionLoading = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to activate admin.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },

    confirmRemove: function (admin) {
      this.selectedAdmin = admin;
      this.showRemoveModal = true;
    },

    removeAdmin: function () {
      var self = this;
      if (!this.selectedAdmin) return;

      this.actionLoading = this.selectedAdmin.id;

      axios.delete('/api/admin/admins/' + this.selectedAdmin.id)
        .then(function () {
          self.admins = self.admins.filter(function (a) {
            return a.id !== self.selectedAdmin.id;
          });
          self.pagination.total--;
          self.actionLoading = null;
          self.showRemoveModal = false;
          self.selectedAdmin = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to remove admin.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },
  },
};
</script>
