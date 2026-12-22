<template>
  <SeoMeta :default-title="lecture.title" />

  <div class="min-h-screen bg-white">
    <Header />

    <section v-if="lecture.show_hero_section !== false" class="relative py-8 md:py-12 lg:py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 lg:gap-12 items-center">
          <div class="relative order-2 lg:order-1">
            <img
              v-if="lecture.thumbnail"
              :src="lecture.thumbnail"
              :alt="lecture.title"
              class="rounded-lg shadow-2xl w-full h-auto"
            />
            <div v-else class="w-full h-48 md:h-64 bg-gray-200 rounded-lg flex items-center justify-center">
              <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
          <div class="text-white order-1 lg:order-2">
            <Heading :level="1" size="2xl" weight="bold" color="white" class="mb-3 md:mb-4 text-xl md:text-3xl">
              {{ lecture.title }}
            </Heading>
            <div class="mb-6 md:mb-8">
              <div class="flex items-baseline mb-4 md:mb-6">
                <span class="text-3xl md:text-5xl font-bold">
                  <template v-if="calculatedPrice === 0">Free</template>
                  <template v-else>৳{{ formatPrice(calculatedPrice) }}</template>
                </span>
              </div>
              <div class="flex gap-3">
                <Button variant="secondary" size="lg" class="flex-1" @click="purchaseNow" :disabled="selectedVersions.length === 0 || purchasing">
                  {{ purchasing ? 'Processing...' : (lecture.button_text || 'Purchase Now') }}
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <Container>
      <div class="py-8 md:py-16 pb-28 lg:pb-16">
        <div class="lg:hidden fixed bottom-0 left-0 right-0 z-50 px-4 pb-4 pt-2 bg-gradient-to-t from-white via-white to-transparent">
          <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-4 shadow-2xl max-w-2xl mx-auto">
            <div class="text-base font-bold text-white mb-2">Total: ৳{{ formatPrice(calculatedPrice) }}</div>
            <Button variant="secondary" size="lg" class="w-full" @click="purchaseNow" :disabled="selectedVersions.length === 0 || purchasing">
              {{ purchasing ? 'Processing...' : 'Purchase Now' }}
            </Button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
          <div class="lg:col-span-3 space-y-8">
            <section v-if="lecture.description">
              <Heading :level="2" size="lg" weight="bold" color="dark" class="mb-3">Description</Heading>
              <p class="text-gray-700 whitespace-pre-line">{{ lecture.description }}</p>
            </section>

            <section v-if="lecture.features?.length">
              <Heading :level="2" size="lg" weight="bold" color="dark" class="mb-3">Features</Heading>
              <ul class="space-y-2">
                <li v-for="(feature, i) in lecture.features" :key="i" class="flex items-start gap-2 text-gray-700">
                  <svg class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  <span>{{ feature }}</span>
                </li>
              </ul>
            </section>

            <section>
              <Heading :level="2" size="lg" weight="bold" color="dark" class="mb-1 text-lg md:text-xl">Select Subjects & Versions</Heading>
              <p class="text-sm text-gray-600 mb-4">Select a subject to choose ongoing or completed video.</p>

              <div v-if="availableSubjects.length === 0" class="text-center py-8 text-sm text-gray-500">
                No subjects with available video versions.
              </div>

              <div v-else class="space-y-3">
                <div
                  v-for="subject in availableSubjects"
                  :key="subject.id"
                  class="bg-white rounded-lg p-4 border transition-all"
                  :class="isSubjectSelected(subject.id) ? 'border-primary-500 shadow-sm' : 'border-gray-200'"
                >
                  <!-- Subject Header -->
                  <div class="flex items-center justify-between gap-3 mb-0">
                    <div class="flex items-center gap-3 min-w-0">
                      <input
                        type="checkbox"
                        :id="`subject-${subject.id}`"
                        :checked="isSubjectSelected(subject.id)"
                        @change="toggleSubject(subject)"
                        class="w-5 h-5 text-primary-500 rounded focus:ring-primary-500 focus:ring-2 cursor-pointer flex-shrink-0"
                      />
                      <label
                        :for="`subject-${subject.id}`"
                        class="text-base font-semibold text-gray-900 cursor-pointer"
                      >
                        {{ subject.name }}
                      </label>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                      <button
                        v-if="subject.sample_youtube_embed"
                        type="button"
                        class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 text-xs font-medium text-primary-700 bg-primary-50 border border-primary-200 rounded-lg hover:bg-primary-100 transition-colors"
                        @click.stop="openSampleModal(subject)"
                      >
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                        </svg>
                        Sample Video
                      </button>
                      <span class="text-primary-600 font-bold">
                        ৳{{ formatPrice(getSubjectSelectedPrice(subject)) }}
                      </span>
                    </div>
                  </div>

                  <!-- Versions (only when subject selected) -->
                  <div v-if="isSubjectSelected(subject.id)" class="ml-7 mt-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                      <label
                        v-for="version in getSubjectVersionList(subject)"
                        :key="version.id"
                        class="flex items-center justify-between p-3 border rounded-lg cursor-pointer transition-all"
                        :class="isSelected(version.id)
                          ? 'border-primary-500 bg-primary-50'
                          : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'"
                      >
                        <div class="flex items-center">
                          <input
                            type="checkbox"
                            class="sr-only"
                            :checked="isSelected(version.id)"
                            @change="toggleVersion(subject, version)"
                          />
                          <div
                            class="w-4 h-4 rounded border-2 mr-2 flex items-center justify-center flex-shrink-0"
                            :class="isSelected(version.id)
                              ? 'border-primary-500 bg-primary-500'
                              : 'border-gray-300'"
                          >
                            <svg
                              v-if="isSelected(version.id)"
                              class="w-2.5 h-2.5 text-white"
                              fill="currentColor"
                              viewBox="0 0 20 20"
                            >
                              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                          </div>
                          <div>
                            <div class="text-sm font-semibold text-gray-900">{{ version.label }} Video</div>
                            <div class="text-xs text-gray-600">
                              {{ version.version_type === 'ongoing' ? 'In progress classes' : 'Full completed classes' }}
                            </div>
                          </div>
                        </div>
                        <span class="text-primary-600 font-bold text-sm">৳{{ formatPrice(version.price) }}</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div class="hidden lg:block lg:col-span-1">
            <div class="sticky top-28 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-5 text-white shadow-xl">
              <div class="text-sm opacity-90 mb-1">Total</div>
              <div class="text-3xl font-bold mb-2">৳{{ formatPrice(calculatedPrice) }}</div>
              <div class="text-sm mb-4 opacity-90">{{ selectedVersions.length }} version(s) selected</div>
              <Button variant="secondary" size="lg" class="w-full" @click="purchaseNow" :disabled="selectedVersions.length === 0 || purchasing">
                {{ purchasing ? 'Processing...' : 'Purchase Now' }}
              </Button>
            </div>
          </div>
        </div>
      </div>
    </Container>

    <!-- Sample Video Modal -->
    <Teleport to="body">
      <div
        v-if="sampleModalOpen"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
      >
        <div class="absolute inset-0 bg-black/70" @click="closeSampleModal"></div>
        <div class="relative w-full max-w-3xl bg-white rounded-xl shadow-2xl overflow-hidden">
          <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
            <h3 class="font-semibold text-gray-900 truncate pr-4">
              {{ sampleModalTitle || 'Sample Video' }}
            </h3>
            <button
              type="button"
              class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800"
              aria-label="Close"
              @click="closeSampleModal"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="aspect-video bg-black">
            <iframe
              v-if="sampleModalEmbedUrl"
              :src="sampleModalEmbedUrl + '?autoplay=1'"
              class="w-full h-full"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
            ></iframe>
          </div>
        </div>
      </div>
    </Teleport>

    <Footer />
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import {
  trackViewItem,
  trackSelectItem,
  trackBeginCheckout,
  metaViewContent,
  metaInitiateCheckout,
} from '../analytics'

