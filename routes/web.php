<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AdvertisementController as AdminAdvertisementController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\LibraryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FreeResourceController as AdminFreeResourceController;
use App\Http\Controllers\Admin\HandnoteController as AdminHandnoteController;
use App\Http\Controllers\Admin\HandnoteBookController;
use App\Http\Controllers\Admin\VideoLectureController as AdminVideoLectureController;
use App\Http\Controllers\Admin\MarqueeController;
use App\Http\Controllers\Admin\MarqueeSettingController;
use App\Http\Controllers\Admin\NewsletterSubscriptionController as AdminNewsletterSubscriptionController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContactController as FrontendContactController;
use App\Http\Controllers\FreeResourceController;
use App\Http\Controllers\HandnoteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController as FrontendLibraryController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Student\StudentBillingController;
use App\Http\Controllers\Student\StudentCourseController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentUpcomingClassesController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\OrderCheckController;
use App\Http\Controllers\QuestionBankController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Artisan;

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('cache:forget spatie.permission.cache');
    return "All caches have been cleared!";
});
Route::get('/migrate', function () {
    Artisan::call('migrate --force');
    return "All migrations have been run!";
});
// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Forgot Password Routes
Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/forgot-password/send-otp', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendOtp'])->name('forgot-password.send-otp');
Route::post('/forgot-password/verify-otp', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifyOtp'])->name('forgot-password.verify-otp');
Route::post('/forgot-password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'resetPassword'])->name('forgot-password.reset');

// Dashboard route - redirects based on user role
Route::get('/dashboard', function () {
    // This will be handled by the middleware
})->middleware(['auth', 'redirect.dashboard'])->name('dashboard');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('users/admin', [UserController::class, 'adminUsers'])->name('users.admin');
    Route::get('users/students', [UserController::class, 'students'])->name('users.students');
    Route::get('users/admin/datatable/data', [UserController::class, 'adminUsersDatatable'])->name('users.admin.datatable');
    Route::get('users/students/datatable/data', [UserController::class, 'studentsDatatable'])->name('users.students.datatable');
    Route::get('users/datatable/data', [UserController::class, 'datatable'])->name('users.datatable');
    Route::post('users/{user}/update-status', [UserController::class, 'updateStatus'])->name('users.update-status');
    Route::post('users/{user}/update-password', [UserController::class, 'updatePassword'])->name('users.update-password');
    Route::resource('users', UserController::class);

    Route::get('roles/datatable/data', [\App\Http\Controllers\Admin\RoleController::class, 'datatable'])->name('roles.datatable');
    Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);

    Route::get('slides/datatable/data', [SlideController::class, 'datatable'])->name('slides.datatable');
    Route::resource('slides', SlideController::class);
    Route::resource('marquees', MarqueeController::class);
    Route::resource('advertisements', AdminAdvertisementController::class);
    Route::resource('social-links', SocialLinkController::class);
    Route::resource('contacts', ContactController::class);
    Route::get('subjects/datatable/data', [SubjectController::class, 'datatable'])->name('subjects.datatable');
    Route::get('subjects/check-code', [SubjectController::class, 'checkCodeUniqueness'])->name('subjects.check-code');
    Route::resource('subjects', SubjectController::class);
    Route::post('subjects/upload-cropped-image', [SubjectController::class, 'uploadCroppedImage'])->name('subjects.upload-cropped-image');
    Route::resource('libraries', LibraryController::class);
    Route::resource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);

    // Question Bank Routes
    Route::resource('question-bank-categories', \App\Http\Controllers\Admin\QuestionBankCategoryController::class);
    // Specific routes must come before resource route to avoid route conflicts
    Route::get('question-bank-questions/datatable', [\App\Http\Controllers\Admin\QuestionBankQuestionController::class, 'datatable'])->name('question-bank-questions.datatable');
    Route::resource('question-bank-questions', \App\Http\Controllers\Admin\QuestionBankQuestionController::class);
    Route::post('contact-messages/{contactMessage}/mark-read', [ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-read');
    Route::post('contact-messages/{contactMessage}/mark-unread', [ContactMessageController::class, 'markAsUnread'])->name('contact-messages.mark-unread');
    Route::resource('newsletter-subscriptions', AdminNewsletterSubscriptionController::class)->only(['index', 'destroy']);
    Route::post('newsletter-subscriptions/{newsletterSubscription}/toggle-status', [AdminNewsletterSubscriptionController::class, 'toggleStatus'])->name('newsletter-subscriptions.toggle-status');
    Route::resource('free-resources', AdminFreeResourceController::class);
    Route::post('free-resources/{freeResource}/items', [AdminFreeResourceController::class, 'storeItem'])->name('free-resources.items.store');
    Route::get('free-resources/{freeResource}/items/{item}', [AdminFreeResourceController::class, 'showItem'])->name('free-resources.items.show');
    Route::put('free-resources/{freeResource}/items/{item}', [AdminFreeResourceController::class, 'updateItem'])->name('free-resources.items.update');
    Route::delete('free-resources/{freeResource}/items/{item}', [AdminFreeResourceController::class, 'destroyItem'])->name('free-resources.items.destroy');
    Route::post('free-resources/upload-cropped-thumbnail', [AdminFreeResourceController::class, 'uploadCroppedThumbnail'])->name('free-resources.upload-cropped-thumbnail');
    Route::get('free-resources/fetch-video-details', [AdminFreeResourceController::class, 'fetchVideoDetails'])->name('free-resources.fetch-video-details');
    Route::resource('handnotes', AdminHandnoteController::class);
    Route::post('handnotes/upload-cropped-image', [AdminHandnoteController::class, 'uploadCroppedImage'])->name('handnotes.upload-cropped-image');
    Route::resource('handnotes.books', HandnoteBookController::class)->shallow();
    Route::patch('books/{book}/versions/{version}/downloadable', [HandnoteBookController::class, 'updateVersionDownloadable'])
        ->name('books.versions.downloadable');
    Route::get('books/{book}/versions/{version}/pdf', [HandnoteBookController::class, 'previewPdf'])
        ->name('books.versions.pdf');
    Route::post('video-lectures/upload-cropped-image', [AdminVideoLectureController::class, 'uploadCroppedImage'])->name('video-lectures.upload-cropped-image');
    Route::resource('video-lectures', AdminVideoLectureController::class);
    Route::get('site-settings', [SiteSettingController::class, 'index'])->name('site-settings.index');
    Route::put('site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');
    Route::get('marquee-settings', [MarqueeSettingController::class, 'index'])->name('marquee-settings.index');
    Route::put('marquee-settings', [MarqueeSettingController::class, 'update'])->name('marquee-settings.update');
    Route::post('marquee-settings/restore-defaults', [MarqueeSettingController::class, 'restoreDefaults'])->name('marquee-settings.restore-defaults');
    Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
    Route::put('seo', [SeoController::class, 'update'])->name('seo.update');
    Route::get('seo/og-image/delete', [SeoController::class, 'deleteOgImage'])->name('seo.delete-og-image');
    Route::get('seo/twitter-image/delete', [SeoController::class, 'deleteTwitterImage'])->name('seo.delete-twitter-image');

    // Page specific SEO routes
    Route::get('seo/pages', [SeoController::class, 'pages'])->name('seo.pages');
    Route::get('seo/pages/edit', [SeoController::class, 'editPage'])->name('seo.pages.edit');
    Route::put('seo/pages/update', [SeoController::class, 'updatePage'])->name('seo.pages.update');
    Route::delete('seo/pages/{seo}', [SeoController::class, 'deletePageSeo'])->name('seo.pages.destroy');
    Route::get('seo/pages/{seo}/og-image/delete', [SeoController::class, 'deletePageOgImage'])->name('seo.pages.delete-og-image');
    Route::get('seo/pages/{seo}/twitter-image/delete', [SeoController::class, 'deletePageTwitterImage'])->name('seo.pages.delete-twitter-image');
    Route::get('about-pages', [AboutPageController::class, 'index'])->name('about-pages.index');
    Route::put('about-pages', [AboutPageController::class, 'update'])->name('about-pages.update');
    Route::get('home-pages', [\App\Http\Controllers\Admin\HomePageController::class, 'index'])->name('home-pages.index');
    Route::put('home-pages', [\App\Http\Controllers\Admin\HomePageController::class, 'update'])->name('home-pages.update');
    Route::post('home-pages/update-order', [\App\Http\Controllers\Admin\HomePageController::class, 'updateOrder'])->name('home-pages.update-order');
    Route::post('home-pages/upload-at-glance-image', [\App\Http\Controllers\Admin\HomePageController::class, 'uploadAtGlanceImage'])->name('home-pages.upload-at-glance-image');
    Route::get('navigation', [\App\Http\Controllers\Admin\NavigationController::class, 'index'])->name('navigation.index');
    Route::put('navigation', [\App\Http\Controllers\Admin\NavigationController::class, 'update'])->name('navigation.update');
    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
    Route::get('payment-settings', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'index'])->name('payment-settings.index');
    Route::put('payment-settings', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'update'])->name('payment-settings.update');
    Route::get('charge-settings', [\App\Http\Controllers\Admin\ChargeSettingController::class, 'index'])->name('charge-settings.index');
    Route::put('charge-settings', [\App\Http\Controllers\Admin\ChargeSettingController::class, 'update'])->name('charge-settings.update');
    Route::get('sms-settings', [\App\Http\Controllers\Admin\SmsSettingController::class, 'index'])->name('sms-settings.index');
    Route::put('sms-settings', [\App\Http\Controllers\Admin\SmsSettingController::class, 'update'])->name('sms-settings.update');
    Route::get('courses/file-library', [\App\Http\Controllers\Admin\CourseController::class, 'getFileLibrary'])->name('courses.file-library');
    Route::post('courses/upload-cropped-image', [\App\Http\Controllers\Admin\CourseController::class, 'uploadCroppedImage'])->name('courses.upload-cropped-image');
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::get('batches', [\App\Http\Controllers\Admin\BatchController::class, 'index'])->name('batches.index');
    Route::get('batches/create', [\App\Http\Controllers\Admin\BatchController::class, 'create'])->name('batches.create');
    Route::post('batches', [\App\Http\Controllers\Admin\BatchController::class, 'store'])->name('batches.store');
    Route::get('batches/{batch}', [\App\Http\Controllers\Admin\BatchController::class, 'show'])->name('batches.show');
    Route::get('batches/{batch}/edit', [\App\Http\Controllers\Admin\BatchController::class, 'edit'])->name('batches.edit');
    Route::put('batches/{batch}', [\App\Http\Controllers\Admin\BatchController::class, 'update'])->name('batches.update');
    Route::delete('batches/{batch}', [\App\Http\Controllers\Admin\BatchController::class, 'destroy'])->name('batches.destroy');

    // Orders Routes
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/admissions', [OrderController::class, 'admissions'])->name('orders.admissions');
    Route::get('orders/admissions/datatable', [OrderController::class, 'admissionsDatatable'])->name('orders.admissions.datatable');
    Route::get('orders/admissions/export/excel', [OrderController::class, 'exportAdmissionsExcel'])->name('orders.admissions.export.excel');
    Route::get('orders/admissions/export/pdf', [OrderController::class, 'exportAdmissionsPdf'])->name('orders.admissions.export.pdf');
    Route::get('orders/books', [OrderController::class, 'books'])->name('orders.books');
    Route::get('orders/books/datatable', [OrderController::class, 'booksDatatable'])->name('orders.books.datatable');
    Route::get('orders/video-lectures', [OrderController::class, 'videoLectures'])->name('orders.video-lectures');
    Route::get('orders/unsuccessful', [OrderController::class, 'unsuccessful'])->name('orders.unsuccessful');
    Route::get('orders/unsuccessful/{id}', [OrderController::class, 'unsuccessfulDetails'])->name('orders.unsuccessful.details');
    Route::get('orders/books/export/excel', [OrderController::class, 'exportBooksExcel'])->name('orders.books.export.excel');
    Route::get('orders/books/export/pdf', [OrderController::class, 'exportBooksPdf'])->name('orders.books.export.pdf');
    Route::get('orders/books/courier-slip', [OrderController::class, 'viewCourierSlip'])->name('orders.books.courier-slip');
    Route::get('orders/books/courier-slip/download', [OrderController::class, 'downloadCourierSlip'])->name('orders.books.courier-slip.download');
    Route::get('orders/books/courier-slip-excel', [OrderController::class, 'downloadCourierSlipExcel'])->name('orders.books.courier-slip-excel');
    Route::get('orders/datatable/data', [OrderController::class, 'datatable'])->name('orders.datatable');

    // Purchase SMS Routes
    Route::get('purchase-sms', [\App\Http\Controllers\Admin\PurchaseSmsController::class, 'index'])->name('purchase-sms.index');
    Route::get('purchase-sms/{id}', [\App\Http\Controllers\Admin\PurchaseSmsController::class, 'show'])->name('purchase-sms.show');
    Route::post('purchase-sms/{id}/resend', [\App\Http\Controllers\Admin\PurchaseSmsController::class, 'resend'])->name('purchase-sms.resend');
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    Route::get('orders/reports', [OrderController::class, 'reports'])->name('orders.reports');

    // Sales Reports
    Route::get('reports/course-sales', [\App\Http\Controllers\Admin\ReportController::class, 'courseSales'])->name('reports.course-sales');
    Route::get('reports/book-sales', [\App\Http\Controllers\Admin\ReportController::class, 'bookSales'])->name('reports.book-sales');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/bulk-update-shipping-status', [OrderController::class, 'bulkUpdateShippingStatus'])->name('orders.bulk-update-shipping-status');
    Route::post('orders/bulk-update-order-status', [OrderController::class, 'bulkUpdateOrderStatus'])->name('orders.bulk-update-order-status');
    Route::post('orders/{id}/upload-courier-slip', [OrderController::class, 'uploadCourierSlip'])->name('orders.upload-courier-slip');
    Route::delete('orders/{id}/delete-courier-slip', [OrderController::class, 'deleteCourierSlip'])->name('orders.delete-courier-slip');
    Route::put('orders/{id}/update-shipping-status', [OrderController::class, 'updateShippingStatus'])->name('orders.update-shipping-status');

    // Custom Admission Routes
    Route::get('custom-admission/create', [\App\Http\Controllers\Admin\CustomAdmissionController::class, 'create'])->name('custom-admission.create');
    Route::post('custom-admission', [\App\Http\Controllers\Admin\CustomAdmissionController::class, 'store'])->name('custom-admission.store');
    Route::get('custom-admission/course-details', [\App\Http\Controllers\Admin\CustomAdmissionController::class, 'getCourseDetails'])->name('custom-admission.course-details');
    Route::get('custom-admission/check-phone', [\App\Http\Controllers\Admin\CustomAdmissionController::class, 'getLastPurchaseByPhone'])->name('custom-admission.check-phone');
    Route::post('custom-admission/calculate-courier-charge', [\App\Http\Controllers\Admin\CustomAdmissionController::class, 'calculateCourierCharge'])->name('custom-admission.calculate-courier-charge');

    // Custom Book Order Routes
    Route::get('custom-book-order/create', [\App\Http\Controllers\Admin\CustomBookOrderController::class, 'create'])->name('custom-book-order.create');
    Route::post('custom-book-order', [\App\Http\Controllers\Admin\CustomBookOrderController::class, 'store'])->name('custom-book-order.store');
    Route::get('custom-book-order/handnote-details', [\App\Http\Controllers\Admin\CustomBookOrderController::class, 'getHandnoteDetails'])->name('custom-book-order.handnote-details');
    Route::get('custom-book-order/check-phone', [\App\Http\Controllers\Admin\CustomBookOrderController::class, 'getLastPurchaseByPhone'])->name('custom-book-order.check-phone');

    // Custom Video Lecture Order Routes
    Route::get('custom-video-lecture-order/create', [\App\Http\Controllers\Admin\CustomVideoLectureOrderController::class, 'create'])->name('custom-video-lecture-order.create');
    Route::post('custom-video-lecture-order', [\App\Http\Controllers\Admin\CustomVideoLectureOrderController::class, 'store'])->name('custom-video-lecture-order.store');
    Route::get('custom-video-lecture-order/lecture-details', [\App\Http\Controllers\Admin\CustomVideoLectureOrderController::class, 'getLectureDetails'])->name('custom-video-lecture-order.lecture-details');
    Route::get('custom-video-lecture-order/check-phone', [\App\Http\Controllers\Admin\CustomVideoLectureOrderController::class, 'getLastPurchaseByPhone'])->name('custom-video-lecture-order.check-phone');

    // SSLCommerz Payments Routes
    Route::get('sslcmz-payments/datatable', [\App\Http\Controllers\Admin\SslcmzPaymentController::class, 'datatable'])->name('sslcmz-payments.datatable');
    Route::get('sslcmz-payments/{id}', [\App\Http\Controllers\Admin\SslcmzPaymentController::class, 'show'])->name('sslcmz-payments.show');
    Route::get('sslcmz-payments', [\App\Http\Controllers\Admin\SslcmzPaymentController::class, 'index'])->name('sslcmz-payments.index');

    // Batch Materials Management
    Route::get('batches/{batch}/materials', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'index'])->name('batches.materials.index');
    Route::get('batches/{batch}/subjects/{subject}/materials/create', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'create'])->name('batches.materials.create');
    Route::post('batches/{batch}/subjects/{subject}/materials', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'store'])->name('batches.materials.store');
    Route::get('batches/{batch}/subjects/{subject}/materials/{material}/edit', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'edit'])->name('batches.materials.edit');
    Route::put('batches/{batch}/subjects/{subject}/materials/{material}', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'update'])->name('batches.materials.update');
    Route::delete('batches/{batch}/subjects/{subject}/materials/{material}', [\App\Http\Controllers\Admin\BatchMaterialController::class, 'destroy'])->name('batches.materials.destroy');

    // Batch Routines Management
    Route::get('batches/{batch}/routines', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'index'])->name('batches.routines.index');
    Route::get('batches/{batch}/routines/create', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'create'])->name('batches.routines.create');
    Route::post('batches/{batch}/routines', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'store'])->name('batches.routines.store');
    Route::get('batches/{batch}/routines/{routine}/edit', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'edit'])->name('batches.routines.edit');
    Route::put('batches/{batch}/routines/{routine}', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'update'])->name('batches.routines.update');
    Route::delete('batches/{batch}/routines/{routine}', [\App\Http\Controllers\Admin\ClassRoutineController::class, 'destroy'])->name('batches.routines.destroy');


    // Batch Videos Management
    Route::get('batches/{batch}/videos', [\App\Http\Controllers\Admin\BatchVideoController::class, 'index'])->name('batches.videos.index');
    Route::get('batches/{batch}/videos/create', [\App\Http\Controllers\Admin\BatchVideoController::class, 'create'])->name('batches.videos.create');
    Route::post('batches/{batch}/videos', [\App\Http\Controllers\Admin\BatchVideoController::class, 'store'])->name('batches.videos.store');
    Route::get('batches/{batch}/videos/{video}/edit', [\App\Http\Controllers\Admin\BatchVideoController::class, 'edit'])->name('batches.videos.edit');
    Route::put('batches/{batch}/videos/{video}', [\App\Http\Controllers\Admin\BatchVideoController::class, 'update'])->name('batches.videos.update');
    Route::delete('batches/{batch}/videos/{video}', [\App\Http\Controllers\Admin\BatchVideoController::class, 'destroy'])->name('batches.videos.destroy');

    // Services Routes
    Route::resource('services', ServiceController::class);
    Route::post('services/{service}/fields', [ServiceController::class, 'storeField'])->name('services.fields.store');
    Route::put('services/{service}/fields/{field}', [ServiceController::class, 'updateField'])->name('services.fields.update');
    Route::delete('services/{service}/fields/{field}', [ServiceController::class, 'destroyField'])->name('services.fields.destroy');
    Route::post('services/{service}/file-requirements', [ServiceController::class, 'storeFileRequirement'])->name('services.file-requirements.store');
    Route::put('services/{service}/file-requirements/{requirement}', [ServiceController::class, 'updateFileRequirement'])->name('services.file-requirements.update');
    Route::delete('services/{service}/file-requirements/{requirement}', [ServiceController::class, 'destroyFileRequirement'])->name('services.file-requirements.destroy');
    Route::post('services/upload-cropped-image', [ServiceController::class, 'uploadCroppedImage'])->name('services.upload-cropped-image');

    // Resource Persons Routes
    Route::resource('resource-persons', \App\Http\Controllers\Admin\ResourcePersonController::class);
    Route::post('resource-persons/upload-cropped-image', [\App\Http\Controllers\Admin\ResourcePersonController::class, 'uploadCroppedImage'])->name('resource-persons.upload-cropped-image');

    // Service Requests Routes - specific routes before resource route to avoid conflicts
    Route::get('service-requests/courier-slip', [AdminServiceRequestController::class, 'downloadCourierSlip'])->name('service-requests.courier-slip');
    Route::get('service-requests/courier-slip-excel', [AdminServiceRequestController::class, 'downloadCourierSlipExcel'])->name('service-requests.courier-slip-excel');
    Route::get('service-requests/export/excel', [AdminServiceRequestController::class, 'exportExcel'])->name('service-requests.export.excel');
    Route::get('service-requests/export/pdf', [AdminServiceRequestController::class, 'exportPdf'])->name('service-requests.export.pdf');
    Route::post('service-requests/bulk-update-courier-status', [AdminServiceRequestController::class, 'bulkUpdateCourierStatus'])->name('service-requests.bulk-update-courier-status');
    Route::post('service-requests/{serviceRequest}/update-status', [AdminServiceRequestController::class, 'updateStatus'])->name('service-requests.update-status');
    Route::resource('service-requests', AdminServiceRequestController::class)->only(['index', 'show']);

});

