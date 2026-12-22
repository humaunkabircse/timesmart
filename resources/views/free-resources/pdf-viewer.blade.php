<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $freeResource->title }} - PDF Viewer</title>
    
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- PDF.js Library (Local) -->
    <script src="{{ asset('js/pdfjs/pdf.min.js') }}"></script>
    <script src="{{ asset('js/pdfjs/pdf.worker.min.js') }}"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #1a1a1a;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }
        
        .pdf-container {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .pdf-header {
            background: #2d2d2d;
            color: #fff;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #404040;
            z-index: 1000;
            flex-shrink: 0;
        }
        
        .pdf-title {
            font-size: 16px;
            font-weight: 600;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-align: center;
            margin: 0 20px;
        }
        
        .pdf-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-shrink: 0;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #404040;
            color: #fff;
        }
        
        .btn:hover {
            background: #505050;
        }
        
        .pdf-viewer-container {
            flex: 1;
            width: 100%;
            height: calc(100vh - 60px);
            position: relative;
            overflow: auto;
            background: #525252;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }
        
        #pdf-canvas-container {
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            margin: 0 auto;
        }
        
        canvas {
            display: block;
            max-width: 100%;
            height: auto;
        }
        
        .pdf-controls {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(45, 45, 45, 0.95);
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            gap: 10px;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        .control-btn {
            background: #404040;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .control-btn:hover:not(:disabled) {
            background: #505050;
        }
        
        .control-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .page-info {
            color: #fff;
            font-size: 14px;
            margin: 0 10px;
            min-width: 80px;
            text-align: center;
        }
        
        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 18px;
        }
        
        /* Prevent text selection */
        ::selection {
            background: transparent;
        }
        
        ::-moz-selection {
            background: transparent;
        }
        
        /* Hide scrollbar but keep functionality */
        .pdf-viewer-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .pdf-viewer-container::-webkit-scrollbar-track {
            background: #2d2d2d;
        }
        
        .pdf-viewer-container::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 4px;
        }
        
        .pdf-viewer-container::-webkit-scrollbar-thumb:hover {
            background: #666;
        }
    </style>
    @include('partials.tracking-scripts')
