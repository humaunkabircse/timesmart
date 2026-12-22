<template>
  <Head :title="seo?.title || resolvedDefaultTitle">
    <template v-if="seo">
      <meta v-if="seo.description" name="description" :content="seo.description" inertia />
      <meta v-if="seo.keywords" name="keywords" :content="seo.keywords" inertia />
      
      <!-- Open Graph / Facebook -->
      <meta property="og:type" :content="seo.og_type || 'website'" inertia />
      <meta property="og:url" :content="seo.og_url || currentUrl" inertia />
      <meta property="og:title" :content="seo.og_title || seo.title" inertia />
      <meta property="og:description" :content="seo.og_description || seo.description" inertia />
      <meta v-if="seo.og_image" property="og:image" :content="seo.og_image" inertia />
      <meta property="og:site_name" :content="seo.og_site_name || brandName" inertia />

      <!-- Twitter -->
      <meta name="twitter:card" :content="seo.twitter_card || 'summary_large_image'" inertia />
      <meta name="twitter:url" :content="seo.og_url || currentUrl" inertia />
      <meta name="twitter:title" :content="seo.twitter_title || seo.og_title || seo.title" inertia />
      <meta name="twitter:description" :content="seo.twitter_description || seo.og_description || seo.description" inertia />
      <meta v-if="seo.twitter_image || seo.og_image" name="twitter:image" :content="seo.twitter_image || seo.og_image" inertia />
      <meta v-if="seo.twitter_site" name="twitter:site" :content="seo.twitter_site" inertia />
      <meta v-if="seo.twitter_creator" name="twitter:creator" :content="seo.twitter_creator" inertia />
    </template>
  </Head>
</template>

<script setup>
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  defaultTitle: {
    type: String,
    default: ''
  }
})

const page = usePage()
const seo = computed(() => page.props.seo)
const brandName = computed(() => page.props.brandName || page.props.siteName || '')
const resolvedDefaultTitle = computed(() => props.defaultTitle || page.props.seoSiteTitle || brandName.value)
const currentUrl = computed(() => typeof window !== 'undefined' ? window.location.href : '')
</script>
