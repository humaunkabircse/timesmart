<template>
  <section
    v-if="shortFeatures.enabled !== false && displayFeatures.length > 0"
    class="py-4 sm:py-5 bg-white"
  >
    <Container>
      <div class="flex flex-wrap justify-center gap-2 sm:gap-3">
        <div
          v-for="(feature, index) in displayFeatures"
          :key="index"
          :class="[
            'w-[calc(50%-0.25rem)] md:w-[calc(33.333%-0.34rem)] lg:w-[calc(16.666%-0.42rem)]',
            isHiddenOnMobile(index) ? 'hidden md:block' : 'block',
          ]"
        >
          <component
            :is="feature.link ? 'a' : 'div'"
            :href="feature.link || undefined"
            :style="getFeatureCardStyle(feature)"
            :class="[
              'flex flex-col items-center text-center h-full rounded-lg p-3 sm:p-4 transition-opacity duration-200',
              feature.link ? 'cursor-pointer hover:opacity-90' : '',
            ]"
          >
            <div class="mb-2 sm:mb-3 flex items-center justify-center">
              <i
                :class="[
                  feature.icon || 'ri-file-list-line',
                  'text-2xl sm:text-3xl transition-opacity duration-200',
                ]"
                :style="getFeatureTextStyle(feature)"
              ></i>
            </div>
            <h3
              class="text-xs sm:text-[13px] lg:text-sm font-bold mb-1 leading-snug"
              :style="getFeatureTextStyle(feature)"
            >
              {{ feature.title }}
            </h3>
            <p
              class="text-[11px] sm:text-xs lg:text-xs leading-relaxed opacity-90"
              :style="getFeatureTextStyle(feature)"
            >
              {{ feature.description }}
            </p>
          </component>
        </div>
      </div>

      <div
        v-if="hasMoreOnMobile"
        class="text-center mt-2 md:hidden"
      >
        <Button
          variant="outline"
          size="sm"
          @click="mobileExpanded = true"
        >
          See More
          <i class="ri-arrow-down-s-line ml-1 text-base"></i>
        </Button>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { computed, ref } from 'vue'
import Container from './Container.vue'
import Button from './Button.vue'

const DEFAULT_BG_COLOR = '#f8f9fa'
const DEFAULT_TEXT_COLOR = '#111827'

const props = defineProps({
  shortFeatures: {
    type: Object,
    default: () => ({
      enabled: true,
      features: [],
    }),
  },
})

const mobileExpanded = ref(false)
const MOBILE_INITIAL_COUNT = 2

const displayFeatures = computed(() => {
  const features = props.shortFeatures?.features || []
  return features
    .filter((feature) => feature?.title || feature?.description)
    .slice(0, 6)
})

const hasMoreOnMobile = computed(() => {
  return displayFeatures.value.length > MOBILE_INITIAL_COUNT && !mobileExpanded.value
})

const isHiddenOnMobile = (index) => {
  return index >= MOBILE_INITIAL_COUNT && !mobileExpanded.value
}

const getFeatureCardStyle = (feature) => ({
  backgroundColor: feature?.background_color || DEFAULT_BG_COLOR,
  color: feature?.text_color || DEFAULT_TEXT_COLOR,
})

const getFeatureTextStyle = (feature) => ({
  color: feature?.text_color || DEFAULT_TEXT_COLOR,
})
</script>
