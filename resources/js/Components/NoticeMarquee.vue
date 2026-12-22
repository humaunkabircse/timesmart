<template>
  <div id="notice-marquee" class="text-white py-2 overflow-hidden" style="display: none;">
    <div class="flex items-center">
      <!-- Icon -->
      <div class="flex-shrink-0 px-4 py-1 z-10">
        <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.135 9.168-3.168M14 17l-3.293-3.293A1 1 0 0010 12H6m8 0h2a2 2 0 012 2v2a2 2 0 01-2 2h-2m-4-4v4m0-4H6"/>
        </svg>
      </div>
      
      <!-- Marquee Content -->
      <div class="flex-1 overflow-hidden relative">
        <div class="marquee-container">
          <div 
            id="marquee-content"
            class="marquee-content flex items-center"
          >
            <!-- Content will be dynamically inserted here -->
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onBeforeUnmount } from 'vue'

let isInitialized = false
let ajaxRequest = null
let settingsRequest = null
let marqueeSettings = {
  speed: 50,
  background_type: 'gradient',
  background_color: '#1ab69d',
  gradient_color_1: '#1ab69d', // Primary color
  gradient_color_2: '#ee4a62', // Secondary color
  text_color: '#ffffff',
  is_enabled: true,
  is_sticky: false
}

onMounted(() => {
  // Use setTimeout to ensure DOM is fully ready
  setTimeout(() => {
    // Prevent multiple initializations
    if (isInitialized) {
      return
    }
    
    // Load jQuery if not already available
    if (typeof jQuery === 'undefined' && typeof window.jQuery === 'undefined') {
      const script = document.createElement('script')
      script.src = 'https://code.jquery.com/jquery-3.7.1.min.js'
      script.integrity = 'sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo='
      script.crossOrigin = 'anonymous'
      script.onload = function() {
        loadSettings()
      }
      document.head.appendChild(script)
    } else {
      loadSettings()
    }
  }, 100)
})

onBeforeUnmount(() => {
  // Cancel any pending AJAX requests
  if (ajaxRequest && typeof ajaxRequest.abort === 'function') {
    ajaxRequest.abort()
  }
  if (settingsRequest && typeof settingsRequest.abort === 'function') {
    settingsRequest.abort()
  }
  
  // Remove resize event listener
  const $ = typeof jQuery !== 'undefined' ? jQuery : window.jQuery
  if ($) {
    $(window).off('resize.marquee')
  }
  
  isInitialized = false
})

function loadSettings() {
  const $ = typeof jQuery !== 'undefined' ? jQuery : window.jQuery
  
  if (!$) {
    return
  }
  
  // Fetch marquee settings from API
  settingsRequest = $.ajax({
    url: '/api/marquee-settings',
    method: 'GET',
    dataType: 'json',
    success: function(settings) {
      if (settings) {
        marqueeSettings = {
          speed: settings.speed || 50,
          background_type: settings.background_type || 'gradient',
          background_color: settings.background_color || '#1ab69d',
          gradient_color_1: settings.gradient_color_1 || '#1ab69d',
          gradient_color_2: settings.gradient_color_2 || '#ee4a62',
          text_color: settings.text_color || '#ffffff',
          is_enabled: settings.is_enabled !== false,
          is_sticky: settings.is_sticky === true || settings.is_sticky === '1' || settings.is_sticky === 1
        }
        applySettings()
      }
      initializeMarquee()
    },
    error: function(xhr, status, error) {
      // Use default settings if API fails
      applySettings()
      initializeMarquee()
    }
  })
}

function calculateHeaderHeight() {
  const header = document.querySelector('header')
  if (header) {
    return header.offsetHeight
  }
  return 0
}

function applySettings() {
  const $ = typeof jQuery !== 'undefined' ? jQuery : window.jQuery
  
  if (!$) {
    return
  }
  
  const $marqueeSection = $('#notice-marquee')
  
  if (!$marqueeSection.length) {
    return
  }
  
  // Apply background style
  if (marqueeSettings.background_type === 'gradient') {
    $marqueeSection.css('background', `linear-gradient(to right, ${marqueeSettings.gradient_color_1}, ${marqueeSettings.gradient_color_2})`)
  } else {
    $marqueeSection.css('background-color', marqueeSettings.background_color)
  }
  
  // Apply text color
  $marqueeSection.css('color', marqueeSettings.text_color)
  
  // Apply sticky positioning if enabled
  if (marqueeSettings.is_sticky && marqueeSettings.is_enabled) {
    const headerHeight = calculateHeaderHeight()
    $marqueeSection.css({
      'position': 'sticky',
      'top': headerHeight + 'px',
      'z-index': '40'
    })
  } else {
    $marqueeSection.css({
      'position': '',
      'top': '',
      'z-index': ''
    })
  }
  
  // Hide if disabled
  if (!marqueeSettings.is_enabled) {
    $marqueeSection.hide()
  }
}

