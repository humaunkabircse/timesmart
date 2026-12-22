<template>
  <section class="py-6 sm:py-8 bg-gray-50">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Question Bank' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Access our comprehensive question bank with questions organized by category, year, and subject.' }}
        </p>
      </div>

      <div v-if="categories && categories.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div
          v-for="category in categories"
          :key="category.id"
          class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300 transform hover:-translate-y-1 cursor-pointer group"
          @click="viewCategory(category.slug)"
        >
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-primary-50 flex items-center justify-center text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 group-hover:text-primary-600 transition-colors duration-200">
                {{ category.name }}
              </h3>
              <p class="text-sm text-gray-500">View Questions</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <p class="text-gray-500">No question categories available at the moment.</p>
      </div>

      <!-- View All Button -->
      <div class="text-center mt-8">
        <Button variant="primary" size="lg" @click="viewAll">
          Access Full Question Bank
        </Button>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { defineProps } from 'vue'
import { router } from '@inertiajs/vue3'
import Container from './Container.vue'
import Heading from './Heading.vue'
import Button from './Button.vue'

const props = defineProps({
  categories: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    default: 'Question Bank'
  },
  description: {
    type: String,
    default: 'Access our comprehensive question bank with questions organized by category, year, and subject.'
  }
})

const viewCategory = (slug) => {
  router.visit(`/question-bank`)
}

const viewAll = () => {
  router.visit('/question-bank')
}
</script>
