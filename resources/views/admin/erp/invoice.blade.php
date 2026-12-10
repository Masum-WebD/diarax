<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice / Bill - {{ $sale->invoice_no }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 0; padding: 20px; background: #f1f5f9; }
        .actions { max-width: 860px; margin: 0 auto 14px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; }
        .btn-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .btn { background: #0f172a; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; }
        .btn-blue { background: #1d4ed8; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #94a3b8; }
        .btn-secondary { background: #475569; }
        .sheet {
            max-width: 860px;
            min-height: 1080px;
            margin: 0 auto;
            background: #fff;
            padding: 28px 36px 24px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* Top Logo Header */
        .pad-header { display: flex; justify-content: flex-end; align-items: flex-start; margin-bottom: 10px; min-height: 82px; }
        .pad-header-inner { text-align: center; }
        .pad-header-inner img { max-height: 62px; width: auto; display: block; margin: 0 auto; }
        .pad-tagline { font-size: 10.5px; font-style: italic; font-weight: 700; color: #111827; margin-top: 2px; }
        /* Hide header/footer content cleanly while preserving exact pad space for pre-printed pads */
        body.no-pad .pad-header-inner,
        body.no-pad .pad-footer-inner { visibility: hidden; }
        .title-bar { text-align: center; margin: 4px 0 12px; }
        .title-bar h2 { margin: 0; font-size: 15px; font-weight: 800; text-decoration: underline; letter-spacing: 0.6px; }
        .inv-meta-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 10px; font-size: 12px; }
        .barcode-svg { height: 24px; display: block; margin-bottom: 4px; }
        .customer-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 18px; margin-bottom: 14px; font-size: 11.5px; line-height: 1.55; }
        .meta-table { width: 100%; border-collapse: collapse; }
        .meta-table td { padding: 1px 4px 1px 0; vertical-align: top; }
        .meta-label { font-weight: 700; white-space: nowrap; width: 145px; }
        .meta-label-right { font-weight: 700; white-space: nowrap; width: 115px; text-align: right; padding-right: 8px !important; }
        .items-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .items-table th { border-top: 2px solid #111827; border-bottom: 2px solid #111827; padding: 6px 8px; text-align: center; font-weight: 700; }
        .items-table th:first-child { text-align: center; }
        .items-table td { padding: 8px; vertical-align: top; }
        .items-table tbody tr.item-row td { padding-bottom: 110px; }
        .items-table tfoot td { border-top: 2px solid #111827; border-bottom: 2px solid #111827; padding: 6px 8px; font-weight: 700; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-section { display: grid; grid-template-columns: 1.35fr 1fr; gap: 16px; margin-top: 6px; font-size: 11.5px; }
        .in-words { font-style: italic; }
        .in-words-val { font-style: normal; font-weight: 700; font-size: 13px; margin-top: 6px; text-transform: capitalize; }
        .summary-lines { width: 100%; border-collapse: collapse; font-size: 12px; }
        .summary-lines td { padding: 4px 6px; border-bottom: 1px solid #475569; }
        .summary-lines td:first-child { font-weight: 700; text-align: right; border-bottom: none; width: 52%; }
        .summary-lines td:last-child { text-align: right; font-weight: 700; }
        .vat-note { text-align: right; font-size: 10px; color: #334155; margin-top: 3px; }
        .declaration-row { display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; margin-top: 16px; font-size: 11.5px; }
        .for-company { text-align: center; font-style: italic; font-weight: 700; font-size: 14px; margin-top: 22px; }
        .sig-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 36px; font-size: 12px; font-weight: 700; }
        .sig-left { border-top: 1px dotted #111827; padding-top: 4px; min-width: 110px; }
        .sig-right { border-top: 1px solid #111827; padding-top: 4px; min-width: 165px; text-align: center; }
        .computer-note { text-align: center; font-size: 11px; text-decoration: underline; margin-top: 14px; }
        /* Pad Footer */
        .pad-footer { margin-top: 18px; }
        .pad-footer-rule { border-top: 2.5px solid #1d4ed8; margin-bottom: 6px; }
        .pad-footer-cols { display: grid; grid-template-columns: 1.35fr 1fr 1fr; font-size: 10.5px; color: #1d4ed8; font-weight: 700; line-height: 1.45; }
        .pad-footer-col { padding: 0 10px; border-right: 1px dashed #1d4ed8; white-space: pre-line; }
        .pad-footer-col:first-child { padding-left: 0; }
        .pad-footer-col:last-child { border-right: none; padding-right: 0; }
        .partner-strip { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; margin-top: 8px; padding-top: 4px; }
        .partner-item { display: inline-flex; align-items: center; gap: 5px; font-weight: 800; font-size: 14px; color: #0f172a; }
        .partner-item img { max-height: 24px; width: auto; object-fit: contain; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; box-shadow: none; padding: 10px 18px; max-width: 100%; min-height: 98vh; }
        }
    </style>
</head>
<body class="{{ request()->query('pad') === '0' ? 'no-pad' : '' }}">
<div class="actions">
    <div class="btn-group">
        <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary">&larr; Back to Sales</a>
        <a href="{{ route('admin.sales.warranty', $sale->id) }}" class="btn btn-outline">Warranty Certificate</a>
        <a href="{{ route('admin.erp.settings') }}" class="btn btn-outline">Edit Pad / Logos</a>
    </div>
    <div class="btn-group">
        <button type="button" class="btn btn-blue" onclick="printWithMode(true)">Print With Header &amp; Footer (Full)</button>
        <button type="button" class="btn" onclick="printWithMode(false)">Print Without Header &amp; Footer (Pad)</button>
    </div>
</div>

<div class="sheet">
    <div>
        <!-- Header Logo -->
        <div class="pad-header">
            <div class="pad-header-inner">
                <img src="{{ $padSettings->header_logo ?: asset('images/biomedical-trade-logo.png') }}" alt="{{ $padSettings->company_name }}">
                @if($padSettings->company_tagline)
                    <div class="pad-tagline">{{ $padSettings->company_tagline }}</div>
                @endif
            </div>
        </div>

        <div class="title-bar">
            <h2>INVOICE / BILL</h2>
        </div>

        <!-- Barcode + Invoice No & Date -->
        <div class="inv-meta-row">
            <div>
                <svg class="barcode-svg" viewBox="0 0 180 26" width="170" height="24" aria-hidden="true">
                    <rect x="0" y="0" width="3" height="24" fill="#111"/>
                    <rect x="5" y="0" width="1" height="24" fill="#111"/>
                    <rect x="8" y="0" width="4" height="24" fill="#111"/>
                    <rect x="14" y="0" width="2" height="24" fill="#111"/>
                    <rect x="18" y="0" width="1" height="24" fill="#111"/>
                    <rect x="22" y="0" width="3" height="24" fill="#111"/>
                    <rect x="27" y="0" width="2" height="24" fill="#111"/>
                    <rect x="32" y="0" width="4" height="24" fill="#111"/>
                    <rect x="38" y="0" width="1" height="24" fill="#111"/>
                    <rect x="42" y="0" width="3" height="24" fill="#111"/>
                    <rect x="47" y="0" width="2" height="24" fill="#111"/>
                    <rect x="52" y="0" width="1" height="24" fill="#111"/>
                    <rect x="55" y="0" width="4" height="24" fill="#111"/>
                    <rect x="61" y="0" width="2" height="24" fill="#111"/>
                    <rect x="66" y="0" width="3" height="24" fill="#111"/>
                    <rect x="72" y="0" width="1" height="24" fill="#111"/>
                    <rect x="75" y="0" width="3" height="24" fill="#111"/>
                    <rect x="81" y="0" width="4" height="24" fill="#111"/>
                    <rect x="87" y="0" width="2" height="24" fill="#111"/>
                    <rect x="92" y="0" width="1" height="24" fill="#111"/>
                    <rect x="95" y="0" width="3" height="24" fill="#111"/>
                    <rect x="101" y="0" width="2" height="24" fill="#111"/>
                    <rect x="106" y="0" width="4" height="24" fill="#111"/>
                    <rect x="112" y="0" width="1" height="24" fill="#111"/>
                    <rect x="116" y="0" width="3" height="24" fill="#111"/>
                    <rect x="121" y="0" width="2" height="24" fill="#111"/>
                    <rect x="126" y="0" width="4" height="24" fill="#111"/>
                    <rect x="132" y="0" width="1" height="24" fill="#111"/>
                    <rect x="136" y="0" width="3" height="24" fill="#111"/>
                    <rect x="142" y="0" width="2" height="24" fill="#111"/>
                    <rect x="147" y="0" width="4" height="24" fill="#111"/>
                    <rect x="153" y="0" width="1" height="24" fill="#111"/>
                    <rect x="157" y="0" width="3" height="24" fill="#111"/>
                </svg>
                <div>Invoice No: &nbsp;<strong>{{ $sale->invoice_no }}</strong></div>
            </div>
            <div>Date : &nbsp;&nbsp;<strong>{{ optional($sale->sale_date)->format('d F Y') }}</strong></div>
        </div>

        <!-- Customer & Referral Grid -->
        <div class="customer-grid">
            <table class="meta-table">
                <tr>
                    <td class="meta-label">CUSTOMER NAME:</td>
                    <td><strong>{{ strtoupper($sale->customer_name) }}</strong></td>
                </tr>
                <tr>
                    <td class="meta-label">CUSTOMER ADDRESS:</td>
                    <td>{{ strtoupper($sale->customer_address ?? $sale->customer?->customer_address ?? '—') }}</td>
                </tr>
                <tr>
                    <td class="meta-label">CONTACT PERSON:</td>
                    <td>{{ strtoupper($sale->contact_person ?? $sale->customer?->contact_person ?? '—') }}</td>
                </tr>
                <tr>
                    <td class="meta-label">CONTACT NUMBER:</td>
                    <td>{{ $sale->contact_number ?? $sale->customer?->contact_number ?? '—' }}</td>
                </tr>
            </table>

            <table class="meta-table">
                <tr>
                    <td class="meta-label-right">Customer ID:</td>
                    <td><strong>{{ $sale->customer_code ?? $sale->customer?->customer_id ?? '—' }}</strong></td>
                </tr>
                <tr>
                    <td class="meta-label-right">AREA MKT ID:</td>
                    <td>{{ $sale->area_mkt_code ?? $sale->areaMkt?->code ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="meta-label-right">AREA RFFM ID:</td>
                    <td>{{ $sale->area_rffm_code ?? $sale->areaRffm?->code ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="meta-label-right">AREA RFFT ID:</td>
                    <td>{{ $sale->area_rfft_code ?? $sale->areaRfft?->code ?? '—' }}</td>
                </tr>
            </table>
        </div>

        <!-- Goods Table -->
        @php
            $subtotal = (float) $sale->quantity * (float) $sale->unit_price;
        @endphp
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:46%;">Description Of Goods</th>
                    <th style="width:13%;">Code</th>
                    <th style="width:14%;">Quantity</th>
                    <th style="width:13%;">Unit Price</th>
                    <th style="width:14%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr class="item-row">
                    <td>
                        <div style="font-size:11px; margin-bottom:14px;">
                            PRODUCT TYPE: {{ strtoupper($sale->product_type ?? 'MACHINE') }}
                        </div>
                        <div style="padding-left:22px;">
                            <div style="font-weight:800; font-size:12.5px; text-transform:uppercase;">{{ $sale->product_name }}</div>
                            <div>BRAND: {{ strtoupper($sale->brand_name ?? '—') }}, ORIGIN: {{ strtoupper($sale->origin_name ?? '—') }}</div>
                            <div>MODEL: {{ strtoupper($sale->model_name ?? '—') }}</div>
                            <div>SN: {{ $sale->serial_no ?? '' }}</div>
                        </div>
                    </td>
                    <td class="text-center" style="padding-top:34px;">{{ $sale->product_code ?? '—' }}</td>
                    <td class="text-center" style="padding-top:34px;">{{ rtrim(rtrim(number_format((float) $sale->quantity, 2), '0'), '.') }} {{ strtoupper($sale->unit) }}</td>
                    <td class="text-right" style="padding-top:34px;">{{ number_format((float) $sale->unit_price, 2) }}</td>
                    <td class="text-right" style="padding-top:34px;">{{ number_format($subtotal, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td class="text-right">Total</td>
                    <td></td>
                    <td class="text-center">{{ rtrim(rtrim(number_format((float) $sale->quantity, 2), '0'), '.') }} {{ $sale->unit }}</td>
                    <td class="text-right">Subtotal:</td>
                    <td class="text-right">{{ number_format($subtotal, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Amount in Words & Totals -->
        <div class="totals-section">
            <div>
                <div class="in-words">Amount Chargeable (In Words)</div>
                <div class="in-words-val">Tk. {{ $amountInWords }}</div>
                @if($sale->bank_name || $sale->branch)
                    <div style="margin-top:8px; font-size:11px; color:#334155;">
                        <strong>Payment ({{ strtoupper($sale->payment_mode) }}):</strong>
                        {{ $sale->bank_name }} {{ $sale->branch ? '(' . $sale->branch . ')' : '' }}
                    </div>
                @endif
            </div>
            <div>
                <table class="summary-lines">
                    <tr>
                        <td>Discount :</td>
                        <td>{{ $sale->discount > 0 ? number_format((float) $sale->discount, 2) : '' }}</td>
                    </tr>
                    <tr>
                        <td>Total Amount :</td>
                        <td>{{ number_format((float) $sale->total_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Total Due:</td>
                        <td>{{ $sale->due_amount > 0 ? number_format((float) $sale->due_amount, 2) : '0.00' }}</td>
                    </tr>
                </table>
                @if($padSettings->vat_note)
                    <div class="vat-note">{{ $padSettings->vat_note }}</div>
                @endif
            </div>
        </div>

        <!-- Declaration & Signature -->
        <div class="declaration-row">
            <div>
                <div style="font-weight:700; margin-bottom:2px;">Declaration</div>
                <div style="line-height:1.45;">{{ $padSettings->declaration_text }}</div>
            </div>
            <div>
                <div class="for-company">For {{ $padSettings->company_name }}</div>
            </div>
        </div>

        <div class="sig-row">
            <div class="sig-left">Received by:</div>
            <div class="sig-right">Authorized Signatory</div>
        </div>

        <div class="computer-note">This is a Computer Generated Invoice</div>
    </div>

    <!-- Pad Footer -->
    <div class="pad-footer">
        <div class="pad-footer-inner">
            <div class="pad-footer-rule"></div>
            <div class="pad-footer-cols">
                <div class="pad-footer-col">{{ $padSettings->footer_col1 }}</div>
                <div class="pad-footer-col">{{ $padSettings->footer_col2 }}</div>
                <div class="pad-footer-col">{{ $padSettings->footer_col3 }}</div>
            </div>
            @if(!empty($padSettings->partner_logos))
                <div class="partner-strip">
                    @foreach($padSettings->partner_logos as $partner)
                        <div class="partner-item">
                            @if(!empty($partner['image']))
                                <img src="{{ $partner['image'] }}" alt="{{ $partner['label'] ?? '' }}">
                            @else
                                <span>{{ $partner['label'] ?? '' }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function printWithMode(withHeaderFooter) {
        if (withHeaderFooter) {
            document.body.classList.remove('no-pad');
        } else {
            document.body.classList.add('no-pad');
        }
        setTimeout(() => window.print(), 60);
    }
</script>
</body>
</html>
