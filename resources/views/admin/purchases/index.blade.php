@extends('layouts.admin')

@section('title', 'Purchases & Procurement • DIARAX Admin')
@section('page_title', 'Purchases')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-slate-900">Purchases &amp; Supplier Bills</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage product purchases, expiry, warranty, supplier bills, payment modes (Cash / Due / Bank / bKash), and product images</p>
        </div>
        <button type="button" onclick="document.getElementById('addPurchaseModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Purchase</span>
        </button>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Purchase (Tk)</span>
            <div class="text-2xl font-bold font-heading text-slate-900 mt-1">{{ number_format($totalPurchasesAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">All recorded bills</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Total Paid (Tk)</span>
            <div class="text-2xl font-bold font-heading text-emerald-700 mt-1">{{ number_format($totalPaidAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">Cash / Bank / bKash</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Supplier Due (Tk)</span>
            <div class="text-2xl font-bold font-heading text-rose-700 mt-1">{{ number_format($totalDueAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">Payable balance</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Today Purchases</span>
            <div class="text-2xl font-bold font-heading text-blue-700 mt-1">{{ $todayPurchasesCount }}</div>
            <span class="text-[11px] text-slate-500">{{ now()->format('d M Y') }}</span>
        </div>
    </div>

    <!-- Search -->
    <form method="GET" action="{{ route('admin.purchases.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Product Code, Name, Supplier Bill No, Brand, Model, or Supplier..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.purchases.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <!-- Purchases Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4">Bill No &amp; Date</th>
                        <th class="py-3 px-4">Product &amp; Specs</th>
                        <th class="py-3 px-4">Qty / Warranty / Expiry</th>
                        <th class="py-3 px-4">Supplier</th>
                        <th class="py-3 px-4">Price / Paid / Due (Tk)</th>
                        <th class="py-3 px-4">Payment Mode</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($purchases as $purchase)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($purchases->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center">
                                    @if($purchase->image)
                                        <img src="{{ $purchase->image }}" alt="{{ $purchase->product_name }}" class="w-full h-full object-contain">
                                    @else
                                        <span class="text-[10px] text-slate-400">No Img</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-mono font-bold text-blue-700">{{ $purchase->supplier_bill_no ?: 'N/A' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $purchase->purchase_date?->format('d M Y') }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $purchase->product_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $purchase->product_code }} &bull; {{ $purchase->brand_name }} {{ $purchase->model_name }} ({{ $purchase->origin_name }})</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold">{{ (int)$purchase->quantity == $purchase->quantity ? (int)$purchase->quantity : $purchase->quantity }} {{ $purchase->unit }}</div>
                                @if($purchase->warranty)
                                    <div class="text-[10px] text-emerald-700">Warranty: {{ $purchase->warranty }}</div>
                                @endif
                                @if($purchase->expiry_date)
                                    <div class="text-[10px] text-slate-500">Exp: {{ $purchase->expiry_date->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-medium">{{ $purchase->supplier_name ?: '-' }}</td>
                            <td class="py-3 px-4 font-mono">
                                <div class="font-bold text-slate-900">{{ number_format($purchase->purchase_price, 2) }}</div>
                                <div class="text-[10px] text-emerald-700">Paid: {{ number_format($purchase->paid_amount, 2) }}</div>
                                @if($purchase->due_amount > 0)
                                    <div class="text-[10px] text-rose-600 font-bold">Due: {{ number_format($purchase->due_amount, 2) }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $purchase->due_amount > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $purchase->payment_mode }}
                                </span>
                                @if($purchase->bank_name)
                                    <div class="text-[10px] text-slate-500 mt-0.5">{{ $purchase->bank_name }} ({{ $purchase->branch }})</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='openEditPurchaseModal(@json($purchase))' class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition cursor-pointer">Edit</button>
                                <form action="{{ route('admin.purchases.destroy', $purchase->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this purchase record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[11px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">No purchase entries recorded yet. Click "Add Purchase" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($purchases->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $purchases->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Purchase Modal -->
<div id="addPurchaseModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 860px; width: 95%; max-height: 92vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">ADD PURCHASE</h3>
            <button type="button" onclick="document.getElementById('addPurchaseModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.purchases.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="bg-blue-50/50 p-3.5 rounded-2xl border border-blue-100">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800 mb-1">Quick Fill from ERP Product (Optional)</label>
                    <select name="erp_product_id" onchange="fillPurchaseFromProduct(this)" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Select ERP Product to Auto-Fill --</option>
                        @foreach($erpProducts as $ep)
                            <option value="{{ $ep->id }}" data-product='@json($ep)'>{{ $ep->product_code }} — {{ $ep->product_name }} ({{ $ep->brand_name }} / {{ $ep->model_name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT TYPE *</label>
                        <input type="text" id="pur_type" name="product_type" value="BRAND NEW" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT CODE</label>
                        <input type="text" id="pur_code" name="product_code" placeholder="e.g. MTS-PTN-DHA-0001" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT NAME *</label>
                        <input type="text" id="pur_name" name="product_name" required placeholder="e.g. HEMATOLOGY ANALYZER -3 PART" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">QUANTITY *</label>
                        <input type="number" step="0.01" min="0.01" name="quantity" value="1" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">UNIT *</label>
                        <select id="pur_unit" name="unit" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                            <option value="UNIT">UNIT</option>
                            <option value="BOX">BOX</option>
                            <option value="PCS">PCS</option>
                            <option value="PER">PER</option>
                            <option value="PACKET">PACKET</option>
                            <option value="CARTON">CARTON</option>
                            <option value="JOB">JOB</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">EXPIRY DATE</label>
                        <input type="date" name="expiry_date" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT WARRANTY</label>
                        <input type="text" name="warranty" placeholder="e.g. 12 Dec 2027 (Machine/Parts)" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">BRAND NAME</label>
                        <input type="text" id="pur_brand" name="brand_name" placeholder="e.g. DIARAX" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">MODEL NAME</label>
                        <input type="text" id="pur_model" name="model_name" placeholder="e.g. CELL MASTER-3" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">ORIGIN NAME</label>
                        <input type="text" id="pur_origin" name="origin_name" placeholder="e.g. S. KOREA" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME</label>
                        <select id="pur_supplier" name="supplier_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->supplier_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER BILL NO</label>
                        <input type="text" name="supplier_bill_no" placeholder="e.g. MST-1223" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PURCHASE PRICE (TK) *</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" required placeholder="200000" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PURCHASE DATE</label>
                        <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-800">Payment Mode &amp; Bank Details</div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAYMENT MODE *</label>
                            <select name="payment_mode" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="CASH">CASH</option>
                                <option value="DUE">DUE</option>
                                <option value="BANK PAYMENT">BANK PAYMENT</option>
                                <option value="bKash">bKash</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">BANK NAME</label>
                            <input type="text" name="bank_name" placeholder="Bank / bKash" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">BRANCH</label>
                            <input type="text" name="branch" placeholder="Branch Name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAID AMOUNT (TK)</label>
                            <input type="number" step="0.01" min="0" name="paid_amount" placeholder="Auto if blank" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAYMENT DATE</label>
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Purchase / Product Image</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 1: Upload File</span>
                            <input type="hidden" name="image_base64" id="add_pur_b64" value="">
                            <input type="file" name="image_file" accept="image/*" onchange="purCompressImage(this, 'add_pur_b64')" class="block w-full text-xs text-slate-500">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 2: Image URL</span>
                            <input type="text" name="image_url" placeholder="https://... (inherits product image if blank)" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('addPurchaseModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save Purchase</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Purchase Modal -->
<div id="editPurchaseModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 860px; width: 95%; max-height: 92vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">Edit Purchase</h3>
            <button type="button" onclick="document.getElementById('editPurchaseModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form id="editPurchaseForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT TYPE *</label>
                        <input type="text" id="epur_type" name="product_type" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT CODE</label>
                        <input type="text" id="epur_code" name="product_code" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT NAME *</label>
                        <input type="text" id="epur_name" name="product_name" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">QUANTITY *</label>
                        <input type="number" step="0.01" min="0.01" id="epur_qty" name="quantity" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">UNIT *</label>
                        <select id="epur_unit" name="unit" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                            <option value="UNIT">UNIT</option>
                            <option value="BOX">BOX</option>
                            <option value="PCS">PCS</option>
                            <option value="PER">PER</option>
                            <option value="PACKET">PACKET</option>
                            <option value="CARTON">CARTON</option>
                            <option value="JOB">JOB</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">EXPIRY DATE</label>
                        <input type="date" id="epur_exp" name="expiry_date" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT WARRANTY</label>
                        <input type="text" id="epur_warranty" name="warranty" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">BRAND NAME</label>
                        <input type="text" id="epur_brand" name="brand_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">MODEL NAME</label>
                        <input type="text" id="epur_model" name="model_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">ORIGIN NAME</label>
                        <input type="text" id="epur_origin" name="origin_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME</label>
                        <select id="epur_sup" name="supplier_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->supplier_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER BILL NO</label>
                        <input type="text" id="epur_bill" name="supplier_bill_no" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PURCHASE PRICE (TK) *</label>
                        <input type="number" step="0.01" min="0" id="epur_price" name="purchase_price" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PURCHASE DATE</label>
                        <input type="date" id="epur_date" name="purchase_date" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-800">Payment Mode &amp; Bank Details</div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAYMENT MODE *</label>
                            <select id="epur_pmode" name="payment_mode" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="CASH">CASH</option>
                                <option value="DUE">DUE</option>
                                <option value="BANK PAYMENT">BANK PAYMENT</option>
                                <option value="bKash">bKash</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">BANK NAME</label>
                            <input type="text" id="epur_bank" name="bank_name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">BRANCH</label>
                            <input type="text" id="epur_branch" name="branch" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAID AMOUNT (TK)</label>
                            <input type="number" step="0.01" min="0" id="epur_paid" name="paid_amount" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PAYMENT DATE</label>
                            <input type="date" id="epur_pdate" name="payment_date" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Update Image</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 1: Upload File</span>
                            <input type="hidden" name="image_base64" id="edit_pur_b64" value="">
                            <input type="file" name="image_file" accept="image/*" onchange="purCompressImage(this, 'edit_pur_b64')" class="block w-full text-xs text-slate-500">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 2: Image URL</span>
                            <input type="text" name="image_url" placeholder="Leave blank to keep current" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('editPurchaseModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Update Purchase</button>
            </div>
        </form>
    </div>
</div>

<script>
    function fillPurchaseFromProduct(sel) {
        const opt = sel.options[sel.selectedIndex];
        const raw = opt.getAttribute('data-product');
        if (!raw) return;
        const p = JSON.parse(raw);
        document.getElementById('pur_type').value = p.product_type || 'BRAND NEW';
        document.getElementById('pur_code').value = p.product_code || '';
        document.getElementById('pur_name').value = p.product_name || '';
        document.getElementById('pur_unit').value = p.unit || 'UNIT';
        document.getElementById('pur_brand').value = p.brand_name || '';
        document.getElementById('pur_model').value = p.model_name || '';
        document.getElementById('pur_origin').value = p.origin_name || '';
        if (p.supplier_id) document.getElementById('pur_supplier').value = p.supplier_id;
    }

    function purCompressImage(input, b64Id) {
        const b64 = document.getElementById(b64Id);
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            if (['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
                const img = new Image();
                img.onload = function() {
                    const maxDim = 1400;
                    let w = img.width, h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w >= h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                        else { w = Math.round((w * maxDim) / h); h = maxDim; }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w; canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    const outType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
                    const dataUrl = canvas.toDataURL(outType, 0.85);
                    if (b64 && dataUrl.startsWith('data:image/')) {
                        b64.value = dataUrl;
                        input.value = '';
                    }
                };
                img.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }

    function openEditPurchaseModal(p) {
        document.getElementById('editPurchaseForm').action = '/admin/purchases/' + p.id;
        document.getElementById('epur_type').value = p.product_type || 'BRAND NEW';
        document.getElementById('epur_code').value = p.product_code || '';
        document.getElementById('epur_name').value = p.product_name || '';
        document.getElementById('epur_qty').value = p.quantity ?? 1;
        document.getElementById('epur_unit').value = p.unit || 'UNIT';
        document.getElementById('epur_exp').value = p.expiry_date ? p.expiry_date.substring(0, 10) : '';
        document.getElementById('epur_warranty').value = p.warranty || '';
        document.getElementById('epur_brand').value = p.brand_name || '';
        document.getElementById('epur_model').value = p.model_name || '';
        document.getElementById('epur_origin').value = p.origin_name || '';
        document.getElementById('epur_sup').value = p.supplier_id || '';
        document.getElementById('epur_bill').value = p.supplier_bill_no || '';
        document.getElementById('epur_price').value = p.purchase_price ?? 0;
        document.getElementById('epur_date').value = p.purchase_date ? p.purchase_date.substring(0, 10) : '';
        document.getElementById('epur_pmode').value = p.payment_mode || 'CASH';
        document.getElementById('epur_bank').value = p.bank_name || '';
        document.getElementById('epur_branch').value = p.branch || '';
        document.getElementById('epur_paid').value = p.paid_amount ?? 0;
        document.getElementById('epur_pdate').value = p.payment_date ? p.payment_date.substring(0, 10) : '';
        document.getElementById('edit_pur_b64').value = '';
        document.getElementById('editPurchaseModal').classList.remove('hidden');
    }
</script>
@endsection
