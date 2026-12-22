<template>
  <SeoMeta :default-title="handnoteData.title" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />

    <!-- Handnote Hero Section -->
    <section v-if="handnoteData.show_hero_section !== false" class="relative py-8 md:py-12 lg:py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 lg:gap-12 items-center">
          <!-- Handnote Thumbnail -->
          <div class="relative order-2 lg:order-1">
            <img
              v-if="handnoteData.thumbnail"
              :src="handnoteData.thumbnail"
              :alt="handnoteData.title"
              class="rounded-lg shadow-2xl w-full h-auto"
            />
            <div v-else class="w-full h-48 md:h-64 bg-gray-200 rounded-lg flex items-center justify-center">
              <svg class="w-16 h-16 md:w-24 md:h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
          </div>

          <!-- Handnote Info -->
          <div class="text-white order-1 lg:order-2">
            <Heading :level="1" size="2xl" weight="bold" color="white" class="mb-3 md:mb-4 text-xl md:text-2xl lg:text-3xl">
              {{ handnoteData.title }}
            </Heading>

            <!-- Price Display -->
            <div class="mb-6 md:mb-8">
              <div class="flex items-baseline mb-4 md:mb-6">
                <span class="text-3xl md:text-4xl lg:text-5xl font-bold">
                  <template v-if="calculatedPrice === 0">
                    Free
                  </template>
                  <template v-else>
                    ৳{{ formatPrice(calculatedPrice) }}
                  </template>
                </span>
              </div>
              <div class="flex gap-4">
                <Button variant="secondary" size="lg" class="flex-1 text-sm md:text-base" @click="purchaseNow" :disabled="selectedBooks.length === 0 || addingToCart || purchasing">
                  {{ purchasing ? 'Processing...' : 'Purchase Now' }}
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Handnote Details Content -->
    <Container>
      <div class="py-8 md:py-12 lg:py-16 pb-24 md:pb-28 lg:pb-16">
        <!-- Mobile Floating Price Summary -->
        <div class="lg:hidden fixed bottom-0 left-0 right-0 z-50 px-4 pb-4 pt-2 bg-gradient-to-t from-white via-white to-transparent">
          <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-4 shadow-2xl border-2 border-primary-400 max-w-2xl mx-auto">
            <div class="flex items-center justify-between mb-3">
              <div class="flex-1">
                <div class="text-base md:text-lg font-bold text-white">Total: ৳{{ formatPrice(calculatedPrice) }}</div>
                <div v-if="selectedBooks.length > 0" class="text-xs text-yellow-200 mt-1">
                  {{ selectedBooks.length }} {{ selectedBooks.length === 1 ? 'Item' : 'Items' }} with {{ getTotalQuantity() }} {{ getTotalQuantity() === 1 ? 'Copy' : 'Copies' }}
                </div>
                <div v-else class="text-xs text-yellow-200">Select books</div>
              </div>
            </div>
            <div v-if="hasPhysicalProduct && selectedBooks.length > 0" class="mb-3 px-2">
              <div class="text-xs text-yellow-100 bg-yellow-500 bg-opacity-20 rounded p-2 border border-yellow-300 border-opacity-30">
                <span class="font-semibold mb-1">Delivery Time: </span>
                <span>Inside Dhaka: 36 hours & Outside Dhaka: 72 hours</span>
              </div>
            </div>
            <Button variant="secondary" size="lg" class="w-full text-base font-semibold py-3" @click="purchaseNow" :disabled="selectedBooks.length === 0 || addingToCart || purchasing">
              {{ purchasing ? 'Processing...' : 'Purchase Now' }}
            </Button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
          <!-- Main Content -->
          <div class="lg:col-span-3">
            <!-- Book Selection -->
            <section class="mb-8 md:mb-12">
              <div class="bg-gradient-to-br from-primary-50 to-blue-50 rounded-lg border border-primary-200">
                <!-- Sticky Header -->
                <div 
                  ref="stickyBookHeader"
                  class="sticky z-10 bg-gradient-to-br from-primary-50 to-blue-50 px-4 md:px-6 pt-4 md:pt-6 pb-3 md:pb-4 border-b border-primary-200 shadow-sm rounded-t-lg"
                  :style="{ top: `${stickyHeaderTop}px` }"
                >
                  <Heading :level="2" size="lg" weight="bold" color="dark" class="mb-1 md:mb-2 text-lg md:text-xl">
                    Select Books
                  </Heading>
                  <p class="text-xs md:text-sm text-gray-600">Choose your preferred book type and version.</p>
                </div>

                <!-- Books Selection (Normal scrollable content) -->
                <div class="p-4 md:p-6">
                  <div class="space-y-6">
                    <!-- Print Copy Books -->
                    <div v-if="handnoteData.books?.print_copy && handnoteData.books.print_copy.length > 0" class="bg-white rounded-lg p-3 md:p-4 border border-gray-200">
                      <Heading :level="3" size="md" weight="bold" color="dark" class="mb-3 md:mb-4 text-base md:text-lg">
                        Print Copy Books
                      </Heading>
                      <div class="space-y-3">
                        <div
                          v-for="(book, bookIndex) in handnoteData.books.print_copy"
                          :key="`print-book-${book.id}`"
                          class="bg-white rounded-lg p-3 md:p-4 border transition-all"
                          :class="hasAnyVersionSelected('print_copy', book.id) ? 'border-primary-500 shadow-sm' : 'border-gray-200'"
                        >
                          <!-- Book Header - Clickable to expand/collapse -->
                          <button
                            type="button"
                            @click="toggleBookExpansion('print_copy', book.id)"
                            class="w-full flex items-center justify-between mb-2 md:mb-3 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 rounded-lg p-1 -m-1"
                          >
                            <Heading :level="4" size="sm" weight="bold" color="dark" class="text-sm md:text-base">
                              {{ book.name }}
                            </Heading>
                            <svg 
                              class="w-5 h-5 text-gray-500 transition-transform flex-shrink-0 ml-2"
                              :class="{ 'rotate-180': isBookExpanded('print_copy', book.id) }"
                              fill="none" 
                              stroke="currentColor" 
                              viewBox="0 0 24 24"
                            >
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                          </button>
                          <!-- Versions - Only show when expanded or has selected versions -->
                          <div v-if="isBookExpanded('print_copy', book.id)" class="grid grid-cols-1 gap-2 mt-2">
                            <div
                              v-for="(version, versionKey) in book.versions"
                              :key="`print-${book.id}-${versionKey}`"
                              class="relative"
                            >
                              <input
                                type="checkbox"
                                :id="`book-print-${book.id}-${versionKey}`"
                                :checked="isBookSelected('print_copy', book.id, versionKey)"
                                @change="toggleBook('print_copy', book.id, versionKey, version, book.name)"
                                class="peer sr-only"
                              />
                              <label
                                :for="`book-print-${book.id}-${versionKey}`"
                                class="flex items-center justify-between p-3 md:p-3 border rounded-lg cursor-pointer transition-all touch-manipulation"
                                :class="isBookSelected('print_copy', book.id, versionKey)
                                  ? 'border-primary-500 bg-primary-50'
                                  : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50 active:bg-gray-100'"
                              >
                                <div class="flex items-center flex-1 min-w-0">
                                  <div class="w-5 h-5 rounded border-2 mr-3 flex items-center justify-center flex-shrink-0"
                                    :class="isBookSelected('print_copy', book.id, versionKey)
                                      ? 'border-primary-500 bg-primary-500'
                                      : 'border-gray-300'"
                                  >
                                    <svg v-if="isBookSelected('print_copy', book.id, versionKey)" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                      <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                  </div>
                                  <div class="flex-1 min-w-0">
                                    <div class="text-sm md:text-sm font-semibold text-gray-900">{{ versionKey.charAt(0).toUpperCase() + versionKey.slice(1) }} Version</div>
                                    <div class="text-xs text-gray-600">৳{{ formatPrice(version.price) }} per copy</div>
                                  </div>
                                </div>
                                <button
                                  v-if="version.sample_copy_url"
                                  type="button"
                                  @click.stop="openSampleCopy(version.sample_copy_url, book.name, versionKey)"
                                  class="mx-2 px-3 py-1.5 text-xs sm:text-sm font-medium border border-primary-500 rounded-md bg-white hover:bg-primary-50 text-gray-800 flex-shrink-0 whitespace-nowrap"
                                >
                                  Sample copy
                                </button>
                                <div class="flex items-center gap-2 ml-2 flex-shrink-0" @click.stop>
                                  <input
                                    v-if="isBookSelected('print_copy', book.id, versionKey)"
                                    type="number"
                                    :value="getQuantity('print_copy', book.id, versionKey)"
                                    @input="updateQuantity('print_copy', book.id, versionKey, $event.target.value)"
                                    @blur="ensureMinimumQuantity('print_copy', book.id, versionKey)"
                                    @click.stop
                                    min="1"
                                    max="100"
                                    class="w-16 px-2 py-1.5 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 touch-manipulation text-center"
                                  />
                                  <span v-if="isBookSelected('print_copy', book.id, versionKey)" class="text-primary-600 font-bold text-sm md:text-base">
                                    = ৳{{ formatPrice(getQuantity('print_copy', book.id, versionKey) * version.price) }}
                                  </span>
                                  <span v-else class="text-primary-600 font-bold text-sm md:text-base">৳{{ formatPrice(version.price) }}</span>
                                </div>
                              </label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Soft Copy Books -->
                    <div v-if="handnoteData.books?.soft_copy && handnoteData.books.soft_copy.length > 0" class="bg-white rounded-lg p-3 md:p-4 border border-gray-200">
                      <Heading :level="3" size="md" weight="bold" color="dark" class="mb-3 md:mb-4 text-base md:text-lg">
                        Read Only PDF Books
                      </Heading>
                      <div class="space-y-3">
                        <div
                          v-for="(book, bookIndex) in handnoteData.books.soft_copy"
                          :key="`soft-book-${book.id}`"
                          class="bg-white rounded-lg p-3 md:p-4 border transition-all"
                          :class="hasAnyVersionSelected('soft_copy', book.id) ? 'border-primary-500 shadow-sm' : 'border-gray-200'"
                        >
                          <!-- Book Header - Clickable to expand/collapse -->
                          <button
                            type="button"
                            @click="toggleBookExpansion('soft_copy', book.id)"
                            class="w-full flex items-center justify-between mb-2 md:mb-3 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 rounded-lg p-1 -m-1"
                          >
                            <Heading :level="4" size="sm" weight="bold" color="dark" class="text-sm md:text-base">
                              {{ book.name }}
                            </Heading>
                            <svg 
                              class="w-5 h-5 text-gray-500 transition-transform flex-shrink-0 ml-2"
                              :class="{ 'rotate-180': isBookExpanded('soft_copy', book.id) }"
                              fill="none" 
                              stroke="currentColor" 
                              viewBox="0 0 24 24"
                            >
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                          </button>
                          <!-- Versions - Only show when expanded or has selected versions -->
                          <div v-if="isBookExpanded('soft_copy', book.id)" class="grid grid-cols-1 gap-2 mt-2">
                            <div
                              v-for="(version, versionKey) in book.versions"
                              :key="`soft-${book.id}-${versionKey}`"
                              class="relative"
                            >
                              <input
                                type="checkbox"
                                :id="`book-soft-${book.id}-${versionKey}`"
                                :checked="isBookSelected('soft_copy', book.id, versionKey)"
                                @change="toggleBook('soft_copy', book.id, versionKey, version, book.name)"
                                class="peer sr-only"
                              />
                              <label
                                :for="`book-soft-${book.id}-${versionKey}`"
                                class="flex items-center justify-between p-3 md:p-3 border rounded-lg cursor-pointer transition-all touch-manipulation"
                                :class="isBookSelected('soft_copy', book.id, versionKey)
                                  ? 'border-primary-500 bg-primary-50'
                                  : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50 active:bg-gray-100'"
                              >
                                <div class="flex items-center flex-1 min-w-0">
                                  <div class="w-5 h-5 rounded border-2 mr-3 flex items-center justify-center flex-shrink-0"
                                    :class="isBookSelected('soft_copy', book.id, versionKey)
                                      ? 'border-primary-500 bg-primary-500'
                                      : 'border-gray-300'"
                                  >
                                    <svg v-if="isBookSelected('soft_copy', book.id, versionKey)" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                      <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                  </div>
                                  <div class="flex-1 min-w-0">
                                    <div class="text-sm md:text-sm font-semibold text-gray-900">{{ versionKey.charAt(0).toUpperCase() + versionKey.slice(1) }} Version</div>
                                  </div>
                                </div>
                                <button
                                  v-if="version.sample_copy_url"
                                  type="button"
                                  @click.stop="openSampleCopy(version.sample_copy_url, book.name, versionKey)"
                                  class="mx-2 px-3 py-1.5 text-xs sm:text-sm font-medium border border-primary-500 rounded-md bg-white hover:bg-primary-50 text-gray-800 flex-shrink-0 whitespace-nowrap"
                                >
                                  Sample copy
                                </button>
                                <span class="text-primary-600 font-bold text-sm md:text-base ml-2 flex-shrink-0">৳{{ formatPrice(version.price) }}</span>
                              </label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!handnoteData.books || (Object.keys(handnoteData.books).length === 0)" class="text-center py-8 text-gray-500">
                      No books available for this handnote.
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <!-- Right Sidebar - Sticky/Fixed Price Summary -->
          <div class="lg:col-span-1 hidden lg:block" ref="orderSummaryColumn">
            <div ref="stickyPriceSummary" class="space-y-6 z-40" :style="orderSummaryStyle">
              <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-6 shadow-xl border-2 border-primary-400">
                <Heading :level="3" size="xl" weight="bold" color="white" class="mb-4 text-center">
                  Order Summary
                </Heading>

                <div class="bg-white rounded-lg p-5 mb-4">
                  <div v-if="selectedBooks.length === 0" class="text-center py-4">
                    <div class="text-sm text-gray-400 italic">No items selected</div>
                  </div>
                  <div v-else class="text-center">
                    <div class="text-2xl font-bold text-gray-900 mb-2">
                      {{ selectedBooks.length }} {{ selectedBooks.length === 1 ? 'Item' : 'Items' }}
                    </div>
                    <div class="text-lg text-gray-600">
                      with {{ getTotalQuantity() }} {{ getTotalQuantity() === 1 ? 'Copy' : 'Copies' }} selected
                    </div>
                  </div>
                </div>

                <div class="bg-white rounded-lg p-5 border-2 border-primary-300">
                  <div class="text-center mb-3">
                    <div class="text-sm font-semibold text-gray-600 mb-1">Total Price</div>
                    <div class="text-4xl font-bold text-primary-600">৳{{ formatPrice(calculatedPrice) }}</div>
                  </div>
                  <div v-if="selectedBooks.length === 0" class="text-xs text-yellow-600 text-center">
                    Select books to see price
                  </div>
                </div>

                <!-- Delivery Time Note -->
                <div v-if="hasPhysicalProduct && selectedBooks.length > 0" class="mb-4">
                  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <span class="text-xs font-semibold text-yellow-800 mb-1">Delivery Time: </span>
                    <span class="text-xs text-yellow-700">Inside Dhaka: 36 hours & Outside Dhaka: 72 hours</span>
                  </div>
                </div>

                <!-- Action Button -->
                <div class="mt-4">
                  <Button variant="secondary" size="lg" class="w-full" :disabled="selectedBooks.length === 0 || addingToCart || purchasing" @click="purchaseNow">
                    {{ purchasing ? 'Processing...' : 'Purchase Now' }}
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />

    <!-- Sample Copy Modal -->
    <div v-if="showSampleModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" @click.self="closeSampleModal">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col">
        <div class="flex items-center justify-between p-4 border-b">
          <Heading :level="3" size="lg" weight="bold" color="dark" class="pr-4 line-clamp-2">
            {{ sampleModalTitle }}
          </Heading>
          <button
            type="button"
            @click="closeSampleModal"
            class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg flex-shrink-0"
            aria-label="Close sample copy preview"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="flex-1 p-4 min-h-0">
          <iframe
            v-if="samplePdfViewerUrl"
            :src="samplePdfViewerUrl"
            class="w-full h-full border border-gray-200 rounded-lg"
            title="Sample copy preview"
          ></iframe>
        </div>
      </div>
    </div>

    <!-- Registration Modal -->
    <div v-if="showRegistrationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 md:p-6" @click.self="showRegistrationModal = false">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="p-4 md:p-6">
          <!-- Header -->
          <div class="text-center mb-6">
            <Heading :level="2" size="xl" weight="bold" color="dark" class="mb-2">
              Give Basic Information
            </Heading>
            <p class="text-sm text-gray-600">Provide your details to proceed with purchase</p>
          </div>

          <!-- Registration Form -->
          <form @submit.prevent="handleRegistration" class="space-y-4">
            <!-- Full Name -->
            <div>
              <label for="reg-name" class="block text-sm font-semibold text-gray-700 mb-1">
                Full Name <span class="text-red-500">*</span>
              </label>
              <input
                id="reg-name"
                v-model="registrationForm.name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="Enter your full name"
              />
            </div>

            <!-- Phone and Email Row -->
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label for="reg-phone" class="block text-sm font-semibold text-gray-700 mb-1">
                  Phone Number <span class="text-red-500">*</span>
                </label>
                <input
                  id="reg-phone"
                  v-model="registrationForm.phone"
                  type="tel"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  placeholder="01XXXXXXXXX"
                />
              </div>
              <div>
                <label for="reg-email" class="block text-sm font-semibold text-gray-700 mb-1">
                  Email Address <span class="text-gray-500 text-xs">(Optional)</span>
                </label>
                <input
                  id="reg-email"
                  v-model="registrationForm.email"
                  type="email"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  placeholder="your.email@example.com"
                />
              </div>
            </div>

            <!-- Address -->
            <div>
              <label for="reg-address" class="block text-sm font-semibold text-gray-700 mb-1">
                Address <span class="text-red-500">*</span>
              </label>
              <textarea
                id="reg-address"
                v-model="registrationForm.address"
                required
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="Enter your full address"
              ></textarea>
            </div>

            <!-- Error Message -->
            <div v-if="registrationError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
              {{ registrationError }}
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
              <Button
                type="button"
                variant="outline"
                size="md"
                class="flex-1"
                @click="showRegistrationModal = false"
                :disabled="registering"
              >
                Cancel
              </Button>
              <Button
                type="submit"
                variant="primary"
                size="md"
                class="flex-1"
                :disabled="registering"
              >
                {{ registering ? 'Registering...' : 'Submit' }}
              </Button>
            </div>

            <!-- Sign In Link -->
            <div class="text-center pt-3 border-t">
              <p class="text-sm text-gray-600 mb-2">Already have an account?</p>
              <a href="/login" class="text-primary-600 hover:text-primary-700 font-semibold text-sm">
                Sign In to Your Account
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { router, Head, usePage } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import axios from 'axios'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import {
  trackViewItem,
  trackSelectItem,
  trackAddToCart,
  trackBeginCheckout,
  metaViewContent,
  metaAddToCart,
  metaInitiateCheckout,
} from '../analytics'

