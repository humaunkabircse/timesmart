<template>
  <section
    v-if="sliderEnabled"
    class="relative h-[42vh] md:h-[70vh] lg:h-[75vh] xl:h-[80vh] max-h-[360px] md:max-h-[700px] overflow-hidden"
  >
      <!-- Slider Container -->
      <div class="relative h-full">
        <!-- Dynamic Slides -->
        <template v-for="(slide, index) in slides" :key="slide.id">
          <a
            v-if="slide.link"
            v-show="currentSlide === index"
            :href="slide.link"
            class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000 block cursor-pointer"
            :style="{ backgroundImage: slide.background_image_url ? `url(${slide.background_image_url})` : 'none' }"
            @click.stop
          >
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="relative z-10 h-full flex items-center py-6 md:py-12">
              <Container>
                <div
                  v-if="hasSlideText(slide)"
                  class="max-w-[calc(100%-8rem)] mx-auto md:max-w-3xl md:mx-0 text-white"
                >
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <div 
                      v-if="currentSlide === index && (slide.title || slide.subtitle)"
                      :key="`heading-${currentSlide}`"
                      class="mb-3 md:mb-4 lg:mb-5"
                    >
                      <h1
                        v-if="slide.title"
                        class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold leading-tight"
                      >
                        {{ slide.title }}
                      </h1>
                      <h2 
                        v-if="slide.subtitle"
                        class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mt-2 md:mt-3"
                      >
                        <span class="text-gradient">{{ slide.subtitle }}</span>
                      </h2>
                    </div>
                  </Transition>
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out delay-300"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in delay-0"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <p 
                      v-if="currentSlide === index && slide.description"
                      :key="`paragraph-${currentSlide}`"
                      class="text-base sm:text-lg md:text-xl lg:text-2xl mb-4 md:mb-6 text-gray-200 leading-relaxed"
                    >
                      {{ slide.description }}
                    </p>
                  </Transition>
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out delay-500"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in delay-0"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <div 
                      v-if="currentSlide === index && (slide.button_text || slide.button2_text)"
                      :key="`buttons-${currentSlide}`"
                      class="flex flex-col sm:flex-row gap-3 md:gap-4"
                    >
                      <!-- First Button (Primary) -->
                      <a
                        v-if="slide.button_text && slide.button_link"
                        :href="slide.button_link"
                        class="inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 bg-primary-500 text-white hover:bg-primary-600 focus:ring-primary-500 shadow-lg hover:shadow-xl text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2"
                      >
                        {{ slide.button_text }}
                      </a>
                      <Button 
                        v-else-if="slide.button_text"
                        variant="primary" 
                        size="lg" 
                        class="text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200 pointer-events-none"
                      >
                        {{ slide.button_text }}
                      </Button>
                      
                      <!-- Second Button (Outline) -->
                      <a
                        v-if="slide.button2_text && slide.button2_link"
                        :href="slide.button2_link"
                        class="inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 bg-purple-600 bg-opacity-80 backdrop-blur-sm border-2 border-purple-400 text-white hover:bg-purple-500 hover:bg-opacity-100 hover:border-purple-300 focus:ring-purple-400 shadow-lg hover:shadow-xl text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2"
                      >
                        {{ slide.button2_text }}
                      </a>
                      <Button 
                        v-else-if="slide.button2_text"
                        variant="outline" 
                        size="lg" 
                        class="text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 bg-purple-600 bg-opacity-80 backdrop-blur-sm border-purple-400 text-white hover:bg-purple-500 hover:bg-opacity-100 hover:border-purple-300 transform hover:scale-105 transition-transform duration-200 pointer-events-none"
                      >
                        {{ slide.button2_text }}
                      </Button>
                    </div>
                  </Transition>
                </div>
              </Container>
            </div>
          </a>
          <div 
            v-else
            v-show="currentSlide === index"
            class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000"
            :style="{ backgroundImage: slide.background_image_url ? `url(${slide.background_image_url})` : 'none' }"
          >
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="relative z-10 h-full flex items-center py-6 md:py-12">
              <Container>
                <div
                  v-if="hasSlideText(slide)"
                  class="max-w-[calc(100%-8rem)] mx-auto md:max-w-3xl md:mx-0 text-white"
                >
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <div 
                      v-if="currentSlide === index && (slide.title || slide.subtitle)"
                      :key="`heading-${currentSlide}`"
                      class="mb-3 md:mb-4 lg:mb-5"
                    >
                      <h1
                        v-if="slide.title"
                        class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold leading-tight"
                      >
                        {{ slide.title }}
                      </h1>
                      <h2 
                        v-if="slide.subtitle"
                        class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mt-2 md:mt-3"
                      >
                        <span class="text-gradient">{{ slide.subtitle }}</span>
                      </h2>
                    </div>
                  </Transition>
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out delay-300"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in delay-0"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <p 
                      v-if="currentSlide === index && slide.description"
                      :key="`paragraph-${currentSlide}`"
                      class="text-base sm:text-lg md:text-xl lg:text-2xl mb-4 md:mb-6 text-gray-200 leading-relaxed"
                    >
                      {{ slide.description }}
                    </p>
                  </Transition>
                  <Transition
                    enter-active-class="transition-all duration-1000 ease-out delay-500"
                    enter-from-class="opacity-0 transform translate-y-8"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-active-class="transition-all duration-500 ease-in delay-0"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <div 
                      v-if="currentSlide === index && (slide.button_text || slide.button2_text)"
                      :key="`buttons-${currentSlide}`"
                      class="flex flex-col sm:flex-row gap-3 md:gap-4"
                    >
                      <!-- First Button (Primary) -->
                      <a
                        v-if="slide.button_text && slide.button_link"
                        :href="slide.button_link"
                        class="inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 bg-primary-500 text-white hover:bg-primary-600 focus:ring-primary-500 shadow-lg hover:shadow-xl text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2"
                      >
                        {{ slide.button_text }}
                      </a>
                      <Button 
                        v-else-if="slide.button_text"
                        variant="primary" 
                        size="lg" 
                        class="text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200"
                      >
                        {{ slide.button_text }}
                      </Button>
                      
                      <!-- Second Button (Outline) -->
                      <a
                        v-if="slide.button2_text && slide.button2_link"
                        :href="slide.button2_link"
                        class="inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 bg-purple-600 bg-opacity-80 backdrop-blur-sm border-2 border-purple-400 text-white hover:bg-purple-500 hover:bg-opacity-100 hover:border-purple-300 focus:ring-purple-400 shadow-lg hover:shadow-xl text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 transform hover:scale-105 transition-transform duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2"
                      >
                        {{ slide.button2_text }}
                      </a>
                      <Button 
                        v-else-if="slide.button2_text"
                        variant="outline" 
                        size="lg" 
                        class="text-sm sm:text-base md:text-lg px-6 py-2.5 md:px-8 md:py-3 lg:px-8 lg:py-4 bg-purple-600 bg-opacity-80 backdrop-blur-sm border-purple-400 text-white hover:bg-purple-500 hover:bg-opacity-100 hover:border-purple-300 transform hover:scale-105 transition-transform duration-200"
                      >
                        {{ slide.button2_text }}
                      </Button>
                    </div>
                  </Transition>
                </div>
              </Container>
            </div>
          </div>
        </template>

        <!-- Empty State (if no slides) -->
        <div 
          v-if="slides.length === 0"
          class="absolute inset-0 bg-gradient-to-br from-blue-900 to-purple-900 flex items-center justify-center"
        >
          <div class="text-center text-white">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-3 md:mb-4 lg:mb-5">
              Welcome to Banking Coaching
            </h1>
            <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200">
              Master the art of banking excellence
            </p>
          </div>
        </div>
      </div>
      
      <!-- Navigation Arrows (only show if more than one slide) -->
      <button 
        v-if="slides.length > 1"
        @click="previousSlide"
        class="absolute left-4 top-1/2 transform -translate-y-1/2 z-30 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition-all duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </button>
      
      <button 
        v-if="slides.length > 1"
        @click="nextSlide"
        class="absolute right-4 top-1/2 transform -translate-y-1/2 z-30 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition-all duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      
      <!-- Slide Indicators (only show if more than one slide) -->
      <div v-if="slides.length > 1" class="absolute bottom-4 md:bottom-6 lg:bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex space-x-2">
        <button 
          v-for="(slide, index) in slides"
          :key="slide.id"
          @click="currentSlide = index"
          :class="[
            'w-3 h-3 rounded-full transition-all duration-200',
            currentSlide === index ? 'bg-white' : 'bg-white bg-opacity-50'
          ]"
        ></button>
      </div>
      
      <!-- Scroll Down Indicator -->
      <div class="absolute bottom-4 md:bottom-6 lg:bottom-8 right-4 md:right-6 lg:right-8 z-20 animate-bounce">
        <div class="flex flex-col items-center text-white">
          <span class="text-sm mb-2">Scroll Down</span>
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
          </svg>
        </div>
      </div>
    
    <!-- Hero Side Buttons overlaid on slider -->
    <HeroSideButtons
      v-if="resolvedSideButtons.length"
      :buttons="resolvedSideButtons"
    />
  </section>

  <!-- Side buttons only (no hero section / no background) when slider is disabled -->
  <HeroSideButtons
    v-else-if="resolvedSideButtons.length"
    :buttons="resolvedSideButtons"
    standalone
  />
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import Container from './Container.vue'
import Button from './Button.vue'
import HeroSideButtons from './HeroSideButtons.vue'
import axios from 'axios'

