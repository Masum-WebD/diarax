<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warranty Certificate - {{ $sale->invoice_no }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 0; padding: 20px; background: #f1f5f9; }
        .actions { max-width: 860px; margin: 0 auto 14px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; }
        .btn-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .btn { background: #0f172a; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; }
        .btn-blue { background: #1d4ed8; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #94a3b8; }
        .btn-secondary { background: #475569; }
        .sheet {
            max-width: 860px;
            min-height: 1080px;
            margin: 0 auto;
            background: #fff;
            padding: 32px 44px 24px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .pad-header { display: flex; justify-content: flex-end; align-items: flex-start; margin-bottom: 8px; min-height: 82px; }
        .pad-header-inner { text-align: center; }
        .pad-header-inner img { max-height: 62px; width: auto; display: block; margin: 0 auto; }
        .pad-tagline { font-size: 10.5px; font-style: italic; font-weight: 700; color: #111827; margin-top: 2px; }
        body.no-pad .pad-header-inner,
        body.no-pad .pad-footer-inner { visibility: hidden; }
        .cert-title {
            text-align: center;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-size: 26px;
            font-weight: 700;
            margin: 6px 0 28px;
        }
        .body-text { font-size: 13.5px; line-height: 1.65; margin-bottom: 18px; }
        .bullets { list-style: none; padding: 0 0 0 18px; margin: 18px 0 32px; font-size: 13px; line-height: 1.7; }
        .bullets li { position: relative; padding-left: 22px; margin-bottom: 8px; }
        .bullets li::before { content: "✦"; position: absolute; left: 0; color: #1d4ed8; font-size: 13px; }
        .sign-area { margin-top: 32px; font-size: 13.5px; }
        .pad-footer { margin-top: 24px; }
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
            .sheet { border: none; box-shadow: none; padding: 14px 22px; max-width: 100%; min-height: 98vh; }
        }
    </style>
</head>
<body class="{{ request()->query('pad') === '0' ? 'no-pad' : '' }}">
<div class="actions">
    <div class="btn-group">
        <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary">&larr; Back to Sales</a>
        <a href="{{ route('admin.sales.invoice', $sale->id) }}" class="btn btn-outline">Invoice / Bill</a>
        <a href="{{ route('admin.erp.settings') }}" class="btn btn-outline">Edit Pad / Logos</a>
    </div>
    <div class="btn-group">
        <button type="button" class="btn btn-blue" onclick="printWithMode(true)">Print With Header &amp; Footer (Full)</button>
        <button type="button" class="btn" onclick="printWithMode(false)">Print Without Header &amp; Footer (Pad)</button>
    </div>
</div>

<div class="sheet">
    <div>
        <div class="pad-header">
            <div class="pad-header-inner">
                <img src="{{ $padSettings->header_logo ?: asset('images/biomedical-trade-logo.png') }}" alt="{{ $padSettings->company_name }}">
                @if($padSettings->company_tagline)
                    <div class="pad-tagline">{{ $padSettings->company_tagline }}</div>
                @endif
            </div>
        </div>

        <div class="cert-title">Warranty Certificate &amp; Condition</div>

        <p class="body-text">
            The above equipment has been supplied as per your purchase order (Bill no: <strong>{{ $sale->invoice_no }}</strong>),
            terms &amp; conditions. The same has been installed and handed over in satisfactory working condition.
            <strong>{{ $sale->product_name }}</strong>,
            Brand: <strong>{{ $sale->brand_name ?? '—' }}</strong>,
            Model: <strong>{{ $sale->model_name ?? '—' }}</strong>,
            Origin: <strong>{{ $sale->origin_name ?? '—' }}</strong>@if($sale->serial_no), SN: <strong>{{ $sale->serial_no }}</strong>@endif.
        </p>

        <p class="body-text">
            The warranty period starts on:
            <strong>{{ optional($sale->warranty_start_date)->format('d F Y') ?? optional($sale->sale_date)->format('d F Y') }}</strong>
            and expires on:
            <strong>{{ optional($sale->warranty_end_date)->format('d F Y') ?? ($sale->warranty ?: 'As per invoice terms') }}</strong>.
        </p>

        @php
            $conditions = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $padSettings->warranty_conditions)));
        @endphp
        <ul class="bullets">
            @foreach($conditions as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>

        <div class="sign-area">
            <div>Thanking you,</div>
            <div style="margin-top:46px; font-weight:700;">{{ $padSettings->company_name }}</div>
        </div>
    </div>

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