const page = usePage()
const handnoteData = computed(() => page.props.handnote || {})
const user = computed(() => page.props.auth?.user)
const isLoggedIn = computed(() => !!user.value)


const selectedBooks = ref([])
const addingToCart = ref(false)
const purchasing = ref(false)
const showRegistrationModal = ref(false)
const registering = ref(false)
const registrationError = ref('')
const expandedBooks = ref({}) // Track which books are expanded to show versions
const showSampleModal = ref(false)
const sampleModalTitle = ref('')
const samplePdfViewerUrl = ref(null)

// Sticky system refs
const stickyPriceSummary = ref(null)
const orderSummaryColumn = ref(null)
const stickyBookHeader = ref(null)
const stickyHeaderTop = ref(0)
const orderSummaryLeft = ref(0)
const orderSummaryWidth = ref(300)
const isOrderSummaryFixed = ref(false)

const registrationForm = ref({
  name: '',
  phone: '',
  email: '',
  address: ''
})

// Computed style for Order Summary - switches between relative and fixed
const orderSummaryStyle = computed(() => {
  if (isOrderSummaryFixed.value) {
    return {
      position: 'fixed',
      top: `${stickyHeaderTop.value}px`,
      left: `${orderSummaryLeft.value}px`,
      width: `${orderSummaryWidth.value}px`
    }
  }
  return {
    position: 'relative'
  }
})