const props = defineProps({
  sliderEnabled: {
    type: Boolean,
    default: true,
  },
  sideButtons: {
    type: Array,
    default: () => [],
  },
})

const currentSlide = ref(0)
const slides = ref([])
const sliderSpeed = ref(5000) // Default 5 seconds in milliseconds
let autoplayInterval = null

const resolvedSideButtons = computed(() =>
  Array.isArray(props.sideButtons) ? props.sideButtons : []
)

const fetchSlides = async () => {
  if (!props.sliderEnabled) {
    return
  }

  try {
    const response = await axios.get('/api/slides/active')
    // Handle both old format (array) and new format (object with slides and speed)
    if (Array.isArray(response.data)) {
      slides.value = response.data
    } else {
      slides.value = response.data.slides || []
      if (response.data.speed) {
        sliderSpeed.value = response.data.speed
      }
    }
    
    // Reset current slide if it's out of bounds
    if (currentSlide.value >= slides.value.length) {
      currentSlide.value = 0
    }
  } catch (error) {
    // Keep empty slides array, will show empty state
  }
}

const nextSlide = () => {
  if (slides.value.length > 0) {
    currentSlide.value = (currentSlide.value + 1) % slides.value.length
  }
}

const previousSlide = () => {
  if (slides.value.length > 0) {
    currentSlide.value = currentSlide.value === 0 ? slides.value.length - 1 : currentSlide.value - 1
  }
}

const hasSlideText = (slide) => {
  return Boolean(
    slide.title ||
    slide.subtitle ||
    slide.description ||
    slide.button_text ||
    slide.button2_text
  )
}

const startAutoplay = () => {
  if (props.sliderEnabled && slides.value.length > 1) {
    autoplayInterval = setInterval(() => {
      nextSlide()
    }, sliderSpeed.value) // Use speed from settings (in milliseconds)
  }
}

const stopAutoplay = () => {
  if (autoplayInterval) {
    clearInterval(autoplayInterval)
    autoplayInterval = null
  }
}

onMounted(async () => {
  await fetchSlides()
  // Restart autoplay with new speed if it was already running
  stopAutoplay()
  startAutoplay()
})

onUnmounted(() => {
  stopAutoplay()
})
</script>
