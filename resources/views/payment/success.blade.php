<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@if(isset($purchase) && $purchase->payment_method === 'cod') Order Placed @else Payment Successful @endif - {{ config('app.name', 'Banking Coaching') }}</title>
    @include('partials.tracking-scripts')
    <!-- jsPDF and html2canvas for direct PDF download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f9fafb;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .thank-you-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .success-icon {
            width: 60px;
            height: 60px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .success-icon svg {
            width: 35px;
            height: 35px;
            color: white;
        }
        .thank-you-section h1 {
            color: #1f2937;
            margin-bottom: 10px;
            font-size: 24px;
            font-weight: 600;
        }
        .thank-you-section p {
            color: #6b7280;
            font-size: 14px;
        }
        .invoice-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .invoice-header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }
        .invoice-header-actions h2 {
            color: #1f2937;
            font-size: 18px;
            font-weight: 600;
        }
        .btn {
            display: inline-block;
            padding: 10px 24px;
            background: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #059669;
        }
        .btn-secondary {
            background: #6b7280;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        .invoice-preview {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }
        .invoice-iframe {
            width: 100%;
            height: 800px;
            border: none;
        }
        .actions-section {
            background: white;
            border-radius: 12px;
            padding: 20px 30px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }
        .info-text {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .info-text-small {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        @media print {
            .thank-you-section,
            .actions-section,
            .invoice-header-actions button,
            .invoice-header-actions a {
                display: none !important;
            }
            .invoice-section {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            .invoice-iframe {
                border: none;
                height: auto;
                min-height: 100vh;
            }
            body {
                background: white;
                padding: 0;
            }
        }
        @media (max-width: 768px) {
            .invoice-header-actions {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            .invoice-header-actions > div {
                width: 100%;
            }
            .invoice-header-actions button,
            .invoice-header-actions a {
                width: 100%;
                text-align: center;
            }
            .invoice-iframe {
                height: 600px;
            }
        }
    </style>
</head>
<body>
    @include('partials.tracking-noscript')
    <div class="container">
        {{-- Thank You Message --}}
        <div class="thank-you-section">
            <div class="success-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1>
                @if(isset($purchase) && $purchase->payment_method === 'cod')
                    Order Placed!
                @else
                    Payment Successful!
                @endif
            </h1>
            <p>
                @if(isset($purchase) && $purchase->payment_method === 'cod')
                    Thank you for your order. Your order has been confirmed and will be delivered to you soon.
                @else
                    Thank you for your purchase. Your payment has been processed successfully.
                @endif
            </p>
        </div>

        @if(isset($purchase))
            {{-- Invoice Section --}}
            <div class="invoice-section">
                <div class="invoice-header-actions">
                    <h2>Invoice #{{ $purchase->invoice_number }}</h2>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button onclick="downloadInvoiceAsPdf()" class="btn" style="background: #3b82f6;">Download Invoice</button>
                    </div>
                </div>
                <div class="invoice-preview">
                    <iframe src="{{ route('invoice.view', $purchase->id) }}" class="invoice-iframe"></iframe>
                </div>
            </div>

            {{-- Actions Section --}}
            <div class="actions-section">
                @if(isset($purchase) && $purchase->user_id)
                    @auth
                        @if(Auth::id() === $purchase->user_id)
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
                        @else
                            <div style="margin-top: 10px;">
                                <p class="info-text">
                                    An account has been created for you. Please login to access your dashboard.
                                </p>
                                @if(isset($userPhone))
                                    <p class="info-text-small">
                                        Use your phone number <strong>{{ $userPhone }}</strong> and the password sent via SMS to login.
                                    </p>
                                @endif
                                <a href="{{ route('login') }}" class="btn btn-secondary">Login to Dashboard</a>
                            </div>
                        @endif
                    @else
                        <div style="margin-top: 10px;">
                            <p class="info-text">
                                @if(isset($showLoginButton) && $showLoginButton)
                                    An account has been created for you. Please login to access your dashboard.
                                @else
                                    Please login to access your dashboard.
                                @endif
                            </p>
                            @if(isset($userPhone))
                                <p class="info-text-small">
                                    Use your phone number <strong>{{ $userPhone }}</strong> and the password sent via SMS to login.
                                </p>
                            @endif
                            <a href="{{ route('login') }}" class="btn btn-secondary">Login to Dashboard</a>
                        </div>
                    @endauth
                @else
                    <a href="{{ route('home') }}" class="btn btn-secondary">Go to Home</a>
                @endif
            </div>
        @else
            <div class="actions-section">
                <a href="{{ route('home') }}" class="btn btn-secondary">Go to Home</a>
            </div>
        @endif
    </div>

    {{--
        The purchase dataLayer/Meta event is NOT pushed from this Blade view. The live success page is the
        Inertia page resources/js/Pages/Payment/Success.vue (route payment.success-page), which uses
        resources/js/analytics (eventCallback-based dedupe). Keep a single source of truth there.
    --}}
    
    <script>
        async function downloadInvoiceAsPdf() {
            const iframe = document.querySelector('.invoice-iframe');
            const button = event.target;
            
            if (!iframe) {
                alert('Invoice not found');
                return;
            }
            
            // Check if libraries are loaded
            if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
                alert('PDF libraries not loaded. Please refresh the page and try again.');
                return;
            }
            
            // Show loading state
            const originalText = button.textContent;
            button.textContent = 'Generating PDF...';
            button.disabled = true;
            
            try {
                // Get invoice URL
                const invoiceUrl = iframe.src;
                if (!invoiceUrl) {
                    throw new Error('Invoice URL not found');
                }
                
                // Create a hidden desktop-sized iframe for PDF generation
                const pdfIframe = document.createElement('iframe');
                pdfIframe.style.position = 'absolute';
                pdfIframe.style.left = '-9999px';
                pdfIframe.style.top = '0';
                pdfIframe.style.width = '794px'; // Desktop width (A4 at 96 DPI)
                pdfIframe.style.height = '1123px'; // Desktop height (A4 at 96 DPI)
                pdfIframe.style.border = 'none';
                pdfIframe.style.background = 'white';
                document.body.appendChild(pdfIframe);
                
                // Load invoice in the desktop iframe
                pdfIframe.src = invoiceUrl;
                
                // Wait for iframe to fully load
                await new Promise((resolve, reject) => {
                    const timeout = setTimeout(() => {
                        reject(new Error('Invoice loading timeout'));
                    }, 10000);
                    
                    pdfIframe.onload = () => {
                        clearTimeout(timeout);
                        // Additional wait for fonts and images
                        setTimeout(resolve, 2000);
                    };
                });
                
                // Get the desktop iframe content
                const pdfIframeDoc = pdfIframe.contentDocument || pdfIframe.contentWindow.document;
                const pdfIframeBody = pdfIframeDoc.body;
                
                if (!pdfIframeBody) {
                    throw new Error('Cannot access desktop iframe content');
                }
                
                console.log('Desktop iframe loaded, content length:', pdfIframeBody.innerHTML.length);
                
                // Convert desktop iframe body to canvas
                const canvas = await html2canvas(pdfIframeBody, {
                    scale: 2,
                    useCORS: true,
                    letterRendering: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    allowTaint: false,
                    windowWidth: 794, // Fixed desktop width
                    windowHeight: pdfIframeBody.scrollHeight,
                    width: 794,
                    height: pdfIframeBody.scrollHeight
                });
                
                // Check if canvas is valid
                console.log('Canvas created:', canvas.width, 'x', canvas.height);
                if (!canvas || canvas.width === 0 || canvas.height === 0) {
                    throw new Error('Canvas generation failed - got blank canvas');
                }
                
                // Create PDF
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });
                
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                console.log('Image data length:', imgData.length);
                
                if (!imgData || imgData.length < 100) {
                    throw new Error('Failed to convert canvas to image');
                }
                
                const imgWidth = 210; // A4 width in mm
                const pageHeight = 297; // A4 height in mm
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;
                
                console.log('Image dimensions:', imgWidth, 'x', imgHeight, 'mm');
                console.log('Pages needed:', Math.ceil(imgHeight / pageHeight));
                
                // Add first page
                pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
                
                // Add additional pages if needed
                while (heightLeft > 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }
                
                // Download PDF
                pdf.save('invoice-{{ isset($purchase) ? $purchase->invoice_number : "invoice" }}.pdf');
                console.log('PDF saved successfully');
                
                // Clean up the desktop iframe
                setTimeout(() => {
                    if (pdfIframe.parentNode) {
                        document.body.removeChild(pdfIframe);
                    }
                }, 1000);
                
            } catch (error) {
                console.error('PDF generation error:', error);
                alert('Failed to generate PDF: ' + error.message + '\n\nPlease use the "Print / Save as PDF" button instead.');
            } finally {
                // Restore button state
                button.textContent = originalText;
                button.disabled = false;
            }
        }
        
        function printInvoice() {
            // Get the iframe
            const iframe = document.querySelector('.invoice-iframe');
            
            if (iframe && iframe.contentWindow) {
                // Wait for iframe to load, then print
                iframe.onload = function() {
                    try {
                        // Focus the iframe and print its content
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    } catch (e) {
                        // Fallback: print the entire page
                        console.log('Iframe print failed, using page print:', e);
                        window.print();
                    }
                };
                
                // If iframe is already loaded, print immediately
                if (iframe.contentDocument && iframe.contentDocument.readyState === 'complete') {
                    try {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    } catch (e) {
                        window.print();
                    }
                } else {
                    // Trigger load event if not already loaded
                    iframe.src = iframe.src;
                }
            } else {
                // Fallback: print the entire page
                window.print();
            }
        }
    </script>
</body>
</html>





















