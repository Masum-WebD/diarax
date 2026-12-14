@extends('layouts.admin')

@section('title', 'View Field Inquiry • ' . ($header->hospital_name ?? ''))
@section('page_title', 'Field Inquiry Report Details')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $header->hospital_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $header->address }} |
                Upazila: <strong>{{ $header->upazila ?? '—' }}</strong>,
                District: <strong>{{ $header->district ?? '—' }}</strong>,
                Division: <strong>{{ $header->division ?? '—' }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl">&larr; Back</a>
            <a href="{{ route('admin.field-inquiries.edit-group', $groupKey) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl">Edit Report</a>
            <a href="{{ route('admin.field-inquiries.print', $groupKey) }}" target="_blank" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl">Print Report</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-100 text-slate-700 uppercase text-[11px] border-b border-slate-300">
                    <tr>
                        <th class="px-3 py-2.5 border-r border-slate-200">SN</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Hospital / Clinic &amp; Address</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Upazila / District / Division</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Manager &amp; Phone</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Category</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Brand</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Origin</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Model</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">QTY &amp; Year</th>
                        <th class="px-3 py-2.5 border-r border-slate-200 min-w-[200px]">Purchase Price:</th>
                        <th class="px-3 py-2.5 border-r border-slate-200">Tech. Name &amp; Number</th>
                        <th class="px-3 py-2.5 text-rose-700">New Demand:</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php $rowspan = $rows->count(); @endphp
                    @foreach($rows as $idx => $row)
                        <tr class="align-top hover:bg-slate-50">
                            @if($idx === 0)
                                <td rowspan="{{ $rowspan }}" class="px-3 py-2.5 font-bold border-r border-slate-200 bg-white">01</td>
                                <td rowspan="{{ $rowspan }}" class="px-3 py-2.5 border-r border-slate-200 bg-white">
                                    <div class="font-bold text-slate-900">{{ $row->hospital_name }}</div>
                                    <div class="text-slate-500">{{ $row->address }}</div>
                                </td>
                                <td rowspan="{{ $rowspan }}" class="px-3 py-2.5 border-r border-slate-200 bg-white">
                                    {{ collect([$row->upazila, $row->district, $row->division])->filter()->implode(', ') ?: '—' }}
                                </td>
                                <td rowspan="{{ $rowspan }}" class="px-3 py-2.5 border-r border-slate-200 bg-white">
                                    <div class="font-semibold">{{ $row->manager_name ?? '—' }}</div>
                                    <div class="text-slate-500">{{ $row->manager_phone ?? '' }}</div>
                                </td>
                            @endif
                            <td class="px-3 py-2.5 font-semibold border-r border-slate-200">{{ $row->category ?? '—' }}</td>
                            <td class="px-3 py-2.5 border-r border-slate-200">{{ $row->brand ?? '' }}</td>
                            <td class="px-3 py-2.5 border-r border-slate-200">{{ $row->origin ?? '' }}</td>
                            <td class="px-3 py-2.5 font-mono border-r border-slate-200">{{ $row->model ?? '' }}</td>
                            <td class="px-3 py-2.5 border-r border-slate-200">{{ $row->quantity }} {{ $row->purchase_year ? '(' . $row->purchase_year . ')' : '' }}</td>
                            <td class="p-0 border-r border-slate-200">
                                @php $pItems = $row->price_items ?? []; @endphp
                                @if(!empty($pItems) && count($pItems) > 0)
                                    <table class="w-full text-[11px] border-collapse">
                                        @foreach($pItems as $pi)
                                            <tr class="border-b last:border-b-0 border-slate-200">
                                                <td class="px-2 py-1 border-r border-slate-200 font-medium text-slate-700 w-1/2">{{ $pi['label'] ?? '' }}</td>
                                                <td class="px-2 py-1 text-center font-semibold text-slate-900">{{ $pi['value'] ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <div class="px-3 py-2 text-center font-semibold">{{ $row->purchase_price ?: ($row->reagent_purchase_price ?: '—') }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 border-r border-slate-200">{{ $row->tech_name ?? '' }}{{ $row->tech_phone ? ' - ' . $row->tech_phone : '' }}</td>
                            <td class="px-3 py-2.5 font-semibold text-rose-600">{{ $row->new_demand ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