// Student Routes (protected by auth and active status)
Route::prefix('student')->name('student.')->middleware(['auth', 'active'])->group(function () {
    // Dashboard - accessible without active admissions (students can browse and purchase courses)
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Batch selection routes (only shown if student has multiple active batches)
    Route::get('/select-batch', [\App\Http\Controllers\Student\BatchSelectionController::class, 'index'])->name('select-batch');
    Route::post('/select-batch', [\App\Http\Controllers\Student\BatchSelectionController::class, 'select'])->name('select-batch.store');

    // Billing routes - accessible without batch selection
    Route::get('/billing', [StudentBillingController::class, 'index'])->name('billing');
    Route::get('/billing/invoice/{id}/download', [StudentBillingController::class, 'downloadInvoice'])->name('billing.invoice.download');
    Route::get('/billing/handnote/{purchaseId}', [StudentBillingController::class, 'showHandnotePurchase'])->name('billing.handnote.show');
    Route::get('/billing/handnote/{purchaseId}/view-pdf', [StudentBillingController::class, 'viewHandnotePdf'])->name('billing.handnote.view-pdf');
    Route::get('/billing/handnote/{purchaseId}/download-pdf', [StudentBillingController::class, 'downloadHandnotePdf'])->name('billing.handnote.download-pdf');
    Route::get('/billing/handnote/{purchaseId}/view', [StudentBillingController::class, 'viewHandnotePdfPage'])->name('billing.handnote.view');

    // Handnotes / video lectures — only if the student purchased that product
    Route::get('/handnotes', [\App\Http\Controllers\Student\StudentHandnoteController::class, 'index'])
        ->middleware('student.entitlement:handnotes')
        ->name('handnotes.index');
    Route::get('/video-lectures', [\App\Http\Controllers\Student\StudentVideoLectureController::class, 'index'])
        ->middleware('student.entitlement:video-lectures')
        ->name('video-lectures.index');

    // Courses — only if the student has an active course enrollment
    Route::get('/courses', [StudentCourseController::class, 'index'])
        ->middleware('student.entitlement:classes')
        ->name('courses.index');
    Route::get('/courses/{id}', [StudentCourseController::class, 'show'])
        ->middleware('student.entitlement:classes')
        ->name('courses.show');

    // Password reset routes
    Route::get('/password/reset', [\App\Http\Controllers\Student\StudentPasswordController::class, 'index'])->name('password.index');
    Route::put('/password/update', [\App\Http\Controllers\Student\StudentPasswordController::class, 'update'])->name('password.update');

    // Protected student routes (require batch selection for enrolled course content)
    Route::middleware(['student.batch', 'student.entitlement:classes'])->group(function () {
        Route::get('/upcoming-classes', [StudentUpcomingClassesController::class, 'index'])->name('upcoming-classes');
    });
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutPageController::class, 'show'])->name('about');

