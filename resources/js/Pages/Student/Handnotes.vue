<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <button
      type="button"
      class="fixed top-[60px] left-4 z-50 lg:hidden bg-white p-2 rounded-md shadow-lg text-gray-700 hover:text-primary-600 hover:bg-gray-100 transition-colors"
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
        <!-- Page Header -->
        <section class="bg-white border-b border-gray-200">
          <Container>
            <div class="py-6 sm:py-8 pl-14 lg:pl-0">
              <Heading :level="1" size="xl" weight="bold" class="text-gray-900 mb-1 sm:text-2xl">
                My Handnotes
              </Heading>
              <p class="text-sm text-gray-500">
                {{ handnotes.length }}
                {{ handnotes.length === 1 ? 'handnote' : 'handnotes' }} in your library
              </p>
            </div>
          </Container>
        </section>

        <!-- Content -->
        <section class="py-6 sm:py-8">
          <Container>
            <!-- Empty state -->
            <div
              v-if="handnotes.length === 0"
              class="bg-white border border-gray-200 rounded-lg px-4 py-12 sm:p-16 text-center"
            >
              <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-50 mb-4">
                <svg
                  class="w-6 h-6 text-gray-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
              </div>
              <p class="text-gray-700 text-sm font-medium mb-1">No handnotes yet</p>
              <p class="text-gray-500 text-xs mb-4">
                Soft copies and print copies you purchase will appear here.
              </p>
              <a
                href="/handnotes"
                class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-700"
              >
                Browse handnotes
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 5l7 7-7 7"
                  />
                </svg>
              </a>
            </div>

            <!-- Responsive table -->
            <div
              v-else
              class="bg-white border border-gray-200 rounded-lg overflow-hidden"
            >
              <!-- Desktop table -->
              <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Handnote
                      </th>
                      <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Instruction
                      </th>
                      <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap"
                      >
                        Type
                      </th>
                      <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap"
                      >
                        Status
                      </th>
                      <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap"
                      >
                        Purchased
                      </th>
                      <th
                        scope="col"
                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap"
                      >
                        Actions
                      </th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr
                      v-for="handnote in handnotes"
                      :key="handnote.purchase_id + '_' + handnote.book_id + '_' + handnote.book_version"
                      class="hover:bg-gray-50/80"
                    >
                      <td class="px-4 py-3.5 align-top min-w-[180px]">
                        <p class="font-medium text-gray-900 leading-snug">
                          {{ handnote.book_name }} ({{ formatVersion(handnote.book_version) }})
                        </p>
                        <p
                          v-if="handnote.handnote_title && handnote.handnote_title !== handnote.book_name"
                          class="text-xs text-gray-500 mt-0.5"
                        >
                          {{ handnote.handnote_title }}
                        </p>
                      </td>
                      <td class="px-4 py-3.5 align-top min-w-[160px] max-w-xs">
                        <p
                          v-if="handnote.purchase_instruction"
                          class="text-sm font-medium text-amber-950 leading-relaxed whitespace-pre-wrap break-words rounded-md border border-amber-200 bg-amber-50 px-2.5 py-2"
                        >
                          {{ handnote.purchase_instruction }}
                        </p>
                        <span v-else class="text-gray-400">—</span>
                      </td>
                      <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wide"
                            :class="
                              handnote.book_type === 'soft_copy'
                                ? 'bg-emerald-100 text-emerald-800'
                                : 'bg-blue-100 text-blue-800'
                            "
                          >
                            {{ handnote.book_type === 'soft_copy' ? 'Soft Copy' : 'Print Copy' }}
                          </span>
                        </td>
                        <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                          <span
                            v-if="handnote.book_type === 'print_copy'"
                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium"
                            :class="shippingPillClasses(handnote.shipping_status)"
                          >
                            {{ formatShippingStatus(handnote.shipping_status) }}
                          </span>
                          <span
                            v-else
                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium"
                            :class="handnote.is_downloadable ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700'"
                          >
                            {{ handnote.is_downloadable ? 'Download enabled' : 'Read online' }}
                          </span>
                        </td>
                        <td class="px-4 py-3.5 align-middle whitespace-nowrap text-gray-600">
                          {{ formatDate(handnote.purchased_at) }}
                        </td>
                        <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                          <div class="inline-flex items-center justify-end gap-2">
                            <Button
                              v-if="handnote.book_type === 'soft_copy'"
                              variant="primary"
                              size="sm"
                              @click="viewHandnote(handnote.purchase_id, handnote.book_id)"
                            >
                              Read
                            </Button>
                            <Button
                              v-if="handnote.book_type === 'soft_copy' && handnote.is_downloadable"
                              variant="outline"
                              size="sm"
                              @click="downloadHandnote(handnote.purchase_id, handnote.book_id)"
                            >
                              Download
                            </Button>
                            <Button
                              v-if="handnote.book_type !== 'soft_copy'"
                              variant="outline"
                              size="sm"
                              @click="viewHandnoteDetails(handnote.purchase_id)"
                            >
                              Details
                            </Button>
                          </div>
                        </td>
                      </tr>
                  </tbody>
                </table>
              </div>

              <!-- Mobile list -->
              <ul class="lg:hidden divide-y divide-gray-100">
                <li
                  v-for="handnote in handnotes"
                  :key="'m-' + handnote.purchase_id + '_' + handnote.book_id + '_' + handnote.book_version"
                  class="px-4 py-4"
                >
                  <div class="flex items-start justify-between gap-3 mb-2">
                    <div class="min-w-0 flex-1">
                      <p class="font-medium text-gray-900 text-sm leading-snug">
                        {{ handnote.book_name }} ({{ formatVersion(handnote.book_version) }})
                      </p>
                      <p
                        v-if="handnote.handnote_title && handnote.handnote_title !== handnote.book_name"
                        class="text-xs text-gray-500 mt-0.5"
                      >
                        {{ handnote.handnote_title }}
                      </p>
                    </div>
                    <span
                      class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wide"
                      :class="
                        handnote.book_type === 'soft_copy'
                          ? 'bg-emerald-100 text-emerald-800'
                          : 'bg-blue-100 text-blue-800'
                      "
                    >
                      {{ handnote.book_type === 'soft_copy' ? 'Soft' : 'Print' }}
                    </span>
                  </div>

                  <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
                    <span
                      v-if="handnote.book_type === 'print_copy'"
                      class="inline-flex items-center px-1.5 py-0.5 rounded font-medium"
                      :class="shippingPillClasses(handnote.shipping_status)"
                    >
                      {{ formatShippingStatus(handnote.shipping_status) }}
                    </span>
                    <span
                      v-else
                      class="inline-flex items-center px-1.5 py-0.5 rounded font-medium"
                      :class="handnote.is_downloadable ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700'"
                    >
                      {{ handnote.is_downloadable ? 'Download enabled' : 'Read online' }}
                    </span>
                    <span class="text-gray-400">
                      · {{ formatDate(handnote.purchased_at) }}
                    </span>
                  </div>

                  <div
                    v-if="handnote.purchase_instruction"
                    class="mb-3"
                  >
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1">
                      Instruction
                    </p>
                    <p class="text-sm font-medium text-amber-950 leading-relaxed whitespace-pre-wrap break-words rounded-md border border-amber-200 bg-amber-50 px-2.5 py-2">
                      {{ handnote.purchase_instruction }}
                    </p>
                  </div>

                  <div class="flex flex-wrap gap-2">
                    <Button
                      v-if="handnote.book_type === 'soft_copy'"
                      variant="primary"
                      size="sm"
                      class="flex-1 justify-center min-w-[7rem]"
                      @click="viewHandnote(handnote.purchase_id, handnote.book_id)"
                    >
                      Read
                    </Button>
                    <Button
                      v-if="handnote.book_type === 'soft_copy' && handnote.is_downloadable"
                      variant="outline"
                      size="sm"
                      class="flex-1 justify-center min-w-[7rem]"
                      @click="downloadHandnote(handnote.purchase_id, handnote.book_id)"
                    >
                      Download
                    </Button>
                    <Button
                      v-if="handnote.book_type !== 'soft_copy'"
                      variant="outline"
                      size="sm"
                      class="w-full justify-center"
                      @click="viewHandnoteDetails(handnote.purchase_id)"
                    >
                      View details
                    </Button>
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
import { defineProps, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Header from '../../Components/Header.vue'
import StudentSidebar from '../../Components/StudentSidebar.vue'

const props = defineProps({
  handnotes: Array,
})

const sidebarRef = ref(null)
const sidebarOpen = ref(false)

const toggleSidebar = () => {
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
    sidebarOpen.value = !sidebarOpen.value
  }
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

const formatVersion = (version) => {
  if (!version) return 'Standard'
  return version.charAt(0).toUpperCase() + version.slice(1)
}

const formatShippingStatus = (status) => {
  if (!status) return 'Pending'
  const map = {
    pending: 'Pending',
    processing: 'Processing',
    shipped: 'Shipped',
    delivered: 'Delivered',
    cancelled: 'Cancelled',
  }
  return map[status] || status.charAt(0).toUpperCase() + status.slice(1)
}

const shippingPillClasses = (status) => {
  switch (status) {
    case 'delivered':
      return 'bg-emerald-50 text-emerald-700'
    case 'shipped':
      return 'bg-blue-50 text-blue-700'
    case 'processing':
      return 'bg-purple-50 text-purple-700'
    case 'cancelled':
      return 'bg-red-50 text-red-700'
    default:
      return 'bg-amber-50 text-amber-700'
  }
}

const viewHandnote = (purchaseId, itemId) => {
  const url = `/student/billing/handnote/${purchaseId}/view?item_id=${itemId}`
  window.open(url, '_blank', 'noopener,noreferrer')
}

const downloadHandnote = (purchaseId, itemId) => {
  window.location.href = `/student/billing/handnote/${purchaseId}/download-pdf?item_id=${itemId}`
}

const viewHandnoteDetails = (purchaseId) => {
  router.visit(`/student/billing/handnote/${purchaseId}`)
}
</script>
