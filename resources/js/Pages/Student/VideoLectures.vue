<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <button
      type="button"
      class="fixed top-[60px] left-4 z-50 lg:hidden bg-white p-2 rounded-md shadow-lg text-gray-700"
      aria-label="Toggle menu"
      @click="toggleSidebar"
    >
      <svg v-if="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
      <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <div class="flex">
      <StudentSidebar ref="sidebarRef" />

      <div class="flex-1 lg:ml-64 w-full min-w-0">
        <section class="bg-white border-b border-gray-200">
          <Container>
            <div class="py-6 sm:py-8 pl-14 lg:pl-0">
              <Heading :level="1" size="xl" weight="bold" class="text-gray-900 mb-1 sm:text-2xl">
                My Video Lectures
              </Heading>
              <p class="text-sm text-gray-500">
                {{ sortedVideos.length }} {{ sortedVideos.length === 1 ? 'video' : 'videos' }} in your library
              </p>
            </div>
          </Container>
        </section>

        <section class="py-6 sm:py-8">
          <Container>
            <div
              v-if="sortedVideos.length === 0"
              class="bg-white border border-gray-200 rounded-lg px-4 py-12 sm:p-16 text-center"
            >
              <p class="text-gray-700 text-sm font-medium mb-1">No video lectures yet</p>
              <p class="text-gray-500 text-xs mb-4">Videos you purchase will appear here with Drive access links.</p>
              <a href="/video-lectures" class="text-sm font-medium text-primary-600 hover:text-primary-700">
                Browse video lectures
              </a>
            </div>

            <div v-else class="bg-white border border-gray-200 rounded-lg overflow-hidden">
              <!-- Desktop / tablet table -->
              <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                      <th scope="col" class="px-4 py-3 text-left font-medium text-gray-500 whitespace-nowrap">
                        Subject
                      </th>
                      <th scope="col" class="px-4 py-3 text-left font-medium text-gray-500 whitespace-nowrap">
                        Purchased
                      </th>
                      <th scope="col" class="px-4 py-3 text-right font-medium text-gray-500 whitespace-nowrap">
                        Link
                      </th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr
                      v-for="(video, index) in sortedVideos"
                      :key="index"
                      class="hover:bg-gray-50/80"
                    >
                      <td class="px-4 py-3.5 align-middle">
                        <p class="font-medium text-gray-900">{{ video.subject_name }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                          {{ video.version_label }}
                          <span v-if="video.video_lecture_title"> · {{ video.video_lecture_title }}</span>
                        </p>
                      </td>
                      <td class="px-4 py-3.5 align-middle text-gray-600 whitespace-nowrap">
                        {{ video.purchased_at }}
                      </td>
                      <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                        <a
                          v-if="video.drive_link"
                          :href="video.drive_link"
                          target="_blank"
                          rel="noopener noreferrer"
                          class="inline-flex items-center px-3 py-1.5 bg-primary-600 text-white text-sm font-medium rounded-md hover:bg-primary-700"
                        >
                          View Lectures
                        </a>
                        <span v-else class="text-sm text-amber-600">Unavailable</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Mobile list (table-like rows) -->
              <ul class="sm:hidden divide-y divide-gray-100">
                <li
                  v-for="(video, index) in sortedVideos"
                  :key="'m-' + index"
                  class="px-4 py-4"
                >
                  <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                      <p class="font-medium text-gray-900 text-sm leading-snug">
                        {{ video.subject_name }}
                      </p>
                      <p class="text-xs text-gray-500 mt-1">
                        {{ video.version_label }}
                        <span v-if="video.video_lecture_title"> · {{ video.video_lecture_title }}</span>
                      </p>
                      <p class="text-xs text-gray-500 mt-1.5">
                        Purchased {{ video.purchased_at }}
                      </p>
                    </div>
                    <a
                      v-if="video.drive_link"
                      :href="video.drive_link"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="shrink-0 inline-flex items-center px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded-md hover:bg-primary-700"
                    >
                      Open Link
                    </a>
                    <span v-else class="shrink-0 text-xs text-amber-600">Unavailable</span>
                  </div>
                </li>
              </ul>
            </div>
          </Container>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import Header from '../../Components/Header.vue'
import StudentSidebar from '../../Components/StudentSidebar.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'

const props = defineProps({
  videos: { type: Array, default: () => [] },
})

const sortedVideos = computed(() => {
  return [...(props.videos || [])].sort((a, b) => {
    const dateA = a.purchased_at || ''
    const dateB = b.purchased_at || ''
    if (dateA === dateB) return 0
    return dateA < dateB ? 1 : -1
  })
})

const sidebarRef = ref(null)
const sidebarOpen = ref(false)

const toggleSidebar = () => {
  sidebarRef.value?.toggleSidebar?.()
  sidebarOpen.value = !sidebarOpen.value
}
</script>