const props = defineProps({
  videoLecture: { type: Object, required: true },
})

const lecture = computed(() => props.videoLecture)
const selectedSubjectIds = ref([])
const selectedVersions = ref([])
const purchasing = ref(false)
const sampleModalOpen = ref(false)
const sampleModalTitle = ref('')
const sampleModalEmbedUrl = ref(null)

const getSubjectVersionList = (subject) => {
  const versions = subject?.versions || {}
  return Object.values(versions).filter(Boolean)
}

const getDefaultVersion = (subject) => {
  const versions = subject?.versions || {}
  return versions.ongoing || versions.completed || null
}

const availableSubjects = computed(() =>
  (lecture.value.subjects || []).filter((subject) => getSubjectVersionList(subject).length > 0)
)

const calculatedPrice = computed(() =>
  selectedVersions.value.reduce((sum, v) => sum + Number(v.price || 0), 0)
)

const formatPrice = (price) =>
  Number(price || 0).toLocaleString('en-BD', { minimumFractionDigits: 0, maximumFractionDigits: 2 })

const isSubjectSelected = (subjectId) => selectedSubjectIds.value.includes(subjectId)

const getSubjectSelectedPrice = (subject) => {
  const selectedForSubject = selectedVersions.value.filter(
    (v) => v.lecture_subject_id === subject.id
  )
  if (selectedForSubject.length > 0) {
    return selectedForSubject.reduce((sum, v) => sum + Number(v.price || 0), 0)
  }
  const defaultVersion = getDefaultVersion(subject)
  return defaultVersion?.price || 0
}

