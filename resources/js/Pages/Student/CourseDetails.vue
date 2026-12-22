<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />
    
    <!-- Mobile Menu Toggle Button -->
    <button
      @click="toggleSidebar"
      class="fixed top-[60px] left-4 z-50 lg:hidden bg-white p-2 rounded-md shadow-lg text-gray-700 hover:text-primary-600 hover:bg-gray-100 transition-colors"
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
      <div class="flex-1 lg:ml-64 w-full">
        <!-- Course Header -->
        <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-6 sm:py-8">
          <Container>
            <div class="flex items-center gap-2 sm:gap-4 mb-3 sm:mb-4">
              <a href="/student/courses" class="text-sm sm:text-base text-gray-200 hover:text-white">
                ← Back to Courses
              </a>
            </div>
            <Heading :level="1" size="xl" weight="bold" color="white" class="mb-2 sm:text-2xl">
              {{ course.title }}
            </Heading>
            <p class="text-sm sm:text-base text-gray-100">{{ course.description }}</p>
          </Container>
        </section>

        <Container>
          <div class="py-4 sm:py-8">
            <!-- Course Info -->
            <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 mb-4 sm:mb-6">
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-6 mb-4">
                <div>
                  <span class="text-xs sm:text-sm text-gray-600">Status</span>
                  <div>
                    <span
                      :class="[
                        'px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold',
                        course.status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'
                      ]"
                    >
                      {{ course.status === 'completed' ? 'Completed' : 'Active' }}
                    </span>
                  </div>
                </div>
                <div>
                  <span class="text-xs sm:text-sm text-gray-600">Enrolled</span>
                  <div class="text-sm sm:text-base font-semibold">{{ formatDate(course.enrolled_at) }}</div>
                </div>
                <div>
                  <span class="text-xs sm:text-sm text-gray-600">Batch</span>
                  <div class="text-sm sm:text-base font-semibold">{{ course.batch_name }}</div>
                </div>
              </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white rounded-lg shadow-md mb-4 sm:mb-6">
              <div class="border-b border-gray-200 overflow-x-auto">
                <nav class="flex -mb-px min-w-max sm:min-w-0">
                  <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    @click="activeTab = tab.id"
                    :class="[
                      'px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-medium border-b-2 transition-colors whitespace-nowrap',
                      activeTab === tab.id
                        ? 'border-primary-600 text-primary-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    ]"
                  >
                    {{ tab.label }}
                  </button>
                </nav>
              </div>

              <!-- Tab Content -->
              <div class="p-4 sm:p-6">
                <!-- Overview Tab -->
                <div v-if="activeTab === 'overview'">
                  <!-- Purchased Subjects -->
                  <div v-if="purchased_subjects && purchased_subjects.length > 0" class="mb-4 sm:mb-6">
                    <Heading :level="2" size="lg" weight="bold" class="mb-3 sm:mb-4 sm:text-xl">
                      Purchased Subjects
                    </Heading>
                    
                    <!-- Mobile Card View -->
                    <div class="block md:hidden space-y-4">
                      <div
                        v-for="subject in purchased_subjects"
                        :key="subject.id"
                        class="bg-gray-50 rounded-lg p-4 border border-gray-200"
                      >
                        <div class="space-y-3">
                          <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Subject</p>
                            <p class="text-sm font-medium text-gray-900">{{ subject.name }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ subject.description }}</p>
                          </div>
                          <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Book Version</p>
                            <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                              {{ subject.book_version_label }}
                            </span>
                          </div>
                          <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Price Paid</p>
                            <p class="text-sm text-gray-900">${{ subject.price_paid.toFixed(2) }}</p>
                          </div>
                          <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Actions</p>
                            <a
                              v-if="subject.book_material && subject.book_material.file_path"
                              :href="subject.book_material.file_path"
                              target="_blank"
                              class="inline-flex items-center px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-md transition-colors"
                            >
                              Download Book
                            </a>
                            <span v-else class="text-gray-400 text-sm">No book available</span>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden md:block">
                      <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                          <thead class="bg-gray-50">
                            <tr>
                              <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                              <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Version</th>
                              <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price Paid</th>
                              <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                          </thead>
                          <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="subject in purchased_subjects" :key="subject.id">
                              <td class="px-4 lg:px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ subject.name }}</div>
                                <div class="text-sm text-gray-500">{{ subject.description }}</div>
                              </td>
                              <td class="px-4 lg:px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                  {{ subject.book_version_label }}
                                </span>
                              </td>
                              <td class="px-4 lg:px-6 py-4 text-sm text-gray-900">
                                ${{ subject.price_paid.toFixed(2) }}
                              </td>
                              <td class="px-4 lg:px-6 py-4 text-sm">
                                <a
                                  v-if="subject.book_material && subject.book_material.file_path"
                                  :href="subject.book_material.file_path"
                                  target="_blank"
                                  class="text-primary-600 hover:text-primary-700"
                                >
                                  Download Book
                                </a>
                                <span v-else class="text-gray-400">No book available</span>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <!-- Courier Status -->
                  <div v-if="courier_status || courier_slip">
                    <Heading :level="2" size="xl" weight="bold" class="mb-4">
                      Courier Status
                    </Heading>
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm text-gray-600 mb-2">Shipping Status</p>
                        <span
                          :class="[
                            'px-3 py-1 rounded-full text-sm font-semibold',
                            courier_status === 'delivered' ? 'bg-green-100 text-green-800' :
                            courier_status === 'shipped' ? 'bg-blue-100 text-blue-800' :
                            courier_status === 'processing' ? 'bg-purple-100 text-purple-800' :
                            'bg-yellow-100 text-yellow-800'
                          ]"
                        >
                          {{ formatShippingStatus(courier_status) }}
                        </span>
                      </div>
                      <div v-if="courier_slip">
                        <Button
                          variant="outline"
                          @click="viewCourierSlip(courier_slip)"
                        >
                          View Courier Slip
                        </Button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Routines Tab -->
                <div v-if="activeTab === 'routines'">
                  <div v-if="routines && routines.length > 0" class="space-y-8">
                    <!-- Upcoming Classes -->
                    <div>
                      <Heading :level="2" size="lg" weight="bold" class="mb-3 sm:mb-4 sm:text-xl">
                        Upcoming Classes
                      </Heading>

                      <div v-if="displayedUpcomingRoutines.length > 0">
                        <!-- Mobile Card View -->
                        <div class="block md:hidden space-y-4">
                          <div
                            v-for="routine in displayedUpcomingRoutines"
                            :key="routine.id"
                            :class="['rounded-lg shadow-md p-4 border',
                                     routine.status === 'cancelled' ? 'bg-red-50 border-red-200' : 'bg-white border-gray-200']"
                          >
                            <div class="space-y-3">
                              <div v-if="routine.status === 'cancelled'" class="inline-block bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider mb-1">
                                Cancelled
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Day & Date</p>
                                <p class="text-sm font-medium text-gray-900">{{ formatDayAndDate(routine.class_date) }}</p>
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Time</p>
                                <p class="text-sm text-gray-900">
                                  {{ formatTime(routine.start_time) }}
                                  <span v-if="routine.end_time"> - {{ formatTime(routine.end_time) }}</span>
                                </p>
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Subject</p>
                                <p class="text-sm text-gray-900">{{ routine.subject_name }}</p>
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Instructions</p>
                                <p class="text-sm text-gray-900">{{ routine.instructions }}</p>
                              </div>
                              <div v-if="routine.status === 'cancelled'" class="p-2 bg-red-100 text-red-700 rounded text-xs">
                                <strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}
                              </div>
                              <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-gray-200" v-if="routine.status !== 'cancelled'">
                                <a
                                  v-if="routine.class_link"
                                  :href="routine.class_link"
                                  target="_blank"
                                  class="inline-flex items-center justify-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors"
                                >
                                  <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                  </svg>
                                  Join
                                </a>
                                <span v-else class="text-gray-400 text-sm py-2">Class link not available</span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Desktop Table View -->
                        <div class="hidden md:block">
                          <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                              <thead class="bg-gray-50">
                                <tr>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day & Date</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instructions</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class Link</th>
                                </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="routine in displayedUpcomingRoutines" :key="routine.id" :class="[routine.status === 'cancelled' ? 'bg-red-50' : 'hover:bg-gray-50']">
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="flex flex-col">
                                      <div class="text-sm font-medium text-gray-900">{{ formatDayAndDate(routine.class_date) }}</div>
                                      <span v-if="routine.status === 'cancelled'" class="text-[10px] font-bold text-red-600 uppercase mt-0.5">Cancelled</span>
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                      {{ formatTime(routine.start_time) }}
                                      <span v-if="routine.end_time"> - {{ formatTime(routine.end_time) }}</span>
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ routine.subject_name }}</div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <div v-if="routine.status === 'cancelled'" class="text-xs text-red-600 italic">
                                      <strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}
                                    </div>
                                    <div v-else class="text-sm text-gray-900">
                                      {{ routine.instructions }}
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <template v-if="routine.status !== 'cancelled'">
                                      <a
                                        v-if="routine.class_link"
                                        :href="routine.class_link"
                                        target="_blank"
                                        class="inline-flex items-center px-2 py-1.5 lg:px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs lg:text-sm font-medium rounded-md transition-colors"
                                      >
                                        <svg class="w-3 h-3 lg:w-4 lg:h-4 mr-1 lg:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        Join
                                      </a>
                                      <span v-else class="text-gray-400 text-xs lg:text-sm">Not available</span>
                                    </template>
                                    <span v-else class="text-gray-400 text-xs lg:text-sm">Not available</span>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>

                        <div v-if="hasMoreUpcoming" class="mt-4 flex justify-center">
                          <Button variant="outline" size="sm" @click="showAllUpcoming = !showAllUpcoming">
                            {{ showAllUpcoming ? 'Show less' : 'View more' }}
                          </Button>
                        </div>
                      </div>
                      <div v-else class="text-center py-8 bg-white rounded-lg border border-gray-200">
                        <p class="text-gray-500">No upcoming classes.</p>
                      </div>
                    </div>

                    <!-- Completed Classes -->
                    <div>
                      <Heading :level="2" size="lg" weight="bold" class="mb-3 sm:mb-4 sm:text-xl">
                        Completed Classes
                      </Heading>

                      <div v-if="completedRoutines.length > 0">
                        <!-- Mobile Card View -->
                        <div class="block md:hidden space-y-4">
                          <div
                            v-for="routine in completedRoutines"
                            :key="routine.id"
                            :class="['rounded-lg shadow-md p-4 border',
                                     routine.status === 'cancelled' ? 'bg-red-50 border-red-200' : 'bg-white border-gray-200']"
                          >
                            <div class="space-y-3">
                              <div v-if="routine.status === 'cancelled'" class="inline-block bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider mb-1">
                                Cancelled
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Day & Date</p>
                                <p class="text-sm font-medium text-gray-900">{{ formatDayAndDate(routine.class_date) }}</p>
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Time</p>
                                <p class="text-sm text-gray-900">
                                  {{ formatTime(routine.start_time) }}
                                  <span v-if="routine.end_time"> - {{ formatTime(routine.end_time) }}</span>
                                </p>
                              </div>
                              <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Subject</p>
                                <p class="text-sm text-gray-900">{{ routine.subject_name }}</p>
                              </div>
                              <div v-if="routine.status === 'cancelled'" class="p-2 bg-red-100 text-red-700 rounded text-xs">
                                <strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}
                              </div>
                              <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-gray-200" v-if="routine.status !== 'cancelled'">
                                <a
                                  v-if="routine.video_link"
                                  :href="routine.video_link"
                                  target="_blank"
                                  class="inline-flex items-center justify-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors"
                                >
                                  <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                  </svg>
                                  Watch
                                </a>
                                <span v-else class="text-gray-400 text-sm py-2">Video link not available</span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Desktop Table View -->
                        <div class="hidden md:block">
                          <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                              <thead class="bg-gray-50">
                                <tr>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day & Date</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                  <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Video Link</th>
                                </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="routine in completedRoutines" :key="routine.id" :class="[routine.status === 'cancelled' ? 'bg-red-50' : 'hover:bg-gray-50']">
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="flex flex-col">
                                      <div class="text-sm font-medium text-gray-900">{{ formatDayAndDate(routine.class_date) }}</div>
                                      <span v-if="routine.status === 'cancelled'" class="text-[10px] font-bold text-red-600 uppercase mt-0.5">Cancelled</span>
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                      {{ formatTime(routine.start_time) }}
                                      <span v-if="routine.end_time"> - {{ formatTime(routine.end_time) }}</span>
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ routine.subject_name }}</div>
                                    <div v-if="routine.status === 'cancelled'" class="text-xs text-red-600 italic mt-1">
                                      <strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}
                                    </div>
                                  </td>
                                  <td class="px-4 lg:px-6 py-4">
                                    <template v-if="routine.status !== 'cancelled'">
                                      <a
                                        v-if="routine.video_link"
                                        :href="routine.video_link"
                                        target="_blank"
                                        class="inline-flex items-center px-2 py-1.5 lg:px-3 bg-green-600 hover:bg-green-700 text-white text-xs lg:text-sm font-medium rounded-md transition-colors"
                                      >
                                        <svg class="w-3 h-3 lg:w-4 lg:h-4 mr-1 lg:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Watch
                                      </a>
                                      <span v-else class="text-gray-400 text-xs lg:text-sm">Not available</span>
                                    </template>
                                    <span v-else class="text-gray-400 text-xs lg:text-sm">Not available</span>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                      <div v-else class="text-center py-8 bg-white rounded-lg border border-gray-200">
                        <p class="text-gray-500">No completed classes yet.</p>
                      </div>
                    </div>
                  </div>
                  <div v-else class="text-center py-12">
                    <p class="text-gray-500">No class routines available for your purchased subjects.</p>
                  </div>
                </div>

                <!-- Videos Tab -->
                <div v-if="activeTab === 'videos'">
                  <div v-if="videos && videos.length > 0">
                    <Heading :level="2" size="xl" weight="bold" class="mb-4">
                      Class Videos
                    </Heading>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                      <div
                        v-for="video in videos"
                        :key="video.id"
                        class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
                      >
                        <div class="mb-2">
                          <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                            {{ video.subject_name }}
                          </span>
                        </div>
                        <Heading :level="3" size="lg" weight="bold" class="mb-2">
                          {{ video.title }}
                        </Heading>
                        <p class="text-sm text-gray-600 mb-3">{{ video.description }}</p>
                        <a
                          v-if="video.video_url"
                          :href="video.video_url"
                          target="_blank"
                          class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center"
                        >
                          Watch Video →
                        </a>
                      </div>
                    </div>
                  </div>
                  <div v-else class="text-center py-12">
                    <p class="text-gray-500">No videos available for your purchased subjects.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </Container>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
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
  course: Object,
  purchased_subjects: Array,
  subject_materials: Array,
  routines: Array,
  videos: Array,
  courier_status: String,
  courier_slip: String,
})