Route::get('/courses', [\App\Http\Controllers\CourseController::class, 'index'])->name('courses');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

// Order Check Routes
Route::get('/order-check', [OrderCheckController::class, 'index'])->name('order-check');
Route::post('/order-check/check', [OrderCheckController::class, 'check'])->name('order-check.check');

// Question Bank Routes
Route::get('/question-bank', [QuestionBankController::class, 'index'])->name('question-bank');
Route::get('/api/question-bank/category/{categoryId}/questions', [QuestionBankController::class, 'getQuestionsByCategory'])->name('question-bank.questions');
Route::get('/question-bank/questions/{question}/view', [QuestionBankController::class, 'view'])->name('question-bank.view');
Route::get('/question-bank/questions/{question}/download', [QuestionBankController::class, 'download'])->name('question-bank.download');

Route::get('/free-resources', function () {
    $freeResources = \App\Models\FreeResource::with('activeItems')
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($resource) {
            return [
                'id' => $resource->id,
                'title' => $resource->title,
                'description' => $resource->description,
                'embedId' => $resource->youtube_url,
                'duration' => $resource->duration,
                'views' => $resource->views,
                'instructor' => $resource->instructor,
                'is_downloadable' => $resource->is_downloadable ?? true,
                'thumbnail_url' => $resource->thumbnail_url,
                'items' => $resource->activeItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'item_type' => $item->item_type,
                        'title' => $item->title,
                        'description' => $item->description,
                        'file_url' => $item->file_url,
                        'youtube_url' => $item->youtube_url,
                        'resource_link' => $item->resource_link,
                        'thumbnail_url' => $item->thumbnail_url,
                    ];
                }),
            ];
        });

    return Inertia::render('FreeResources', [
        'videos' => $freeResources,
    ]);
})->name('free-resources');

