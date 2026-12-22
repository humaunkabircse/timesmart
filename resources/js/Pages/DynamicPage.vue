<template>
  <SeoMeta :default-title="page.meta_title || page.title" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />
    
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            {{ page.title }}
          </Heading>
        </div>
      </Container>
    </section>

    <!-- Content Section -->
    <section class="py-16">
      <Container>
        <div class="max-w-4xl mx-auto">
          <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
            <div v-if="page.content" class="prose prose-lg max-w-none" v-html="page.content"></div>
            <div v-else class="text-center text-gray-500 py-12">
              <p>No content available for this page.</p>
            </div>
          </div>
        </div>
      </Container>
    </section>
    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Footer from '../Components/Footer.vue'

defineProps({
  page: {
    type: Object,
    required: true,
    default: () => ({
      id: null,
      title: '',
      slug: '',
      content: '',
      meta_title: '',
      meta_description: ''
    })
  }
})
</script>

<style scoped>
.prose {
  color: #374151;
}

.prose :deep(h1),
.prose :deep(h2),
.prose :deep(h3),
.prose :deep(h4),
.prose :deep(h5),
.prose :deep(h6) {
  color: #111827;
  font-weight: 600;
  margin-top: 2em;
  margin-bottom: 1em;
}

.prose :deep(p) {
  margin-bottom: 1.25em;
  line-height: 1.75;
}

.prose :deep(ul),
.prose :deep(ol) {
  margin-top: 1.25em;
  margin-bottom: 1.25em;
  padding-left: 1.625em;
}

.prose :deep(li) {
  margin-top: 0.5em;
  margin-bottom: 0.5em;
}

.prose :deep(strong) {
  font-weight: 600;
  color: #111827;
}

.prose :deep(a) {
  color: #2563eb;
  text-decoration: underline;
}

.prose :deep(a:hover) {
  color: #1d4ed8;
}
</style>
