<template>
  <SeoMeta default-title="About Us" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />
    
    <!-- Hero Section -->
    <section v-if="aboutData?.hero?.enabled !== false" class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            {{ aboutData?.hero?.title || 'About BankingCoaching' }}
          </Heading>
          <p class="text-xl text-gray-100 max-w-3xl mx-auto">
            {{ aboutData?.hero?.description || 'Empowering banking professionals with world-class education and training' }}
          </p>
        </div>
      </Container>
    </section>

    <!-- Mission & Vision Section -->
    <section v-if="aboutData?.missionVisionEnabled !== false" class="py-16 bg-gray-50">
      <Container>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
          <!-- Mission -->
          <div class="bg-white p-8 rounded-lg shadow-lg">
            <div class="w-16 h-16 bg-primary-500 rounded-lg flex items-center justify-center mb-6">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <Heading :level="2" size="2xl" weight="bold" class="mb-4">{{ aboutData?.mission?.title || 'Our Mission' }}</Heading>
            <p class="text-gray-600 leading-relaxed">
              {{ aboutData?.mission?.description || 'To provide comprehensive, accessible, and high-quality banking education that empowers professionals to excel in their careers. We are committed to bridging the gap between theoretical knowledge and practical application in the banking industry.' }}
            </p>
          </div>

          <!-- Vision -->
          <div class="bg-white p-8 rounded-lg shadow-lg">
            <div class="w-16 h-16 bg-secondary-500 rounded-lg flex items-center justify-center mb-6">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </div>
            <Heading :level="2" size="2xl" weight="bold" class="mb-4">{{ aboutData?.vision?.title || 'Our Vision' }}</Heading>
            <p class="text-gray-600 leading-relaxed">
              {{ aboutData?.vision?.description || 'To become the leading platform for banking education globally, recognized for excellence in curriculum design, expert instruction, and student success. We envision a future where every banking professional has access to world-class training.' }}
            </p>
          </div>
        </div>
      </Container>
    </section>

    <!-- At a Glance Section -->
    <section v-if="aboutData?.atAGlance?.enabled !== false && aboutData?.atAGlance?.content" class="py-16 bg-gray-50">
      <Container>
        <div class="grid grid-cols-1 gap-12">
          <div class="bg-white p-8 rounded-lg shadow-lg">
            <Heading :level="2" size="2xl" weight="bold" class="mb-4">{{ aboutData?.atAGlance?.title || 'At a Glance' }}</Heading>
            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed" v-html="aboutData?.atAGlance?.content"></div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Why Choose Us Section -->
    <section v-if="aboutData?.whyChoose?.enabled !== false" class="py-16">
      <Container>
        <div class="text-center mb-12">
          <Heading :level="2" size="3xl" weight="bold" class="mb-4">{{ aboutData?.whyChoose?.title || 'Why Choose BankingCoaching?' }}</Heading>
          <p class="text-gray-600 text-lg max-w-2xl mx-auto">
            {{ aboutData?.whyChoose?.description || 'We offer comprehensive banking education designed to help you succeed in your career' }}
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" v-if="aboutData?.features && aboutData.features.length > 0">
          <div v-for="(feature, index) in aboutData.features" :key="index" class="text-center p-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4"
                 :class="index % 2 === 0 ? 'bg-primary-100' : 'bg-secondary-100'">
              <i :class="[
                 feature.icon || 'ri-graduation-cap-line',
                 'text-4xl',
                 index % 2 === 0 ? 'text-primary-600' : 'text-secondary-600'
              ]"></i>
            </div>
            <Heading :level="3" size="xl" weight="bold" class="mb-2">{{ feature.title }}</Heading>
            <p class="text-gray-600">
              {{ feature.description }}
            </p>
          </div>
        </div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Default features if none provided -->
          <div class="text-center p-6">
            <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
              </svg>
            </div>
            <Heading :level="3" size="xl" weight="bold" class="mb-2">Expert Instructors</Heading>
            <p class="text-gray-600">
              Learn from industry veterans with decades of real-world banking experience
            </p>
          </div>
        </div>
      </Container>
    </section>

    <!-- Stats Section -->
    <section v-if="aboutData?.stats?.enabled !== false && aboutData?.stats?.items && aboutData.stats.items.length > 0" class="py-16 bg-primary-600">
      <Container>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
          <div v-for="(stat, index) in aboutData.stats.items" :key="index">
            <div class="text-4xl font-bold mb-2">{{ stat.value }}</div>
            <div class="text-gray-200">{{ stat.label }}</div>
          </div>
        </div>
      </Container>
    </section>
    <section v-if="aboutData?.stats?.enabled !== false && (!aboutData?.stats?.items || aboutData.stats.items.length === 0)" class="py-16 bg-primary-600">
      <Container>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
          <div>
            <div class="text-4xl font-bold mb-2">50,000+</div>
            <div class="text-gray-200">Students Enrolled</div>
          </div>
          <div>
            <div class="text-4xl font-bold mb-2">100+</div>
            <div class="text-gray-200">Expert Instructors</div>
          </div>
          <div>
            <div class="text-4xl font-bold mb-2">200+</div>
            <div class="text-gray-200">Courses Available</div>
          </div>
          <div>
            <div class="text-4xl font-bold mb-2">95%</div>
            <div class="text-gray-200">Success Rate</div>
          </div>
        </div>
      </Container>
    </section>

    <!-- CTA Section -->
    <section v-if="aboutData?.cta?.enabled !== false" 
             :class="[
               'py-16',
               aboutData?.cta?.backgroundColor || 'bg-gray-50'
             ]">
      <Container>
        <div class="text-center">
          <Heading 
            :level="2" 
            :size="aboutData?.cta?.titleSize || '3xl'" 
            weight="bold" 
            :color="aboutData?.cta?.textColor || 'dark'"
            class="mb-4">
            {{ aboutData?.cta?.title || 'Ready to Start Your Banking Career?' }}
          </Heading>
          <p 
            :class="[
              'text-lg mb-8 max-w-2xl mx-auto',
              aboutData?.cta?.textColor === 'white' ? 'text-gray-100' : 'text-gray-600'
            ]">
            {{ aboutData?.cta?.description || 'Join thousands of professionals who have transformed their careers with our comprehensive banking courses' }}
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center" v-if="aboutData?.cta?.buttons && aboutData.cta.buttons.length > 0">
            <!-- Dynamic buttons array -->
            <Button 
              v-for="(button, index) in aboutData.cta.buttons" 
              :key="index"
              :variant="button.variant || 'primary'" 
              :size="button.size || 'lg'"
              @click="handleButtonClick(button)">
              {{ button.text }}
            </Button>
          </div>
          <div v-else-if="aboutData?.cta?.buttonText || aboutData?.cta?.button2Text" class="flex flex-col sm:flex-row gap-4 justify-center">
            <!-- Dynamic buttons using buttonText/buttonLink pattern (like homepage) -->
            <Button 
              v-if="aboutData?.cta?.buttonText"
              variant="primary" 
              size="lg" 
              @click="router.visit(aboutData.cta.buttonLink || '/courses')">
              {{ aboutData.cta.buttonText }}
            </Button>
            <Button 
              v-if="aboutData?.cta?.button2Text"
              variant="outline" 
              size="lg" 
              @click="router.visit(aboutData.cta.button2Link || '/contact')">
              {{ aboutData.cta.button2Text }}
            </Button>
          </div>
          <div v-else class="flex flex-col sm:flex-row gap-4 justify-center">
            <!-- Default buttons if none provided -->
            <Button variant="primary" size="lg" @click="router.visit('/courses')">
              Browse Courses
            </Button>
            <Button variant="outline" size="lg" @click="router.visit('/contact')">
              Contact Us
            </Button>
          </div>
        </div>
      </Container>
    </section>
    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'

