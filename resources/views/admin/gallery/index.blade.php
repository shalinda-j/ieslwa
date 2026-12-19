@extends('admin.layouts.app')

@section('title', 'Gallery')
@section('page-title', 'Gallery Management')

@section('content')

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ── PHOTO ALBUMS ── --}}
<div class="flex justify-between items-center mb-5">
    <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
        <i class="fas fa-images text-brand-500 text-lg" aria-hidden="true"></i>
        Photo Albums
        <span class="ml-1 text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full font-medium">{{ ($albums ?? collect())->count() }}</span>
    </h2>
    <button onclick="AccessibleModal.open('createAlbumModal', this)"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium"
            aria-haspopup="dialog">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Create Album
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    @forelse($albums ?? [] as $album)
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden group">
        <div class="relative h-48">
            <span class="absolute top-3 left-3 z-10 px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm {{ $album->is_active ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">
                {{ $album->is_active ? 'Active' : 'Hidden' }}
            </span>
            @if($album->cover_image)
            <img src="{{ $album->getCoverImageUrl() }}" class="w-full h-full object-cover" alt="{{ $album->name }} album cover">
            @else
            <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                <i class="fas fa-images text-4xl" aria-hidden="true"></i>
            </div>
            @endif
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-3">
                <a href="{{ route('admin.gallery.show', $album->id) }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-blue-600" aria-label="View {{ $album->name }} album">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.gallery.edit', $album->id) }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-green-600" aria-label="Edit {{ $album->name }} album">
                    <i class="fas fa-edit" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="p-4">
            <h3 class="font-bold text-slate-800 text-base">{{ $album->name }}</h3>
            <p class="text-sm text-slate-500 mb-3">{{ $album->images_count ?? 0 }} images</p>
            {{-- Always-visible actions: opening the album is the only place to upload images,
                 so this must not rely on hover (which is invisible on touch devices). --}}
            <div class="flex gap-2">
                <a href="{{ route('admin.gallery.show', $album->id) }}"
                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 py-2 rounded-lg transition flex items-center justify-center gap-1.5">
                    <i class="fas fa-images" aria-hidden="true"></i> Manage Images
                </a>
                <a href="{{ route('admin.gallery.edit', $album->id) }}"
                   class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition text-sm font-medium flex items-center justify-center gap-1.5"
                   aria-label="Edit {{ $album->name }} album">
                    <i class="fas fa-edit" aria-hidden="true"></i> Edit
                </a>
                <form action="{{ route('admin.gallery.albums.toggle', $album->id) }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-lg border transition text-sm font-medium {{ $album->is_active ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-green-200 text-green-700 hover:bg-green-50' }}"
                            aria-label="{{ $album->is_active ? 'Hide' : 'Show' }} {{ $album->name }} on public gallery">
                        <i class="fas {{ $album->is_active ? 'fa-eye-slash' : 'fa-eye' }} mr-1" aria-hidden="true"></i>
                        {{ $album->is_active ? 'Hide' : 'Show' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full bg-white rounded-xl shadow-sm border border-slate-100 p-12 text-center text-slate-400">
        <i class="fas fa-images text-5xl mb-4 block" aria-hidden="true"></i>
        <p class="mb-4">No albums yet.</p>
        <button onclick="AccessibleModal.open('createAlbumModal', this)" class="text-blue-600 hover:underline" aria-haspopup="dialog">
            Create your first album
        </button>
    </div>
    @endforelse
</div>

{{-- ── YOUTUBE VIDEOS ── --}}
<div class="flex justify-between items-center mb-5">
    <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
        <i class="fab fa-youtube text-red-500 text-lg" aria-hidden="true"></i>
        YouTube Videos
        <span class="ml-1 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-medium">{{ ($videos ?? collect())->count() }}</span>
    </h2>
    <button onclick="AccessibleModal.open('addVideoModal', this)"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium"
            aria-haspopup="dialog">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Video
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    @if(($videos ?? collect())->isEmpty())
    <div class="p-12 text-center text-slate-400">
        <i class="fab fa-youtube text-5xl mb-4 block text-red-200" aria-hidden="true"></i>
        <p class="mb-4 text-base">No videos added yet.</p>
        <button onclick="AccessibleModal.open('addVideoModal', this)" class="text-red-600 hover:underline text-sm" aria-haspopup="dialog">
            Add your first YouTube video
        </button>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-36">Thumbnail</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title / Description</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-32">Video ID</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-24">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600 w-32">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($videos as $video)
            <tr class="hover:bg-slate-50 transition">
                {{-- Thumbnail --}}
                <td class="px-6 py-4">
                    <div class="relative w-28 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                        <img src="{{ $video->getThumbnailUrl() }}"
                             alt="{{ $video->title }} thumbnail"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             onerror="this.style.display='none'">
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-8 h-8 bg-red-600/80 rounded-full flex items-center justify-center">
                                <i class="fas fa-play text-white text-xs ml-0.5" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </td>
                {{-- Title --}}
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $video->title }}</p>
                    @if($video->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($video->description, 80) }}</p>
                    @endif
                    <a href="https://www.youtube.com/watch?v={{ $video->youtube_id }}" target="_blank"
                       class="text-xs text-red-500 hover:text-red-700 mt-1 inline-flex items-center gap-1">
                        <i class="fab fa-youtube" aria-hidden="true"></i> View on YouTube
                    </a>
                </td>
                {{-- Video ID --}}
                <td class="px-6 py-4">
                    <code class="text-xs bg-slate-100 px-2 py-1 rounded font-mono text-slate-600">{{ $video->youtube_id }}</code>
                </td>
                {{-- Status --}}
                <td class="px-6 py-4">
                    @if($video->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                {{-- Sort --}}
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $video->sort_order }}</td>
                {{-- Actions --}}
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        {{-- Toggle --}}
                        <form action="{{ route('admin.gallery.videos.toggle', $video->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $video->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $video->is_active ? 'Deactivate' : 'Activate' }}"
                                    aria-label="{{ $video->is_active ? 'Deactivate' : 'Activate' }} video">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        {{-- Delete --}}
                        <form action="{{ route('admin.gallery.videos.destroy', $video->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Remove this video from the gallery?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg"
                                    aria-label="Delete {{ $video->title }}">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- ── CREATE ALBUM MODAL ── --}}
