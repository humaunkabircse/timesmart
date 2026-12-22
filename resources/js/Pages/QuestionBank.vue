<template>
  <SeoMeta default-title="Question Bank" />
  
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />
    
    <!-- Hero Section -->
    <section class="relative py-12 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            Question Bank
          </Heading>
          <p class="text-lg text-gray-100 max-w-3xl mx-auto">
            Access questions organized by category, year, and subject
          </p>
        </div>
      </Container>
    </section>

    <!-- Question Bank Section -->
    <section class="py-8">
      <Container>
        <!-- Category Selection -->
        <div class="mb-8">
          <label class="block text-sm font-medium text-gray-700 mb-3">
            Select One from the followings
          </label>
          <div class="flex flex-wrap gap-3">
            <button
              v-for="category in categories"
              :key="category.id"
              @click="selectCategory(category.id)"
              :class="[
                'px-6 py-2 rounded-lg font-medium text-sm transition-all duration-200',
                selectedCategoryId === category.id
                  ? 'bg-primary-600 text-white shadow-md hover:bg-primary-700'
                  : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 hover:border-primary-300'
              ]"
            >
              {{ category.name }}
            </button>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div>
          <p class="mt-4 text-gray-600">Loading questions...</p>
        </div>

        <!-- Questions by Year -->
        <div v-else-if="questionsByYear.length > 0" class="space-y-6">
          <div
            v-for="yearGroup in questionsByYear"
            :key="yearGroup.year"
            class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden"
          >
            <!-- Year Header -->
            <div class="bg-primary-50 px-4 py-2 border-b border-gray-200">
              <Heading :level="2" size="lg" weight="bold" color="dark">
                {{ yearGroup.year }}
              </Heading>
            </div>

            <!-- Questions Grid -->
            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
              <div
                v-for="question in yearGroup.questions"
                :key="question.id"
                class="border border-gray-200 rounded-lg p-3 hover:shadow-md transition-all hover:border-primary-300 bg-white"
              >
                <div class="flex flex-col h-full">
                  <div class="flex-1 mb-3">
                    <p class="text-sm font-semibold text-gray-900 line-clamp-2">
                      {{ question.subject_name }}
                    </p>
                  </div>
                  <div class="flex flex-wrap gap-2 mt-auto">
                    <!-- Show Button (always available) -->
                    <a
                      :href="`/question-bank/questions/${question.id}/view`"
                      target="_blank"
                      class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors flex-1 justify-center"
                    >
                      <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      Show
                    </a>
                    <!-- Download Button (only if downloadable) -->
                    <a
                      v-if="question.is_downloadable"
                      :href="`/question-bank/questions/${question.id}/download`"
                      class="inline-flex items-center px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded hover:bg-primary-700 transition-colors flex-1 justify-center"
                    >
                      <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      Download
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="selectedCategoryId && !loading" class="text-center py-12 bg-white rounded-lg shadow-sm border border-gray-200">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <p class="text-lg text-gray-500">No questions found for this category.</p>
        </div>

        <!-- Initial State -->
        <div v-else-if="!selectedCategoryId" class="text-center py-12 bg-white rounded-lg shadow-sm border border-gray-200">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <p class="text-lg text-gray-500">Please select a category to view questions.</p>
        </div>
      </Container>
    </section>
    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import axios from 'axios'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Footer from '../Components/Footer.vue'

const page = usePage()


// Get categories from Inertia props
const categories = computed(() => page.props.categories || [])

// Use configured axios instance if available
const apiClient = window.axios || axios

const selectedCategoryId = ref('')
const loading = ref(false)
const questionsByYear = ref([])

const selectCategory = (categoryId) => {
  if (selectedCategoryId.value === categoryId) {
    // If clicking the same category, deselect it
    selectedCategoryId.value = ''
    questionsByYear.value = []
  } else {
    selectedCategoryId.value = categoryId
    loadQuestions()
  }
}

const loadQuestions = async () => {
  if (!selectedCategoryId.value) {
    questionsByYear.value = []
    return
  }

  loading.value = true
  questionsByYear.value = []

  try {
    const response = await apiClient.get(`/api/question-bank/category/${selectedCategoryId.value}/questions`)
    
    if (response.data && response.data.questions) {
      questionsByYear.value = response.data.questions
    }
  } catch (error) {
    console.error('Error loading questions:', error)
    questionsByYear.value = []
  } finally {
    loading.value = false
  }
}
</script>
