<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />
    
    <!-- Mobile Menu Toggle Button -->
    <button
      @click="toggleSidebar"
      class="fixed bottom-6 right-6 z-50 lg:hidden bg-primary-600 text-white p-3 rounded-full shadow-2xl hover:bg-primary-700 transition-all active:scale-95"
      aria-label="Toggle menu"
    >
      <svg v-if="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
      <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
    
    <div class="flex">
      <!-- Sidebar -->
      <StudentSidebar ref="sidebarRef" />
      
      <!-- Main Content -->
      <div class="flex-1 lg:ml-64 w-full min-w-0">
        <!-- Page Header -->
        <section class="bg-white border-b border-gray-200 py-6 sm:py-8 mb-4 sm:mb-6">
          <Container>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
              <div>
                <Heading :level="1" size="lg" weight="bold" color="dark-950" class="mb-1">
                  My Courses
                </Heading>
                <p class="text-xs sm:text-sm text-gray-500">Manage your learning journey</p>
              </div>
              <div class="flex items-center space-x-2 mt-2 sm:mt-0">
                <span class="text-xs bg-primary-50 text-primary-700 px-2.5 py-1 rounded-full font-medium">
                  {{ courses.length }} Enrolled
                </span>
              </div>
            </div>
          </Container>
        </section>

        <!-- Courses Content -->
        <section class="pb-20 sm:pb-8">
          <Container>
            <div v-if="courses.length === 0" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 sm:p-12 text-center">
              <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
              </div>
              <p class="text-gray-900 font-semibold text-base sm:text-lg mb-1">No courses found</p>
              <p class="text-gray-500 text-sm mb-6">You haven't enrolled in any courses yet.</p>
              <a href="/courses">
                <Button variant="primary" size="sm">Browse Courses</Button>
              </a>
            </div>
            
            <div v-else>
              <!-- Mobile Card View (Minimalist) -->
              <div class="block md:hidden space-y-3">
                <div
                  v-for="course in courses"
                  :key="course.id"
                  class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden active:bg-gray-50 transition-colors"
                  @click="viewCourse(course.id)"
                >
                  <div class="p-4 flex items-center space-x-4">
                    <div class="relative flex-shrink-0">
                      <img
                        :src="course.image"
                        :alt="course.title"
                        class="w-14 h-14 rounded-lg object-cover bg-gray-100"
                      />
                      <div class="absolute -top-1 -right-1 w-3 h-3 rounded-full border-2 border-white" :class="course.status === 'completed' ? 'bg-green-500' : 'bg-primary-500'"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-sm font-bold text-gray-900 truncate mb-0.5">{{ course.title }}</h3>
                      <p class="text-[10px] text-gray-500 uppercase tracking-wider font-medium">{{ course.batch_name }}</p>
                    </div>
                    <div class="flex-shrink-0">
                      <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </div>
                  </div>
                  
                  <!-- Progress Bar Mini -->
                  <div class="px-4 pb-4">
                    <div class="flex items-center justify-between mb-1">
                      <p class="text-[10px] text-gray-400 font-medium">Progress</p>
                      <span class="text-[10px] font-bold text-gray-700">{{ course.progress }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                      <div
                        class="bg-primary-600 h-full rounded-full transition-all duration-500"
                        :style="{ width: course.progress + '%' }"
                      ></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Desktop Table View -->
              <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-100">
                  <thead class="bg-gray-50/50">
                    <tr>
                      <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Course Information
                      </th>
                      <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Batch
                      </th>
                      <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Enrolled
                      </th>
                      <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Progress
                      </th>
                      <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Status
                      </th>
                      <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        Actions
                      </th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-50">
                    <tr v-for="course in courses" :key="course.id" class="hover:bg-gray-50/50 transition-colors group">
                      <td class="px-6 py-4">
                        <div class="flex items-center">
                          <img
                            :src="course.image"
                            :alt="course.title"
                            class="w-10 h-10 lg:w-12 lg:h-12 rounded-lg object-cover mr-4 ring-1 ring-gray-100 flex-shrink-0"
                          />
                          <div class="min-w-0">
                            <div class="text-sm font-bold text-gray-900">{{ course.title }}</div>
                          </div>
                        </div>
                      </td>
                      <td class="px-6 py-4">
                        <div class="text-xs text-gray-600 font-medium">{{ course.batch_name }}</div>
                      </td>
                      <td class="px-6 py-4">
                        <div class="text-xs text-gray-600">{{ formatDate(course.enrolled_at) }}</div>
                      </td>
                      <td class="px-6 py-4">
                        <div class="flex items-center">
                          <div class="w-24 bg-gray-100 rounded-full h-1.5 mr-3 overflow-hidden">
                            <div
                              class="bg-primary-600 h-full rounded-full transition-all group-hover:bg-primary-500"
                              :style="{ width: course.progress + '%' }"
                            ></div>
                          </div>
                          <span class="text-xs font-bold text-gray-700">{{ course.progress }}%</span>
                        </div>
                      </td>
                      <td class="px-6 py-4">
                        <span
                          :class="[
                            'inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider',
                            course.status === 'completed' ? 'bg-green-50 text-green-700' : 'bg-primary-50 text-primary-700'
                          ]"
                        >
                          {{ course.status === 'completed' ? 'Completed' : 'Active' }}
                        </span>
                      </td>
                      <td class="px-6 py-4 text-right">
                        <Button
                          variant="outline"
                          size="sm"
                          class="opacity-0 group-hover:opacity-100 transition-opacity"
                          @click="viewCourse(course.id)"
                        >
                          View
                        </Button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </Container>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { defineProps, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Header from '../../Components/Header.vue'
import StudentSidebar from '../../Components/StudentSidebar.vue'

const sidebarRef = ref(null)
const sidebarOpen = ref(false)

const toggleSidebar = () => {
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
    sidebarOpen.value = !sidebarOpen.value
  }
}

const props = defineProps({
  courses: Array,
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

const viewCourse = (enrollmentId) => {
  router.visit(`/student/courses/${enrollmentId}`)
}
</script>
