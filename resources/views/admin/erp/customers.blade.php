@extends('layouts.admin')

@section('title', 'Customers Management • DIARAX Admin')
@section('page_title', 'Customers Management')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-slate-900">Customers &amp; Diagnostic Centers</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage Customer IDs, contact details, and linked Area MKT / Area RFFM / Area RFFT referrals</p>
        </div>
        <button type="button" onclick="openAddCustomerModal()" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Customer</span>
        </button>
    </div>

    <!-- Search Bar -->
    <form method="GET" action="{{ route('admin.customers.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Customer ID, Name, Contact Number, Area MKT / RFFM / RFFT ID..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.customers.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <!-- Customers Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Customer ID</th>
                        <th class="py-3 px-4">Customer Name &amp; Address</th>
                        <th class="py-3 px-4">Contact Person &amp; Number</th>
                        <th class="py-3 px-4">AREA MKT ID</th>
                        <th class="py-3 px-4">AREA RFFM ID</th>
                        <th class="py-3 px-4">AREA RFFT ID</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($customers->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-blue-700">{{ $customer->customer_id }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $customer->customer_name }}</div>
                                @if($customer->customer_address)
                                    <div class="text-[11px] text-slate-500">{{ $customer->customer_address }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $customer->contact_person ?: '-' }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $customer->contact_number ?: '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if($customer->area_mkt_code)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $customer->area_mkt_code }}</span>
                                    @if($customer->areaMkt)
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $customer->areaMkt->name }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($customer->area_rffm_code)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $customer->area_rffm_code }}</span>
                                    @if($customer->areaRffm)
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $customer->areaRffm->name }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($customer->area_rfft_code)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-50 text-amber-700 border border-amber-200">{{ $customer->area_rfft_code }}</span>
                                    @if($customer->areaRfft)
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $customer->areaRfft->name }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='openEditCustomerModal(@json($customer))' class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition cursor-pointer">Edit</button>
                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete customer {{ $customer->customer_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[11px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">No customers added yet. Click "Add Customer" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $customers->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Customer Modal -->
<div id="addCustomerModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">Add Customer</h3>
            <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.customers.store') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER ID *</label>
                        <input type="text" name="customer_id" required placeholder="e.g. CITY-BAR-BAR-0001" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER NAME *</label>
                        <input type="text" name="customer_name" required placeholder="e.g. SAFE LIFE DIAGNOSTICS CENTER & HOSPITAL" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER ADDRESS</label>
                    <input type="text" name="customer_address" placeholder="e.g. SBMCH FRONT SIDE, BAND ROAD, BARISHAL" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT PERSON</label>
                        <input type="text" name="contact_person" placeholder="e.g. AL AMIN, MANAGING DIRECTOR" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                        <input type="text" name="contact_number" placeholder="e.g. 01911113162" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-800">Referral Links (Area MKT / Area RFFM / Area RFFT)</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA MKT ID</label>
                            <select name="area_mkt_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area MKT --</option>
                                @foreach($mktAgents as $mkt)
                                    <option value="{{ $mkt->id }}">{{ $mkt->code }} ({{ $mkt->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFM ID</label>
                            <select name="area_rffm_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area RFFM --</option>
                                @foreach($rffmAgents as $rffm)
                                    <option value="{{ $rffm->id }}">{{ $rffm->code }} ({{ $rffm->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFT ID</label>
                            <select name="area_rfft_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area RFFT --</option>
                                @foreach($rfftAgents as $rfft)
                                    <option value="{{ $rfft->id }}">{{ $rfft->code }} ({{ $rfft->name }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editCustomerModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">Edit Customer</h3>
            <button type="button" onclick="document.getElementById('editCustomerModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form id="editCustomerForm" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER ID *</label>
                        <input type="text" id="edit_cust_id" name="customer_id" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER NAME *</label>
                        <input type="text" id="edit_cust_name" name="customer_name" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CUSTOMER ADDRESS</label>
                    <input type="text" id="edit_cust_address" name="customer_address" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT PERSON</label>
                        <input type="text" id="edit_cust_person" name="contact_person" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                        <input type="text" id="edit_cust_number" name="contact_number" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-800">Referral Links (Area MKT / Area RFFM / Area RFFT)</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA MKT ID</label>
                            <select id="edit_cust_mkt" name="area_mkt_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area MKT --</option>
                                @foreach($mktAgents as $mkt)
                                    <option value="{{ $mkt->id }}">{{ $mkt->code }} ({{ $mkt->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFM ID</label>
                            <select id="edit_cust_rffm" name="area_rffm_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area RFFM --</option>
                                @foreach($rffmAgents as $rffm)
                                    <option value="{{ $rffm->id }}">{{ $rffm->code }} ({{ $rffm->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">AREA RFFT ID</label>
                            <select id="edit_cust_rfft" name="area_rfft_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Area RFFT --</option>
                                @foreach($rfftAgents as $rfft)
                                    <option value="{{ $rfft->id }}">{{ $rfft->code }} ({{ $rfft->name }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('editCustomerModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Update Customer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddCustomerModal() {
        document.getElementById('addCustomerModal').classList.remove('hidden');
    }

    function openEditCustomerModal(cust) {
        document.getElementById('editCustomerForm').action = '/admin/customers/' + cust.id;
        document.getElementById('edit_cust_id').value = cust.customer_id || '';
        document.getElementById('edit_cust_name').value = cust.customer_name || '';
        document.getElementById('edit_cust_address').value = cust.customer_address || '';
        document.getElementById('edit_cust_person').value = cust.contact_person || '';
        document.getElementById('edit_cust_number').value = cust.contact_number || '';
        document.getElementById('edit_cust_mkt').value = cust.area_mkt_id || '';
        document.getElementById('edit_cust_rffm').value = cust.area_rffm_id || '';
        document.getElementById('edit_cust_rfft').value = cust.area_rfft_id || '';
        document.getElementById('editCustomerModal').classList.remove('hidden');
    }
</script>
@endsection