const openSampleModal = (subject) => {
  if (!subject.sample_youtube_embed) return
  sampleModalTitle.value = `${subject.name} — Sample Video`
  sampleModalEmbedUrl.value = subject.sample_youtube_embed
  sampleModalOpen.value = true
  document.body.style.overflow = 'hidden'
}

const closeSampleModal = () => {
  sampleModalOpen.value = false
  sampleModalEmbedUrl.value = null
  sampleModalTitle.value = ''
  document.body.style.overflow = ''
}

const isSelected = (versionId) => selectedVersions.value.some((v) => v.id === versionId)

const buildSelectedVersionItem = (subject, version) => ({
  id: version.id,
  price: version.price,
  version_type: version.version_type,
  label: version.label,
  subject_id: subject.subject_id,
  subject_name: subject.name,
  lecture_subject_id: subject.id,
})

const toAnalyticsItem = (item) => ({
  item_id: item.id,
  item_name: `${lecture.value.title} — ${item.subject_name}`,
  item_category: 'video-lecture',
  item_variant: item.version_type,
  price: item.price,
  quantity: 1,
})

const clearSubjectVersions = (subjectId) => {
  selectedVersions.value = selectedVersions.value.filter(
    (v) => v.lecture_subject_id !== subjectId
  )
}

const toggleSubject = (subject) => {
  const idx = selectedSubjectIds.value.indexOf(subject.id)
  if (idx >= 0) {
    selectedSubjectIds.value.splice(idx, 1)
    clearSubjectVersions(subject.id)
    return
  }

  selectedSubjectIds.value.push(subject.id)
  clearSubjectVersions(subject.id)

  const defaultVersion = getDefaultVersion(subject)
  if (defaultVersion) {
    selectedVersions.value.push(buildSelectedVersionItem(subject, defaultVersion))
  }
}

const toggleVersion = (subject, version) => {
  if (!isSubjectSelected(subject.id)) {
    selectedSubjectIds.value.push(subject.id)
  }

  const idx = selectedVersions.value.findIndex((v) => v.id === version.id)
  if (idx >= 0) {
    selectedVersions.value.splice(idx, 1)
    // Keep subject selected even if all versions unchecked, so options stay open
    return
  }

  const selectedVersion = buildSelectedVersionItem(subject, version)
  selectedVersions.value.push(selectedVersion)

  const analyticsItem = toAnalyticsItem(selectedVersion)
  trackSelectItem({
    itemListId: 'video_lecture_versions',
    itemListName: lecture.value.title,
    items: [analyticsItem],
  })
  metaViewContent({
    items: [analyticsItem],
    value: analyticsItem.price,
    contentName: analyticsItem.item_name,
  })
}

const buildMetadata = (item) => ({
  video_lecture_id: lecture.value.id,
  video_lecture_title: lecture.value.title,
  version_id: item.id,
  version_type: item.version_type,
  subject_id: item.subject_id,
  subject_name: item.subject_name,
  lecture_subject_id: item.lecture_subject_id,
  drive_link: null, // filled server-side at purchase time from DB
})

const purchaseNow = async () => {
  if (selectedVersions.value.length === 0) {
    alert('Please select at least one video version')
    return
  }
  purchasing.value = true
  try {
    const checkoutItems = selectedVersions.value.map((item) => ({
      type: 'video-lecture-version',
      id: item.id,
      name: `${lecture.value.title} — ${item.subject_name} (${item.label})`,
      image: lecture.value.thumbnail,
      price: item.price,
      quantity: 1,
      metadata: buildMetadata(item),
      details: {
        subject: item.subject_name,
        version: item.label,
      },
    }))

    localStorage.setItem('checkout_items', JSON.stringify({
      items: checkoutItems,
      subtotal: calculatedPrice.value,
      has_physical_product: false,
      timestamp: Date.now(),
    }))

    const items = selectedVersions.value.map(toAnalyticsItem)
    trackBeginCheckout({ items, value: calculatedPrice.value })
    metaInitiateCheckout({ items, value: calculatedPrice.value })

    router.visit('/checkout')
  } finally {
    purchasing.value = false
  }
}

onMounted(() => {
  const item = {
    item_id: lecture.value.id,
    item_name: lecture.value.title,
    item_category: 'video-lecture',
    price: lecture.value.minPrice ?? lecture.value.price ?? 0,
    quantity: 1,
  }
  trackViewItem({ items: [item], value: item.price })
  metaViewContent({ items: [item], value: item.price, contentName: lecture.value.title })
})
</script>