// Calculate header height for sticky header offset
const calculateHeaderHeight = () => {
  if (typeof window === 'undefined') return 0
  
  const header = document.querySelector('header')
  if (header) {
    return header.offsetHeight
  }
  return 0
}

// Update Order Summary position based on grid column
const updateOrderSummaryPosition = () => {
  if (typeof window === 'undefined' || !orderSummaryColumn.value) return
  
  const columnRect = orderSummaryColumn.value.getBoundingClientRect()
  orderSummaryLeft.value = columnRect.left
  orderSummaryWidth.value = columnRect.width
}

// Check if Order Summary should be fixed based on scroll position
const updateOrderSummaryFixed = () => {
  if (typeof window === 'undefined' || !orderSummaryColumn.value) return
  
  const columnRect = orderSummaryColumn.value.getBoundingClientRect()
  const headerHeight = stickyHeaderTop.value
  
  // If the column top is at or above the header bottom, fix it
  if (columnRect.top <= headerHeight) {
    if (!isOrderSummaryFixed.value) {
      isOrderSummaryFixed.value = true
      updateOrderSummaryPosition()
    }
  } else {
    isOrderSummaryFixed.value = false
  }
}

// Check if any version of a book is selected
const hasAnyVersionSelected = (type, bookId) => {
  return selectedBooks.value.some(book => book.type === type && book.bookId === bookId)
}

