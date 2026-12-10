@extends('layouts.admin')

@section('title', 'Reports & Field Inquiry')
@section('page_title', 'Reports & Field Inquiry Center')

@section('content')
<div class="space-y-6">
    @php
        $reportLabels = [
            'sales' => 'SALES REPORT',
            'purchase' => 'PURCHASE REPORT',
            'today_purchase' => 'TODAY PURCHASE REPORT',
            'today_sales' => 'TODAY SALES REPORT',
            'product_warranty' => 'PRODUCT WARRANTY REPORT',
            'supplier_list' => 'SUPPLIER LIST',
            'supplier_name' => 'SUPPLIER NAME SEARCH',
            'customer_name' => 'CUSTOMER NAME SEARCH',
            'customer_list' => 'CUSTOMER LIST',
            'area_rffm_list' => 'AREA RFFM LIST (Manager)',
            'area_rffm_payment_list' => 'AREA RFFM PAYMENT LIST',
            'area_rfft_list' => 'AREA RFFT LIST (Technologist)',
            'area_rfft_payment_list' => 'AREA RFFT PAYMENT LIST',
            'area_mkt_list' => 'AREA MKT LIST (Company)',
            'area_mkt_payment_list' => 'AREA MKT PAYMENT LIST',
            'customer_due_payment_list' => 'CUSTOMER DUE PAYMENT LIST',
            'supplier_due_payment_list' => 'SUPPLIER DUE PAYMENT LIST',
            'field_inquiry_report' => 'FIELD INQUIRY REPORT (Hospital Machine List)',
        ];
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Report Generator</h3>
                <p class="text-xs text-slate-500">Select a report type, filter by date or keyword, and print or export PDF.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openFieldInquiryModal()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                    + Add Field Inquiry
                </button>
                <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['print' => 1])) }}" target="_blank"
                   class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition-colors">
                    Print / Save PDF
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Report Type</label>
                <select name="type" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                    @foreach($reportLabels as $key => $label)
                        <option value="{{ $key }}" {{ $reportType === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Keyword (Name / ID / District / Model)</label>
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Filter keyword..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div class="md:col-span-1">
                <button type="submit" class="w-full px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg">View</button>
            </div>
        </form>
    </div>

    @if(!empty($summary))
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Total Records</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $rows->count() }}</p>
            </div>
            @if(isset($summary['total']))
                <div class="bg-white rounded-xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Total Amount</p>
                    <p class="text-xl font-bold text-slate-900 mt-1">৳{{ number_format($summary['total'], 2) }}</p>
                </div>
            @endif
            @if(isset($summary['paid']))
                <div class="bg-white rounded-xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Total Paid</p>
                    <p class="text-xl font-bold text-emerald-600 mt-1">৳{{ number_format($summary['paid'], 2) }}</p>
                </div>
            @endif
            @if(isset($summary['due']))
                <div class="bg-white rounded-xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Total Due</p>
                    <p class="text-xl font-bold text-rose-600 mt-1">৳{{ number_format($summary['due'], 2) }}</p>
                </div>
            @endif
            @if(isset($summary['commission']))
                <div class="bg-white rounded-xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Total Commission</p>
                    <p class="text-xl font-bold text-indigo-600 mt-1">৳{{ number_format($summary['commission'], 2) }}</p>
                </div>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-semibold text-slate-900 text-sm">{{ $reportLabels[$reportType] ?? strtoupper($reportType) }} ({{ $rows->count() }})</h4>
            <span class="text-xs text-slate-500">Generated: {{ now()->format('d M Y, h:i A') }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase border-b border-slate-200">
                    @if(in_array($reportType, ['sales', 'today_sales', 'customer_due_payment_list']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Invoice No</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Product & Model</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Paid</th>
                            <th class="px-4 py-3">Due</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3 text-right">Print</th>
                        </tr>
                    @elseif(in_array($reportType, ['purchase', 'today_purchase', 'supplier_due_payment_list']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Supplier</th>
                            <th class="px-4 py-3">Product & Model</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Purchase Price</th>
                            <th class="px-4 py-3">Paid</th>
                            <th class="px-4 py-3">Due</th>
                            <th class="px-4 py-3">Mode</th>
                        </tr>
                    @elseif($reportType === 'product_warranty')
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Bill No</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Brand / Model</th>
                            <th class="px-4 py-3">Serial No</th>
                            <th class="px-4 py-3">Warranty</th>
                            <th class="px-4 py-3">Start</th>
                            <th class="px-4 py-3">Expires</th>
                            <th class="px-4 py-3 text-right">Certificate</th>
                        </tr>
                    @elseif(in_array($reportType, ['supplier_list', 'supplier_name']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Supplier ID</th>
                            <th class="px-4 py-3">Supplier Name</th>
                            <th class="px-4 py-3">Contact Person</th>
                            <th class="px-4 py-3">Contact Number</th>
                            <th class="px-4 py-3">Address</th>
                        </tr>
                    @elseif(in_array($reportType, ['customer_list', 'customer_name']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Customer ID</th>
                            <th class="px-4 py-3">Customer Name</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-4 py-3">AREA MKT ID</th>
                            <th class="px-4 py-3">AREA RFFM ID</th>
                            <th class="px-4 py-3">AREA RFFT ID</th>
                            <th class="px-4 py-3">Address</th>
                        </tr>
                    @elseif(in_array($reportType, ['area_rffm_list', 'area_rfft_list', 'area_mkt_list']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Agent ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Contact Number</th>
                            <th class="px-4 py-3">Commission Type</th>
                            <th class="px-4 py-3">Commission Value</th>
                            <th class="px-4 py-3">Designation</th>
                        </tr>
                    @elseif(in_array($reportType, ['area_rffm_payment_list', 'area_rfft_payment_list', 'area_mkt_payment_list']))
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Sale Date</th>
                            <th class="px-4 py-3">Invoice No</th>
                            <th class="px-4 py-3">Agent</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Sale Total</th>
                            <th class="px-4 py-3">Commission Amount</th>
                        </tr>
                    @elseif($reportType === 'field_inquiry_report')
                        <tr>
                            <th class="px-4 py-3">SL</th>
                            <th class="px-4 py-3">Hospital / Clinic Name & Address</th>
                            <th class="px-4 py-3">Upazila / District / Division</th>
                            <th class="px-4 py-3">Manager</th>
                            <th class="px-4 py-3">Category / Brand / Origin / Model</th>
                            <th class="px-4 py-3">Qty & Year</th>
                            <th class="px-4 py-3">Purchase / Reagent Price</th>
                            <th class="px-4 py-3">New Demand</th>
                            <th class="px-4 py-3">Tech Name & Number</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    @endif
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $idx => $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-600">{{ $idx + 1 }}</td>
                            @if(in_array($reportType, ['sales', 'today_sales', 'customer_due_payment_list']))
                                <td class="px-4 py-3">{{ optional($row->sale_date)->format('d-m-Y') }}</td>
                                <td class="px-4 py-3 font-mono font-semibold text-sky-700">{{ $row->invoice_no }}</td>
                                <td class="px-4 py-3">{{ $row->customer_name }} <span class="text-slate-400">({{ $row->customer_code }})</span></td>
                                <td class="px-4 py-3">{{ $row->product_name }} <span class="text-slate-400">{{ $row->model_name }}</span></td>
                                <td class="px-4 py-3">{{ $row->quantity }} {{ $row->unit }}</td>
                                <td class="px-4 py-3 font-semibold">৳{{ number_format($row->total_amount, 2) }}</td>
                                <td class="px-4 py-3 text-emerald-600">৳{{ number_format($row->paid_amount, 2) }}</td>
                                <td class="px-4 py-3 text-rose-600 font-semibold">৳{{ number_format($row->due_amount, 2) }}</td>
                                <td class="px-4 py-3 uppercase">{{ $row->payment_mode }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.sales.invoice', $row->id) }}" target="_blank" class="text-sky-600 hover:underline font-medium">Bill</a>
                                </td>
                            @elseif(in_array($reportType, ['purchase', 'today_purchase', 'supplier_due_payment_list']))
                                <td class="px-4 py-3">{{ optional($row->purchase_date)->format('d-m-Y') }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->supplier_bill_no ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->supplier_name }}</td>
                                <td class="px-4 py-3">{{ $row->product_name }} <span class="text-slate-400">{{ $row->model_name }}</span></td>
                                <td class="px-4 py-3">{{ $row->quantity }} {{ $row->unit }}</td>
                                <td class="px-4 py-3 font-semibold">৳{{ number_format($row->purchase_price, 2) }}</td>
                                <td class="px-4 py-3 text-emerald-600">৳{{ number_format($row->paid_amount, 2) }}</td>
                                <td class="px-4 py-3 text-rose-600 font-semibold">৳{{ number_format($row->due_amount, 2) }}</td>
                                <td class="px-4 py-3 uppercase">{{ $row->payment_mode }}</td>
                            @elseif($reportType === 'product_warranty')
                                <td class="px-4 py-3 font-mono font-semibold">{{ $row->invoice_no }}</td>
                                <td class="px-4 py-3">{{ $row->customer_name }}</td>
                                <td class="px-4 py-3">{{ $row->product_name }}</td>
                                <td class="px-4 py-3">{{ $row->brand_name }} / {{ $row->model_name }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->serial_no ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->warranty ?? '—' }}</td>
                                <td class="px-4 py-3">{{ optional($row->warranty_start_date)->format('d-m-Y') ?? '—' }}</td>
                                <td class="px-4 py-3 font-semibold text-amber-700">{{ optional($row->warranty_end_date)->format('d-m-Y') ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.sales.warranty', $row->id) }}" target="_blank" class="text-indigo-600 hover:underline font-medium">Certificate</a>
                                </td>
                            @elseif(in_array($reportType, ['supplier_list', 'supplier_name']))
                                <td class="px-4 py-3 font-mono font-semibold">{{ $row->supplier_id }}</td>
                                <td class="px-4 py-3 font-medium">{{ $row->supplier_name }}</td>
                                <td class="px-4 py-3">{{ $row->contact_person ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->contact_number ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->supplier_address ?? '—' }}</td>
                            @elseif(in_array($reportType, ['customer_list', 'customer_name']))
                                <td class="px-4 py-3 font-mono font-semibold">{{ $row->customer_id }}</td>
                                <td class="px-4 py-3 font-medium">{{ $row->customer_name }}</td>
                                <td class="px-4 py-3">{{ $row->contact_number }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->area_mkt_code ?? $row->areaMkt?->code ?? '—' }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->area_rffm_code ?? $row->areaRffm?->code ?? '—' }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->area_rfft_code ?? $row->areaRfft?->code ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->customer_address ?? '—' }}</td>
                            @elseif(in_array($reportType, ['area_rffm_list', 'area_rfft_list', 'area_mkt_list']))
                                <td class="px-4 py-3 font-mono font-semibold">{{ $row->code }}</td>
                                <td class="px-4 py-3 font-medium">{{ $row->name }}</td>
                                <td class="px-4 py-3">{{ $row->contact_number ?? '—' }}</td>
                                <td class="px-4 py-3 uppercase">{{ $row->commission_type }}</td>
                                <td class="px-4 py-3 font-semibold">
                                    {{ $row->commission_type === 'percentage' ? $row->commission_value . '%' : '৳' . number_format($row->commission_value, 2) }}
                                </td>
                                <td class="px-4 py-3">{{ $row->designation ?? '—' }}</td>
                            @elseif(in_array($reportType, ['area_rffm_payment_list', 'area_rfft_payment_list', 'area_mkt_payment_list']))
                                @php
                                    $agent = match ($reportType) {
                                        'area_rffm_payment_list' => $row->areaRffm,
                                        'area_rfft_payment_list' => $row->areaRfft,
                                        default => $row->areaMkt,
                                    };
                                    $commAmount = match ($reportType) {
                                        'area_rffm_payment_list' => $row->rffm_commission_amount,
                                        'area_rfft_payment_list' => $row->rfft_commission_amount,
                                        default => $row->mkt_commission_amount,
                                    };
                                @endphp
                                <td class="px-4 py-3">{{ optional($row->sale_date)->format('d-m-Y') }}</td>
                                <td class="px-4 py-3 font-mono">{{ $row->invoice_no }}</td>
                                <td class="px-4 py-3">{{ $agent?->name ?? '—' }} ({{ $agent?->code ?? '—' }})</td>
                                <td class="px-4 py-3">{{ $row->product_name }}</td>
                                <td class="px-4 py-3">৳{{ number_format($row->total_amount, 2) }}</td>
                                <td class="px-4 py-3 font-bold text-indigo-600">৳{{ number_format($commAmount, 2) }}</td>
                            @elseif($reportType === 'field_inquiry_report')
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $row->hospital_name }}</div>
                                    <div class="text-slate-500">{{ $row->address }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $row->upazila }}, {{ $row->district }} ({{ $row->division }})</td>
                                <td class="px-4 py-3">{{ $row->manager_name }}<br><span class="text-slate-500">{{ $row->manager_phone }}</span></td>
                                <td class="px-4 py-3">{{ $row->category }} • {{ $row->brand }} ({{ $row->origin }})<br><span class="font-mono">{{ $row->model }}</span></td>
                                <td class="px-4 py-3">Qty: {{ $row->quantity }}<br>Year: {{ $row->purchase_year ?? '—' }}</td>
                                <td class="px-4 py-3">Machine: ৳{{ number_format((float) $row->purchase_price, 2) }}<br>Reagent: ৳{{ number_format((float) $row->reagent_purchase_price, 2) }}</td>
                                <td class="px-4 py-3">{{ $row->new_demand ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $row->tech_name ?? '—' }}<br><span class="text-slate-500">{{ $row->tech_phone ?? '' }}</span></td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.field-inquiries.destroy', $row->id) }}" onsubmit="return confirm('Delete this field inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-4 py-8 text-center text-slate-400">No records found for this report filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Field Inquiry Modal -->
<div id="fieldInquiryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto p-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
            <h3 class="text-lg font-bold text-slate-900">Add Hospital Dedicated Usable Machine (Field Inquiry)</h3>
            <button type="button" onclick="closeFieldInquiryModal()" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.field-inquiries.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-700 mb-1">Hospital / Clinic / Diagnostic Name *</label>
                <input type="text" name="hospital_name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Address</label>
                <input type="text" name="address" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Upazila</label>
                <input type="text" name="upazila" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">District</label>
                <input type="text" name="district" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Division</label>
                <input type="text" name="division" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Manager Name</label>
                <input type="text" name="manager_name" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Manager Phone</label>
                <input type="text" name="manager_phone" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Category</label>
                <input type="text" name="category" placeholder="e.g. Analyzer" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Brand</label>
                <input type="text" name="brand" placeholder="e.g. Bio-Tech" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Origin</label>
                <input type="text" name="origin" placeholder="e.g. Japan / Korea" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Model</label>
                <input type="text" name="model" placeholder="e.g. BT-300" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Quantity</label>
                <input type="number" name="quantity" value="1" min="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Purchase Year</label>
                <input type="text" name="purchase_year" placeholder="2024" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Purchase Price</label>
                <input type="number" step="0.01" name="purchase_price" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">New Demand</label>
                <input type="text" name="new_demand" placeholder="e.g. 5 Part Analyzer" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Reagent Purchase Price</label>
                <input type="number" step="0.01" name="reagent_purchase_price" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tech Name</label>
                <input type="text" name="tech_name" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tech Number</label>
                <input type="text" name="tech_phone" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>

            <div class="md:col-span-3 flex justify-end gap-2 pt-3 border-t border-slate-200">
                <button type="button" onclick="closeFieldInquiryModal()" class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg">Save Field Inquiry</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openFieldInquiryModal() {
        const m = document.getElementById('fieldInquiryModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeFieldInquiryModal() {
        const m = document.getElementById('fieldInquiryModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
