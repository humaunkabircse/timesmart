<template>
  <Head>
    <title>{{ pageTitle }}</title>
    <meta name="description" content="Complete your purchase securely. Enter your billing details and proceed with payment for your selected courses, handnotes, or services." />
  </Head>
  
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <!-- Checkout Content -->
    <Container>
      <div class="py-6 sm:py-8 lg:py-12">
        <!-- Page Title -->
        <!-- <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6">Checkout</h1> -->
        
        <div class="max-w-4xl mx-auto">
          <!-- Billing Details -->
          <div>
            <form @submit.prevent="handlePlaceOrderClick">
              <!-- Billing Details Card -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Billing Details</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                  <!-- Full Name -->
                  <div class="sm:col-span-2">
                    <label for="billing_name" class="block text-sm font-medium text-gray-700 mb-1">
                      Full Name <span class="text-red-500">*</span>
                    </label>
                    <input
                      id="billing_name"
                      v-model="form.billing_name"
                      type="text"
                      required
                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="Enter your full name"
                    />
                    <p v-if="errors.billing_name" class="mt-1 text-xs text-red-600">{{ errors.billing_name }}</p>
                  </div>

                  <!-- Mobile Number -->
                  <div>
                    <label for="billing_phone" class="block text-sm font-medium text-gray-700 mb-1">
                      Mobile Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <input
                        id="billing_phone"
                        v-model="form.billing_phone"
                        type="tel"
                        required
                        maxlength="11"
                        pattern="01[3-9][0-9]{8}"
                        @input="onPhoneInput"
                        @blur="validatePhoneNumber"
                        class="w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10"
                        :class="{
                          'border-gray-300': !form.billing_phone || (!errors.billing_phone && !isPhoneValid),
                          'border-green-500 bg-green-50': isPhoneValid && form.billing_phone,
                          'border-red-500 bg-red-50': errors.billing_phone
                        }"
                        placeholder="01XXXXXXXXX"
                      />
                      <!-- Validation icon -->
                      <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg v-if="isPhoneValid && form.billing_phone" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <svg v-else-if="errors.billing_phone" class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="errors.billing_phone" class="mt-1 text-xs text-red-600">{{ errors.billing_phone }}</p>
                    <p v-else class="mt-1 text-xs text-gray-500">Enter 11-digit BD number (e.g., 01712345678)</p>
                  </div>

                  <!-- Email -->
                  <div>
                    <label for="billing_email" class="block text-sm font-medium text-gray-700 mb-1">
                      Email <span class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <input
                      id="billing_email"
                      v-model="form.billing_email"
                      type="email"
                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="email@example.com"
                    />
                    <p v-if="errors.billing_email" class="mt-1 text-xs text-red-600">{{ errors.billing_email }}</p>
                  </div>

                  <!-- Street Address -->
                  <div class="sm:col-span-2">
                    <label for="billing_street" class="block text-sm font-medium text-gray-700 mb-1">
                      Address
                      <span v-if="requiresShippingAddress" class="text-red-500">*</span>
                      <span v-else class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <input
                      id="billing_street"
                      v-model="form.billing_street"
                      type="text"
                      :required="requiresShippingAddress"
                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="House, Village etc."
                    />
                    <p v-if="errors.billing_street" class="mt-1 text-xs text-red-600">{{ errors.billing_street }}</p>
                  </div>

                  <!-- Division -->
                  <div>
                    <label for="billing_division" class="block text-sm font-medium text-gray-700 mb-1">
                      Division
                      <span v-if="requiresShippingAddress" class="text-red-500">*</span>
                      <span v-else class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <Multiselect
                      id="billing_division"
                      v-model="form.billing_division_id"
                      :options="divisionOptions"
                      :searchable="true"
                      placeholder="Select Division"
                      :close-on-select="true"
                      :can-clear="false"
                      @update:modelValue="onDivisionChange"
                    />
                    <p v-if="errors.billing_division_id" class="mt-1 text-xs text-red-600">{{ errors.billing_division_id }}</p>
                  </div>

                  <!-- District -->
                  <div>
                    <label for="billing_district" class="block text-sm font-medium text-gray-700 mb-1">
                      District
                      <span v-if="requiresShippingAddress" class="text-red-500">*</span>
                      <span v-else class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <Multiselect
                      id="billing_district"
                      v-model="form.billing_district_id"
                      :options="districtOptions"
                      :searchable="true"
                      :placeholder="loadingDistricts ? 'Loading...' : 'Select District'"
                      :disabled="!form.billing_division_id || loadingDistricts"
                      :close-on-select="true"
                      :can-clear="false"
                      @update:modelValue="onDistrictChange"
                    />
                    <p v-if="errors.billing_district_id" class="mt-1 text-xs text-red-600">{{ errors.billing_district_id }}</p>
                  </div>

                  <!-- Thana -->
                  <div>
                    <label for="billing_thana" class="block text-sm font-medium text-gray-700 mb-1">
                      Thana
                      <span v-if="requiresShippingAddress" class="text-red-500">*</span>
                      <span v-else class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <Multiselect
                      id="billing_thana"
                      v-model="form.billing_thana_id"
                      :options="thanaOptions"
                      :searchable="true"
                      :placeholder="loadingThanas ? 'Loading...' : 'Select Thana'"
                      :disabled="!form.billing_district_id || loadingThanas"
                      :close-on-select="true"
                      :can-clear="false"
                    />
                    <p v-if="errors.billing_thana_id" class="mt-1 text-xs text-red-600">{{ errors.billing_thana_id }}</p>
                  </div>
                    <!-- Post Code -->
                    <div>
                    <label for="billing_post" class="block text-sm font-medium text-gray-700 mb-1">
                      Post Code <span class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <input
                      id="billing_post"
                      v-model="form.billing_post"
                      type="text"
                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="Post code"
                    />
                  </div>
                  <!-- Additional Note -->
                  <div class="sm:col-span-2">
                    <label for="additional_note" class="block text-sm font-medium text-gray-700 mb-1">
                      Note <span class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <textarea
                      id="additional_note"
                      v-model="form.additional_note"
                      rows="2"
                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="Special instructions..."
                    ></textarea>
                  </div>
                </div>
              </div>

              <!-- Order Details Card -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Details</h2>

                <!-- Order Items Table -->
                <div v-if="orderItems.length > 0" class="overflow-x-auto">
                  <table class="w-full text-sm">
                    <thead>
                      <tr class="border-b border-gray-200">
                        <th class="text-left py-2 px-2 font-semibold text-gray-700 w-20">Type</th>
                        <th class="text-left py-2 px-2 font-semibold text-gray-700">Name</th>
                        <th class="text-center py-2 px-2 font-semibold text-gray-700 w-20">Qty</th>
                        <th class="text-right py-2 px-2 font-semibold text-gray-700 w-24">Price</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Simple Courses (courses without subjects) -->
                      <tr
                        v-for="(item, index) in simpleCourses"
                        :key="'simple-course-' + index"
                        class="border-b border-gray-100"
                      >
                        <td class="py-3 px-2">
                          <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-blue-100 text-blue-700">
                            Course
                          </span>
                        </td>
                        <td class="py-3 px-2">
                          <div class="font-medium text-gray-900">{{ item.name }}</div>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700">
                          {{ item.quantity || 1 }}
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-gray-900">
                          ৳{{ formatPrice(item.price) }}
                        </td>
                      </tr>

                      <!-- Enrolled Subjects Row (all courses' subjects grouped) -->
                      <tr v-if="enrolledSubjects.length > 0" class="border-b border-gray-100">
                        <td class="py-3 px-2">
                          <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-blue-100 text-blue-700">
                            Enrolled Subject
                          </span>
                        </td>
                        <td class="py-3 px-2">
                          <div class="font-medium text-gray-900">{{ enrolledSubjectsList }}</div>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700">
                          {{ enrolledSubjects.length }}
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-gray-900">
                          ৳{{ formatPrice(enrolledSubjectsTotal) }}
                        </td>
                      </tr>

                      <!-- Ordered Books Row (all courses' books grouped) -->
                      <tr v-if="orderedBooks.length > 0" class="border-b border-gray-100">
                        <td class="py-3 px-2">
                          <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-green-100 text-green-700">
                            Ordered Book
                          </span>
                        </td>
                        <td class="py-3 px-2">
                          <div class="font-medium text-gray-900">{{ orderedBooksList }}</div>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700">
                          {{ orderedBooks.length }}
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-gray-900">
                          ৳{{ formatPrice(orderedBooksTotal) }}
                        </td>
                      </tr>

                      <!-- Handnote Row (all handnotes grouped in one row) -->
                      <tr v-if="handnoteItems.length > 0" class="border-b border-gray-100">
                        <td class="py-3 px-2">
                          <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-amber-100 text-amber-700">
                            Handnote
                          </span>
                        </td>
                        <td class="py-3 px-2">
                          <div class="font-medium text-gray-900">{{ handnoteName }}</div>
                          <div v-if="handnoteDescription" class="text-xs text-gray-500 mt-1">
                            {{ handnoteDescription }}
                          </div>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700">
                          {{ handnoteItemsTotalQuantity }}
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-gray-900">
                          ৳{{ formatPrice(handnotesTotal) }}
                        </td>
                      </tr>

                      <!-- Video Lecture Rows (grouped by lecture) -->
                      <tr
                        v-for="group in videoLectureGroups"
                        :key="'video-lecture-' + group.id"
                        class="border-b border-gray-100 last:border-b-0"
                      >
                        <td class="py-3 px-2 align-top">
                          <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-purple-100 text-purple-700">
                            Video Lecture
                          </span>
                        </td>
                        <td class="py-3 px-2">
                          <div class="font-medium text-gray-900">{{ group.title }}</div>
                          <ul class="mt-1.5 space-y-1">
                            <li
                              v-for="(line, lineIndex) in group.lines"
                              :key="lineIndex"
                              class="text-xs text-gray-600 flex justify-between gap-3"
                            >
                              <span>{{ line.subject }} — {{ line.version }}</span>
                              <span class="font-medium text-gray-800 whitespace-nowrap">৳{{ formatPrice(line.price) }}</span>
                            </li>
                          </ul>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700 align-top">
                          {{ group.quantity }}
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-gray-900 align-top">
                          ৳{{ formatPrice(group.total) }}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-6 text-gray-500">
                  <p class="text-sm">No items in your order.</p>
                  <a href="/" class="text-primary-600 hover:underline text-sm mt-1 inline-block">Browse courses</a>
                </div>

                <!-- Order Summary -->
                <div v-if="orderItems.length > 0" class="mt-4 pt-4 border-t border-gray-200 space-y-2">
                  <!-- Split Payment Summary -->
                  <template v-if="canUseSplitPayment && form.payment_method === 'cod'">
                    <!-- Books (COD) -->
                    <div class="mb-3 pb-3 border-b border-gray-200">
                      <p class="text-xs font-semibold text-gray-700 mb-2">Books (Cash on Delivery)</p>
                      <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Books Subtotal</span>
                        <span class="font-medium">৳{{ formatPrice(booksTotal) }}</span>
                      </div>
                      <div v-if="!loadingCharges && courierCharge > 0" class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Courier Charge</span>
                        <span class="font-medium">৳{{ formatPrice(courierCharge) }}</span>
                      </div>
                      <div class="flex justify-between text-sm font-semibold pt-1 border-t border-gray-100">
                        <span>Books Total (COD)</span>
                        <span class="text-primary-600">৳{{ formatPrice(booksTotal + courierCharge) }}</span>
                      </div>
                    </div>
                    
                    <!-- Subjects (Online) -->
                    <div class="mb-3 pb-3 border-b border-gray-200">
                      <p class="text-xs font-semibold text-gray-700 mb-2">Subjects (Online Payment)</p>
                      <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Subjects Subtotal</span>
                        <span class="font-medium">৳{{ formatPrice(subjectsTotal) }}</span>
                      </div>
                      <div v-if="!loadingCharges && paymentProcessingFee > 0" class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Payment Processing Fee</span>
                        <span class="font-medium">৳{{ formatPrice(paymentProcessingFee) }}</span>
                      </div>
                      <div class="flex justify-between text-sm font-semibold pt-1 border-t border-gray-100">
                        <span>Subjects Total (Online)</span>
                        <span class="text-primary-600">৳{{ formatPrice(subjectsTotal + paymentProcessingFee) }}</span>
                      </div>
                    </div>
                    
                    <!-- Grand Total -->
                    <div class="flex justify-between text-base font-bold pt-2 border-t-2 border-gray-300">
                      <span>Grand Total</span>
                      <span class="text-primary-600">৳{{ formatPrice(total) }}</span>
                    </div>
                  </template>
                  
                  <!-- Regular Summary (non-split payment) -->
                  <template v-else>
                    <div class="flex justify-between text-sm">
                      <span class="text-gray-600">Subtotal</span>
                      <span class="font-medium">৳{{ formatPrice(subtotal) }}</span>
                    </div>
                    <div v-if="discount > 0" class="flex justify-between text-sm">
                      <span class="text-gray-600">Discount</span>
                      <span class="font-medium text-green-600">-৳{{ formatPrice(discount) }}</span>
                    </div>
                    <div v-if="loadingCharges" class="flex justify-between text-sm text-gray-500">
                      <span>Loading charges...</span>
                    </div>
                    <div v-if="!loadingCharges && paymentProcessingFee > 0" class="flex justify-between text-sm">
                      <span class="text-gray-600">Payment Processing Fee</span>
                      <span class="font-medium">৳{{ formatPrice(paymentProcessingFee) }}</span>
                    </div>
                    <div v-if="!loadingCharges && courierCharge > 0" class="flex justify-between text-sm">
                      <span class="text-gray-600">Courier Charge</span>
                      <span class="font-medium">৳{{ formatPrice(courierCharge) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold pt-2 border-t border-gray-100">
                      <span>Total</span>
                      <span class="text-primary-600">৳{{ formatPrice(total) }}</span>
                    </div>
                  </template>
                </div>
              </div>

              <!-- Payment Method Card -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Payment</h2>

                <div class="flex flex-wrap gap-2">
                  <!-- Cash on Delivery (for books only when split payment) -->
                  <div v-if="hasPhysicalProduct || hasCourseBooks" class="flex flex-col">
                    <label
                      class="flex items-center gap-2 px-3 py-2 border-2 rounded-lg cursor-pointer transition-all"
                      :class="form.payment_method === 'cod'
                        ? 'border-primary-500 bg-primary-50'
                        : 'border-gray-200 hover:border-primary-300'"
                    >
                      <input
                        type="radio"
                        v-model="form.payment_method"
                        value="cod"
                        class="w-4 h-4 text-primary-600 focus:ring-primary-500"
                      />
                      <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                      </svg>
                      <span class="text-sm font-medium text-gray-900">Cash on Delivery</span>
                    </label>
                  </div>

                  <!-- SSL Commerz Payment -->
                  <label
                    class="flex items-center gap-2 px-3 py-2 border-2 rounded-lg cursor-pointer transition-all"
                    :class="form.payment_method === 'sslcommerz'
                      ? 'border-primary-500 bg-primary-50'
                      : 'border-gray-200 hover:border-primary-300'"
                  >
                    <input
                      type="radio"
                      v-model="form.payment_method"
                      value="sslcommerz"
                      class="w-4 h-4 text-primary-600 focus:ring-primary-500"
                    />
                    <img src="/admin-assets/images/sslcommerz.png" alt="SSLCommerz" class="h-6" />
                  </label>
                </div>

                <!-- Split Payment Notice -->
                <div v-if="canUseSplitPayment && form.payment_method === 'cod'" class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                  <p class="text-sm text-red-800 font-medium mb-1">Split Payment Selected</p>
                  <p class="text-xs text-red-700">
                    <span class="font-semibold">Books:</span> Cash on Delivery (৳{{ formatPrice(booksTotal + courierCharge) }})<br>
                    <span class="font-semibold">Subjects:</span> Online Payment Required (৳{{ formatPrice(subjectsTotal + paymentProcessingFee) }})
                  </p>
                  <p class="text-xs text-red-600 mt-2 italic">You will pay for subjects online now, and books on delivery.</p>
                </div>

                <!-- COD Only for Books Notice -->
                <p v-if="hasCourseBooks && form.payment_method === 'cod' && !canUseSplitPayment" class="mt-2 text-xs text-amber-600">
                  Cash on Delivery is only available for Books. Subjects must be paid online.
                </p>
                <p v-if="errors.payment_method" class="mt-2 text-xs text-red-600">{{ errors.payment_method }}</p>
              </div>

              <!-- Terms and Conditions -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
                <label class="flex items-start gap-2 cursor-pointer">
                  <input
                    type="checkbox"
                    v-model="form.agree_policies"
                    class="mt-0.5 w-4 h-4 text-primary-600 rounded focus:ring-primary-500"
                  />
                  <span class="text-xs text-gray-600 leading-relaxed">
                    I agree to the
                    <a href="/terms-and-conditions" target="_blank" class="text-primary-600 hover:underline">Terms</a>,
                    <a href="/privacy-policy" target="_blank" class="text-primary-600 hover:underline">Privacy</a> &
                    <a href="/refund-policy" target="_blank" class="text-primary-600 hover:underline">Refund Policy</a>
                    <span class="text-red-500">*</span>
                  </span>
                </label>
                <p v-if="errors.agree_policies" class="mt-2 text-xs text-red-600">{{ errors.agree_policies }}</p>
              </div>

              <!-- Submit Button -->
              <div>
                <button
                  type="button"
                  @click="handlePlaceOrderClick"
                  :disabled="processing"
                  class="w-full py-3 px-4 text-white font-semibold rounded-lg transition-colors"
                  :class="{
                    'bg-primary-600 hover:bg-primary-700': isFormReady && !processing,
                    'bg-gray-400 cursor-not-allowed': !isFormReady || processing,
                    'cursor-pointer': isFormReady && !processing,
                    'cursor-default': !isFormReady || processing
                  }"
                >
                  {{ processing ? 'Processing...' : 'Place Order' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />

    <!-- Error Toast -->
    <div v-if="errorMessage" class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-4 z-50 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg max-w-md">
      <div class="flex items-center gap-2">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm flex-1">{{ errorMessage }}</p>
        <button @click="errorMessage = ''" class="text-white hover:text-gray-200">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import axios from '../axios'
import { followCheckoutRedirect } from '../analytics/checkoutRedirect'
import Multiselect from '@vueform/multiselect'
import '@vueform/multiselect/themes/default.css'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import {
  trackBeginCheckout,
  trackAddShippingInfo,
  trackAddPaymentInfo,
  metaInitiateCheckout,
  metaAddPaymentInfo,
} from '../analytics'

const page = usePage()
const divisions = computed(() => page.props.divisions || [])
const prefilledBilling = computed(() => page.props.prefilledBilling || null)
const isLoggedIn = computed(() => page.props.isLoggedIn || false)
const seoSiteTitle = computed(() => page.props.seoSiteTitle || page.props.siteName || page.props.brandName || '')

// Page title for SEO
const pageTitle = computed(() => {
  return `Checkout - ${seoSiteTitle.value}`
})

const districts = ref([])
const thanas = ref([])
const loadingDistricts = ref(false)
const loadingThanas = ref(false)
const loadingCharges = ref(false)
const processing = ref(false)
const errorMessage = ref('')
const errors = ref({})

// Computed options for Multiselect
const divisionOptions = computed(() => {
  return divisions.value.map(d => ({ value: d.id, label: d.name }))
})

const districtOptions = computed(() => {
  return districts.value.map(d => ({ value: d.id, label: d.name }))
})

const thanaOptions = computed(() => {
  return thanas.value.map(t => ({ value: t.id, label: t.name }))
})

// Filter course items
const courseItems = computed(() => {
  return orderItems.value.filter(item => item.type === 'course')
})

// Filter simple courses (courses without subjects/details)
const simpleCourses = computed(() => {
  return courseItems.value.filter(item => {
    // Simple courses have no details or empty details array
    return !item.details || !Array.isArray(item.details) || item.details.length === 0
  })
})

// Filter handnote items
const handnoteItems = computed(() => {
  return orderItems.value.filter(item => item.type === 'handnote-book')
})

// Filter video lecture version items
const videoLectureItems = computed(() => {
  return orderItems.value.filter(item => item.type === 'video-lecture-version')
})

// Group video lecture items by lecture for order details display
const videoLectureGroups = computed(() => {
  const groups = {}

  videoLectureItems.value.forEach((item) => {
    const meta = item.metadata || {}
    const lectureId = meta.video_lecture_id || 'unknown'
    const lectureTitle = meta.video_lecture_title
      || (item.name ? String(item.name).split(' — ')[0] : null)
      || 'Video Lecture'
    const subjectName = meta.subject_name || item.details?.subject || 'Subject'
    const versionLabel = meta.version_type
      ? (meta.version_type === 'ongoing' ? 'Ongoing' : 'Completed')
      : (item.details?.version || 'Video')
    const price = Number(item.price || 0) * Number(item.quantity || 1)

    if (!groups[lectureId]) {
      groups[lectureId] = {
        id: lectureId,
        title: lectureTitle,
        lines: [],
        quantity: 0,
        total: 0,
      }
    }

    groups[lectureId].lines.push({
      subject: subjectName,
      version: versionLabel,
      price,
    })
    groups[lectureId].quantity += Number(item.quantity || 1)
    groups[lectureId].total += price
  })

  return Object.values(groups)
})

// Extract enrolled subjects from all course items
const enrolledSubjects = computed(() => {
  const allSubjects = []
  
  courseItems.value.forEach(courseItem => {
    if (courseItem.details && Array.isArray(courseItem.details)) {
      courseItem.details.forEach(detail => {
        const subjectName = detail.subjectName || ''
        if (subjectName) {
          allSubjects.push({
            name: subjectName,
            price: detail.subjectPrice || 0,
            courseName: courseItem.name || 'Course'
          })
        }
      })
    }
  })
  
  return allSubjects
})

// Extract ordered books from all course items
const orderedBooks = computed(() => {
  const allBooks = []
  
  courseItems.value.forEach(courseItem => {
    if (courseItem.details && Array.isArray(courseItem.details)) {
      courseItem.details.forEach(detail => {
        const subjectName = detail.subjectName || ''
        const bookVersion = detail.bookVersion || ''
        const bookPrice = detail.bookPrice || 0
        
        // Only include books (not "No Book")
        if (bookVersion && bookVersion !== 'No Book' && bookPrice > 0) {
          allBooks.push({
            displayName: `${subjectName} - ${bookVersion}`,
            price: bookPrice,
            courseName: courseItem.name || 'Course'
          })
        }
      })
    }
  })
  
  return allBooks
})

// Calculate total price for enrolled subjects
const enrolledSubjectsTotal = computed(() => {
  return enrolledSubjects.value.reduce((sum, subject) => sum + (subject.price || 0), 0)
})

// Calculate total price for ordered books
const orderedBooksTotal = computed(() => {
  return orderedBooks.value.reduce((sum, book) => sum + (book.price || 0), 0)
})

// Get comma-separated list of enrolled subjects
const enrolledSubjectsList = computed(() => {
  return enrolledSubjects.value.map(s => s.name).join(', ')
})

// Get comma-separated list of ordered books
const orderedBooksList = computed(() => {
  return orderedBooks.value.map(b => b.displayName).join(', ')
})

// Total price for handnotes (aggregated)
const handnotesTotal = computed(() => {
  return handnoteItems.value.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0)
})

// Total quantity for handnotes
const handnoteItemsTotalQuantity = computed(() => {
  return handnoteItems.value.reduce((sum, item) => sum + (item.quantity || 1), 0)
})

// Handnote name (use handnote title from metadata)
const handnoteName = computed(() => {
  if (handnoteItems.value.length === 0) return ''
  // Get title from metadata or extract from name
  const firstItem = handnoteItems.value[0]
  return firstItem.metadata?.handnote_title || firstItem.name?.split(' - ')[0] || 'Handnote'
})

// Handnote description (all selected books with versions comma-separated)
const handnoteDescription = computed(() => {
  // Get book details from all handnote items
  const allBooks = handnoteItems.value.map(item => {
    // Check metadata first (from HandnoteDetails.vue structure)
    if (item.metadata) {
      const bookName = item.metadata.book_name || ''
      const bookVersion = item.metadata.book_version || ''
      if (bookName) {
        return bookVersion ? `${bookName} (${bookVersion})` : bookName
      }
    }
    // Fallback: check details object
    if (item.details && typeof item.details === 'object' && !Array.isArray(item.details)) {
      const bookVersion = item.details.book_version || ''
      return bookVersion || ''
    }
    // Fallback: check if details is array
    if (item.details && Array.isArray(item.details)) {
      return item.details.map(d => {
        const name = d.subjectName || d.book_name || d.name || ''
        const version = d.bookVersion || d.book_version || ''
        return version ? `${name} (${version})` : name
      }).filter(Boolean).join(', ')
    }
    return ''
  }).filter(Boolean)
  
  return allBooks.join(', ')
})

// Form data
const form = ref({
  billing_name: '',
  billing_phone: '',
  billing_email: '',
  billing_company: '',
  billing_country: 'Bangladesh',
  billing_street: '',
  billing_division_id: '',
  billing_district_id: '',
  billing_thana_id: '',
  billing_post: '',
  additional_note: '',
  payment_method: '',
  agree_policies: false,
})

// Order data
const orderItems = ref([])
const subtotal = ref(0)
const discount = ref(0)
const paymentProcessingFee = ref(0)
const courierCharge = ref(0)
const total = computed(() => subtotal.value - discount.value + paymentProcessingFee.value + courierCharge.value)
const hasTrackedBeginCheckout = ref(false)
const trackedShippingThanaId = ref(null)

const analyticsItems = () => orderItems.value.map((item) => ({
  item_id: item.id,
  item_name: item.name,
  item_category: item.type,
  item_variant: item.metadata?.book_version || item.metadata?.version_type || undefined,
  price: item.price,
  quantity: item.quantity || 1,
}))

// Check if there are any print copy handnotes (COD only available for print copy handnotes)
const hasPhysicalProduct = computed(() => {
  // Only check handnote items (not courses)
  return handnoteItems.value.some(item => {
    // Check metadata first (most reliable source from HandnoteDetails.vue)
    const bookType = item.metadata?.book_type
    // Fallback to details.book_type (may be string like "Print Copy")
    const detailsBookType = item.details?.book_type
    
    // Check for print_copy in various formats
    return bookType === 'print_copy' || 
           detailsBookType === 'print_copy' ||
           detailsBookType === 'Print Copy'
  })
})

// Check if there are books from courses (can be COD)
const hasCourseBooks = computed(() => {
  return orderedBooks.value.length > 0
})

const requiresShippingAddress = computed(() => {
  return hasPhysicalProduct.value || hasCourseBooks.value
})

// Check if there are subjects that need online payment
const hasSubjectsForOnlinePayment = computed(() => {
  return enrolledSubjects.value.length > 0
})

// Check if split payment is possible (books COD, subjects online)
const canUseSplitPayment = computed(() => {
  return hasCourseBooks.value && hasSubjectsForOnlinePayment.value
})

// Calculate totals for split payment
const booksTotal = computed(() => {
  return orderedBooksTotal.value
})

const subjectsTotal = computed(() => {
  return enrolledSubjectsTotal.value
})

// Check if COD is selected for books
const isBooksCod = computed(() => {
  return form.value.payment_method === 'cod' && canUseSplitPayment.value
})

// Bangladesh phone number regex pattern
// Valid formats: 013, 014, 015, 016, 017, 018, 019 followed by 8 digits
const bdPhoneRegex = /^01[3-9]\d{8}$/

// Check if phone number is valid Bangladeshi mobile number
const isPhoneValid = computed(() => {
  const phone = form.value.billing_phone?.replace(/\s/g, '') || ''
  return bdPhoneRegex.test(phone)
})

// Handle phone input - allow only digits and restrict to valid format
const onPhoneInput = (event) => {
  // Remove any non-digit characters
  let value = event.target.value.replace(/\D/g, '')
  
  // Limit to 11 digits
  if (value.length > 11) {
    value = value.slice(0, 11)
  }
  
  form.value.billing_phone = value
  
  // Clear error if phone becomes valid
  if (bdPhoneRegex.test(value)) {
    errors.value.billing_phone = ''
  }
}

// Validate phone number on blur
const validatePhoneNumber = () => {
  const phone = form.value.billing_phone?.replace(/\s/g, '') || ''
  
  if (!phone) {
    errors.value.billing_phone = 'Mobile number is required'
  } else if (!phone.startsWith('01')) {
    errors.value.billing_phone = 'Number must start with 01'
  } else if (phone.length > 2 && !/^01[3-9]/.test(phone)) {
    errors.value.billing_phone = 'Invalid operator code. Valid: 013-019'
  } else if (phone.length < 11) {
    errors.value.billing_phone = `Enter ${11 - phone.length} more digit(s)`
  } else if (!bdPhoneRegex.test(phone)) {
    errors.value.billing_phone = 'Invalid Bangladesh mobile number'
  } else {
    errors.value.billing_phone = ''
  }
}

// Check if form is ready for submission
const isFormReady = computed(() => {
  // Check required fields
  const hasName = !!form.value.billing_name?.trim()
  const hasValidPhone = isPhoneValid.value
  const hasStreet = !requiresShippingAddress.value || !!form.value.billing_street?.trim()
  const hasDivision = !requiresShippingAddress.value || !!form.value.billing_division_id
  const hasDistrict = !requiresShippingAddress.value || !!form.value.billing_district_id
  const hasThana = !requiresShippingAddress.value || !!form.value.billing_thana_id
  const hasPaymentMethod = !!form.value.payment_method
  const hasPoliciesAgreed = form.value.agree_policies
  const hasItems = orderItems.value.length > 0
  
  return hasName && hasValidPhone && hasStreet && hasDivision && hasDistrict && hasThana && hasPaymentMethod && hasPoliciesAgreed && hasItems
})

// Format price as whole number (no decimals)
const formatPrice = (price) => {
  if (price === null || price === undefined) return '0'
  const rounded = Math.round(parseFloat(price) || 0)
  return new Intl.NumberFormat('en-BD', { maximumFractionDigits: 0 }).format(rounded)
}

// Load districts when division changes
const onDivisionChange = async () => {
  form.value.billing_district_id = ''
  form.value.billing_thana_id = ''
  districts.value = []
  thanas.value = []
  
  if (!form.value.billing_division_id) return
  
  loadingDistricts.value = true
  try {
    const response = await axios.get(`/api/divisions/${form.value.billing_division_id}/districts`)
    districts.value = response.data
  } catch (error) {
    console.error('Error loading districts:', error)
  } finally {
    loadingDistricts.value = false
  }
}

// Load thanas when district changes
const onDistrictChange = async () => {
  form.value.billing_thana_id = ''
  thanas.value = []
  
  if (!form.value.billing_district_id) return
  
  loadingThanas.value = true
  try {
    const response = await axios.get(`/api/districts/${form.value.billing_district_id}/thanas`)
    console.log('Thanas API response:', response.data)
    
    // Ensure response.data is an array
    if (Array.isArray(response.data)) {
      thanas.value = response.data
      
      // Show warning if no thanas found
      if (response.data.length === 0) {
        console.warn(`No thanas found for district ID: ${form.value.billing_district_id}`)
        errorMessage.value = 'No thanas available for this district. Please contact support.'
      } else {
        errorMessage.value = '' // Clear error if data loaded successfully
      }
    } else {
      console.error('Invalid response format from thanas API:', response.data)
      errorMessage.value = 'Error loading thanas. Please try again.'
      thanas.value = []
    }
  } catch (error) {
    console.error('Error loading thanas:', error)
    console.error('Error details:', {
      message: error.message,
      response: error.response?.data,
      status: error.response?.status
    })
    
    // Show user-friendly error message
    if (error.response?.status === 404) {
      errorMessage.value = 'District not found. Please select a valid district.'
    } else if (error.response?.status >= 500) {
      errorMessage.value = 'Server error. Please try again later.'
    } else {
      errorMessage.value = 'Error loading thanas. Please try again.'
    }
    
    thanas.value = []
  } finally {
    loadingThanas.value = false
  }
}

// Load order items from localStorage and fetch charges
const loadOrderItems = async () => {
  const checkoutData = localStorage.getItem('checkout_items')
  if (checkoutData) {
    try {
      const data = JSON.parse(checkoutData)
      if (data.items && Array.isArray(data.items)) {
        orderItems.value = data.items
        subtotal.value = data.subtotal || 0
        if (!hasTrackedBeginCheckout.value && orderItems.value.length > 0) {
          const items = analyticsItems()
          trackBeginCheckout({ items, value: subtotal.value })
          metaInitiateCheckout({ items, value: subtotal.value })
          hasTrackedBeginCheckout.value = true
        }
        // hasPhysicalProduct is now computed, so we don't need to set it here
        
        // Always fetch charges from backend to ensure they're up-to-date
        await fetchCharges()
      }
    } catch (e) {
      console.error('Error loading checkout items:', e)
    }
  }
}

// Fetch charges from backend
const fetchCharges = async () => {
  if (orderItems.value.length === 0) {
    paymentProcessingFee.value = 0
    courierCharge.value = 0
    return
  }
  
  loadingCharges.value = true
  
  try {
    // Prepare items for API request - match backend validation requirements
    const itemsForApi = orderItems.value.map(item => {
      const apiItem = {
        type: item.type,
        id: item.id,
      }
      
      // For course items, include metadata with selectedItems
      if (item.type === 'course') {
        apiItem.metadata = {
          selectedItems: item.metadata?.selectedItems || item.details || []
        }
      } 
      // For handnote-book items, include metadata and price/quantity
      else if (item.type === 'handnote-book') {
        apiItem.metadata = item.metadata || item.details || {}
        apiItem.price = item.price || 0
        apiItem.quantity = item.quantity || 1
      }
      // For video lecture versions
      else if (item.type === 'video-lecture-version') {
        apiItem.metadata = item.metadata || {}
        apiItem.price = item.price || 0
        apiItem.quantity = item.quantity || 1
      }
      
      return apiItem
    })
    
    console.log('Fetching charges with items:', JSON.stringify(itemsForApi, null, 2))
    
    // Prepare request data with thana_id if available
    const requestData = {
      items: itemsForApi
    }
    
    // Include thana_id if selected
    if (form.value.billing_thana_id) {
      requestData.thana_id = Number(form.value.billing_thana_id)
    }
    
    const response = await axios.post('/api/checkout/get-order-preview', requestData)
    
    console.log('Charges response:', response.data)
    
    if (response.data) {
      paymentProcessingFee.value = Math.round(parseFloat(response.data.payment_processing_fee) || 0)
      courierCharge.value = parseFloat(response.data.courier_charge) || 0
      
      console.log('Charges set - Payment Fee:', paymentProcessingFee.value, 'Courier:', courierCharge.value)
      
      // Update localStorage with charges
      const checkoutData = localStorage.getItem('checkout_items')
      if (checkoutData) {
        const data = JSON.parse(checkoutData)
        data.payment_processing_fee = paymentProcessingFee.value
        data.courier_charge = courierCharge.value
        localStorage.setItem('checkout_items', JSON.stringify(data))
      }

      if (
        form.value.billing_thana_id
        && trackedShippingThanaId.value !== String(form.value.billing_thana_id)
      ) {
        trackAddShippingInfo({
          items: analyticsItems(),
          value: total.value,
          shippingTier: 'courier',
        })
        trackedShippingThanaId.value = String(form.value.billing_thana_id)
      }
    }
  } catch (error) {
    console.error('Error fetching charges:', error)
    console.error('Error response:', error.response?.data)
    console.error('Error status:', error.response?.status)
    console.error('Error config:', error.config)
    // Set defaults if API fails
    paymentProcessingFee.value = 0
    courierCharge.value = 0
    errorMessage.value = 'Failed to load charges. Please refresh the page.'
  } finally {
    loadingCharges.value = false
  }
}

// Preselect payment method if only one option is available
const preselectPaymentMethod = () => {
  // If no physical product (print copy handnotes) and no course books, only SSL Commerz is available
  if (!hasPhysicalProduct.value && !hasCourseBooks.value && !form.value.payment_method) {
    form.value.payment_method = 'sslcommerz'
  }
}

// Prefill form with user data
const prefillForm = async () => {
  if (prefilledBilling.value) {
    form.value.billing_name = prefilledBilling.value.name || ''
    form.value.billing_phone = prefilledBilling.value.phone || ''
    form.value.billing_email = prefilledBilling.value.email || ''
    form.value.billing_company = prefilledBilling.value.company || ''
    form.value.billing_country = prefilledBilling.value.country || 'Bangladesh'
    form.value.billing_street = prefilledBilling.value.street || ''
    form.value.billing_division_id = prefilledBilling.value.division_id || ''
    form.value.billing_post = prefilledBilling.value.post || ''
    
    // Load districts if division is prefilled
    if (form.value.billing_division_id) {
      loadingDistricts.value = true
      try {
        const response = await axios.get(`/api/divisions/${form.value.billing_division_id}/districts`)
        districts.value = response.data
        // Now set the district after districts are loaded
        form.value.billing_district_id = prefilledBilling.value.district_id || ''
        
        // Load thanas if district is prefilled
        if (form.value.billing_district_id) {
          loadingThanas.value = true
          try {
            const thanaResponse = await axios.get(`/api/districts/${form.value.billing_district_id}/thanas`)
            console.log('Thanas API response (prefill):', thanaResponse.data)
            
            // Ensure response.data is an array
            if (Array.isArray(thanaResponse.data)) {
              thanas.value = thanaResponse.data
              // Now set the thana after thanas are loaded
              form.value.billing_thana_id = prefilledBilling.value.thana_id || ''
              
              if (thanaResponse.data.length === 0) {
                console.warn(`No thanas found for district ID: ${form.value.billing_district_id}`)
              }
            } else {
              console.error('Invalid response format from thanas API (prefill):', thanaResponse.data)
              thanas.value = []
            }
          } catch (error) {
            console.error('Error loading thanas (prefill):', error)
            console.error('Error details:', {
              message: error.message,
              response: error.response?.data,
              status: error.response?.status
            })
            thanas.value = []
          } finally {
            loadingThanas.value = false
          }
        }
      } catch (error) {
        console.error('Error loading districts:', error)
      } finally {
        loadingDistricts.value = false
      }
    }
  }
}

// Validate form
const validateForm = () => {
  errors.value = {}
  
  if (!form.value.billing_name) {
    errors.value.billing_name = 'Full name is required'
  }
  
  if (!form.value.billing_phone) {
    errors.value.billing_phone = 'Mobile number is required'
  } else if (!bdPhoneRegex.test(form.value.billing_phone.replace(/\s/g, ''))) {
    errors.value.billing_phone = 'Please enter a valid Bangladesh mobile number (01X-XXXXXXXX)'
  }
  
  if (form.value.billing_email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.billing_email)) {
    errors.value.billing_email = 'Please enter a valid email address'
  }
  
  if (requiresShippingAddress.value) {
    if (!form.value.billing_street) {
      errors.value.billing_street = 'Street address is required'
    }
    
    if (!form.value.billing_division_id) {
      errors.value.billing_division_id = 'Please select a division'
    }
    
    if (!form.value.billing_district_id) {
      errors.value.billing_district_id = 'Please select a district'
    }
    
    if (!form.value.billing_thana_id) {
      errors.value.billing_thana_id = 'Please select a thana'
    }
  }
  
  if (!form.value.payment_method) {
    errors.value.payment_method = 'Please select a payment method'
  }
  
  if (!form.value.agree_policies) {
    errors.value.agree_policies = 'You must agree to the Terms & Conditions, Privacy Policy, and Refund Policy'
  }
  
  return Object.keys(errors.value).length === 0
}

// Handle place order button click - always validate and show errors
const handlePlaceOrderClick = () => {
  // Always validate to show errors
  const isValid = validateForm()
  
  if (!isValid) {
    // Scroll to first error
    nextTick(() => {
      const firstError = document.querySelector('.text-red-600')
      if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' })
      }
    })
    return
  }
  
  // Only proceed if form is ready
  if (isFormReady.value && !processing.value) {
    placeOrder()
  }
}

// Analytics safety nets: make sure shipping/payment info events are sent at least once per
// selected value, even when the value was prefilled/defaulted or the charges request failed.
const trackedPaymentMethod = ref(null)

const ensureShippingInfoTracked = () => {
  const thanaId = form.value.billing_thana_id
  if (
    !requiresShippingAddress.value
    || !thanaId
    || orderItems.value.length === 0
    || trackedShippingThanaId.value === String(thanaId)
  ) {
    return
  }

  trackAddShippingInfo({
    items: analyticsItems(),
    value: total.value,
    shippingTier: 'courier',
  })
  trackedShippingThanaId.value = String(thanaId)
}

const ensurePaymentInfoTracked = () => {
  const paymentMethod = form.value.payment_method
  if (!paymentMethod || orderItems.value.length === 0 || trackedPaymentMethod.value === paymentMethod) {
    return
  }

  const payload = {
    items: analyticsItems(),
    value: total.value,
    paymentType: paymentMethod,
  }
  trackAddPaymentInfo(payload)
  metaAddPaymentInfo({
    items: payload.items,
    value: payload.value,
    paymentType: paymentMethod,
  })
  trackedPaymentMethod.value = paymentMethod
}

// Place order
const placeOrder = async () => {
  if (!validateForm()) {
    // Scroll to first error
    const firstError = document.querySelector('.text-red-600')
    if (firstError) {
      firstError.scrollIntoView({ behavior: 'smooth', block: 'center' })
    }
    return
  }
  
  if (orderItems.value.length === 0) {
    errorMessage.value = 'Your cart is empty. Please add items before checkout.'
    return
  }

  // Guarantee shipping/payment analytics were sent before the order is submitted
  ensureShippingInfoTracked()
  ensurePaymentInfoTracked()
  
  processing.value = true
  errorMessage.value = ''
  
  try {
    // Validate IDs are present and valid before sending when shipping is required
    if (requiresShippingAddress.value && (!form.value.billing_division_id || !form.value.billing_district_id || !form.value.billing_thana_id)) {
      errorMessage.value = 'Please select division, district, and thana.'
      processing.value = false
      return
    }
    
    // Prepare request data - ensure all required fields are present and properly formatted
    const requestData = {
      billing_name: form.value.billing_name?.trim(),
      billing_phone: form.value.billing_phone?.trim(),
      billing_email: form.value.billing_email?.trim() || null,
      billing_company: form.value.billing_company?.trim() || null,
      billing_country: form.value.billing_country || 'Bangladesh',
      billing_street: form.value.billing_street?.trim() || null,
      // Ensure IDs are integers when provided (multiselect returns values as strings or numbers)
      billing_division_id: form.value.billing_division_id ? Number(form.value.billing_division_id) : null,
      billing_district_id: form.value.billing_district_id ? Number(form.value.billing_district_id) : null,
      billing_thana_id: form.value.billing_thana_id ? Number(form.value.billing_thana_id) : null,
      billing_post: form.value.billing_post?.trim() || null,
      additional_note: form.value.additional_note?.trim() || null,
      payment_method: form.value.payment_method,
      // Laravel's 'accepted' rule accepts: 'yes', 'on', 1, true, or '1'
      // Send 1 for true to ensure proper validation
      agree_policies: form.value.agree_policies ? 1 : 0,
      items: orderItems.value.map(item => ({
        type: item.type,
        id: Number(item.id),
        name: String(item.name || '').trim(),
        price: Number(item.price),
        quantity: Number(item.quantity || 1),
        metadata: item.metadata || item.details || {},
      })),
    }
    
    // Validate that all required numeric fields are valid
    if (
      (requestData.billing_division_id !== null && isNaN(requestData.billing_division_id)) ||
      (requestData.billing_district_id !== null && isNaN(requestData.billing_district_id)) ||
      (requestData.billing_thana_id !== null && isNaN(requestData.billing_thana_id))
    ) {
      errorMessage.value = 'Invalid location selection. Please reselect division, district, and thana.'
      processing.value = false
      return
    }
    
    // Final validation before sending
    if (!requestData.billing_name || !requestData.billing_phone || (requiresShippingAddress.value && !requestData.billing_street)) {
      errorMessage.value = 'Please fill in all required fields.'
      processing.value = false
      return
    }
    
    if (!requestData.payment_method) {
      errorMessage.value = 'Please select a payment method.'
      processing.value = false
      return
    }
    
    if (!requestData.agree_policies) {
      errorMessage.value = 'You must agree to the Terms & Conditions, Privacy Policy, and Refund Policy.'
      processing.value = false
      return
    }
    
    if (!requestData.items || requestData.items.length === 0) {
      errorMessage.value = 'Your cart is empty. Please add items before checkout.'
      processing.value = false
      return
    }
    
    console.log('Sending checkout request:', JSON.stringify(requestData, null, 2))
    console.log('Order items:', orderItems.value)
    console.log('Items being sent:', requestData.items)
    
    const response = await axios.post('/api/checkout/process', requestData, {
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })
    
    console.log('Checkout response:', response.data)
    
    if (response.data.success) {
      // Clear checkout items from localStorage
      localStorage.removeItem('checkout_items')
      
      // Redirect based on payment method
      if (response.data.redirect_url) {
        followCheckoutRedirect(response.data.redirect_url)
      } else {
        router.visit('/student/billing')
      }
    } else {
      errorMessage.value = response.data.message || 'Failed to place order'
    }
  } catch (error) {
    console.error('Checkout error:', error)
    console.error('Error response:', error.response?.data)
    console.error('Error status:', error.response?.status)
    console.error('Error config:', error.config)
    
    // Handle CSRF token mismatch (419)
    if (error.response?.status === 419 || error.message?.includes('CSRF') || error.message?.includes('419') || error.message?.includes('Session expired')) {
      errorMessage.value = error.userMessage || 'Your session has expired. Please refresh the page and try again.'
      // Add a refresh button action
      setTimeout(() => {
        if (confirm('Your session has expired. Would you like to refresh the page?')) {
          window.location.reload()
        }
      }, 500)
      processing.value = false
      return
    }
    
    // Handle validation errors
    if (error.response?.status === 422 && error.response?.data?.errors) {
      errors.value = {}
      Object.keys(error.response.data.errors).forEach(key => {
        errors.value[key] = error.response.data.errors[key][0]
      })
      // Show first error message
      const firstErrorKey = Object.keys(error.response.data.errors)[0]
      errorMessage.value = error.response.data.errors[firstErrorKey][0] || 'Please check the form for errors.'
      
      // Scroll to first error field
      nextTick(() => {
        const firstError = document.querySelector('.text-red-600')
        if (firstError) {
          firstError.scrollIntoView({ behavior: 'smooth', block: 'center' })
        }
      })
    } else if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else if (error.response?.data?.error) {
      errorMessage.value = error.response.data.error
    } else if (error.response?.status === 400) {
      // Handle 400 Bad Request specifically
      const responseData = error.response?.data
      if (responseData?.message) {
        errorMessage.value = responseData.message
      } else if (responseData?.error) {
        errorMessage.value = responseData.error
      } else {
        errorMessage.value = 'Payment initialization failed. Please check your payment details and try again.'
      }
    } else if (error.message) {
      errorMessage.value = error.message
    } else {
      errorMessage.value = 'An error occurred. Please try again.'
    }
    
    // Log full error for debugging
    if (process.env.NODE_ENV === 'development') {
      console.error('Full error details:', {
        message: error.message,
        response: error.response?.data,
        status: error.response?.status,
        requestData: requestData
      })
    }
  } finally {
    processing.value = false
  }
}

// Watch for changes in hasPhysicalProduct to update payment method selection
watch(hasPhysicalProduct, () => {
  preselectPaymentMethod()
}, { immediate: false })

// Watch for thana changes to refetch charges
watch(() => form.value.billing_thana_id, async (newThanaId, oldThanaId) => {
  // Only refetch if thana actually changed and we have order items
  if (newThanaId !== oldThanaId && orderItems.value.length > 0 && newThanaId) {
    await fetchCharges()
  }
})

watch(() => form.value.payment_method, (paymentMethod, previousPaymentMethod) => {
  if (!paymentMethod || paymentMethod === previousPaymentMethod || orderItems.value.length === 0) return

  ensurePaymentInfoTracked()
})

onMounted(async () => {
  await loadOrderItems()
  preselectPaymentMethod() // Preselect after loading items
  await prefillForm()
})
</script>

<style scoped>
/* Custom checkbox and radio styles */
input[type="checkbox"]:checked {
  @apply bg-primary-500 border-primary-500;
}

input[type="radio"]:checked {
  @apply border-primary-500;
}
</style>

<style>
/* Vue Multiselect mobile-friendly styles */
.multiselect {
  min-height: 42px !important;
  font-size: 1rem !important;
}

.multiselect__tags {
  min-height: 42px !important;
  padding: 0.625rem 0.75rem !important;
  border: 1px solid #d1d5db !important;
  border-radius: 0.5rem !important;
  font-size: 1rem !important;
}

.multiselect__single {
  font-size: 1rem !important;
  line-height: 1.5 !important;
  padding: 0 !important;
  margin-bottom: 0 !important;
}

.multiselect__placeholder {
  font-size: 1rem !important;
  color: #6b7280 !important;
  padding-top: 0 !important;
  margin-bottom: 0 !important;
}

.multiselect__input,
.multiselect__input:focus {
  font-size: 1rem !important;
  padding: 0 !important;
  margin: 0 !important;
}

.multiselect__content-wrapper {
  border: 1px solid #d1d5db !important;
  border-radius: 0.5rem !important;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
  z-index: 9999 !important;
}

.multiselect__option {
  padding: 0.75rem 1rem !important;
  font-size: 1rem !important;
  line-height: 1.5 !important;
}

.multiselect__option--highlight {
  background-color: #3b82f6 !important;
  color: white !important;
}

.multiselect__option--selected {
  background-color: #eff6ff !important;
  color: #1e40af !important;
}

.multiselect--disabled .multiselect__tags {
  background-color: #f3f4f6 !important;
  cursor: not-allowed !important;
}

/* Mobile-specific adjustments */
@media (max-width: 640px) {
  .multiselect {
    min-height: 44px !important;
  }
  
  .multiselect__tags {
    min-height: 44px !important;
    font-size: 1rem !important;
  }
  
  .multiselect__single {
    font-size: 1rem !important;
  }
  
  .multiselect__option {
    padding: 0.875rem 1rem !important;
    font-size: 1rem !important;
  }
}

/* Tablet and up */
@media (min-width: 640px) {
  .multiselect {
    min-height: 40px !important;
  }
  
  .multiselect__tags {
    min-height: 40px !important;
    font-size: 0.875rem !important;
  }
  
  .multiselect__single {
    font-size: 0.875rem !important;
  }
  
  .multiselect__option {
    font-size: 0.875rem !important;
  }
}
</style>