// Toggle book expansion to show/hide versions
const toggleBookExpansion = (type, bookId) => {
  const key = `${type}-${bookId}`
  expandedBooks.value[key] = !expandedBooks.value[key]
}

// Check if book is expanded (versions should be visible)
const isBookExpanded = (type, bookId) => {
  const key = `${type}-${bookId}`
  // Show versions if expanded OR if any version is selected
  return expandedBooks.value[key] || hasAnyVersionSelected(type, bookId)
}

// Event handlers for resize and scroll
let handleResize = null
let handleScroll = null

const calculatedPrice = computed(() => {
  return selectedBooks.value.reduce((total, book) => total + book.totalPrice, 0)
})

// Check if order has physical products (print copy books)
const hasPhysicalProduct = computed(() => {
  return selectedBooks.value.some(book => book.type === 'print_copy')
})

const isBookSelected = (type, bookId, version) => {
  return selectedBooks.value.some(book => 
    book.type === type && book.bookId === bookId && book.version === version
  )
}

const getQuantity = (type, bookId, version) => {
  const book = selectedBooks.value.find(b => 
    b.type === type && b.bookId === bookId && b.version === version
  )
  return book ? book.quantity : 1
}

const toggleBook = (type, bookId, version, versionData, bookName) => {
  const index = selectedBooks.value.findIndex(b => 
    b.type === type && b.bookId === bookId && b.version === version
  )
  if (index > -1) {
    selectedBooks.value.splice(index, 1)
  } else {
    selectedBooks.value.push({
      id: versionData.id,
      bookId: bookId,
      bookName: bookName,
      type: type,
      version: version,
      price: versionData.price,
      quantity: type === 'print_copy' ? 1 : 1, // Print copies can have quantity > 1
      totalPrice: versionData.price,
    })
    // Auto-expand book when a version is selected
    const key = `${type}-${bookId}`
    if (!expandedBooks.value[key]) {
      expandedBooks.value[key] = true
    }

    const analyticsItem = {
      item_id: versionData.id,
      item_name: bookName,
      item_category: 'handnote-book',
      item_variant: `${type}/${version}`,
      price: versionData.price,
      quantity: 1,
    }
    trackSelectItem({
      itemListId: 'handnote_versions',
      itemListName: handnoteData.value.title,
      items: [analyticsItem],
    })
    metaViewContent({
      items: [analyticsItem],
      value: versionData.price,
      contentName: bookName,
    })
  }
}

