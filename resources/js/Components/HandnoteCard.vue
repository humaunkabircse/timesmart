<template>
  <div class="bg-white rounded-lg border border-gray-200 hover:border-gray-300 transition-colors">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-100">
      <div class="flex items-center justify-between">
        <Heading :level="3" size="lg" weight="semibold" color="dark">
          {{ handnote.title }}
        </Heading>
        <span class="text-xs text-gray-500 px-2 py-1 rounded bg-gray-50">
          {{ categoryName }}
        </span>
      </div>
    </div>

    <!-- Version Selection -->
    <div class="p-6 space-y-3">
      <!-- English Version -->
      <div v-if="handnote.has_english" 
        class="border rounded-lg p-4 transition-colors"
        :class="isEnglishSelected ? 'border-gray-400 bg-gray-50' : 'border-gray-200 hover:bg-gray-50'">
        <label class="flex items-start cursor-pointer">
          <input
            type="checkbox"
            :checked="isEnglishSelected"
            @change="handleEnglishToggle"
            class="mt-1 w-4 h-4 text-gray-900 border-gray-300 rounded focus:ring-gray-500"
          />
          <div class="ml-4 flex-1">
            <div class="flex items-center justify-between mb-2">
              <div>
                <h4 class="text-sm font-medium text-gray-900">English</h4>
                <p class="text-xs text-gray-500 mt-0.5">
                  {{ type === 'soft-copy' ? 'PDF' : 'Print' }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-lg font-semibold text-gray-900">৳{{ formatPrice(handnote.english_price) }}</p>
              </div>
            </div>
            
            <div v-if="type === 'print-copy' && isEnglishSelected" class="mt-3 pt-3 border-t border-gray-200">
              <label class="block text-xs text-gray-600 mb-2">Copies</label>
              <div class="flex items-center space-x-2">
                <button
                  @click.stop="englishCopies > 1 ? englishCopies-- : null; updateEnglishCart()"
                  class="w-8 h-8 border border-gray-300 rounded hover:bg-gray-100 flex items-center justify-center text-gray-600"
                  :disabled="englishCopies <= 1"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                  </svg>
                </button>
                <input
                  v-model.number="englishCopies"
                  type="number"
                  min="1"
                  @input="updateEnglishCart"
                  class="w-20 px-2 py-1.5 border border-gray-300 rounded text-sm text-center focus:outline-none focus:ring-1 focus:ring-gray-400"
                />
                <button
                  @click.stop="englishCopies++; updateEnglishCart()"
                  class="w-8 h-8 border border-gray-300 rounded hover:bg-gray-100 flex items-center justify-center text-gray-600"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </label>
      </div>

      <!-- Bangla Version -->
      <div v-if="handnote.has_bangla" 
        class="border rounded-lg p-4 transition-colors"
        :class="isBanglaSelected ? 'border-gray-400 bg-gray-50' : 'border-gray-200 hover:bg-gray-50'">
        <label class="flex items-start cursor-pointer">
          <input
            type="checkbox"
            :checked="isBanglaSelected"
            @change="handleBanglaToggle"
            class="mt-1 w-4 h-4 text-gray-900 border-gray-300 rounded focus:ring-gray-500"
          />
          <div class="ml-4 flex-1">
            <div class="flex items-center justify-between mb-2">
              <div>
                <h4 class="text-sm font-medium text-gray-900">Bangla</h4>
                <p class="text-xs text-gray-500 mt-0.5">
                  {{ type === 'soft-copy' ? 'PDF' : 'Print' }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-lg font-semibold text-gray-900">৳{{ formatPrice(handnote.bangla_price) }}</p>
              </div>
            </div>
            
            <div v-if="type === 'print-copy' && isBanglaSelected" class="mt-3 pt-3 border-t border-gray-200">
              <label class="block text-xs text-gray-600 mb-2">Copies</label>
              <div class="flex items-center space-x-2">
                <button
                  @click.stop="banglaCopies > 1 ? banglaCopies-- : null; updateBanglaCart()"
                  class="w-8 h-8 border border-gray-300 rounded hover:bg-gray-100 flex items-center justify-center text-gray-600"
                  :disabled="banglaCopies <= 1"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                  </svg>
                </button>
                <input
                  v-model.number="banglaCopies"
                  type="number"
                  min="1"
                  @input="updateBanglaCart"
                  class="w-20 px-2 py-1.5 border border-gray-300 rounded text-sm text-center focus:outline-none focus:ring-1 focus:ring-gray-400"
                />
                <button
                  @click.stop="banglaCopies++; updateBanglaCart()"
                  class="w-8 h-8 border border-gray-300 rounded hover:bg-gray-100 flex items-center justify-center text-gray-600"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </label>
      </div>

      <div v-if="!handnote.has_english && !handnote.has_bangla" class="text-center py-8 text-gray-400 text-sm">
        No versions available
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import axios from 'axios'
import Heading from './Heading.vue'

const props = defineProps({
  handnote: {
    type: Object,
    required: true
  },
  type: {
    type: String,
    required: true
  },
  selectedVersions: {
    type: Object,
    default: () => ({})
  }
})

const emit = defineEmits(['selection-changed'])

const englishCopies = ref(1)
const banglaCopies = ref(1)

const categoryName = computed(() => props.handnote.category_name || 'Uncategorized')

const isEnglishSelected = computed(() => {
  const key = getEnglishKey()
  return props.selectedVersions[key] !== undefined
})

const isBanglaSelected = computed(() => {
  const key = getBanglaKey()
  return props.selectedVersions[key] !== undefined
})

const formatPrice = (price) => {
  if (!price) return '0.00'
  return parseFloat(price).toFixed(2)
}

const getEnglishKey = () => {
  return `${props.handnote.id}_english`
}

const getBanglaKey = () => {
  return `${props.handnote.id}_bangla`
}

const handleEnglishToggle = async (event) => {
  const isSelected = event.target.checked
  const quantity = props.type === 'print-copy' ? englishCopies.value : 1
  
  if (isSelected) {
    await addToCart('english', quantity)
  } else {
    await removeFromCart('english')
  }
}

const handleBanglaToggle = async (event) => {
  const isSelected = event.target.checked
  const quantity = props.type === 'print-copy' ? banglaCopies.value : 1
  
  if (isSelected) {
    await addToCart('bangla', quantity)
  } else {
    await removeFromCart('bangla')
  }
}

const updateEnglishCart = async () => {
  if (isEnglishSelected.value && englishCopies.value >= 1) {
    await updateCartItem('english', englishCopies.value)
  }
}

const updateBanglaCart = async () => {
  if (isBanglaSelected.value && banglaCopies.value >= 1) {
    await updateCartItem('bangla', banglaCopies.value)
  }
}

const addToCart = async (version, quantity) => {
  const isSoftCopy = props.type === 'soft-copy'
  const itemType = isSoftCopy ? 'soft-copy-handnote' : 'print-copy-handnote'
  const price = version === 'english' ? props.handnote.english_price : props.handnote.bangla_price
  
  const metadata = {
    version: version,
    handnote_id: props.handnote.id,
    handnote_title: props.handnote.title,
    category_name: categoryName.value,
  }

  if (isSoftCopy) {
    metadata.book_type = 'soft_copy'
  } else {
    metadata.copies = quantity
  }

  try {
    const cartResponse = await axios.get('/api/cart')
    const cartItems = cartResponse.data.items || []
    const existingItem = cartItems.find(item => {
      return item.metadata?.handnote_id === props.handnote.id && 
             item.metadata?.version === version &&
             item.item_type === itemType
    })
    
    if (existingItem) {
      await axios.post('/api/cart/remove', { key: existingItem.key })
    }
    
    await axios.post('/api/cart/add', {
      item_type: itemType,
      item_id: props.handnote.id,
      item_title: `${props.handnote.title} (${version === 'english' ? 'English' : 'Bangla'})`,
      item_image: null,
      price: price,
      quantity: quantity,
      metadata: metadata
    })
    
    emit('selection-changed')
    window.dispatchEvent(new CustomEvent('cart-updated'))
  } catch (error) {
    console.error('Error adding to cart:', error)
  }
}

const removeFromCart = async (version) => {
  try {
    const cartResponse = await axios.get('/api/cart')
    const cartItems = cartResponse.data.items || []
    
    const item = cartItems.find(item => {
      return item.metadata?.handnote_id === props.handnote.id && 
             item.metadata?.version === version &&
             item.item_type === (props.type === 'soft-copy' ? 'soft-copy-handnote' : 'print-copy-handnote')
    })
    
    if (item) {
      await axios.post('/api/cart/remove', {
        key: item.key
      })
      
      emit('selection-changed')
      window.dispatchEvent(new CustomEvent('cart-updated'))
    }
  } catch (error) {
    console.error('Error removing from cart:', error)
  }
}

const updateCartItem = async (version, quantity) => {
  try {
    const cartResponse = await axios.get('/api/cart')
    const cartItems = cartResponse.data.items || []
    
    const item = cartItems.find(item => {
      return item.metadata?.handnote_id === props.handnote.id && 
             item.metadata?.version === version &&
             item.item_type === (props.type === 'soft-copy' ? 'soft-copy-handnote' : 'print-copy-handnote')
    })
    
    if (item) {
      await axios.post('/api/cart/update', {
        key: item.key,
        quantity: quantity
      })
      
      emit('selection-changed')
      window.dispatchEvent(new CustomEvent('cart-updated'))
    }
  } catch (error) {
    console.error('Error updating cart:', error)
  }
}

watch(() => props.selectedVersions, (newVal) => {
  const englishKey = getEnglishKey()
  const banglaKey = getBanglaKey()
  
  if (newVal[englishKey] !== undefined) {
    englishCopies.value = newVal[englishKey].quantity || 1
  }
  
  if (newVal[banglaKey] !== undefined) {
    banglaCopies.value = newVal[banglaKey].quantity || 1
  }
}, { deep: true })
</script>
