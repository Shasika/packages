<template>
  <div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900 mb-4 sm:mb-0">User Management</h1>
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
          <option value="pending">Pending</option>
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
      <span class="ml-3 text-gray-600">Loading users...</span>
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
        @click="fetchUsers"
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
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-semibold mr-3">
                      {{ user.initials }}
                    </div>
                    <span class="font-medium text-gray-900">{{ user.name }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ user.email }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <status-badge :status="user.status" />
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ user.registeredDate }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end space-x-2">
                    <button
                      v-if="user.status === 'pending'"
                      class="px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === user.id"
                      @click="approveUser(user)"
                    >
                      <span v-if="actionLoading === user.id">...</span>
                      <span v-else>Approve</span>
                    </button>
                    <button
                      v-if="user.status === 'active'"
                      class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === user.id"
                      @click="confirmDeactivate(user)"
                    >
                      Deactivate
                    </button>
                    <button
                      v-if="user.status === 'inactive'"
                      class="px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors disabled:opacity-50"
                      :disabled="actionLoading === user.id"
                      @click="activateUser(user)"
                    >
                      <span v-if="actionLoading === user.id">...</span>
                      <span v-else>Activate</span>
                    </button>
                    <button
                      class="px-3 py-1.5 text-xs font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100 transition-colors"
                      @click="viewUser(user)"
                    >
                      View
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="users.length === 0">
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                  No users found matching your criteria.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Mobile Cards -->
      <div class="md:hidden space-y-3 mb-6">
        <div
          v-for="user in users"
          :key="'mobile-' + user.id"
          class="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
        >
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center">
              <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-semibold mr-3">
                {{ user.initials }}
              </div>
              <div>
                <p class="font-medium text-gray-900">{{ user.name }}</p>
                <p class="text-xs text-gray-500">{{ user.email }}</p>
              </div>
            </div>
            <status-badge :status="user.status" />
          </div>
          <p class="text-xs text-gray-400 mb-3">Registered: {{ user.registeredDate }}</p>
          <div class="flex space-x-2">
            <button
              v-if="user.status === 'pending'"
              class="flex-1 px-3 py-2 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 disabled:opacity-50"
              :disabled="actionLoading === user.id"
              @click="approveUser(user)"
            >
              <span v-if="actionLoading === user.id">...</span>
              <span v-else>Approve</span>
            </button>
            <button
              v-if="user.status === 'active'"
              class="flex-1 px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 disabled:opacity-50"
              :disabled="actionLoading === user.id"
              @click="confirmDeactivate(user)"
            >
              Deactivate
            </button>
            <button
              v-if="user.status === 'inactive'"
              class="flex-1 px-3 py-2 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 disabled:opacity-50"
              :disabled="actionLoading === user.id"
              @click="activateUser(user)"
            >
              <span v-if="actionLoading === user.id">...</span>
              <span v-else>Activate</span>
            </button>
            <button
              class="flex-1 px-3 py-2 text-xs font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100"
              @click="viewUser(user)"
            >
              View
            </button>
          </div>
        </div>
        <div v-if="users.length === 0" class="text-center py-12 text-gray-500">
          No users found matching your criteria.
        </div>
      </div>

      <!-- Pagination -->
      <pagination
        :pagination="pagination"
        @page-change="onPageChange"
      />
    </template>

    <!-- Deactivate Confirmation Modal -->
    <modal :show="showDeactivateModal" title="Confirm Deactivation" @close="showDeactivateModal = false">
      <div v-if="selectedUser">
        <p class="text-gray-600 mb-6">
          Are you sure you want to deactivate <strong>{{ selectedUser.name }}</strong>?
          They will no longer be able to access the platform.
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
            :disabled="actionLoading === selectedUser.id"
            @click="deactivateUser"
          >
            <span v-if="actionLoading === selectedUser.id">Deactivating...</span>
            <span v-else>Deactivate</span>
          </button>
        </div>
      </div>
    </modal>

    <!-- View User Modal -->
    <modal :show="showViewModal" title="User Details" @close="showViewModal = false">
      <div v-if="selectedUser">
        <div class="flex items-center mb-4">
          <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-lg font-bold mr-4">
            {{ selectedUser.initials }}
          </div>
          <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ selectedUser.name }}</h3>
            <p class="text-sm text-gray-500">{{ selectedUser.email }}</p>
          </div>
        </div>
        <div class="space-y-3 border-t border-gray-200 pt-4">
          <div class="flex justify-between">
            <span class="text-sm text-gray-500">Status</span>
            <status-badge :status="selectedUser.status" />
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-500">Registered</span>
            <span class="text-sm text-gray-900">{{ selectedUser.registeredDate }}</span>
          </div>
        </div>
        <div class="mt-6 flex justify-end">
          <button
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
            @click="showViewModal = false"
          >
            Close
          </button>
        </div>
      </div>
    </modal>
  </div>