const updateQuantity = (type, bookId, version, quantity) => {
  const index = selectedBooks.value.findIndex(b => 
    b.type === type && b.bookId === bookId && b.version === version
  )
  if (index > -1) {
    const qty = Math.max(1, Math.min(100, parseInt(quantity) || 1))
    const book = selectedBooks.value[index]
    book.quantity = qty
    book.totalPrice = book.price * qty
  }
}

const ensureMinimumQuantity = (type, bookId, version) => {
  const index = selectedBooks.value.findIndex(b => 
    b.type === type && b.bookId === bookId && b.version === version
  )
  if (index > -1) {
    const book = selectedBooks.value[index]
    if (book.quantity < 1) {
      book.quantity = 1
      book.totalPrice = book.price * 1
    }
  }
}

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-BD').format(price)
}

const getPdfViewerUrl = (fileUrl) => {
  if (!fileUrl) return null
  return fileUrl
}

const openSampleCopy = (url, bookName, versionKey) => {
  sampleModalTitle.value = `${bookName} — ${versionKey.charAt(0).toUpperCase() + versionKey.slice(1)} Sample Copy`
  samplePdfViewerUrl.value = getPdfViewerUrl(url)
  showSampleModal.value = true
}

const closeSampleModal = () => {
  showSampleModal.value = false
  samplePdfViewerUrl.value = null
  sampleModalTitle.value = ''
}

