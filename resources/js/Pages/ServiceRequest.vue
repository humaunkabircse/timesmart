<template>
  <Head>
    <title>{{ pageTitle }}</title>
    <meta v-if="service.name" name="description" :content="`Request ${service.name} service from ${seoSiteTitle}. ${service.short_description || ''}`.substring(0, 160)" />
  </Head>
  
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <!-- Service Request Content -->
    <Container>
      <div class="py-6 sm:py-8 lg:py-12">
        <!-- Service Info Section -->
        <div v-if="service.show_description" class="max-w-4xl mx-auto mb-8">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div clas="grid grid-cols-1 md:grid-cols-3 gap-6">
              <!-- Service Image -->
              <div v-if="service.image" class="md:col-span-1">
                <img
                  :src="service.image"
                  :alt="service.name"
                  class="w-full h-auto rounded-lg"
                />
              </div>
              
              <!-- Service Details -->
              <div :class="service.image ? 'md:col-span-2' : 'md:col-span-3'">
                <Heading :level="1" size="2xl" weight="bold" color="dark" class="mb-3">
                  {{ service.name }}
                </Heading>
                
                <div v-if="service.short_description" class="text-gray-600 mb-4">
                  {{ service.short_description }}
                </div>
                
                <div v-if="service.description" class="text-gray-700 mb-4 prose max-w-none">
                  <div v-html="service.description"></div>
                </div>
                
                <!-- Price -->
                <div class="mb-4">
                  <span v-if="service.requires_payment && service.price > 0" class="text-3xl font-bold text-primary-500">
                    ৳{{ formatPrice(service.price) }}
                  </span>
                  <span v-else class="text-lg font-semibold text-green-600">
                    Free Service
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Instructions -->
          <div v-if="service.instructions" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-blue-900 mb-2">Instructions</h3>
            <div class="text-blue-800 prose max-w-none" v-html="service.instructions"></div>
          </div>
        </div>

        <!-- Service Request Form -->
        <div class="max-w-4xl mx-auto">
          <!-- Debug: Show all errors (remove in production) -->
          <div v-if="Object.keys(errors).length > 0" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
            <h3 class="text-sm font-semibold text-red-900 mb-2">Validation Errors:</h3>
            <ul class="text-xs text-red-800 space-y-1">
              <li v-for="(error, key) in errors" :key="key">
                <strong>{{ key }}:</strong> {{ error }}
              </li>
            </ul>
          </div>
          
          <form @submit.prevent="handleSubmit">
            <!-- Service Fields Section -->
            <div v-if="sortedFields.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4">Service Information</h2>
              
              <div class="space-y-4">
                <div
                  v-for="field in sortedFields"
                  :key="field.id"
                  :class="field.type === 'checkbox' || field.type === 'radio' ? '' : 'mb-4'"
                >
                  <label :for="`field_${field.id}`" class="block text-sm font-medium text-gray-700 mb-1">
                    {{ field.label }}
                    <span v-if="field.is_required" class="text-red-500">*</span>
                  </label>
                  
                  <!-- Text Input -->
                  <input
                    v-if="field.type === 'text'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    type="text"
                    :required="field.is_required"
                    :placeholder="field.placeholder"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  />
                  
                  <!-- Email Input -->
                  <input
                    v-else-if="field.type === 'email'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    type="email"
                    :required="field.is_required"
                    :placeholder="field.placeholder"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  />
                  
                  <!-- Number Input -->
                  <input
                    v-else-if="field.type === 'number'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    type="number"
                    :required="field.is_required"
                    :placeholder="field.placeholder"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  />
                  
                  <!-- Date Input -->
                  <input
                    v-else-if="field.type === 'date'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    type="date"
                    :required="field.is_required"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  />
                  
                  <!-- Textarea -->
                  <textarea
                    v-else-if="field.type === 'textarea'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    :required="field.is_required"
                    :placeholder="field.placeholder"
                    rows="4"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  ></textarea>
                  
                  <!-- Select -->
                  <select
                    v-else-if="field.type === 'select'"
                    :id="`field_${field.id}`"
                    v-model="formFields[field.name]"
                    :required="field.is_required"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`fields.${field.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  >
                    <option value="">Select {{ field.label }}</option>
                    <option
                      v-for="option in fieldOptions(field)"
                      :key="option"
                      :value="option"
                    >
                      {{ option }}
                    </option>
                  </select>
                  
                  <!-- Radio -->
                  <div v-else-if="field.type === 'radio'" class="space-y-2">
                    <label
                      v-for="option in fieldOptions(field)"
                      :key="option"
                      class="flex items-center"
                    >
                      <input
                        type="radio"
                        :name="`field_${field.id}`"
                        :value="option"
                        v-model="formFields[field.name]"
                        :required="field.is_required"
                        class="mr-2"
                      />
                      <span>{{ option }}</span>
                    </label>
                  </div>
                  
                  <!-- Checkbox -->
                  <div v-else-if="field.type === 'checkbox'" class="flex items-center">
                    <input
                      :id="`field_${field.id}`"
                      type="checkbox"
                      v-model="formFields[field.name]"
                      :required="field.is_required"
                      class="mr-2"
                    />
                    <label :for="`field_${field.id}`" class="text-sm text-gray-700">
                      {{ field.placeholder || 'I agree' }}
                    </label>
                  </div>
                  
                  <!-- Help Text -->
                  <p v-if="field.help_text" class="mt-1 text-xs text-gray-500">
                    {{ field.help_text }}
                  </p>
                  
                  <p v-if="errors[`fields.${field.name}`]" class="mt-1 text-xs text-red-600">
                    {{ errors[`fields.${field.name}`] }}
                  </p>
                </div>
              </div>
            </div>

            <!-- File Requirements Section -->
            <div v-if="sortedFileRequirements.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4">Required Documents</h2>
              
              <div class="space-y-6">
                <div
                  v-for="fileReq in sortedFileRequirements"
                  :key="fileReq.id"
                  class="mb-4"
                >
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ fileReq.label }}
                    <span v-if="fileReq.is_required" class="text-red-500">*</span>
                  </label>
                  
                  <div v-if="fileReq.description" class="text-xs text-gray-500 mb-2">
                    {{ fileReq.description }}
                  </div>
                  
                  <div class="text-xs text-gray-500 mb-2">
                    <span v-if="fileReq.allowed_types">Allowed types: {{ fileReq.allowed_types.trim() === '*' ? 'All file types' : fileReq.allowed_types }}</span>
                    <span v-if="fileReq.max_size"> | Max size: {{ fileReq.max_size }} KB</span>
                    <span v-if="fileReq.allow_multiple"> | Multiple files allowed</span>
                  </div>
                  
                  <input
                    :id="`file_${fileReq.id}`"
                    type="file"
                    :multiple="fileReq.allow_multiple"
                    :required="fileReq.is_required && (!fileFiles[fileReq.name] || fileFiles[fileReq.name].length === 0)"
                    @change="handleFileChange($event, fileReq.name, fileReq.allow_multiple)"
                    :class="[
                      'w-full px-3 py-2 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors[`files.${fileReq.name}`] ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                    :accept="fileReq.allowed_types && fileReq.allowed_types.trim() !== '*' ? fileReq.allowed_types.split(',').map(t => '.' + t.trim()).join(',') : undefined"
                  />
                  
                  <!-- Show selected files -->
                  <div v-if="fileFiles[fileReq.name] && fileFiles[fileReq.name].length > 0" class="mt-2 space-y-1">
                    <div
                      v-for="(file, index) in fileFiles[fileReq.name]"
                      :key="index"
                      class="flex items-center justify-between text-sm text-gray-600 bg-gray-50 px-3 py-2 rounded"
                    >
                      <span>{{ file.name }}</span>
                      <button
                        type="button"
                        @click="removeFile(fileReq.name, index)"
                        class="text-red-600 hover:text-red-800"
                      >
                        Remove
                      </button>
                    </div>
                  </div>
                  
                  <!-- Display file errors - check for both files.{name} and files.{name}.{index} -->
                  <template v-if="getFileErrors(fileReq.name).length > 0">
                    <p
                      v-for="(error, index) in getFileErrors(fileReq.name)"
                      :key="index"
                      class="mt-1 text-xs text-red-600"
                    >
                      {{ error }}
                    </p>
                  </template>
                </div>
              </div>
            </div>

            <!-- Billing Details Section -->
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
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_name ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                    placeholder="Enter your full name"
                  />
                  <p v-if="errors.billing_name" class="mt-1 text-xs text-red-600">{{ errors.billing_name }}</p>
                </div>

                <!-- Mobile Number -->
                <div>
                  <label for="billing_phone" class="block text-sm font-medium text-gray-700 mb-1">
                    Mobile Number <span class="text-red-500">*</span>
                  </label>
                  <input
                    id="billing_phone"
                    v-model="form.billing_phone"
                    type="tel"
                    required
                    maxlength="11"
                    pattern="01[3-9][0-9]{8}"
                    @input="onPhoneInput"
                    @blur="validatePhoneNumber"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_phone 
                        ? 'border-red-500 bg-red-50' 
                        : isPhoneValid && form.billing_phone.length === 11
                        ? 'border-green-500 bg-green-50'
                        : 'border-gray-300'
                    ]"
                    placeholder="01XXXXXXXXX"
                  />
                  <p v-if="errors.billing_phone" class="mt-1 text-xs text-red-600">{{ errors.billing_phone }}</p>
                  <p v-else-if="form.billing_phone && form.billing_phone.length > 0 && form.billing_phone.length < 11" class="mt-1 text-xs text-gray-500">
                    Enter {{ 11 - form.billing_phone.length }} more digit(s)
                  </p>
                  <p v-else-if="!form.billing_phone" class="mt-1 text-xs text-gray-500">
                    Format: 01XXXXXXXXX (11 digits, starts with 013-019)
                  </p>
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
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_email ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                    placeholder="email@example.com"
                  />
                  <p v-if="errors.billing_email" class="mt-1 text-xs text-red-600">{{ errors.billing_email }}</p>
                </div>

                <!-- Street Address -->
                <div class="sm:col-span-2">
                  <label for="billing_street" class="block text-sm font-medium text-gray-700 mb-1">
                    Address <span class="text-red-500">*</span>
                  </label>
                  <input
                    id="billing_street"
                    v-model="form.billing_street"
                    type="text"
                    required
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_street ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                    placeholder="House, Village etc."
                  />
                  <p v-if="errors.billing_street" class="mt-1 text-xs text-red-600">{{ errors.billing_street }}</p>
                </div>

                <!-- Division -->
                <div>
                  <label for="billing_division" class="block text-sm font-medium text-gray-700 mb-1">
                    Division <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="billing_division"
                    v-model="form.billing_division_id"
                    required
                    @change="onDivisionChange"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_division_id ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  >
                    <option value="">Select Division</option>
                    <option
                      v-for="division in divisions"
                      :key="division.id"
                      :value="division.id"
                    >
                      {{ division.name }}
                    </option>
                  </select>
                  <p v-if="errors.billing_division_id" class="mt-1 text-xs text-red-600">{{ errors.billing_division_id }}</p>
                </div>

                <!-- District -->
                <div>
                  <label for="billing_district" class="block text-sm font-medium text-gray-700 mb-1">
                    District <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="billing_district"
                    v-model="form.billing_district_id"
                    required
                    :disabled="!form.billing_division_id || loadingDistricts"
                    @change="onDistrictChange"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 disabled:bg-gray-100',
                      errors.billing_district_id ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  >
                    <option value="">{{ loadingDistricts ? 'Loading...' : 'Select District' }}</option>
                    <option
                      v-for="district in districts"
                      :key="district.id"
                      :value="district.id"
                    >
                      {{ district.name }}
                    </option>
                  </select>
                  <p v-if="errors.billing_district_id" class="mt-1 text-xs text-red-600">{{ errors.billing_district_id }}</p>
                </div>

                <!-- Thana -->
                <div>
                  <label for="billing_thana" class="block text-sm font-medium text-gray-700 mb-1">
                    Thana <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="billing_thana"
                    v-model="form.billing_thana_id"
                    required
                    :disabled="!form.billing_district_id || loadingThanas"
                    @change="onThanaChange"
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 disabled:bg-gray-100',
                      errors.billing_thana_id ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                  >
                    <option value="">{{ loadingThanas ? 'Loading...' : 'Select Thana' }}</option>
                    <option
                      v-for="thana in thanas"
                      :key="thana.id"
                      :value="thana.id"
                    >
                      {{ thana.name }}
                    </option>
                  </select>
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

                <!-- Country -->
                <div>
                  <label for="billing_country" class="block text-sm font-medium text-gray-700 mb-1">
                    Country <span class="text-red-500">*</span>
                  </label>
                  <input
                    id="billing_country"
                    v-model="form.billing_country"
                    type="text"
                    required
                    :class="[
                      'w-full px-3 py-2.5 border rounded-lg text-base sm:text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                      errors.billing_country ? 'border-red-500 bg-red-50' : 'border-gray-300'
                    ]"
                    placeholder="Country"
                  />
                  <p v-if="errors.billing_country" class="mt-1 text-xs text-red-600">{{ errors.billing_country }}</p>
                </div>
              </div>
            </div>

            <!-- Order Summary Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
              
              <div class="space-y-2">
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Service Price:</span>
                  <span class="font-medium">
                    <span v-if="service.price > 0">৳{{ formatPrice(service.price) }}</span>
                    <span v-else>Free</span>
                  </span>
                </div>
                
                <div v-if="service.requires_courier_charge" class="flex justify-between text-sm">
                  <span class="text-gray-600">
                    Courier Charge:
                    <span v-if="loadingCharges" class="text-xs text-gray-400 ml-1">(calculating...)</span>
                    <span v-else-if="!form.billing_thana_id" class="text-xs text-gray-400 ml-1">(select thana)</span>
                  </span>
                  <span class="font-medium">
                    <span v-if="form.billing_thana_id && !loadingCharges">৳{{ formatPrice(courierCharge || 0) }}</span>
                    <span v-else class="text-gray-400">-</span>
                  </span>
                </div>
                
                <div v-if="service.requires_payment && service.price > 0 && paymentProcessingFee > 0" class="flex justify-between text-sm">
                  <span class="text-gray-600">Payment Processing Fee:</span>
                  <span class="font-medium">৳{{ formatPrice(paymentProcessingFee || 0) }}</span>
                </div>
                
                <div class="flex justify-between text-base font-bold pt-2 border-t border-gray-100">
                  <span>Total</span>
                  <span class="text-primary-600">
                    <span v-if="service.requires_courier_charge && !form.billing_thana_id" class="text-gray-400 text-sm">
                      Select thana to calculate
                    </span>
                    <span v-else-if="totalPrice > 0">৳{{ formatPrice(totalPrice) }}</span>
                    <span v-else>Free</span>
                  </span>
                </div>
              </div>
            </div>

            <!-- Payment Method Section -->
            <div v-if="service.requires_payment && service.price > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-3">Payment</h2>
              
              <div class="flex flex-wrap gap-2">
                <!-- Cash on Delivery -->
                <label
                  class="flex items-center gap-2 px-3 py-2 border-2 rounded-lg cursor-pointer transition-all"
                  :class="form.payment_method === 'cod'
                    ? 'border-primary-500 bg-primary-50'
                    : 'border-gray-200 hover:border-primary-300'"
                >
                  <input
                    id="payment_method_cod"
                    type="radio"
                    name="payment_method"
                    v-model="form.payment_method"
                    value="cod"
                    required
                    class="w-4 h-4 text-primary-600 focus:ring-primary-500"
                  />
                  <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <span class="text-sm font-medium text-gray-900">Cash on Delivery</span>
                </label>

                <!-- SSL Commerz Payment -->
                <label
                  class="flex items-center gap-2 px-3 py-2 border-2 rounded-lg cursor-pointer transition-all"
                  :class="form.payment_method === 'sslcommerz'
                    ? 'border-primary-500 bg-primary-50'
                    : 'border-gray-200 hover:border-primary-300'"
                >
                  <input
                    id="payment_method_sslcommerz"
                    type="radio"
                    name="payment_method"
                    v-model="form.payment_method"
                    value="sslcommerz"
                    required
                    class="w-4 h-4 text-primary-600 focus:ring-primary-500"
                  />
                  <img src="/admin-assets/images/sslcommerz.png" alt="SSLCommerz" class="h-6" />
                </label>
              </div>
              
              <p v-if="errors.payment_method" class="mt-2 text-xs text-red-600">{{ errors.payment_method }}</p>
            </div>

            <!-- Terms and Conditions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
              <label class="flex items-start gap-2 cursor-pointer">
                <input
                  id="agree_all"
                  v-model="allAgreed"
                  type="checkbox"
                  required
                  class="mt-0.5 w-4 h-4 text-primary-600 rounded focus:ring-primary-500"
                />
                <span class="text-xs text-gray-600 leading-relaxed">
                  I agree to the
                  <a href="/terms-and-conditions" target="_blank" class="text-primary-600 hover:underline">Terms and Conditions</a>,
                  <a href="/privacy-policy" target="_blank" class="text-primary-600 hover:underline">Privacy Policy</a> &
                  <a href="/refund-policy" target="_blank" class="text-primary-600 hover:underline">Refund Policy</a>
                  <span class="text-red-500">*</span>
                </span>
              </label>
              <p v-if="errors.agreements" class="mt-2 text-xs text-red-600">{{ errors.agreements }}</p>
            </div>

            <!-- Submit Button -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
              <button
                type="button"
                :disabled="submitting"
                @click="handleButtonClick"
                :class="[
                  'w-full px-8 py-3 rounded-lg font-semibold text-base transition-all duration-200',
                  submitting
                    ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                    : !isFormValid
                    ? 'bg-gray-400 text-gray-600 cursor-pointer hover:bg-gray-500'
                    : 'bg-primary-600 text-white hover:bg-primary-700 cursor-pointer'
                ]"
              >
                <span v-if="submitting">Submitting...</span>
                <span v-else-if="!isFormValid">Fill All Required Fields</span>
                <span v-else>Submit Request</span>
              </button>
              
              <p v-if="!isFormValid && !submitting" class="mt-2 text-xs text-red-600 text-center">
                Please fill in all required fields and agree to the terms to proceed
              </p>
            </div>
          </form>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import axios from 'axios'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import {
  trackViewItem,
  trackBeginCheckout,
  metaViewContent,
  metaInitiateCheckout,
} from '../analytics'
import { followCheckoutRedirect } from '../analytics/checkoutRedirect'

const page = usePage()
const seoSiteTitle = computed(() => page.props.seoSiteTitle || page.props.siteName || page.props.brandName || '')

const props = defineProps({
  service: {
    type: Object,
    required: true
  },
  divisions: {
    type: Array,
    default: () => []
  },
  prefilledBilling: {
    type: Object,
    default: null
  },
  isLoggedIn: {
    type: Boolean,
    default: false
  }
})

// Page title for SEO
const pageTitle = computed(() => {
  const serviceName = props.service?.name || 'Service'
  return `Request ${serviceName} - ${seoSiteTitle.value}`
})

// Form fields for service
const formFields = ref({})
const fileFiles = ref({})

// Billing form
const form = ref({
  billing_name: '',
  billing_phone: '',
  billing_email: '',
  billing_country: 'Bangladesh',
  billing_street: '',
  billing_division_id: '',
  billing_district_id: '',
  billing_thana_id: '',
  billing_post: '',
  payment_method: ''
})

// Districts and thanas
const districts = ref([])
const thanas = ref([])
const loadingDistricts = ref(false)
const loadingThanas = ref(false)

// Errors
const errors = ref({})
const submitting = ref(false)

// Charges
const courierCharge = ref(0)
const paymentProcessingFee = ref(0)
const loadingCharges = ref(false)

// Agreements - single checkbox for all
const agreements = ref({
  terms: false,
  privacy: false,
  refund: false
})

const allAgreed = ref(false)

// Update individual agreements when allAgreed changes
watch(allAgreed, (value) => {
  if (value) {
    // When checked, all are agreed
    agreements.value.terms = true
    agreements.value.privacy = true
    agreements.value.refund = true
    // Clear agreement error
    if (errors.value.agreements) {
      delete errors.value.agreements
    }
  } else {
    // When unchecked, all are not agreed
    agreements.value.terms = false
    agreements.value.privacy = false
    agreements.value.refund = false
  }
})

// Clear errors when form fields are updated
watch(() => form.value.billing_name, () => {
  if (errors.value.billing_name) {
    delete errors.value.billing_name
  }
})

watch(() => form.value.billing_phone, () => {
  if (errors.value.billing_phone) {
    delete errors.value.billing_phone
  }
})

watch(() => form.value.billing_email, () => {
  if (errors.value.billing_email) {
    delete errors.value.billing_email
  }
})

watch(() => form.value.billing_street, () => {
  if (errors.value.billing_street) {
    delete errors.value.billing_street
  }
})

watch(() => form.value.billing_division_id, () => {
  if (errors.value.billing_division_id) {
    delete errors.value.billing_division_id
  }
})

watch(() => form.value.billing_district_id, () => {
  if (errors.value.billing_district_id) {
    delete errors.value.billing_district_id
  }
})

watch(() => form.value.billing_thana_id, () => {
  if (errors.value.billing_thana_id) {
    delete errors.value.billing_thana_id
  }
})

watch(() => form.value.billing_country, () => {
  if (errors.value.billing_country) {
    delete errors.value.billing_country
  }
})

watch(() => form.value.payment_method, async () => {
  if (errors.value.payment_method) {
    delete errors.value.payment_method
  }
  
  // Refetch charges when payment method changes to update processing fee
  if (props.service.requires_payment && props.service.price > 0) {
    await fetchCharges()
  }
})

// Watch formFields to clear field errors
watch(formFields, () => {
  // Clear errors for any field that has been updated
  Object.keys(formFields.value).forEach(fieldName => {
    const errorKey = `fields.${fieldName}`
    if (errors.value[errorKey]) {
      delete errors.value[errorKey]
    }
  })
}, { deep: true })

// Watch fileFiles to clear file errors
watch(fileFiles, () => {
  // Clear errors for any file field that has been updated
  Object.keys(fileFiles.value).forEach(fileName => {
    const errorKey = `files.${fileName}`
    // Clear general error
    if (errors.value[errorKey]) {
      delete errors.value[errorKey]
    }
    // Clear indexed errors (e.g., files.{name}.0, files.{name}.1)
    Object.keys(errors.value).forEach(key => {
      if (key.startsWith(`${errorKey}.`)) {
        delete errors.value[key]
      }
    })
  })
}, { deep: true })

// Check if all required fields are filled
const isFormValid = computed(() => {
  // Check billing required fields
  const hasName = !!form.value.billing_name?.trim()
  const hasValidPhone = isPhoneValid.value
  const hasStreet = !!form.value.billing_street?.trim()
  const hasDivision = !!form.value.billing_division_id
  const hasDistrict = !!form.value.billing_district_id
  const hasThana = !!form.value.billing_thana_id
  const hasCountry = !!form.value.billing_country?.trim()
  
  // Check required service fields
  const requiredFieldsFilled = sortedFields.value.every(field => {
    if (!field.is_required) return true
    
    const value = formFields.value[field.name]
    
    // Handle different field types
    if (field.type === 'checkbox') {
      return value === true
    }
    
    if (field.type === 'radio') {
      return value !== undefined && value !== null && value !== ''
    }
    
    // For other types, check if value exists and is not empty
    if (value === undefined || value === null || value === '') {
      return false
    }
    
    // For arrays (like multiple select), check if not empty
    if (Array.isArray(value)) {
      return value.length > 0
    }
    
    return true
  })
  
  // Check required file requirements
  const requiredFilesFilled = sortedFileRequirements.value.every(fileReq => {
    if (!fileReq.is_required) return true
    
    const files = fileFiles.value[fileReq.name]
    return files && files.length > 0
  })
  
  // Check terms agreed
  const hasAgreed = allAgreed.value
  
  // Check payment method if payment is required
  const hasPaymentMethod = !props.service.requires_payment || props.service.price === 0 || !!form.value.payment_method
  
  return hasName && 
         hasValidPhone && 
         hasStreet && 
         hasDivision && 
         hasDistrict && 
         hasThana && 
         hasCountry && 
         requiredFieldsFilled && 
         requiredFilesFilled && 
         hasPaymentMethod &&
         hasAgreed
})

// Sort fields and file requirements by order
const sortedFields = computed(() => {
  return [...props.service.fields || []].sort((a, b) => (a.order || 0) - (b.order || 0))
})

const sortedFileRequirements = computed(() => {
  return [...props.service.file_requirements || []].sort((a, b) => (a.order || 0) - (b.order || 0))
})

// Computed total price
const totalPrice = computed(() => {
  const servicePrice = Number(props.service.price) || 0
  const courier = Number(courierCharge.value) || 0
  const processingFee = Number(paymentProcessingFee.value) || 0
  
  const total = servicePrice + courier + processingFee
  
  // If service requires payment and total is greater than 0, return total
  if (props.service.requires_payment && total > 0) {
    return total
  }
  
  // If only courier charge (no payment required)
  if (courier > 0) {
    return courier
  }
  
  // Otherwise free
  return 0
})

const serviceAnalyticsItem = () => ({
  item_id: props.service.id,
  item_name: props.service.name,
  item_category: 'service',
  item_variant: props.service.requires_payment ? 'paid' : 'free',
  price: Number(props.service.price) || 0,
  quantity: 1,
})

// Get field options
const fieldOptions = (field) => {
  if (field.options && Array.isArray(field.options)) {
    return field.options
  }
  if (typeof field.options === 'string') {
    try {
      return JSON.parse(field.options)
    } catch {
      return field.options.split(',').map(o => o.trim())
    }
  }
  return []
}

// Handle file change
const handleFileChange = (event, fieldName, allowMultiple) => {
  const files = Array.from(event.target.files)
  
  // Find the file requirement to get max size
  const fileReq = sortedFileRequirements.value.find(f => f.name === fieldName)
  const maxSizeKB = fileReq?.max_size || 500 // Default to 500KB if not specified
  const maxSizeBytes = maxSizeKB * 1024
  
  // Clear previous errors for this file field first
  const errorKey = `files.${fieldName}`
  if (errors.value[errorKey]) {
    delete errors.value[errorKey]
  }
  // Clear all indexed errors for this field
  Object.keys(errors.value).forEach(key => {
    if (key.startsWith(`${errorKey}.`)) {
      delete errors.value[key]
    }
  })
  
  // Validate file sizes
  const invalidFiles = []
  const validFiles = []
  
  files.forEach((file, index) => {
    if (file.size > maxSizeBytes) {
      invalidFiles.push({ file, index })
    } else {
      validFiles.push(file)
    }
  })
  
  // Show errors for invalid files
  if (invalidFiles.length > 0) {
    invalidFiles.forEach(({ file, index }) => {
      // Use the file's index in the selected files array
      const errorKeyWithIndex = `files.${fieldName}.${index}`
      const maxSizeDisplay = maxSizeKB < 1024 ? `${maxSizeKB} KB` : `${(maxSizeKB / 1024).toFixed(2)} MB`
      const fileSizeKB = (file.size / 1024).toFixed(0)
      errors.value[errorKeyWithIndex] = `File "${file.name}" (${fileSizeKB} KB) exceeds maximum size of ${maxSizeDisplay}`
    })
  }
  
  // Only add valid files
  if (validFiles.length > 0) {
    if (allowMultiple) {
      fileFiles.value[fieldName] = [
        ...(fileFiles.value[fieldName] || []),
        ...validFiles
      ]
    } else {
      fileFiles.value[fieldName] = validFiles
    }
  }
  
  // Reset the file input to allow selecting the same file again if needed
  event.target.value = ''
}

// Remove file
const removeFile = (fieldName, index) => {
  if (fileFiles.value[fieldName]) {
    fileFiles.value[fieldName].splice(index, 1)
    if (fileFiles.value[fieldName].length === 0) {
      delete fileFiles.value[fieldName]
    }
  }
  
  // Clear file errors when file is removed
  const errorKey = `files.${fieldName}`
  if (errors.value[errorKey]) {
    delete errors.value[errorKey]
  }
  
  // Clear indexed file errors
  Object.keys(errors.value).forEach(key => {
    if (key.startsWith(`files.${fieldName}.`)) {
      delete errors.value[key]
    }
  })
}

// Get all file errors for a specific file field (including indexed errors)
const getFileErrors = (fieldName) => {
  const fileErrors = []
  const baseKey = `files.${fieldName}`
  
  // Check for general error (e.g., "required")
  if (errors.value[baseKey]) {
    fileErrors.push(errors.value[baseKey])
  }
  
  // Check for indexed errors (e.g., "files.document.0", "files.document.1")
  Object.keys(errors.value).forEach(key => {
    if (key.startsWith(`${baseKey}.`)) {
      const errorMessage = errors.value[key]
      if (errorMessage) {
        fileErrors.push(errorMessage)
      }
    }
  })
  
  return fileErrors
}

// Bangladesh phone number regex pattern
// Valid formats: 013, 014, 015, 016, 017, 018, 019 followed by 8 digits
const bdPhoneRegex = /^01[3-9]\d{8}$/

// Check if phone number is valid Bangladeshi mobile number
const isPhoneValid = computed(() => {
  const phone = form.value.billing_phone?.replace(/\s/g, '') || ''
  return bdPhoneRegex.test(phone)
})

// Phone input handler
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
  courierCharge.value = 0
  
  if (!form.value.billing_district_id) return
  
  loadingThanas.value = true
  try {
    const response = await axios.get(`/api/districts/${form.value.billing_district_id}/thanas`)
    if (Array.isArray(response.data)) {
      thanas.value = response.data
    }
  } catch (error) {
    console.error('Error loading thanas:', error)
  } finally {
    loadingThanas.value = false
  }
}

// Fetch charges when thana is selected
const fetchCharges = async () => {
  // If service doesn't require courier charge or payment, reset charges
  if (!props.service.requires_courier_charge && !props.service.requires_payment) {
    courierCharge.value = 0
    paymentProcessingFee.value = 0
    return
  }
  
  // If courier charge is required but thana is not selected, reset courier charge only
  // Still calculate payment processing fee if payment is required
  if (props.service.requires_courier_charge && !form.value.billing_thana_id) {
    courierCharge.value = 0
    // Still fetch if payment processing fee is needed
    if (!props.service.requires_payment) {
      return
    }
  }
  
  loadingCharges.value = true
  try {
    const response = await axios.post(`/services/${props.service.id}/calculate-charges`, {
      thana_id: form.value.billing_thana_id || null,
      payment_method: form.value.payment_method || null
    })
    
    if (response.data.success) {
      courierCharge.value = response.data.courier_charge || 0
      paymentProcessingFee.value = response.data.payment_processing_fee || 0
    }
  } catch (error) {
    console.error('Error fetching charges:', error)
    courierCharge.value = 0
    paymentProcessingFee.value = 0
  } finally {
    loadingCharges.value = false
  }
}

// Watch for thana changes to recalculate charges
const onThanaChange = async () => {
  await fetchCharges()
}

// Format price
const formatPrice = (price) => {
  if (price === null || price === undefined || isNaN(price)) return '0'
  const numPrice = Number(price)
  if (isNaN(numPrice)) return '0'
  return new Intl.NumberFormat('en-BD').format(numPrice)
}

// Handle button click - validate and scroll if invalid, submit if valid
const handleButtonClick = () => {
  // If form is valid, proceed with submission
  if (isFormValid.value) {
    handleSubmit()
    return
  }
  
  // Otherwise, validate and scroll to first error
  scrollToFirstError()
}

// Scroll to first missing required field and set errors
const scrollToFirstError = () => {
  // Set errors for missing fields so they're visible
  errors.value = {}
  
  // Find first missing required field and set error
  // Check in form order: Service Fields -> File Requirements -> Billing Fields -> Agreements
  let firstErrorElement = null
  let firstErrorId = null
  
  // 1. Check required service fields FIRST (they appear first in the form)
  for (const field of sortedFields.value) {
    if (field.is_required) {
      const value = formFields.value[field.name]
      let isEmpty = false
      
      if (field.type === 'checkbox') {
        isEmpty = value !== true
      } else if (field.type === 'radio') {
        isEmpty = value === undefined || value === null || value === ''
      } else {
        isEmpty = value === undefined || value === null || value === '' || (Array.isArray(value) && value.length === 0)
      }
      
      if (isEmpty) {
        errors.value[`fields.${field.name}`] = `${field.label} is required`
        firstErrorId = `field_${field.id}`
        break
      }
    }
  }
  
  // 2. Check required file requirements (appear after service fields)
  if (!firstErrorId) {
    for (const fileReq of sortedFileRequirements.value) {
      if (fileReq.is_required) {
        const files = fileFiles.value[fileReq.name]
        if (!files || files.length === 0) {
          errors.value[`files.${fileReq.name}`] = `${fileReq.label} is required`
          firstErrorId = `file_${fileReq.id}`
          break
        }
      }
    }
  }
  
  // 3. Check billing fields (appear after file requirements)
  if (!firstErrorId) {
    if (!form.value.billing_name?.trim()) {
      errors.value.billing_name = 'Full name is required'
      firstErrorId = 'billing_name'
    }
    else if (!form.value.billing_phone) {
      validatePhoneNumber()
      firstErrorId = 'billing_phone'
    }
    else if (!isPhoneValid.value) {
      validatePhoneNumber()
      firstErrorId = 'billing_phone'
    }
    else if (!form.value.billing_street?.trim()) {
      errors.value.billing_street = 'Address is required'
      firstErrorId = 'billing_street'
    }
    else if (!form.value.billing_division_id) {
      errors.value.billing_division_id = 'Division is required'
      firstErrorId = 'billing_division'
    }
    else if (!form.value.billing_district_id) {
      errors.value.billing_district_id = 'District is required'
      firstErrorId = 'billing_district'
    }
    else if (!form.value.billing_thana_id) {
      errors.value.billing_thana_id = 'Thana is required'
      firstErrorId = 'billing_thana'
    }
    else if (!form.value.billing_country?.trim()) {
      errors.value.billing_country = 'Country is required'
      firstErrorId = 'billing_country'
    }
  }
  
  // 4. Check payment method if payment is required (appears after billing fields)
  if (!firstErrorId && props.service.requires_payment && props.service.price > 0 && !form.value.payment_method) {
    errors.value.payment_method = 'Please select a payment method'
    firstErrorId = 'payment_method_cod' // Use first radio button ID
  }
  
  // 5. Check terms agreement (appears last)
  if (!firstErrorId && !allAgreed.value) {
    errors.value.agreements = 'Please agree to the terms and conditions to proceed.'
    firstErrorId = 'agree_all'
  }
  
  // Scroll to and focus first error element
  if (firstErrorId) {
    nextTick(() => {
      firstErrorElement = document.getElementById(firstErrorId)
      
      // For radio buttons, find the first radio input with the matching name
      if (!firstErrorElement && firstErrorId.startsWith('field_')) {
        const fieldId = firstErrorId.replace('field_', '')
        const radioInputs = document.querySelectorAll(`input[type="radio"][name="field_${fieldId}"]`)
        if (radioInputs.length > 0) {
          firstErrorElement = radioInputs[0]
        }
      }
      
      // For payment method radio buttons
      if (!firstErrorElement && firstErrorId.startsWith('payment_method_')) {
        const radioInputs = document.querySelectorAll(`input[type="radio"][name="payment_method"]`)
        if (radioInputs.length > 0) {
          firstErrorElement = radioInputs[0]
        }
      }
      
      if (firstErrorElement) {
        // Scroll to element
        firstErrorElement.scrollIntoView({ 
          behavior: 'smooth', 
          block: 'center' 
        })
        
        // Focus the element - with a small delay to ensure scroll completes
        setTimeout(() => {
          // For select elements, we might need to click to open dropdown
          if (firstErrorElement.tagName === 'SELECT') {
            firstErrorElement.focus()
            // Try to open dropdown on some browsers
            try {
              firstErrorElement.click()
            } catch (e) {
              // Ignore if click fails
            }
          } else {
            firstErrorElement.focus()
          }
          
          // Add a temporary highlight class
          firstErrorElement.classList.add('ring-2', 'ring-red-500', 'border-red-500')
          setTimeout(() => {
            firstErrorElement.classList.remove('ring-2', 'ring-red-500', 'border-red-500')
          }, 2000)
        }, 300)
      } else {
        // Fallback: scroll to first error message
        const firstError = document.querySelector('.text-red-600')
        if (firstError) {
          firstError.scrollIntoView({ behavior: 'smooth', block: 'center' })
        }
      }
    })
  }
}

// Prefill form
const prefillForm = async () => {
  if (props.prefilledBilling) {
    form.value.billing_name = props.prefilledBilling.name || ''
    form.value.billing_phone = props.prefilledBilling.phone || ''
    form.value.billing_email = props.prefilledBilling.email || ''
    form.value.billing_country = props.prefilledBilling.country || 'Bangladesh'
    form.value.billing_street = props.prefilledBilling.street || ''
    form.value.billing_division_id = props.prefilledBilling.division_id || ''
    form.value.billing_post = props.prefilledBilling.post || ''
    
    if (form.value.billing_division_id) {
      await onDivisionChange()
      form.value.billing_district_id = props.prefilledBilling.district_id || ''
      
      if (form.value.billing_district_id) {
        await onDistrictChange()
        form.value.billing_thana_id = props.prefilledBilling.thana_id || ''
        
        // Fetch charges if thana is prefilled
        if (form.value.billing_thana_id) {
          await fetchCharges()
        }
      }
    }
  } else {
    // Fetch initial charges if service requires payment (for processing fee)
    if (props.service.requires_payment && props.service.price > 0) {
      await fetchCharges()
    }
  }
}

// Scroll to first error field based on errors object
const scrollToFirstErrorField = () => {
  nextTick(() => {
    // Find first error element based on error keys
    // Check in form order: Service Fields -> File Requirements -> Billing Fields -> Agreements
    let firstErrorElement = null
    let firstErrorId = null
    
    // 1. Check service fields FIRST (they appear first in the form)
    for (const errorKey in errors.value) {
      if (errorKey.startsWith('fields.')) {
        const fieldName = errorKey.replace('fields.', '')
        const field = sortedFields.value.find(f => f.name === fieldName)
        if (field) {
          firstErrorId = `field_${field.id}`
          break
        }
      }
    }
    
    // 2. Check file requirements (appear after service fields)
    if (!firstErrorId) {
      for (const errorKey in errors.value) {
        if (errorKey.startsWith('files.')) {
          // Extract file requirement name (handle both files.{name} and files.{name}.{index})
          const parts = errorKey.replace('files.', '').split('.')
          const fileReqName = parts[0] // Get just the name, ignore index if present
          const fileReq = sortedFileRequirements.value.find(f => f.name === fileReqName)
          if (fileReq) {
            firstErrorId = `file_${fileReq.id}`
            break
          }
        }
      }
    }
    
    // 3. Check billing fields (appear after file requirements)
    if (!firstErrorId) {
      if (errors.value.billing_name) {
        firstErrorId = 'billing_name'
      }
      else if (errors.value.billing_phone) {
        firstErrorId = 'billing_phone'
      }
      else if (errors.value.billing_street) {
        firstErrorId = 'billing_street'
      }
      else if (errors.value.billing_division_id) {
        firstErrorId = 'billing_division'
      }
      else if (errors.value.billing_district_id) {
        firstErrorId = 'billing_district'
      }
      else if (errors.value.billing_thana_id) {
        firstErrorId = 'billing_thana'
      }
      else if (errors.value.billing_country) {
        firstErrorId = 'billing_country'
      }
    }
    
    // 4. Check payment method (appears after billing fields)
    if (!firstErrorId && errors.value.payment_method) {
      firstErrorId = 'payment_method_cod' // Use first radio button ID
    }
    
    // 5. Check agreements (appears last)
    if (!firstErrorId && errors.value.agreements) {
      firstErrorId = 'agree_all'
    }
    
    // Scroll to and focus first error element
    if (firstErrorId) {
      firstErrorElement = document.getElementById(firstErrorId)
      
      // For radio buttons, find the first radio input with the matching name
      if (!firstErrorElement && firstErrorId.startsWith('field_')) {
        const fieldId = firstErrorId.replace('field_', '')
        const radioInputs = document.querySelectorAll(`input[type="radio"][name="field_${fieldId}"]`)
        if (radioInputs.length > 0) {
          firstErrorElement = radioInputs[0]
        }
      }
      
      // For payment method radio buttons
      if (!firstErrorElement && firstErrorId.startsWith('payment_method_')) {
        const radioInputs = document.querySelectorAll(`input[type="radio"][name="payment_method"]`)
        if (radioInputs.length > 0) {
          firstErrorElement = radioInputs[0]
        }
      }
      
      if (firstErrorElement) {
        // Scroll to element
        firstErrorElement.scrollIntoView({ 
          behavior: 'smooth', 
          block: 'center' 
        })
        
        // Focus the element - with a small delay to ensure scroll completes
        setTimeout(() => {
          // For select elements, we might need to click to open dropdown
          if (firstErrorElement.tagName === 'SELECT') {
            firstErrorElement.focus()
            // Try to open dropdown on some browsers
            try {
              firstErrorElement.click()
            } catch (e) {
              // Ignore if click fails
            }
          } else {
            firstErrorElement.focus()
          }
          
          // Add a temporary highlight class
          firstErrorElement.classList.add('ring-2', 'ring-red-500', 'border-red-500')
          setTimeout(() => {
            firstErrorElement.classList.remove('ring-2', 'ring-red-500', 'border-red-500')
          }, 2000)
        }, 300)
      } else {
        // Fallback: scroll to first error message
        const firstError = document.querySelector('.text-red-600')
        if (firstError) {
          firstError.scrollIntoView({ behavior: 'smooth', block: 'center' })
        }
      }
    }
  })
}

// Handle form submission
const handleSubmit = async () => {
  errors.value = {}
  
  // Validate in form order: Service Fields -> File Requirements -> Billing Fields -> Agreements
  
  // 1. Validate required service fields FIRST (they appear first in the form)
  for (const field of sortedFields.value) {
    if (field.is_required) {
      const value = formFields.value[field.name]
      
      if (field.type === 'checkbox') {
        if (value !== true) {
          errors.value[`fields.${field.name}`] = `${field.label} is required`
          scrollToFirstErrorField()
          return
        }
      } else if (value === undefined || value === null || value === '') {
        errors.value[`fields.${field.name}`] = `${field.label} is required`
        scrollToFirstErrorField()
        return
      } else if (Array.isArray(value) && value.length === 0) {
        errors.value[`fields.${field.name}`] = `${field.label} is required`
        scrollToFirstErrorField()
        return
      }
    }
  }
  
  // 2. Validate required file requirements (appear after service fields)
  for (const fileReq of sortedFileRequirements.value) {
    if (fileReq.is_required) {
      const files = fileFiles.value[fileReq.name]
      if (!files || files.length === 0) {
        errors.value[`files.${fileReq.name}`] = `${fileReq.label} is required`
        scrollToFirstErrorField()
        return
      }
    }
  }
  
  // 3. Validate billing fields (appear after file requirements)
  if (!form.value.billing_name?.trim()) {
    errors.value.billing_name = 'Full name is required'
    scrollToFirstErrorField()
    return
  }
  
  // Validate phone number
  validatePhoneNumber()
  if (!isPhoneValid.value) {
    scrollToFirstErrorField()
    return
  }
  
  if (!form.value.billing_street?.trim()) {
    errors.value.billing_street = 'Address is required'
    scrollToFirstErrorField()
    return
  }
  
  if (!form.value.billing_division_id) {
    errors.value.billing_division_id = 'Division is required'
    scrollToFirstErrorField()
    return
  }
  
  if (!form.value.billing_district_id) {
    errors.value.billing_district_id = 'District is required'
    scrollToFirstErrorField()
    return
  }
  
  if (!form.value.billing_thana_id) {
    errors.value.billing_thana_id = 'Thana is required'
    scrollToFirstErrorField()
    return
  }
  
  if (!form.value.billing_country?.trim()) {
    errors.value.billing_country = 'Country is required'
    scrollToFirstErrorField()
    return
  }
  
  // 4. Validate payment method if payment is required (appears after billing fields)
  if (props.service.requires_payment && props.service.price > 0 && !form.value.payment_method) {
    errors.value.payment_method = 'Please select a payment method'
    scrollToFirstErrorField()
    return
  }
  
  // 5. Validate agreements (appears last)
  if (!allAgreed.value) {
    errors.value.agreements = 'Please agree to the terms and conditions to proceed.'
    scrollToFirstErrorField()
    return
  }
  
  submitting.value = true
  
  try {
    const formData = new FormData()
    
    // Add service fields
    Object.keys(formFields.value).forEach(key => {
      const value = formFields.value[key]
      if (value !== null && value !== undefined && value !== '') {
        if (Array.isArray(value)) {
          formData.append(`fields[${key}]`, JSON.stringify(value))
        } else {
          formData.append(`fields[${key}]`, value)
        }
      }
    })
    
    // Add files - Laravel expects files.{name} as an array
    Object.keys(fileFiles.value).forEach(key => {
      const files = fileFiles.value[key]
      if (files && files.length > 0) {
        files.forEach((file, index) => {
          // Laravel expects: files.{name}.{index}
          formData.append(`files[${key}][${index}]`, file)
        })
      }
    })
    
    // Add billing information
    formData.append('billing_name', form.value.billing_name)
    formData.append('billing_phone', form.value.billing_phone)
    formData.append('billing_email', form.value.billing_email)
    formData.append('billing_country', form.value.billing_country)
    formData.append('billing_street', form.value.billing_street)
    formData.append('billing_division_id', form.value.billing_division_id)
    formData.append('billing_district_id', form.value.billing_district_id)
    formData.append('billing_thana_id', form.value.billing_thana_id)
    if (form.value.billing_post) {
      formData.append('billing_post', form.value.billing_post)
    }
    
    // Add payment method if payment is required
    if (props.service.requires_payment && props.service.price > 0 && form.value.payment_method) {
      formData.append('payment_method', form.value.payment_method)
    }

    const item = serviceAnalyticsItem()
    trackBeginCheckout({ items: [item], value: totalPrice.value })
    metaInitiateCheckout({ items: [item], value: totalPrice.value })

    const response = await axios.post(`/services/${props.service.id}/request`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })
    
    if (response.data.success) {
      if (response.data.redirect_url) {
        followCheckoutRedirect(response.data.redirect_url)
      } else {
        router.visit(`/service-requests/${response.data.service_request_id}`)
      }
    }
  } catch (error) {
    if (error.response?.data?.errors) {
      // Flatten Laravel validation errors to match our error structure
      const flattenedErrors = {}
      Object.keys(error.response.data.errors).forEach(key => {
        // Laravel returns errors as arrays, take the first message
        const errorMessage = Array.isArray(error.response.data.errors[key]) 
          ? error.response.data.errors[key][0] 
          : error.response.data.errors[key]
        flattenedErrors[key] = errorMessage
      })
      
      // Log errors for debugging
      console.error('Validation errors from server:', error.response.data.errors)
      console.error('Flattened errors:', flattenedErrors)
      
      // Update errors reactively - use Object.assign to ensure reactivity
      errors.value = { ...flattenedErrors }
      
      // Force reactivity update
      nextTick(() => {
        // Scroll to first error after server validation
        scrollToFirstErrorField()
      })
    } else {
      console.error('Submission error:', error)
      alert(error.response?.data?.message || 'Failed to submit service request. Please try again.')
    }
  } finally {
    submitting.value = false
  }
}

onMounted(() => {
  const item = serviceAnalyticsItem()
  trackViewItem({ items: [item], value: item.price })
  metaViewContent({ items: [item], value: item.price, contentName: props.service.name })
  prefillForm()
})
</script>