function initializeMarquee() {
  // Prevent multiple initializations
  if (isInitialized) {
    return
  }
  
  const $ = typeof jQuery !== 'undefined' ? jQuery : window.jQuery
  
  if (!$) {
    return
  }
  
  // Wait for DOM to be ready
  $(document).ready(function() {
    // Check if already initialized
    const $marqueeContent = $('#marquee-content')
    if ($marqueeContent.length === 0 || $marqueeContent.data('initialized')) {
      return
    }
    
    // Mark as initialized
    $marqueeContent.data('initialized', true)
    isInitialized = true
    
    function escapeHtml(text) {
      const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      }
      return text.replace(/[&<>"']/g, function(m) { return map[m] })
    }
    
    function renderMarquee(marquees) {
      const $marqueeSection = $('#notice-marquee')
      const $marqueeContent = $('#marquee-content')
      
      if (!marquees || marquees.length === 0) {
        return
      }
      
      // Clear any existing content first
      $marqueeContent.empty()
      
      // Duplicate items for seamless loop (this is intentional for marquee animation)
      const duplicatedMarquees = [...marquees, ...marquees]
      
      // Build HTML content
      let html = ''
      duplicatedMarquees.forEach(function(item, index) {
        const textColor = marqueeSettings.text_color || '#ffffff'
        const itemHtml = item.link 
          ? `<a href="${escapeHtml(item.link)}" class="text-sm md:text-base font-medium whitespace-nowrap px-4 transition-colors" style="color: ${textColor};" target="_blank" rel="noopener noreferrer">${escapeHtml(item.text)}</a>`
          : `<span class="text-sm md:text-base font-medium whitespace-nowrap px-4" style="color: ${textColor};">${escapeHtml(item.text)}</span>`
        
        html += itemHtml
        
        // Add separator except for the last item
        if (index < duplicatedMarquees.length - 1) {
          const separatorColor = marqueeSettings.text_color || '#ffffff'
          html += `<span class="px-2" style="color: ${separatorColor}; opacity: 0.7;">•</span>`
        }
      })
      
      // Set HTML content (this replaces, not appends)
      $marqueeContent.html(html)
      
      // Calculate animation duration based on speed setting
      // Speed is inverse: higher speed = faster = shorter duration
      // Convert speed (10-200) to duration (200-10 seconds)
      // Formula: duration = 210 - speed (so speed 10 = 200s, speed 200 = 10s)
      const baseDuration = 210 - marqueeSettings.speed
      
      // Also consider content length for smoother animation
      const totalLength = marquees.reduce(function(sum, item) {
        return sum + (item.text ? item.text.length : 0)
      }, 0)
      
      // Adjust duration based on content length (longer content needs more time)
      const adjustedDuration = Math.max(10, baseDuration + (totalLength * 0.05))
      
      // Set animation duration
      $marqueeContent.css('animation-duration', adjustedDuration + 's')
      
      // Re-apply settings to ensure they're current
      applySettings()
      
      // Update sticky position on window resize (header height might change)
      if (marqueeSettings.is_sticky) {
        $(window).on('resize.marquee', function() {
          applySettings()
        })
      }
      
      // Show marquee section only if enabled
      if (marqueeSettings.is_enabled) {
        $marqueeSection.show()
      } else {
        $marqueeSection.hide()
      }
    }
    
    // Fetch active marquee items from API
    ajaxRequest = $.ajax({
      url: '/api/marquees/active',
      method: 'GET',
      dataType: 'json',
      success: function(marquees) {
        if (marquees && marquees.length > 0) {
          renderMarquee(marquees)
        }
      },
      error: function(xhr, status, error) {
        // Handle error silently
      }
    })
  })
}
</script>

<style scoped>
.marquee-container {
  width: 100%;
  overflow: hidden;
  position: relative;
}

.marquee-content {
  display: inline-flex;
  animation: marquee linear infinite;
  will-change: transform;
}

@keyframes marquee {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}

/* Pause on hover for better UX */
.marquee-content:hover {
  animation-play-state: paused;
}
</style>