const getTotalQuantity = () => {
  return selectedBooks.value.reduce((total, book) => total + book.quantity, 0)
}

const selectedBooksAsAnalyticsItems = () =>
  selectedBooks.value.map((book) => ({
    item_id: book.id,
    item_name: book.bookName,
    item_category: 'handnote-book',
    item_variant: `${book.type}/${book.version}`,
    price: book.price,
    quantity: book.quantity,
  }))

const addToCart = async () => {
  if (selectedBooks.value.length === 0) {
    alert('Please select at least one book')
    return
  }

  addingToCart.value = true

  try {
    // Add each selected book to cart
    for (const book of selectedBooks.value) {
      await axios.post('/api/cart/add', {
        item_type: 'handnote-book',
        item_id: book.id,
        item_title: book.bookName,
        item_image: handnoteData.value.thumbnail,
        price: book.price,
        quantity: book.quantity,
        metadata: {
          handnote_id: handnoteData.value.id,
          handnote_title: handnoteData.value.title,
          book_id: book.bookId,
          book_name: book.bookName,
          book_type: book.type,
          book_version: book.version,
        }
      })
    }

    const items = selectedBooksAsAnalyticsItems()
    const value = selectedBooks.value.reduce((total, book) => total + book.totalPrice, 0)
    trackAddToCart({ items, value })
    metaAddToCart({ items, value })

    // Show success message and redirect to cart
    alert('Books added to cart successfully!')
    router.visit('/cart')
  } catch (error) {
    console.error('Add to cart error:', error)
    alert(error.response?.data?.message || 'Failed to add to cart. Please try again.')
  } finally {
    addingToCart.value = false
  }
}

