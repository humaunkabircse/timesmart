<template>
  <SeoMeta default-title="Academic Routine" />
  
  <div class="min-h-screen bg-slate-50">
    <!-- Header -->
    <Header />

    <!-- Routines Listing -->
    <section class="py-16 md:py-24">
      <Container>
        <div class="text-center mb-16 px-4">
          <span class="inline-block px-4 py-1.5 mb-4 text-sm font-semibold tracking-wider text-primary-600 uppercase bg-primary-50 rounded-full">
            Schedule
          </span>
          <Heading :level="1" size="4xl" weight="extra-bold" color="dark" class="mb-6 tracking-tight">
            Academic Routine
          </Heading>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
            Stay updated with your weekly JAIBB and AIBB banking diploma coaching class schedules and subjects for all active batches.
          </p>
        </div>

        <!-- Routines Tables -->
        <div v-if="courseRoutines.length > 0" class="space-y-20">
          <div v-for="course in courseRoutines" :key="course.id" class="animate-fade-in space-y-6">

            <!-- Course header (when only date-based routines exist) -->
            <div v-if="!course.settings || course.settings.length === 0"
                 class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
              <div class="p-8 bg-gradient-to-r from-gray-50/50 to-white">
                <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ course.title }}</h2>
                <div class="flex items-center text-primary-600 font-medium">
                  <span class="text-sm">Batch: {{ course.batch_name }}</span>
                </div>
              </div>
            </div>

            <!-- ── Weekly Schedule Card ── -->
            <div v-if="course.settings && course.settings.length > 0"
                 class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
              <div class="p-8 border-b border-gray-100 bg-gradient-to-r from-gray-50/50 to-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                  <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ course.title }}</h2>
                    <div class="flex items-center text-primary-600 font-medium">
                      <span class="text-sm">Batch: {{ course.batch_name }}</span>
                    </div>
                  </div>
                  <div class="hidden md:block">
                    <span class="px-3 py-1 bg-primary-50 text-primary-700 rounded-full text-xs font-bold uppercase tracking-wider">Weekly Schedule</span>
                  </div>
                </div>
              </div>

              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">SL</th>
                      <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Subject Name</th>
                      <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Week Days</th>
                      <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Time</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="(setting, index) in course.settings" :key="setting.id" class="hover:bg-primary-50/30 transition-colors">
                      <td class="px-6 py-5 whitespace-nowrap text-sm font-medium text-gray-400">{{ index + 1 }}</td>
                      <td class="px-6 py-5 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">{{ setting.subject }}</div>
                      </td>
                      <td class="px-6 py-5">
                        <div class="flex flex-wrap gap-1.5">
                          <span v-for="day in setting.days_array" :key="day" class="inline-block px-2.5 py-1 bg-gray-100 text-gray-600 rounded-md text-[11px] font-bold uppercase tracking-tight">
                            {{ day }}
                          </span>
                        </div>
                      </td>
                      <td class="px-6 py-5 whitespace-nowrap">
                        <div class="inline-flex items-center text-sm font-medium text-gray-700 bg-blue-50 px-3 py-1 rounded-lg">
                          <svg class="w-3.5 h-3.5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          {{ setting.time }}
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- ── Cancelled Classes (next 7 days) ── -->
            <div v-if="course.cancelledClasses && course.cancelledClasses.length > 0"
                 class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
              <div class="px-6 py-4 border-b border-red-100 bg-red-50/60 flex items-center gap-3">
                <!-- icon -->
                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                  <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </span>
                <div>
                  <h3 class="text-base font-bold text-red-700">Cancelled Classes</h3>
                  <p class="text-xs text-red-400 mt-0.5">Within the next 7 days</p>
                </div>
              </div>
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-red-50">
                  <thead class="bg-red-50/40">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-bold text-red-400 uppercase tracking-wider">Date</th>
                      <th class="px-6 py-3 text-left text-xs font-bold text-red-400 uppercase tracking-wider">Subject</th>
                      <th class="px-6 py-3 text-left text-xs font-bold text-red-400 uppercase tracking-wider">Time</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-red-50">
                    <tr v-for="(cls, i) in course.cancelledClasses" :key="i"
                        class="hover:bg-red-50/30 transition-colors">
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ cls.date }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ cls.subject }}</td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <div class="inline-flex items-center text-sm font-medium text-red-600 bg-red-50 px-3 py-1 rounded-lg">
                          <svg class="w-3.5 h-3.5 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          {{ cls.time }}
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- ── Special Classes (next 7 days) ── -->
            <div v-if="course.specialClasses && course.specialClasses.length > 0"
                 class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
              <div class="px-6 py-4 border-b border-emerald-100 bg-emerald-50/60 flex items-center gap-3">
                <!-- icon -->
                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                  <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4" />
                  </svg>
                </span>
                <div>
                  <h3 class="text-base font-bold text-emerald-700">Special Classes</h3>
                  <p class="text-xs text-emerald-400 mt-0.5">Extra classes added within the next 7 days</p>
                </div>
              </div>
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-emerald-50">
                  <thead class="bg-emerald-50/40">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-bold text-emerald-500 uppercase tracking-wider">Date</th>
                      <th class="px-6 py-3 text-left text-xs font-bold text-emerald-500 uppercase tracking-wider">Subject</th>
                      <th class="px-6 py-3 text-left text-xs font-bold text-emerald-500 uppercase tracking-wider">Time</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-emerald-50">
                    <tr v-for="(cls, i) in course.specialClasses" :key="i"
                        class="hover:bg-emerald-50/30 transition-colors">
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ cls.date }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ cls.subject }}</td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <div class="inline-flex items-center text-sm font-medium text-emerald-700 bg-emerald-50 px-3 py-1 rounded-lg">
                          <svg class="w-3.5 h-3.5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          {{ cls.time }}
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-100 max-w-2xl mx-auto px-6">
          <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-2">
            No schedules available
          </Heading>
          <p class="text-gray-500">
            Check back later for updated academic routines.
          </p>
        </div>
      </Container>
    </section>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'

const props = defineProps({
  courseRoutines: Array
})

const page = usePage()
</script>

<style scoped>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
  animation: fade-in 0.6s ease-out forwards;
}
</style>
