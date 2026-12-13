@extends('layouts.admin')

@section('title', ($mode === 'edit' ? 'Edit Field Inquiry' : 'Add Field Inquiry') . ' • BIOMEDICAL TRADE')
@section('page_title', $mode === 'edit' ? 'Edit Field Inquiry Record' : 'New Field Inquiry Report Form')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                {{ $mode === 'edit' ? 'Edit Field Inquiry #' . $inquiry->id : 'Field Inquiry Report Form — Hospital Dedicated Usable Machine List' }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Add one or multiple machine categories &amp; nested purchase/reagent price items under the same hospital and manager. Start typing in any field to see suggestions.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index', ['type' => 'field_inquiry_report']) }}"
               class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition">
                &larr; Back to Reports
            </a>
            <button type="submit" form="fieldInquiryMainForm"
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                {{ $mode === 'edit' ? 'Update Record' : 'Save Field Inquiry Report' }}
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

    <form id="fieldInquiryMainForm"
          method="POST"
          action="{{ $mode === 'edit' ? route('admin.field-inquiries.update', $inquiry->id) : route('admin.field-inquiries.store') }}"
          class="space-y-6">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <!-- 1. Hospital / Clinic & Manager Info -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">1. Hospital / Clinic &amp; Manager Information</h3>
                <span class="text-[11px] text-slate-400">Selecting an existing hospital auto-fills address &amp; manager</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Hospital / Clinic / Diagnostic Name *</label>
                    <input type="text" name="hospital_name" id="fi_hospital_name" list="dl-hospital" required
                           value="{{ old('hospital_name', $inquiry->hospital_name ?? '') }}"
                           placeholder="e.g. Digital Lifecare Clinic & Diagnostic Center"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Address</label>
                    <input type="text" name="address" id="fi_address" list="dl-address"
                           value="{{ old('address', $inquiry->address ?? '') }}"
                           placeholder="Band Road, Bakergonj..."
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Upazila</label>
                    <input type="text" name="upazila" id="fi_upazila" list="dl-upazila"
                           value="{{ old('upazila', $inquiry->upazila ?? '') }}"
                           placeholder="e.g. Bakergonj"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">District</label>
                    <input type="text" name="district" id="fi_district" list="dl-district"
                           value="{{ old('district', $inquiry->district ?? '') }}"
                           placeholder="e.g. Barisal"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Division</label>
                    <input type="text" name="division" id="fi_division" list="dl-division"
                           value="{{ old('division', $inquiry->division ?? '') }}"
                           placeholder="e.g. Barisal"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Manager Name</label>
                    <input type="text" name="manager_name" id="fi_manager_name" list="dl-manager-name"
                           value="{{ old('manager_name', $inquiry->manager_name ?? '') }}"
                           placeholder="e.g. Md. Rasel"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Manager Phone Number</label>
                    <input type="text" name="manager_phone" id="fi_manager_phone" list="dl-manager-phone"
                           value="{{ old('manager_phone', $inquiry->manager_phone ?? '') }}"
                           placeholder="01911113162"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
            </div>
        </div>

        <!-- 2. Categories & Machines List -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">2. Machine Categories &amp; Purchase Price Breakdown</h3>
                    <p class="text-[11px] text-slate-500">Select Category from dropdown, then add one or multiple price/reagent sub-items (e.g. Machine: 75 Per Test, Diluent: 8000/-, TSH: 170/-).</p>
                </div>
                @if($mode === 'create')
                    <button type="button" onclick="addCategoryBlock()"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                        + Add Another Category / Machine
                    </button>
                @endif
            </div>

            <div id="categoryBlocksContainer" class="space-y-4">
                @if($mode === 'edit')
                    @php
                        $editPrices = $inquiry->price_items ?? [];
                        if (empty($editPrices) && !empty($inquiry->purchase_price)) {
                            $editPrices = [['label' => 'Machine', 'value' => $inquiry->purchase_price]];
                        }
                        if (empty($editPrices)) {
                            $editPrices = [['label' => 'Machine', 'value' => '']];
                        }
                    @endphp
                    <div class="category-block border border-slate-200 rounded-xl p-4 bg-slate-50/70 space-y-4 text-xs">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Category *</label>
                                <select name="category" required class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                                    <option value="">-- Select Category --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ ($inquiry->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Brand</label>
                                <input type="text" name="brand" list="dl-brand" value="{{ old('brand', $inquiry->brand) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Origin</label>
                                <input type="text" name="origin" list="dl-origin" value="{{ old('origin', $inquiry->origin) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Model</label>
                                <input type="text" name="model" list="dl-model" value="{{ old('model', $inquiry->model) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Qty</label>
                                <input type="number" name="quantity" min="1" value="{{ old('quantity', $inquiry->quantity ?? 1) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Purchase Year</label>
                                <input type="text" name="purchase_year" value="{{ old('purchase_year', $inquiry->purchase_year) }}" placeholder="2025" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                            <div class="md:col-span-6 bg-white border border-slate-200 rounded-xl p-3 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-800">Purchase Price / Reagent Sub-Items</span>
                                    <button type="button" onclick="addPriceSubRow(this, 'edit')" class="px-2.5 py-1 bg-slate-900 text-white rounded-lg text-[11px] font-semibold">+ Add Sub-Row</button>
                                </div>
                                <div class="price-subrows space-y-2">
                                    @foreach($editPrices as $piIdx => $pi)
                                        <div class="price-subrow grid grid-cols-12 gap-2 items-center">
                                            <input type="text" name="price_items[{{ $piIdx }}][label]" list="dl-price-label" value="{{ $pi['label'] ?? '' }}" placeholder="Item (e.g. Machine, Diluent, TSH)" class="col-span-5 px-2.5 py-1.5 border border-slate-300 rounded">
                                            <input type="text" name="price_items[{{ $piIdx }}][value]" value="{{ $pi['value'] ?? '' }}" placeholder="Price / Rate (e.g. 75 Per Test, 8000/-)" class="col-span-6 px-2.5 py-1.5 border border-slate-300 rounded">
                                            <button type="button" onclick="this.closest('.price-subrow').remove()" class="col-span-1 text-rose-600 font-bold text-center">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-semibold text-slate-700 mb-1">Tech. Name</label>
                                <input type="text" name="tech_name" list="dl-tech-name" value="{{ old('tech_name', $inquiry->tech_name) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-semibold text-slate-700 mb-1">Tech. Number</label>
                                <input type="text" name="tech_phone" list="dl-tech-phone" value="{{ old('tech_phone', $inquiry->tech_phone) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-semibold text-rose-700 mb-1">New Demand</label>
                                <input type="text" name="new_demand" list="dl-new-demand" value="{{ old('new_demand', $inquiry->new_demand) }}" placeholder="Reagent & Machine" class="w-full px-3 py-2 border border-rose-300 rounded-lg bg-white">
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.reports.index', ['type' => 'field_inquiry_report']) }}" class="px-5 py-2.5 border border-slate-300 bg-white rounded-xl text-xs font-semibold text-slate-700">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm">
                {{ $mode === 'edit' ? 'Update Field Inquiry' : 'Save All Categories to Report' }}
            </button>
        </div>
    </form>
</div>

<script>
    const fiCategories = @json($categories);
    const fiHospitals = @json($hospitals);

    const categoryPresets = {
        'Hematology': [
            { label: 'Machine', value: '75 Per Test' },
            { label: 'Diluent', value: '' },
            { label: 'Lyse 500ml', value: '' },
            { label: 'Lyse 200ml', value: '' },
            { label: 'Clinger 50ml', value: '' }
        ],
        'POCT': [
            { label: 'Machine', value: 'Free' },
            { label: 'TSH', value: '' },
            { label: 'FT3', value: '' },
            { label: 'FSH', value: '' },
            { label: 'V. D3', value: '' }
        ],
        'Electrolyte': [
            { label: 'Machine', value: '' },
            { label: 'Reagent', value: '' }
        ]
    };

    // Auto-fill hospital details when choosing an existing hospital name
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

    let blockCounter = 0;

    function buildSubRowHtml(prefix, subIdx, label = '', value = '') {
        return `
            <div class="price-subrow grid grid-cols-12 gap-2 items-center">
                <input type="text" name="${prefix}[${subIdx}][label]" list="dl-price-label" value="${label}" placeholder="Item (e.g. Machine, Diluent, TSH)" class="col-span-5 px-2.5 py-1.5 border border-slate-300 rounded">
                <input type="text" name="${prefix}[${subIdx}][value]" value="${value}" placeholder="Price / Rate (e.g. 75 Per Test, 8000/-)" class="col-span-6 px-2.5 py-1.5 border border-slate-300 rounded">
                <button type="button" onclick="this.closest('.price-subrow').remove()" class="col-span-1 text-rose-600 font-bold text-center">&times;</button>
            </div>
        `;
    }

    function addPriceSubRow(btn, mode, blockIdx = null) {
        const card = btn.closest('.category-block');
        const container = card.querySelector('.price-subrows');
        const nextIdx = container.querySelectorAll('.price-subrow').length + Date.now() % 10000;
        const prefix = mode === 'edit' ? 'price_items' : `items[${blockIdx}][price_items]`;
        container.insertAdjacentHTML('beforeend', buildSubRowHtml(prefix, nextIdx));
    }

    function applyCategoryPreset(selectEl, blockIdx) {
        const cat = selectEl.value;
        const preset = categoryPresets[cat];
        if (!preset) return;
        const card = selectEl.closest('.category-block');
        const container = card.querySelector('.price-subrows');
        const inputs = Array.from(container.querySelectorAll('input[type="text"]'));
        const hasValues = inputs.some(i => i.value.trim() !== '' && i.value.trim() !== 'Machine');
        if (!hasValues) {
            container.innerHTML = preset.map((p, idx) => buildSubRowHtml(`items[${blockIdx}][price_items]`, idx, p.label, p.value)).join('');
        }
    }

    function addCategoryBlock() {
        const idx = blockCounter++;
        const container = document.getElementById('categoryBlocksContainer');
        const optionsHtml = fiCategories.map(c => `<option value="${c}">${c}</option>`).join('');
        const div = document.createElement('div');
        div.className = 'category-block border border-slate-200 rounded-xl p-4 bg-slate-50/70 space-y-4 text-xs';
        div.innerHTML = `
            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                <span class="font-bold text-slate-800">Machine / Category Row #${idx + 1}</span>
                <button type="button" onclick="this.closest('.category-block').remove()" class="text-rose-600 hover:underline font-semibold">Remove Row</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Category *</label>
                    <select name="items[${idx}][category]" required onchange="applyCategoryPreset(this, ${idx})" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        <option value="">-- Select Category --</option>
                        ${optionsHtml}
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Brand</label>
                    <input type="text" name="items[${idx}][brand]" list="dl-brand" placeholder="Brand" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Origin</label>
                    <input type="text" name="items[${idx}][origin]" list="dl-origin" placeholder="Origin" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Model</label>
                    <input type="text" name="items[${idx}][model]" list="dl-model" placeholder="Model" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Qty</label>
                    <input type="number" name="items[${idx}][quantity]" min="1" value="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Purchase Year</label>
                    <input type="text" name="items[${idx}][purchase_year]" placeholder="2025" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <div class="md:col-span-6 bg-white border border-slate-200 rounded-xl p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-800">Purchase Price / Reagent Sub-Items</span>
                        <button type="button" onclick="addPriceSubRow(this, 'create', ${idx})" class="px-2.5 py-1 bg-slate-900 text-white rounded-lg text-[11px] font-semibold">+ Add Sub-Row</button>
                    </div>
                    <div class="price-subrows space-y-2">
                        ${buildSubRowHtml(`items[${idx}][price_items]`, 0, 'Machine', '')}
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Tech. Name</label>
                    <input type="text" name="items[${idx}][tech_name]" list="dl-tech-name" placeholder="e.g. Razu" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Tech. Number</label>
                    <input type="text" name="items[${idx}][tech_phone]" list="dl-tech-phone" placeholder="01911113162" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-rose-700 mb-1">New Demand</label>
                    <input type="text" name="items[${idx}][new_demand]" list="dl-new-demand" placeholder="Reagent & Machine" class="w-full px-3 py-2 border border-rose-300 rounded-lg bg-white">
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    @if($mode === 'create')
        addCategoryBlock();
    @endif
</script>
@endsection
