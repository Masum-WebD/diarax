@extends('layouts.admin')

@section('title', 'Sales & Invoices • DIARAX Admin')
@section('page_title', 'Sales')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-slate-900">Sales, Commissions &amp; Customer Invoices</h2>
            <p class="text-xs text-slate-500 mt-0.5">Create sales with Customer &amp; Referral auto-fill, referral or product-wise commission (% or Fixed), and printable Invoice &amp; Warranty</p>
        </div>
        <button type="button" onclick="document.getElementById('addSaleModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Sale / Invoice</span>
        </button>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Sales (Tk)</span>
            <div class="text-2xl font-bold font-heading text-slate-900 mt-1">{{ number_format($totalSalesAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">All invoices</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Collected (Tk)</span>
            <div class="text-2xl font-bold font-heading text-emerald-700 mt-1">{{ number_format($totalPaidAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">Cash / Bank / bKash</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Customer Due (Tk)</span>
            <div class="text-2xl font-bold font-heading text-rose-700 mt-1">{{ number_format($totalDueAmount, 2) }}</div>
            <span class="text-[11px] text-slate-500">Receivable balance</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Total Commissions (Tk)</span>
            <div class="text-2xl font-bold font-heading text-blue-700 mt-1">{{ number_format($totalCommission, 2) }}</div>
            <span class="text-[11px] text-slate-500">MKT + RFFM + RFFT</span>
        </div>
    </div>

    <!-- Search -->
    <form method="GET" action="{{ route('admin.sales.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Invoice No, Customer ID/Name, Area MKT/RFFM/RFFT ID, Product Code, Brand, Model..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.sales.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <!-- Sales Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4">Invoice &amp; Date</th>
                        <th class="py-3 px-4">Customer &amp; Referrals</th>
                        <th class="py-3 px-4">Product &amp; Qty</th>
                        <th class="py-3 px-4">Amount / Paid / Due</th>
                        <th class="py-3 px-4">Commission</th>
                        <th class="py-3 px-4 text-right">Actions &amp; Prints</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($sales->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center">
                                    @if($sale->image)
                                        <img src="{{ $sale->image }}" alt="{{ $sale->product_name }}" class="w-full h-full object-contain">
                                    @else
                                        <span class="text-[10px] text-slate-400">No Img</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-mono font-bold text-blue-700">{{ $sale->invoice_no }}</div>
                                <div class="text-[11px] text-slate-500">{{ $sale->sale_date?->format('d M Y') }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $sale->customer_name }}</div>
                                <div class="text-[10px] font-mono text-slate-500">{{ $sale->customer_code }}</div>
                                <div class="flex flex-wrap gap-1 mt-1 text-[9px] font-mono">
                                    @if($sale->area_mkt_code)<span class="px-1.5 py-0.2 rounded bg-indigo-50 text-indigo-700">MKT: {{ $sale->area_mkt_code }}</span>@endif
                                    @if($sale->area_rffm_code)<span class="px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-700">RFFM: {{ $sale->area_rffm_code }}</span>@endif
                                    @if($sale->area_rfft_code)<span class="px-1.5 py-0.2 rounded bg-amber-50 text-amber-700">RFFT: {{ $sale->area_rfft_code }}</span>@endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-800">{{ $sale->product_name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $sale->product_code }} &bull; {{ (int)$sale->quantity == $sale->quantity ? (int)$sale->quantity : $sale->quantity }} {{ $sale->unit }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono">
                                <div class="font-bold text-slate-900">{{ number_format($sale->total_amount, 2) }}</div>
                                <div class="text-[10px] text-emerald-700">Paid: {{ number_format($sale->paid_amount, 2) }} ({{ $sale->payment_mode }})</div>
                                @if($sale->due_amount > 0)
                                    <div class="text-[10px] text-rose-600 font-bold">Due: {{ number_format($sale->due_amount, 2) }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[10px] font-mono">
                                <span class="px-1.5 py-0.5 rounded font-sans font-bold uppercase {{ $sale->commission_mode === 'product_wise' ? 'bg-purple-50 text-purple-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $sale->commission_mode === 'product_wise' ? 'Product-Wise' : 'Referral Default' }}
                                </span>
                                <div class="mt-1 space-y-0.5 text-slate-600">
                                    @if($sale->mkt_commission_amount > 0)<div>MKT: {{ number_format($sale->mkt_commission_amount, 2) }}</div>@endif
                                    @if($sale->rffm_commission_amount > 0)<div>RFFM: {{ number_format($sale->rffm_commission_amount, 2) }}</div>@endif
                                    @if($sale->rfft_commission_amount > 0)<div>RFFT: {{ number_format($sale->rfft_commission_amount, 2) }}</div>@endif
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.sales.invoice', $sale->id) }}" target="_blank" class="px-2 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold transition inline-block">Invoice</a>
                                <a href="{{ route('admin.sales.warranty', $sale->id) }}" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold transition inline-block">Warranty</a>
                                <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete sale {{ $sale->invoice_no }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[10px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">No sales invoices created yet. Click "Add Sale / Invoice" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sales->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $sales->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Sale Modal -->
<div id="addSaleModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-5xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 920px; width: 95%; max-height: 92vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">ADD SALE &amp; GENERATE INVOICE</h3>
            <button type="button" onclick="document.getElementById('addSaleModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.sales.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Row 1: Invoice & Customer Select -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">INVOICE NO *</label>
                        <input type="text" name="invoice_no" value="{{ $nextInvoiceNo }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SELECT CUSTOMER (AUTO-FILL)</label>
                        <select name="customer_id" onchange="fillSaleCustomer(this)" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" data-cust='@json($cust)'>{{ $cust->customer_id }} — {{ $cust->customer_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SALE DATE</label>
                        <input type="date" name="sale_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                    </div>
                </div>

                <!-- Row 2: Customer Details & Referrals -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CUSTOMER ID</label>
                        <input type="text" id="sale_cust_code" name="customer_code" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CUSTOMER NAME *</label>
                        <input type="text" id="sale_cust_name" name="customer_name" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CONTACT PERSON</label>
                        <input type="text" id="sale_cust_person" name="contact_person" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CONTACT NUMBER</label>
                        <input type="text" id="sale_cust_phone" name="contact_number" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CUSTOMER ADDRESS</label>
                        <input type="text" id="sale_cust_address" name="customer_address" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA MKT ID</label>
                        <select id="sale_mkt_id" name="area_mkt_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- None --</option>
                            @foreach($mktAgents as $a)
                                <option value="{{ $a->id }}">{{ $a->code }} ({{ $a->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFM ID</label>
                        <select id="sale_rffm_id" name="area_rffm_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- None --</option>
                            @foreach($rffmAgents as $a)
                                <option value="{{ $a->id }}">{{ $a->code }} ({{ $a->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFT ID</label>
                        <select id="sale_rfft_id" name="area_rfft_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- None --</option>
                            @foreach($rfftAgents as $a)
                                <option value="{{ $a->id }}">{{ $a->code }} ({{ $a->name }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Product Selection -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800">Product Details</span>
                        <select name="erp_product_id" onchange="fillSaleProduct(this)" class="sm:w-80 px-3 py-1.5 text-xs rounded-xl border border-slate-300 bg-white">
                            <option value="">-- Auto-Fill from ERP Product --</option>
                            @foreach($erpProducts as $ep)
                                <option value="{{ $ep->id }}" data-prod='@json($ep)'>{{ $ep->product_code }} — {{ $ep->product_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PRODUCT TYPE *</label>
                            <input type="text" id="sale_prod_type" name="product_type" value="BRAND NEW" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PRODUCT CODE</label>
                            <input type="text" id="sale_prod_code" name="product_code" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">PRODUCT NAME *</label>
                            <input type="text" id="sale_prod_name" name="product_name" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">SERIAL NO (SN)</label>
                            <input type="text" name="serial_no" placeholder="e.g. SN-2026-01" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">BRAND NAME</label>
                            <input type="text" id="sale_prod_brand" name="brand_name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">MODEL NAME</label>
                            <input type="text" id="sale_prod_model" name="model_name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">ORIGIN NAME</label>
                            <input type="text" id="sale_prod_origin" name="origin_name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">QUANTITY *</label>
                            <input type="number" step="0.01" min="0.01" id="sale_qty" name="quantity" value="1" required oninput="recalcSaleTotal()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">UNIT *</label>
                            <select id="sale_unit" name="unit" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="UNIT">UNIT</option>
                                <option value="BOX">BOX</option>
                                <option value="PCS">PCS</option>
                                <option value="PER">PER</option>
                                <option value="PACKET">PACKET</option>
                                <option value="CARTON">CARTON</option>
                                <option value="JOB">JOB</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing, Warranty & Payment -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">UNIT PRICE (TK) *</label>
                        <input type="number" step="0.01" min="0" id="sale_unit_price" name="unit_price" required oninput="recalcSaleTotal()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">DISCOUNT (TK)</label>
                        <input type="number" step="0.01" min="0" id="sale_discount" name="discount" value="0" oninput="recalcSaleTotal()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">TOTAL AMOUNT (TK)</label>
                        <input type="text" id="sale_total_preview" readonly value="0.00" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-100 font-mono font-bold text-blue-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">PAID AMOUNT (TK)</label>
                        <input type="number" step="0.01" min="0" name="paid_amount" placeholder="Auto if blank" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">PAYMENT MODE *</label>
                        <select name="payment_mode" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                            <option value="CASH">CASH</option>
                            <option value="DUE">DUE</option>
                            <option value="BANK PAYMENT">BANK PAYMENT</option>
                            <option value="bKash">bKash</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">BANK NAME</label>
                        <input type="text" name="bank_name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">BRANCH</label>
                        <input type="text" name="branch" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">WARRANTY (E.G. 15 MONTHS)</label>
                        <input type="text" name="warranty" placeholder="Only Machine or Parts" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">WARRANTY START DATE</label>
                        <input type="date" name="warranty_start_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">WARRANTY EXPIRES ON</label>
                        <input type="date" name="warranty_end_date" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>

                <!-- Commission Mode: Referral Default OR Product-Wise Custom -->
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-emerald-900">Commission Calculation Mode</div>
                            <div class="text-[10px] text-emerald-700">Use Customer's Referral default (% / Fixed) OR override with Product-Wise commission for this sale</div>
                        </div>
                        <select id="sale_comm_mode" name="commission_mode" onchange="toggleProductWiseCommission()" class="px-3 py-2 text-xs rounded-xl border border-emerald-300 bg-white font-bold text-emerald-900">
                            <option value="referral_default">Use Referral Default (Area MKT / RFFM / RFFT)</option>
                            <option value="product_wise">Custom Product-Wise Commission</option>
                        </select>
                    </div>

                    <div id="productWiseCommBox" class="hidden grid grid-cols-1 md:grid-cols-3 gap-3 pt-2">
                        <div class="p-3 bg-white rounded-xl border border-emerald-200 space-y-2">
                            <div class="text-[11px] font-bold text-indigo-700">AREA MKT Commission</div>
                            <select name="mkt_commission_type" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Price (Taka)</option>
                            </select>
                            <input type="number" step="0.01" min="0" name="mkt_commission_value" value="0" placeholder="Value" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-emerald-200 space-y-2">
                            <div class="text-[11px] font-bold text-emerald-700">AREA RFFM Commission</div>
                            <select name="rffm_commission_type" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Price (Taka)</option>
                            </select>
                            <input type="number" step="0.01" min="0" name="rffm_commission_value" value="0" placeholder="Value" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-emerald-200 space-y-2">
                            <div class="text-[11px] font-bold text-amber-700">AREA RFFT Commission</div>
                            <select name="rfft_commission_type" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Price (Taka)</option>
                            </select>
                            <input type="number" step="0.01" min="0" name="rfft_commission_value" value="0" placeholder="Value" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Sale / Product Image</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 1: Upload File</span>
                            <input type="hidden" name="image_base64" id="add_sale_b64" value="">
                            <input type="file" name="image_file" accept="image/*" onchange="saleCompressImage(this, 'add_sale_b64')" class="block w-full text-xs text-slate-500">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 2: Image URL</span>
                            <input type="text" name="image_url" placeholder="https://... (inherits product image if blank)" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('addSaleModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save &amp; Create Invoice</button>
            </div>
        </form>
    </div>
</div>

<script>
    function fillSaleCustomer(sel) {
        const raw = sel.options[sel.selectedIndex].getAttribute('data-cust');
        if (!raw) return;
        const c = JSON.parse(raw);
        document.getElementById('sale_cust_code').value = c.customer_id || '';
        document.getElementById('sale_cust_name').value = c.customer_name || '';
        document.getElementById('sale_cust_address').value = c.customer_address || '';
        document.getElementById('sale_cust_person').value = c.contact_person || '';
        document.getElementById('sale_cust_phone').value = c.contact_number || '';
        document.getElementById('sale_mkt_id').value = c.area_mkt_id || '';
        document.getElementById('sale_rffm_id').value = c.area_rffm_id || '';
        document.getElementById('sale_rfft_id').value = c.area_rfft_id || '';
    }

    function fillSaleProduct(sel) {
        const raw = sel.options[sel.selectedIndex].getAttribute('data-prod');
        if (!raw) return;
        const p = JSON.parse(raw);
        document.getElementById('sale_prod_type').value = p.product_type || 'BRAND NEW';
        document.getElementById('sale_prod_code').value = p.product_code || '';
        document.getElementById('sale_prod_name').value = p.product_name || '';
        document.getElementById('sale_prod_brand').value = p.brand_name || '';
        document.getElementById('sale_prod_model').value = p.model_name || '';
        document.getElementById('sale_prod_origin').value = p.origin_name || '';
        document.getElementById('sale_unit').value = p.unit || 'UNIT';
    }

    function recalcSaleTotal() {
        const q = parseFloat(document.getElementById('sale_qty').value) || 0;
        const u = parseFloat(document.getElementById('sale_unit_price').value) || 0;
        const d = parseFloat(document.getElementById('sale_discount').value) || 0;
        const total = Math.max(0, (q * u) - d);
        document.getElementById('sale_total_preview').value = total.toFixed(2);
    }

    function toggleProductWiseCommission() {
        const mode = document.getElementById('sale_comm_mode').value;
        const box = document.getElementById('productWiseCommBox');
        if (mode === 'product_wise') {
            box.classList.remove('hidden');
        } else {
            box.classList.add('hidden');
        }
    }

    function saleCompressImage(input, b64Id) {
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
</script>
@endsection
