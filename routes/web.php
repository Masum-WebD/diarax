<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ErpController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/compare', [ProductController::class, 'compare'])->name('products.compare');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{slug}/datasheet', [ProductController::class, 'datasheet'])->name('products.datasheet');

Route::get('/turnkey-solutions', [HomeController::class, 'solutions'])->name('solutions.index');
Route::get('/turnkey-solutions/{slug}', [HomeController::class, 'solutionDetail'])->name('solutions.show');

Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/about-us', [HomeController::class, 'about'])->name('about.us');
Route::get('/about-dixion', [HomeController::class, 'about'])->name('about.legacy');
Route::get('/service-support', [HomeController::class, 'serviceSupport'])->name('service.support');
Route::get('/downloads', [HomeController::class, 'downloads'])->name('downloads');
Route::get('/news-events', [HomeController::class, 'news'])->name('news');
Route::get('/news-gallery', [HomeController::class, 'news'])->name('news.gallery');
Route::get('/news-gallery/{slug}', [HomeController::class, 'newsDetail'])->name('news.show');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact.us');
Route::get('/request-quote', [HomeController::class, 'quote'])->name('quote');

// Form Submissions
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

// Admin Authentication
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Portal
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'index']);

    // 1. Banners Module
    Route::get('/banners', [AdminController::class, 'banners'])->name('banners.index');
    Route::post('/banners', [AdminController::class, 'storeBanner'])->name('banners.store');
    Route::put('/banners/{id}', [AdminController::class, 'updateBanner'])->name('banners.update');
    Route::delete('/banners/{id}', [AdminController::class, 'destroyBanner'])->name('banners.destroy');

    // 2. Categories Module
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // 3. Products Module
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // 4. Welcome Popup Module
    Route::get('/popup', [AdminController::class, 'popup'])->name('popup.index');
    Route::post('/popup', [AdminController::class, 'updatePopup'])->name('popup.update');

    // 5. News & Gallery Module
    Route::get('/news-gallery', [AdminController::class, 'newsGallery'])->name('news.index');
    Route::post('/news-gallery', [AdminController::class, 'storeNewsArticle'])->name('news.store');
    Route::put('/news-gallery/{id}', [AdminController::class, 'updateNewsArticle'])->name('news.update');
    Route::delete('/news-gallery/{id}', [AdminController::class, 'destroyNewsArticle'])->name('news.destroy');

    // 5. Purchases Module (ERP)
    Route::get('/purchases', [ErpController::class, 'purchases'])->name('purchases.index');
    Route::post('/purchases', [ErpController::class, 'storePurchase'])->name('purchases.store');
    Route::put('/purchases/{id}', [ErpController::class, 'updatePurchase'])->name('purchases.update');
    Route::delete('/purchases/{id}', [ErpController::class, 'destroyPurchase'])->name('purchases.destroy');

    // 6. Sales Module (ERP + Invoice + Warranty + Commission)
    Route::get('/sales', [ErpController::class, 'sales'])->name('sales.index');
    Route::post('/sales', [ErpController::class, 'storeSale'])->name('sales.store');
    Route::put('/sales/{id}', [ErpController::class, 'updateSale'])->name('sales.update');
    Route::delete('/sales/{id}', [ErpController::class, 'destroySale'])->name('sales.destroy');
    Route::get('/sales/{id}/invoice', [ErpController::class, 'saleInvoice'])->name('sales.invoice');
    Route::get('/sales/{id}/warranty', [ErpController::class, 'saleWarranty'])->name('sales.warranty');

    // 7. ERP Master Data: Customers, Area MKT/RFFM/RFFT, Suppliers, ERP Products
    Route::get('/customers', [ErpController::class, 'customers'])->name('customers.index');
    Route::post('/customers', [ErpController::class, 'storeCustomer'])->name('customers.store');
    Route::put('/customers/{id}', [ErpController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/{id}', [ErpController::class, 'destroyCustomer'])->name('customers.destroy');

    Route::get('/area-agents/{type?}', [ErpController::class, 'areaAgents'])->name('area-agents.index');
    Route::post('/area-agents', [ErpController::class, 'storeAreaAgent'])->name('area-agents.store');
    Route::put('/area-agents/{id}', [ErpController::class, 'updateAreaAgent'])->name('area-agents.update');
    Route::delete('/area-agents/{id}', [ErpController::class, 'destroyAreaAgent'])->name('area-agents.destroy');

    Route::get('/suppliers', [ErpController::class, 'suppliers'])->name('suppliers.index');
    Route::post('/suppliers', [ErpController::class, 'storeSupplier'])->name('suppliers.store');
    Route::put('/suppliers/{id}', [ErpController::class, 'updateSupplier'])->name('suppliers.update');
    Route::delete('/suppliers/{id}', [ErpController::class, 'destroySupplier'])->name('suppliers.destroy');

    Route::get('/erp-products', [ErpController::class, 'erpProducts'])->name('erp-products.index');
    Route::post('/erp-products', [ErpController::class, 'storeErpProduct'])->name('erp-products.store');
    Route::put('/erp-products/{id}', [ErpController::class, 'updateErpProduct'])->name('erp-products.update');
    Route::delete('/erp-products/{id}', [ErpController::class, 'destroyErpProduct'])->name('erp-products.destroy');

    // 8. Global Search & Reports + Field Inquiry
    Route::get('/erp-search', [ErpController::class, 'search'])->name('erp.search');
    Route::get('/reports', [ErpController::class, 'reports'])->name('reports.index');
    Route::get('/erp-settings', [ErpController::class, 'invoiceSettings'])->name('erp.settings');
    Route::post('/erp-settings', [ErpController::class, 'updateInvoiceSettings'])->name('erp.settings.update');
    Route::get('/field-inquiries/create', [ErpController::class, 'createFieldInquiry'])->name('field-inquiries.create');
    Route::get('/field-inquiries/suggestions', [ErpController::class, 'fieldInquirySuggestions'])->name('field-inquiries.suggestions');
    Route::get('/field-inquiries/view/{group}', [ErpController::class, 'showFieldInquiryGroup'])->name('field-inquiries.show');
    Route::get('/field-inquiries/group/{group}/edit', [ErpController::class, 'editFieldInquiryGroup'])->name('field-inquiries.edit-group');
    Route::put('/field-inquiries/group/{group}', [ErpController::class, 'updateFieldInquiryGroup'])->name('field-inquiries.update-group');
    Route::delete('/field-inquiries/group/{group}', [ErpController::class, 'destroyFieldInquiryGroup'])->name('field-inquiries.destroy-group');
    Route::get('/field-inquiries/print/{group}', [ErpController::class, 'printFieldInquiryGroup'])->name('field-inquiries.print');
    Route::post('/field-inquiries', [ErpController::class, 'storeFieldInquiry'])->name('field-inquiries.store');
    Route::get('/field-inquiries/{id}/edit', [ErpController::class, 'editFieldInquiry'])->name('field-inquiries.edit');
    Route::put('/field-inquiries/{id}', [ErpController::class, 'updateFieldInquiry'])->name('field-inquiries.update');
    Route::delete('/field-inquiries/{id}', [ErpController::class, 'destroyFieldInquiry'])->name('field-inquiries.destroy');

    // Inquiries & Quotes
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
    Route::post('/inquiries/{id}/status', [AdminController::class, 'updateStatus'])->name('inquiries.status');
    Route::put('/inquiries/{id}', [AdminController::class, 'updateInquiry'])->name('inquiries.update');
    Route::delete('/inquiries/{id}', [AdminController::class, 'destroyInquiry'])->name('inquiries.destroy');
});
