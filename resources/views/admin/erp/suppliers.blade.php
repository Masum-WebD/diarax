@extends('layouts.admin')

@section('title', 'Suppliers Management • DIARAX Admin')
@section('page_title', 'Suppliers Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-slate-900">Suppliers Directory</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage supplier IDs, addresses, and procurement contacts</p>
        </div>
        <button type="button" onclick="document.getElementById('addSupplierModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Supplier</span>
        </button>
    </div>

    <form method="GET" action="{{ route('admin.suppliers.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Supplier ID, Name, Contact Person or Number..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.suppliers.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">SUPPLIER ID</th>
                        <th class="py-3 px-4">SUPPLIER NAME</th>
                        <th class="py-3 px-4">SUPPLIER ADDRESS</th>
                        <th class="py-3 px-4">CONTACT PERSON</th>
                        <th class="py-3 px-4">CONTACT NUMBER</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($suppliers->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-blue-700">{{ $supplier->supplier_id }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $supplier->supplier_name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $supplier->supplier_address ?: '-' }}</td>
                            <td class="py-3 px-4 text-slate-700">{{ $supplier->contact_person ?: '-' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-700">{{ $supplier->contact_number ?: '-' }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='openEditSupplierModal(@json($supplier))' class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition cursor-pointer">Edit</button>
                                <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete supplier {{ $supplier->supplier_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[11px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">No suppliers added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $suppliers->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Supplier Modal -->
<div id="addSupplierModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="font-heading text-base font-bold text-slate-900">ADD SUPPLIER</h3>
            <button type="button" onclick="document.getElementById('addSupplierModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.suppliers.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER ID *</label>
                    <input type="text" name="supplier_id" required placeholder="e.g. MTS-PTN-DHA-0001" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME *</label>
                    <input type="text" name="supplier_name" required placeholder="e.g. MEDICALTECHNOLOGY SOLUTION" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER ADDRESS</label>
                <input type="text" name="supplier_address" placeholder="e.g. TOPKHANA, POLTON, DHAKA" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT PERSON</label>
                    <input type="text" name="contact_person" placeholder="e.g. AL AMIN, MANAGING DIRECTOR" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                    <input type="text" name="contact_number" placeholder="e.g. 01911113162" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
            </div>
            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('addSupplierModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div id="editSupplierModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="font-heading text-base font-bold text-slate-900">Edit Supplier</h3>
            <button type="button" onclick="document.getElementById('editSupplierModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form id="editSupplierForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER ID *</label>
                    <input type="text" id="edit_sup_id" name="supplier_id" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME *</label>
                    <input type="text" id="edit_sup_name" name="supplier_name" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER ADDRESS</label>
                <input type="text" id="edit_sup_address" name="supplier_address" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT PERSON</label>
                    <input type="text" id="edit_sup_person" name="contact_person" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                    <input type="text" id="edit_sup_number" name="contact_number" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
            </div>
            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('editSupplierModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Update Supplier</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditSupplierModal(sup) {
        document.getElementById('editSupplierForm').action = '/admin/suppliers/' + sup.id;
        document.getElementById('edit_sup_id').value = sup.supplier_id || '';
        document.getElementById('edit_sup_name').value = sup.supplier_name || '';
        document.getElementById('edit_sup_address').value = sup.supplier_address || '';
        document.getElementById('edit_sup_person').value = sup.contact_person || '';
        document.getElementById('edit_sup_number').value = sup.contact_number || '';
        document.getElementById('editSupplierModal').classList.remove('hidden');
    }
</script>
@endsection
