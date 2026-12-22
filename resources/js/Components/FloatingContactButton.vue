<template>
  <div ref="floatingButtonRef" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[9999] floating-contact-button" style="pointer-events: auto;">
    <!-- Contact Options Panel -->
    <Transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0 scale-95 translate-y-4"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 translate-y-4"
    >
      <div
        v-if="isOpen"
        class="absolute bottom-20 right-0 mb-2 sm:mb-4 bg-white rounded-2xl shadow-2xl border border-gray-200 p-4 sm:p-5 min-w-[280px] sm:min-w-[320px] max-w-[calc(100vw-2rem)] sm:max-w-[360px]"
      >
        <!-- Platform Selection View -->
        <Transition
          enter-active-class="transition-all duration-200 ease-out"
          enter-from-class="opacity-0 translate-x-4"
          enter-to-class="opacity-100 translate-x-0"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 translate-x-0"
          leave-to-class="opacity-0 -translate-x-4"
          mode="out-in"
        >
          <div v-if="selectedPlatform === null" key="platforms">
          <h3 class="text-lg font-bold text-gray-800 mb-4 text-center">Choose Contact Method</h3>
          <div class="grid grid-cols-2 gap-3 max-h-[400px] overflow-y-auto">
            <!-- Phone Platform -->
            <button
              v-if="contacts.phone && contacts.phone.length > 0"
              @click="selectPlatform('phone')"
              class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600">Phone</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.phone.length }} {{ contacts.phone.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- WhatsApp Platform -->
            <button
              v-if="contacts.whatsapp && contacts.whatsapp.length > 0"
              @click="selectPlatform('whatsapp')"
              class="flex flex-col items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-green-300"
            >
              <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-green-600">WhatsApp</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.whatsapp.length }} {{ contacts.whatsapp.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Messenger Platform -->
            <button
              v-if="contacts.messenger && contacts.messenger.length > 0"
              @click="selectPlatform('messenger')"
              class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 0C5.373 0 0 4.925 0 11c0 3.584 1.948 6.748 4.891 8.488L3.5 24l5.029-1.238C9.548 23.36 10.729 23.5 12 23.5c6.627 0 12-4.925 12-11S18.627 0 12 0zm1.252 15.5c-.374 0-.718-.12-1.001-.325l-2.75-1.65-2.75 1.65c-.283.205-.627.325-1.001.325-.374 0-.718-.12-1.001-.325-.283-.205-.47-.49-.53-.81-.06-.32.012-.65.202-.94l1.35-2.1-1.35-2.1c-.19-.29-.262-.62-.202-.94.06-.32.247-.605.53-.81.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325l2.75 1.65 2.75-1.65c.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325.283.205.47.49.53.81.06.32-.012.65-.202.94l-1.35 2.1 1.35 2.1c.19.29.262.62.202.94-.06.32-.247.605-.53.81-.283.205-.627.325-1.001.325z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600">Messenger</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.messenger.length }} {{ contacts.messenger.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Telegram Platform -->
            <button
              v-if="contacts.telegram && contacts.telegram.length > 0"
              @click="selectPlatform('telegram')"
              class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="w-12 h-12 bg-blue-400 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600">Telegram</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.telegram.length }} {{ contacts.telegram.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Email Platform -->
            <button
              v-if="contacts.email && contacts.email.length > 0"
              @click="selectPlatform('email')"
              class="flex flex-col items-center justify-center p-4 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-indigo-300"
            >
              <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-indigo-600">Email</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.email.length }} {{ contacts.email.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- SMS Platform -->
            <button
              v-if="contacts.sms && contacts.sms.length > 0"
              @click="selectPlatform('sms')"
              class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600">SMS</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.sms.length }} {{ contacts.sms.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Viber Platform -->
            <button
              v-if="contacts.viber && contacts.viber.length > 0"
              @click="selectPlatform('viber')"
              class="flex flex-col items-center justify-center p-4 bg-purple-50 hover:bg-purple-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-purple-300"
            >
              <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" fill="currentColor"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-purple-600">Viber</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.viber.length }} {{ contacts.viber.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Skype Platform -->
            <button
              v-if="contacts.skype && contacts.skype.length > 0"
              @click="selectPlatform('skype')"
              class="flex flex-col items-center justify-center p-4 bg-sky-50 hover:bg-sky-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-sky-300"
            >
              <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12.015 0C5.396 0 .029 5.367.029 11.987c0 2.65.86 5.1 2.31 7.08L.028 24l5.05-2.31c1.98 1.45 4.43 2.31 7.08 2.31 6.619 0 11.987-5.367 11.987-11.987C24.002 5.367 18.634.001 12.015.001zm5.704 15.716c-.19.44-.45.84-.78 1.18-.33.33-.73.59-1.17.78-.44.19-.92.29-1.42.29-.5 0-.98-.1-1.42-.29-.44-.19-.84-.45-1.17-.78-.33-.33-.59-.73-.78-1.17-.19-.44-.29-.92-.29-1.42 0-.5.1-.98.29-1.42.19-.44.45-.84.78-1.17.33-.33.73-.59 1.17-.78.44-.19.92-.29 1.42-.29.5 0 .98.1 1.42.29.44.19.84.45 1.17.78.33.33.59.73.78 1.17.19.44.29.92.29 1.42 0 .5-.1.98-.29 1.42z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-sky-600">Skype</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.skype.length }} {{ contacts.skype.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- Line Platform -->
            <button
              v-if="contacts.line && contacts.line.length > 0"
              @click="selectPlatform('line')"
              class="flex flex-col items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-green-300"
            >
              <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.27l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.028 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-green-600">Line</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.line.length }} {{ contacts.line.length === 1 ? 'option' : 'options' }}</span>
            </button>

            <!-- WeChat Platform -->
            <button
              v-if="contacts.wechat && contacts.wechat.length > 0"
              @click="selectPlatform('wechat')"
              class="flex flex-col items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-xl transition-all duration-200 group border-2 border-transparent hover:border-green-300"
            >
              <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 01.213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.29.295a.326.326 0 00.167-.054l1.903-1.114a.864.864 0 01.717-.098 10.16 10.16 0 002.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-4.196-6.35-8.598-6.35zm-5.25 5.804c-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188zm5.315 0c-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188z"/>
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-green-600">WeChat</span>
              <span class="text-xs text-gray-500 mt-1">{{ contacts.wechat.length }} {{ contacts.wechat.length === 1 ? 'option' : 'options' }}</span>
            </button>
          </div>
          </div>

          <!-- Contact List View (when platform is selected) -->
          <div v-else :key="selectedPlatform">
          <!-- Back Button -->
          <button
            @click="goBack"
            class="flex items-center mb-4 text-gray-600 hover:text-gray-800 transition-colors group"
          >
            <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span class="font-medium">Back</span>
          </button>

          <!-- Platform Title -->
          <h3 class="text-lg font-bold text-gray-800 mb-4 capitalize">{{ getPlatformName(selectedPlatform) }}</h3>

          <!-- Phone Contacts -->
          <div v-if="selectedPlatform === 'phone'" class="space-y-2">
            <a
              v-for="(phone, index) in contacts.phone"
              :key="index"
              :href="getPhoneLink(phone)"
              class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-blue-600">{{ phone.label || phone.number }}</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- WhatsApp Contacts -->
          <div v-if="selectedPlatform === 'whatsapp'" class="space-y-2">
            <a
              v-for="(whatsapp, index) in contacts.whatsapp"
              :key="index"
              :href="getWhatsAppLink(whatsapp)"
              @click="handleWhatsAppClick($event, whatsapp)"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-between p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-green-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-green-600">{{ whatsapp.label || whatsapp.number || whatsapp.value || 'WhatsApp' }}</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-green-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- Messenger Contacts -->
          <div v-if="selectedPlatform === 'messenger'" class="space-y-2">
            <a
              v-for="(messenger, index) in contacts.messenger"
              :key="index"
              :href="getUrl(messenger)"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 0C5.373 0 0 4.925 0 11c0 3.584 1.948 6.748 4.891 8.488L3.5 24l5.029-1.238C9.548 23.36 10.729 23.5 12 23.5c6.627 0 12-4.925 12-11S18.627 0 12 0zm1.252 15.5c-.374 0-.718-.12-1.001-.325l-2.75-1.65-2.75 1.65c-.283.205-.627.325-1.001.325-.374 0-.718-.12-1.001-.325-.283-.205-.47-.49-.53-.81-.06-.32.012-.65.202-.94l1.35-2.1-1.35-2.1c-.19-.29-.262-.62-.202-.94.06-.32.247-.605.53-.81.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325l2.75 1.65 2.75-1.65c.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325.283.205.47.49.53.81.06.32-.012.65-.202.94l-1.35 2.1 1.35 2.1c.19.29.262.62.202.94-.06.32-.247.605-.53.81-.283.205-.627.325-1.001.325z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-blue-600">{{ messenger.label || 'Messenger' }}</div>
                  <div class="text-xs text-gray-500">Click to open</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- Telegram Contacts -->
          <div v-if="selectedPlatform === 'telegram'" class="space-y-2">
            <a
              v-for="(telegram, index) in contacts.telegram"
              :key="index"
              :href="getUrl(telegram)"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-blue-600">{{ telegram.label || 'Telegram' }}</div>
                  <div class="text-xs text-gray-500">Click to open</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- Email Contacts -->
          <div v-if="selectedPlatform === 'email'" class="space-y-2">
            <a
              v-for="(email, index) in contacts.email"
              :key="index"
              :href="getEmailLink(email)"
              class="flex items-center justify-between p-4 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-indigo-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-indigo-600">{{ email.label || email.url }}</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- SMS Contacts -->
          <div v-if="selectedPlatform === 'sms'" class="space-y-2">
            <a
              v-for="(sms, index) in contacts.sms"
              :key="index"
              :href="getSmsLink(sms)"
              class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-blue-600">{{ sms.label || sms.url }}</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>

          <!-- Generic URL-based contacts (Viber, Skype, Line, WeChat) -->
          <div v-if="['viber', 'skype', 'line', 'wechat'].includes(selectedPlatform)" class="space-y-2">
            <a
              v-for="(contact, index) in contacts[selectedPlatform]"
              :key="index"
              :href="getUrl(contact)"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 group border-2 border-transparent hover:border-blue-300"
            >
              <div class="flex items-center flex-1 min-w-0">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" v-if="contact.icon" v-html="contact.icon"></svg>
                  <svg v-else class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                  </svg>
                </div>
                <div>
                  <div class="text-sm font-semibold text-gray-800 group-hover:text-blue-600">{{ contact.label || getPlatformName(selectedPlatform) }}</div>
                  <div class="text-xs text-gray-500">Click to open</div>
                </div>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
          </div>
        </Transition>
      </div>
    </Transition>

    <!-- Main Floating Button -->
    <button
      @click="toggleMenu"
      type="button"
      :class="[
        'w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110 focus:outline-none focus:ring-4 focus:ring-offset-2 cursor-pointer relative z-10',
        isOpen 
          ? 'bg-red-600 rotate-45 focus:ring-red-300' 
          : 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 focus:ring-red-300 floating-btn-blink'
      ]"
      aria-label="Contact options"
    >
      <Transition
        enter-active-class="transition-all duration-200"
        enter-from-class="opacity-0 rotate-90"
        enter-to-class="opacity-100 rotate-0"
        leave-active-class="transition-all duration-200"
        leave-from-class="opacity-100 rotate-0"
        leave-to-class="opacity-0 -rotate-90"
        mode="out-in"
      >
        <svg
          v-if="!isOpen"
          key="icon-phone"
          class="w-5 h-5 sm:w-6 sm:h-6 text-white"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
        </svg>
        <svg
          v-else
          key="icon-close"
          class="w-5 h-5 sm:w-6 sm:h-6 text-white"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </Transition>
    </button>

    <!-- Intense Pulse Rings -->
    <template v-if="!isOpen">
      <div class="absolute inset-0 rounded-full bg-red-500 floating-pulse-ring"></div>
      <div class="absolute inset-0 rounded-full bg-red-400 floating-pulse-ring floating-pulse-ring-delay"></div>
    </template>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  contacts: {
    type: Object,
    default: () => ({})
  }
})

