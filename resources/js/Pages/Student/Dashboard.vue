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
      <!-- Success Message -->
      <div v-if="$page.props.flash?.success" class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 m-2 sm:m-4 rounded">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium">{{ $page.props.flash.success }}</p>
          </div>
        </div>
      </div>
      
      <!-- Student Portal Header -->
      <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-6 sm:py-8">
        <Container>
          <div>
            <Heading :level="1" size="xl" weight="bold" color="white" class="mb-2 sm:text-2xl">
              Dashboard
            </Heading>
            <p class="text-sm sm:text-base text-gray-100">Welcome back! Here's your lifetime learning overview</p>
          </div>
        </Container>
      </section>

      <!-- Today's Class Section (Focused) -->
      <section v-if="todays_classes && todays_classes.length > 0" class="py-4 sm:py-8 bg-blue-50/50 border-b border-blue-100">
        <Container>
          <div class="flex items-center gap-3 mb-4 sm:mb-6">
            <div class="p-2 bg-blue-100 rounded-lg">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <Heading :level="2" size="lg" weight="bold" class="text-blue-900 sm:text-xl">
                Today's Classes
              </Heading>
              <p class="text-sm text-blue-600 font-medium">Happening today, don't miss out!</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            <div
              v-for="routine in todays_classes"
              :key="routine.id"
              :class="[
                'rounded-xl shadow-md border-l-4 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1',
                routine.status === 'cancelled'
                  ? 'bg-red-50 border-red-500'
                  : routine.is_special
                    ? 'bg-amber-50 border-amber-500'
                    : 'bg-white border-blue-500'
              ]"
            >
              <div class="p-5 sm:p-6">
                <div class="flex justify-between items-start mb-4">
                  <div
                    v-if="routine.status === 'cancelled'"
                    class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                  >
                    Cancelled
                  </div>
                  <div
                    v-else-if="routine.is_special"
                    class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                  >
                    Special Class
                  </div>
                  <div
                    v-else
                    class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                  >
                    Today
                  </div>
                  <div class="text-right">
                    <p class="text-lg font-bold text-gray-900">{{ formatTime(routine.start_time) }}</p>
                    <p v-if="routine.end_time" class="text-xs text-gray-500">{{ formatTime(routine.end_time) }}</p>
                  </div>
                </div>

                <div class="mb-5">
                  <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2">{{ routine.subject_name }}</h3>
                  <p
                    v-if="routine.instructions && routine.instructions !== 'TBA'"
                    class="text-sm text-gray-600 flex items-center gap-2"
                  >
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    {{ routine.instructions }}
                  </p>
                </div>

                <!-- Cancellation Reason -->
                <div v-if="routine.status === 'cancelled'" class="mb-4 p-3 bg-red-100 text-red-700 rounded-md border border-red-200 text-sm">
                  <div class="flex items-start">
                    <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span><strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}</span>
                  </div>
                </div>

                <div class="flex flex-col gap-3">
                  <a
                    v-if="routine.class_link"
                    :href="routine.class_link"
                    target="_blank"
                    :class="[
                      'flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-semibold rounded-lg transition-colors group',
                      routine.is_special ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700'
                    ]"
                  >
                    <span>Join Live Class</span>
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                  </a>
                  <a
                    v-if="routine.video_link"
                    :href="routine.video_link"
                    target="_blank"
                    class="flex items-center justify-center w-full px-4 py-2.5 bg-white border border-gray-200 hover:border-green-500 hover:text-green-600 text-gray-700 text-sm font-semibold rounded-lg transition-all"
                  >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Watch Recording
                  </a>
                </div>
              </div>
            </div>
          </div>
        </Container>
      </section>

      <!-- Weekly Class Schedule Section -->
      <section v-if="routine_settings && routine_settings.length > 0" class="py-4 sm:py-8 bg-gray-50/50">
        <Container>
          <div class="flex items-center gap-3 mb-4 sm:mb-6">
            <div class="p-2 bg-primary-100 rounded-lg">
              <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <Heading :level="2" size="lg" weight="bold" class="sm:text-xl">
                Weekly Class Schedule
              </Heading>
              <p class="text-sm text-gray-600">Your regular weekly class timings</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            <div
              v-for="setting in routine_settings"
              :key="setting.id"
              class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300"
            >
              <div class="p-5">
                <div class="flex justify-between items-start mb-3">
                  <h3 class="font-bold text-gray-900 group-hover:text-primary-600 transition-colors">{{ setting.subject_name }}</h3>
                  <div class="text-primary-600 bg-primary-50 px-2 py-1 rounded text-xs font-bold">
                    {{ setting.start_time }}
                  </div>
                </div>
                <div class="flex flex-wrap gap-1 mb-3">
                  <span 
                    v-for="day in setting.days" 
                    :key="day"
                    class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-medium rounded capitalize"
                  >
                    {{ day }}
                  </span>
                </div>
                <div class="flex items-center text-xs text-gray-500 gap-1.5">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <span class="line-clamp-1">{{ setting.instructions || 'Regular weekly class session' }}</span>
                </div>
              </div>
            </div>
          </div>
        </Container>
      </section>

      <!-- Upcoming Class Routines Section -->
      <section v-if="upcoming_classes && upcoming_classes.length > 0" class="py-4 sm:py-8">
        <Container>
          <Heading :level="2" size="lg" weight="bold" class="mb-4 sm:mb-6 sm:text-xl">
            Upcoming Class Routines
          </Heading>
          
          <!-- Mobile Card View -->
          <div class="block md:hidden space-y-4">
            <div
              v-for="routine in sortedUpcomingClasses"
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
                <!-- Cancellation Reason (Mobile) -->
                <div v-if="routine.status === 'cancelled'" class="p-2 bg-red-100 text-red-700 rounded text-xs">
                  <strong>Reason:</strong> {{ routine.cancellation_reason || 'Administrative decision.' }}
                </div>
                <div class="flex flex-col gap-2 pt-2 border-t border-gray-200" v-if="routine.status !== 'cancelled'">
                  <a
                    v-if="routine.class_link"
                    :href="routine.class_link"
                    target="_blank"
                    class="inline-flex items-center justify-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors"
                  >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    Join Class
                  </a>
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
                    Watch Video
                  </a>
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
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Video Link</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="routine in sortedUpcomingClasses" :key="routine.id" :class="[routine.status === 'cancelled' ? 'bg-red-50' : 'hover:bg-gray-50']">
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
                      <div v-else class="text-sm text-gray-900">{{ routine.instructions }}</div>
                    </td>
                    <td class="px-4 lg:px-6 py-4">
                      <a
                        v-if="routine.class_link"
                        :href="routine.class_link"
                        target="_blank"
                        class="inline-flex items-center px-2 py-1.5 lg:px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs lg:text-sm font-medium rounded-md transition-colors"
                      >
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Join
                      </a>
                      <span v-else class="text-gray-400 text-sm">N/A</span>
                    </td>
                    <td class="px-4 lg:px-6 py-4">
                      <a
                        v-if="routine.video_link"
                        :href="routine.video_link"
                        target="_blank"
                        class="inline-flex items-center px-2 py-1.5 lg:px-3 bg-green-600 hover:bg-green-700 text-white text-xs lg:text-sm font-medium rounded-md transition-colors"
                      >
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Watch
                      </a>
                      <span v-else class="text-gray-400 text-sm">N/A</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </Container>
      </section>



      <!-- Purchased Handnotes Section -->
      <section v-if="purchased_handnotes && purchased_handnotes.length > 0" class="py-4 sm:py-8">
        <Container>
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 sm:mb-6 gap-2 sm:gap-0">
            <Heading :level="2" size="lg" weight="bold" class="sm:text-xl">
              Recent Handnotes
            </Heading>
            <a
              href="/student/handnotes"
              class="text-sm sm:text-base text-primary-600 hover:text-primary-700 font-medium"
            >
              View All →
            </a>
          </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
          <div
            v-for="handnote in purchased_handnotes"
            :key="handnote.purchase_id + '_' + handnote.book_id + '_' + handnote.book_version"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
          >
            <div class="p-6">
              <div class="flex items-center justify-between mb-4">
                <div class="flex-1">
                  <Heading :level="3" size="lg" weight="bold" class="mb-1">
                    {{ handnote.handnote_title }}
                  </Heading>
                  <p class="text-sm text-gray-600">{{ handnote.book_name }}</p>
                  <p class="text-xs text-gray-500 mt-1">
                    {{ handnote.book_version.charAt(0).toUpperCase() + handnote.book_version.slice(1) }} Version
                  </p>
                  <span
                    v-if="handnote.book_type === 'print_copy'"
                    class="inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800"
                  >
                    Print Copy
                  </span>
                  <span
                    v-else
                    class="inline-block mt-2 px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800"
                  >
                    Soft Copy
                  </span>
                </div>
                <div class="w-12 h-12 rounded-full flex items-center justify-center bg-primary-100 ml-4">
                  <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                  </svg>
                </div>
              </div>
              
              <!-- Print Copy: Show shipping status -->
              <div v-if="handnote.book_type === 'print_copy'" class="mb-4">
                <div class="border rounded-lg p-4 bg-gray-50">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">Shipping Status:</span>
                    <span
                      :class="[
                        'px-3 py-1 rounded-full text-xs font-semibold',
                        handnote.shipping_status === 'delivered' ? 'bg-green-100 text-green-800' :
                        handnote.shipping_status === 'shipped' ? 'bg-blue-100 text-blue-800' :
                        handnote.shipping_status === 'processing' ? 'bg-purple-100 text-purple-800' :
                        handnote.shipping_status === 'cancelled' ? 'bg-red-100 text-red-800' :
                        'bg-yellow-100 text-yellow-800'
                      ]"
                    >
                      {{ formatShippingStatus(handnote.shipping_status) }}
                    </span>
                  </div>
                  <p v-if="handnote.quantity > 1" class="text-xs text-gray-600 mt-1">
                    Quantity: {{ handnote.quantity }}
                  </p>
                </div>
              </div>
              
              <!-- Soft Copy: Show PDF icon -->
              <div v-else class="mb-4 border rounded-lg p-8 text-center bg-gray-50">
                <svg class="w-16 h-16 mx-auto text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm text-gray-600">PDF Document</p>
              </div>
              
              <div class="flex items-center text-sm text-gray-500 mb-4">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Purchased: {{ formatDate(handnote.purchased_at) }}
              </div>

              <div
                v-if="handnote.book_type === 'soft_copy' && handnote.purchase_instruction"
                class="mb-4 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900"
              >
                <span class="font-semibold">Instructions:</span>
                {{ handnote.purchase_instruction }}
              </div>
              
              <div class="flex gap-2">
                <Button
                  v-if="handnote.book_type === 'soft_copy'"
                  variant="primary"
                  class="flex-1"
                  @click="viewHandnote(handnote.purchase_id, handnote.book_id)"
                >
                  <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  View PDF
                </Button>
                <Button
                  v-if="handnote.book_type === 'soft_copy' && handnote.is_downloadable"
                  variant="outline"
                  @click="downloadHandnote(handnote.purchase_id, handnote.book_id)"
                >
                  <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                  </svg>
                  Download PDF
                </Button>
                <Button
                  v-if="handnote.book_type !== 'soft_copy'"
                  variant="outline"
                  class="flex-1"
                  @click="viewHandnoteDetails(handnote.purchase_id)"
                >
                  View Details
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

      <!-- Courier Slips Section -->
      <section v-if="courier_slips && courier_slips.length > 0" class="py-4 sm:py-8">
        <Container>
          <div class="flex items-center justify-between mb-4 sm:mb-6">
            <Heading :level="2" size="lg" weight="bold" class="sm:text-xl">
              Courier Slips
            </Heading>
          </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
          <div
            v-for="slip in courier_slips"
            :key="slip.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
          >
            <div class="p-6">
              <div class="flex items-center justify-between mb-4">
                <div>
                  <Heading :level="3" size="lg" weight="bold" class="mb-1">
                    {{ slip.course_title }}
                  </Heading>
                  <p class="text-sm text-gray-600">{{ slip.batch_name }}</p>
                </div>
                <div class="w-12 h-12 rounded-full flex items-center justify-center bg-primary-100">
                  <svg v-if="slip.is_pdf" class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                  </svg>
                  <svg v-else class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                </div>
              </div>
              
              <div v-if="slip.is_image" class="mb-4 border rounded-lg overflow-hidden">
                <img
                  :src="slip.courier_slip_url"
                  :alt="slip.courier_slip_filename"
                  class="w-full h-48 object-cover cursor-pointer"
                  @click="viewCourierSlip(slip.courier_slip_url)"
                />
              </div>
              
              <div v-else-if="slip.is_pdf" class="mb-4 border rounded-lg p-8 text-center bg-gray-50">
                <svg class="w-16 h-16 mx-auto text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm text-gray-600">PDF Document</p>
              </div>
              
              <div class="flex gap-2">
                <Button
                  variant="primary"
                  class="flex-1"
                  @click="viewCourierSlip(slip.courier_slip_url)"
                >
                  <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  View
                </Button>
                <Button
                  variant="outline"
                  class="flex-1"
                  @click="downloadCourierSlip(slip.courier_slip_url, slip.courier_slip_filename)"
                >
                  <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                  </svg>
                  Download
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
      </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { defineProps, ref, computed } from 'vue'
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
  upcoming_classes: Array,
  todays_classes: Array,
  courier_slips: Array,
  purchased_handnotes: Array,
  routine_settings: Array,
})