</head>
<body oncontextmenu="return false;" onselectstart="return false;" ondragstart="return false;">
    @include('partials.tracking-noscript')
    <div class="pdf-container">
        <!-- Header -->
        <div class="pdf-header">
            <div class="pdf-actions">
                <button class="btn" onclick="closeViewer()">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Close
                </button>
                @if(!empty($isDownloadable) && !empty($downloadUrl))
                <a class="btn" href="{{ $downloadUrl }}" style="text-decoration: none; background: #2563eb;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download
                </a>
                @endif
            </div>
            <div class="pdf-title">@if(isset($item)){{ $item->title ?? $freeResource->title }}@else{{ $freeResource->title }}@endif</div>
        </div>
        
        <!-- PDF Viewer Container -->
        <div class="pdf-viewer-container" id="pdf-viewer-container">
            <div class="loading" id="loading">Loading PDF...</div>
            <div id="pdf-canvas-container"></div>
        </div>
        
        <!-- Controls -->
        <div class="pdf-controls" id="pdf-controls" style="display: none;">
            <button class="control-btn" id="prev-page" onclick="changePage(-1)">Previous</button>
            <span class="page-info">
                <span id="page-num">1</span> / <span id="page-count">1</span>
            </span>
            <button class="control-btn" id="next-page" onclick="changePage(1)">Next</button>
        </div>
    </div>
    
    <script>
        // Set PDF.js worker (Local)
        pdfjsLib.GlobalWorkerOptions.workerSrc = '{{ asset("js/pdfjs/pdf.worker.min.js") }}';
        
        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;
        const scale = 1.5;
        @if(isset($isHandnote) && $isHandnote)
            const pdfUrl = '{{ $pdfUrl }}';
        @elseif(isset($item) && isset($pdfUrl))
            const pdfUrl = '{{ $pdfUrl }}';
        @else
            const pdfUrl = '{{ route("free-resources.view-pdf-blob", $freeResource) }}';
        @endif
        
        // Close viewer function
        function closeViewer() {
            if (window.opener) {
                window.close();
            } else {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = '/';
                }
            }
        }
        
        // Render page
        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function(page) {
                const viewport = page.getViewport({ scale: scale });
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;
                
                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                
                const renderTask = page.render(renderContext);
                
                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                    
                    // Clear container and add canvas
                    const container = document.getElementById('pdf-canvas-container');
                    container.innerHTML = '';
                    container.appendChild(canvas);
                    
                    // Update page info
                    document.getElementById('page-num').textContent = num;
                });
            });
        }
        
        // Queue rendering of a page
        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }
        
        // Change page
        function changePage(delta) {
            const newPage = pageNum + delta;
            if (newPage >= 1 && newPage <= pdfDoc.numPages) {
                pageNum = newPage;
                queueRenderPage(pageNum);
                updateControls();
            }
        }
        
        // Update control buttons
        function updateControls() {
            document.getElementById('prev-page').disabled = pageNum <= 1;
            document.getElementById('next-page').disabled = pageNum >= pdfDoc.numPages;
        }
        
        // Load PDF.
        // withCredentials must be true so the Laravel auth/session cookies are
        // sent on the same-origin XHR PDF fetch. Without it, modern Chrome
        // strips cookies for fetch initiated by libraries in some contexts,
        // which causes a 302 → login page and PDF.js reports an invalid PDF.
        pdfjsLib.getDocument({
            url: pdfUrl,
            withCredentials: true,
            httpHeaders: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/pdf'
            }
        }).promise.then(function(pdf) {
            pdfDoc = pdf;
            document.getElementById('page-count').textContent = pdf.numPages;
            document.getElementById('loading').style.display = 'none';
            document.getElementById('pdf-controls').style.display = 'flex';
            
            // Render first page
            renderPage(pageNum);
            updateControls();
        }).catch(function(error) {
            console.error('Error loading PDF:', error);
            const loadingEl = document.getElementById('loading');
            let errorMessage = 'Error loading PDF';
            
            if (error.message) {
                errorMessage += ': ' + error.message;
            } else if (error.name === 'InvalidPDFException') {
                errorMessage = 'Invalid PDF file. Please check if the file is corrupted.';
            } else if (error.name === 'MissingPDFException') {
                errorMessage = 'PDF file not found. Please contact support.';
            } else if (error.name === 'UnexpectedResponseException') {
                errorMessage = 'Unable to load PDF. Please check your internet connection and try again.';
            }
            
            loadingEl.textContent = errorMessage;
            loadingEl.style.color = '#ff6b6b';
            
            // Add retry button
            const retryBtn = document.createElement('button');
            retryBtn.textContent = 'Retry';
            retryBtn.className = 'btn';
            retryBtn.style.marginTop = '20px';
            retryBtn.onclick = function() {
                location.reload();
            };
            loadingEl.parentElement.appendChild(retryBtn);
        });
        
        // Prevent all keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Allow arrow keys for navigation
            if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
                if (e.key === 'ArrowLeft') changePage(-1);
                if (e.key === 'ArrowRight') changePage(1);
                return;
            }
            
            // Block print
            if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P' || e.keyCode === 80)) {
                e.preventDefault();
                e.stopPropagation();
                alert('Printing is disabled for this document.');
                return false;
            }
            
            // Block save
            if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S' || e.keyCode === 83)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
            
            // Block F12
            if (e.key === 'F12' || e.keyCode === 123) {
                e.preventDefault();
                return false;
            }
            
            // Block developer tools
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.key === 'I' || e.key === 'J')) {
                e.preventDefault();
                return false;
            }
            
            // Block view source
            if ((e.ctrlKey || e.metaKey) && (e.key === 'u' || e.key === 'U')) {
                e.preventDefault();
                return false;
            }
        }, true);
        
        // Prevent right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }, true);
        
        // Prevent text selection
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        }, true);
        
        // Prevent copy
        document.addEventListener('copy', function(e) {
            e.preventDefault();
            return false;
        }, true);
        
        // Prevent drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        }, true);
        
        // Override print
        window.print = function() {
            alert('Printing is disabled for this document.');
            return false;
        };
        
        // Prevent print dialog
        window.addEventListener('beforeprint', function(e) {
            e.preventDefault();
            return false;
        });
    </script>
</body>
</html>
