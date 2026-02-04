<template>
  <span
    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize"
    :class="badgeClasses"
  >
    {{ status }}
  </span>
</template>

<script>
var statusMap = {
  active: 'bg-green-100 text-green-800',
  pending: 'bg-yellow-100 text-yellow-800',
  inactive: 'bg-red-100 text-red-800',
  suspended: 'bg-gray-100 text-gray-800',
  'super admin': 'bg-purple-100 text-purple-800',
  admin: 'bg-indigo-100 text-indigo-800',
};

export default {
  name: 'StatusBadge',

  props: {
    status: {
      type: String,
      required: true,
    },
  },

  computed: {
    badgeClasses: function () {
      return statusMap[this.status.toLowerCase()] || 'bg-gray-100 text-gray-800';
    },
  },
};
</script>
