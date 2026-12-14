<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Solution;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MedicalPortalTest extends TestCase
{
    public function test_homepage_loads_successfully_with_diarax_brand(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('DIARAX');
        $response->assertDontSee('DIARAX Medical Systems');
        $response->assertSee('South Korea');
    }

    public function test_products_catalog_loads_and_filters(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Medical Equipment & Systems');

        // Test category filter
        $category = Category::first();
        if ($category) {
            $catResponse = $this->get('/products?category=' . $category->slug);
            $catResponse->assertStatus(200);
            $catResponse->assertSee($category->name);
        }

        // Test search filter
        $searchResponse = $this->get('/products?q=Operamed');
        $searchResponse->assertStatus(200);
    }

    public function test_product_detail_and_datasheet_pages_load(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/products/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->model_code);

        // Test printable datasheet
        $datasheetResponse = $this->get('/products/' . $product->slug . '/datasheet');
        $datasheetResponse->assertStatus(200);
        $datasheetResponse->assertSee('Official Technical Datasheet');

        // Test compare page
        $compareResponse = $this->get('/compare');
        $compareResponse->assertStatus(200);
        $compareResponse->assertSee('Side-by-Side Equipment Comparison');
    }

    public function test_turnkey_solutions_page_loads(): void
    {
        $response = $this->get('/turnkey-solutions');

        $response->assertStatus(200);
        $response->assertSee('Turnkey Hospital Equipping');

        $solution = Solution::first();
        if ($solution) {
            $detailResponse = $this->get('/turnkey-solutions/' . $solution->slug);
            $detailResponse->assertStatus(200);
            $detailResponse->assertSee($solution->title);
        }
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get('/about-dixion');

        $response->assertStatus(200);
        $response->assertSee('About DIARAX Ltd.');
        $response->assertSee('South Korea');
        $response->assertSee('ISO');
    }

    public function test_contact_and_quote_pages_load(): void
    {
        $contactResponse = $this->get('/contact');
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('Seoul');
        $contactResponse->assertSee('South Korea');

        $quoteResponse = $this->get('/request-quote');
        $quoteResponse->assertStatus(200);
        $quoteResponse->assertSee('Request Medical Equipment Quotation');
    }

    public function test_inquiry_submission_stores_in_database(): void
    {
        $payload = [
            'full_name' => 'Prof. Dr. Hans Mueller',
            'email' => 'mueller@charite.de',
            'phone' => '+49 30 45050',
            'organization' => 'Charité University Hospital',
            'country' => 'Germany',
            'inquiry_type' => 'quote',
            'subject' => 'Operating Theatre Expansion Project',
            'message' => 'We request technical specifications and budgetary quotes for 3 units of Operamed 3000.',
        ];

        $response = $this->post('/inquiries', $payload);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('inquiries', [
            'email' => 'mueller@charite.de',
            'full_name' => 'Prof. Dr. Hans Mueller',
        ]);
    }

    public function test_admin_dashboard_and_inquiries_management(): void
    {
        // Unauthenticated guest should be redirected to login
        $guestResponse = $this->get('/admin');
        $guestResponse->assertRedirect('/admin/login');

        // Login page loads successfully
        $loginResponse = $this->get('/admin/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('Management Information System');

        // Authenticated admin user access
        $admin = \App\Models\User::first() ?? \App\Models\User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Executive Dashboard');
        $response->assertSee('Purchases');
        $response->assertSee('Sales');

        $inqResponse = $this->actingAs($admin)->get('/admin/inquiries');
        $inqResponse->assertStatus(200);

        // Test status update
        $inquiry = Inquiry::first();
        if ($inquiry) {
            $updateResponse = $this->actingAs($admin)->post("/admin/inquiries/{$inquiry->id}/status", [
                'status' => 'contacted',
            ]);
            $updateResponse->assertSessionHas('success');
            $this->assertDatabaseHas('inquiries', [
                'id' => $inquiry->id,
                'status' => 'contacted',
            ]);
        }
    }

    public function test_admin_modules_accessible_to_authenticated_user(): void
    {
        $admin = \App\Models\User::first() ?? \App\Models\User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        // Banners Module
        $bannersResponse = $this->actingAs($admin)->get('/admin/banners');
        $bannersResponse->assertStatus(200);
        $bannersResponse->assertSee('Hero Banners');

        // Products Module
        $productsResponse = $this->actingAs($admin)->get('/admin/products');
        $productsResponse->assertStatus(200);
        $productsResponse->assertSee('Products Catalog');

        // Purchases Module
        $purchasesResponse = $this->actingAs($admin)->get('/admin/purchases');
        $purchasesResponse->assertStatus(200);
        $purchasesResponse->assertSee('Purchases');

        // Sales Module
        $salesResponse = $this->actingAs($admin)->get('/admin/sales');
        $salesResponse->assertStatus(200);
        $salesResponse->assertSee('Sales');

        // Test Banner Store, Update, and Delete
        $bannerCreate = $this->actingAs($admin)->post('/admin/banners', [
            'title' => 'Test Banner Slide',
            'subtitle' => 'Testing subtitle',
            'badge' => 'Test Badge',
            'image_url' => 'https://images.unsplash.com/test.jpg',
            'sort_order' => 5,
            'status' => 'active',
        ]);
        $bannerCreate->assertSessionHas('success');
        $this->assertDatabaseHas('banners', ['title' => 'Test Banner Slide']);

        $banner = \App\Models\Banner::where('title', 'Test Banner Slide')->first();
        $this->assertNotNull($banner);

        $bannerUpdate = $this->actingAs($admin)->put('/admin/banners/' . $banner->id, [
            'title' => 'Updated Banner Slide',
            'subtitle' => 'Updated subtitle',
            'badge' => 'Updated Badge',
            'image_url' => 'https://images.unsplash.com/updated.jpg',
            'sort_order' => 5,
            'status' => 'active',
        ]);
        $bannerUpdate->assertSessionHas('success');
        $this->assertDatabaseHas('banners', ['title' => 'Updated Banner Slide']);

        $bannerDelete = $this->actingAs($admin)->delete('/admin/banners/' . $banner->id);
        $bannerDelete->assertSessionHas('success');
        $this->assertDatabaseMissing('banners', ['title' => 'Updated Banner Slide']);

        // Categories Module Test
        $categoriesResponse = $this->actingAs($admin)->get('/admin/categories');
        $categoriesResponse->assertStatus(200);
        $categoriesResponse->assertSee('Medical Categories Catalog');

        $categoryStore = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Diagnostic MRI & Radiology',
            'slug' => 'diagnostic-mri-radiology',
            'sort_order' => 10,
            'short_description' => 'Advanced MRI scanners and radiological units',
            'image_url' => 'https://images.unsplash.com/photo-test-mri.jpg',
            'is_featured' => 1,
        ]);
        $categoryStore->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['slug' => 'diagnostic-mri-radiology']);

        $cat = Category::where('slug', 'diagnostic-mri-radiology')->first();
        $this->assertNotNull($cat);

        $categoryUpdate = $this->actingAs($admin)->put('/admin/categories/' . $cat->id, [
            'name' => 'Diagnostic Imaging & MRI',
            'slug' => 'diagnostic-imaging-mri',
            'sort_order' => 12,
            'short_description' => 'Updated MRI scanners and radiological units',
            'image_url' => 'https://images.unsplash.com/photo-test-mri-2.jpg',
            'is_featured' => 1,
        ]);
        $categoryUpdate->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['slug' => 'diagnostic-imaging-mri']);

        $catDelete = $this->actingAs($admin)->delete('/admin/categories/' . $cat->id);
        $catDelete->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['slug' => 'diagnostic-imaging-mri']);

        // Welcome Popup Module Test
        $popupResponse = $this->actingAs($admin)->get('/admin/popup');
        $popupResponse->assertStatus(200);
        $popupResponse->assertSee('Website Welcome Popup');

        $popupUpdate = $this->actingAs($admin)->post('/admin/popup', [
            'title' => 'DIARAX Global Medical Expo 2026',
            'badge' => 'Seoul Healthcare Summit',
            'message' => 'Meet our engineers and view live demonstrations of DIARAX medical workstations.',
            'button_text' => 'Register for Demo',
            'button_link' => '/contact',
            'image_url' => 'https://images.unsplash.com/expo.jpg',
            'is_active' => 1,
        ]);
        $popupUpdate->assertSessionHas('success');
        $this->assertDatabaseHas('welcome_popups', [
            'title' => 'DIARAX Global Medical Expo 2026',
        ]);
    }

    public function test_footer_displays_diarax_ltd_and_dynamic_categories(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('DIARAX LTD.');
        $response->assertDontSee('Quality & Compliance');
        $response->assertDontSee('alt="DIARAX Logo"', false);
        $response->assertDontSee('Privacy Policy');
        $response->assertDontSee('Terms of Service');
    }

    public function test_product_detail_page_excludes_datasheet_compare_and_clinical_apps(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/products/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee('Request Official Quotation');
        $response->assertDontSee('Print Datasheet');
        $response->assertDontSee('Compare');
        $response->assertDontSee('Clinical Applications:');
        $response->assertSee('Certified Quality');
        $response->assertSee('Clinical Approved');
        $response->assertSee('Warranty');
    }

    public function test_contact_page_shows_korea_country_placeholder(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('Send Us a Direct Message');
        $response->assertSee('placeholder="e.g. South Korea"', false);
        $response->assertDontSee('placeholder="e.g. Bangladesh"', false);
    }

    public function test_admin_can_update_product_badges_and_specifications(): void
    {
        $admin = \App\Models\User::first() ?? \App\Models\User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        $product = Product::first();
        $this->assertNotNull($product);

        $updateResponse = $this->actingAs($admin)->put('/admin/products/' . $product->id, [
            'name' => $product->name,
            'model_code' => $product->model_code,
            'category_id' => $product->category_id,
            'short_description' => $product->short_description,
            'description' => '<p>Updated technical specifications with rich description.</p>',
            'status' => 'active',
            'certified_quality' => 'ISO 13485:2026',
            'regulatory_standard' => 'Korea MFDS Class III',
            'warranty' => '36 Months Warranty',
            'features_text' => "Advanced Micro-Touch Controller\nCarbon Fibre Tabletop",
            'spec_keys' => ['Tabletop Elevation', 'Lateral Tilt'],
            'spec_values' => ['700 - 1100 mm', '±25°'],
        ]);

        $updateResponse->assertSessionHas('success');

        $freshProduct = $product->fresh();
        $this->assertEquals('ISO 13485:2026', $freshProduct->certified_quality);
        $this->assertEquals('Korea MFDS Class III', $freshProduct->regulatory_standard);
        $this->assertEquals('36 Months Warranty', $freshProduct->warranty);
        $this->assertContains('Carbon Fibre Tabletop', $freshProduct->features);
        $this->assertEquals('700 - 1100 mm', $freshProduct->specifications['Tabletop Elevation'] ?? null);

        // Verify public product page renders these dynamic fields
        $showResponse = $this->get('/products/' . $freshProduct->slug);
        $showResponse->assertStatus(200);
        $showResponse->assertSee('ISO 13485:2026');
        $showResponse->assertSee('Korea MFDS Class III');
        $showResponse->assertSee('36 Months Warranty');
        $showResponse->assertSee('Carbon Fibre Tabletop');
        $showResponse->assertSee('Tabletop Elevation');
        $showResponse->assertSee('700 - 1100 mm');
    }

    /**
     * Test subcategory admin creation, assignment to product, and header hover menu rendering.
     */
    public function test_subcategory_management_and_header_navigation(): void
    {
        $admin = User::first();
        if (!$admin) {
            $admin = User::factory()->create([
                'email' => 'admin@diarax.com',
                'password' => bcrypt('Admin@2026!'),
                'is_admin' => true,
            ]);
        }

        // 1. Create a parent category
        $parent = Category::create([
            'name' => 'Cardiovascular Systems',
            'slug' => 'cardiovascular-systems',
            'sort_order' => 50,
            'is_featured' => true,
        ]);

        // 2. Admin creates a subcategory via POST /admin/categories
        $subResponse = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Cardiac Defibrillators',
            'slug' => 'cardiac-defibrillators',
            'parent_id' => $parent->id,
            'sort_order' => 1,
            'is_featured' => 1,
        ]);
        $subResponse->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'slug' => 'cardiac-defibrillators',
            'parent_id' => $parent->id,
        ]);

        $subCat = Category::where('slug', 'cardiac-defibrillators')->first();
        $this->assertNotNull($subCat);
        $this->assertEquals($parent->id, $subCat->parent_id);

        // 3. Admin creates product with category and subcategory
        $prodResponse = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'DIARAX HeartPulse 900 Biphasic Defibrillator',
            'model_code' => 'HeartPulse 900',
            'category_id' => $parent->id,
            'subcategory_id' => $subCat->id,
            'short_description' => 'Automated external and manual biphasic cardiac defibrillator.',
            'description' => '<p>Hospital-grade biphasic 360J defibrillator with pacing.</p>',
            'status' => 'active',
        ]);
        $prodResponse->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'model_code' => 'HeartPulse 900',
            'category_id' => $parent->id,
            'subcategory_id' => $subCat->id,
        ]);

        // 4. Public home page displays category, subcategory, and product model in header mega menu
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Cardiovascular Systems');
        $homeResponse->assertSee('Cardiac Defibrillators');
        $homeResponse->assertSee('HeartPulse 900');

        // 5. Public catalog filtering by subcategory
        $filterResponse = $this->get('/products?subcategory=cardiac-defibrillators');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('HeartPulse 900');

        // Cleanup
        Product::where('model_code', 'HeartPulse 900')->delete();
        $subCat->delete();
        $parent->delete();
    }

    public function test_news_and_gallery_admin_crud_and_public_rendering(): void
    {
        $admin = User::first() ?? User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        // Admin index loads
        $adminIndex = $this->actingAs($admin)->get('/admin/news-gallery');
        $adminIndex->assertStatus(200);
        $adminIndex->assertSee('News, Exhibitions &amp; Gallery Management', false);

        // Create news item
        $storeResp = $this->actingAs($admin)->post('/admin/news-gallery', [
            'title' => 'DIARAX MedTech Gallery Showcase 2026',
            'category' => 'Gallery',
            'event_date' => '2026-12-01',
            'location' => 'Seoul Exhibition Center',
            'summary' => 'Highlights from our surgical equipment showcase.',
            'content' => 'Full gallery coverage and technical showcase details.',
            'image_url' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80',
            'is_published' => 1,
        ]);
        $storeResp->assertSessionHas('success');
        $this->assertDatabaseHas('news_articles', ['title' => 'DIARAX MedTech Gallery Showcase 2026']);

        $article = \App\Models\NewsArticle::where('title', 'DIARAX MedTech Gallery Showcase 2026')->first();
        $this->assertNotNull($article);

        // Public /news-gallery renders dynamic entry
        $publicNews = $this->get('/news-gallery');
        $publicNews->assertStatus(200);
        $publicNews->assertSee('DIARAX MedTech Gallery Showcase 2026');
        $publicNews->assertSee('Seoul Exhibition Center');

        // Public detail page loads
        $detailPage = $this->get('/news-gallery/' . $article->slug);
        $detailPage->assertStatus(200);
        $detailPage->assertSee('Full gallery coverage and technical showcase details.');

        // Update item
        $updateResp = $this->actingAs($admin)->put('/admin/news-gallery/' . $article->id, [
            'title' => 'DIARAX MedTech Gallery Updated',
            'category' => 'Exhibition',
            'event_date' => '2026-12-05',
            'location' => 'Busan Hall',
            'summary' => 'Updated highlights.',
            'content' => 'Updated gallery details.',
            'is_published' => 1,
        ]);
        $updateResp->assertSessionHas('success');
        $this->assertDatabaseHas('news_articles', ['title' => 'DIARAX MedTech Gallery Updated']);

        // Delete item
        $deleteResp = $this->actingAs($admin)->delete('/admin/news-gallery/' . $article->id);
        $deleteResp->assertSessionHas('success');
        $this->assertDatabaseMissing('news_articles', ['id' => $article->id]);
    }

    public function test_branding_cleanup_and_image_containment_checks(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $datasheet = $this->get('/products/' . $product->slug . '/datasheet');
        $datasheet->assertStatus(200);
        $datasheet->assertDontSee('South Korean Medical Precision Systems');
        $datasheet->assertDontSee('South Korea Precision Medical Systems');

        $show = $this->get('/products/' . $product->slug);
        $show->assertStatus(200);
        $show->assertSee('id="main-image"', false);
        $show->assertSee('object-contain', false);

        $about = $this->get('/about');
        $about->assertStatus(200);
        $about->assertDontSee('SOUTH KOREA MEDICAL ENGINEERING');
        $about->assertDontSee('About DIARAX Ltd. • South Korea');
    }

    public function test_downloads_grouping_and_admin_category_hierarchy_order(): void
    {
        $downloads = $this->get('/downloads');
        $downloads->assertStatus(200);
        $downloads->assertSee('Official Equipment Technical Datasheets');

        $admin = User::first() ?? User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        // Create two parent categories and subcategories to verify contiguous grouping
        $parentA = Category::create([
            'name' => 'Alpha Division',
            'slug' => 'alpha-division-' . time(),
            'sort_order' => 1,
            'is_featured' => true,
        ]);
        $parentB = Category::create([
            'name' => 'Beta Division',
            'slug' => 'beta-division-' . time(),
            'sort_order' => 2,
            'is_featured' => true,
        ]);
        $subA = Category::create([
            'name' => 'Alpha Sub One',
            'slug' => 'alpha-sub-one-' . time(),
            'parent_id' => $parentA->id,
            'sort_order' => 99,
            'is_featured' => true,
        ]);

        $catResp = $this->actingAs($admin)->get('/admin/categories');
        $catResp->assertStatus(200);
        $content = $catResp->getContent();

        $posParentA = strpos($content, 'Alpha Division');
        $posSubA = strpos($content, 'Alpha Sub One');
        $posParentB = strpos($content, 'Beta Division');

        $this->assertNotFalse($posParentA);
        $this->assertNotFalse($posSubA);
        $this->assertNotFalse($posParentB);
        $this->assertTrue($posParentA < $posSubA && $posSubA < $posParentB);

        // Cleanup
        $subA->delete();
        $parentB->delete();
        $parentA->delete();
    }

    public function test_admin_products_serial_category_ordering_and_image_replacement(): void
    {
        $admin = User::first() ?? User::create([
            'name' => 'Test Admin',
            'email' => 'testadmin@diarax.com',
            'password' => bcrypt('password'),
        ]);

        // Admin products index renders SL column
        $indexResp = $this->actingAs($admin)->get('/admin/products');
        $indexResp->assertStatus(200);
        $indexResp->assertSee('SL');

        // Product edit image upload replacement test
        $product = Product::first();
        $this->assertNotNull($product);
        $originalImage = $product->image;

        $fakeImage = UploadedFile::fake()->image('replacement-device.jpg', 600, 400);
        $updateResp = $this->actingAs($admin)->put('/admin/products/' . $product->id, [
            'name' => $product->name,
            'model_code' => $product->model_code,
            'category_id' => $product->category_id,
            'short_description' => $product->short_description,
            'description' => $product->description ?: '<p>Technical specifications.</p>',
            'status' => 'active',
            'image_file' => $fakeImage,
        ]);

        $updateResp->assertSessionHas('success');
        $fresh = $product->fresh();
        $this->assertStringStartsWith('/uploads/products/', $fresh->image);

        // Clean up uploaded fake file and restore original image
        $uploadedPath = public_path(ltrim($fresh->image, '/'));
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }

        // Also verify base64 image upload fallback (bypasses PHP upload_tmp_dir)
        $tinyPngBase64 = 'data:image/png;base64,' . base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
        $base64Resp = $this->actingAs($admin)->put('/admin/products/' . $product->id, [
            'name' => $product->name,
            'model_code' => $product->model_code,
            'category_id' => $product->category_id,
            'short_description' => $product->short_description,
            'description' => $product->description ?: '<p>Technical specifications.</p>',
            'status' => 'active',
            'image_base64' => $tinyPngBase64,
        ]);
        $base64Resp->assertSessionHas('success');
        $freshBase64 = $product->fresh();
        $this->assertStringStartsWith('/uploads/products/', $freshBase64->image);
        $this->assertStringEndsWith('.png', $freshBase64->image);

        $base64Path = public_path(ltrim($freshBase64->image, '/'));
        if (file_exists($base64Path)) {
            @unlink($base64Path);
        }

        $freshBase64->update(['image' => $originalImage]);
    }

    public function test_erp_trade_system_end_to_end(): void
    {
        $admin = User::first() ?? User::factory()->create();

        // Ensure clean state for repeatable runs
        \App\Models\FieldInquiry::where('hospital_name', 'Test Clinic Barishal')->delete();
        \App\Models\Sale::whereIn('invoice_no', ['INV-TST-0001', 'INV-TST-0002'])->delete();
        \App\Models\Purchase::where('supplier_bill_no', 'BILL-TST-01')->delete();
        \App\Models\ErpProduct::where('product_code', 'PRD-TST-001')->each(function ($p) {
            if ($p->image) {
                @unlink(public_path(ltrim($p->image, '/')));
            }
            $p->delete();
        });
        \App\Models\Supplier::where('supplier_id', 'SUP-TST-001')->delete();
        \App\Models\Customer::where('customer_id', 'CUST-TST-001')->delete();
        \App\Models\AreaAgent::whereIn('code', ['MKT-TST-01', 'RFFM-TST-01', 'RFFT-TST-01'])->delete();

        // 1. Area Agents (Percentage & Fixed Commission)
        $this->actingAs($admin)->post(route('admin.area-agents.store'), [
            'type' => 'mkt',
            'code' => 'MKT-TST-01',
            'name' => 'Test MKT Agent',
            'designation' => 'Area MKT',
            'contact_number' => '01700000001',
            'commission_type' => 'percentage',
            'commission_value' => 5,
        ])->assertSessionHas('success');

        $this->actingAs($admin)->post(route('admin.area-agents.store'), [
            'type' => 'rffm',
            'code' => 'RFFM-TST-01',
            'name' => 'Test RFFM Manager',
            'designation' => 'Area RFFM',
            'contact_number' => '01700000002',
            'commission_type' => 'fixed',
            'commission_value' => 2500,
        ])->assertSessionHas('success');

        $this->actingAs($admin)->post(route('admin.area-agents.store'), [
            'type' => 'rfft',
            'code' => 'RFFT-TST-01',
            'name' => 'Test RFFT Tech',
            'designation' => 'Area RFFT',
            'contact_number' => '01700000003',
            'commission_type' => 'percentage',
            'commission_value' => 2,
        ])->assertSessionHas('success');

        $mkt = \App\Models\AreaAgent::where('code', 'MKT-TST-01')->firstOrFail();
        $rffm = \App\Models\AreaAgent::where('code', 'RFFM-TST-01')->firstOrFail();
        $rfft = \App\Models\AreaAgent::where('code', 'RFFT-TST-01')->firstOrFail();

        // 2. Customer with AREA MKT/RFFM/RFFT referrals
        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'customer_id' => 'CUST-TST-001',
            'customer_name' => 'Test Diagnostic Hospital',
            'customer_address' => 'Dhaka',
            'contact_person' => 'Dr. Test',
            'contact_number' => '01800000001',
            'area_mkt_id' => $mkt->id,
            'area_rffm_id' => $rffm->id,
            'area_rfft_id' => $rfft->id,
        ])->assertSessionHas('success');

        $customer = \App\Models\Customer::where('customer_id', 'CUST-TST-001')->firstOrFail();
        $this->assertEquals('MKT-TST-01', $customer->area_mkt_code);
        $this->assertEquals('RFFM-TST-01', $customer->area_rffm_code);
        $this->assertEquals('RFFT-TST-01', $customer->area_rfft_code);

        // 3. Supplier & ERP Product with base64 image
        $this->actingAs($admin)->post(route('admin.suppliers.store'), [
            'supplier_id' => 'SUP-TST-001',
            'supplier_name' => 'Test Med Supplier',
            'supplier_address' => 'Dhaka',
            'contact_person' => 'Mr. Sup',
            'contact_number' => '01900000001',
        ])->assertSessionHas('success');

        $supplier = \App\Models\Supplier::where('supplier_id', 'SUP-TST-001')->firstOrFail();
        $tinyPng = 'data:image/png;base64,' . base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        $this->actingAs($admin)->post(route('admin.erp-products.store'), [
            'product_type' => 'machine',
            'product_code' => 'PRD-TST-001',
            'product_name' => 'Test Hematology Analyzer',
            'quantity' => 3,
            'unit' => 'Pcs',
            'brand_name' => 'DIARAX',
            'model_name' => 'TST-500',
            'origin_name' => 'South Korea',
            'supplier_id' => $supplier->id,
            'image_base64' => $tinyPng,
        ])->assertSessionHas('success');

        $erpProduct = \App\Models\ErpProduct::where('product_code', 'PRD-TST-001')->firstOrFail();
        $this->assertStringStartsWith('/uploads/erp-products/', (string) $erpProduct->image);

        // 4. Purchase
        $this->actingAs($admin)->post(route('admin.purchases.store'), [
            'erp_product_id' => $erpProduct->id,
            'product_type' => 'machine',
            'product_code' => $erpProduct->product_code,
            'product_name' => $erpProduct->product_name,
            'quantity' => 2,
            'unit' => 'Pcs',
            'warranty' => '1 Year',
            'brand_name' => 'DIARAX',
            'model_name' => 'TST-500',
            'origin_name' => 'South Korea',
            'supplier_id' => $supplier->id,
            'supplier_bill_no' => 'BILL-TST-01',
            'purchase_price' => 200000,
            'purchase_date' => now()->toDateString(),
            'payment_mode' => 'cash',
            'paid_amount' => 150000,
        ])->assertSessionHas('success');

        // 5. Sale with Referral Default Commission
        $this->actingAs($admin)->post(route('admin.sales.store'), [
            'invoice_no' => 'INV-TST-0001',
            'customer_id' => $customer->id,
            'customer_name' => $customer->customer_name,
            'erp_product_id' => $erpProduct->id,
            'product_type' => 'machine',
            'product_code' => $erpProduct->product_code,
            'product_name' => $erpProduct->product_name,
            'serial_no' => 'SN-TST-01',
            'quantity' => 1,
            'unit' => 'Pcs',
            'brand_name' => 'DIARAX',
            'model_name' => 'TST-500',
            'origin_name' => 'South Korea',
            'unit_price' => 100000,
            'discount' => 0,
            'sale_date' => now()->toDateString(),
            'warranty_start_date' => now()->toDateString(),
            'warranty_end_date' => now()->addYear()->toDateString(),
            'warranty' => '1 Year',
            'payment_mode' => 'cash',
            'paid_amount' => 80000,
            'commission_mode' => 'referral_default',
        ])->assertSessionHas('success');

        $sale1 = \App\Models\Sale::where('invoice_no', 'INV-TST-0001')->firstOrFail();
        $this->assertEquals(5000.00, (float) $sale1->mkt_commission_amount); // 5% of 100k
        $this->assertEquals(2500.00, (float) $sale1->rffm_commission_amount); // fixed 2500
        $this->assertEquals(2000.00, (float) $sale1->rfft_commission_amount); // 2% of 100k

        // 6. Sale with Product-Wise Custom Commission
        $this->actingAs($admin)->post(route('admin.sales.store'), [
            'invoice_no' => 'INV-TST-0002',
            'customer_id' => $customer->id,
            'customer_name' => $customer->customer_name,
            'erp_product_id' => $erpProduct->id,
            'product_type' => 'machine',
            'product_code' => $erpProduct->product_code,
            'product_name' => $erpProduct->product_name,
            'quantity' => 1,
            'unit' => 'Pcs',
            'unit_price' => 100000,
            'discount' => 0,
            'sale_date' => now()->toDateString(),
            'payment_mode' => 'due',
            'paid_amount' => 0,
            'commission_mode' => 'product_wise',
            'mkt_commission_type' => 'fixed',
            'mkt_commission_value' => 1200,
            'rffm_commission_type' => 'percentage',
            'rffm_commission_value' => 10,
            'rfft_commission_type' => 'fixed',
            'rfft_commission_value' => 800,
        ])->assertSessionHas('success');

        $sale2 = \App\Models\Sale::where('invoice_no', 'INV-TST-0002')->firstOrFail();
        $this->assertEquals(1200.00, (float) $sale2->mkt_commission_amount);
        $this->assertEquals(10000.00, (float) $sale2->rffm_commission_amount);
        $this->assertEquals(800.00, (float) $sale2->rfft_commission_amount);

        // 7. Printable Invoice, Warranty, Search, Reports, and Field Inquiry
        $this->actingAs($admin)->get(route('admin.sales.invoice', $sale1->id))
            ->assertOk()
            ->assertSee('INV-TST-0001')
            ->assertSee('MKT-TST-01');

        $this->actingAs($admin)->get(route('admin.sales.warranty', $sale1->id))
            ->assertOk()
            ->assertSee('Warranty Certificate')
            ->assertSee('Test Hematology Analyzer');

        $this->actingAs($admin)->get(route('admin.erp.search', ['search_by' => 'invoice_no', 'q' => 'INV-TST-0001']))
            ->assertOk()
            ->assertSee('INV-TST-0001');

        $this->actingAs($admin)->get(route('admin.reports.index', ['report_type' => 'sales']))
            ->assertOk()
            ->assertSee('INV-TST-0001');

        $this->actingAs($admin)->get(route('admin.reports.index', ['report_type' => 'field_inquiry_report', 'print' => 1]))
            ->assertOk()
            ->assertSee('FIELD INQUIRY REPORT');

        $this->actingAs($admin)->post(route('admin.field-inquiries.store'), [
            'hospital_name' => 'Test Clinic Barishal',
            'district' => 'Barishal',
            'brand' => 'DIARAX',
            'model' => 'TST-500',
            'quantity' => 1,
        ])->assertSessionHas('success');

        // Clean up test records and uploaded test image
        if ($erpProduct->image) {
            @unlink(public_path(ltrim($erpProduct->image, '/')));
        }
        \App\Models\FieldInquiry::where('hospital_name', 'Test Clinic Barishal')->delete();
        $sale1->delete();
        $sale2->delete();
        \App\Models\Purchase::where('supplier_bill_no', 'BILL-TST-01')->delete();
        $erpProduct->delete();
        $supplier->delete();
        $customer->delete();
        $mkt->delete();
        $rffm->delete();
        $rfft->delete();
    }

    public function test_inquiries_edit_delete_pagination_and_base64_banner_upload(): void
    {
        $admin = User::first() ?? User::factory()->create();

        $inquiry = \App\Models\Inquiry::create([
            'full_name' => 'Dr. Inquiry Test',
            'email' => 'inqtest@example.com',
            'phone' => '01700009999',
            'organization' => 'Test Medical Center',
            'country' => 'Bangladesh',
            'inquiry_type' => 'quote',
            'subject' => 'Quote Test',
            'message' => 'Testing edit and delete',
            'status' => 'new',
        ]);

        $this->actingAs($admin)->get(route('admin.inquiries', ['search' => 'inqtest@example.com', 'per_page' => 10]))
            ->assertOk()
            ->assertSee('Dr. Inquiry Test');

        $this->actingAs($admin)->put(route('admin.inquiries.update', $inquiry->id), [
            'full_name' => 'Dr. Inquiry Updated',
            'email' => 'inqtest@example.com',
            'phone' => '01700009999',
            'organization' => 'Updated Hospital',
            'country' => 'South Korea',
            'inquiry_type' => 'support',
            'subject' => 'Updated Subject',
            'message' => 'Updated message body',
            'status' => 'contacted',
        ])->assertSessionHas('success');

        $this->assertEquals('Dr. Inquiry Updated', $inquiry->fresh()->full_name);
        $this->assertEquals('contacted', $inquiry->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.inquiries.destroy', $inquiry->id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);

        // Verify base64 banner upload works without image_file validation error
        $tinyPng = 'data:image/png;base64,' . base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
        $this->actingAs($admin)->post(route('admin.banners.store'), [
            'title' => 'Base64 Banner Test',
            'subtitle' => 'Testing live upload fix',
            'status' => 'draft',
            'image_base64' => $tinyPng,
        ])->assertSessionHas('success');

        $banner = \App\Models\Banner::where('title', 'Base64 Banner Test')->firstOrFail();
        $this->assertStringStartsWith('/uploads/banners/', (string) $banner->image);
        @unlink(public_path(ltrim($banner->image, '/')));
        $banner->delete();
    }

    public function test_admin_mis_login_logo_isolation_and_invoice_pad_settings(): void
    {
        // Admin login uses Biomedical Trade logo + Management Information System
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Management Information System')
            ->assertSee('biomedical-trade-logo.png');

        // Frontend home MUST NOT contain Biomedical Trade admin logo
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('biomedical-trade-logo.png');

        $admin = User::first() ?? User::factory()->create();

        // Invoice & Pad Settings page and update
        $this->actingAs($admin)->get(route('admin.erp.settings'))
            ->assertOk()
            ->assertSee('Invoice, Warranty');

        $this->actingAs($admin)->post(route('admin.erp.settings.update'), [
            'company_name' => 'Biomedical Trade',
            'company_tagline' => 'Surgical, Medical & Laboratory Equipments Sales & Repair',
            'vat_note' => 'Excluding Vat & Tax',
            'partner_labels' => ['DIARAX', 'MINDRAY'],
            'partner_images' => ['/images/logo.png', ''],
        ])->assertSessionHas('success');
    }

    public function test_field_inquiry_multi_category_nested_prices_and_grouped_report(): void
    {
        $admin = User::first() ?? User::factory()->create();

        \App\Models\FieldInquiry::where('hospital_name', 'Grouped Test Clinic')->delete();

        $this->actingAs($admin)->get(route('admin.field-inquiries.create'))
            ->assertOk()
            ->assertSee('Hematology')
            ->assertSee('POCT')
            ->assertSee('Autoclave')
            ->assertSee('Diluent')
            ->assertSee('TSH');

        $this->actingAs($admin)->post(route('admin.field-inquiries.store'), [
            'hospital_name' => 'Grouped Test Clinic',
            'address' => 'Band Road, Bakergonj',
            'upazila' => 'Bakergonj',
            'district' => 'Barisal',
            'division' => 'Barisal',
            'manager_name' => 'Md. Rasel',
            'manager_phone' => '01911113162',
            'items' => [
                [
                    'category' => 'Hematology',
                    'quantity' => 1,
                    'tech_name' => 'Razu',
                    'tech_phone' => '01911113162',
                    'new_demand' => 'Reagent & Machine',
                    'price_items' => [
                        ['label' => 'Machine', 'value' => '75 Per Test'],
                        ['label' => 'Diluent', 'value' => '8000/-'],
                    ],
                ],
                [
                    'category' => 'POCT',
                    'quantity' => 1,
                    'new_demand' => 'Reagent',
                    'price_items' => [
                        ['label' => 'Machine', 'value' => 'Free'],
                        ['label' => 'TSH', 'value' => '170/-'],
                    ],
                ],
            ],
        ])->assertSessionHas('success');

        $rows = \App\Models\FieldInquiry::where('hospital_name', 'Grouped Test Clinic')->get();
        $this->assertCount(2, $rows);
        $this->assertEquals($rows[0]->inquiry_group_id, $rows[1]->inquiry_group_id);
        $groupKey = $rows[0]->inquiry_group_id;

        // Compact index list on /admin/reports
        $this->actingAs($admin)->get(route('admin.reports.index', [
            'inquiry_filter' => 'new_demand_all',
            'q' => 'Bakergonj',
        ]))->assertOk()
            ->assertSee('Grouped Test Clinic')
            ->assertSee('2 Categories')
            ->assertSee('View')
            ->assertSee('Edit')
            ->assertSee('Print')
            ->assertSee('Delete');

        // Direct /admin/reports defaults to Field Inquiry Report
        $this->actingAs($admin)->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('FIELD INQUIRY REPORT')
            ->assertSee('Grouped Test Clinic');

        // Search by New Demand
        $this->actingAs($admin)->get(route('admin.reports.index', [
            'inquiry_filter' => 'new_demand',
            'q' => 'Reagent',
        ]))->assertOk()
            ->assertSee('Grouped Test Clinic');

        // View page shows full breakdown
        $this->actingAs($admin)->get(route('admin.field-inquiries.show', $groupKey))
            ->assertOk()
            ->assertSee('75 Per Test')
            ->assertSee('Diluent')
            ->assertSee('TSH');

        $this->actingAs($admin)->get(route('admin.field-inquiries.print', $groupKey))
            ->assertOk()
            ->assertSee('Grouped Test Clinic')
            ->assertSee('75 Per Test');

        $this->actingAs($admin)->get(route('admin.field-inquiries.edit-group', $groupKey))
            ->assertOk()
            ->assertSee('75 Per Test');

        $this->actingAs($admin)->put(route('admin.field-inquiries.update-group', $groupKey), [
            'hospital_name' => 'Grouped Test Clinic',
            'items' => [
                [
                    'category' => 'Hematology',
                    'quantity' => 2,
                    'price_items' => [
                        ['label' => 'Machine', 'value' => '70 Per Test'],
                    ],
                ],
            ],
        ])->assertSessionHas('success');

        $updated = \App\Models\FieldInquiry::where('hospital_name', 'Grouped Test Clinic')->firstOrFail();
        $this->assertEquals('70 Per Test', $updated->price_items[0]['value']);

        $this->actingAs($admin)->delete(route('admin.field-inquiries.destroy-group', $groupKey))
            ->assertSessionHas('success');

        $this->assertEquals(0, \App\Models\FieldInquiry::where('hospital_name', 'Grouped Test Clinic')->count());
    }
}
