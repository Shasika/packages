<template>
  <div>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 overflow-hidden">
      <!-- Animated Background Elements -->
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-indigo-400/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-2xl"></div>

        <!-- Floating Shapes -->
        <div class="absolute top-20 right-20 w-20 h-20 border border-white/20 rounded-2xl rotate-12 animate-float"></div>
        <div class="absolute bottom-20 left-20 w-16 h-16 border border-white/10 rounded-full animate-float-delayed"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6">
          <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
          Choose Your Plan
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight mb-4">
          Simple, Transparent
          <span class="block bg-gradient-to-r from-blue-200 via-purple-200 to-pink-200 bg-clip-text text-transparent">
            Pricing
          </span>
        </h1>

        <p class="text-lg text-blue-100/90 leading-relaxed max-w-2xl mx-auto">
          Choose the perfect plan for your team. All plans include a 14-day free trial with full access to features.
        </p>

        <!-- Billing Toggle -->
        <div class="mt-8 flex items-center justify-center gap-4">
          <span class="text-white/70" :class="{ 'text-white font-semibold': !isYearly }">Monthly</span>
          <button
            @click="isYearly = !isYearly"
            class="relative w-14 h-7 bg-white/20 rounded-full transition-colors duration-300"
            :class="{ 'bg-white/40': isYearly }"
          >
            <span
              class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full shadow-md transition-transform duration-300"
              :class="{ 'translate-x-7': isYearly }"
            ></span>
          </button>
          <span class="text-white/70" :class="{ 'text-white font-semibold': isYearly }">
            Yearly
            <span class="ml-1 px-2 py-0.5 bg-green-500/20 text-green-300 text-xs rounded-full">Save 20%</span>
          </span>
        </div>
      </div>
    </section>

    <!-- Pricing Cards Section -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:gap-8" :class="gridColsClass">
          <!-- Package Card -->
          <div
            v-for="(pkg, index) in packages"
            :key="pkg.id"
            class="package-card group relative bg-white rounded-3xl p-6 sm:p-8 transition-all duration-500"
            :class="[
              cardsVisible ? 'animate-fade-in-up' : '',
              pkg.isPopular
                ? 'border-2 shadow-xl hover:shadow-2xl lg:scale-105'
                : 'border hover:shadow-xl',
              pkg.isPopular ? 'border-' + pkg.color + '-400' : 'border-gray-200 hover:border-' + pkg.color + '-200'
            ]"
            :style="{ animationDelay: (index * 0.1) + 's' }"
          >
            <!-- Popular Badge -->
            <div v-if="pkg.isPopular" class="absolute -top-4 left-1/2 -translate-x-1/2">
              <span
                class="inline-flex items-center px-4 py-1.5 text-white text-sm font-semibold rounded-full shadow-lg"
                :class="'bg-gradient-to-r from-' + pkg.color + '-500 to-' + pkg.colorSecondary + '-500'"
              >
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                {{ pkg.badge }}
              </span>
            </div>

            <!-- Hover Gradient Overlay -->
            <div
              class="absolute inset-0 rounded-3xl transition-all duration-500 opacity-0 group-hover:opacity-100"
              :class="'bg-gradient-to-br from-' + pkg.color + '-500/5 to-' + pkg.colorSecondary + '-500/5'"
            ></div>

            <div class="relative">
              <!-- Package Header -->
              <div class="mb-6" :class="{ 'mt-2': pkg.isPopular }">
                <div
                  class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300"
                  :class="'bg-gradient-to-br from-' + pkg.color + '-500 to-' + pkg.colorSecondary + '-600'"
                >
                  <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" v-html="pkg.icon"></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ pkg.name }}</h3>
                <p class="text-sm text-gray-500">{{ pkg.description }}</p>
              </div>

              <!-- Price -->
              <div class="mb-6">
                <div class="flex items-baseline gap-1">
                  <span class="text-4xl font-extrabold text-gray-900">${{ isYearly ? pkg.yearlyPrice : pkg.monthlyPrice }}</span>
                  <span class="text-gray-500">/month</span>
                </div>
                <p v-if="isYearly" class="text-sm text-green-600 mt-1">Billed annually (${{ pkg.yearlyPrice * 12 }}/year)</p>
              </div>

              <!-- Features -->
              <ul class="space-y-3 mb-8">
                <li v-for="feature in pkg.features" :key="feature" class="flex items-start gap-3">
                  <div
                    class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 mt-0.5"
                    :class="'bg-' + pkg.color + '-100'"
                  >
                    <svg
                      class="w-3 h-3"
                      :class="'text-' + pkg.color + '-600'"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="3"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <span class="text-sm text-gray-600">{{ feature }}</span>
                </li>
              </ul>

              <!-- CTA Button -->
              <button
                v-if="pkg.isPopular"
                class="w-full py-3 px-6 rounded-xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300"
                :class="'bg-gradient-to-r from-' + pkg.color + '-500 to-' + pkg.colorSecondary + '-600 hover:from-' + pkg.color + '-600 hover:to-' + pkg.colorSecondary + '-700'"
              >
                Get Started
              </button>
              <button
                v-else
                class="w-full py-3 px-6 rounded-xl font-semibold border transition-all duration-300"
                :class="'text-' + pkg.color + '-600 bg-' + pkg.color + '-50 hover:bg-' + pkg.color + '-100 border-' + pkg.color + '-100'"
              >
                Get Started
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Comparison Section -->
    <section class="py-16 bg-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Compare <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Features</span>
          </h2>
          <p class="mt-3 text-gray-600">See what's included in each plan</p>
        </div>

        <!-- Comparison Table -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-200">
                <th class="py-4 px-4 text-left text-sm font-semibold text-gray-900">Features</th>
                <th
                  v-for="pkg in packages"
                  :key="'header-' + pkg.id"
                  class="py-4 px-4 text-center text-sm font-semibold"
                  :class="pkg.isPopular ? 'text-' + pkg.color + '-600 bg-' + pkg.color + '-50 rounded-t-lg' : 'text-gray-900'"
                >
                  {{ pkg.name }}
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(row, rowIndex) in comparisonFeatures" :key="rowIndex" class="border-b border-gray-100">
                <td class="py-4 px-4 text-sm text-gray-600">{{ row.feature }}</td>
                <td
                  v-for="pkg in packages"
                  :key="'cell-' + pkg.id + '-' + rowIndex"
                  class="py-4 px-4 text-center"
                  :class="pkg.isPopular ? 'bg-' + pkg.color + '-50/50' : ''"
                >
                  <span v-if="row.values[pkg.id] === true" class="inline-flex items-center justify-center w-6 h-6 rounded-full" :class="'bg-' + pkg.color + '-100'">
                    <svg class="w-4 h-4" :class="'text-' + pkg.color + '-600'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                  </span>
                  <span v-else-if="row.values[pkg.id] === false" class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </span>
                  <span v-else class="text-sm text-gray-600">{{ row.values[pkg.id] }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-14 bg-gray-50">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Pricing <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">FAQs</span>
          </h2>
        </div>

        <div class="space-y-3">
          <div v-for="(faq, index) in faqs" :key="index" class="border border-gray-200 rounded-xl overflow-hidden bg-white">
            <button
              @click="toggleFaq(index)"
              class="w-full px-5 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors"
            >
              <span class="font-medium text-gray-900">{{ faq.question }}</span>
              <svg
                class="w-5 h-5 text-gray-500 transition-transform duration-300"
                :class="{ 'rotate-180': faq.open }"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div
              class="overflow-hidden transition-all duration-300"
              :style="{ maxHeight: faq.open ? '200px' : '0' }"
            >
              <p class="px-5 pb-4 text-sm text-gray-600">{{ faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 relative overflow-hidden">
      <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
      </div>

      <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-4">
          Ready to get started?
        </h2>
        <p class="text-lg text-blue-100 mb-8 max-w-xl mx-auto">
          Start your 14-day free trial today. No credit card required.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
          <router-link
            to="/register"
            class="group inline-flex items-center justify-center px-6 py-3 text-base font-semibold rounded-xl text-indigo-700 bg-white hover:bg-blue-50 shadow-lg hover:shadow-xl transition-all duration-300"
          >
            Start Free Trial
            <svg class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </router-link>
          <router-link
            to="/"
            class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold rounded-xl text-white border-2 border-white/30 hover:bg-white/10 transition-all duration-300"
          >
            Learn More
          </router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'PackagesPage',

  data: function () {
    return {
      isYearly: false,
      cardsVisible: false,

      // Package data - easily add, remove, or modify packages here
      packages: [
        {
          id: 'standard',
          name: 'Standard',
          description: 'Perfect for small teams getting started',
          monthlyPrice: 24,
          yearlyPrice: 19,
          color: 'blue',
          colorSecondary: 'indigo',
          isPopular: false,
          badge: '',
          icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />',
          features: [
            'Up to 5 team members',
            '10 active projects',
            '5GB storage',
            'Basic analytics',
            'Email support',
            'API access',
          ],
        },
        {
          id: 'gold',
          name: 'Gold',
          description: 'Best for growing teams and businesses',
          monthlyPrice: 59,
          yearlyPrice: 49,
          color: 'amber',
          colorSecondary: 'orange',
          isPopular: true,
          badge: 'Most Popular',
          icon: '<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" fill="currentColor"/>',
          features: [
            'Up to 20 team members',
            'Unlimited projects',
            '50GB storage',
            'Advanced analytics',
            'Priority support',
            'Custom integrations',
            'Team collaboration tools',
            'Export reports',
          ],
        },
        {
          id: 'premier',
          name: 'Premier',
          description: 'For large teams with advanced needs',
          monthlyPrice: 119,
          yearlyPrice: 99,
          color: 'purple',
          colorSecondary: 'pink',
          isPopular: false,
          badge: '',
          icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />',
          features: [
            'Unlimited team members',
            'Unlimited projects',
            'Unlimited storage',
            'Enterprise analytics',
            '24/7 dedicated support',
            'Custom integrations',
            'SSO & advanced security',
            'Custom onboarding',
            'SLA guarantee',
          ],
        },
      ],

      // Comparison features - values use package IDs as keys
      comparisonFeatures: [
        { feature: 'Team members', values: { standard: '5', gold: '20', premier: 'Unlimited' } },
        { feature: 'Projects', values: { standard: '10', gold: 'Unlimited', premier: 'Unlimited' } },
        { feature: 'Storage', values: { standard: '5GB', gold: '50GB', premier: 'Unlimited' } },
        { feature: 'Analytics', values: { standard: 'Basic', gold: 'Advanced', premier: 'Enterprise' } },
        { feature: 'API access', values: { standard: true, gold: true, premier: true } },
        { feature: 'Custom integrations', values: { standard: false, gold: true, premier: true } },
        { feature: 'Priority support', values: { standard: false, gold: true, premier: true } },
        { feature: 'SSO', values: { standard: false, gold: false, premier: true } },
        { feature: 'SLA guarantee', values: { standard: false, gold: false, premier: true } },
        { feature: 'Custom onboarding', values: { standard: false, gold: false, premier: true } },
      ],

      faqs: [
        {
          question: 'Can I change plans later?',
          answer: 'Yes, you can upgrade or downgrade your plan at any time. Changes take effect immediately, and we\'ll prorate any differences in billing.',
          open: false,
        },
        {
          question: 'What happens after my trial ends?',
          answer: 'After your 14-day trial, you\'ll be asked to select a plan. Your data and settings will be preserved, so you can pick up right where you left off.',
          open: false,
        },
        {
          question: 'Do you offer refunds?',
          answer: 'Yes, we offer a 30-day money-back guarantee on all plans. If you\'re not satisfied, contact us for a full refund.',
          open: false,
        },
        {
          question: 'Is there a discount for nonprofits?',
          answer: 'Yes! We offer 50% off for registered nonprofits and educational institutions. Contact our sales team to apply.',
          open: false,
        },
      ],
    };
  },

  computed: {
    // Dynamic grid columns based on number of packages
    gridColsClass: function () {
      var count = this.packages.length;
      if (count === 1) {
        return 'md:grid-cols-1 max-w-md mx-auto';
      } else if (count === 2) {
        return 'md:grid-cols-2 max-w-3xl mx-auto';
      } else if (count === 3) {
        return 'md:grid-cols-2 lg:grid-cols-3';
      } else if (count === 4) {
        return 'md:grid-cols-2 lg:grid-cols-4';
      } else {
        return 'md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-' + Math.min(count, 5);
      }
    },
  },

  mounted: function () {
    this.setupScrollObserver();
  },

  methods: {
    setupScrollObserver: function () {
      var self = this;

      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            self.cardsVisible = true;
          }
        });
      }, { threshold: 0.1 });

      var cardsSection = document.querySelector('.package-card');
      if (cardsSection) {
        observer.observe(cardsSection.parentElement);
      }
    },

    toggleFaq: function (index) {
      this.faqs[index].open = !this.faqs[index].open;
    },
  },
};
</script>

<style scoped>
/* Floating animations */
@keyframes float {
  0%, 100% { transform: translateY(0) rotate(12deg); }
  50% { transform: translateY(-10px) rotate(12deg); }
}

@keyframes float-delayed {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}

.animate-float-delayed {
  animation: float-delayed 4s ease-in-out infinite;
  animation-delay: 1s;
}

/* Fade in up animation */
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.6s ease-out forwards;
}

.package-card {
  opacity: 0;
}

.package-card.animate-fade-in-up {
  opacity: 1;
}

/* Respect user's motion preferences */
@media (prefers-reduced-motion: reduce) {
  .animate-float,
  .animate-float-delayed,
  .animate-fade-in-up {
    animation: none;
  }

  .package-card {
    opacity: 1;
  }
}
</style>
