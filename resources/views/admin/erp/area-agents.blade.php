@extends('layouts.admin')

@php
    $titles = [
        'rffm' => ['label' => 'AREA RFFM (Manager)', 'id_label' => 'AREA RFFM ID', 'name_label' => 'AREA RFFM NAME'],
        'rfft' => ['label' => 'AREA RFFT (Technologist)', 'id_label' => 'AREA RFFT ID', 'name_label' => 'AREA RFFT NAME'],
        'mkt' => ['label' => 'AREA MKT (Company)', 'id_label' => 'AREA MKT ID', 'name_label' => 'AREA MKT NAME'],
    ];
    $meta = $titles[$type];
@endphp

@section('title', $meta['label'] . ' • DIARAX Admin')
@section('page_title', $meta['label'])

@section('content')
<div class="space-y-6">
    <!-- Type Switcher Tabs -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.area-agents.index', 'rffm') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $type === 'rffm' ? 'bg-blue-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                AREA RFFM (Manager) <span class="ml-1 opacity-75">({{ $counts['rffm'] }})</span>
            </a>
            <a href="{{ route('admin.area-agents.index', 'rfft') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $type === 'rfft' ? 'bg-blue-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                AREA RFFT (Technologist) <span class="ml-1 opacity-75">({{ $counts['rfft'] }})</span>
            </a>
            <a href="{{ route('admin.area-agents.index', 'mkt') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $type === 'mkt' ? 'bg-blue-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                AREA MKT (Company) <span class="ml-1 opacity-75">({{ $counts['mkt'] }})</span>
            </a>
        </div>

        <button type="button" onclick="document.getElementById('addAgentModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add {{ strtoupper($type) }}</span>
        </button>
    </div>

    <!-- Search -->
    <form method="GET" action="{{ route('admin.area-agents.index', $type) }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by {{ $meta['id_label'] }}, Name, Designation, or Contact Number..." class="flex-1 w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none">
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.area-agents.index', $type) }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear</a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">{{ $meta['id_label'] }}</th>
                        <th class="py-3 px-4">{{ $meta['name_label'] }}</th>
                        <th class="py-3 px-4">DESIGNATION</th>
                        <th class="py-3 px-4">CONTACT NUMBER</th>
                        <th class="py-3 px-4">COMMISSION (PERCENTAGE / FIXED)</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($agents as $agent)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ ($agents->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-blue-700">{{ $agent->code }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $agent->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $agent->designation ?: '-' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-700">{{ $agent->contact_number ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $agent->commission_type === 'percentage' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $agent->formattedCommission() }} ({{ ucfirst($agent->commission_type) }})
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='openEditAgentModal(@json($agent))' class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition cursor-pointer">Edit</button>
                                <form action="{{ route('admin.area-agents.destroy', $agent->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ $agent->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg hover:bg-rose-50 text-rose-600 text-[11px] font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">No {{ strtoupper($type) }} records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($agents->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $agents->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Agent Modal -->
<div id="addAgentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="font-heading text-base font-bold text-slate-900">ADD {{ $meta['label'] }}</h3>
            <button type="button" onclick="document.getElementById('addAgentModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.area-agents.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">{{ $meta['id_label'] }} *</label>
                    <input type="text" name="code" required placeholder="e.g. BAR-HAA-MAP" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">{{ $meta['name_label'] }} *</label>
                    <input type="text" name="name" required placeholder="e.g. HAFEZ MD. AL AMIN" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">DESIGNATION</label>
                    <input type="text" name="designation" placeholder="e.g. MANAGER & PARTNER" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                    <input type="text" name="contact_number" placeholder="e.g. 01911113162" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Commission Type *</label>
                    <select name="commission_type" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white font-semibold">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Price (Taka)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Commission Value *</label>
                    <input type="number" step="0.01" min="0" name="commission_value" value="10" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                </div>
            </div>
            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('addAgentModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Agent Modal -->
<div id="editAgentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="font-heading text-base font-bold text-slate-900">Edit {{ $meta['label'] }}</h3>
            <button type="button" onclick="document.getElementById('editAgentModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">&times;</button>
        </div>
        <form id="editAgentForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_agent_type" name="type" value="{{ $type }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">{{ $meta['id_label'] }} *</label>
                    <input type="text" id="edit_agent_code" name="code" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">{{ $meta['name_label'] }} *</label>
                    <input type="text" id="edit_agent_name" name="name" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">DESIGNATION</label>
                    <input type="text" id="edit_agent_designation" name="designation" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">CONTACT NUMBER</label>
                    <input type="text" id="edit_agent_contact" name="contact_number" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 font-mono">
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Commission Type *</label>
                    <select id="edit_agent_comm_type" name="commission_type" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white font-semibold">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Price (Taka)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Commission Value *</label>
                    <input type="number" step="0.01" min="0" id="edit_agent_comm_value" name="commission_value" required class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white font-mono">
                </div>
            </div>
            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('editAgentModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancel</button>
                <button type="submit" class="px-6 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white cursor-pointer">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditAgentModal(agent) {
        document.getElementById('editAgentForm').action = '/admin/area-agents/' + agent.id;
        document.getElementById('edit_agent_type').value = agent.type;
        document.getElementById('edit_agent_code').value = agent.code || '';
        document.getElementById('edit_agent_name').value = agent.name || '';
        document.getElementById('edit_agent_designation').value = agent.designation || '';
        document.getElementById('edit_agent_contact').value = agent.contact_number || '';
        document.getElementById('edit_agent_comm_type').value = agent.commission_type || 'percentage';
        document.getElementById('edit_agent_comm_value').value = agent.commission_value ?? 0;
        document.getElementById('editAgentModal').classList.remove('hidden');
    }
</script>
@endsection