Route::get('/free-resources/{freeResource}', [FreeResourceController::class, 'show'])->name('free-resources.show');
Route::get('/free-resources/{freeResource}/items/{item}/view', [FreeResourceController::class, 'viewItem'])->name('free-resources.items.view');
Route::get('/free-resources/{freeResource}/items/{item}/download', [FreeResourceController::class, 'downloadItem'])->name('free-resources.items.download');
Route::get('/free-resources/{freeResource}/items/{item}/view-pdf', [FreeResourceController::class, 'viewItemPdf'])->name('free-resources.items.view-pdf');

Route::get('/courses/{id}', [\App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');

// Handnote routes (new system)
Route::get('/handnotes', [\App\Http\Controllers\HandnoteController::class, 'index'])->name('handnotes.index');
Route::get('/handnotes/{handnote}', [\App\Http\Controllers\HandnoteController::class, 'show'])->name('handnotes.show');

// Video lecture routes
Route::get('/video-lectures', [\App\Http\Controllers\VideoLectureController::class, 'index'])->name('video-lectures.index');
Route::get('/video-lectures/{id}', [\App\Http\Controllers\VideoLectureController::class, 'show'])->name('video-lectures.show');

// Library routes
Route::get('/libraries', [FrontendLibraryController::class, 'index'])->name('libraries.index');

// Routine routes
Route::get('/routines', [\App\Http\Controllers\RoutineController::class, 'index'])->name('routines.index');

// Service routes
Route::get('/services', [ServiceRequestController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceRequestController::class, 'show'])->name('services.show');
Route::post('/services/{service}/calculate-charges', [ServiceRequestController::class, 'calculateCharges'])->name('services.calculate-charges');
Route::post('/services/{service}/request', [ServiceRequestController::class, 'store'])->name('services.request');
Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'showRequest'])->name('service-requests.show');
Route::get('/service-requests/{serviceRequest}/invoice/download', [ServiceRequestController::class, 'downloadInvoice'])->name('service-requests.invoice.download');
Route::get('/service-requests/{serviceRequest}/invoice/view', [ServiceRequestController::class, 'viewInvoice'])->name('service-requests.invoice.view');

