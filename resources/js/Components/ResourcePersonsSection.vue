<template>
  <section class="py-6 sm:py-8 bg-white">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Resource Persons' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Meet our expert resource persons who bring years of industry experience and expertise to help you excel in your banking career.' }}
        </p>
      </div>

      <div v-if="resourcePersons && resourcePersons.length > 0" :class="gridClasses" class="gap-8">
        <div
          v-for="person in sortedResourcePersons"
          :key="person.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
        >
          <!-- Person Image -->
          <div class="relative h-64 overflow-visible">
            <div class="h-64 overflow-hidden">
              <img
                v-if="person.image"
                :src="person.image"
                :alt="person.name"
                class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
              />
              <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Person Content -->
          <div class="p-6">
            <Heading 
              :level="3" 
              size="xl" 
              weight="bold" 
              color="dark" 
              class="mb-2 text-center"
            >
              {{ person.name }}
            </Heading>

            <!-- Designation -->
            <div v-if="person.designation" class="mb-2 text-center">
              <p class="text-primary-600 font-semibold text-sm">
                {{ person.designation }}
              </p>
            </div>

            <!-- Company -->
            <div v-if="person.company" class="mb-3 text-center">
              <p class="text-gray-500 text-sm">
                {{ person.company }}
              </p>
            </div>

            <!-- Description Excerpt -->
            <div v-if="person.short_description" class="mb-4">
              <p class="text-gray-600 text-sm text-center">
                {{ truncateDescription(person.short_description) }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <p class="text-gray-500">No resource persons available at the moment.</p>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { defineProps, computed } from 'vue'
import Container from './Container.vue'
import Heading from './Heading.vue'

const props = defineProps({
  resourcePersons: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    default: 'Resource Persons'
  },
  description: {
    type: String,
    default: 'Meet our expert resource persons who bring years of industry experience and expertise to help you excel in your banking career.'
  }
})

// Sort resource persons by order
const sortedResourcePersons = computed(() => {
  return [...props.resourcePersons].sort((a, b) => {
    const orderA = a.order || 0
    const orderB = b.order || 0
    return orderA - orderB
  })
})

// Calculate dynamic grid columns based on number of items (max 4)
const gridClasses = computed(() => {
  const count = sortedResourcePersons.value.length
  if (count === 0) return 'grid grid-cols-1'
  if (count === 1) return 'grid grid-cols-1'
  if (count === 2) return 'grid grid-cols-1 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
  // 4 or more items
  return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

const truncateDescription = (description) => {
  if (!description) return ''
  const maxLength = 150
  if (description.length <= maxLength) return description
  return description.substring(0, maxLength).trim() + '...'
}
</script>
