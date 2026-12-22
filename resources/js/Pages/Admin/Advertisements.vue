<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Advertisement Management</h1>
        <p class="mt-2 text-gray-600">Manage popup advertisements for your home page</p>
      </div>

      <!-- Create New Advertisement Button -->
      <div class="mb-6">
        <button
          @click="openCreateModal"
          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"
        >
          + Create New Advertisement
        </button>
      </div>

      <!-- Advertisements List -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="ad in advertisements" :key="ad.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ ad.title || 'No Title' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500">
                  <span v-if="ad.image && ad.text">Image + Text</span>
                  <span v-else-if="ad.image">Image Only</span>
                  <span v-else-if="ad.text">Text Only</span>
                  <span v-else>Empty</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  :class="[
                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                    ad.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                  ]"
                >
                  {{ ad.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ (ad.display_duration / 1000).toFixed(0) }}s
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="editAdvertisement(ad)"
                  class="text-blue-600 hover:text-blue-900 mr-4"
                >
                  Edit
                </button>
                <button
                  @click="deleteAdvertisement(ad.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </td>
            </tr>
            <tr v-if="advertisements.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                No advertisements found. Create your first advertisement!
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Create/Edit Modal -->
      <Transition
        enter-active-class="transition-opacity duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="showModal"
          class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
          @click.self="closeModal"
        >
          <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">
                {{ editingAd ? 'Edit Advertisement' : 'Create New Advertisement' }}
              </h2>

              <form @submit.prevent="saveAdvertisement" class="space-y-6">
                <!-- Title -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Title (Optional)
                  </label>
                  <input
                    v-model="form.title"
                    type="text"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter advertisement title"
                  />
                </div>

                <!-- Text -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Text Content (Optional)
                  </label>
                  <textarea
                    v-model="form.text"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter advertisement text"
                  ></textarea>
                </div>

                <!-- Image -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Image (Optional)
                  </label>
                  <input
                    type="file"
                    accept="image/*"
                    @change="handleImageChange"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                  <p class="mt-1 text-sm text-gray-500">
                    Supported formats: JPEG, PNG, GIF, WebP (Max 2MB)
                  </p>
                  <div v-if="form.imagePreview || (editingAd && editingAd.image_url)" class="mt-4">
                    <img
                      :src="form.imagePreview || editingAd.image_url"
                      alt="Preview"
                      class="max-w-full h-48 object-cover rounded-lg border border-gray-300"
                    />
                  </div>
                </div>

                <!-- Link -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Link URL (Optional)
                  </label>
                  <input
                    v-model="form.link"
                    type="url"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="https://example.com"
                  />
                </div>

                <!-- Display Duration -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Display Duration (seconds)
                  </label>
                  <input
                    v-model.number="form.display_duration"
                    type="number"
                    min="1"
                    max="30"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                  <p class="mt-1 text-sm text-gray-500">
                    The popup will auto-close after this duration (1-30 seconds)
                  </p>
                </div>

                <!-- Is Active -->
                <div class="flex items-center">
                  <input
                    v-model="form.is_active"
                    type="checkbox"
                    id="is_active"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label for="is_active" class="ml-2 block text-sm text-gray-700">
                    Active (Only active advertisements will be shown)
                  </label>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-4">
                  <button
                    type="button"
                    @click="closeModal"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                  >
                    Cancel
                  </button>
                  <button
                    type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                    :disabled="loading"
                  >
                    {{ loading ? 'Saving...' : (editingAd ? 'Update' : 'Create') }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </Transition>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const advertisements = ref([])
const showModal = ref(false)
const editingAd = ref(null)
const loading = ref(false)

const form = ref({
  title: '',
  text: '',
  image: null,
  imagePreview: null,
  link: '',
  is_active: true,
  display_duration: 5, // seconds
})

const fetchAdvertisements = async () => {
  try {
    const response = await axios.get('/api/advertisements')
    advertisements.value = response.data
  } catch (error) {
    alert('Error loading advertisements')
  }
}

const openCreateModal = () => {
  editingAd.value = null
  resetForm()
  showModal.value = true
}

const editAdvertisement = (ad) => {
  editingAd.value = ad
  form.value = {
    title: ad.title || '',
    text: ad.text || '',
    image: null,
    imagePreview: null,
    link: ad.link || '',
    is_active: ad.is_active,
    display_duration: ad.display_duration ? ad.display_duration / 1000 : 5,
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingAd.value = null
  resetForm()
}

const resetForm = () => {
  form.value = {
    title: '',
    text: '',
    image: null,
    imagePreview: null,
    link: '',
    is_active: true,
    display_duration: 5,
  }
}

const handleImageChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.value.image = file
    // Create preview
    const reader = new FileReader()
    reader.onload = (e) => {
      form.value.imagePreview = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const saveAdvertisement = async () => {
  loading.value = true
  try {
    const formData = new FormData()
    formData.append('title', form.value.title || '')
    formData.append('text', form.value.text || '')
    formData.append('link', form.value.link || '')
    formData.append('is_active', form.value.is_active ? 1 : 0)
    formData.append('display_duration', form.value.display_duration * 1000) // Convert to milliseconds

    if (form.value.image) {
      formData.append('image', form.value.image)
    }

    if (editingAd.value) {
      await axios.put(`/api/advertisements/${editingAd.value.id}`, formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      })
    } else {
      await axios.post('/api/advertisements', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      })
    }

    await fetchAdvertisements()
    closeModal()
    alert(editingAd.value ? 'Advertisement updated successfully!' : 'Advertisement created successfully!')
  } catch (error) {
    alert('Error saving advertisement. Please try again.')
  } finally {
    loading.value = false
  }
}

const deleteAdvertisement = async (id) => {
  if (!confirm('Are you sure you want to delete this advertisement?')) {
    return
  }

  try {
    await axios.delete(`/api/advertisements/${id}`)
    await fetchAdvertisements()
    alert('Advertisement deleted successfully!')
  } catch (error) {
    alert('Error deleting advertisement. Please try again.')
  }
}

onMounted(() => {
  fetchAdvertisements()
})
</script>