const contacts = ref({
  phone: [],
  whatsapp: [],
  messenger: [],
  telegram: [],
  email: [],
  viber: [],
  skype: [],
  line: [],
  wechat: [],
  sms: []
})

const apiClient = window.axios || axios

const isOpen = ref(false)
const selectedPlatform = ref(null)
const floatingButtonRef = ref(null)

const toggleMenu = (e) => {
  e.preventDefault()
  e.stopPropagation()
  isOpen.value = !isOpen.value
  if (!isOpen.value) {
    selectedPlatform.value = null
  }
}

const selectPlatform = (platform) => {
  selectedPlatform.value = platform
}

const goBack = () => {
  selectedPlatform.value = null
}

const getPlatformName = (platform) => {
  const names = {
    phone: 'Phone',
    whatsapp: 'WhatsApp',
    messenger: 'Messenger',
    telegram: 'Telegram',
    email: 'Email',
    viber: 'Viber',
    skype: 'Skype',
    line: 'Line',
    wechat: 'WeChat',
    sms: 'SMS'
  }
  return names[platform] || platform
}

// Helper function to check if a string is a URL
const isUrl = (str) => {
  if (!str || typeof str !== 'string') return false
  return str.trim().startsWith('http://') || str.trim().startsWith('https://')
}

// Helper function to generate WhatsApp link (handles both phone numbers and group links)
const getWhatsAppLink = (whatsapp) => {
  if (!whatsapp) return '#'
  
  // Check both 'number' and 'value' properties for compatibility
  const rawValue = whatsapp.number || whatsapp.value || ''
  if (!rawValue) return '#'
  
  const value = String(rawValue).trim()
  if (!value) return '#'
  
  // If it's already a URL (group link), use it directly
  if (isUrl(value)) {
    try {
      const url = new URL(value)
      if (whatsapp.message) {
        url.searchParams.set('text', whatsapp.message)
      }
      return url.toString()
    } catch (e) {
      // If URL parsing fails, return the original value
      return value
    }
  }
  
  // Otherwise, treat it as a phone number
  // Remove all non-digit characters (including +, spaces, dashes, etc.)
  let phoneNumber = value.replace(/[^0-9]/g, '')
  
  // Remove leading zeros (they're not valid in international format)
  // But keep the number if it's already in international format
  phoneNumber = phoneNumber.replace(/^0+/, '')
  
  // Validate phone number (WhatsApp requires 7-15 digits)
  if (!phoneNumber || phoneNumber.length < 7 || phoneNumber.length > 15) {
    console.warn('Invalid WhatsApp number format:', value, '-> processed:', phoneNumber)
    return '#'
  }
  
  // Build the WhatsApp link
  let link = `https://wa.me/${phoneNumber}`
  if (whatsapp.message) {
    const message = String(whatsapp.message).trim()
    if (message) {
      link += `?text=${encodeURIComponent(message)}`
    }
  }
  return link
}

