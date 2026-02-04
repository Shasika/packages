<template>
  <div v-if="pagination && pagination.last_page > 1" class="flex flex-col sm:flex-row items-center justify-between gap-4">
    <p class="text-sm text-gray-500">
      Showing {{ pagination.from || 0 }} to {{ pagination.to || 0 }} of {{ pagination.total }} results
    </p>
    <div class="flex items-center space-x-1">
      <!-- Previous Button -->
      <button
        class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        :disabled="pagination.current_page === 1"
        @click="changePage(pagination.current_page - 1)"
      >
        Previous
      </button>

      <!-- Page Numbers -->
      <span
        v-for="(page, index) in visiblePages"
        :key="'page-' + index"
      >
        <span
          v-if="page === '...'"
          class="px-3 py-2 text-sm text-gray-400"
        >
          ...
        </span>
        <button
          v-else
          class="px-3 py-2 text-sm border rounded-lg transition-colors"
          :class="page === pagination.current_page
            ? 'bg-indigo-600 text-white border-indigo-600'
            : 'border-gray-300 hover:bg-gray-50'"
          @click="changePage(page)"
        >
          {{ page }}
        </button>
      </span>

      <!-- Next Button -->
      <button
        class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        :disabled="pagination.current_page === pagination.last_page"
        @click="changePage(pagination.current_page + 1)"
      >
        Next
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Pagination',

  props: {
    pagination: {
      type: Object,
      required: true,
    },
    maxVisiblePages: {
      type: Number,
      default: 5,
    },
  },

  computed: {
    visiblePages: function () {
      var pages = [];
      var total = this.pagination.last_page;
      var current = this.pagination.current_page;
      var max = this.maxVisiblePages;

      if (total <= max) {
        for (var i = 1; i <= total; i++) {
          pages.push(i);
        }
        return pages;
      }

      // Always show first page
      pages.push(1);

      // Calculate start and end of visible range
      var start = Math.max(2, current - 1);
      var end = Math.min(total - 1, current + 1);

      // Adjust if at the beginning
      if (current <= 3) {
        end = Math.min(total - 1, max - 1);
      }

      // Adjust if at the end
      if (current >= total - 2) {
        start = Math.max(2, total - max + 2);
      }

      // Add ellipsis after first page if needed
      if (start > 2) {
        pages.push('...');
      }

      // Add middle pages
      for (var j = start; j <= end; j++) {
        pages.push(j);
      }

      // Add ellipsis before last page if needed
      if (end < total - 1) {
        pages.push('...');
      }

      // Always show last page
      pages.push(total);

      return pages;
    },
  },

  methods: {
    changePage: function (page) {
      if (page >= 1 && page <= this.pagination.last_page && page !== this.pagination.current_page) {
        this.$emit('page-change', page);
      }
    },
  },
};
</script>
