@extends('layouts.admin')

@section('title', 'Invoice & Pad Settings')
@section('page_title', 'Invoice, Warranty & Pad Settings')

@section('content')
<div class="max-w-5xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Invoice, Warranty &amp; Pad Header/Footer Settings</h2>
                <p class="text-xs text-slate-500 mt-1">Customize the company logo, header tagline, declaration, 3-column footer details, and partner brand logos used in Invoice, Warranty, and Report prints.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.erp.settings.update') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Company Name (Signature / Header) *</label>
                    <input type="text" name="company_name" required value="{{ old('company_name', $padSettings->company_name) }}"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Header Tagline (Under Logo)</label>
                    <input type="text" name="company_tagline" value="{{ old('company_tagline', $padSettings->company_tagline) }}"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Header Logo (Upload New Image)</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Default path: <code>/images/biomedical-trade-logo.png</code></p>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Or Header Logo URL</label>
                    <input type="text" name="image_url" value="{{ old('image_url') }}" placeholder="https://... or /images/biomedical-trade-logo.png"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                    @if($padSettings->header_logo)
                        <div class="mt-2 flex items-center gap-3">
                            <span class="text-[11px] text-slate-500">Current:</span>
                            <img src="{{ $padSettings->header_logo }}" alt="Header Logo" class="h-10 object-contain bg-white border border-slate-200 rounded px-2 py-1">
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Footer Column 1 (Offices &amp; Hotline)</label>
                    <textarea name="footer_col1" rows="4" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('footer_col1', $padSettings->footer_col1) }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Footer Column 2 (Email / FB / Web)</label>
                    <textarea name="footer_col2" rows="4" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('footer_col2', $padSettings->footer_col2) }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Footer Column 3 (Secondary Contact)</label>
                    <textarea name="footer_col3" rows="4" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('footer_col3', $padSettings->footer_col3) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Invoice Declaration Text</label>
                    <textarea name="declaration_text" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('declaration_text', $padSettings->declaration_text) }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">VAT / Tax Note (Under Totals)</label>
                    <input type="text" name="vat_note" value="{{ old('vat_note', $padSettings->vat_note) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Warranty Terms &amp; Conditions (One condition per line)</label>
                <textarea name="warranty_conditions" rows="6" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('warranty_conditions', $padSettings->warranty_conditions) }}</textarea>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Footer Partner / Brand Logos</h3>
                        <p class="text-[11px] text-slate-500">Add brand logos (e.g. FUJIFILM, DIARAX, mindray, DYMIND, ANGELL) shown at the bottom of the pad.</p>
                    </div>
                    <button type="button" onclick="addPartnerRow()" class="px-3 py-1.5 bg-slate-900 text-white rounded-lg text-xs font-semibold hover:bg-slate-800">+ Add Brand Logo</button>
                </div>

                <div id="partnerLogosContainer" class="space-y-2">
                    @php
                        $partners = $padSettings->partner_logos ?? [];
                        if (empty($partners)) {
                            $partners = [['label' => 'DIARAX', 'image' => '/images/logo.png']];
                        }
                    @endphp
                    @foreach($partners as $idx => $p)
                        <div class="partner-row grid grid-cols-1 md:grid-cols-12 gap-2 items-center bg-white p-2.5 rounded-lg border border-slate-200">
                            <div class="md:col-span-3">
                                <input type="text" name="partner_labels[]" value="{{ $p['label'] ?? '' }}" placeholder="Brand Name (e.g. mindray)" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                            </div>
                            <div class="md:col-span-4">
                                <input type="text" name="partner_images[]" value="{{ $p['image'] ?? '' }}" placeholder="Logo URL or /uploads/..." class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                            </div>
                            <div class="md:col-span-3">
                                <input type="hidden" name="partner_base64[]" value="" class="partner-b64">
                                <input type="file" accept="image/*" onchange="encodePartnerLogo(this)" class="w-full text-[11px] text-slate-600">
                            </div>
                            <div class="md:col-span-2 flex items-center justify-end gap-2">
                                @if(!empty($p['image']))
                                    <img src="{{ $p['image'] }}" alt="{{ $p['label'] ?? '' }}" class="h-6 max-w-[60px] object-contain">
                                @endif
                                <button type="button" onclick="this.closest('.partner-row').remove()" class="text-rose-600 hover:underline font-semibold">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm transition">Save Invoice &amp; Pad Settings</button>
            </div>
        </form>
    </div>
</div>

<script>
    function encodePartnerLogo(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function () {
            const row = input.closest('.partner-row');
            const hidden = row.querySelector('.partner-b64');
            if (hidden) hidden.value = reader.result || '';
        };
        reader.readAsDataURL(file);
    }

    function addPartnerRow() {
        const container = document.getElementById('partnerLogosContainer');
        const div = document.createElement('div');
        div.className = 'partner-row grid grid-cols-1 md:grid-cols-12 gap-2 items-center bg-white p-2.5 rounded-lg border border-slate-200';
        div.innerHTML = `
            <div class="md:col-span-3"><input type="text" name="partner_labels[]" placeholder="Brand Name" class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></div>
            <div class="md:col-span-4"><input type="text" name="partner_images[]" placeholder="Logo URL or upload file" class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></div>
            <div class="md:col-span-3"><input type="hidden" name="partner_base64[]" value="" class="partner-b64"><input type="file" accept="image/*" onchange="encodePartnerLogo(this)" class="w-full text-[11px] text-slate-600"></div>
            <div class="md:col-span-2 flex justify-end"><button type="button" onclick="this.closest('.partner-row').remove()" class="text-rose-600 hover:underline font-semibold">Remove</button></div>
        `;
        container.appendChild(div);
    }
</script>
@endsection
