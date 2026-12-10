@extends('layouts.admin')

@section('title', 'Quotes & Inquiries &bull; DIARAX Admin')
@section('page_title', 'Quotes & Inquiries')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Hospital Quotes &amp; Inquiries</h1>
            <p class="text-xs text-slate-500 mt-1">Filter, search, edit, delete, and update the status of incoming inquiries.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.inquiries', request()->except('status', 'page')) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-white border text-slate-700' }}">All</a>
            <a href="{{ route('admin.inquiries', array_merge(request()->except('page'), ['status' => 'new'])) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'new' ? 'bg-amber-600 text-white' : 'bg-white border text-slate-700' }}">New</a>
            <a href="{{ route('admin.inquiries', array_merge(request()->except('page'), ['status' => 'reviewed'])) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'reviewed' ? 'bg-indigo-600 text-white' : 'bg-white border text-slate-700' }}">Reviewed</a>
            <a href="{{ route('admin.inquiries', array_merge(request()->except('page'), ['status' => 'contacted'])) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'contacted' ? 'bg-sky-600 text-white' : 'bg-white border text-slate-700' }}">Contacted</a>
            <a href="{{ route('admin.inquiries', array_merge(request()->except('page'), ['status' => 'closed'])) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'closed' ? 'bg-emerald-600 text-white' : 'bg-white border text-slate-700' }}">Closed</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.inquiries') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center gap-3">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="flex-1 min-w-[220px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone, hospital, or message..."
                   class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>
        <div>
            <select name="per_page" onchange="this.form.submit()" class="px-3 py-2 border border-slate-300 rounded-xl text-xs bg-white">
                @foreach([10, 15, 25, 50] as $size)
                    <option value="{{ $size }}" {{ (int) request('per_page', 15) === $size ? 'selected' : '' }}>{{ $size }} / page</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition">Search</button>
        @if(request('search') || request('status') || request('type'))
            <a href="{{ route('admin.inquiries') }}" class="px-3 py-2 text-xs text-slate-600 hover:text-slate-900 font-medium">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Contact Person</th>
                        <th class="py-3 px-4">Hospital / Country</th>
                        <th class="py-3 px-4">Inquiry Type</th>
                        <th class="py-3 px-4">Model / Subject</th>
                        <th class="py-3 px-4">Message</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($inquiries as $inq)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 font-bold text-slate-900">#{{ $inq->id }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $inq->full_name }}</div>
                                <div class="text-slate-400">{{ $inq->email }}</div>
                                @if($inq->phone)
                                    <div class="text-[11px] text-slate-500">{{ $inq->phone }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold">{{ $inq->organization ?? 'Not specified' }}</div>
                                <div class="text-slate-400">{{ $inq->country ?? 'Global' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $inq->inquiry_type === 'quote' ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $inq->inquiry_type }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($inq->product)
                                    <span class="font-bold text-sky-700 block">{{ $inq->product->model_code }}</span>
                                @endif
                                <span class="text-slate-600">{{ $inq->subject ?? 'General' }}</span>
                            </td>
                            <td class="py-3 px-4 max-w-sm">
                                <p class="line-clamp-3 text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100">
                                    {{ $inq->message }}
                                </p>
                            </td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.inquiries.status', $inq->id) }}" method="POST">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="text-xs py-1 px-2 rounded-lg border border-slate-200 bg-white font-medium">
                                        <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>New</option>
                                        <option value="reviewed" {{ $inq->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="closed" {{ $inq->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-slate-400 whitespace-nowrap">
                                {{ $inq->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick='openEditInquiryModal(@json($inq))'
                                            class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-lg transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.inquiries.destroy', $inq->id) }}" method="POST" onsubmit="return confirm('Delete inquiry #{{ $inq->id }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold rounded-lg transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-slate-400">No inquiries found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500">
                @if($inquiries->total() > 0)
                    Showing {{ $inquiries->firstItem() }} to {{ $inquiries->lastItem() }} of {{ $inquiries->total() }} inquiries
                @else
                    Showing 0 inquiries
                @endif
            </div>
            <div>
                {{ $inquiries->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Inquiry Modal -->
<div id="editInquiryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
            <h3 class="text-lg font-bold text-slate-900">Edit Inquiry <span id="edit_inq_id_label" class="text-blue-600"></span></h3>
            <button type="button" onclick="closeEditInquiryModal()" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>

        <form id="editInquiryForm" method="POST" action="" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Full Name *</label>
                <input type="text" name="full_name" id="edit_full_name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" id="edit_email" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Phone</label>
                <input type="text" name="phone" id="edit_phone" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Organization / Hospital</label>
                <input type="text" name="organization" id="edit_organization" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Country</label>
                <input type="text" name="country" id="edit_country" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Inquiry Type</label>
                <select name="inquiry_type" id="edit_inquiry_type" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                    <option value="quote">Quote</option>
                    <option value="general">General</option>
                    <option value="support">Support</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Subject</label>
                <input type="text" name="subject" id="edit_subject" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" id="edit_status" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                    <option value="new">New</option>
                    <option value="reviewed">Reviewed</option>
                    <option value="contacted">Contacted</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block font-semibold text-slate-700 mb-1">Message *</label>
                <textarea name="message" id="edit_message" rows="4" required class="w-full px-3 py-2 border border-slate-300 rounded-lg"></textarea>
            </div>

            <div class="md:col-span-2 flex justify-end gap-2 pt-3 border-t border-slate-200">
                <button type="button" onclick="closeEditInquiryModal()" class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditInquiryModal(inq) {
        const modal = document.getElementById('editInquiryModal');
        const form = document.getElementById('editInquiryForm');
        form.action = "{{ url('/admin/inquiries') }}/" + inq.id;
        document.getElementById('edit_inq_id_label').textContent = '#' + inq.id;
        document.getElementById('edit_full_name').value = inq.full_name || '';
        document.getElementById('edit_email').value = inq.email || '';
        document.getElementById('edit_phone').value = inq.phone || '';
        document.getElementById('edit_organization').value = inq.organization || '';
        document.getElementById('edit_country').value = inq.country || '';
        document.getElementById('edit_inquiry_type').value = inq.inquiry_type || 'general';
        document.getElementById('edit_subject').value = inq.subject || '';
        document.getElementById('edit_status').value = inq.status || 'new';
        document.getElementById('edit_message').value = inq.message || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditInquiryModal() {
        const modal = document.getElementById('editInquiryModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