// Helper function to generate phone link
const getPhoneLink = (phone) => {
  if (!phone || !phone.number) return '#'
  const number = String(phone.number).trim().replace(/[^0-9+]/g, '')
  return number ? `tel:${number}` : '#'
}

// Helper function to generate email link
const getEmailLink = (email) => {
  if (!email || !email.url) return '#'
  const emailAddress = String(email.url).trim()
  // Basic email validation
  if (emailAddress && emailAddress.includes('@') && emailAddress.length > 3) {
    return `mailto:${emailAddress}`
  }
  return '#'
}

// Helper function to generate SMS link
const getSmsLink = (sms) => {
  if (!sms || !sms.url) return '#'
  const number = String(sms.url).trim().replace(/[^0-9+]/g, '')
  return number ? `sms:${number}` : '#'
}

// Helper function to validate URL
const getUrl = (contact) => {
  if (!contact || !contact.url) return '#'
  const url = String(contact.url).trim()
  if (!url) return '#'
  // If it's already a valid URL, return it
  if (isUrl(url)) {
    return url
  }
  // If it doesn't start with http:// or https://, add https://
  // But only if it looks like a domain (contains a dot)
  if (url.includes('.')) {
    return `https://${url}`
  }
  // Otherwise return as-is (might be a protocol like tel:, mailto:, etc.)
  return url
}