const activeTab = ref('routines')
const showAllUpcoming = ref(false)
const UPCOMING_PREVIEW_LIMIT = 3

const tabs = [
  { id: 'routines', label: 'Routines' },
  { id: 'videos', label: 'Videos' },
  { id: 'overview', label: 'Overview' },
]

const todayDateString = () => {
  const d = new Date()
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
}

const classDateString = (classDate) => String(classDate || '').slice(0, 10)

const routineDateTimeKey = (routine) => {
  const time = String(routine.start_time || '00:00:00').slice(0, 8)
  return `${classDateString(routine.class_date)} ${time}`
}

const upcomingRoutines = computed(() => {
  if (!props.routines) return []
  const today = todayDateString()

  return [...props.routines]
    .filter((routine) => classDateString(routine.class_date) >= today)
    .sort((a, b) => routineDateTimeKey(a).localeCompare(routineDateTimeKey(b)))
})

const displayedUpcomingRoutines = computed(() => {
  if (showAllUpcoming.value) return upcomingRoutines.value
  return upcomingRoutines.value.slice(0, UPCOMING_PREVIEW_LIMIT)
})

const hasMoreUpcoming = computed(() => upcomingRoutines.value.length > UPCOMING_PREVIEW_LIMIT)

const completedRoutines = computed(() => {
  if (!props.routines) return []
  const today = todayDateString()

  return [...props.routines]
    .filter((routine) => classDateString(routine.class_date) < today)
    .sort((a, b) => routineDateTimeKey(b).localeCompare(routineDateTimeKey(a)))
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' })
}

const formatDayAndDate = (dateString) => {
  const date = new Date(dateString)
  const day = date.toLocaleDateString('en-US', { weekday: 'short' })
  const dateStr = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  return `${day}, ${dateStr}`
}

const formatTime = (timeString) => {
  if (!timeString) return ''
  const time = timeString.split(':')
  const hours = parseInt(time[0])
  const minutes = time[1]
  const ampm = hours >= 12 ? 'PM' : 'AM'
  const displayHours = hours % 12 || 12
  return `${displayHours}:${minutes} ${ampm}`
}

const viewCourierSlip = (url) => {
  if (url) {
    window.open(url, '_blank')
  }
}

const formatShippingStatus = (status) => {
  if (!status) return 'Pending'
  const statusMap = {
    'pending': 'Pending',
    'processing': 'Processing',
    'shipped': 'Shipped',
    'delivered': 'Delivered',
    'cancelled': 'Cancelled'
  }
  return statusMap[status] || status.charAt(0).toUpperCase() + status.slice(1)
}
</script>
