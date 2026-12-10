<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIARAX Report - {{ strtoupper(str_replace('_', ' ', $reportType)) }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 1120px; margin: 0 auto; background: #fff; padding: 28px; border: 1px solid #cbd5e1; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 22px; letter-spacing: 1px; color: #0f172a; }
        .header p { margin: 4px 0 0; font-size: 13px; color: #475569; }
        .meta { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 14px; color: #334155; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; text-transform: uppercase; font-weight: 700; }
        .summary { margin-top: 14px; display: flex; gap: 24px; font-size: 13px; font-weight: 700; }
        .actions { text-align: right; margin-bottom: 12px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { background: #0f172a; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-blue { background: #1d4ed8; }
        body.no-pad .pad-logo-wrap { visibility: hidden; }
        .pad-logo-wrap { text-align: center; margin-bottom: 8px; }
        .pad-logo-wrap img { max-height: 56px; width: auto; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; padding: 0; max-width: 100%; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<div class="actions">
    <button class="btn btn-blue" onclick="document.body.classList.remove('no-pad'); setTimeout(() => window.print(), 60);">Print With Header (Full)</button>
    <button class="btn" onclick="document.body.classList.add('no-pad'); setTimeout(() => window.print(), 60);">Print Without Header (Pad)</button>
</div>
<div class="sheet">
    <div class="header">
        <div class="pad-logo-wrap">
            <img src="{{ $padSettings->header_logo ?: asset('images/biomedical-trade-logo.png') }}" alt="{{ $padSettings->company_name ?? 'Biomedical Trade' }}">
        </div>
        <h1>{{ strtoupper($padSettings->company_name ?? 'BIOMEDICAL TRADE') }}</h1>
        <p>{{ strtoupper(str_replace('_', ' ', $reportType)) }}</p>
    </div>
    <div class="meta">
        <span>Date Range: {{ $from ?: 'All' }} to {{ $to ?: 'All' }} {{ $keyword ? "| Filter: $keyword" : '' }}</span>
        <span>Printed: {{ now()->format('d M Y h:i A') }} | Total Records: {{ $rows->count() }}</span>
    </div>

    <table>
        <thead>
            @if(in_array($reportType, ['sales', 'today_sales', 'customer_due_payment_list']))
                <tr><th>SL</th><th>Date</th><th>Invoice</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Paid</th><th>Due</th></tr>
            @elseif(in_array($reportType, ['purchase', 'today_purchase', 'supplier_due_payment_list']))
                <tr><th>SL</th><th>Date</th><th>Invoice</th><th>Supplier</th><th>Product</th><th>Qty</th><th>Price</th><th>Paid</th><th>Due</th></tr>
            @elseif($reportType === 'product_warranty')
                <tr><th>SL</th><th>Bill No</th><th>Customer</th><th>Product</th><th>Model</th><th>Serial</th><th>Warranty</th><th>Expires</th></tr>
            @elseif(in_array($reportType, ['supplier_list', 'supplier_name']))
                <tr><th>SL</th><th>Supplier ID</th><th>Name</th><th>Phone</th><th>Address</th></tr>
            @elseif(in_array($reportType, ['customer_list', 'customer_name']))
                <tr><th>SL</th><th>Customer ID</th><th>Name</th><th>Phone</th><th>MKT ID</th><th>RFFM ID</th><th>RFFT ID</th><th>Address</th></tr>
            @elseif(in_array($reportType, ['area_rffm_list', 'area_rfft_list', 'area_mkt_list']))
                <tr><th>SL</th><th>Agent ID</th><th>Name</th><th>Phone</th><th>Commission</th><th>Address</th></tr>
            @elseif(in_array($reportType, ['area_rffm_payment_list', 'area_rfft_payment_list', 'area_mkt_payment_list']))
                <tr><th>SL</th><th>Date</th><th>Invoice</th><th>Agent</th><th>Product</th><th>Sale Total</th><th>Commission</th></tr>
            @elseif($reportType === 'field_inquiry_report')
                <tr><th>SL</th><th>Hospital Name & Address</th><th>Upazila / District / Division</th><th>Manager</th><th>Category / Brand / Origin / Model</th><th>Qty / Year</th><th>Purchase / Reagent</th><th>New Demand</th><th>Tech</th></tr>
            @endif
        </thead>
        <tbody>
            @foreach($rows as $idx => $row)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    @if(in_array($reportType, ['sales', 'today_sales', 'customer_due_payment_list']))
                        <td>{{ optional($row->sale_date)->format('d-m-Y') }}</td>
                        <td>{{ $row->invoice_no }}</td>
                        <td>{{ $row->customer_name }}</td>
                        <td>{{ $row->product_name }} ({{ $row->model_name }})</td>
                        <td>{{ $row->quantity }} {{ $row->unit }}</td>
                        <td>{{ number_format($row->total_amount, 2) }}</td>
                        <td>{{ number_format($row->paid_amount, 2) }}</td>
                        <td>{{ number_format($row->due_amount, 2) }}</td>
                    @elseif(in_array($reportType, ['purchase', 'today_purchase', 'supplier_due_payment_list']))
                        <td>{{ optional($row->purchase_date)->format('d-m-Y') }}</td>
                        <td>{{ $row->supplier_bill_no }}</td>
                        <td>{{ $row->supplier_name }}</td>
                        <td>{{ $row->product_name }} ({{ $row->model_name }})</td>
                        <td>{{ $row->quantity }} {{ $row->unit }}</td>
                        <td>{{ number_format($row->purchase_price, 2) }}</td>
                        <td>{{ number_format($row->paid_amount, 2) }}</td>
                        <td>{{ number_format($row->due_amount, 2) }}</td>
                    @elseif($reportType === 'product_warranty')
                        <td>{{ $row->invoice_no }}</td>
                        <td>{{ $row->customer_name }}</td>
                        <td>{{ $row->product_name }}</td>
                        <td>{{ $row->model_name }}</td>
                        <td>{{ $row->serial_no }}</td>
                        <td>{{ $row->warranty }}</td>
                        <td>{{ optional($row->warranty_end_date)->format('d-m-Y') }}</td>
                    @elseif(in_array($reportType, ['supplier_list', 'supplier_name']))
                        <td>{{ $row->supplier_id }}</td>
                        <td>{{ $row->supplier_name }}</td>
                        <td>{{ $row->contact_number }}</td>
                        <td>{{ $row->supplier_address }}</td>
                    @elseif(in_array($reportType, ['customer_list', 'customer_name']))
                        <td>{{ $row->customer_id }}</td>
                        <td>{{ $row->customer_name }}</td>
                        <td>{{ $row->contact_number }}</td>
                        <td>{{ $row->area_mkt_code ?? $row->areaMkt?->code ?? '—' }}</td>
                        <td>{{ $row->area_rffm_code ?? $row->areaRffm?->code ?? '—' }}</td>
                        <td>{{ $row->area_rfft_code ?? $row->areaRfft?->code ?? '—' }}</td>
                        <td>{{ $row->customer_address }}</td>
                    @elseif(in_array($reportType, ['area_rffm_list', 'area_rfft_list', 'area_mkt_list']))
                        <td>{{ $row->code }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->contact_number }}</td>
                        <td>{{ $row->commission_type === 'percentage' ? $row->commission_value . '%' : number_format($row->commission_value, 2) }}</td>
                        <td>{{ $row->designation }}</td>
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
                        <td>{{ optional($row->sale_date)->format('d-m-Y') }}</td>
                        <td>{{ $row->invoice_no }}</td>
                        <td>{{ $agent?->name }} ({{ $agent?->code }})</td>
                        <td>{{ $row->product_name }}</td>
                        <td>{{ number_format($row->total_amount, 2) }}</td>
                        <td>{{ number_format($commAmount, 2) }}</td>
                    @elseif($reportType === 'field_inquiry_report')
                        <td><strong>{{ $row->hospital_name }}</strong><br>{{ $row->address }}</td>
                        <td>{{ $row->upazila }} / {{ $row->district }} / {{ $row->division }}</td>
                        <td>{{ $row->manager_name }} ({{ $row->manager_phone }})</td>
                        <td>{{ $row->category }} / {{ $row->brand }} / {{ $row->origin }} / {{ $row->model }}</td>
                        <td>{{ $row->quantity }} ({{ $row->purchase_year }})</td>
                        <td>{{ number_format((float) $row->purchase_price, 2) }} / {{ number_format((float) $row->reagent_purchase_price, 2) }}</td>
                        <td>{{ $row->new_demand }}</td>
                        <td>{{ $row->tech_name }} ({{ $row->tech_phone }})</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(!empty($summary))
        <div class="summary">
            @if(isset($summary['total'])) <span>Total: ৳{{ number_format($summary['total'], 2) }}</span> @endif
            @if(isset($summary['paid'])) <span>Paid: ৳{{ number_format($summary['paid'], 2) }}</span> @endif
            @if(isset($summary['due'])) <span>Due: ৳{{ number_format($summary['due'], 2) }}</span> @endif
            @if(isset($summary['commission'])) <span>Total Commission: ৳{{ number_format($summary['commission'], 2) }}</span> @endif
        </div>
    @endif
</div>
</body>
</html>