</template>

<script>
import axios from 'axios';
import StatusBadge from '../components/StatusBadge.vue';
import Modal from '../components/Modal.vue';
import Pagination from '../components/Pagination.vue';

export default {
  name: 'Users',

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
      showDeactivateModal: false,
      showViewModal: false,
      selectedUser: null,
      users: [],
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
      searchTimeout: null,
    };
  },

  mounted: function () {
    this.fetchUsers();
  },

  methods: {
    fetchUsers: function (page) {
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

      axios.get('/api/admin/users', { params: params })
        .then(function (response) {
          self.users = response.data.users;
          self.pagination = response.data.pagination;
          self.loading = false;
        })
        .catch(function (err) {
          self.loading = false;
          if (err.response && err.response.data && err.response.data.message) {
            self.error = err.response.data.message;
          } else {
            self.error = 'Failed to load users. Please try again.';
          }
        });
    },

    onPageChange: function (page) {
      this.fetchUsers(page);
    },

    onFilterChange: function () {
      this.fetchUsers(1);
    },

    debouncedSearch: function () {
      var self = this;
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(function () {
        self.fetchUsers(1);
      }, 300);
    },

    approveUser: function (user) {
      var self = this;
      this.actionLoading = user.id;

      axios.put('/api/admin/users/' + user.id + '/approve')
        .then(function (response) {
          var index = self.users.findIndex(function (u) { return u.id === user.id; });
          if (index !== -1) {
            self.users.splice(index, 1, response.data.user);
          }
          self.actionLoading = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to approve user.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },

    confirmDeactivate: function (user) {
      this.selectedUser = user;
      this.showDeactivateModal = true;
    },

    deactivateUser: function () {
      var self = this;
      if (!this.selectedUser) return;

      this.actionLoading = this.selectedUser.id;

      axios.put('/api/admin/users/' + this.selectedUser.id + '/deactivate')
        .then(function (response) {
          var index = self.users.findIndex(function (u) { return u.id === self.selectedUser.id; });
          if (index !== -1) {
            self.users.splice(index, 1, response.data.user);
          }
          self.actionLoading = null;
          self.showDeactivateModal = false;
          self.selectedUser = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to deactivate user.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },

    activateUser: function (user) {
      var self = this;
      this.actionLoading = user.id;

      axios.put('/api/admin/users/' + user.id + '/activate')
        .then(function (response) {
          var index = self.users.findIndex(function (u) { return u.id === user.id; });
          if (index !== -1) {
            self.users.splice(index, 1, response.data.user);
          }
          self.actionLoading = null;
        })
        .catch(function (err) {
          self.actionLoading = null;
          var message = 'Failed to activate user.';
          if (err.response && err.response.data && err.response.data.message) {
            message = err.response.data.message;
          }
          alert(message);
        });
    },

    viewUser: function (user) {
      this.selectedUser = user;
      this.showViewModal = true;
    },
  },
};
</script>