const handleWhatsAppClick = (event, whatsapp) => {
  const link = getWhatsAppLink(whatsapp)
  if (link === '#') {
    event.preventDefault()
    event.stopPropagation()
    console.error('Invalid WhatsApp link:', whatsapp)
    alert('Invalid WhatsApp contact. Please check the contact information.')
    return false
  }
  // Log for debugging (can be removed in production)
  console.log('Opening WhatsApp link:', link, 'for contact:', whatsapp)
  // Allow the link to proceed normally
  return true
}

const closeMenu = (event) => {
  if (!isOpen.value) return
  
  if (floatingButtonRef.value && !floatingButtonRef.value.contains(event.target)) {
    isOpen.value = false
    selectedPlatform.value = null
  }
}

const fetchContacts = async () => {
  try {
    const response = await apiClient.get('/api/contacts/active')
    const groupedContacts = response.data || {}
    
    // Transform the API response to match the component's expected format
    contacts.value = {
      phone: groupedContacts.phone || [],
      whatsapp: groupedContacts.whatsapp || [],
      messenger: groupedContacts.messenger || [],
      telegram: groupedContacts.telegram || [],
      email: groupedContacts.email || [],
      viber: groupedContacts.viber || [],
      skype: groupedContacts.skype || [],
      line: groupedContacts.line || [],
      wechat: groupedContacts.wechat || [],
      sms: groupedContacts.sms || []
    }
    
    // Transform phone contacts to use 'number' instead of 'value'
    if (contacts.value.phone) {
      contacts.value.phone = contacts.value.phone.map(c => ({
        number: c.value,
        label: c.label
      }))
    }
    
    // Transform WhatsApp contacts
    if (contacts.value.whatsapp) {
      contacts.value.whatsapp = contacts.value.whatsapp
        .filter(c => c && c.value) // Filter out invalid contacts
        .map(c => ({
          number: String(c.value || '').trim(),
          label: String(c.label || '').trim(),
          message: String(c.message || '').trim()
        }))
        .filter(c => c.number) // Filter out contacts with empty numbers
    }
    
    // Transform messenger/telegram/email contacts to use 'url' instead of 'value'
    ['messenger', 'telegram', 'email', 'viber', 'skype', 'line', 'wechat', 'sms'].forEach(platform => {
      if (contacts.value[platform]) {
        contacts.value[platform] = contacts.value[platform].map(c => ({
          url: c.value,
          label: c.label,
          message: c.message || ''
        }))
      }
    })
  } catch (error) {
    console.error('Error fetching contacts:', error)
    // Use props.contacts as fallback if provided
    if (props.contacts && Object.keys(props.contacts).length > 0) {
      contacts.value = { ...contacts.value, ...props.contacts }
    }
  }
}

