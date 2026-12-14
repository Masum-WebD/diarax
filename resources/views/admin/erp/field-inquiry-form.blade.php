@extends('layouts.admin')

@section('title', ($mode === 'edit-group' ? 'Edit Field Inquiry' : 'Add Field Inquiry') . ' • BIOMEDICAL TRADE')
@section('page_title', $mode === 'edit-group' ? 'Edit Field Inquiry Report Form' : 'New Field Inquiry Report Form')

@section('content')
@php
    $isEdit = $mode === 'edit-group';
    $formAction = $isEdit ? route('admin.field-inquiries.update-group', $groupKey) : route('admin.field-inquiries.store');

    // Build rows to render: in edit mode merge existing rows with template or render existing rows; in create mode render all 14 PDF rows
    $rowsToRender = [];
    if ($isEdit && $groupRows->count() > 0) {
        foreach ($groupRows as $gr) {
            $rowsToRender[] = [
                'category' => $gr->category,
                'brand' => $gr->brand,
                'origin' => $gr->origin,
                'model' => $gr->model,
                'quantity' => $gr->quantity ?? 1,
                'purchase_year' => $gr->purchase_year,
                'purchase_price' => $gr->purchase_price,
                'price_items' => $gr->price_items ?? [],
                'tech_name' => $gr->tech_name,
                'tech_phone' => $gr->tech_phone,
                'new_demand' => $gr->new_demand,
            ];
        }
    } else {
        foreach ($templateRows as $tpl) {
            $rowsToRender[] = [
                'category' => $tpl['category'],
                'brand' => '',
                'origin' => '',
                'model' => '',
                'quantity' => 1,
                'purchase_year' => '',
                'purchase_price' => '',
                'price_items' => $tpl['price_items'],
                'tech_name' => '',
                'tech_phone' => '',
                'new_demand' => '',
            ];
        }
    }
@endphp