const page = usePage()


const props = defineProps({
  aboutData: {
    type: Object,
    default: () => ({
      hero: { title: '', description: '' },
      mission: { title: '', description: '' },
      vision: { title: '', description: '' },
      atAGlance: { enabled: true, title: 'At a Glance', content: '' },
      whyChoose: { title: '', description: '' },
      features: [],
      stats: [],
      cta: { 
        title: '', 
        description: '',
        enabled: true,
        backgroundColor: 'bg-gray-50',
        textColor: 'dark',
        titleSize: '3xl',
        buttons: [],
        buttonText: '',
        buttonLink: '',
        button2Text: '',
        button2Link: ''
      }
    })
  }
})

const handleButtonClick = (button) => {
  if (button.link) {
    router.visit(button.link)
  } else if (button.action) {
    // Handle custom actions if needed
    if (typeof button.action === 'function') {
      button.action()
    }
  }
}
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

.prose :deep(table) {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1.25em;
  margin-bottom: 1.25em;
}

.prose :deep(table th),
.prose :deep(table td) {
  border: 1px solid #e5e7eb;
  padding: 0.75em;
  text-align: left;
}

.prose :deep(table th) {
  background-color: #f9fafb;
  font-weight: 600;
}

.prose :deep(blockquote) {
  border-left: 4px solid #2563eb;
  padding-left: 1em;
  margin: 1.25em 0;
  font-style: italic;
  color: #6b7280;
}

.prose :deep(img) {
  max-width: 100%;
  height: auto;
  border-radius: 0.5rem;
  margin: 1.25em 0;
}
</style>