<template>
  <section class="py-6 sm:py-8 bg-gray-50">
    <Container>
      <div class="mb-6">
        <Heading :level="2" size="2xl" weight="bold" class="text-center mb-2">
          Our Location
        </Heading>
        <p class="text-center text-gray-600">
          {{ address }}
        </p>
      </div>
      
      <div class="rounded-lg overflow-hidden shadow-lg">
        <iframe
          :src="mapEmbedUrl"
          width="100%"
          height="450"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="w-full"
        ></iframe>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import Container from './Container.vue'
import Heading from './Heading.vue'

const props = defineProps({
  address: {
    type: String,
    default: '135E, South Komlapur, Motijheel, Dhaka'
  }
})

const mapEmbedUrl = computed(() => {
  // Encode the address for the Google Maps embed URL
  // Using the search query format which doesn't require an API key
  const encodedAddress = encodeURIComponent(props.address)
  return `https://www.google.com/maps?q=${encodedAddress}&output=embed`
})
</script>
