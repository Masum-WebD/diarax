<?php

namespace App\Http\Controllers;

use App\Models\AreaAgent;
use App\Models\Customer;
use App\Models\ErpInvoiceSetting;
use App\Models\ErpProduct;
use App\Models\FieldInquiry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ErpController extends Controller
{
    /**
     * Handle image upload via file, base64 canvas payload, or external URL.
     */
    protected function handleErpImageUpload(Request $request, string $folder, ?string $currentImage = null): ?string
    {
        if ($request->filled('image_base64')) {
            $dataUrl = (string) $request->input('image_base64');
            if (preg_match('/^data:image\/(png|jpeg|jpg|webp|gif|svg\+xml);base64,(.+)$/i', $dataUrl, $matches)) {
                $ext = strtolower($matches[1]);
                if ($ext === 'jpeg') {
                    $ext = 'jpg';
                } elseif ($ext === 'svg+xml') {
                    $ext = 'svg';
                }
                $binary = base64_decode($matches[2], true);
                if ($binary !== false) {
                    $filename = time() . '_' . Str::random(8) . '.' . $ext;
                    $destination = $this->resolveUploadsRoot() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
                    if (!file_exists($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    file_put_contents($destination . DIRECTORY_SEPARATOR . $filename, $binary);
                    return '/uploads/' . $folder . '/' . $filename;
                }
            }
        }

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . Str::random(8) . '.' . $ext;
            $destination = $this->resolveUploadsRoot() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            return '/uploads/' . $folder . '/' . $filename;
        }

        if ($request->filled('image_url')) {
            return trim((string) $request->input('image_url'));
        }

        return $currentImage;
    }

    /**
     * Resolve writable public root (supports cPanel split public_html).
     */
    protected function resolveUploadsRoot(): string
    {
        $targetRoot = public_path();
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        if ($docRoot !== '' && is_dir($docRoot) && file_exists($docRoot . DIRECTORY_SEPARATOR . 'index.php')) {
            $realDoc = realpath($docRoot);
            $realPub = realpath($targetRoot);
            if ($realDoc !== false && $realDoc !== $realPub && is_writable($docRoot)) {
                return rtrim($docRoot, '/\\');
            }
        }

        return $targetRoot;
    }

    /**
     * Calculate commission amount from type and value.
     */
    protected function computeCommission(string $type, float $value, float $totalAmount): float
    {
        if ($type === 'fixed') {
            return round($value, 2);
        }

        return round(($totalAmount * $value) / 100, 2);
    }

    // =========================================================================
    // 1. CUSTOMERS CRUD
    // =========================================================================

    public function customers(Request $request): View
    {
        $query = Customer::with(['areaMkt', 'areaRffm', 'areaRfft'])->orderBy('id', 'desc');

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('customer_id', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('contact_person', 'like', "%{$s}%")
                    ->orWhere('contact_number', 'like', "%{$s}%")
                    ->orWhere('area_mkt_code', 'like', "%{$s}%")
                    ->orWhere('area_rffm_code', 'like', "%{$s}%")
                    ->orWhere('area_rfft_code', 'like', "%{$s}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();
        $mktAgents = AreaAgent::where('type', 'mkt')->orderBy('name')->get();
        $rffmAgents = AreaAgent::where('type', 'rffm')->orderBy('name')->get();
        $rfftAgents = AreaAgent::where('type', 'rfft')->orderBy('name')->get();

        return view('admin.erp.customers', compact('customers', 'mktAgents', 'rffmAgents', 'rfftAgents'));
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|max:100|unique:customers,customer_id',
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'area_mkt_id' => 'nullable|exists:area_agents,id',
            'area_rffm_id' => 'nullable|exists:area_agents,id',
            'area_rfft_id' => 'nullable|exists:area_agents,id',
        ]);

        $validated['area_mkt_code'] = !empty($validated['area_mkt_id']) ? AreaAgent::find($validated['area_mkt_id'])?->code : null;
        $validated['area_rffm_code'] = !empty($validated['area_rffm_id']) ? AreaAgent::find($validated['area_rffm_id'])?->code : null;
        $validated['area_rfft_code'] = !empty($validated['area_rfft_id']) ? AreaAgent::find($validated['area_rfft_id'])?->code : null;

        Customer::create($validated);

        return redirect()->route('admin.customers.index')->with('success', "Customer '{$validated['customer_name']}' added successfully.");
    }

    public function updateCustomer(Request $request, int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|string|max:100|unique:customers,customer_id,' . $id,
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'area_mkt_id' => 'nullable|exists:area_agents,id',
            'area_rffm_id' => 'nullable|exists:area_agents,id',
            'area_rfft_id' => 'nullable|exists:area_agents,id',
        ]);

        $validated['area_mkt_code'] = !empty($validated['area_mkt_id']) ? AreaAgent::find($validated['area_mkt_id'])?->code : null;
        $validated['area_rffm_code'] = !empty($validated['area_rffm_id']) ? AreaAgent::find($validated['area_rffm_id'])?->code : null;
        $validated['area_rfft_code'] = !empty($validated['area_rfft_id']) ? AreaAgent::find($validated['area_rfft_id'])?->code : null;

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', "Customer '{$customer->customer_name}' updated successfully.");
    }

    public function destroyCustomer(int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);
        $name = $customer->customer_name;
        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', "Customer '{$name}' deleted.");
    }

    // =========================================================================
    // 2. AREA AGENTS (RFFM / RFFT / MKT) CRUD
    // =========================================================================

    public function areaAgents(Request $request, string $type = 'rffm'): View
    {
        if (!in_array($type, ['rffm', 'rfft', 'mkt'], true)) {
            $type = 'rffm';
        }

        $query = AreaAgent::where('type', $type)->orderBy('id', 'desc');
        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")
                    ->orWhere('name', 'like', "%{$s}%")
                    ->orWhere('designation', 'like', "%{$s}%")
                    ->orWhere('contact_number', 'like', "%{$s}%");
            });
        }

        $agents = $query->paginate(15)->withQueryString();
        $counts = [
            'rffm' => AreaAgent::where('type', 'rffm')->count(),
            'rfft' => AreaAgent::where('type', 'rfft')->count(),
            'mkt' => AreaAgent::where('type', 'mkt')->count(),
        ];

        return view('admin.erp.area-agents', compact('agents', 'type', 'counts'));
    }

    public function storeAreaAgent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:rffm,rfft,mkt',
            'code' => 'required|string|max:100|unique:area_agents,code',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'commission_type' => 'required|in:percentage,fixed',
            'commission_value' => 'required|numeric|min:0',
        ]);

        AreaAgent::create($validated);

        return redirect()->route('admin.area-agents.index', $validated['type'])->with('success', strtoupper($validated['type']) . " '{$validated['name']}' added successfully.");
    }

    public function updateAreaAgent(Request $request, int $id): RedirectResponse
    {
        $agent = AreaAgent::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:rffm,rfft,mkt',
            'code' => 'required|string|max:100|unique:area_agents,code,' . $id,
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'commission_type' => 'required|in:percentage,fixed',
            'commission_value' => 'required|numeric|min:0',
        ]);

        $agent->update($validated);

        return redirect()->route('admin.area-agents.index', $agent->type)->with('success', strtoupper($agent->type) . " '{$agent->name}' updated successfully.");
    }

    public function destroyAreaAgent(int $id): RedirectResponse
    {
        $agent = AreaAgent::findOrFail($id);
        $type = $agent->type;
        $name = $agent->name;
        $agent->delete();

        return redirect()->route('admin.area-agents.index', $type)->with('success', strtoupper($type) . " '{$name}' deleted.");
    }

    // =========================================================================
    // 3. SUPPLIERS CRUD
    // =========================================================================

    public function suppliers(Request $request): View
    {
        $query = Supplier::orderBy('id', 'desc');
        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('supplier_id', 'like', "%{$s}%")
                    ->orWhere('supplier_name', 'like', "%{$s}%")
                    ->orWhere('contact_person', 'like', "%{$s}%")
                    ->orWhere('contact_number', 'like', "%{$s}%");
            });
        }

        $suppliers = $query->paginate(15)->withQueryString();

        return view('admin.erp.suppliers', compact('suppliers'));
    }

    public function storeSupplier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'required|string|max:100|unique:suppliers,supplier_id',
            'supplier_name' => 'required|string|max:255',
            'supplier_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.suppliers.index')->with('success', "Supplier '{$validated['supplier_name']}' added successfully.");
    }

    public function updateSupplier(Request $request, int $id): RedirectResponse
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'supplier_id' => 'required|string|max:100|unique:suppliers,supplier_id,' . $id,
            'supplier_name' => 'required|string|max:255',
            'supplier_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.suppliers.index')->with('success', "Supplier '{$supplier->supplier_name}' updated successfully.");
    }

    public function destroySupplier(int $id): RedirectResponse
    {
        $supplier = Supplier::findOrFail($id);
        $name = $supplier->supplier_name;
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')->with('success', "Supplier '{$name}' deleted.");
    }

    // =========================================================================
    // 4. ERP PRODUCTS CRUD (WITH IMAGE)
    // =========================================================================

    public function erpProducts(Request $request): View
    {
        $query = ErpProduct::with('supplier')->orderBy('id', 'desc');
        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('product_code', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('brand_name', 'like', "%{$s}%")
                    ->orWhere('model_name', 'like', "%{$s}%")
                    ->orWhere('supplier_name', 'like', "%{$s}%");
            });
        }

        $products = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('supplier_name')->get();

        return view('admin.erp.products', compact('products', 'suppliers'));
    }

    public function storeErpProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_type' => 'required|string|max:100',
            'product_code' => 'required|string|max:100|unique:erp_products,product_code',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'brand_name' => 'nullable|string|max:150',
            'model_name' => 'nullable|string|max:150',
            'origin_name' => 'nullable|string|max:150',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['supplier_id'])) {
            $validated['supplier_name'] = Supplier::find($validated['supplier_id'])?->supplier_name ?? ($validated['supplier_name'] ?? null);
        }

        $validated['image'] = $this->handleErpImageUpload($request, 'erp-products');

        ErpProduct::create($validated);

        return redirect()->route('admin.erp-products.index')->with('success', "Product '{$validated['product_name']}' added successfully.");
    }

    public function updateErpProduct(Request $request, int $id): RedirectResponse
    {
        $product = ErpProduct::findOrFail($id);

        $validated = $request->validate([
            'product_type' => 'required|string|max:100',
            'product_code' => 'required|string|max:100|unique:erp_products,product_code,' . $id,
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'brand_name' => 'nullable|string|max:150',
            'model_name' => 'nullable|string|max:150',
            'origin_name' => 'nullable|string|max:150',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['supplier_id'])) {
            $validated['supplier_name'] = Supplier::find($validated['supplier_id'])?->supplier_name ?? ($validated['supplier_name'] ?? null);
        }

        $validated['image'] = $this->handleErpImageUpload($request, 'erp-products', $product->image);

        $product->update($validated);

        return redirect()->route('admin.erp-products.index')->with('success', "Product '{$product->product_name}' updated successfully.");
    }

    public function destroyErpProduct(int $id): RedirectResponse
    {
        $product = ErpProduct::findOrFail($id);
        $name = $product->product_name;
        $product->delete();

        return redirect()->route('admin.erp-products.index')->with('success', "Product '{$name}' deleted.");
    }

    // =========================================================================
    // 5. PURCHASES CRUD (WITH IMAGE & PAYMENT DETAILS)
    // =========================================================================

    public function purchases(Request $request): View
    {
        $query = Purchase::with(['supplier', 'erpProduct'])->orderBy('id', 'desc');

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('product_code', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('supplier_bill_no', 'like', "%{$s}%")
                    ->orWhere('supplier_name', 'like', "%{$s}%")
                    ->orWhere('brand_name', 'like', "%{$s}%")
                    ->orWhere('model_name', 'like', "%{$s}%");
            });
        }

        $purchases = $query->paginate(15)->withQueryString();
        $totalPurchasesAmount = (float) Purchase::sum('purchase_price');
        $totalPaidAmount = (float) Purchase::sum('paid_amount');
        $totalDueAmount = (float) Purchase::sum('due_amount');
        $todayPurchasesCount = Purchase::whereDate('purchase_date', now()->toDateString())->count();

        $suppliers = Supplier::orderBy('supplier_name')->get();
        $erpProducts = ErpProduct::orderBy('product_name')->get();

        return view('admin.purchases.index', compact(
            'purchases',
            'totalPurchasesAmount',
            'totalPaidAmount',
            'totalDueAmount',
            'todayPurchasesCount',
            'suppliers',
            'erpProducts'
        ));
    }

    public function storePurchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'erp_product_id' => 'nullable|exists:erp_products,id',
            'product_type' => 'required|string|max:100',
            'product_code' => 'nullable|string|max:100',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
            'warranty' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:150',
            'model_name' => 'nullable|string|max:150',
            'origin_name' => 'nullable|string|max:150',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_bill_no' => 'nullable|string|max:100',
            'purchase_price' => 'required|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'payment_mode' => 'required|string|max:50',
            'bank_name' => 'nullable|string|max:150',
            'branch' => 'nullable|string|max:150',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['supplier_id'])) {
            $validated['supplier_name'] = Supplier::find($validated['supplier_id'])?->supplier_name ?? ($validated['supplier_name'] ?? null);
        }

        $defaultImg = !empty($validated['erp_product_id']) ? ErpProduct::find($validated['erp_product_id'])?->image : null;
        $validated['image'] = $this->handleErpImageUpload($request, 'purchases', $defaultImg);

        $price = (float) $validated['purchase_price'];
        $paid = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : ($validated['payment_mode'] === 'DUE' ? 0 : $price);
        $validated['paid_amount'] = $paid;
        $validated['due_amount'] = max(0, round($price - $paid, 2));
        $validated['purchase_date'] = $validated['purchase_date'] ?? now()->toDateString();

        Purchase::create($validated);

        return redirect()->route('admin.purchases.index')->with('success', 'Purchase entry added successfully!');
    }

    public function updatePurchase(Request $request, int $id): RedirectResponse
    {
        $purchase = Purchase::findOrFail($id);

        $validated = $request->validate([
            'erp_product_id' => 'nullable|exists:erp_products,id',
            'product_type' => 'required|string|max:100',
            'product_code' => 'nullable|string|max:100',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
            'warranty' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:150',
            'model_name' => 'nullable|string|max:150',
            'origin_name' => 'nullable|string|max:150',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_bill_no' => 'nullable|string|max:100',
            'purchase_price' => 'required|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'payment_mode' => 'required|string|max:50',
            'bank_name' => 'nullable|string|max:150',
            'branch' => 'nullable|string|max:150',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['supplier_id'])) {
            $validated['supplier_name'] = Supplier::find($validated['supplier_id'])?->supplier_name ?? ($validated['supplier_name'] ?? null);
        }

        $validated['image'] = $this->handleErpImageUpload($request, 'purchases', $purchase->image);

        $price = (float) $validated['purchase_price'];
        $paid = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : ($validated['payment_mode'] === 'DUE' ? 0 : $price);
        $validated['paid_amount'] = $paid;
        $validated['due_amount'] = max(0, round($price - $paid, 2));

        $purchase->update($validated);

        return redirect()->route('admin.purchases.index')->with('success', 'Purchase entry updated successfully!');
    }

    public function destroyPurchase(int $id): RedirectResponse
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->delete();

        return redirect()->route('admin.purchases.index')->with('success', 'Purchase entry deleted.');
    }

    // =========================================================================
    // 6. SALES CRUD, PRODUCT-WISE OR REFERRAL COMMISSION, INVOICE & WARRANTY
    // =========================================================================

    public function sales(Request $request): View
    {
        $query = Sale::with(['customer', 'areaMkt', 'areaRffm', 'areaRfft'])->orderBy('id', 'desc');

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('invoice_no', 'like', "%{$s}%")
                    ->orWhere('customer_code', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('product_code', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('brand_name', 'like', "%{$s}%")
                    ->orWhere('model_name', 'like', "%{$s}%")
                    ->orWhere('area_mkt_code', 'like', "%{$s}%")
                    ->orWhere('area_rffm_code', 'like', "%{$s}%")
                    ->orWhere('area_rfft_code', 'like', "%{$s}%");
            });
        }

        $sales = $query->paginate(15)->withQueryString();
        $totalSalesAmount = (float) Sale::sum('total_amount');
        $totalPaidAmount = (float) Sale::sum('paid_amount');
        $totalDueAmount = (float) Sale::sum('due_amount');
        $totalCommission = (float) Sale::selectRaw('COALESCE(SUM(mkt_commission_amount + rffm_commission_amount + rfft_commission_amount), 0) as total')->value('total');

        $customers = Customer::with(['areaMkt', 'areaRffm', 'areaRfft'])->orderBy('customer_name')->get();
        $erpProducts = ErpProduct::orderBy('product_name')->get();
        $mktAgents = AreaAgent::where('type', 'mkt')->orderBy('name')->get();
        $rffmAgents = AreaAgent::where('type', 'rffm')->orderBy('name')->get();
        $rfftAgents = AreaAgent::where('type', 'rfft')->orderBy('name')->get();
        $nextInvoiceNo = 'BT-' . date('ymd') . str_pad((string) (Sale::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('admin.sales.index', compact(
            'sales',
            'totalSalesAmount',
            'totalPaidAmount',
            'totalDueAmount',
            'totalCommission',
            'customers',
            'erpProducts',
            'mktAgents',
            'rffmAgents',
            'rfftAgents',
            'nextInvoiceNo'
        ));
    }

    public function storeSale(Request $request): RedirectResponse
    {
        $validated = $this->validateSalePayload($request);
        $payload = $this->prepareSaleData($request, $validated);

        Sale::create($payload);

        return redirect()->route('admin.sales.index')->with('success', "Sale Invoice '{$payload['invoice_no']}' created successfully!");
    }

    public function updateSale(Request $request, int $id): RedirectResponse
    {
        $sale = Sale::findOrFail($id);
        $validated = $this->validateSalePayload($request, $id);
        $payload = $this->prepareSaleData($request, $validated, $sale->image);

        $sale->update($payload);

        return redirect()->route('admin.sales.index')->with('success', "Sale Invoice '{$sale->invoice_no}' updated successfully!");
    }

    public function destroySale(int $id): RedirectResponse
    {
        $sale = Sale::findOrFail($id);
        $inv = $sale->invoice_no;
        $sale->delete();

        return redirect()->route('admin.sales.index')->with('success', "Sale Invoice '{$inv}' deleted.");
    }

    public function saleInvoice(int $id): View
    {
        $sale = Sale::with(['customer', 'areaMkt', 'areaRffm', 'areaRfft'])->findOrFail($id);
        $amountInWords = $this->numberToWords((float) $sale->total_amount);
        $padSettings = ErpInvoiceSetting::current();

        return view('admin.erp.invoice', compact('sale', 'amountInWords', 'padSettings'));
    }

    public function saleWarranty(int $id): View
    {
        $sale = Sale::with(['customer'])->findOrFail($id);
        $padSettings = ErpInvoiceSetting::current();

        return view('admin.erp.warranty', compact('sale', 'padSettings'));
    }

    public function invoiceSettings(): View
    {
        $padSettings = ErpInvoiceSetting::current();

        return view('admin.erp.invoice-settings', compact('padSettings'));
    }

    public function updateInvoiceSettings(Request $request): RedirectResponse
    {
        $padSettings = ErpInvoiceSetting::current();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_tagline' => 'nullable|string|max:500',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
            'declaration_text' => 'nullable|string|max:3000',
            'vat_note' => 'nullable|string|max:255',
            'footer_col1' => 'nullable|string|max:2000',
            'footer_col2' => 'nullable|string|max:2000',
            'footer_col3' => 'nullable|string|max:2000',
            'warranty_conditions' => 'nullable|string|max:5000',
            'partner_labels' => 'nullable|array',
            'partner_labels.*' => 'nullable|string|max:100',
            'partner_images' => 'nullable|array',
            'partner_images.*' => 'nullable|string|max:2000',
            'partner_base64' => 'nullable|array',
            'partner_base64.*' => 'nullable|string',
        ]);

        $headerLogo = $this->handleErpImageUpload($request, 'pad-logos', $padSettings->header_logo);

        $partners = [];
        $labels = $request->input('partner_labels', []);
        $images = $request->input('partner_images', []);
        $b64s = $request->input('partner_base64', []);

        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            $imgUrl = trim((string) ($images[$idx] ?? ''));
            $b64 = trim((string) ($b64s[$idx] ?? ''));

            if ($b64 !== '' && preg_match('/^data:image\/(png|jpeg|jpg|webp|gif|svg\+xml);base64,(.+)$/i', $b64, $m)) {
                $ext = strtolower($m[1]);
                if ($ext === 'jpeg') {
                    $ext = 'jpg';
                } elseif ($ext === 'svg+xml') {
                    $ext = 'svg';
                }
                $bin = base64_decode($m[2], true);
                if ($bin !== false) {
                    $filename = time() . '_partner_' . $idx . '_' . Str::random(5) . '.' . $ext;
                    $dest = $this->resolveUploadsRoot() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'pad-logos';
                    if (!file_exists($dest)) {
                        mkdir($dest, 0755, true);
                    }
                    file_put_contents($dest . DIRECTORY_SEPARATOR . $filename, $bin);
                    $imgUrl = '/uploads/pad-logos/' . $filename;
                }
            }

            if ($cleanLabel !== '' || $imgUrl !== '') {
                $partners[] = [
                    'label' => $cleanLabel,
                    'image' => $imgUrl,
                ];
            }
        }

        $padSettings->update([
            'company_name' => $validated['company_name'],
            'company_tagline' => $validated['company_tagline'] ?? null,
            'header_logo' => $headerLogo,
            'declaration_text' => $validated['declaration_text'] ?? null,
            'vat_note' => $validated['vat_note'] ?? null,
            'footer_col1' => $validated['footer_col1'] ?? null,
            'footer_col2' => $validated['footer_col2'] ?? null,
            'footer_col3' => $validated['footer_col3'] ?? null,
            'warranty_conditions' => $validated['warranty_conditions'] ?? null,
            'partner_logos' => $partners,
        ]);

        return redirect()->route('admin.erp.settings')->with('success', 'Invoice & Pad Settings updated successfully.');
    }

    protected function validateSalePayload(Request $request, ?int $ignoreId = null): array
    {
        $uniqueInvoice = 'required|string|max:100|unique:sales,invoice_no' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'invoice_no' => $uniqueInvoice,
            'customer_id' => 'nullable|exists:customers,id',
            'customer_code' => 'nullable|string|max:100',
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'area_mkt_id' => 'nullable|exists:area_agents,id',
            'area_rffm_id' => 'nullable|exists:area_agents,id',
            'area_rfft_id' => 'nullable|exists:area_agents,id',
            'erp_product_id' => 'nullable|exists:erp_products,id',
            'product_type' => 'required|string|max:100',
            'product_code' => 'nullable|string|max:100',
            'product_name' => 'required|string|max:255',
            'serial_no' => 'nullable|string|max:150',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:50',
            'brand_name' => 'nullable|string|max:150',
            'model_name' => 'nullable|string|max:150',
            'origin_name' => 'nullable|string|max:150',
            'unit_price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'sale_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'warranty_start_date' => 'nullable|date',
            'warranty_end_date' => 'nullable|date',
            'warranty' => 'nullable|string|max:255',
            'payment_mode' => 'required|string|max:50',
            'bank_name' => 'nullable|string|max:150',
            'branch' => 'nullable|string|max:150',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'commission_mode' => 'required|in:referral_default,product_wise',
            'mkt_commission_type' => 'nullable|in:percentage,fixed',
            'mkt_commission_value' => 'nullable|numeric|min:0',
            'rffm_commission_type' => 'nullable|in:percentage,fixed',
            'rffm_commission_value' => 'nullable|numeric|min:0',
            'rfft_commission_type' => 'nullable|in:percentage,fixed',
            'rfft_commission_value' => 'nullable|numeric|min:0',
            'image_base64' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
        ]);
    }

    protected function prepareSaleData(Request $request, array $validated, ?string $currentImage = null): array
    {
        if (!empty($validated['customer_id'])) {
            $customer = Customer::find($validated['customer_id']);
            if ($customer) {
                $validated['customer_code'] = ($validated['customer_code'] ?? null) ?: $customer->customer_id;
                $validated['customer_address'] = ($validated['customer_address'] ?? null) ?: $customer->customer_address;
                $validated['contact_person'] = ($validated['contact_person'] ?? null) ?: $customer->contact_person;
                $validated['contact_number'] = ($validated['contact_number'] ?? null) ?: $customer->contact_number;
                $validated['area_mkt_id'] = $validated['area_mkt_id'] ?? $customer->area_mkt_id;
                $validated['area_rffm_id'] = $validated['area_rffm_id'] ?? $customer->area_rffm_id;
                $validated['area_rfft_id'] = $validated['area_rfft_id'] ?? $customer->area_rfft_id;
            }
        }

        $mktAgent = !empty($validated['area_mkt_id']) ? AreaAgent::find($validated['area_mkt_id']) : null;
        $rffmAgent = !empty($validated['area_rffm_id']) ? AreaAgent::find($validated['area_rffm_id']) : null;
        $rfftAgent = !empty($validated['area_rfft_id']) ? AreaAgent::find($validated['area_rfft_id']) : null;

        $validated['area_mkt_code'] = $mktAgent?->code;
        $validated['area_rffm_code'] = $rffmAgent?->code;
        $validated['area_rfft_code'] = $rfftAgent?->code;

        $defaultImg = $currentImage;
        if (!$defaultImg && !empty($validated['erp_product_id'])) {
            $defaultImg = ErpProduct::find($validated['erp_product_id'])?->image;
        }
        $validated['image'] = $this->handleErpImageUpload($request, 'sales', $defaultImg);

        $qty = (float) $validated['quantity'];
        $unitPrice = (float) $validated['unit_price'];
        $discount = (float) ($validated['discount'] ?? 0);
        $totalAmount = max(0, round(($qty * $unitPrice) - $discount, 2));

        $paidAmount = isset($validated['paid_amount'])
            ? (float) $validated['paid_amount']
            : ($validated['payment_mode'] === 'DUE' ? 0 : $totalAmount);

        $validated['discount'] = $discount;
        $validated['total_amount'] = $totalAmount;
        $validated['paid_amount'] = $paidAmount;
        $validated['due_amount'] = max(0, round($totalAmount - $paidAmount, 2));
        $validated['sale_date'] = $validated['sale_date'] ?? now()->toDateString();

        // Commission computation: referral default OR product-wise override
        if ($validated['commission_mode'] === 'referral_default') {
            $validated['mkt_commission_type'] = $mktAgent?->commission_type ?? 'percentage';
            $validated['mkt_commission_value'] = (float) ($mktAgent?->commission_value ?? 0);
            $validated['rffm_commission_type'] = $rffmAgent?->commission_type ?? 'percentage';
            $validated['rffm_commission_value'] = (float) ($rffmAgent?->commission_value ?? 0);
            $validated['rfft_commission_type'] = $rfftAgent?->commission_type ?? 'percentage';
            $validated['rfft_commission_value'] = (float) ($rfftAgent?->commission_value ?? 0);
        } else {
            $validated['mkt_commission_type'] = $validated['mkt_commission_type'] ?? 'percentage';
            $validated['mkt_commission_value'] = (float) ($validated['mkt_commission_value'] ?? 0);
            $validated['rffm_commission_type'] = $validated['rffm_commission_type'] ?? 'percentage';
            $validated['rffm_commission_value'] = (float) ($validated['rffm_commission_value'] ?? 0);
            $validated['rfft_commission_type'] = $validated['rfft_commission_type'] ?? 'percentage';
            $validated['rfft_commission_value'] = (float) ($validated['rfft_commission_value'] ?? 0);
        }

        $validated['mkt_commission_amount'] = $this->computeCommission($validated['mkt_commission_type'], (float) $validated['mkt_commission_value'], $totalAmount);
        $validated['rffm_commission_amount'] = $this->computeCommission($validated['rffm_commission_type'], (float) $validated['rffm_commission_value'], $totalAmount);
        $validated['rfft_commission_amount'] = $this->computeCommission($validated['rfft_commission_type'], (float) $validated['rfft_commission_value'], $totalAmount);

        return $validated;
    }

    // =========================================================================
    // 7. GLOBAL SEARCH CENTER (PDF 1 Page 2 & PDF 2 Page 3)
    // =========================================================================

    public function search(Request $request): View
    {
        $option = $request->input('option', 'all');
        $term = trim((string) $request->input('q', ''));

        $salesResults = collect();
        $purchaseResults = collect();
        $customerResults = collect();
        $supplierResults = collect();
        $agentResults = collect();
        $productResults = collect();
        $fieldInquiryResults = collect();

        if ($term !== '') {
            $like = "%{$term}%";

            if (in_array($option, ['all', 'invoice_no', 'customer_name', 'customer_id', 'area_rffm', 'area_rfft', 'area_mkt', 'product_name', 'product_code', 'brand', 'model', 'contact_number'], true)) {
                $sq = Sale::query();
                match ($option) {
                    'invoice_no' => $sq->where('invoice_no', 'like', $like),
                    'customer_name' => $sq->where('customer_name', 'like', $like),
                    'customer_id' => $sq->where('customer_code', 'like', $like),
                    'area_rffm' => $sq->where('area_rffm_code', 'like', $like)->orWhereHas('areaRffm', fn ($q) => $q->where('name', 'like', $like)),
                    'area_rfft' => $sq->where('area_rfft_code', 'like', $like)->orWhereHas('areaRfft', fn ($q) => $q->where('name', 'like', $like)),
                    'area_mkt' => $sq->where('area_mkt_code', 'like', $like)->orWhereHas('areaMkt', fn ($q) => $q->where('name', 'like', $like)),
                    'product_name' => $sq->where('product_name', 'like', $like),
                    'product_code' => $sq->where('product_code', 'like', $like),
                    'brand' => $sq->where('brand_name', 'like', $like),
                    'model' => $sq->where('model_name', 'like', $like),
                    'contact_number' => $sq->where('contact_number', 'like', $like),
                    default => $sq->where(function ($q) use ($like) {
                        $q->where('invoice_no', 'like', $like)
                            ->orWhere('customer_name', 'like', $like)
                            ->orWhere('customer_code', 'like', $like)
                            ->orWhere('contact_number', 'like', $like)
                            ->orWhere('area_mkt_code', 'like', $like)
                            ->orWhere('area_rffm_code', 'like', $like)
                            ->orWhere('area_rfft_code', 'like', $like)
                            ->orWhere('product_name', 'like', $like)
                            ->orWhere('product_code', 'like', $like)
                            ->orWhere('brand_name', 'like', $like)
                            ->orWhere('model_name', 'like', $like);
                    }),
                };
                $salesResults = $sq->orderBy('id', 'desc')->take(50)->get();
            }

            if (in_array($option, ['all', 'supplier', 'product_name', 'product_code', 'brand', 'model'], true)) {
                $pq = Purchase::query();
                match ($option) {
                    'supplier' => $pq->where('supplier_name', 'like', $like)->orWhere('supplier_bill_no', 'like', $like),
                    'product_name' => $pq->where('product_name', 'like', $like),
                    'product_code' => $pq->where('product_code', 'like', $like),
                    'brand' => $pq->where('brand_name', 'like', $like),
                    'model' => $pq->where('model_name', 'like', $like),
                    default => $pq->where(function ($q) use ($like) {
                        $q->where('supplier_name', 'like', $like)
                            ->orWhere('supplier_bill_no', 'like', $like)
                            ->orWhere('product_name', 'like', $like)
                            ->orWhere('product_code', 'like', $like)
                            ->orWhere('brand_name', 'like', $like)
                            ->orWhere('model_name', 'like', $like);
                    }),
                };
                $purchaseResults = $pq->orderBy('id', 'desc')->take(50)->get();
            }

            if (in_array($option, ['all', 'customer_name', 'customer_id', 'contact_number', 'area_rffm', 'area_rfft', 'area_mkt'], true)) {
                $customerResults = Customer::where('customer_name', 'like', $like)
                    ->orWhere('customer_id', 'like', $like)
                    ->orWhere('contact_number', 'like', $like)
                    ->orWhere('area_mkt_code', 'like', $like)
                    ->orWhere('area_rffm_code', 'like', $like)
                    ->orWhere('area_rfft_code', 'like', $like)
                    ->take(50)
                    ->get();
            }

            if (in_array($option, ['all', 'supplier', 'contact_number'], true)) {
                $supplierResults = Supplier::where('supplier_name', 'like', $like)
                    ->orWhere('supplier_id', 'like', $like)
                    ->orWhere('contact_number', 'like', $like)
                    ->take(50)
                    ->get();
            }

            if (in_array($option, ['all', 'area_rffm', 'area_rfft', 'area_mkt', 'contact_number'], true)) {
                $agentResults = AreaAgent::where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhere('contact_number', 'like', $like)
                    ->take(50)
                    ->get();
            }

            if (in_array($option, ['all', 'product_name', 'product_code', 'brand', 'model', 'supplier'], true)) {
                $productResults = ErpProduct::where('product_name', 'like', $like)
                    ->orWhere('product_code', 'like', $like)
                    ->orWhere('brand_name', 'like', $like)
                    ->orWhere('model_name', 'like', $like)
                    ->orWhere('supplier_name', 'like', $like)
                    ->take(50)
                    ->get();
            }

            if (in_array($option, ['all', 'customer_name', 'brand', 'model', 'upazila', 'district', 'division', 'contact_number'], true)) {
                $fieldInquiryResults = FieldInquiry::where('hospital_name', 'like', $like)
                    ->orWhere('upazila', 'like', $like)
                    ->orWhere('district', 'like', $like)
                    ->orWhere('division', 'like', $like)
                    ->orWhere('brand', 'like', $like)
                    ->orWhere('model', 'like', $like)
                    ->orWhere('manager_name', 'like', $like)
                    ->orWhere('manager_phone', 'like', $like)
                    ->orWhere('tech_name', 'like', $like)
                    ->orWhere('tech_phone', 'like', $like)
                    ->take(50)
                    ->get();
            }
        }

        return view('admin.erp.search', compact(
            'option',
            'term',
            'salesResults',
            'purchaseResults',
            'customerResults',
            'supplierResults',
            'agentResults',
            'productResults',
            'fieldInquiryResults'
        ));
    }

    // =========================================================================
    // 8. REPORTS & FIELD INQUIRY MACHINE LIST (PDF 1 Page 3 & PDF 2)
    // =========================================================================

    public function reports(Request $request): View
    {
        $reportType = $request->input('type', $request->input('report_type', 'field_inquiry_report'));
        $from = $request->input('from');
        $to = $request->input('to');
        $keyword = trim((string) $request->input('q', $request->input('keyword', '')));
        $inquiryFilter = (string) $request->input('inquiry_filter', 'all');
        $isPrint = $request->boolean('print');

        $data = $this->buildReportData($reportType, $from, $to, $keyword, $inquiryFilter);
        $padSettings = ErpInvoiceSetting::current();

        if ($isPrint) {
            return view('admin.erp.report-print', array_merge($data, compact('reportType', 'from', 'to', 'keyword', 'inquiryFilter', 'padSettings')));
        }

        return view('admin.erp.reports', array_merge($data, compact('reportType', 'from', 'to', 'keyword', 'inquiryFilter')));
    }

    public function createFieldInquiry(): View
    {
        $categories = $this->fieldInquiryCategories();
        $templateRows = $this->fieldInquiryTemplateRows();
        $suggestions = $this->collectFieldInquirySuggestions();
        $hospitals = FieldInquiry::select('hospital_name', 'address', 'upazila', 'district', 'division', 'manager_name', 'manager_phone')
            ->distinct()
            ->orderBy('hospital_name')
            ->get()
            ->unique('hospital_name')
            ->values();

        return view('admin.erp.field-inquiry-form', [
            'mode' => 'create',
            'inquiry' => null,
            'groupKey' => null,
            'groupRows' => collect(),
            'templateRows' => $templateRows,
            'categories' => $categories,
            'suggestions' => $suggestions,
            'hospitals' => $hospitals,
        ]);
    }

    public function editFieldInquiry(int $id): View
    {
        $inquiry = FieldInquiry::findOrFail($id);
        $groupKey = $inquiry->inquiry_group_id ?: ('single-' . $inquiry->id);

        return $this->editFieldInquiryGroup($groupKey);
    }

    public function showFieldInquiryGroup(string $group): View
    {
        $rows = $this->resolveFieldInquiryGroupRows($group);
        abort_if($rows->isEmpty(), 404);

        return view('admin.erp.field-inquiry-show', [
            'groupKey' => $group,
            'rows' => $rows,
            'header' => $rows->first(),
        ]);
    }

    public function editFieldInquiryGroup(string $group): View
    {
        $rows = $this->resolveFieldInquiryGroupRows($group);
        abort_if($rows->isEmpty(), 404);

        return view('admin.erp.field-inquiry-form', [
            'mode' => 'edit-group',
            'inquiry' => $rows->first(),
            'groupKey' => $group,
            'groupRows' => $rows,
            'templateRows' => $this->fieldInquiryTemplateRows(),
            'categories' => $this->fieldInquiryCategories(),
            'suggestions' => $this->collectFieldInquirySuggestions(),
            'hospitals' => FieldInquiry::select('hospital_name', 'address', 'upazila', 'district', 'division', 'manager_name', 'manager_phone')
                ->distinct()
                ->orderBy('hospital_name')
                ->get()
                ->unique('hospital_name')
                ->values(),
        ]);
    }

    public function updateFieldInquiryGroup(Request $request, string $group): RedirectResponse
    {
        $existing = $this->resolveFieldInquiryGroupRows($group);
        abort_if($existing->isEmpty(), 404);

        $base = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'upazila' => 'nullable|string|max:120',
            'district' => 'nullable|string|max:120',
            'division' => 'nullable|string|max:120',
            'manager_name' => 'nullable|string|max:150',
            'manager_phone' => 'nullable|string|max:50',
            'items' => 'required|array|min:1',
            'items.*.category' => 'nullable|string|max:150',
            'items.*.brand' => 'nullable|string|max:150',
            'items.*.origin' => 'nullable|string|max:100',
            'items.*.model' => 'nullable|string|max:150',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.purchase_year' => 'nullable|string|max:20',
            'items.*.purchase_price' => 'nullable|string|max:100',
            'items.*.new_demand' => 'nullable|string|max:255',
            'items.*.tech_name' => 'nullable|string|max:150',
            'items.*.tech_phone' => 'nullable|string|max:50',
            'items.*.price_items' => 'nullable|array',
            'items.*.price_items.*.label' => 'nullable|string|max:120',
            'items.*.price_items.*.value' => 'nullable|string|max:120',
        ]);

        $actualGroupId = $existing->first()->inquiry_group_id ?: ('FI-' . now()->format('YmdHis') . '-' . Str::random(4));
        FieldInquiry::whereIn('id', $existing->pluck('id'))->delete();

        foreach ($request->input('items', []) as $item) {
            $priceItems = $this->normalizePriceItems($item['price_items'] ?? []);
            $firstPrice = $priceItems[0]['value'] ?? ($item['purchase_price'] ?? null);
            FieldInquiry::create([
                'inquiry_group_id' => $actualGroupId,
                'hospital_name' => $base['hospital_name'],
                'address' => $base['address'] ?? null,
                'upazila' => $base['upazila'] ?? null,
                'district' => $base['district'] ?? null,
                'division' => $base['division'] ?? null,
                'manager_name' => $base['manager_name'] ?? null,
                'manager_phone' => $base['manager_phone'] ?? null,
                'category' => $item['category'] ?? null,
                'brand' => $item['brand'] ?? null,
                'origin' => $item['origin'] ?? null,
                'model' => $item['model'] ?? null,
                'quantity' => !empty($item['quantity']) ? (int) $item['quantity'] : 1,
                'purchase_year' => $item['purchase_year'] ?? null,
                'purchase_price' => $item['purchase_price'] ?? $firstPrice,
                'new_demand' => $item['new_demand'] ?? null,
                'price_items' => $priceItems,
                'tech_name' => $item['tech_name'] ?? null,
                'tech_phone' => $item['tech_phone'] ?? null,
            ]);
        }

        return redirect()->route('admin.reports.index')
            ->with('success', "Field Inquiry report for {$base['hospital_name']} updated.");
    }

    public function destroyFieldInquiryGroup(string $group): RedirectResponse
    {
        $rows = $this->resolveFieldInquiryGroupRows($group);
        abort_if($rows->isEmpty(), 404);
        FieldInquiry::whereIn('id', $rows->pluck('id'))->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Field Inquiry report group deleted.');
    }

    protected function resolveFieldInquiryGroupRows(string $group)
    {
        $rows = FieldInquiry::where('inquiry_group_id', $group)->orderBy('id', 'asc')->get();
        if ($rows->isEmpty() && str_starts_with($group, 'single-')) {
            $id = (int) str_replace('single-', '', $group);
            $rows = FieldInquiry::where('id', $id)->get();
        } elseif ($rows->isEmpty() && is_numeric($group)) {
            $rows = FieldInquiry::where('id', (int) $group)->get();
        }
        return $rows;
    }

    protected function fieldInquiryTemplateRows(): array
    {
        return [
            ['category' => 'Hematology', 'price_items' => [
                ['label' => 'Machine', 'value' => ''],
                ['label' => 'Diluent', 'value' => ''],
                ['label' => 'Lyse 500ml', 'value' => ''],
                ['label' => 'Lyse 200ml', 'value' => ''],
                ['label' => 'Clinger 50ml', 'value' => ''],
            ]],
            ['category' => 'POCT', 'price_items' => [
                ['label' => 'Machine', 'value' => ''],
                ['label' => 'TSH', 'value' => ''],
                ['label' => 'FT3', 'value' => ''],
                ['label' => 'FSH', 'value' => ''],
                ['label' => 'V. D3', 'value' => ''],
            ]],
            ['category' => 'Electrolyte', 'price_items' => [
                ['label' => 'Machine', 'value' => ''],
                ['label' => 'Reagent', 'value' => ''],
            ]],
            ['category' => 'Bio chemistry', 'price_items' => []],
            ['category' => 'X-ray', 'price_items' => []],
            ['category' => 'CR/FPD', 'price_items' => []],
            ['category' => 'Ultrasound', 'price_items' => []],
            ['category' => 'ECG', 'price_items' => []],
            ['category' => 'OT Light', 'price_items' => []],
            ['category' => 'OT Table', 'price_items' => []],
            ['category' => 'Diathermy', 'price_items' => []],
            ['category' => 'Monitor', 'price_items' => []],
            ['category' => 'Anesthesia', 'price_items' => []],
            ['category' => 'Autoclave', 'price_items' => []],
        ];
    }

    public function fieldInquirySuggestions(): \Illuminate\Http\JsonResponse
    {
        return response()->json($this->collectFieldInquirySuggestions());
    }

    protected function fieldInquiryCategories(): array
    {
        return [
            'Hematology',
            'POCT',
            'Electrolyte',
            'Bio chemistry',
            'X-ray',
            'CR/FPD',
            'Ultrasound',
            'ECG',
            'OT Light',
            'OT Table',
            'Diathermy',
            'Monitor',
            'Anesthesia',
            'Autoclave',
            'Other',
        ];
    }

    protected function collectFieldInquirySuggestions(): array
    {
        $inquiries = FieldInquiry::all();
        $customers = Customer::all();
        $erpProducts = ErpProduct::all();

        $unique = fn (array $vals) => array_values(array_unique(array_filter(array_map(fn ($v) => trim((string) $v), $vals), fn ($v) => $v !== '')));

        $priceLabels = ['Machine', 'Reagent', 'Diluent', 'Lyse 500ml', 'Lyse 200ml', 'Clinger 50ml', 'TSH', 'FT3', 'FSH', 'V. D3'];
        foreach ($inquiries as $inq) {
            foreach (($inq->price_items ?? []) as $pi) {
                if (!empty($pi['label'])) {
                    $priceLabels[] = $pi['label'];
                }
            }
        }

        return [
            'hospital_name' => $unique(array_merge($inquiries->pluck('hospital_name')->all(), $customers->pluck('customer_name')->all())),
            'address' => $unique(array_merge($inquiries->pluck('address')->all(), $customers->pluck('customer_address')->all())),
            'upazila' => $unique($inquiries->pluck('upazila')->all()),
            'district' => $unique($inquiries->pluck('district')->all()),
            'division' => $unique($inquiries->pluck('division')->all()),
            'manager_name' => $unique(array_merge($inquiries->pluck('manager_name')->all(), $customers->pluck('contact_person')->all())),
            'manager_phone' => $unique(array_merge($inquiries->pluck('manager_phone')->all(), $customers->pluck('contact_number')->all())),
            'brand' => $unique(array_merge($inquiries->pluck('brand')->all(), $erpProducts->pluck('brand_name')->all())),
            'origin' => $unique(array_merge($inquiries->pluck('origin')->all(), $erpProducts->pluck('origin_name')->all())),
            'model' => $unique(array_merge($inquiries->pluck('model')->all(), $erpProducts->pluck('model_name')->all())),
            'new_demand' => $unique(array_merge(['Machine', 'Reagent', 'Reagent & Machine', 'Printer'], $inquiries->pluck('new_demand')->all())),
            'tech_name' => $unique($inquiries->pluck('tech_name')->all()),
            'tech_phone' => $unique($inquiries->pluck('tech_phone')->all()),
            'price_label' => $unique($priceLabels),
        ];
    }

    public function storeFieldInquiry(Request $request): RedirectResponse
    {
        $base = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'upazila' => 'nullable|string|max:120',
            'district' => 'nullable|string|max:120',
            'division' => 'nullable|string|max:120',
            'manager_name' => 'nullable|string|max:150',
            'manager_phone' => 'nullable|string|max:50',
            'inquiry_group_id' => 'nullable|string|max:64',
            'items' => 'nullable|array',
            'items.*.category' => 'nullable|string|max:150',
            'items.*.brand' => 'nullable|string|max:150',
            'items.*.origin' => 'nullable|string|max:100',
            'items.*.model' => 'nullable|string|max:150',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.purchase_year' => 'nullable|string|max:20',
            'items.*.purchase_price' => 'nullable|string|max:100',
            'items.*.new_demand' => 'nullable|string|max:255',
            'items.*.reagent_purchase_price' => 'nullable|string|max:1000',
            'items.*.tech_name' => 'nullable|string|max:150',
            'items.*.tech_phone' => 'nullable|string|max:50',
            'items.*.price_items' => 'nullable|array',
            'items.*.price_items.*.label' => 'nullable|string|max:120',
            'items.*.price_items.*.value' => 'nullable|string|max:120',
            // Backward-compatible single-item fields
            'category' => 'nullable|string|max:150',
            'brand' => 'nullable|string|max:150',
            'origin' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:150',
            'quantity' => 'nullable|integer|min:1',
            'purchase_year' => 'nullable|string|max:20',
            'purchase_price' => 'nullable|string|max:100',
            'new_demand' => 'nullable|string|max:255',
            'reagent_purchase_price' => 'nullable|string|max:1000',
            'tech_name' => 'nullable|string|max:150',
            'tech_phone' => 'nullable|string|max:50',
        ]);

        $groupId = !empty($base['inquiry_group_id']) ? $base['inquiry_group_id'] : ('FI-' . now()->format('YmdHis') . '-' . Str::random(4));
        $items = $request->input('items', []);

        if (is_array($items) && count($items) > 0) {
            $created = 0;
            foreach ($items as $item) {
                $priceItems = $this->normalizePriceItems($item['price_items'] ?? []);
                $firstPrice = $priceItems[0]['value'] ?? ($item['purchase_price'] ?? null);
                FieldInquiry::create([
                    'inquiry_group_id' => $groupId,
                    'hospital_name' => $base['hospital_name'],
                    'address' => $base['address'] ?? null,
                    'upazila' => $base['upazila'] ?? null,
                    'district' => $base['district'] ?? null,
                    'division' => $base['division'] ?? null,
                    'manager_name' => $base['manager_name'] ?? null,
                    'manager_phone' => $base['manager_phone'] ?? null,
                    'category' => $item['category'] ?? null,
                    'brand' => $item['brand'] ?? null,
                    'origin' => $item['origin'] ?? null,
                    'model' => $item['model'] ?? null,
                    'quantity' => !empty($item['quantity']) ? (int) $item['quantity'] : 1,
                    'purchase_year' => $item['purchase_year'] ?? null,
                    'purchase_price' => $item['purchase_price'] ?? $firstPrice,
                    'new_demand' => $item['new_demand'] ?? null,
                    'reagent_purchase_price' => $item['reagent_purchase_price'] ?? null,
                    'price_items' => $priceItems,
                    'tech_name' => $item['tech_name'] ?? null,
                    'tech_phone' => $item['tech_phone'] ?? null,
                ]);
                $created++;
            }

            return redirect()->route('admin.reports.index')
                ->with('success', "{$created} Field Inquiry category record(s) added under {$base['hospital_name']}.");
        }

        FieldInquiry::create([
            'inquiry_group_id' => $groupId,
            'hospital_name' => $base['hospital_name'],
            'address' => $base['address'] ?? null,
            'upazila' => $base['upazila'] ?? null,
            'district' => $base['district'] ?? null,
            'division' => $base['division'] ?? null,
            'manager_name' => $base['manager_name'] ?? null,
            'manager_phone' => $base['manager_phone'] ?? null,
            'category' => $base['category'] ?? null,
            'brand' => $base['brand'] ?? null,
            'origin' => $base['origin'] ?? null,
            'model' => $base['model'] ?? null,
            'quantity' => $base['quantity'] ?? 1,
            'purchase_year' => $base['purchase_year'] ?? null,
            'purchase_price' => $base['purchase_price'] ?? null,
            'new_demand' => $base['new_demand'] ?? null,
            'reagent_purchase_price' => $base['reagent_purchase_price'] ?? null,
            'tech_name' => $base['tech_name'] ?? null,
            'tech_phone' => $base['tech_phone'] ?? null,
        ]);

        return redirect()->route('admin.reports.index')->with('success', 'Field Inquiry machine record added.');
    }

    public function updateFieldInquiry(Request $request, int $id): RedirectResponse
    {
        $inquiry = FieldInquiry::findOrFail($id);

        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'upazila' => 'nullable|string|max:120',
            'district' => 'nullable|string|max:120',
            'division' => 'nullable|string|max:120',
            'manager_name' => 'nullable|string|max:150',
            'manager_phone' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:150',
            'brand' => 'nullable|string|max:150',
            'origin' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:150',
            'quantity' => 'nullable|integer|min:1',
            'purchase_year' => 'nullable|string|max:20',
            'purchase_price' => 'nullable|string|max:100',
            'new_demand' => 'nullable|string|max:255',
            'reagent_purchase_price' => 'nullable|string|max:1000',
            'tech_name' => 'nullable|string|max:150',
            'tech_phone' => 'nullable|string|max:50',
            'price_items' => 'nullable|array',
            'price_items.*.label' => 'nullable|string|max:120',
            'price_items.*.value' => 'nullable|string|max:120',
        ]);

        $priceItems = $this->normalizePriceItems($request->input('price_items', []));
        $validated['price_items'] = $priceItems;
        $validated['quantity'] = $validated['quantity'] ?? 1;

        $inquiry->update($validated);

        return redirect()->route('admin.reports.index')
            ->with('success', "Field Inquiry #{$inquiry->id} updated.");
    }

    protected function normalizePriceItems(array $raw): array
    {
        $items = [];
        foreach ($raw as $row) {
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($label !== '' || $value !== '') {
                $items[] = [
                    'label' => $label !== '' ? $label : 'Item',
                    'value' => $value,
                ];
            }
        }

        return $items;
    }

    public function destroyFieldInquiry(int $id): RedirectResponse
    {
        FieldInquiry::findOrFail($id)->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Field Inquiry record deleted.');
    }

    public function printFieldInquiryGroup(string $group): View
    {
        $rows = $this->resolveFieldInquiryGroupRows($group);
        abort_if($rows->isEmpty(), 404);

        $padSettings = ErpInvoiceSetting::current();

        return view('admin.erp.report-print', [
            'reportType' => 'field_inquiry_report',
            'from' => null,
            'to' => null,
            'keyword' => '',
            'inquiryFilter' => 'all',
            'rows' => $rows,
            'summary' => [],
            'padSettings' => $padSettings,
        ]);
    }

    protected function buildReportData(string $reportType, ?string $from, ?string $to, string $keyword, string $inquiryFilter = 'all'): array
    {
        $rows = collect();
        $summary = [];

        switch ($reportType) {
            case 'today_sales':
                $rows = Sale::whereDate('sale_date', now()->toDateString())->orderBy('id', 'desc')->get();
                $summary = ['total' => $rows->sum('total_amount'), 'paid' => $rows->sum('paid_amount'), 'due' => $rows->sum('due_amount')];
                break;

            case 'purchase':
                $q = Purchase::orderBy('purchase_date', 'desc');
                if ($from) {
                    $q->whereDate('purchase_date', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('purchase_date', '<=', $to);
                }
                if ($keyword !== '') {
                    $q->where(fn ($sub) => $sub->where('product_name', 'like', "%{$keyword}%")->orWhere('supplier_name', 'like', "%{$keyword}%"));
                }
                $rows = $q->get();
                $summary = ['total' => $rows->sum('purchase_price'), 'paid' => $rows->sum('paid_amount'), 'due' => $rows->sum('due_amount')];
                break;

            case 'today_purchase':
                $rows = Purchase::whereDate('purchase_date', now()->toDateString())->orderBy('id', 'desc')->get();
                $summary = ['total' => $rows->sum('purchase_price'), 'paid' => $rows->sum('paid_amount'), 'due' => $rows->sum('due_amount')];
                break;

            case 'product_warranty':
                $rows = Sale::whereNotNull('warranty')->orWhereNotNull('warranty_end_date')->orderBy('warranty_end_date', 'asc')->get();
                break;

            case 'supplier_list':
            case 'supplier_name':
                $q = Supplier::orderBy('supplier_name');
                if ($keyword !== '') {
                    $q->where('supplier_name', 'like', "%{$keyword}%")->orWhere('supplier_id', 'like', "%{$keyword}%");
                }
                $rows = $q->get();
                break;

            case 'customer_list':
            case 'customer_name':
                $q = Customer::with(['areaMkt', 'areaRffm', 'areaRfft'])->orderBy('customer_name');
                if ($keyword !== '') {
                    $q->where('customer_name', 'like', "%{$keyword}%")->orWhere('customer_id', 'like', "%{$keyword}%");
                }
                $rows = $q->get();
                break;

            case 'area_rffm_list':
                $rows = AreaAgent::where('type', 'rffm')->orderBy('name')->get();
                break;

            case 'area_rfft_list':
                $rows = AreaAgent::where('type', 'rfft')->orderBy('name')->get();
                break;

            case 'area_mkt_list':
                $rows = AreaAgent::where('type', 'mkt')->orderBy('name')->get();
                break;

            case 'area_rffm_payment_list':
                $q = Sale::with('areaRffm')->where('rffm_commission_amount', '>', 0)->orderBy('sale_date', 'desc');
                if ($from) {
                    $q->whereDate('sale_date', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('sale_date', '<=', $to);
                }
                $rows = $q->get();
                $summary = ['commission' => $rows->sum('rffm_commission_amount')];
                break;

            case 'area_rfft_payment_list':
                $q = Sale::with('areaRfft')->where('rfft_commission_amount', '>', 0)->orderBy('sale_date', 'desc');
                if ($from) {
                    $q->whereDate('sale_date', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('sale_date', '<=', $to);
                }
                $rows = $q->get();
                $summary = ['commission' => $rows->sum('rfft_commission_amount')];
                break;

            case 'area_mkt_payment_list':
                $q = Sale::with('areaMkt')->where('mkt_commission_amount', '>', 0)->orderBy('sale_date', 'desc');
                if ($from) {
                    $q->whereDate('sale_date', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('sale_date', '<=', $to);
                }
                $rows = $q->get();
                $summary = ['commission' => $rows->sum('mkt_commission_amount')];
                break;

            case 'customer_due_payment_list':
                $rows = Sale::where('due_amount', '>', 0)->orderBy('sale_date', 'desc')->get();
                $summary = ['total' => $rows->sum('total_amount'), 'paid' => $rows->sum('paid_amount'), 'due' => $rows->sum('due_amount')];
                break;

            case 'supplier_due_payment_list':
                $rows = Purchase::where('due_amount', '>', 0)->orderBy('purchase_date', 'desc')->get();
                $summary = ['total' => $rows->sum('purchase_price'), 'paid' => $rows->sum('paid_amount'), 'due' => $rows->sum('due_amount')];
                break;

            case 'field_inquiry_report':
                $q = FieldInquiry::orderBy('id', 'desc');
                if (in_array($inquiryFilter, ['new_demand_all', 'upazila_new_demand', 'district_new_demand', 'division_new_demand'], true)) {
                    $q->whereNotNull('new_demand')->where('new_demand', '!=', '')->where('new_demand', '!=', '-');
                }
                if (in_array($inquiryFilter, ['reagent_price_all', 'upazila_reagent_price', 'district_reagent_price', 'division_reagent_price'], true)) {
                    $q->where(function ($sub) {
                        $sub->whereNotNull('reagent_purchase_price')->where('reagent_purchase_price', '!=', '')
                            ->orWhereNotNull('price_items');
                    });
                }
                if ($keyword !== '') {
                    $like = "%{$keyword}%";
                    $q->where(function ($sub) use ($inquiryFilter, $like) {
                        match ($inquiryFilter) {
                            'new_demand' => $sub->where('new_demand', 'like', $like),
                            'new_demand_all' => $sub->where('new_demand', 'like', $like)->orWhere('hospital_name', 'like', $like)->orWhere('upazila', 'like', $like)->orWhere('district', 'like', $like),
                            'upazila_list', 'upazila_new_demand', 'upazila_reagent_price' => $sub->where('upazila', 'like', $like),
                            'district_list', 'district_new_demand', 'district_reagent_price' => $sub->where('district', 'like', $like),
                            'division_list', 'division_new_demand', 'division_reagent_price' => $sub->where('division', 'like', $like),
                            'customer_name' => $sub->where('hospital_name', 'like', $like)->orWhere('manager_phone', 'like', $like)->orWhere('tech_phone', 'like', $like),
                            'products_name' => $sub->where('category', 'like', $like),
                            'brand' => $sub->where('brand', 'like', $like),
                            'model' => $sub->where('model', 'like', $like),
                            'tech_name_number' => $sub->where('tech_name', 'like', $like)->orWhere('tech_phone', 'like', $like),
                            'manager_name_number' => $sub->where('manager_name', 'like', $like)->orWhere('manager_phone', 'like', $like),
                            default => $sub->where('hospital_name', 'like', $like)
                                ->orWhere('upazila', 'like', $like)
                                ->orWhere('district', 'like', $like)
                                ->orWhere('division', 'like', $like)
                                ->orWhere('category', 'like', $like)
                                ->orWhere('brand', 'like', $like)
                                ->orWhere('model', 'like', $like)
                                ->orWhere('new_demand', 'like', $like)
                                ->orWhere('manager_name', 'like', $like)
                                ->orWhere('manager_phone', 'like', $like)
                                ->orWhere('tech_name', 'like', $like)
                                ->orWhere('tech_phone', 'like', $like),
                        };
                    });
                }
                $allRows = $q->get();
                $grouped = $allRows->groupBy(fn ($r) => $r->inquiry_group_id ?: ('single-' . $r->id));
                $page = \Illuminate\Pagination\Paginator::resolveCurrentPage();
                $perPage = 10;
                $slicedGroups = $grouped->slice(($page - 1) * $perPage, $perPage);
                $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
                    $slicedGroups,
                    $grouped->count(),
                    $perPage,
                    $page,
                    ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => request()->query()]
                );
                $rows = $slicedGroups->flatten(1);
                $summary = ['paginator' => $paginator, 'group_count' => $grouped->count()];
                break;

            case 'sales':
            default:
                $q = Sale::orderBy('sale_date', 'desc');
                if ($from) {
                    $q->whereDate('sale_date', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('sale_date', '<=', $to);
                }
                if ($keyword !== '') {
                    $q->where(fn ($sub) => $sub->where('invoice_no', 'like', "%{$keyword}%")
                        ->orWhere('customer_name', 'like', "%{$keyword}%")
                        ->orWhere('product_name', 'like', "%{$keyword}%"));
                }
                $rows = $q->get();
                $summary = [
                    'total' => $rows->sum('total_amount'),
                    'paid' => $rows->sum('paid_amount'),
                    'due' => $rows->sum('due_amount'),
                    'commission' => $rows->sum(fn ($r) => $r->mkt_commission_amount + $r->rffm_commission_amount + $r->rfft_commission_amount),
                ];
                break;
        }

        return compact('rows', 'summary');
    }

    /**
     * Convert numeric Taka amount into words for printable invoices.
     */
    protected function numberToWords(float $number): string
    {
        $whole = (int) floor($number);
        if ($whole === 0) {
            return 'Zero Only';
        }

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $convertLessThanThousand = function (int $n) use ($ones, $tens): string {
            $str = '';
            if ($n >= 100) {
                $str .= $ones[(int) floor($n / 100)] . ' Hundred ';
                $n %= 100;
            }
            if ($n >= 20) {
                $str .= $tens[(int) floor($n / 10)] . ' ';
                $n %= 10;
            }
            if ($n > 0) {
                $str .= $ones[$n] . ' ';
            }
            return trim($str);
        };

        $parts = [];
        if ($whole >= 10000000) {
            $parts[] = $convertLessThanThousand((int) floor($whole / 10000000)) . ' Crore';
            $whole %= 10000000;
        }
        if ($whole >= 100000) {
            $parts[] = $convertLessThanThousand((int) floor($whole / 100000)) . ' Lakh';
            $whole %= 100000;
        }
        if ($whole >= 1000) {
            $parts[] = $convertLessThanThousand((int) floor($whole / 1000)) . ' Thousand';
            $whole %= 1000;
        }
        if ($whole > 0) {
            $parts[] = $convertLessThanThousand($whole);
        }

        return trim(implode(' ', $parts)) . ' Only';
    }
}
