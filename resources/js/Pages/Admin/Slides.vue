<template>
  <div class="container-fluid">
    <!-- start page title -->
    <div class="row">
      <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0">Homepage Slider Management</h4>
          <div class="page-title-right">
            <ol class="breadcrumb m-0">
              <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
              <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
              <li class="breadcrumb-item active">Homepage Slider</li>
            </ol>
          </div>
        </div>
        <p class="text-muted">Manage slides for your homepage hero slider. Only active slides will be displayed on the frontend.</p>
      </div>
    </div>
    <!-- end page title -->

      <!-- Create New Slide Button -->
      <div class="row mb-3">
        <div class="col-12">
          <button
            @click="openCreateModal"
            class="btn btn-primary"
          >
            <i class="ri-add-line me-1"></i> Create New Slide
          </button>
        </div>
      </div>

      <!-- Slides List -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                  <thead>
                    <tr>
                      <th>Order</th>
                      <th>Title</th>
                      <th>Preview</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="slide in slides" :key="slide.id">
                      <td>{{ slide.order }}</td>
                      <td>
                        <div class="fw-semibold">
                          {{ slide.title || 'No Title' }}
                        </div>
                        <div class="text-muted small" v-if="slide.subtitle">
                          {{ slide.subtitle }}
                        </div>
                      </td>
                      <td>
                        <img
                          v-if="slide.background_image_url"
                          :src="slide.background_image_url"
                          alt="Slide preview"
                          class="img-thumbnail"
                          style="max-height: 60px; max-width: 120px; object-fit: cover;"
                        />
                        <span v-else class="text-muted">No image</span>
                      </td>
                      <td>
                        <span
                          :class="[
                            'badge',
                            slide.is_active ? 'bg-success' : 'bg-secondary'
                          ]"
                        >
                          {{ slide.is_active ? 'Active' : 'Inactive' }}
                        </span>
                      </td>
                      <td>
                        <button
                          @click="editSlide(slide)"
                          class="btn btn-sm btn-primary me-1"
                        >
                          <i class="ri-edit-line"></i> Edit
                        </button>
                        <button
                          @click="deleteSlide(slide.id)"
                          class="btn btn-sm btn-danger"
                        >
                          <i class="ri-delete-bin-line"></i> Delete
                        </button>
                      </td>
                    </tr>
                    <tr v-if="slides.length === 0">
                      <td colspan="5" class="text-center text-muted">
                        No slides found. Create your first slide!
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div
        v-if="showModal"
        class="modal fade show"
        style="display: block; background-color: rgba(0,0,0,0.5);"
        @click.self="closeModal"
      >
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                {{ editingSlide ? 'Edit Slide' : 'Create New Slide' }}
              </h5>
              <button type="button" class="btn-close" @click="closeModal"></button>
            </div>
            <div class="modal-body">

              <form @submit.prevent="saveSlide" id="slideForm">
                <!-- Title -->
                <div class="mb-3">
                  <label class="form-label">
                    Title <span class="text-danger">*</span>
                    <small class="text-muted">(Main heading text displayed on the slide)</small>
                  </label>
                  <input
                    v-model="form.title"
                    type="text"
                    required
                    maxlength="255"
                    class="form-control"
                    placeholder="e.g., Master the Art of Banking Excellence"
                  />
                  <small class="form-text text-muted">
                    💡 Tip: Keep it concise and impactful. This is the main headline that grabs attention.
                  </small>
                </div>

                <!-- Subtitle -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Subtitle <span class="text-gray-400">(Optional)</span>
                    <span class="text-xs text-gray-500 font-normal ml-2">(Secondary text, often styled differently)</span>
                  </label>
                  <input
                    v-model="form.subtitle"
                    type="text"
                    maxlength="255"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="e.g., Banking Excellence"
                  />
                  <p class="mt-1 text-xs text-gray-500">
                    💡 Tip: Usually a shorter phrase that complements the title. Can be styled with gradient or different color.
                  </p>
                </div>

                <!-- Description -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description <span class="text-gray-400">(Optional)</span>
                    <span class="text-xs text-gray-500 font-normal ml-2">(Supporting text below the title)</span>
                  </label>
                  <textarea
                    v-model="form.description"
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="e.g., Transform your banking career with our comprehensive coaching programs designed by industry experts."
                  ></textarea>
                  <p class="mt-1 text-xs text-gray-500">
                    💡 Tip: Provide more context about your offering. Keep it engaging and informative.
                  </p>
                </div>

                <!-- Background Image with Cropper -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Background Image <span class="text-red-500">*</span>
                    <span class="text-xs text-gray-500 font-normal ml-2">(Recommended: 1920x1080px or larger, 16:9 aspect ratio)</span>
                  </label>
                  <input
                    type="file"
                    accept="image/*"
                    @change="handleImageChange"
                    ref="fileInput"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                  <p class="mt-1 text-xs text-gray-500">
                    📐 <strong>Image Size Guide:</strong> The slider displays images at full screen height (100vh). Recommended dimensions: <strong>1920x1080px</strong> (16:9 ratio) or larger. The cropper will help you select the exact area that will be visible. Images are displayed with <code>bg-cover</code> and <code>bg-center</code>, so the center portion of your cropped image will be most visible.
                  </p>
                  
                  <!-- Image Cropper -->
                  <div v-if="showCropper" class="mt-4">
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                      <p class="text-sm text-gray-700 mb-2">
                        <strong>📐 Crop Your Image:</strong> Adjust the crop area below. The cropped portion will be used as the slide background. The slider displays images at full screen height, so ensure important content is in the center.
                      </p>
                      <div class="flex gap-2 mb-2">
                        <button
                          type="button"
                          @click="setAspectRatio(16/9)"
                          class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200"
                        >
                          Set 16:9 Ratio
                        </button>
                        <button
                          type="button"
                          @click="resetCropper"
                          class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200"
                        >
                          Reset
                        </button>
                      </div>
                    </div>
                    <div class="flex flex-col md:flex-row gap-4">
                      <div class="flex-1">
                        <img ref="cropperImage" class="max-w-full" />
                      </div>
                      <div class="w-full md:w-64">
                        <p class="text-xs text-gray-600 mb-2 font-semibold">Preview:</p>
                        <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden border-2 border-gray-300">
                          <img ref="previewImage" class="w-full h-full object-cover" />
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                          This preview shows how the cropped area will appear in the slider (16:9 aspect ratio).
                        </p>
                      </div>
                    </div>
                  </div>

                  <!-- Existing Image Preview -->
                  <div v-if="form.imagePreview && !showCropper" class="mt-4">
                    <img
                      :src="form.imagePreview"
                      alt="Preview"
                      class="max-w-full h-48 object-cover rounded-lg border border-gray-300"
                    />
                  </div>
                </div>

                <!-- Button Text -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Button Text <span class="text-gray-400">(Optional)</span>
                    <span class="text-xs text-gray-500 font-normal ml-2">(Text displayed on the call-to-action button)</span>
                  </label>
                  <input
                    v-model="form.button_text"
                    type="text"
                    maxlength="255"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="e.g., Start Your Journey"
                  />
                  <p class="mt-1 text-xs text-gray-500">
                    💡 Tip: Use action-oriented text like "Get Started", "Learn More", "Explore Courses", etc.
                  </p>
                </div>

                <!-- Button Link -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Button Link <span class="text-gray-400">(Optional)</span>
                    <span class="text-xs text-gray-500 font-normal ml-2">(URL where the button should navigate)</span>
                  </label>
                  <input
                    v-model="form.button_link"
                    type="text"
                    maxlength="255"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="e.g., /courses or https://example.com"
                  />
                  <p class="mt-1 text-xs text-gray-500">
                    💡 Tip: Can be a relative path (e.g., /courses) or full URL. Leave empty if you don't want a button.
                  </p>
                </div>

                <!-- Order -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Display Order
                    <span class="text-xs text-gray-500 font-normal ml-2">(Lower numbers appear first)</span>
                  </label>
                  <input
                    v-model.number="form.order"
                    type="number"
                    min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                  <p class="mt-1 text-xs text-gray-500">
                    💡 Tip: Slides are ordered by this number (ascending). Use 0, 1, 2, etc. to control the display sequence.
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
                    Active <span class="text-xs text-gray-500">(Only active slides will be displayed on the homepage)</span>
                  </label>
                </div>

              </form>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                @click="closeModal"
                class="btn btn-secondary"
              >
                Cancel
              </button>
              <button
                type="submit"
                form="slideForm"
                class="btn btn-primary"
                :disabled="loading"
              >
                <span v-if="loading" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                {{ loading ? 'Saving...' : (editingSlide ? 'Update' : 'Create') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue'
import axios from 'axios'
import Cropper from 'cropperjs'

const slides = ref([])
const showModal = ref(false)
const editingSlide = ref(null)
const loading = ref(false)
const showCropper = ref(false)
const cropperImage = ref(null)
const previewImage = ref(null)
const fileInput = ref(null)
let cropper = null

const form = ref({
  title: '',
  subtitle: '',
  description: '',
  background_image: null,
  imagePreview: null,
  button_text: '',
  button_link: '',
  is_active: true,
  order: 0,
})

const fetchSlides = async () => {
  try {
    const response = await axios.get('/api/slides')
    slides.value = response.data
  } catch (error) {
    alert('Error loading slides')
  }
}

const openCreateModal = () => {
  editingSlide.value = null
  resetForm()
  showModal.value = true
}

const editSlide = (slide) => {
  editingSlide.value = slide
  form.value = {
    title: slide.title || '',
    subtitle: slide.subtitle || '',
    description: slide.description || '',
    background_image: null,
    imagePreview: slide.background_image_url || null,
    button_text: slide.button_text || '',
    button_link: slide.button_link || '',
    is_active: slide.is_active,
    order: slide.order || 0,
  }
  showModal.value = true
}

const closeModal = () => {
  destroyCropper()
  showModal.value = false
  editingSlide.value = null
  resetForm()
}

const resetForm = () => {
  form.value = {
    title: '',
    subtitle: '',
    description: '',
    background_image: null,
    imagePreview: null,
    button_text: '',
    button_link: '',
    is_active: true,
    order: 0,
  }
  showCropper.value = false
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

const handleImageChange = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validate file type
  if (!file.type.match('image.*')) {
    alert('Please select an image file')
    return
  }

  // Validate file size (max 10MB)
  if (file.size > 10 * 1024 * 1024) {
    alert('Image size should be less than 10MB')
    return
  }

  // Create preview
  const reader = new FileReader()
  reader.onload = (e) => {
    form.value.imagePreview = e.target.result
    showCropper.value = true
    
    nextTick(() => {
      initCropper(e.target.result)
    })
  }
  reader.readAsDataURL(file)
}

const initCropper = (imageSrc) => {
  destroyCropper()
  
  if (cropperImage.value) {
    cropperImage.value.src = imageSrc
    
    cropper = new Cropper(cropperImage.value, {
      aspectRatio: 16 / 9,
      viewMode: 1,
      dragMode: 'move',
      autoCropArea: 1,
      restore: false,
      guides: true,
      center: true,
      highlight: false,
      cropBoxMovable: true,
      cropBoxResizable: true,
      toggleable: false,
      ready: function() {
        // Update preview when cropper is ready
        updatePreview()
      },
      crop: function() {
        updatePreview()
      }
    })

    // Update preview image
    if (previewImage.value) {
      updatePreview()
    }
  }
}

const updatePreview = () => {
  if (cropper && previewImage.value) {
    const canvas = cropper.getCroppedCanvas({
      width: 1920,
      height: 1080,
    })
    previewImage.value.src = canvas.toDataURL()
  }
}

const setAspectRatio = (ratio) => {
  if (cropper) {
    cropper.setAspectRatio(ratio)
  }
}

const resetCropper = () => {
  if (cropper) {
    cropper.reset()
  }
}

const destroyCropper = () => {
  if (cropper) {
    cropper.destroy()
    cropper = null
  }
  showCropper.value = false
}

const saveSlide = async () => {
  loading.value = true
  try {
    // Get cropped image if cropper is active
    let imageData = null
    if (cropper && showCropper.value) {
      const canvas = cropper.getCroppedCanvas({
        width: 1920,
        height: 1080,
        imageSmoothingEnabled: true,
        imageSmoothingQuality: 'high',
      })
      imageData = canvas.toDataURL('image/jpeg', 0.9)
    } else if (form.value.imagePreview && !editingSlide.value?.background_image_url) {
      // If there's a preview but no cropper (shouldn't happen, but just in case)
      imageData = form.value.imagePreview
    }

    const payload = {
      title: form.value.title || '',
      subtitle: form.value.subtitle || '',
      description: form.value.description || '',
      button_text: form.value.button_text || '',
      button_link: form.value.button_link || '',
      is_active: form.value.is_active ? 1 : 0,
      order: form.value.order || 0,
    }

    // Only include image if it's new or changed
    if (imageData) {
      payload.background_image = imageData
    } else if (editingSlide.value && !showCropper.value) {
      // Keep existing image if not changed
      payload.background_image = editingSlide.value.background_image
    }

    if (editingSlide.value) {
      await axios.put(`/api/slides/${editingSlide.value.id}`, payload)
    } else {
      await axios.post('/api/slides', payload)
    }

    await fetchSlides()
    closeModal()
    alert(editingSlide.value ? 'Slide updated successfully!' : 'Slide created successfully!')
  } catch (error) {
    alert('Error saving slide. Please try again.')
  } finally {
    loading.value = false
  }
}

const deleteSlide = async (id) => {
  if (!confirm('Are you sure you want to delete this slide?')) {
    return
  }

  try {
    await axios.delete(`/api/slides/${id}`)
    await fetchSlides()
    alert('Slide deleted successfully!')
  } catch (error) {
    alert('Error deleting slide. Please try again.')
  }
}

onMounted(() => {
  fetchSlides()
})

onUnmounted(() => {
  destroyCropper()
})
</script>

<style scoped>
/* Additional cropper styles if needed */
</style>

