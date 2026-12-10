@extends('layouts.admin')

@section('title', 'Global Search Option • DIARAX Admin')
@section('page_title', 'Search Option Center')

@section('content')
<div class="space-y-6">
    <!-- Search Filter Box -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs">
        <h2 class="font-heading text-lg font-bold text-slate-900 mb-1">SEARCH OPTION</h2>
        <p class="text-xs text-slate-500 mb-4">Search across Invoices, Customers, Area MKT/RFFM/RFFT, Suppliers, Products, Brands, Models, and Field Inquiries</p>

        <form method="GET" action="{{ route('admin.erp.search') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">SELECT OPTION</label>
                <select name="option" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                    <option value="all" {{ $option === 'all' ? 'selected' : '' }}>ALL FIELDS</option>
                    <option value="invoice_no" {{ $option === 'invoice_no' ? 'selected' : '' }}>INVOICE NO</option>
                    <option value="customer_name" {{ $option === 'customer_name' ? 'selected' : '' }}>CUSTOMER NAME</option>
                    <option value="customer_id" {{ $option === 'customer_id' ? 'selected' : '' }}>CUSTOMER ID</option>
                    <option value="area_rffm" {{ $option === 'area_rffm' ? 'selected' : '' }}>AREA RFFM</option>
                    <option value="area_rfft" {{ $option === 'area_rfft' ? 'selected' : '' }}>AREA RFFT</option>
                    <option value="area_mkt" {{ $option === 'area_mkt' ? 'selected' : '' }}>AREA MKT</option>
                    <option value="supplier" {{ $option === 'supplier' ? 'selected' : '' }}>SUPPLIER</option>
                    <option value="product_name" {{ $option === 'product_name' ? 'selected' : '' }}>PRODUCTS NAME</option>
                    <option value="product_code" {{ $option === 'product_code' ? 'selected' : '' }}>PRODUCT CODE</option>
                    <option value="brand" {{ $option === 'brand' ? 'selected' : '' }}>BRAND</option>
                    <option value="model" {{ $option === 'model' ? 'selected' : '' }}>MODEL</option>
                    <option value="contact_number" {{ $option === 'contact_number' ? 'selected' : '' }}>CONTACT NUMBER</option>
                </select>
            </div>
            <div class="md:col-span-6">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">SEARCH KEYWORD / NAME / CODE / NUMBER</label>
                <input type="text" name="q" value="{{ $term }}" required placeholder="e.g. MD. RAHAMAN, 01911113162, BT-261105000001, BAR-HAA-MAP..." class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none">
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                    Search Now
                </button>
            </div>
        </form>
    </div>

    @if($term !== '')
        <!-- Sales Matches -->
        @if($salesResults->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800">Sales &amp; Invoices Matches ({{ $salesResults->count() }})</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/50 text-[10px] uppercase text-slate-500 border-b">
                            <tr>
                                <th class="py-2.5 px-4">Invoice No</th>
                                <th class="py-2.5 px-4">Customer</th>
                                <th class="py-2.5 px-4">Area MKT / RFFM / RFFT</th>
                                <th class="py-2.5 px-4">Product / Brand / Model</th>
                                <th class="py-2.5 px-4">Total (Tk)</th>
                                <th class="py-2.5 px-4 text-right">Print</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($salesResults as $s)
                                <tr>
                                    <td class="py-2.5 px-4 font-mono font-bold text-blue-700">{{ $s->invoice_no }}</td>
                                    <td class="py-2.5 px-4">{{ $s->customer_name }} ({{ $s->customer_code }})</td>
                                    <td class="py-2.5 px-4 font-mono text-[11px]">{{ $s->area_mkt_code }} / {{ $s->area_rffm_code }} / {{ $s->area_rfft_code }}</td>
                                    <td class="py-2.5 px-4">{{ $s->product_name }} &bull; {{ $s->brand_name }} {{ $s->model_name }}</td>
                                    <td class="py-2.5 px-4 font-mono font-bold">{{ number_format($s->total_amount, 2) }}</td>
                                    <td class="py-2.5 px-4 text-right"><a href="{{ route('admin.sales.invoice', $s->id) }}" target="_blank" class="text-blue-700 font-bold hover:underline">Invoice &rarr;</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Purchases Matches -->
        @if($purchaseResults->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800">Purchase Matches ({{ $purchaseResults->count() }})</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/50 text-[10px] uppercase text-slate-500 border-b">
                            <tr>
                                <th class="py-2.5 px-4">Bill No</th>
                                <th class="py-2.5 px-4">Supplier</th>
                                <th class="py-2.5 px-4">Product / Code / Brand / Model</th>
                                <th class="py-2.5 px-4">Price (Tk)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($purchaseResults as $p)
                                <tr>
                                    <td class="py-2.5 px-4 font-mono font-bold text-blue-700">{{ $p->supplier_bill_no }}</td>
                                    <td class="py-2.5 px-4">{{ $p->supplier_name }}</td>
                                    <td class="py-2.5 px-4">{{ $p->product_name }} ({{ $p->product_code }}) &bull; {{ $p->brand_name }} {{ $p->model_name }}</td>
                                    <td class="py-2.5 px-4 font-mono font-bold">{{ number_format($p->purchase_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Customers, Area Agents, Suppliers, ERP Products, Field Inquiries -->
        @if($customerResults->isNotEmpty() || $agentResults->isNotEmpty() || $supplierResults->isNotEmpty() || $productResults->isNotEmpty() || $fieldInquiryResults->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @if($customerResults->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                        <h3 class="font-bold text-xs uppercase text-slate-700">Customers ({{ $customerResults->count() }})</h3>
                        @foreach($customerResults as $c)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="font-bold text-slate-900">{{ $c->customer_name }} <span class="font-mono text-blue-700">({{ $c->customer_id }})</span></div>
                                <div class="text-slate-500">{{ $c->contact_person }} &bull; {{ $c->contact_number }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($agentResults->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                        <h3 class="font-bold text-xs uppercase text-slate-700">Area MKT / RFFM / RFFT ({{ $agentResults->count() }})</h3>
                        @foreach($agentResults as $a)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="font-bold text-slate-900">[{{ strtoupper($a->type) }}] {{ $a->name }} <span class="font-mono text-blue-700">({{ $a->code }})</span></div>
                                <div class="text-slate-500">{{ $a->designation }} &bull; {{ $a->contact_number }} &bull; {{ $a->formattedCommission() }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($supplierResults->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                        <h3 class="font-bold text-xs uppercase text-slate-700">Suppliers ({{ $supplierResults->count() }})</h3>
                        @foreach($supplierResults as $sup)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="font-bold text-slate-900">{{ $sup->supplier_name }} <span class="font-mono text-blue-700">({{ $sup->supplier_id }})</span></div>
                                <div class="text-slate-500">{{ $sup->contact_person }} &bull; {{ $sup->contact_number }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($productResults->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                        <h3 class="font-bold text-xs uppercase text-slate-700">ERP Products ({{ $productResults->count() }})</h3>
                        @foreach($productResults as $pr)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="font-bold text-slate-900">{{ $pr->product_name }} <span class="font-mono text-blue-700">({{ $pr->product_code }})</span></div>
                                <div class="text-slate-500">{{ $pr->brand_name }} &bull; {{ $pr->model_name }} &bull; {{ $pr->supplier_name }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if($salesResults->isEmpty() && $purchaseResults->isEmpty() && $customerResults->isEmpty() && $agentResults->isEmpty() && $supplierResults->isEmpty() && $productResults->isEmpty() && $fieldInquiryResults->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-400 text-xs">
                No matching records found for "<strong>{{ $term }}</strong>".
            </div>
        @endif
    @endif
</div>
@endsection
