<template>
  <SeoMeta />
  <Head>
    <meta name="facebook-domain-verification" content="v73xodt8g2z7tkd8vs3kagr5ptg67i" />
  </Head>
  
  <div class="min-h-screen bg-white">
    <!-- Advertisement Popup -->
    <AdvertisementPopup />
    
    <!-- Header -->
    <Header />
    
    <!-- Notice Marquee -->
    <NoticeMarquee />
    
    <!-- Dynamic Sections based on order -->
    <component
      v-for="sectionKey in orderedSections"
      :key="sectionKey"
      :is="sectionComponents[sectionKey]"
      v-bind="getSectionProps(sectionKey)"
      v-on="getSectionEvents(sectionKey)"
    />
    
    <!-- Google Map -->
    <GoogleMap />
    
    <!-- Footer -->
    <Footer />

    <!-- Floating Library Button (stacked above call button) -->
    <a
      v-if="hasActiveLibraries"
      href="/libraries"
      class="fixed bottom-28 right-4 sm:bottom-32 sm:right-6 z-[9998] floating-library-button"
      style="pointer-events: auto;"
      title="Library"
      aria-label="Library"
    >
      <div class="relative flex flex-col items-center justify-center bg-gradient-to-br from-emerald-700 via-green-800 to-green-900 hover:from-emerald-800 hover:via-green-900 hover:to-emerald-950 rounded-full shadow-lg px-2.5 py-2 sm:px-3 sm:py-2.5 transition-all duration-300 transform hover:scale-110 focus:outline-none focus:ring-4 focus:ring-emerald-400 focus:ring-offset-2 group floating-btn-blink">
        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white mb-0.5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
        <span class="text-white text-[10px] sm:text-xs font-semibold whitespace-nowrap relative z-10 leading-none">Library</span>
      </div>
      <!-- Intense Pulse Rings -->
      <div class="absolute inset-0 rounded-full bg-emerald-700 floating-pulse-ring"></div>
      <div class="absolute inset-0 rounded-full bg-green-600 floating-pulse-ring floating-pulse-ring-delay"></div>
    </a>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { router, Head, usePage } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import axios from 'axios'
import Header from '../Components/Header.vue'
import HeroSlider from '../Components/HeroSlider.vue'
import NoticeMarquee from '../Components/NoticeMarquee.vue'
import CoursesSection from '../Components/CoursesSection.vue'
import FreeResourcesSection from '../Components/FreeResourcesSection.vue'
import HandnoteSection from '../Components/HandnoteSection.vue'
import VideoLecturesSection from '../Components/VideoLecturesSection.vue'
import ServicesSection from '../Components/ServicesSection.vue'
import FeaturesSection from '../Components/FeaturesSection.vue'
import ShortFeaturesSection from '../Components/ShortFeaturesSection.vue'
import ResourcePersonsSection from '../Components/ResourcePersonsSection.vue'
import QuestionBankSection from '../Components/QuestionBankSection.vue'
import AtGlanceSection from '../Components/AtGlanceSection.vue'
import AdvertisementPopup from '../Components/AdvertisementPopup.vue'
import GoogleMap from '../Components/GoogleMap.vue'
import Footer from '../Components/Footer.vue'

// Use configured axios instance if available
const apiClient = window.axios || axios

// Get courses from Inertia props - use computed to make it reactive
const page = usePage()
const courses = computed(() => page.props.courses || [])


// Check if there are active libraries
const hasActiveLibraries = computed(() => {
  const count = page.props.activeLibrariesCount || 0
  return count > 0
})

const viewCourseDetails = (courseId) => {
  router.visit(`/courses/${courseId}`)
}

const addToCart = (courseId) => {
  // Handle add to cart logic here
  // You can emit an event or call an API here
}

// Free Resources - Get from Inertia props
const freeVideos = computed(() => page.props.freeResources || [])

// Handnotes - Get from Inertia props
const handnotes = computed(() => page.props.handnotes || [])

// Video lectures - Get from Inertia props
const videoLectures = computed(() => page.props.videoLectures || [])

// Services - Get from Inertia props
const services = computed(() => page.props.services || [])

// Resource Persons - Get from Inertia props
const resourcePersons = computed(() => page.props.resourcePersons || [])

// Question Bank Categories - Get from Inertia props
const questionBankCategories = computed(() => page.props.questionBankCategories || [])

// Why Choose Us - Get from Inertia props
const whyChooseUs = computed(() => page.props.whyChooseUs || {})

// Homepage Settings - Get from Inertia props
const homepageSettings = computed(() => page.props.homepageSettings || {})

// Hero side buttons are independent of the slider enable toggle
const heroSideButtons = computed(() => page.props.heroSideButtons || [])

// Section Order - Get from Inertia props
const sectionOrder = computed(() => page.props.sectionOrder || ['heroSlider', 'shortFeatures', 'courses', 'videoLectures', 'freeResources', 'handnote', 'services', 'resourcePersons', 'questionBank', 'atGlance', 'whyChooseUs'])