// Sort upcoming classes by date and time
const sortedUpcomingClasses = computed(() => {
  if (!props.upcoming_classes) return []
  
  return [...props.upcoming_classes].sort((a, b) => {
    const dateA = new Date(a.class_date + ' ' + a.start_time)
    const dateB = new Date(b.class_date + ' ' + b.start_time)
    return dateA - dateB
  })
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

const viewCourse = (enrollmentId) => {
  router.visit(`/student/courses/${enrollmentId}`)
}

const joinClass = (meetingLink) => {
  if (meetingLink) {
    window.open(meetingLink, '_blank')
  }
}

const viewCourierSlip = (url) => {
  window.open(url, '_blank')
}

const downloadCourierSlip = (url, filename) => {
  const link = document.createElement('a')
  link.href = url
  link.download = filename
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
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

const viewHandnote = (purchaseId, itemId) => {
  const url = `/student/billing/handnote/${purchaseId}/view?item_id=${itemId}`
  window.open(url, '_blank')
}

const downloadHandnote = (purchaseId, itemId) => {
  window.location.href = `/student/billing/handnote/${purchaseId}/download-pdf?item_id=${itemId}`
}

const viewHandnoteDetails = (purchaseId) => {
  router.visit(`/student/billing/handnote/${purchaseId}`)
}
</script>

