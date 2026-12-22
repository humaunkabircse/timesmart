<template>
  <SeoMeta :default-title="courseData.title" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />

    <!-- Course Hero Section -->
    <section v-if="courseData.show_hero_section !== false" class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          <!-- Course Image -->
          <div class="relative">
            <img
              :src="courseData.image"
              :alt="courseData.title"
              class="rounded-lg shadow-2xl w-full h-auto"
            />
            <div class="absolute -top-4 -left-4">
              <span
                :class="[
                  'px-4 py-2 rounded-full text-sm font-semibold text-white',
                  courseData.tagColor || 'bg-secondary-500'
                ]"
              >
                {{ courseData.tag }}
              </span>
            </div>
          </div>

          <!-- Course Info -->
          <div class="text-white">
            <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
              {{ courseData.title }}
            </Heading>
            <p class="text-xl text-gray-100 mb-6 leading-relaxed">
              {{ courseData.description }}
            </p>

            <!-- Course Stats -->
            <div class="grid grid-cols-3 gap-4 mb-8">
              <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ courseData.duration }}</div>
                <div class="text-sm text-gray-200">Duration</div>
              </div>
              <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ courseData.modules?.length || 0 }}</div>
                <div class="text-sm text-gray-200">Modules</div>
              </div>
              <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ courseData.students }}</div>
                <div class="text-sm text-gray-200">Students</div>
              </div>
            </div>

            <!-- Price Display -->
            <div class="mb-8">
              <div class="flex items-baseline mb-6">
                <span class="text-5xl font-bold">
                  <template v-if="!isCourseWithSubjects">
                    <template v-if="courseData.minPrice === 0 && courseData.maxPrice === 0">
                      Free
                    </template>
                    <template v-else-if="courseData.minPrice === courseData.maxPrice">
                      {{ formatPrice(courseData.minPrice) }}
                    </template>
                    <template v-else>
                      {{ formatPrice(courseData.minPrice) }} - {{ formatPrice(courseData.maxPrice) }}
                    </template>
                  </template>
                  <template v-else>
                    {{ formatPrice(calculatedPrice) }}
                  </template>
                </span>
                <span v-if="courseData.originalPrice && !isCourseWithSubjects" class="text-2xl text-gray-300 line-through ml-3">
                  {{ formatPrice(courseData.originalPrice) }}
                </span>
              </div>
              <div class="flex gap-4">
                <Button variant="outline" size="lg" class="flex-1 border-white text-white hover:bg-white hover:text-primary-600" :disabled="(isCourseWithSubjects && (!hasSelectedBatch || selectedSubjects.length === 0)) || enrolling" @click="enrollNow">
                  {{ enrolling ? 'Processing...' : 'Enroll Now' }}
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Course Details Content -->
    <Container>
      <div :class="isCourseWithSubjects ? 'py-16 pb-32 lg:pb-16' : 'py-16'">
        <!-- Mobile Floating Price Summary (Only for courses with subjects) -->
        <div v-if="isCourseWithSubjects" class="lg:hidden fixed bottom-4 right-4 z-50 w-80 max-w-[calc(100%-2rem)]">
          <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-4 shadow-2xl border-2 border-primary-400">
            <div class="flex items-center justify-between mb-2">
              <div class="flex-1">
                <div class="text-lg font-bold text-white">Total: {{ formatPrice(calculatedPrice) }}</div>
                <div v-if="selectedSubjects.length > 0" class="text-xs text-yellow-200 mt-1">
                  {{ selectedSubjects.length }} {{ selectedSubjects.length === 1 ? 'Subject' : 'Subjects' }} with {{ selectedBooksCount }} {{ selectedBooksCount === 1 ? 'Book' : 'Books' }}
                </div>
                <div v-else class="text-xs text-yellow-200">Select subjects</div>
              </div>
            </div>
            <div v-if="hasPhysicalProduct && selectedSubjects.length > 0" class="mb-3 px-2">
              <div class="text-xs text-yellow-100 bg-yellow-500 bg-opacity-20 rounded p-2 border border-yellow-300 border-opacity-30">
                <span class="font-semibold mb-1">Delivery Time: </span>
                <span>Inside Dhaka: 36 hours & Outside Dhaka: 72 hours</span>
              </div>
            </div>
            <Button variant="outline" size="md" class="w-full border-white text-white hover:bg-white hover:text-primary-600" :disabled="!hasSelectedBatch || selectedSubjects.length === 0 || enrolling" @click="enrollNow">
              {{ enrolling ? 'Processing...' : 'Enroll Now' }}
            </Button>
          </div>
        </div>

        <div :class="isCourseWithSubjects ? 'grid grid-cols-1 lg:grid-cols-4 gap-8' : 'grid grid-cols-1 lg:grid-cols-3 gap-8'">
          <!-- Main Content -->
          <div :class="isCourseWithSubjects ? 'lg:col-span-3' : 'lg:col-span-2'">

            <!-- Subject & Book Selection (Only for courses with subjects) -->
            <section v-if="isCourseWithSubjects" class="mb-12">
              <div class="bg-gradient-to-br from-primary-50 to-blue-50 rounded-lg border border-primary-200">
                <!-- Sticky Header -->
                <div 
                  ref="stickySubjectHeader"
                  class="sticky z-10 bg-gradient-to-br from-primary-50 to-blue-50 px-6 pt-6 pb-4 border-b border-primary-200 shadow-sm rounded-t-lg"
                  :style="{ top: `${stickyHeaderTop}px` }"
                >
                  <Heading :level="2" size="xl" weight="bold" color="dark" class="mb-4">
                    Select Subjects & Book Versions
                  </Heading>
                  
                  <!-- Batch Selection Tabs -->
                  <div v-if="courseData.batches.length > 1 && hasSelectedBatch" class="flex flex-wrap gap-2 mb-2">
                    <button
                      v-for="(batch, index) in courseData.batches"
                      :key="batch.id"
                      @click="selectBatch(index)"
                      :class="[
                        'px-4 py-2 rounded-lg font-medium transition-all text-sm',
                        selectedBatchIndex === index
                          ? 'bg-primary-500 text-white shadow-md'
                          : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                      ]"
                    >
                      {{ batch.name }}
                    </button>
                  </div>
                  <p v-else-if="currentBatch" class="text-sm text-primary-700 font-medium mb-2">
                    Batch: {{ currentBatch.name }}
                  </p>
                  
                  <p class="text-sm text-gray-600">
                    {{ hasSelectedBatch ? 'Choose your subjects and preferred book versions from this batch.' : 'Please select a batch first to view subjects and purchase details.' }}
                  </p>
                </div>

                <!-- Subjects Selection (Normal scrollable content) -->
                <div class="p-6">
                  <div v-if="!hasSelectedBatch" class="py-4">
                    <p class="text-primary-700 font-semibold text-center">Select a batch to continue.</p>
                    <p class="text-sm text-gray-500 mt-1 text-center">Subject list and pricing will appear after batch selection.</p>

                    <div v-if="hasMultipleBatches" class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                      <button
                        v-for="(batch, index) in courseData.batches"
                        :key="batch.id"
                        type="button"
                        class="text-left bg-white rounded-xl border border-primary-200 p-4 hover:border-primary-400 hover:shadow-md transition-all"
                        @click="selectBatch(index)"
                      >
                        <div class="text-base font-semibold text-gray-900">{{ batch.name }}</div>
                        <p class="text-sm text-gray-600 mt-2">
                          {{ batch.description || 'No description available for this batch.' }}
                        </p>
                      </button>
                    </div>
                  </div>
                  <div v-else-if="currentSubjects.length === 0" class="text-center py-8">
                    <p class="text-gray-500 italic">No subjects available for this batch.</p>
                  </div>
                  <div v-else class="space-y-3">
                    <div
                      v-for="(subject, subjectIndex) in currentSubjects"
                      :key="`${batchScopeKey}-${subject.id}`"
                      class="bg-white rounded-lg p-4 border transition-all"
                      :class="isSubjectSelected(subjectIndex) ? 'border-primary-500 shadow-sm' : 'border-gray-200'"
                    >
                      <!-- Subject Header -->
                      <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                          <input
                            type="checkbox"
                            :id="`subject-${batchScopeKey}-${subjectIndex}`"
                            :checked="isSubjectSelected(subjectIndex)"
                            @change="toggleSubject(subjectIndex)"
                            class="w-5 h-5 text-primary-500 rounded focus:ring-primary-500 focus:ring-2 cursor-pointer"
                          />
                          <div class="flex items-center gap-3">
                            <!-- Subject Image -->
                            <div v-if="subject.image" class="flex-shrink-0">
                              <img 
                                :src="subject.image"
                                :alt="subject.name"
                                class="w-20 h-20 object-cover rounded-lg border border-gray-200"
                              />
                            </div>
                            <label
                              :for="`subject-${batchScopeKey}-${subjectIndex}`"
                              class="text-base font-semibold text-gray-900 cursor-pointer"
                            >
                              {{ subject.name }}
                            </label>
                          </div>
                        </div>
                        <span class="text-primary-600 font-bold">{{ formatPrice(subject.price) }}</span>
                      </div>

                      <!-- Book Versions (only show if subject is selected) -->
                      <div v-if="isSubjectSelected(subjectIndex)" class="ml-7 mt-3">
                        <div v-if="getSortedBooks(subject).length === 0" class="text-sm text-gray-500 italic mb-2">
                          No book versions available for this subject in the selected batch.
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                          <!-- Book Versions (sorted: English first, Bangla second, then others) -->
                          <div
                            v-for="(book, sortedIndex) in getSortedBooks(subject)"
                            :key="`book-${batchScopeKey}-${subjectIndex}-${book.originalIndex}`"
                            class="relative"
                          >
                            <input
                              type="radio"
                              :name="`book-${batchScopeKey}-${subjectIndex}`"
                              :id="`book-${batchScopeKey}-${subjectIndex}-${book.originalIndex}`"
                              :value="book.originalIndex"
                              :checked="getSelectedBookVersion(subjectIndex) === book.originalIndex"
                              @change="selectBookVersion(subjectIndex, book.originalIndex)"
                              class="peer sr-only"
                            />
                            <label
                              :for="`book-${batchScopeKey}-${subjectIndex}-${book.originalIndex}`"
                              class="flex items-center justify-between p-3 border rounded-lg cursor-pointer transition-all"
                              :class="getSelectedBookVersion(subjectIndex) === book.originalIndex
                                ? 'border-primary-500 bg-primary-50'
                                : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'"
                            >
                              <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full border-2 mr-2 flex items-center justify-center"
                                  :class="getSelectedBookVersion(subjectIndex) === book.originalIndex
                                    ? 'border-primary-500 bg-primary-500'
                                    : 'border-gray-300'"
                                >
                                  <div v-if="getSelectedBookVersion(subjectIndex) === book.originalIndex" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                                </div>
                                <div>
                                  <div class="text-sm font-semibold text-gray-900">{{ book.version }}</div>
                                  <div class="text-xs text-gray-600">{{ book.language }}</div>
                                </div>
                              </div>
                              <span class="text-primary-600 font-bold text-sm">{{ formatPrice(book.price) }}</span>
                            </label>
                          </div>
                          <!-- No Book Option (shown last) -->
                          <div class="relative">
                            <input
                              type="radio"
                              :name="`book-${batchScopeKey}-${subjectIndex}`"
                              :id="`book-${batchScopeKey}-${subjectIndex}-none`"
                              value="none"
                              :checked="getSelectedBookVersion(subjectIndex) === null"
                              @change="selectBookVersion(subjectIndex, null)"
                              class="peer sr-only"
                            />
                            <label
                              :for="`book-${batchScopeKey}-${subjectIndex}-none`"
                              class="flex items-center justify-between p-3 border rounded-lg cursor-pointer transition-all"
                              :class="getSelectedBookVersion(subjectIndex) === null
                                ? 'border-primary-500 bg-primary-50'
                                : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'"
                            >
                              <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full border-2 mr-2 flex items-center justify-center"
                                  :class="getSelectedBookVersion(subjectIndex) === null
                                    ? 'border-primary-500 bg-primary-500'
                                    : 'border-gray-300'"
                                >
                                  <div v-if="getSelectedBookVersion(subjectIndex) === null" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                                </div>
                                <div>
                                  <div class="text-sm font-semibold text-gray-900">No Book</div>
                                  <div class="text-xs text-gray-600">Digital only</div>
                                </div>
                              </div>
                              <span class="text-primary-600 font-bold text-sm">৳0</span>
                            </label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- Course Description -->
            <!-- <section v-if="courseData.fullDescription" class="mb-12">
              <Heading :level="2" size="2xl" weight="bold" color="dark" class="mb-6">
                Course Description
              </Heading>
              <div class="prose prose-lg max-w-none text-gray-700">
                <p class="leading-relaxed mb-4">
                  {{ courseData.fullDescription }}
                </p>
              </div>
            </section> -->

            <!-- Curriculum/Modules -->
            <section v-if="courseData.modules && courseData.modules.length > 0" class="mb-12">
              <Heading :level="2" size="2xl" weight="bold" color="dark" class="mb-6">
                Course Curriculum
              </Heading>
              <div class="space-y-4">
                <div
                  v-for="(module, index) in courseData.modules"
                  :key="index"
                  class="border border-gray-200 rounded-lg overflow-hidden"
                >
                  <button
                    @click="toggleModule(index)"
                    class="w-full px-6 py-4 bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between"
                  >
                    <div class="flex items-center">
                      <span class="text-primary-500 font-bold mr-4">Module {{ index + 1 }}</span>
                      <Heading :level="3" size="lg" weight="semibold" color="dark">
                        {{ module.title }}
                      </Heading>
                    </div>
                    <svg
                      :class="[
                        'w-5 h-5 text-gray-500 transition-transform',
                        expandedModules.includes(index) ? 'transform rotate-180' : ''
                      ]"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                  <div
                    v-show="expandedModules.includes(index)"
                    class="px-6 py-4 bg-white border-t border-gray-200"
                  >
                    <p class="text-gray-600 mb-4">{{ module.description }}</p>
                    <ul class="space-y-2">
                      <li
                        v-for="(lesson, lessonIndex) in module.lessons"
                        :key="lessonIndex"
                        class="flex items-start"
                      >
                        <svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">{{ lesson }}</span>
                      </li>
                    </ul>
                    <div v-if="module.duration" class="mt-4 text-sm text-gray-500">
                      Duration: {{ module.duration }}
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- What You'll Learn -->
            <section v-if="courseData.learnings && courseData.learnings.length > 0" class="mb-12">
              <Heading :level="2" size="2xl" weight="bold" color="dark" class="mb-6">
                What You'll Learn
              </Heading>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                  v-for="(learning, index) in courseData.learnings"
                  :key="index"
                  class="flex items-start p-4 bg-gray-50 rounded-lg"
                >
                  <svg class="w-6 h-6 text-primary-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <span class="text-gray-700">{{ learning }}</span>
                </div>
              </div>
            </section>
          </div>

          <!-- Right Sidebar - Sticky/Fixed Price Summary (Only for courses with subjects) -->
          <div v-if="isCourseWithSubjects" class="lg:col-span-1 hidden lg:block" ref="orderSummaryColumn">
            <div ref="stickyPriceSummary" class="space-y-6 z-40" :style="orderSummaryStyle">
              <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl p-6 shadow-xl border-2 border-primary-400">
                <Heading :level="3" size="xl" weight="bold" color="white" class="mb-4 text-center">
                  Order Summary
                </Heading>

                <div class="bg-white rounded-lg p-5 mb-4">
                  <div v-if="!hasSelectedBatch" class="text-center py-4">
                    <div class="text-sm text-gray-500">Select a batch to view order details</div>
                  </div>
                  <div v-else-if="selectedSubjects.length === 0" class="text-center py-4">
                    <div class="text-sm text-gray-400 italic">No items selected</div>
                  </div>
                  <div v-else class="text-center">
                    <div class="text-2xl font-bold text-gray-900 mb-2">
                      {{ selectedSubjects.length }} {{ selectedSubjects.length === 1 ? 'Subject' : 'Subjects' }}
                    </div>
                    <div class="text-lg text-gray-600">
                      with {{ selectedBooksCount }} {{ selectedBooksCount === 1 ? 'Book' : 'Books' }} selected
                    </div>
                  </div>
                </div>

                <div class="bg-white rounded-lg p-5 border-2 border-primary-300">
                  <div class="text-center mb-3">
                    <div class="text-sm font-semibold text-gray-600 mb-1">Total Price</div>
                    <div class="text-4xl font-bold text-primary-600">{{ hasSelectedBatch ? formatPrice(calculatedPrice) : '--' }}</div>
                  </div>
                  <div v-if="!hasSelectedBatch" class="text-xs text-yellow-600 text-center">
                    Select a batch to see price
                  </div>
                  <div v-else-if="selectedSubjects.length === 0" class="text-xs text-yellow-600 text-center">
                    Select subjects to see price
                  </div>
                </div>

                <!-- Delivery Time Note -->
                <div v-if="hasPhysicalProduct && selectedSubjects.length > 0" class="mb-4">
                  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <span class="text-xs font-semibold text-yellow-800 mb-1">Delivery Time: </span>
                    <span class="text-xs text-yellow-700">Inside Dhaka: 36 hours & Outside Dhaka: 72 hours</span>
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4">
                  <Button variant="secondary" size="lg" class="w-full" :disabled="!hasSelectedBatch || selectedSubjects.length === 0 || addingToCart || enrolling" @click="enrollNow">
                    {{ enrolling ? 'Processing...' : 'Enroll Now' }}
                  </Button>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Sidebar - Course Features (For simple courses) -->
          <div v-if="!isCourseWithSubjects" class="lg:col-span-1">
            <!-- Course Features Card -->
            <div v-if="courseData.features && courseData.features.length > 0" class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-6 mb-6 sticky top-8">
              <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-6">
                Course Features
              </Heading>
              <ul class="space-y-4">
                <li
                  v-for="(feature, index) in courseData.features"
                  :key="index"
                  class="flex items-start"
                >
                  <svg class="w-5 h-5 text-primary-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span class="text-gray-700">{{ feature }}</span>
                </li>
              </ul>

              <!-- Instructor Info -->
              <div v-if="courseData.instructor" class="mt-8 pt-8 border-t border-primary-200">
                <Heading :level="4" size="lg" weight="semibold" color="dark" class="mb-3">
                  Instructor
                </Heading>
                <div class="flex items-center">
                  <img
                    :src="courseData.instructor.avatar"
                    :alt="courseData.instructor.name"
                    class="w-12 h-12 rounded-full mr-3"
                  />
                  <div>
                    <div class="font-semibold text-gray-900">{{ courseData.instructor.name }}</div>
                    <div class="text-sm text-gray-600">{{ courseData.instructor.title }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Enroll CTA Card -->
            <div class="bg-gray-900 rounded-lg p-6 text-white">
              <div class="text-center mb-6">
                <div class="text-4xl font-bold mb-2">
                  <template v-if="!isCourseWithSubjects">
                    <template v-if="courseData.minPrice === 0 && courseData.maxPrice === 0">
                      Free
                    </template>
                    <template v-else-if="courseData.minPrice === courseData.maxPrice">
                      {{ formatPrice(courseData.minPrice) }}
                    </template>
                    <template v-else>
                      {{ formatPrice(courseData.minPrice) }} - {{ formatPrice(courseData.maxPrice) }}
                    </template>
                  </template>
                  <template v-else>
                    {{ formatPrice(calculatedPrice) }}
                  </template>
                </div>
                <div v-if="courseData.originalPrice && !isCourseWithSubjects" class="text-gray-400 line-through">
                  {{ formatPrice(courseData.originalPrice) }}
                </div>
                <div v-if="isCourseWithSubjects && selectedSubjects.length === 0" class="text-sm text-yellow-400 mt-2">
                  Please select at least one subject
                </div>
              </div>
              <Button variant="outline" size="lg" class="w-full border-white text-white hover:bg-white hover:text-gray-900" :disabled="(isCourseWithSubjects && (!hasSelectedBatch || selectedSubjects.length === 0)) || enrolling" @click="enrollNow">
                {{ enrolling ? 'Processing...' : 'Enroll Now' }}
              </Button>
              <div class="mt-6 text-center text-sm text-gray-400">
                <div class="flex items-center justify-center mb-2">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  Lifetime Access
                </div>
                <div class="flex items-center justify-center">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                  Money Back Guarantee
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
/**
 * =============================================================================
 * COURSE DETAILS PAGE - Supports TWO Types of Courses
 * =============================================================================
 *
 * TYPE 1: COURSES WITH SUBJECTS & BOOK VARIATIONS
 * ------------------------------------------------
 * - Has 'subjects' array with multiple subjects
 * - Each subject can have multiple book versions (English/Bangla)
 * - Students select subjects and book versions
 * - Price calculated dynamically based on selections
 * - Shows: Subject selection UI + Book version selection + Dynamic pricing
 *
 * Usage:
 *   <CourseDetails :course="courseWithSubjects" />
 *
 * Course structure:
 *   {
 *     type: 'with_subjects',
 *     subjects: [
 *       {
 *         name: 'Subject Name',
 *         price: 5000,
 *         books: [
 *           { version: 'English Version', language: 'English', price: 1200 },
 *           { version: 'Bangla Version', language: 'বাংলা', price: 1000 }
 *         ]
 *       }
 *     ]
 *   }
 *
 * TYPE 2: SIMPLE COURSES (NO SUBJECTS/BOOKS)
 * -------------------------------------------
 * - No subjects or book variations
 * - Fixed price
 * - Simple enrollment - no selection needed
 * - Shows: Standard course layout with fixed price
 *
 * Usage:
 *   <CourseDetails :course="simpleCourse" />
 *
 * Course structure:
 *   {
 *     type: 'simple',
 *     price: 2999,
 *     // NO subjects property
 *   }
 *
 * AUTO-DETECTION:
 * - If 'type' is provided, uses that
 * - If 'subjects' array exists → treats as 'with_subjects'
 * - If no 'subjects' → treats as 'simple'
 *
 * SAMPLE DATA:
 * - sampleCourseWithSubjects: Course WITH subjects/books (see below)
 * - sampleSimpleCourse: Course WITHOUT subjects/books (see below)
 * =============================================================================
 */

import { ref, computed, onMounted, onUnmounted } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import axios from '../axios'
import {
  trackViewItem,
  trackSelectItem,
  trackAddToCart,
  trackBeginCheckout,
  metaViewContent,
  metaAddToCart,
  metaInitiateCheckout,
} from '../analytics'

const props = defineProps({
  course: {
    type: Object,
    required: false, // Optional - will use sample data if not provided
    default: null
  }
})

// Get course from Inertia props if available
const page = usePage()
const inertiaCourse = computed(() => page.props.course || null)


/**
 * SAMPLE DATA: Course WITH Subjects & Book Variations
 *
 * This example shows a course that has:
 * - Multiple subjects (Banking & Finance, General Knowledge, etc.)
 * - Each subject can have multiple book versions (English/Bangla)
 * - Students can select which subjects they want
 * - Students can choose book versions for each subject
 * - Price is calculated dynamically based on selections
 *
 * Required fields:
 * - type: 'with_subjects'
 * - subjects: Array of subject objects
 * - Each subject must have: name, price, books (array)
 * - Each book must have: version, language, price
 */
const sampleCourseWithSubjects = {
  id: 1,
  type: 'with_subjects', // Required: 'with_subjects' for courses with subjects/books
  title: 'Complete Banking Preparation Course',
  description: 'Master all banking exam subjects with comprehensive study materials',
  tag: 'Premium',
  tagColor: 'bg-secondary-500',
  image: 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=800',
  duration: '6 Months',
  students: '12,500+',
  price: 0, // Will be calculated dynamically
  originalPrice: null,
  fullDescription: 'This comprehensive banking preparation course covers all essential subjects required for banking exams. Choose your subjects and preferred book versions (English or Bangla) to customize your learning experience.',
  modules: [
    {
      title: 'Introduction to Banking',
      description: 'Learn the fundamentals of banking system',
      lessons: ['Banking History', 'Types of Banks', 'Banking Regulations', 'Central Banking'],
      duration: '2 weeks'
    },
    {
      title: 'Banking Operations',
      description: 'Understanding day-to-day banking operations',
      lessons: ['Account Management', 'Loan Processing', 'Deposit Operations', 'Payment Systems'],
      duration: '3 weeks'
    }
  ],
  learnings: [
    'Master all banking exam subjects',
    'Access to comprehensive study materials',
    'Expert guidance from experienced instructors',
    'Practice tests and mock exams',
    'Flexible learning schedule'
  ],
  features: [
    'Lifetime access to course materials',
    'Certificate of completion',
    '24/7 student support',
    'Regular updates and new content'
  ],
  instructor: {
    name: 'Prof. Ahmed Khan',
    title: 'Banking Expert',
    avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'
  },
  subjects: [
    {
      name: 'Banking & Finance',
      price: 5000,
      books: [
        { version: 'English Version', language: 'English', price: 1200 },
        { version: 'Bangla Version', language: 'বাংলা', price: 1000 }
      ]
    },
    {
      name: 'General Knowledge',
      price: 4000,
      books: [
        { version: 'English Version', language: 'English', price: 900 },
        { version: 'Bangla Version', language: 'বাংলা', price: 800 }
      ]
    },
    {
      name: 'Mathematics',
      price: 4500,
      books: [
        { version: 'English Version', language: 'English', price: 1100 },
        { version: 'Bangla Version', language: 'বাংলা', price: 950 }
      ]
    },
    {
      name: 'English Language',
      price: 3500,
      books: [
        { version: 'English Version', language: 'English', price: 850 }
      ]
    }
  ]
}

/**
 * SAMPLE DATA: Simple Course WITHOUT Subjects & Books
 *
 * This example shows a course that has:
 * - NO subjects or book variations
 * - Fixed price (students pay one price)
 * - Simple enrollment process
 * - No selection needed
 *
 * Required fields:
 * - type: 'simple'
 * - price: Fixed price number
 * - Do NOT include 'subjects' property
 */
const sampleSimpleCourse = {
  id: 2,
  type: 'simple', // Required: 'simple' for courses without subjects/books
  title: 'Banking Interview Preparation',
  description: 'Ace your banking job interviews with confidence',
  tag: 'Popular',
  tagColor: 'bg-primary-500',
  image: 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800',
  duration: '2 Months',
  students: '8,200+',
  price: 2999,
  originalPrice: 3999,
  fullDescription: 'This intensive course prepares you for banking job interviews. Learn how to answer common questions, present yourself professionally, and stand out from other candidates.',
  modules: [
    {
      title: 'Interview Basics',
      description: 'Understanding the interview process',
      lessons: ['Pre-interview Preparation', 'Common Interview Formats', 'Do\'s and Don\'ts', 'Body Language'],
      duration: '1 week'
    },
    {
      title: 'Banking-Specific Questions',
      description: 'Master banking interview questions',
      lessons: ['Technical Questions', 'Behavioral Questions', 'Case Studies', 'Group Discussions'],
      duration: '2 weeks'
    }
  ],
  learnings: [
    'Master interview techniques',
    'Confidence building strategies',
    'Industry-specific knowledge',
    'Mock interview sessions',
    'Professional presentation skills'
  ],
  features: [
    'Lifetime access',
    'Certificate of completion',
    'Interview question bank',
    'Personal feedback sessions'
  ],
  instructor: {
    name: 'Ms. Fatima Rahman',
    title: 'Career Coach',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100'
  }
}

/**
 * Course Data Handler
 *
 * This component supports TWO types of courses:
 *
 * 1. COURSES WITH SUBJECTS & BOOKS (type: 'with_subjects')
 *    - Has a 'subjects' array with multiple subjects
 *    - Each subject can have multiple book versions (English/Bangla)
 *    - Students select subjects and book versions
 *    - Price is calculated dynamically based on selections
 *    - Example: sampleCourseWithSubjects
 *
 * 2. SIMPLE COURSES (type: 'simple')
 *    - No subjects or books
 *    - Fixed price
 *    - Students just enroll directly
 *    - Example: sampleSimpleCourse
 *
 * The component automatically detects the course type based on:
 * - Explicit 'type' property, OR
 * - Presence of 'subjects' array
 *
 * TO TEST BOTH TYPES:
 * - Pass sampleCourseWithSubjects to see courses WITH subjects/books
 * - Pass sampleSimpleCourse to see courses WITHOUT subjects/books
 * - Or pass your own course data - it will auto-detect the type
 */
const courseData = computed(() => {
  // Priority: 1. Inertia props, 2. Component props, 3. Sample data
  return inertiaCourse.value || props.course || sampleCourseWithSubjects
})

const expandedModules = ref([])
const selectedBatchIndex = ref(null)
const selectedSubjects = ref([]) // Array of { subjectIndex, bookIndex }
const addingToCart = ref(false)
const enrolling = ref(false)
const stickyPriceSummary = ref(null)
const orderSummaryColumn = ref(null)
const stickySubjectHeader = ref(null)
const stickyHeaderTop = ref(0)
const orderSummaryLeft = ref(0)
const orderSummaryWidth = ref(300)
const isOrderSummaryFixed = ref(false)
const orderSummaryInitialTop = ref(0)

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

// Check if course has subjects and books
// Course type can be:
// - 'with_subjects': Course has subjects, each subject can have books (English/Bangla versions)
// - 'simple': Course without subjects/books, just a fixed price
const isCourseWithSubjects = computed(() => {
  return courseData.value.type === 'with_subjects' &&
         courseData.value.batches &&
         Array.isArray(courseData.value.batches) &&
         courseData.value.batches.length > 0
})

const hasMultipleBatches = computed(() => {
  return isCourseWithSubjects.value && courseData.value.batches.length > 1
})

const hasSelectedBatch = computed(() => {
  if (!isCourseWithSubjects.value) return true
  if (!hasMultipleBatches.value) return true
  return selectedBatchIndex.value !== null
})

const currentBatch = computed(() => {
  if (!isCourseWithSubjects.value) return null
  if (!hasSelectedBatch.value) return null

  // For single-batch courses, always resolve to the only active batch immediately.
  const resolvedBatchIndex = hasMultipleBatches.value ? selectedBatchIndex.value : 0
  return courseData.value.batches[resolvedBatchIndex] || null
})

// Current subjects based on selected batch
const currentSubjects = computed(() => {
  return currentBatch.value?.subjects || []
})

// Unique key scope per batch so Vue re-renders subjects/books when switching batches
const batchScopeKey = computed(() => currentBatch.value?.id ?? 'none')

const formatMaterialAsBook = (material) => {
  const bookVersion = material.book_version || ''
  let version = material.version || material.title || 'Book'
  let language = material.language || 'English'

  if (!material.version && bookVersion) {
    version = bookVersion
      .replace(/_/g, ' ')
      .replace(/\b\w/g, (char) => char.toUpperCase())
  }

  if (!material.language) {
    if (bookVersion === 'bangla_book') {
      language = 'বাংলা'
    } else if (bookVersion === 'english_book') {
      language = 'English'
    }
  }

  return {
    id: material.id,
    version,
    language,
    price: material.price || 0,
  }
}

// Resolve books for a subject from either `books` or legacy `materials` payloads
const getSubjectBooks = (subject) => {
  if (!subject) return []

  if (Array.isArray(subject.books)) {
    return subject.books.filter((book) => book && book.book_version !== 'no_book')
  }

  if (Array.isArray(subject.materials)) {
    return subject.materials
      .filter((material) => material.book_version !== 'no_book')
      .map(formatMaterialAsBook)
  }

  return []
}

const restoreSavedSelections = () => {
  if (!courseData.value?.id) return

  const storageKey = `course_selections_${courseData.value.id}`
  const saved = localStorage.getItem(storageKey)
  if (!saved) return

  try {
    const data = JSON.parse(saved)
    if (!data.timestamp || (Date.now() - data.timestamp) >= 3600000) {
      localStorage.removeItem(storageKey)
      return
    }

    if (isCourseWithSubjects.value && courseData.value.batches?.length) {
      if (data.selectedBatchId) {
        const batchIndex = courseData.value.batches.findIndex((batch) => batch.id === data.selectedBatchId)
        if (batchIndex >= 0) {
          selectedBatchIndex.value = batchIndex
        }
      } else if (data.selectedBatchIndex !== null && data.selectedBatchIndex !== undefined) {
        const batchIndex = Number(data.selectedBatchIndex)
        if (!Number.isNaN(batchIndex) && batchIndex >= 0 && batchIndex < courseData.value.batches.length) {
          selectedBatchIndex.value = batchIndex
        }
      }
    }

    if (data.selectedSubjects && Array.isArray(data.selectedSubjects)) {
      selectedSubjects.value = data.selectedSubjects
    }
  } catch (error) {
    console.error('Error restoring selections:', error)
    localStorage.removeItem(storageKey)
  }
}

const saveSelectionsToStorage = () => {
  if (!courseData.value?.id) return

  const storageKey = `course_selections_${courseData.value.id}`
  localStorage.setItem(storageKey, JSON.stringify({
    selectedSubjects: selectedSubjects.value,
    selectedBatchIndex: selectedBatchIndex.value,
    selectedBatchId: currentBatch.value?.id ?? null,
    timestamp: Date.now(),
  }))
}

// Check if subject is selected
const isSubjectSelected = (subjectIndex) => {
  return selectedSubjects.value.some(s => s.subjectIndex === subjectIndex)
}

// Get selected book version for a subject
const getSelectedBookVersion = (subjectIndex) => {
  const selection = selectedSubjects.value.find(s => s.subjectIndex === subjectIndex)
  return selection ? selection.bookIndex : null
}

// Count selected books (excluding "No Book" selections)
const selectedBooksCount = computed(() => {
  return selectedSubjects.value.filter(s => s.bookIndex !== null && s.bookIndex !== undefined).length
})

// Check if order has physical products (books)
const hasPhysicalProduct = computed(() => {
  if (!isCourseWithSubjects.value) return false
  return selectedSubjects.value.some(s => s.bookIndex !== null && s.bookIndex !== undefined)
})

// Get sorted books for a subject (English first, Bangla second, then others)
const getSortedBooks = (subject) => {
  const books = getSubjectBooks(subject)
  if (!books.length) {
    return []
  }
  
  // Create array with original index
  const booksWithIndex = books.map((book, originalIndex) => ({
    ...book,
    originalIndex
  }))
  
  // Sort: English first, Bangla second, then others
  return booksWithIndex.sort((a, b) => {
    const aLang = (a.language || '').toLowerCase()
    const bLang = (b.language || '').toLowerCase()
    
    // English first
    if (aLang.includes('english') && !bLang.includes('english')) return -1
    if (!aLang.includes('english') && bLang.includes('english')) return 1
    
    // Bangla second
    if (aLang.includes('bangla') || aLang.includes('বাংলা')) {
      if (bLang.includes('english')) return 1
      if (!bLang.includes('bangla') && !bLang.includes('বাংলা')) return -1
    }
    if (bLang.includes('bangla') || bLang.includes('বাংলা')) {
      if (aLang.includes('english')) return -1
      if (!aLang.includes('bangla') && !aLang.includes('বাংলা')) return 1
    }
    
    return 0
  })
}

// Get default book index for a subject (English first, then Bangla, then first book)
const getDefaultBookIndex = (subject) => {
  const books = getSubjectBooks(subject)
  if (!books.length) {
    return null
  }
  
  // First, try to find English book
  const englishBook = books.find((book) => {
    const lang = (book.language || '').toLowerCase()
    return lang.includes('english')
  })
  
  if (englishBook) {
    return books.indexOf(englishBook)
  }
  
  // If no English book, try to find Bangla book
  const banglaBook = books.find((book) => {
    const lang = (book.language || '').toLowerCase()
    return lang.includes('bangla') || lang.includes('বাংলা')
  })
  
  if (banglaBook) {
    return books.indexOf(banglaBook)
  }
  
  // If neither English nor Bangla, select first book
  return 0
}

// Toggle subject selection
const toggleSubject = (subjectIndex) => {
  const index = selectedSubjects.value.findIndex(s => s.subjectIndex === subjectIndex)
  if (index > -1) {
    selectedSubjects.value.splice(index, 1)
  } else {
    // Select default book (English first, then Bangla, then first book)
    const subject = currentSubjects.value[subjectIndex]
    const defaultBookIndex = getDefaultBookIndex(subject)
    
    selectedSubjects.value.push({
      subjectIndex,
      bookIndex: defaultBookIndex
    })
    const books = getSubjectBooks(subject)
    trackCourseSelection(subject, defaultBookIndex !== null ? books[defaultBookIndex] : null)
  }
}

// Select book version for a subject
const selectBookVersion = (subjectIndex, bookIndex) => {
  const index = selectedSubjects.value.findIndex(s => s.subjectIndex === subjectIndex)
  if (index > -1) {
    selectedSubjects.value[index].bookIndex = bookIndex
  } else {
    selectedSubjects.value.push({
      subjectIndex,
      bookIndex
    })
  }
  const subject = currentSubjects.value[subjectIndex]
  const books = getSubjectBooks(subject)
  trackCourseSelection(subject, bookIndex !== null ? books[bookIndex] : null)
}

// Watch for batch changes to reset selected subjects
const selectBatch = (index) => {
  selectedBatchIndex.value = index
  selectedSubjects.value = [] // Reset selections when batch changes
}

// Calculate total price
const calculatedPrice = computed(() => {
  if (!isCourseWithSubjects.value) {
    // For courses without subjects, return minPrice (or 0 if both are 0)
    if (courseData.value.minPrice === 0 && courseData.value.maxPrice === 0) {
      return 0
    }
    return courseData.value.minPrice || 0
  }
  
  if (!hasSelectedBatch.value) {
    return 0
  }

  let total = 0
  selectedSubjects.value.forEach(selection => {
    const subject = currentSubjects.value[selection.subjectIndex]
    if (subject) {
      // Add subject price
      total += subject.price || 0

      // Add book price only if a book is selected (bookIndex is not null)
      if (selection.bookIndex !== null && selection.bookIndex !== undefined) {
        const books = getSubjectBooks(subject)
        const book = books[selection.bookIndex]
        if (book) {
          total += book.price || 0
        }
      }
    }
  })

  return total
})

// Get summary of selected items
const getSelectedItemsSummary = () => {
  return selectedSubjects.value.map(selection => {
    const subject = currentSubjects.value[selection.subjectIndex]
    if (subject) {
      let bookName = 'No Book'
      let bookPrice = 0

      // If a book is selected (bookIndex is not null)
      if (selection.bookIndex !== null && selection.bookIndex !== undefined) {
        const books = getSubjectBooks(subject)
        const book = books[selection.bookIndex]
        if (book) {
          bookName = `${book.version} (${book.language})`
          bookPrice = book.price || 0
        }
      }

      return {
        subject_id: subject.id,
        subject: subject.name,
        book: bookName,
        price: (subject.price || 0) + bookPrice
      }
    }
    return null
  }).filter(Boolean)
}

const courseAnalyticsItem = (variant = null, price = calculatedPrice.value) => ({
  item_id: courseData.value.id,
  item_name: courseData.value.title,
  item_category: 'course',
  item_variant: variant || currentBatch.value?.name || courseData.value.type,
  price,
  quantity: 1,
})

const trackCourseSelection = (subject, book = null) => {
  const variant = [
    currentBatch.value?.name,
    subject?.name,
    book ? `${book.version}/${book.language}` : 'No Book',
  ].filter(Boolean).join(' / ')
  const item = courseAnalyticsItem(variant, (subject?.price || 0) + (book?.price || 0))
  trackSelectItem({
    itemListId: 'course_options',
    itemListName: courseData.value.title,
    items: [item],
  })
  metaViewContent({ items: [item], value: item.price, contentName: courseData.value.title })
}

// Format price
const formatPrice = (price) => {
  if (price === null || price === undefined || price === 0) return '৳0'
  if (typeof price === 'string') return price // Already formatted
  return `৳${price.toLocaleString('en-BD')}`
}

// Calculate header height for sticky subject header offset
const calculateHeaderHeight = () => {
  if (typeof window === 'undefined') return 0
  
  const header = document.querySelector('header')
  if (header) {
    return header.offsetHeight
  }
  return 0
}

const toggleModule = (index) => {
  const idx = expandedModules.value.indexOf(index)
  if (idx > -1) {
    expandedModules.value.splice(idx, 1)
  } else {
    expandedModules.value.push(index)
  }
}

const addToCart = async () => {
  if (isCourseWithSubjects.value && !hasSelectedBatch.value) {
    alert('Please select a batch before adding to cart.')
    return
  }

  // Validation for courses with subjects
  if (isCourseWithSubjects.value && selectedSubjects.value.length === 0) {
    alert('Please select at least one subject before adding to cart.')
    return
  }

  // Validation for price - only check for courses with subjects
  // Simple courses might be free (price = 0), which is allowed
  if (isCourseWithSubjects.value && calculatedPrice.value <= 0) {
    alert('Please select at least one subject with valid pricing before adding to cart.')
    return
  }

  addingToCart.value = true

  try {
    const selectedItems = isCourseWithSubjects.value ? getSelectedItemsSummary() : []

    const cartData = {
      item_type: 'course',
      item_id: courseData.value.id,
      item_title: courseData.value.title,
      item_image: courseData.value.image || null,
      price: calculatedPrice.value,
      quantity: 1,
      metadata: isCourseWithSubjects.value ? {
        selectedItems: selectedItems.map(item => ({
          subjectName: item.subject,
          bookVersion: item.book,
          price: item.price
        }))
      } : {}
    }

    const response = await axios.post('/api/cart/add', cartData)

    const item = courseAnalyticsItem()
    trackAddToCart({ items: [item], value: calculatedPrice.value })
    metaAddToCart({ items: [item], value: calculatedPrice.value })

    // Emit event to update cart dropdown
    window.dispatchEvent(new Event('cart-updated'))

    // Show success message
    const itemCount = response.data?.item_count || 0
    const message = isCourseWithSubjects.value
      ? `Added "${courseData.value.title}" with ${selectedSubjects.value.length} subject(s) to cart!`
      : `Added "${courseData.value.title}" to cart!`

    alert(message)
  } catch (error) {
    console.error('Add to cart error:', error)

    if (error.response?.status === 401) {
      // User not logged in - save selections and redirect to login
      const courseId = courseData.value.id
      const storageKey = `course_selections_${courseId}`
      localStorage.setItem(storageKey, JSON.stringify({
        selectedSubjects: selectedSubjects.value,
        selectedBatchIndex: selectedBatchIndex.value,
        selectedBatchId: currentBatch.value?.id ?? null,
        timestamp: Date.now()
      }))
      
      const currentUrl = window.location.href
      window.location.href = `/login?redirect=${encodeURIComponent(currentUrl)}`
      return
    }

    let errorMessage = 'Failed to add item to cart. Please try again.'

    if (error.response) {
      // Server responded with error
      if (error.response.data && error.response.data.message) {
        errorMessage = error.response.data.message
      } else if (error.response.data && error.response.data.errors) {
        const errors = error.response.data.errors
        errorMessage = Object.values(errors).flat().join(', ')
      } else if (error.response.status === 422) {
        errorMessage = 'Validation error. Please check your selections and try again.'
      } else if (error.response.status === 500) {
        errorMessage = 'Server error. Please try again later.'
      }
    } else if (error.request) {
      // Request was made but no response received
      errorMessage = 'Network error. Please check your connection and try again.'
    }

    alert(errorMessage)
  } finally {
    addingToCart.value = false
  }
}

const enrollNow = async () => {
  if (isCourseWithSubjects.value && !hasSelectedBatch.value) {
    alert('Please select a batch before enrolling.')
    return
  }

  // Validation for courses with subjects
  if (isCourseWithSubjects.value && selectedSubjects.value.length === 0) {
    alert('Please select at least one subject before enrolling.')
    return
  }

  enrolling.value = true

  try {
    // Prepare checkout items
    const courseId = courseData.value.id
    let selectedItemsData = []
    let hasPhysicalProduct = false

    if (isCourseWithSubjects.value) {
      selectedItemsData = selectedSubjects.value.map(selection => {
        const subject = currentSubjects.value[selection.subjectIndex]
        const books = getSubjectBooks(subject)
        const book = selection.bookIndex !== null && selection.bookIndex !== undefined
          ? books[selection.bookIndex]
          : null

        // Check if book is physical product
        if (book) {
          hasPhysicalProduct = true
        }

        return {
          subject_id: subject.id,
          subjectName: subject.name,
          subjectPrice: subject.price || 0,
          book_material_id: book ? book.id : null,
          bookVersion: book ? book.version : 'No Book',
          bookPrice: book ? book.price : 0,
          price: (subject.price || 0) + (book ? book.price : 0),
        }
      })
    }

    // Create checkout item
    const checkoutItem = {
      type: 'course',
      id: courseId,
      name: courseData.value.title,
      image: courseData.value.image,
      price: calculatedPrice.value,
      quantity: 1,
      metadata: {
        batch_id: isCourseWithSubjects.value ? currentBatch.value.id : null,
        selectedItems: selectedItemsData,
      },
      details: selectedItemsData,
    }

    // Save to localStorage for checkout page
    localStorage.setItem('checkout_items', JSON.stringify({
      items: [checkoutItem],
      subtotal: calculatedPrice.value,
      has_physical_product: hasPhysicalProduct,
      timestamp: Date.now(),
    }))

    // Clear saved selections
    if (courseData.value?.id) {
      const storageKey = `course_selections_${courseData.value.id}`
      localStorage.removeItem(storageKey)
    }

    const item = courseAnalyticsItem()
    trackBeginCheckout({ items: [item], value: calculatedPrice.value })
    metaInitiateCheckout({ items: [item], value: calculatedPrice.value })

    // Redirect to checkout page
    router.visit('/checkout')
  } catch (error) {
    console.error('Enroll error:', error)
    alert('An error occurred. Please try again.')
    enrolling.value = false
  }
}

// Event handlers for resize and scroll
let handleResize = null
let handleScroll = null

onMounted(async () => {
  const item = courseAnalyticsItem(
    courseData.value.type,
    courseData.value.minPrice ?? courseData.value.price ?? 0
  )
  trackViewItem({ items: [item], value: item.price })
  metaViewContent({ items: [item], value: item.price, contentName: courseData.value.title })

  if (isCourseWithSubjects.value) {
    selectedBatchIndex.value = hasMultipleBatches.value ? null : 0
    restoreSavedSelections()
  }

  // Set up fixed positioning for Order Summary
  if (isCourseWithSubjects.value) {
    // Wait for DOM to be fully rendered
    await new Promise(resolve => setTimeout(resolve, 100))
    
    // Calculate header height for sticky subject header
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
  }
  
  // Check for auto_enroll query parameter (set after registration)
  const urlParams = new URLSearchParams(window.location.search)
  const autoEnroll = urlParams.get('auto_enroll') === 'true'
  
  // Restore selected subjects from localStorage if returning from login/register
  if (courseData.value?.id) {
    const storageKey = `course_selections_${courseData.value.id}`
    
    // Check for pending enrollment after registration
    const enrollmentKey = `pending_enrollment_${courseData.value.id}`
    const pendingEnrollment = localStorage.getItem(enrollmentKey)
    if (pendingEnrollment || autoEnroll) {
      try {
        const enrollmentData = pendingEnrollment ? JSON.parse(pendingEnrollment) : null
        
        // Only process if enrollment data exists and is less than 1 hour old, or if auto_enroll flag is set
        if (enrollmentData && enrollmentData.timestamp && (Date.now() - enrollmentData.timestamp) < 3600000) {
          // Check if user is authenticated (they should be after registration)
          try {
            // Try to complete enrollment automatically
            enrolling.value = true
            
            const enrollResponse = await axios.post('/api/cart/enroll-now', {
              course_id: enrollmentData.course_id,
              selected_subjects: enrollmentData.selected_subjects || [],
            })
            
            if (enrollResponse.data.success) {
              const purchaseId = enrollResponse.data.purchase_id
              
              // Clear enrollment data
              localStorage.removeItem(enrollmentKey)
              localStorage.removeItem(storageKey)
              
              // Remove auto_enroll from URL
              urlParams.delete('auto_enroll')
              const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '')
              window.history.replaceState({}, '', newUrl)
              
              // Redirect to purchase summary
              router.visit(`/purchase-summary?purchase_id=${purchaseId}`)
              return // Exit early, don't restore selections
            } else {
              // Enrollment failed, clear data and show error
              localStorage.removeItem(enrollmentKey)
              alert(enrollResponse.data.message || 'Failed to complete enrollment')
            }
          } catch (error) {
            console.error('Auto-enrollment error:', error)
            // If still not authenticated, keep the enrollment data for later
            if (error.response?.status !== 401) {
              // Other errors - clear data
              localStorage.removeItem(enrollmentKey)
            }
          } finally {
            enrolling.value = false
          }
        } else if (autoEnroll && !enrollmentData) {
          // Auto enroll flag set but no enrollment data - clear the flag
          urlParams.delete('auto_enroll')
          const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '')
          window.history.replaceState({}, '', newUrl)
        } else if (enrollmentData && (Date.now() - enrollmentData.timestamp) >= 3600000) {
          // Clear old enrollment data
          localStorage.removeItem(enrollmentKey)
        }
      } catch (e) {
        console.error('Error processing pending enrollment:', e)
        localStorage.removeItem(enrollmentKey)
      }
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
</script>

<style scoped>
.prose {
  @apply text-gray-700;
}

/* Custom checkbox and radio styles */
input[type="checkbox"]:checked {
  @apply bg-primary-500 border-primary-500;
}

input[type="radio"]:checked + label {
  @apply border-primary-500 bg-primary-50;
}
</style>

