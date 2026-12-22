<template>
  <Head>
    <title>{{ pageTitle }}</title>
  </Head>

  <div class="min-h-screen bg-gray-50">
    <Header />

    <Container>
      <div class="py-6 sm:py-8 lg:py-12">
        <div class="max-w-5xl mx-auto">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8 mb-6 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500">
              <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <h1 class="text-2xl font-semibold text-gray-900 mb-2">
              {{ isCod ? 'Order Placed!' : 'Payment Successful!' }}
            </h1>
            <p class="text-sm text-gray-500">
              {{ isCod
                ? 'Thank you for your order. Your order has been confirmed and will be delivered to you soon.'
                : 'Thank you for your purchase. Your payment has been processed successfully.'
              }}
            </p>
          </div>

          <div v-if="purchase" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8 mb-6">
            <div class="mb-4 flex flex-col gap-3 border-b border-gray-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
              <h2 class="text-lg font-semibold text-gray-900">Invoice #{{ purchase.invoice_number }}</h2>
              <button
                type="button"
                class="inline-flex items-center justify-center rounded-md bg-blue-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-600 disabled:cursor-not-allowed disabled:bg-gray-400"
                :disabled="isGeneratingPdf"
                @click="downloadInvoiceAsPdf"
              >
                {{ isGeneratingPdf ? 'Generating PDF...' : 'Download Invoice' }}
              </button>
            </div>
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
              <iframe
                v-if="invoiceSrc"
                ref="invoiceIframe"
                :src="invoiceSrc"
                title="Invoice preview"
                class="w-full border-0"
                style="height: 800px;"
              />
              <div v-else class="flex h-40 items-center justify-center text-sm text-gray-500">
                Loading invoice…
              </div>
            </div>
          </div>

          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div v-if="purchase && purchase.user_id">
              <a
                v-if="canOpenDashboard"
                href="/student/dashboard"
                class="inline-block rounded-md bg-gray-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-gray-600"
                @click.prevent="router.visit('/student/dashboard')"
              >
                Go to Dashboard
              </a>
              <div v-else>
                <p class="mb-2 text-sm text-gray-500">
                  {{ showLoginButton
                    ? 'An account has been created for you. Please login to access your dashboard.'
                    : 'Please login to access your dashboard.'
                  }}
                </p>
                <p v-if="userPhone" class="mb-4 text-xs text-gray-400">
                  Use your phone number <strong class="text-gray-600">{{ userPhone }}</strong> and the password sent via SMS to login.
                </p>
                <a
                  href="/login"
                  class="inline-block rounded-md bg-gray-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-gray-600"
                  @click.prevent="router.visit('/login')"
                >
                  Login to Dashboard
                </a>
              </div>
            </div>
            <a
              v-else
              href="/"
              class="inline-block rounded-md bg-gray-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-gray-600"
              @click.prevent="router.visit('/')"
            >
              Go to Home
            </a>
          </div>
        </div>
      </div>
    </Container>

    <Footer />
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import Footer from '../../Components/Footer.vue'
import Container from '../../Components/Container.vue'
import { emitPurchaseBrowser } from '../../analytics'

const props = defineProps({
  purchase: {
    type: Object,
    default: null,
  },
  invoiceViewUrl: {
    type: String,
    default: null,
  },
  invoiceDownloadUrl: {
    type: String,
    default: null,
  },
  showLoginButton: {
    type: Boolean,
    default: false,
  },
  userPhone: {
    type: String,
    default: null,
  },
  ecommercePayload: {
    type: Object,
    default: null,
  },
})

const page = usePage()
const invoiceIframe = ref(null)
const invoiceSrc = ref('')
const isGeneratingPdf = ref(false)

const isCod = computed(() => props.purchase?.payment_method === 'cod')
const pageTitle = computed(() => (isCod.value ? 'Order Placed' : 'Payment Successful'))
const authUserId = computed(() => page.props.auth?.user?.id ?? null)
const canOpenDashboard = computed(() => {
  return Boolean(props.purchase?.user_id && authUserId.value && Number(authUserId.value) === Number(props.purchase.user_id))
})

