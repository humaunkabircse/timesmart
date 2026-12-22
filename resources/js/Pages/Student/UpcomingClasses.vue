<template>
  <div class="min-h-screen bg-gray-50">
    <Header />
    
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-12">
      <Container>
        <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-2">
          Upcoming Classes
        </Heading>
        <p class="text-gray-100">View your scheduled classes and join live sessions</p>
      </Container>
    </section>

    <!-- Classes List -->
    <section class="py-12">
      <Container>
        <div v-if="upcoming_classes.length === 0" class="text-center py-16">
          <p class="text-gray-600 text-lg">No upcoming classes scheduled.</p>
        </div>
        <div v-else class="space-y-6">
          <div
            v-for="classItem in upcoming_classes"
            :key="classItem.id"
            :class="['rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow', classItem.status === 'cancelled' ? 'bg-red-50 border border-red-200' : 'bg-white']"
          >
            <div class="md:flex">
              <div class="md:w-1/4">
                <img
                  :src="classItem.course_image"
                  :alt="classItem.course_title"
                  class="w-full h-48 md:h-full object-cover"
                />
              </div>
              <div class="md:w-3/4 p-6">
                <div class="mb-2">
                  <span class="text-sm text-primary-600 font-semibold">{{ classItem.course_title }}</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                  <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ formatDate(classItem.class_date) }}
                  </div>
                  <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ classItem.start_time }}<span v-if="classItem.end_time"> - {{ classItem.end_time }}</span>
                  </div>
                  <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ classItem.instructions }}{{ classItem.instructor_title ? ' - ' + classItem.instructor_title : '' }}
                  </div>
                  <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span 
                      :class="[
                        'px-2 py-1 rounded text-xs font-semibold uppercase',
                        classItem.status === 'cancelled' ? 'bg-red-100 text-red-800' :
                        classItem.status === 'completed' ? 'bg-green-100 text-green-800' :
                        classItem.status === 'ongoing' ? 'bg-yellow-100 text-yellow-800' :
                        'bg-blue-100 text-blue-800'
                      ]"
                    >
                      {{ classItem.status }}
                    </span>
                  </div>
                </div>
                
                <div v-if="classItem.status === 'cancelled'" class="mb-4 p-3 bg-red-100 text-red-700 rounded-md border border-red-200">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span><strong>Cancellation Reason:</strong> {{ classItem.cancellation_reason || 'Administrative decision.' }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t" v-if="classItem.status !== 'cancelled'">
                  <div v-if="classItem.meeting_id" class="text-sm text-gray-600">
                    <span>Meeting ID: <strong>{{ classItem.meeting_id }}</strong></span>
                    <span v-if="classItem.meeting_password" class="ml-4">
                      Password: <strong>{{ classItem.meeting_password }}</strong>
                    </span>
                  </div>
                  <Button
                    v-if="classItem.meeting_link"
                    variant="primary"
                    @click="joinClass(classItem.meeting_link)"
                  >
                    Join Class
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Weekly Recurring Schedule -->
    <section v-if="routine_settings && routine_settings.length > 0" class="py-12 bg-gray-50/50 border-t">
      <Container>
        <div class="mb-8">
          <Heading :level="2" size="2xl" weight="bold" class="text-gray-900 mb-2">
            Weekly Recurring Schedule
          </Heading>
          <p class="text-gray-600 border-l-4 border-primary-500 pl-4">Your regular class timings for enrolled subjects</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="setting in routine_settings"
            :key="setting.id"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all"
          >
            <div class="flex justify-between items-start mb-4">
              <h3 class="font-bold text-gray-900 text-lg">{{ setting.subject_name }}</h3>
              <div class="bg-primary-50 text-primary-700 px-3 py-1 rounded-full text-xs font-bold ring-1 ring-primary-100">
                {{ setting.start_time }}
              </div>
            </div>
            
            <div class="flex flex-wrap gap-1.5 mb-4">
              <span 
                v-for="day in setting.days" 
                :key="day"
                class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-md border border-gray-100 uppercase tracking-tighter"
              >
                {{ day.substring(0, 3) }}
              </span>
            </div>

            <div class="space-y-3 pt-4 border-t border-gray-50">
              <div class="flex items-start text-sm text-gray-600 gap-3">
                <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="leading-relaxed">{{ setting.instructions || 'Standard weekly session as per course curriculum.' }}</p>
              </div>
              
              <div v-if="setting.class_link" class="pt-2">
                <a :href="setting.class_link" target="_blank" class="text-primary-600 hover:text-primary-700 text-sm font-bold inline-flex items-center gap-1 group">
                  Join Link Available
                  <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>
    
    <Footer />
  </div>
</template>

<script setup>
import { defineProps } from 'vue'
import Header from '../../Components/Header.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Footer from '../../Components/Footer.vue'

const props = defineProps({
  upcoming_classes: Array,
  routine_settings: Array,
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' })
}

const joinClass = (meetingLink) => {
  if (meetingLink) {
    window.open(meetingLink, '_blank')
  }
}
</script>