const purchaseNow = async () => {
  if (selectedBooks.value.length === 0) {
    alert('Please select at least one book')
    return
  }

  purchasing.value = true

  try {
    // Check if any selected book is a print copy (physical product)
    const hasPhysicalProduct = selectedBooks.value.some(book => book.type === 'print_copy')
    
    // Prepare checkout items
    const checkoutItems = selectedBooks.value.map(book => ({
      type: 'handnote-book',
      id: book.id,
      name: book.bookName,
      image: handnoteData.value.thumbnail,
      price: book.price,
      quantity: book.quantity,
      metadata: {
        handnote_id: handnoteData.value.id,
        handnote_title: handnoteData.value.title,
        book_id: book.bookId,
        book_name: book.bookName,
        book_type: book.type,
        book_version: book.version,
      },
      details: {
        book_type: book.type === 'print_copy' ? 'Print Copy' : 'Soft Copy (PDF)',
        book_version: book.version.charAt(0).toUpperCase() + book.version.slice(1),
      },
    }))

    // Calculate subtotal
    const subtotal = selectedBooks.value.reduce((total, book) => total + book.totalPrice, 0)

    // Save to localStorage for checkout page
    localStorage.setItem('checkout_items', JSON.stringify({
      items: checkoutItems,
      subtotal: subtotal,
      has_physical_product: hasPhysicalProduct,
      timestamp: Date.now(),
    }))

    // Clear saved selections
    const storageKey = `handnote_selections_${handnoteData.value.id}`
    localStorage.removeItem(storageKey)

    const items = selectedBooksAsAnalyticsItems()
    trackBeginCheckout({ items, value: subtotal })
    metaInitiateCheckout({ items, value: subtotal })

    // Redirect to checkout page
    router.visit('/checkout')
  } catch (error) {
    console.error('Purchase error:', error)
    alert('An error occurred. Please try again.')
    purchasing.value = false
  }
}

