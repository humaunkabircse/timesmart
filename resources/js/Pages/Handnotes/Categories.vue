<template>
  <Head>
    <title>{{ type === 'soft-copy' ? 'Soft Copy' : 'Print Copy' }} Handnote Categories</title>
  </Head>
  
  <div class="min-h-screen bg-white">
    <Header />
    
    <div class="py-16">
      <Container>
        <!-- Header -->
        <div class="text-center mb-12">
          <Heading :level="1" size="3xl" weight="semibold" color="dark" class="mb-3">
            {{ type === 'soft-copy' ? 'Soft Copy' : 'Print Copy' }} Handnotes
          </Heading>
          <p class="text-gray-600">
            Select a category
          </p>
        </div>

        <div v-if="categories.length === 0" class="text-center py-20">
          <p class="text-gray-400">No categories available</p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div
            v-for="category in categories"
            :key="category.id"
            class="bg-white border border-gray-200 rounded-lg p-6 hover:border-gray-300 cursor-pointer transition-colors"
            @click="navigateToHandnotes(category.id)"
          >
            <div class="flex items-start justify-between mb-3">
              <Heading :level="3" size="lg" weight="medium" color="dark">
                {{ category.name }}
              </Heading>
              <span class="text-xs text-gray-500 px-2 py-1 rounded bg-gray-50">
                {{ category.handnote_count }}
              </span>
            </div>
            <p v-if="category.description" class="text-sm text-gray-600 mb-4 line-clamp-2">
              {{ category.description }}
            </p>
            <button class="text-sm text-gray-600 hover:text-gray-900 flex items-center group">
              View
              <svg class="w-4 h-4 ml-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-12">
          <button @click="goBack" class="text-sm text-gray-600 hover:text-gray-900 flex items-center mx-auto group">
            <svg class="w-4 h-4 mr-1 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Home
          </button>
        </div>
      </Container>
    </div>

    <Footer />
  </div>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import Footer from '../../Components/Footer.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'

const props = defineProps({
  type: {
    type: String,
    required: true
  },
  categories: {
    type: Array,
    default: () => []
  }
})

const navigateToHandnotes = (categoryId) => {
  router.visit(`/handnotes/${props.type}/category/${categoryId}`)
}

const goBack = () => {
  router.visit('/')
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