onMounted(() => {
  document.addEventListener('click', closeMenu)
  fetchContacts()
})

onUnmounted(() => {
  document.removeEventListener('click', closeMenu)
})
</script>

<style scoped>
@keyframes floating-btn-blink {
  0%, 100% {
    filter: brightness(1);
    box-shadow:
      0 0 0 0 rgba(239, 68, 68, 0.95),
      0 0 18px 6px rgba(239, 68, 68, 0.55),
      0 10px 15px -3px rgba(0, 0, 0, 0.15);
  }
  50% {
    filter: brightness(1.25);
    box-shadow:
      0 0 0 14px rgba(239, 68, 68, 0),
      0 0 28px 10px rgba(239, 68, 68, 0.85),
      0 10px 15px -3px rgba(0, 0, 0, 0.15);
  }
}

@keyframes floating-pulse-ring {
  0% {
    transform: scale(1);
    opacity: 0.9;
  }
  70% {
    transform: scale(1.7);
    opacity: 0;
  }
  100% {
    transform: scale(1.7);
    opacity: 0;
  }
}

.floating-btn-blink {
  animation: floating-btn-blink 2s ease-in-out infinite;
}

.floating-contact-button:hover .floating-btn-blink {
  animation: none;
}

.floating-pulse-ring {
  animation: floating-pulse-ring 2s cubic-bezier(0, 0, 0.2, 1) infinite;
  pointer-events: none;
}

.floating-pulse-ring-delay {
  animation-delay: 1s;
}
</style>
