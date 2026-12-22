<template>
  <SeoMeta default-title="All Courses" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            All Courses
          </Heading>
          <p class="text-xl text-gray-100 max-w-3xl mx-auto">
            Explore our comprehensive collection of banking courses designed to advance your career
          </p>
        </div>
      </Container>
    </section>

    <!-- Filters Section -->
    <section class="py-8 bg-gray-50 border-b">
      <Container>
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
          <div class="flex flex-wrap gap-2">
            <button
              v-for="tag in tags"
              :key="tag"
              @click="selectedTag = selectedTag === tag ? null : tag"
              :class="[
                'px-4 py-2 rounded-lg font-medium transition-colors',
                selectedTag === tag
                  ? 'bg-primary-500 text-white'
                  : 'bg-white text-gray-700 hover:bg-gray-100'
              ]"
            >
              {{ tag }}
            </button>
          </div>
          <div class="flex items-center gap-4">
            <select
              v-model="sortBy"
              class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            >
              <option value="order">Default Order</option>
              <option value="popular">Most Popular</option>
              <option value="price-low">Price: Low to High</option>
              <option value="price-high">Price: High to Low</option>
              <option value="duration">Duration</option>
            </select>
          </div>
        </div>
      </Container>
    </section>

    <!-- Courses Grid -->
    <section class="py-16 bg-gray-50">
      <Container>
        <div v-if="filteredCourses.length === 0" class="text-center py-16">
          <p class="text-gray-600 text-lg">No courses found matching your criteria.</p>
        </div>
        <div v-else :class="gridClasses" class="gap-4 md:gap-8">
          <div
            v-for="course in filteredCourses"
            :key="course.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
          >
            <!-- Course Image -->
            <div
              class="relative aspect-[4/3] overflow-hidden bg-gray-100 cursor-pointer group"
              @click="viewCourseDetails(course.id)"
            >
              <img
                :src="course.image || 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'"
                :alt="course.title"
                class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
                @error="$event.target.src = 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'"
              />
              <!-- Available Badge
              <div
                v-if="course.is_active !== false"
                class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 flex items-center gap-1 border-2 border-white"
              >
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>Available</span>
              </div>
              -->
            </div>
            <div class="p-3 sm:p-6">
              <Heading
                :level="3"
                size="xl"
                weight="bold"
                color="dark"
                class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2 cursor-pointer hover:text-primary-500 transition-colors duration-200"
                @click="viewCourseDetails(course.id)"
              >
                {{ course.title }}
              </Heading>
              <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                {{ course.shortDescription }}
              </p>

              <!-- Course Meta -->
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center text-gray-500 text-sm">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  {{ course.duration }}
                </div>
                <div class="flex items-center text-gray-500 text-sm">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                  </svg>
                  {{ course.students }} Students
                </div>
              </div>

              <!-- Price -->
              <div v-if="course.show_price !== false" class="mb-6">
                <span class="text-3xl font-bold text-primary-500">
                  <template v-if="course.minPrice === 0 && course.maxPrice === 0">
                    Free
                  </template>
                  <template v-else-if="course.minPrice === course.maxPrice">
                    ৳{{ formatPrice(course.minPrice) }}
                  </template>
                  <template v-else>
                    ৳{{ formatPrice(course.minPrice) }} - ৳{{ formatPrice(course.maxPrice) }}
                  </template>
                </span>
                <span v-if="course.originalPrice" class="text-lg text-gray-400 line-through ml-2">
                  {{ course.originalPrice }}
                </span>
              </div>

              <!-- Action Button -->
              <div>
                <Button
                  variant="primary"
                  size="md"
                  class="w-full"
                  @click="viewCourseDetails(course.id)"
                >
                  {{ course.button_text || 'Enroll Now' }}
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'
import { trackViewItemList, trackSelectItem } from '../analytics'

// Get courses from Inertia props
const page = usePage()
const coursesData = computed(() => page.props.courses || [])


// Get unique tags from courses
const tags = computed(() => {
  const uniqueTags = new Set(['All'])
  coursesData.value.forEach(course => {
    if (course.tag) {
      uniqueTags.add(course.tag)
    }
  })
  return Array.from(uniqueTags)
})

const selectedTag = ref(null)
const sortBy = ref('order')

const filteredCourses = computed(() => {
  let filtered = [...coursesData.value]

  // Filter by tag
  if (selectedTag.value && selectedTag.value !== 'All') {
    filtered = filtered.filter(course => course.tag === selectedTag.value)
  }

  // Sort courses
  if (sortBy.value === 'order') {
    filtered.sort((a, b) => (a.order ?? 0) - (b.order ?? 0))
  } else if (sortBy.value === 'price-low') {
    filtered.sort((a, b) => {
      const priceA = parseFloat(a.minPrice) || 0
      const priceB = parseFloat(b.minPrice) || 0
      return priceA - priceB
    })
  } else if (sortBy.value === 'price-high') {
    filtered.sort((a, b) => {
      const priceA = parseFloat(a.minPrice) || 0
      const priceB = parseFloat(b.minPrice) || 0
      return priceB - priceA
    })
  } else if (sortBy.value === 'popular') {
    filtered.sort((a, b) => {
      const studentsA = parseInt(a.students.replace(/[^0-9]/g, '')) || 0
      const studentsB = parseInt(b.students.replace(/[^0-9]/g, '')) || 0
      return studentsB - studentsA
    })
  } else if (sortBy.value === 'duration') {
    // Sort by duration - could be improved with proper parsing
    filtered.sort((a, b) => {
      return (a.duration || '').localeCompare(b.duration || '')
    })
  }

  return filtered
})

const viewCourseDetails = (courseId) => {
  const course = coursesData.value.find((item) => item.id === courseId)
  if (course) {
    trackSelectItem({
      itemListId: 'courses',
      itemListName: 'All Courses',
      items: [{
        item_id: course.id,
        item_name: course.title,
        item_category: 'course',
        price: course.minPrice ?? course.price ?? 0,
        quantity: 1,
      }],
    })
  }
  router.visit(`/courses/${courseId}`)
}

// Two columns on mobile; expand on larger screens
const gridClasses = computed(() => {
  const count = filteredCourses.value.length
  if (count <= 1) return 'grid grid-cols-1 max-w-md mx-auto'
  if (count === 2) return 'grid grid-cols-2 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3'
  return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

// Format price with thousand separators
const formatPrice = (price) => {
  if (!price || price === 0) return '0'
  return price.toLocaleString('en-BD')
}

const pushCourseListView = () => {
  trackViewItemList({
    itemListId: 'courses',
    itemListName: 'All Courses',
    items: filteredCourses.value.map((course) => ({
      item_id: course.id,
      item_name: course.title,
      item_category: 'course',
      price: course.minPrice ?? course.price ?? 0,
      quantity: 1,
    })),
  })
}

onMounted(() => {
  pushCourseListView()
})

// Re-report the visible list when filters/sorting change (debounced)
let listViewTimer = null
watch([selectedTag, sortBy], () => {
  clearTimeout(listViewTimer)
  listViewTimer = setTimeout(pushCourseListView, 300)
})

onBeforeUnmount(() => clearTimeout(listViewTimer))
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

