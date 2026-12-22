<template>
  <SeoMeta default-title="Libraries" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />

    <!-- Libraries Listing -->
    <section class="py-20 bg-gray-50">
      <Container>
        <div class="text-center mb-12">
          <Heading :level="1" size="3xl" weight="bold" color="dark" class="mb-4">
            Libraries
          </Heading>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Find our library locations across different districts and thanas. Contact us for more information.
          </p>
        </div>

        <!-- Search Bar -->
        <div class="mb-8 max-w-2xl mx-auto">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by name, district, thana, location, or contact..."
              class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-primary-500 focus:border-primary-500 text-sm"
            />
          </div>
        </div>

        <!-- Libraries Table -->
        <div v-if="filteredLibraries.length > 0" class="bg-white rounded-lg shadow-md overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    District
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Thana
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Name
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Location
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Contact
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="library in filteredLibraries" :key="library.id" class="odd:bg-white even:bg-gray-100 hover:bg-gray-100 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ library.district || 'N/A' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ library.thana || 'N/A' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ library.name || 'N/A' }}</div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="text-sm text-gray-900">{{ library.location || 'N/A' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ library.contact || 'N/A' }}</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12 bg-white rounded-lg shadow-md">
          <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
          <p class="text-gray-500 text-lg">
            {{ searchQuery ? 'No libraries found matching your search.' : 'No libraries available at the moment.' }}
          </p>
        </div>
      </Container>
    </section>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'

const page = usePage()
const libraries = computed(() => page.props.libraries || [])


// Search functionality
const searchQuery = ref('')

const filteredLibraries = computed(() => {
  if (!searchQuery.value.trim()) {
    return libraries.value
  }

  const query = searchQuery.value.toLowerCase().trim()
  
  return libraries.value.filter(library => {
    const name = (library.name || '').toLowerCase()
    const district = (library.district || '').toLowerCase()
    const thana = (library.thana || '').toLowerCase()
    const location = (library.location || '').toLowerCase()
    const contact = (library.contact || '').toLowerCase()

    return name.includes(query) ||
           district.includes(query) ||
           thana.includes(query) ||
           location.includes(query) ||
           contact.includes(query)
  })
})
</script>