const handleRegistration = async () => {
  registering.value = true
  registrationError.value = ''

  try {
    // Use Inertia router to register (handles CSRF automatically)
    router.post('/register', {
      name: registrationForm.value.name,
      phone: registrationForm.value.phone,
      email: registrationForm.value.email || null,
      address: registrationForm.value.address,
      return: window.location.pathname + window.location.search
    }, {
      preserveState: true,
      preserveScroll: true,
      onSuccess: () => {
        // After successful registration, user is logged in
        // Close modal and proceed with purchase
        showRegistrationModal.value = false
        purchasing.value = true

        // Add to cart and redirect to payment
        addToCart().then(() => {
          router.visit('/cart')
        }).catch((error) => {
          console.error('Purchase error after registration:', error)
          alert(error.response?.data?.message || 'Failed to proceed with purchase. Please try again.')
          purchasing.value = false
        })
      },
      onError: (errors) => {
        registrationError.value = errors 
          ? Object.values(errors).flat().join(', ')
          : 'Failed to register. Please try again.'
      },
      onFinish: () => {
        registering.value = false
      }
    })
  } catch (error) {
    console.error('Registration error:', error)
    registrationError.value = 'Failed to register. Please try again.'
    registering.value = false
  }
}

onMounted(async () => {
  const viewItem = {
    item_id: handnoteData.value.id,
    item_name: handnoteData.value.title,
    item_category: 'handnote',
    price: handnoteData.value.minPrice ?? handnoteData.value.price ?? 0,
    quantity: 1,
  }
  trackViewItem({ items: [viewItem], value: viewItem.price })
  metaViewContent({ items: [viewItem], value: viewItem.price, contentName: handnoteData.value.title })

  // Set up fixed positioning for Order Summary
  // Wait for DOM to be fully rendered
  await new Promise(resolve => setTimeout(resolve, 100))
  
  // Calculate header height for sticky header
  stickyHeaderTop.value = calculateHeaderHeight()
  
  // Initial position calculation
  updateOrderSummaryPosition()
  updateOrderSummaryFixed()
  
  // Update on resize
  handleResize = () => {
    stickyHeaderTop.value = calculateHeaderHeight()
    updateOrderSummaryPosition()
    updateOrderSummaryFixed()
  }
  
  // Update on scroll to switch between relative and fixed
  handleScroll = () => {
    updateOrderSummaryFixed()
    if (isOrderSummaryFixed.value) {
      updateOrderSummaryPosition()
    }
  }
  
  window.addEventListener('resize', handleResize)
  window.addEventListener('scroll', handleScroll, { passive: true })

  // Load saved selections from localStorage if any
  const storageKey = `handnote_selections_${handnoteData.value.id}`
  const saved = localStorage.getItem(storageKey)
  if (saved) {
    try {
      const savedData = JSON.parse(saved)
      if (Date.now() - savedData.timestamp < 24 * 60 * 60 * 1000) { // 24 hours
        const loadedBooks = savedData.selectedBooks || []
        // Ensure totalPrice is calculated for loaded books
        selectedBooks.value = loadedBooks.map(book => ({
          ...book,
          quantity: book.quantity || 1,
          totalPrice: book.totalPrice || (book.price * (book.quantity || 1))
        }))
      }
    } catch (e) {
      console.error('Error loading saved selections:', e)
    }
  }
})

// Cleanup event listeners on unmount
onUnmounted(() => {
  if (handleResize) {
    window.removeEventListener('resize', handleResize)
  }
  if (handleScroll) {
    window.removeEventListener('scroll', handleScroll)
  }
})

// Save selections to localStorage
watch(selectedBooks, (newVal) => {
  const storageKey = `handnote_selections_${handnoteData.value.id}`
  localStorage.setItem(storageKey, JSON.stringify({
    selectedBooks: newVal,
    timestamp: Date.now()
  }))
}, { deep: true })
</script>

<style scoped>
.prose {
  @apply text-gray-700;
}

/* Custom checkbox styles */
input[type="checkbox"]:checked {
  @apply bg-primary-500 border-primary-500;
}

/* Improve touch targets on mobile */
.touch-manipulation {
  touch-action: manipulation;
  -webkit-tap-highlight-color: transparent;
}

/* Ensure mobile floating button doesn't overlap with content */
@media (max-width: 1023px) {
  body {
    padding-bottom: 0;
  }
}
</style>