<div class="max-w-full mx-auto space-y-5">
    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                {{ $isEdit ? 'Edit Field Inquiry Report — ' . ($inquiry->hospital_name ?? '') : 'Field Inquiry Report Form — Hospital (Dedicated) Usable All Machine List' }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                All 14 categories and Purchase Price sub-rows (Hematology, POCT, Electrolyte) are pre-listed. Just enter the values and save.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index') }}"
               class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition">
                &larr; Back to Reports List
            </a>
            <button type="submit" form="fieldInquiryMainForm"
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                {{ $isEdit ? 'Update Report' : 'Save Field Inquiry Report' }}
            </button>
        </div>
    </div>

    <!-- Datalists for Autocomplete Suggestions -->
    <datalist id="dl-hospital">@foreach($suggestions['hospital_name'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-address">@foreach($suggestions['address'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-upazila">@foreach($suggestions['upazila'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-district">@foreach($suggestions['district'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-division">@foreach($suggestions['division'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-manager-name">@foreach($suggestions['manager_name'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-manager-phone">@foreach($suggestions['manager_phone'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-brand">@foreach($suggestions['brand'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-origin">@foreach($suggestions['origin'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-model">@foreach($suggestions['model'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-new-demand">@foreach($suggestions['new_demand'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-tech-name">@foreach($suggestions['tech_name'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-tech-phone">@foreach($suggestions['tech_phone'] as $v)<option value="{{ $v }}">@endforeach</datalist>
    <datalist id="dl-price-label">@foreach($suggestions['price_label'] as $v)<option value="{{ $v }}">@endforeach</datalist>

    <form id="fieldInquiryMainForm" method="POST" action="{{ $formAction }}" class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- 1. Hospital / Clinic & Manager Info -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between border-b border-slate-200 pb-2.5 mb-4">
                <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">1. Hospital / Clinic &amp; Manager Information</h3>
                <span class="text-[11px] text-slate-400">Typing shows suggestions; selecting an existing hospital auto-fills details</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Hospital / Clinic / Diagnostic Name *</label>
                    <input type="text" name="hospital_name" id="fi_hospital_name" list="dl-hospital" required
                           value="{{ old('hospital_name', $inquiry->hospital_name ?? '') }}"
                           placeholder="e.g. Digital Lifecare Clinic & Diagnostic Center"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Address</label>
                    <input type="text" name="address" id="fi_address" list="dl-address"
                           value="{{ old('address', $inquiry->address ?? '') }}"
                           placeholder="Band Road, Bakergonj, Barisal"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Upazila</label>
                    <input type="text" name="upazila" id="fi_upazila" list="dl-upazila"
                           value="{{ old('upazila', $inquiry->upazila ?? '') }}"
                           placeholder="Bakergonj"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">District</label>
                    <input type="text" name="district" id="fi_district" list="dl-district"
                           value="{{ old('district', $inquiry->district ?? '') }}"
                           placeholder="Barisal"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Division</label>
                    <input type="text" name="division" id="fi_division" list="dl-division"
                           value="{{ old('division', $inquiry->division ?? '') }}"
                           placeholder="Barisal"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Manager Name</label>
                        <input type="text" name="manager_name" id="fi_manager_name" list="dl-manager-name"
                               value="{{ old('manager_name', $inquiry->manager_name ?? '') }}"
                               placeholder="Md. Rasel"
                               class="w-full px-2.5 py-2 border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Manager Phone</label>
                        <input type="text" name="manager_phone" id="fi_manager_phone" list="dl-manager-phone"
                               value="{{ old('manager_phone', $inquiry->manager_phone ?? '') }}"
                               placeholder="01911113162"
                               class="w-full px-2.5 py-2 border border-slate-300 rounded-lg">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Spreadsheet-style 14 Categories Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50">
                <div>
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">2. Machine Categories &amp; Purchase Price Sheet</h3>
                    <p class="text-[11px] text-slate-500">Enter values directly into each category row. Use "+ Sub" on any row to add extra reagent/price lines if needed.</p>
                </div>
                <button type="button" onclick="addExtraCategoryRow()"
                        class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition">
                    + Add Extra Category
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 uppercase text-[11px] border-b border-slate-300">
                        <tr>
                            <th class="px-3 py-2.5 border-r border-slate-200 min-w-[130px]">Category</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[100px]">Brand</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[90px]">Origin</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[100px]">Model</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[115px]">QTY &amp; Year</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[270px]">Purchase Price:</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[160px]">Tech. Name &amp; Number</th>
                            <th class="px-2 py-2.5 border-r border-slate-200 min-w-[125px] text-rose-700">New Demand:</th>
                            <th class="px-2 py-2.5 text-center w-10">Del</th>
                        </tr>
                    </thead>
                    <tbody id="sheetRowsBody" class="divide-y divide-slate-200">
                        @foreach($rowsToRender as $rIdx => $r)
                            @php $pItems = $r['price_items'] ?? []; @endphp
                            <tr class="sheet-row align-top hover:bg-slate-50/60">
                                <td class="px-2.5 py-2 border-r border-slate-200 bg-slate-50/40">
                                    <input type="text" name="items[{{ $rIdx }}][category]" value="{{ $r['category'] }}"
                                           class="w-full px-2 py-1.5 font-bold text-slate-900 bg-white border border-slate-300 rounded">
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <input type="text" name="items[{{ $rIdx }}][brand]" list="dl-brand" value="{{ $r['brand'] }}" placeholder="Brand"
                                           class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white">
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <input type="text" name="items[{{ $rIdx }}][origin]" list="dl-origin" value="{{ $r['origin'] }}" placeholder="Origin"
                                           class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white">
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <input type="text" name="items[{{ $rIdx }}][model]" list="dl-model" value="{{ $r['model'] }}" placeholder="Model"
                                           class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white">
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <div class="flex gap-1">
                                        <input type="number" name="items[{{ $rIdx }}][quantity]" min="1" value="{{ $r['quantity'] }}" title="Qty"
                                               class="w-12 px-1.5 py-1.5 border border-slate-300 rounded bg-white text-center">
                                        <input type="text" name="items[{{ $rIdx }}][purchase_year]" value="{{ $r['purchase_year'] }}" placeholder="Year"
                                               class="w-16 px-1.5 py-1.5 border border-slate-300 rounded bg-white">
                                    </div>
                                </td>
                                <td class="px-2 py-2 border-r border-slate-200">
                                    @if(count($pItems) > 0)
                                        <div class="subrows-box space-y-1">
                                            @foreach($pItems as $sIdx => $pi)
                                                <div class="subrow-item flex gap-1 items-center">
                                                    <input type="text" name="items[{{ $rIdx }}][price_items][{{ $sIdx }}][label]" list="dl-price-label"
                                                           value="{{ $pi['label'] ?? '' }}"
                                                           class="w-1/2 px-2 py-1 border border-slate-300 rounded bg-slate-50 font-semibold text-slate-800 text-[11px]">
                                                    <input type="text" name="items[{{ $rIdx }}][price_items][{{ $sIdx }}][value]"
                                                           value="{{ $pi['value'] ?? '' }}" placeholder="Enter price..."
                                                           class="w-1/2 px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                                                    <button type="button" onclick="this.closest('.subrow-item').remove()" class="text-rose-500 hover:text-rose-700 font-bold px-1">&times;</button>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" onclick="addSubRowToRow(this, {{ $rIdx }})" class="mt-1 text-[10px] font-bold text-blue-600 hover:underline">+ Add Sub-Row</button>
                                    @else
                                        <div class="single-price-wrap">
                                            <input type="text" name="items[{{ $rIdx }}][purchase_price]" value="{{ $r['purchase_price'] }}"
                                                   placeholder="e.g. 1,20,000 or -"
                                                   class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white">
                                        </div>
                                        <div class="subrows-box space-y-1 mt-1"></div>
                                        <button type="button" onclick="addSubRowToRow(this, {{ $rIdx }})" class="mt-1 text-[10px] font-bold text-blue-600 hover:underline">+ Sub</button>
                                    @endif
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <div class="space-y-1">
                                        <input type="text" name="items[{{ $rIdx }}][tech_name]" list="dl-tech-name" value="{{ $r['tech_name'] }}" placeholder="Tech Name"
                                               class="w-full px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                                        <input type="text" name="items[{{ $rIdx }}][tech_phone]" list="dl-tech-phone" value="{{ $r['tech_phone'] }}" placeholder="Tech Phone"
                                               class="w-full px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                                    </div>
                                </td>
                                <td class="px-1.5 py-2 border-r border-slate-200">
                                    <input type="text" name="items[{{ $rIdx }}][new_demand]" list="dl-new-demand" value="{{ $r['new_demand'] }}" placeholder="e.g. Reagent"
                                           class="w-full px-2 py-1.5 border border-rose-300 rounded bg-white text-rose-700 font-semibold">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 hover:text-rose-700 font-bold text-base" title="Remove row">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.reports.index') }}" class="px-5 py-2.5 border border-slate-300 bg-white rounded-xl text-xs font-semibold text-slate-700">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm">
                {{ $isEdit ? 'Update Field Inquiry Report' : 'Save Field Inquiry Report' }}
            </button>
        </div>
    </form>
</div>

<script>
    const fiHospitals = @json($hospitals);
    let nextRowIdx = {{ count($rowsToRender) }};

    document.getElementById('fi_hospital_name')?.addEventListener('change', function () {
        const val = this.value.trim().toLowerCase();
        const found = fiHospitals.find(h => (h.hospital_name || '').trim().toLowerCase() === val);
        if (found) {
            if (!document.getElementById('fi_address').value) document.getElementById('fi_address').value = found.address || '';
            if (!document.getElementById('fi_upazila').value) document.getElementById('fi_upazila').value = found.upazila || '';
            if (!document.getElementById('fi_district').value) document.getElementById('fi_district').value = found.district || '';
            if (!document.getElementById('fi_division').value) document.getElementById('fi_division').value = found.division || '';
            if (!document.getElementById('fi_manager_name').value) document.getElementById('fi_manager_name').value = found.manager_name || '';
            if (!document.getElementById('fi_manager_phone').value) document.getElementById('fi_manager_phone').value = found.manager_phone || '';
        }
    });

    function addSubRowToRow(btn, rowIdx) {
        const td = btn.closest('td');
        const box = td.querySelector('.subrows-box');
        const subIdx = box.querySelectorAll('.subrow-item').length + Math.floor(Math.random() * 1000);
        box.insertAdjacentHTML('beforeend', `
            <div class="subrow-item flex gap-1 items-center">
                <input type="text" name="items[${rowIdx}][price_items][${subIdx}][label]" list="dl-price-label" placeholder="Item" class="w-1/2 px-2 py-1 border border-slate-300 rounded bg-slate-50 font-semibold text-[11px]">
                <input type="text" name="items[${rowIdx}][price_items][${subIdx}][value]" placeholder="Price..." class="w-1/2 px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                <button type="button" onclick="this.closest('.subrow-item').remove()" class="text-rose-500 hover:text-rose-700 font-bold px-1">&times;</button>
            </div>
        `);
    }

    function addExtraCategoryRow() {
        const idx = nextRowIdx++;
        const tbody = document.getElementById('sheetRowsBody');
        const tr = document.createElement('tr');
        tr.className = 'sheet-row align-top hover:bg-slate-50/60';
        tr.innerHTML = `
            <td class="px-2.5 py-2 border-r border-slate-200 bg-slate-50/40">
                <input type="text" name="items[${idx}][category]" placeholder="Category Name" required class="w-full px-2 py-1.5 font-bold text-slate-900 bg-white border border-slate-300 rounded">
            </td>
            <td class="px-1.5 py-2 border-r border-slate-200"><input type="text" name="items[${idx}][brand]" list="dl-brand" placeholder="Brand" class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white"></td>
            <td class="px-1.5 py-2 border-r border-slate-200"><input type="text" name="items[${idx}][origin]" list="dl-origin" placeholder="Origin" class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white"></td>
            <td class="px-1.5 py-2 border-r border-slate-200"><input type="text" name="items[${idx}][model]" list="dl-model" placeholder="Model" class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white"></td>
            <td class="px-1.5 py-2 border-r border-slate-200">
                <div class="flex gap-1">
                    <input type="number" name="items[${idx}][quantity]" min="1" value="1" class="w-12 px-1.5 py-1.5 border border-slate-300 rounded bg-white text-center">
                    <input type="text" name="items[${idx}][purchase_year]" placeholder="Year" class="w-16 px-1.5 py-1.5 border border-slate-300 rounded bg-white">
                </div>
            </td>
            <td class="px-2 py-2 border-r border-slate-200">
                <div class="single-price-wrap"><input type="text" name="items[${idx}][purchase_price]" placeholder="Price" class="w-full px-2 py-1.5 border border-slate-300 rounded bg-white"></div>
                <div class="subrows-box space-y-1 mt-1"></div>
                <button type="button" onclick="addSubRowToRow(this, ${idx})" class="mt-1 text-[10px] font-bold text-blue-600 hover:underline">+ Sub</button>
            </td>
            <td class="px-1.5 py-2 border-r border-slate-200">
                <div class="space-y-1">
                    <input type="text" name="items[${idx}][tech_name]" list="dl-tech-name" placeholder="Tech Name" class="w-full px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                    <input type="text" name="items[${idx}][tech_phone]" list="dl-tech-phone" placeholder="Tech Phone" class="w-full px-2 py-1 border border-slate-300 rounded bg-white text-[11px]">
                </div>
            </td>
            <td class="px-1.5 py-2 border-r border-slate-200"><input type="text" name="items[${idx}][new_demand]" list="dl-new-demand" placeholder="Demand" class="w-full px-2 py-1.5 border border-rose-300 rounded bg-white text-rose-700 font-semibold"></td>
            <td class="px-1.5 py-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 hover:text-rose-700 font-bold text-base">&times;</button></td>
        `;
        tbody.appendChild(tr);
    }
</script>
@endsection