// Payment routes
Route::post('/api/payment/initialize', [PaymentController::class, 'initialize'])->middleware('auth');
Route::match(['get', 'post'], '/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::match(['get', 'post'], '/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');
Route::match(['get', 'post'], '/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/ipn', [PaymentController::class, 'ipn'])->name('payment.ipn');
Route::post('/api/payment/initialize', [PaymentController::class, 'initialize'])->middleware(['auth', 'throttle:10,1']);
Route::match(['get', 'post'], '/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::match(['get', 'post'], '/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');
Route::match(['get', 'post'], '/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/ipn', [PaymentController::class, 'ipn'])->middleware('throttle:30,1')->name('payment.ipn');
Route::get('/payment/success-page', [PaymentController::class, 'successPage'])->name('payment.success-page');
Route::get('/payment/fail-page', [PaymentController::class, 'failPage'])->name('payment.fail-page');
Route::get('/payment/cancel-page', [PaymentController::class, 'cancelPage'])->name('payment.cancel-page');

// Public invoice download for print-only purchases (no authentication required)
Route::get('/invoice/{id}/download', [StudentBillingController::class, 'downloadInvoice'])->name('invoice.download');
Route::get('/invoice/{id}/view', [StudentBillingController::class, 'viewInvoice'])->name('invoice.view');

// Free Resources routes
Route::get('/api/free-resources', [FreeResourceController::class, 'index']);
Route::post('/api/free-resources/{freeResource}/increment-views', [FreeResourceController::class, 'incrementViews'])->name('free-resources.increment-views');
Route::get('/free-resources/{freeResource}/view-pdf', [FreeResourceController::class, 'viewPdf'])->name('free-resources.view-pdf');
Route::get('/free-resources/{freeResource}/view-pdf-blob', [FreeResourceController::class, 'viewPdfBlob'])->name('free-resources.view-pdf-blob');
Route::get('/free-resources/{freeResource}/view-full-page', [FreeResourceController::class, 'viewPdfFullPage'])->name('free-resources.view-full-page');

// Cart routes
Route::get('/api/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/api/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/api/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/api/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/api/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/api/cart/checkout', [CartController::class, 'checkout'])->middleware('auth')->name('cart.checkout');
Route::post('/api/cart/enroll-now', [CartController::class, 'enrollNow'])->middleware('auth')->name('cart.enroll-now');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');

// Checkout routes
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/api/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::post('/api/checkout/get-order-preview', [CheckoutController::class, 'getOrderPreview'])->name('checkout.get-order-preview');
Route::get('/api/divisions', [CheckoutController::class, 'getDivisionsWithDistricts'])->name('divisions.index');
Route::get('/api/divisions/{division}/districts', [CheckoutController::class, 'getDistricts'])->name('divisions.districts');
Route::get('/api/districts/{district}/upazillas', [CheckoutController::class, 'getUpazillas'])->name('districts.upazillas');
Route::get('/api/districts/{district}/thanas', [CheckoutController::class, 'getThanas'])->name('districts.thanas');

// Purchase Summary routes
Route::get('/purchase-summary', [CartController::class, 'purchaseSummary'])->middleware('auth')->name('purchase.summary');
Route::get('/api/purchase/{purchase_id}/summary', [CartController::class, 'getPurchaseSummary'])->middleware('auth')->name('purchase.summary.api');
Route::get('/api/course/{course_id}/purchase-summary', [CartController::class, 'getCoursePurchaseSummary'])->middleware('auth')->name('course.purchase-summary.api');
Route::delete('/api/purchase/{purchase_id}/cancel', [CartController::class, 'cancelPurchase'])->middleware('auth')->name('purchase.cancel');
Route::post('/api/purchase/{purchase_id}/remove-item', [CartController::class, 'removeItem'])->middleware('auth')->name('purchase.remove-item');

// Advertisement routes
Route::get('/api/advertisements/active', [AdvertisementController::class, 'getActive']);
Route::apiResource('api/advertisements', AdvertisementController::class);

// Slide routes
Route::get('/api/slides/active', [SlideController::class, 'getActive']);
Route::get('/api/slides', [SlideController::class, 'getAll']);
Route::apiResource('api/slides', SlideController::class)->except(['index']);

// Marquee routes
Route::get('/api/marquees/active', [MarqueeController::class, 'getActive']);
Route::get('/api/marquee-settings', [MarqueeSettingController::class, 'getSettings']);

// Social Links routes
Route::get('/api/social-links/active', [SocialLinkController::class, 'getActive']);

// Contacts routes
Route::get('/api/contacts/active', [ContactController::class, 'getActive']);
Route::post('/api/contact-messages', [FrontendContactController::class, 'store']);

// Site Settings routes
Route::get('/api/site-settings', [SiteSettingController::class, 'getSettings']);

// About Page routes
Route::get('/api/about-page', [AboutPageController::class, 'getSettings']);

// Pages routes
Route::get('/api/pages/footer', [PageController::class, 'getFooterPages']);

// Newsletter Subscription routes
Route::post('/api/newsletter/subscribe', [NewsletterSubscriptionController::class, 'store']);

// SEO routes for search engines
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Storage link route - must be before catch-all route (protected by auth and admin middleware)
Route::get('/add-link', function () {
    return Artisan::call('storage:link');
});

// Dynamic Pages - must be last to avoid conflicts with other routes
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('page.show');