<div id="createAlbumModal"
     class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="createAlbumModal-title"
     aria-hidden="true">
    <div class="bg-white rounded-xl w-full max-w-2xl p-6" role="document" x-on:click.stop>
        <h3 id="createAlbumModal-title" class="text-lg font-bold text-slate-800 mb-4">Create New Album</h3>
        <form action="{{ route('admin.gallery.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="albumName" class="block text-sm font-medium text-slate-700 mb-1">Album Name
                    <x-help-tip title="Album Name" text="The album title shown on the public gallery. After creating it, open the album to upload photos." />
                </label>
                <input type="text" id="albumName" name="name"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required
                       aria-required="true">
            </div>
            <div class="mb-4">
                <label for="albumDescription" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <div x-data="characterCounter(300)">
                    <textarea id="albumDescription" name="description" rows="3" maxlength="300"
                              class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">0/300</span>
                </div>
            </div>
            <div class="mb-5">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                    <span class="text-sm font-medium text-slate-700">Active (visible on public gallery)</span>
                </label>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="AccessibleModal.close('createAlbumModal')"
                        class="px-4 py-2 text-slate-600 hover:text-slate-800 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">
                    Create Album
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── ADD VIDEO MODAL ── --}}
<div id="addVideoModal"
     class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="addVideoModal-title"
     aria-hidden="true"
     x-data="{ previewId: '', previewTitle: '' }">
    <div class="bg-white rounded-xl w-full max-w-lg p-6" role="document" x-on:click.stop>
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fab fa-youtube text-red-600 text-lg" aria-hidden="true"></i>
            </div>
            <h3 id="addVideoModal-title" class="text-lg font-bold text-slate-800">Add YouTube Video</h3>
        </div>

        <form action="{{ route('admin.gallery.videos.store') }}" method="POST">
            @csrf

            {{-- YouTube URL --}}
            <div class="mb-4">
                <label for="videoUrl" class="block text-sm font-medium text-slate-700 mb-1.5">
                    YouTube URL <span class="text-red-500">*</span>
                    <x-help-tip title="YouTube Link" text="Paste the full link to the video, e.g. https://youtube.com/watch?v=... A preview appears below once it's valid." />
                </label>
                <input type="url" id="videoUrl" name="youtube_url"
                       required
                       placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-400 focus:border-transparent text-sm"
                       x-on:input.debounce.400ms="extractPreview($event.target.value)"
                       aria-describedby="videoUrlHelp">
                <p id="videoUrlHelp" class="text-xs text-slate-400 mt-1.5">
                    Supported: <code>youtube.com/watch?v=</code>, <code>youtu.be/</code>, <code>/shorts/</code>
                </p>
            </div>

            {{-- Live preview --}}
            <div x-show="previewId" class="mb-4 rounded-lg overflow-hidden border border-slate-200 aspect-video bg-slate-50">
                <iframe
                    :src="'https://www.youtube.com/embed/' + previewId + '?rel=0&modestbranding=1'"
                    class="w-full h-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    title="Video preview">
                </iframe>
            </div>

            {{-- Title --}}
            <div class="mb-4">
                <label for="videoTitle" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text" id="videoTitle" name="title"
                       required
                       maxlength="255"
                       placeholder="e.g. IESL WA Annual Gala 2024"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-400 focus:border-transparent text-sm">
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label for="videoDesc" class="block text-sm font-medium text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                <textarea id="videoDesc" name="description" rows="2" maxlength="500"
                          placeholder="Brief description shown below the title..."
                          class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-400 focus:border-transparent text-sm resize-none"></textarea>
            </div>

            {{-- Sort + Active --}}
            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label for="videoSort" class="block text-sm font-medium text-slate-700 mb-1.5">Sort Order
                    <x-help-tip text="Controls the order videos appear in. Lower numbers show first." />
                </label>
                    <input type="number" id="videoSort" name="sort_order" value="0" min="0"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-400 focus:border-transparent text-sm">
                    <p class="text-xs text-slate-400 mt-1">Lower = appears first</p>
                </div>
                <div class="flex items-end pb-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked
                               class="w-4 h-4 text-red-600 border-slate-300 rounded focus:ring-red-400">
                        <span class="text-sm font-medium text-slate-700">Active (show on site)</span>
                        <x-help-tip text="Untick to hide this video from the public gallery without removing it." tone="warn" />
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="AccessibleModal.close('addVideoModal')"
                        class="px-4 py-2.5 text-slate-600 hover:text-slate-800 rounded-lg border border-slate-200 hover:bg-slate-50 transition text-sm font-medium">
                    Cancel
                </button>
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg transition text-sm font-medium flex items-center gap-2">
                    <i class="fab fa-youtube" aria-hidden="true"></i> Add Video
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Extract YouTube ID from URL for the add-video modal live preview
function extractYoutubeId(url) {
    const patterns = [
        /(?:youtube\.com\/watch\?(?:.*&)?v=)([a-zA-Z0-9_-]{11})/,
        /(?:youtu\.be\/)([a-zA-Z0-9_-]{11})/,
        /(?:youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/,
        /(?:youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/,
    ];
    for (const p of patterns) {
        const m = url.match(p);
        if (m) return m[1];
    }
    return '';
}

// Called by Alpine x-on:input on the URL field
function extractPreview(url) {
    // Find the Alpine component wrapping the modal
    const modal = document.getElementById('addVideoModal');
    if (!modal || !modal._x_dataStack) return;
    const data = modal._x_dataStack[0];
    if (data) data.previewId = extractYoutubeId(url);
}
</script>
@endpush

@endsection