// Section Components Map
const sectionComponents = {
  heroSlider: HeroSlider,
  shortFeatures: ShortFeaturesSection,
  courses: CoursesSection,
  videoLectures: VideoLecturesSection,
  freeResources: FreeResourcesSection,
  handnote: HandnoteSection,
  services: ServicesSection,
  resourcePersons: ResourcePersonsSection,
  questionBank: QuestionBankSection,
  atGlance: AtGlanceSection,
  whyChooseUs: FeaturesSection
}

// Get ordered sections (only enabled ones).
// Hero area still renders when the slider is disabled if side buttons exist.
const orderedSections = computed(() => {
  return sectionOrder.value.filter(sectionKey => {
    if (sectionKey === 'heroSlider') {
      const sliderEnabled = homepageSettings.value.heroSlider?.enabled !== false
      return sliderEnabled || heroSideButtons.value.length > 0
    }
    const section = homepageSettings.value[sectionKey]
    return section && section.enabled !== false
  })
})

// Get props for each section
const getSectionProps = (sectionKey) => {
  const props = {}
  
  switch (sectionKey) {
    case 'heroSlider':
      props.sliderEnabled = homepageSettings.value.heroSlider?.enabled !== false
      props.sideButtons = heroSideButtons.value
      break
    case 'shortFeatures':
      props.shortFeatures = homepageSettings.value.shortFeatures || {}
      break
    case 'courses':
      props.courses = courses.value
      props.title = homepageSettings.value.courses?.title
      props.description = homepageSettings.value.courses?.description
      break
    case 'videoLectures':
      props.videoLectures = videoLectures.value
      props.title = homepageSettings.value.videoLectures?.title
      props.description = homepageSettings.value.videoLectures?.description
      break
    case 'freeResources':
      props.videos = freeVideos.value
      props.limit = null
      props.showLoadMore = false
      props.title = homepageSettings.value.freeResources?.title
      props.description = homepageSettings.value.freeResources?.description
      break
    case 'handnote':
      props.handnotes = handnotes.value
      props.title = homepageSettings.value.handnote?.title
      props.description = homepageSettings.value.handnote?.description
      break
    case 'services':
      props.services = services.value
      props.title = homepageSettings.value.services?.title
      props.description = homepageSettings.value.services?.description
      break
    case 'resourcePersons':
      props.resourcePersons = resourcePersons.value
      props.title = homepageSettings.value.resourcePersons?.title
      props.description = homepageSettings.value.resourcePersons?.description
      break
    case 'questionBank':
      props.categories = questionBankCategories.value
      props.title = homepageSettings.value.questionBank?.title
      props.description = homepageSettings.value.questionBank?.description
      break
    case 'atGlance':
      props.enabled = homepageSettings.value.atGlance?.enabled
      props.title = homepageSettings.value.atGlance?.title
      props.subheading = homepageSettings.value.atGlance?.subheading
      props.items = homepageSettings.value.atGlance?.items || []
      break
    case 'whyChooseUs':
      props.whyChooseUs = whyChooseUs.value
      break
  }
  
  return props
}

// Get events for each section
const getSectionEvents = (sectionKey) => {
  const events = {}
  
  switch (sectionKey) {
    case 'courses':
      events['viewDetails'] = viewCourseDetails
      events['addToCart'] = addToCart
      break
    case 'videoLectures':
      events['viewDetails'] = viewVideoLectureDetails
      break
    case 'handnote':
      events['viewDetails'] = viewHandnoteDetails
      break
    case 'services':
      events['viewDetails'] = viewServiceDetails
      break
  }
  
  return events
}

const viewHandnoteDetails = (handnoteId) => {
  router.visit(`/handnotes/${handnoteId}`)
}

const viewVideoLectureDetails = (lectureId) => {
  router.visit(`/video-lectures/${lectureId}`)
}

const viewServiceDetails = (serviceId) => {
  router.visit(`/services/${serviceId}`)
}
</script>

<style scoped>
@keyframes floating-btn-blink {
  0%, 100% {
    filter: brightness(1);
    box-shadow:
      0 0 0 0 rgba(249, 115, 22, 0.95),
      0 0 18px 6px rgba(249, 115, 22, 0.55),
      0 10px 15px -3px rgba(0, 0, 0, 0.15);
  }
  50% {
    filter: brightness(1.25);
    box-shadow:
      0 0 0 14px rgba(249, 115, 22, 0),
      0 0 28px 10px rgba(251, 146, 60, 0.9),
      0 10px 15px -3px rgba(0, 0, 0, 0.15);
  }
}

@keyframes floating-pulse-ring {
  0% {
    transform: scale(1);
    opacity: 0.9;
  }
  70% {
    transform: scale(1.7);
    opacity: 0;
  }
  100% {
    transform: scale(1.7);
    opacity: 0;
  }
}

.floating-btn-blink {
  animation: floating-btn-blink 2s ease-in-out infinite;
}

.floating-library-button:hover .floating-btn-blink {
  animation: none;
}

.floating-pulse-ring {
  animation: floating-pulse-ring 2s cubic-bezier(0, 0, 0.2, 1) infinite;
  pointer-events: none;
}

.floating-pulse-ring-delay {
  animation-delay: 1s;
}
</style>
