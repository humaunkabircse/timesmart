<template>
  <section v-if="whyChooseUs.enabled !== false" class="py-6 sm:py-8 bg-gradient-to-b from-gray-50 to-white">
    <Container>
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center mb-4">
          <div class="w-16 h-1 bg-primary-500 rounded-full"></div>
          <svg class="w-8 h-8 mx-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div class="w-16 h-1 bg-primary-500 rounded-full"></div>
        </div>
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ whyChooseUs.title || 'Why Choose Us' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ whyChooseUs.description || 'Discover what makes our banking coaching platform the best choice for your professional development' }}
        </p>
      </div>

      <!-- Features Grid -->
      <div v-if="whyChooseUs.features && whyChooseUs.features.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="(feature, index) in whyChooseUs.features"
          :key="index"
          class="group bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100"
        >
          <div 
            class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            :class="getIconBgClass(index)"
          >
            <i :class="[feature.icon || 'ri-graduation-cap-line', 'text-3xl text-white']"></i>
          </div>
          <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-3">
            {{ feature.title }}
          </Heading>
          <p class="text-gray-600 leading-relaxed">
            {{ feature.description }}
          </p>
        </div>
      </div>

      <!-- Default features if none provided -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="group bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>
          <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-3">
            Expert Instructors
          </Heading>
          <p class="text-gray-600 leading-relaxed">
            Learn from industry veterans and banking professionals with years of real-world experience and proven track records.
          </p>
        </div>

        <div class="group bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-3">
            Comprehensive Curriculum
          </Heading>
          <p class="text-gray-600 leading-relaxed">
            Access a wide range of courses covering all aspects of banking, from fundamentals to advanced strategies and specialized topics.
          </p>
        </div>

        <div class="group bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
          <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-3">
            Flexible Learning
          </Heading>
          <p class="text-gray-600 leading-relaxed">
            Study at your own pace with lifetime access to course materials, allowing you to learn whenever and wherever suits you best.
          </p>
        </div>
      </div>

      <!-- Additional CTA Section -->
      <div v-if="whyChooseUs.cta && whyChooseUs.cta.enabled !== false" class="mt-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-8 md:p-12 text-center text-white shadow-xl">
        <Heading :level="3" size="2xl" weight="bold" color="white" class="mb-4">
          {{ whyChooseUs.cta?.title || 'Ready to Start Your Banking Career Journey?' }}
        </Heading>
        <p class="text-lg text-primary-100 mb-8 max-w-2xl mx-auto">
          {{ whyChooseUs.cta?.description || 'Join thousands of professionals who have transformed their careers with our comprehensive banking coaching programs.' }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <Link
            v-if="whyChooseUs.cta?.buttonText"
            :href="whyChooseUs.cta?.buttonLink || '/courses'"
            class="inline-flex items-center justify-center px-8 py-3 bg-white text-primary-600 rounded-lg font-semibold hover:bg-primary-50 transition-colors duration-300 shadow-lg hover:shadow-xl"
          >
            {{ whyChooseUs.cta.buttonText }}
          </Link>
          <Link
            v-if="whyChooseUs.cta?.button2Text"
            :href="whyChooseUs.cta?.button2Link || '/contact'"
            class="inline-flex items-center justify-center px-8 py-3 bg-transparent border-2 border-white text-white rounded-lg font-semibold hover:bg-white/10 transition-colors duration-300"
          >
            {{ whyChooseUs.cta.button2Text }}
          </Link>
        </div>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import Container from './Container.vue'
import Heading from './Heading.vue'

const props = defineProps({
  whyChooseUs: {
    type: Object,
    default: () => ({
      enabled: true,
      title: 'Why Choose Us',
      description: 'Discover what makes our banking coaching platform the best choice for your professional development',
      features: [],
      cta: {
        enabled: true,
        title: 'Ready to Start Your Banking Career Journey?',
        description: 'Join thousands of professionals who have transformed their careers with our comprehensive banking coaching programs.',
        buttonText: 'Browse Courses',
        buttonLink: '/courses',
        button2Text: 'Contact Us',
        button2Link: '/contact',
      },
    }),
  },
})

// Color gradient classes for icon backgrounds
const iconBgClasses = [
  'bg-gradient-to-br from-primary-500 to-primary-600',
  'bg-gradient-to-br from-blue-500 to-blue-600',
  'bg-gradient-to-br from-green-500 to-green-600',
  'bg-gradient-to-br from-purple-500 to-purple-600',
  'bg-gradient-to-br from-yellow-500 to-yellow-600',
  'bg-gradient-to-br from-pink-500 to-pink-600',
  'bg-gradient-to-br from-indigo-500 to-indigo-600',
  'bg-gradient-to-br from-red-500 to-red-600',
  'bg-gradient-to-br from-teal-500 to-teal-600',
]

const getIconBgClass = (index) => {
  return iconBgClasses[index % iconBgClasses.length] || iconBgClasses[0]
}
</script>






















