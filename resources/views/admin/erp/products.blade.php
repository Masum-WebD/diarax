@extends('layouts.admin')

@section('title', 'ERP Products Management • DIARAX Admin')
@section('page_title', 'ERP Products Catalog')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-slate-900">ERP Products &amp; Inventory Items</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage product codes, brand, model, origin, units, supplier, and product imagery</p>
        </div>
        <button type="button" onclick="document.getElementById('addErpProductModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Product</span>
        </button>
    </div>

    <form method="GET" action="{{ route('admin.erp-products.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Product Code, Name, Brand, Model, or Supplier..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.erp-products.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4">Product Code &amp; Type</th>
                        <th class="py-3 px-4">Product Name</th>
                        <th class="py-3 px-4">Qty &amp; Unit</th>
                        <th class="py-3 px-4">Brand / Model / Origin</th>
                        <th class="py-3 px-4">Supplier Name</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($products->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center">
                                    @if($prod->image)
                                        <img src="{{ $prod->image }}" alt="{{ $prod->product_name }}" class="w-full h-full object-contain">
                                    @else
                                        <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-mono font-bold text-blue-700">{{ $prod->product_code }}</div>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $prod->product_type }}</span>
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $prod->product_name }}</td>
                            <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ (int)$prod->quantity == $prod->quantity ? (int)$prod->quantity : $prod->quantity }} {{ $prod->unit }}</td>
                            <td class="py-3 px-4 text-slate-600">
                                <div><strong class="text-slate-800">{{ $prod->brand_name ?: '-' }}</strong> &bull; {{ $prod->model_name ?: '-' }}</div>
                                <div class="text-[10px] text-slate-400">Origin: {{ $prod->origin_name ?: '-' }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-700 font-medium">{{ $prod->supplier_name ?: '-' }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='openEditErpProductModal(@json($prod))' class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition cursor-pointer">Edit</button>
                                <form action="{{ route('admin.erp-products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ $prod->product_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[11px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">No ERP products added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $products->links() }}</div>
        @endif
    </div>
</div>

