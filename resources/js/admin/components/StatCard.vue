<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="flex items-center p-5">
      <div
        class="flex-shrink-0 w-12 h-12 rounded-lg flex items-center justify-center"
        :class="colorClasses.bg"
      >
        <slot name="icon">
          <svg class="w-6 h-6" :class="colorClasses.icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
          </svg>
        </slot>
      </div>
      <div class="ml-4 flex-1 min-w-0">
        <p class="text-sm font-medium text-gray-500 truncate">{{ title }}</p>
        <p class="text-2xl font-bold text-gray-900">{{ value }}</p>
      </div>
    </div>
    <div class="h-1" :class="colorClasses.bar"></div>
  </div>
</template>

<script>
var colorMap = {
  indigo: { bg: 'bg-indigo-100', icon: 'text-indigo-600', bar: 'bg-indigo-500' },
  green: { bg: 'bg-green-100', icon: 'text-green-600', bar: 'bg-green-500' },
  yellow: { bg: 'bg-yellow-100', icon: 'text-yellow-600', bar: 'bg-yellow-500' },
  blue: { bg: 'bg-blue-100', icon: 'text-blue-600', bar: 'bg-blue-500' },
  red: { bg: 'bg-red-100', icon: 'text-red-600', bar: 'bg-red-500' },
  purple: { bg: 'bg-purple-100', icon: 'text-purple-600', bar: 'bg-purple-500' },
};

export default {
  name: 'StatCard',

  props: {
    title: {
      type: String,
      required: true,
    },
    value: {
      type: [String, Number],
      required: true,
    },
    color: {
      type: String,
      default: 'indigo',
    },
  },

  computed: {
    colorClasses: function () {
      return colorMap[this.color] || colorMap.indigo;
    },
  },
};
</script>