const loadPdfLibraries = () => {
  return new Promise((resolve) => {
    if (typeof window.jspdf !== 'undefined' && typeof html2canvas !== 'undefined') {
      resolve()
      return
    }

    const jspdfScript = document.createElement('script')
    jspdfScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'
    jspdfScript.onload = () => {
      const html2canvasScript = document.createElement('script')
      html2canvasScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'
      html2canvasScript.onload = () => resolve()
      document.head.appendChild(html2canvasScript)
    }
    document.head.appendChild(jspdfScript)
  })
}

const downloadInvoiceAsPdf = async () => {
  if (!props.invoiceViewUrl) {
    alert('Invoice not found')
    return
  }

  isGeneratingPdf.value = true

  try {
    await loadPdfLibraries()

    if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
      window.location.href = props.invoiceDownloadUrl
      return
    }

    const pdfIframe = document.createElement('iframe')
    pdfIframe.style.position = 'absolute'
    pdfIframe.style.left = '-9999px'
    pdfIframe.style.top = '0'
    pdfIframe.style.width = '794px'
    pdfIframe.style.height = '1123px'
    pdfIframe.style.border = 'none'
    pdfIframe.style.background = 'white'
    document.body.appendChild(pdfIframe)
    pdfIframe.src = props.invoiceViewUrl

    await new Promise((resolve, reject) => {
      const timeout = setTimeout(() => reject(new Error('Invoice loading timeout')), 10000)
      pdfIframe.onload = () => {
        clearTimeout(timeout)
        setTimeout(resolve, 2000)
      }
    })

    const pdfIframeDoc = pdfIframe.contentDocument || pdfIframe.contentWindow.document
    const pdfIframeBody = pdfIframeDoc.body
    if (!pdfIframeBody) {
      throw new Error('Cannot access invoice content')
    }

    const canvas = await html2canvas(pdfIframeBody, {
      scale: 2,
      useCORS: true,
      letterRendering: true,
      backgroundColor: '#ffffff',
      logging: false,
      allowTaint: false,
      windowWidth: 794,
      windowHeight: pdfIframeBody.scrollHeight,
      width: 794,
      height: pdfIframeBody.scrollHeight,
    })

    if (!canvas || canvas.width === 0 || canvas.height === 0) {
      throw new Error('Canvas generation failed')
    }

    const { jsPDF } = window.jspdf
    const pdf = new jsPDF({
      orientation: 'portrait',
      unit: 'mm',
      format: 'a4',
    })

    const imgData = canvas.toDataURL('image/jpeg', 0.95)
    const imgWidth = 210
    const pageHeight = 297
    const imgHeight = (canvas.height * imgWidth) / canvas.width
    let heightLeft = imgHeight
    let position = 0

    pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight)
    heightLeft -= pageHeight
    while (heightLeft > 0) {
      position = heightLeft - imgHeight
      pdf.addPage()
      pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight)
      heightLeft -= pageHeight
    }

    pdf.save(`invoice-${props.purchase?.invoice_number || 'invoice'}.pdf`)

    setTimeout(() => {
      if (pdfIframe.parentNode) {
        document.body.removeChild(pdfIframe)
      }
    }, 1000)
  } catch (error) {
    console.error('PDF generation error:', error)
    if (props.invoiceDownloadUrl) {
      window.location.href = props.invoiceDownloadUrl
    } else {
      alert('Failed to generate PDF. Please try again.')
    }
  } finally {
    isGeneratingPdf.value = false
  }
}

onMounted(() => {
  if (props.ecommercePayload) {
    emitPurchaseBrowser(props.ecommercePayload)
  }

  // Load the invoice iframe after purchase is pushed so Tag Assistant attaches to this document first.
  requestAnimationFrame(() => {
    if (props.invoiceViewUrl) {
      invoiceSrc.value = props.invoiceViewUrl
      loadPdfLibraries()
    }
  })
})
</script>