<!-- Add ERP Product Modal -->
<div id="addErpProductModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">ADD PRODUCTS</h3>
            <button type="button" onclick="document.getElementById('addErpProductModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.erp-products.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT TYPE *</label>
                        <input type="text" name="product_type" value="BRAND NEW" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT CODE *</label>
                        <input type="text" name="product_code" required placeholder="e.g. MTS-PTN-DHA-0001" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT NAME *</label>
                        <input type="text" name="product_name" required placeholder="e.g. HEMATOLOGY ANALYZER -3 PART" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">QUANTITY *</label>
                        <input type="number" step="0.01" min="0" name="quantity" value="1" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">UNIT *</label>
                        <select name="unit" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                            <option value="UNIT">UNIT</option>
                            <option value="BOX">BOX</option>
                            <option value="PCS">PCS</option>
                            <option value="PER">PER</option>
                            <option value="PACKET">PACKET</option>
                            <option value="CARTON">CARTON</option>
                            <option value="JOB">JOB</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">BRAND NAME</label>
                        <input type="text" name="brand_name" placeholder="e.g. DIARAX" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">MODEL NAME</label>
                        <input type="text" name="model_name" placeholder="e.g. CELL MASTER-3" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">ORIGIN NAME</label>
                        <input type="text" name="origin_name" placeholder="e.g. S. KOREA" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME</label>
                        <select name="supplier_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->supplier_name }} ({{ $sup->supplier_id }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Product Image</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 1: Upload File</span>
                            <input type="hidden" name="image_base64" id="add_erp_prod_b64" value="">
                            <input type="file" name="image_file" accept="image/*" onchange="erpCompressImage(this, 'add_erp_prod_b64', 'add_erp_prod_prev')" class="block w-full text-xs text-slate-500">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 2: Image URL</span>
                            <input type="text" name="image_url" placeholder="https://... or /uploads/..." class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                    <img id="add_erp_prod_prev" src="" class="hidden h-16 w-16 object-contain rounded-lg border bg-white p-1">
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('addErpProductModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit ERP Product Modal -->
<div id="editErpProductModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh;">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <h3 class="font-heading text-base font-bold text-slate-900">Edit Product</h3>
            <button type="button" onclick="document.getElementById('editErpProductModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form id="editErpProductForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT TYPE *</label>
                        <input type="text" id="edit_ep_type" name="product_type" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT CODE *</label>
                        <input type="text" id="edit_ep_code" name="product_code" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">PRODUCT NAME *</label>
                        <input type="text" id="edit_ep_name" name="product_name" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">QUANTITY *</label>
                        <input type="number" step="0.01" min="0" id="edit_ep_qty" name="quantity" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">UNIT *</label>
                        <select id="edit_ep_unit" name="unit" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-semibold">
                            <option value="UNIT">UNIT</option>
                            <option value="BOX">BOX</option>
                            <option value="PCS">PCS</option>
                            <option value="PER">PER</option>
                            <option value="PACKET">PACKET</option>
                            <option value="CARTON">CARTON</option>
                            <option value="JOB">JOB</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">BRAND NAME</label>
                        <input type="text" id="edit_ep_brand" name="brand_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">MODEL NAME</label>
                        <input type="text" id="edit_ep_model" name="model_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">ORIGIN NAME</label>
                        <input type="text" id="edit_ep_origin" name="origin_name" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">SUPPLIER NAME</label>
                        <select id="edit_ep_supplier" name="supplier_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->supplier_name }} ({{ $sup->supplier_id }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Update Image</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 1: Upload File</span>
                            <input type="hidden" name="image_base64" id="edit_erp_prod_b64" value="">
                            <input type="file" name="image_file" accept="image/*" onchange="erpCompressImage(this, 'edit_erp_prod_b64', 'edit_erp_prod_prev')" class="block w-full text-xs text-slate-500">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1">Option 2: Image URL</span>
                            <input type="text" name="image_url" placeholder="Leave blank to keep current" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 font-mono">
                        </div>
                    </div>
                    <img id="edit_erp_prod_prev" src="" class="hidden h-16 w-16 object-contain rounded-lg border bg-white p-1">
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end space-x-2 flex-shrink-0">
                <button type="button" onclick="document.getElementById('editErpProductModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Update Product</button>
            </div>
        </form>
    </div>
</div>

<script>
    function erpCompressImage(input, b64Id, prevId) {
        const b64 = document.getElementById(b64Id);
        const prev = document.getElementById(prevId);
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            if (prev) { prev.src = e.target.result; prev.classList.remove('hidden'); }
            if (['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
                const img = new Image();
                img.onload = function() {
                    const maxDim = 1400;
                    let w = img.width, h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w >= h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                        else { w = Math.round((w * maxDim) / h); h = maxDim; }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w; canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    const outType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
                    const dataUrl = canvas.toDataURL(outType, 0.85);
                    if (b64 && dataUrl.startsWith('data:image/')) {
                        b64.value = dataUrl;
                        input.value = '';
                    }
                };
                img.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }

    function openEditErpProductModal(prod) {
        document.getElementById('editErpProductForm').action = '/admin/erp-products/' + prod.id;
        document.getElementById('edit_ep_type').value = prod.product_type || 'BRAND NEW';
        document.getElementById('edit_ep_code').value = prod.product_code || '';
        document.getElementById('edit_ep_name').value = prod.product_name || '';
        document.getElementById('edit_ep_qty').value = prod.quantity ?? 1;
        document.getElementById('edit_ep_unit').value = prod.unit || 'UNIT';
        document.getElementById('edit_ep_brand').value = prod.brand_name || '';
        document.getElementById('edit_ep_model').value = prod.model_name || '';
        document.getElementById('edit_ep_origin').value = prod.origin_name || '';
        document.getElementById('edit_ep_supplier').value = prod.supplier_id || '';
        document.getElementById('edit_erp_prod_b64').value = '';
        const prev = document.getElementById('edit_erp_prod_prev');
        if (prod.image) { prev.src = prod.image; prev.classList.remove('hidden'); } else { prev.classList.add('hidden'); }
        document.getElementById('editErpProductModal').classList.remove('hidden');
    }
</script>
@endsection
