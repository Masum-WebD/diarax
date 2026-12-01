@extends('layouts.admin')

@section('title', 'News & Gallery Management • DIARAX Admin')
@section('page_title', 'News & Gallery')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-heading text-xl font-bold text-slate-900">News, Exhibitions &amp; Gallery Management</h2>
            <p class="text-xs text-slate-500">Publish trade fair updates, corporate announcements, and gallery highlights to /news-gallery</p>
        </div>
        <button
            type="button"
            onclick="openAddNewsModal()"
            class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-bold text-xs bg-blue-700 hover:bg-blue-800 text-white shadow-xs transition cursor-pointer"
        >
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add News / Gallery Item
        </button>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Entries</span>
            <span class="text-2xl font-bold text-slate-900 font-heading">{{ $totalCount }}</span>
            <span class="text-xs text-slate-500 block mt-0.5">All news &amp; gallery records</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Published Live</span>
            <span class="text-2xl font-bold text-emerald-600 font-heading">{{ $publishedCount }}</span>
            <span class="text-xs text-slate-500 block mt-0.5">Visible on /news-gallery</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Drafts</span>
            <span class="text-2xl font-bold text-amber-600 font-heading">{{ $draftCount }}</span>
            <span class="text-xs text-slate-500 block mt-0.5">Unpublished items</span>
        </div>
    </div>

    <!-- News & Gallery Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center">#</th>
                        <th class="py-3 px-4">Item Details</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Date &amp; Location</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($articles as $article)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 text-center font-mono text-slate-400 font-bold">
                                {{ $article->id }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-16 h-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
                                        @if($article->image)
                                            <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-full object-contain">
                                        @else
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 line-clamp-1">{{ $article->title }}</div>
                                        @if($article->summary)
                                            <div class="text-[11px] text-slate-500 line-clamp-1 max-w-md">{{ $article->summary }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $article->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div class="font-semibold">{{ $article->event_date ? $article->event_date->format('M d, Y') : 'N/A' }}</div>
                                @if($article->location)
                                    <div class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">{{ $article->location }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($article->is_published)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center space-x-1.5">
                                    <button
                                        type="button"
                                        onclick='openEditNewsModal(@json($article))'
                                        class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition cursor-pointer"
                                        title="Edit Item"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.news.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this News & Gallery item?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition cursor-pointer" title="Delete Item">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">
                                No news or gallery items added yet. Click "Add News / Gallery Item" above to create your first entry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add News & Gallery Modal -->
<div id="addNewsModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden;">
        <div class="flex items-center justify-between px-6 sm:px-7 py-4 border-b border-slate-100 flex-shrink-0 bg-white">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Add News / Gallery Item</h3>
                <p class="text-[11px] text-slate-500">Add a trade fair, corporate news update, or gallery photo</p>
            </div>
            <button type="button" onclick="closeAddNewsModal()" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-2xs cursor-pointer" title="Close Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden" style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 sm:p-7 space-y-4" style="overflow-y: auto; flex: 1 1 auto; min-height: 0;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Title *</label>
                        <input type="text" name="title" required placeholder="e.g. KIMES 2026 Exhibition Highlights" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Category *</label>
                        <select name="category" required class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50 font-medium">
                            <option value="Exhibition">Exhibition</option>
                            <option value="Gallery">Gallery</option>
                            <option value="Product Launch">Product Launch</option>
                            <option value="Corporate">Corporate</option>
                            <option value="Certification">Certification</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Event Date</label>
                        <input type="date" name="event_date" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Location</label>
                        <input type="text" name="location" placeholder="e.g. COEX, Seoul" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">URL Slug</label>
                        <input type="text" name="slug" placeholder="Auto-generated if blank" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Short Summary</label>
                    <textarea name="summary" rows="2" placeholder="Brief summary displayed on the News & Gallery card..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Full Article / Details</label>
                    <textarea name="content" rows="4" placeholder="Write complete event details, photo descriptions, or press release..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50"></textarea>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Featured Image / Gallery Photo</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200/90">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Option 1: Upload from Computer</span>
                            <input type="file" name="image_file" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200/90">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Option 2: Image Web URL</span>
                            <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-1 focus:ring-blue-600 focus:outline-none font-mono">
                        </div>
                    </div>
                </div>

                <label class="flex items-center space-x-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100 transition">
                    <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <div>
                        <span class="text-xs text-slate-800 font-bold block">Publish Immediately</span>
                        <span class="text-[10px] text-slate-500 block">Show publicly on the /news-gallery page</span>
                    </div>
                </label>
            </div>

            <div class="px-6 sm:px-7 py-4 flex items-center justify-end space-x-2.5 border-t border-slate-100 bg-slate-50/80 flex-shrink-0">
                <button type="button" onclick="closeAddNewsModal()" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200/70 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white shadow-xs transition cursor-pointer">
                    Save Item
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit News & Gallery Modal -->
<div id="editNewsModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs hidden overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 flex flex-col overflow-hidden" style="max-width: 780px; width: 95%; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden;">
        <div class="flex items-center justify-between px-6 sm:px-7 py-4 border-b border-slate-100 flex-shrink-0 bg-white">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Edit News / Gallery Item</h3>
                <p class="text-[11px] text-slate-500">Update details, photo, or publishing status</p>
            </div>
            <button type="button" onclick="closeEditNewsModal()" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-2xs cursor-pointer" title="Close Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="editNewsForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden" style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            @method('PUT')
            <div class="flex-1 overflow-y-auto p-6 sm:p-7 space-y-4" style="overflow-y: auto; flex: 1 1 auto; min-height: 0;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Title *</label>
                        <input type="text" id="edit_news_title" name="title" required class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Category *</label>
                        <select id="edit_news_category" name="category" required class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50 font-medium">
                            <option value="Exhibition">Exhibition</option>
                            <option value="Gallery">Gallery</option>
                            <option value="Product Launch">Product Launch</option>
                            <option value="Corporate">Corporate</option>
                            <option value="Certification">Certification</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Event Date</label>
                        <input type="date" id="edit_news_date" name="event_date" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Location</label>
                        <input type="text" id="edit_news_location" name="location" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">URL Slug</label>
                        <input type="text" id="edit_news_slug" name="slug" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Short Summary</label>
                    <textarea id="edit_news_summary" name="summary" rows="2" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Full Article / Details</label>
                    <textarea id="edit_news_content" name="content" rows="4" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none bg-slate-50"></textarea>
                </div>

                <div id="edit_news_current_img_box" class="hidden">
                    <span class="text-[11px] font-bold text-slate-600 block mb-1">Current Image:</span>
                    <div class="h-24 w-40 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 p-1">
                        <img id="edit_news_current_img" src="" alt="News Image" class="w-full h-full object-contain">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">Update Featured Image / Gallery Photo</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-white rounded-xl border border-slate-200/90">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Option 1: Upload New File</span>
                            <input type="file" name="image_file" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200/90">
                            <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Option 2: Image Web URL</span>
                            <input type="url" id="edit_news_url" name="image_url" placeholder="https://..." class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-1 focus:ring-blue-600 focus:outline-none font-mono">
                        </div>
                    </div>
                </div>

                <label class="flex items-center space-x-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100 transition">
                    <input type="checkbox" id="edit_news_published" name="is_published" value="1" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <div>
                        <span class="text-xs text-slate-800 font-bold block">Published Live</span>
                        <span class="text-[10px] text-slate-500 block">Show publicly on the /news-gallery page</span>
                    </div>
                </label>
            </div>

            <div class="px-6 sm:px-7 py-4 flex items-center justify-end space-x-2.5 border-t border-slate-100 bg-slate-50/80 flex-shrink-0">
                <button type="button" onclick="closeEditNewsModal()" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-200/70 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white shadow-xs transition cursor-pointer">
                    Update Item
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddNewsModal() {
        document.getElementById('addNewsModal').classList.remove('hidden');
    }

    function closeAddNewsModal() {
        document.getElementById('addNewsModal').classList.add('hidden');
    }

    function openEditNewsModal(item) {
        document.getElementById('editNewsForm').action = '/admin/news-gallery/' + item.id;
        document.getElementById('edit_news_title').value = item.title || '';
        document.getElementById('edit_news_category').value = item.category || 'Exhibition';
        document.getElementById('edit_news_date').value = item.event_date ? item.event_date.substring(0, 10) : '';
        document.getElementById('edit_news_location').value = item.location || '';
        document.getElementById('edit_news_slug').value = item.slug || '';
        document.getElementById('edit_news_summary').value = item.summary || '';
        document.getElementById('edit_news_content').value = item.content || '';
        document.getElementById('edit_news_published').checked = !!item.is_published;

        const imgBox = document.getElementById('edit_news_current_img_box');
        const imgEl = document.getElementById('edit_news_current_img');
        if (item.image) {
            imgEl.src = item.image;
            imgBox.classList.remove('hidden');
            document.getElementById('edit_news_url').value = item.image.startsWith('http') ? item.image : '';
        } else {
            imgBox.classList.add('hidden');
            document.getElementById('edit_news_url').value = '';
        }

        document.getElementById('editNewsModal').classList.remove('hidden');
    }

    function closeEditNewsModal() {
        document.getElementById('editNewsModal').classList.add('hidden');
    }
</script>
@endsection
