@extends('layouts.app')

@section('content')
<div x-data="{ createModalOpen: false, editModalOpen: false, editTrack: {} }">
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-stone-500 dark:text-stone-400 hover:text-green-600 dark:hover:text-green-400 text-sm font-semibold mb-4 inline-flex items-center gap-1 transition-colors">
                &larr; Back to Dashboard
            </a>
            <h2 class="text-4xl font-extrabold text-stone-900 dark:text-stone-100 tracking-tight flex items-center gap-3">
                Manage Tracks
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
            </h2>
            <p class="text-stone-500 dark:text-stone-400 mt-2 text-lg">Review and manage all audio uploaded to the platform.</p>
        </div>

        <button @click="createModalOpen = true" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5 font-semibold flex items-center justify-center gap-2 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Upload Track
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($tracks as $track)
            <div class="bg-white dark:bg-stone-800 p-6 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-700/50 hover:border-green-200 dark:hover:border-stone-600 transition-colors relative group">

                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-4 pr-16">
                        @if($track->cover_image)
                            <img src="{{ asset('storage/' . $track->cover_image) }}" alt="{{ $track->title }}" class="w-12 h-12 rounded-full object-cover shrink-0 border border-stone-200 dark:border-stone-700">
                        @elseif($track->album && $track->album->cover_image)
                            <img src="{{ asset('storage/' . $track->album->cover_image) }}" alt="{{ $track->title }}" class="w-12 h-12 rounded-full object-cover shrink-0 border border-stone-200 dark:border-stone-700">
                        @else
                            <div class="w-12 h-12 rounded-full bg-green-50 dark:bg-stone-700 flex items-center justify-center text-green-500 dark:text-green-400 shrink-0 border border-stone-100 dark:border-stone-600">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/></svg>
                            </div>
                        @endif

                        <div class="overflow-hidden">
                            <h3 class="font-bold text-lg text-stone-900 dark:text-stone-100 truncate">{{ $track->title }}</h3>
                            <p class="text-sm font-medium text-stone-500 dark:text-stone-400 truncate">{{ $track->artist }}</p>
                        </div>
                    </div>

                    <div class="absolute top-6 right-6 flex gap-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                        <button @click="editTrack = {{ json_encode($track) }}; editModalOpen = true" class="p-2 text-stone-400 hover:text-green-600 dark:hover:text-green-400 bg-stone-50 dark:bg-stone-700/50 md:bg-transparent rounded-full transition-colors" title="Edit Track">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                        <form action="{{ route('admin.tracks.destroy', $track) }}" method="POST" onsubmit="confirmDelete(event, 'Are you sure you want to permanently delete this track?')" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-stone-400 hover:text-red-500 bg-stone-50 dark:bg-stone-700/50 md:bg-transparent rounded-full transition-colors" title="Delete Track">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mb-4 text-sm text-stone-600 dark:text-stone-400 bg-stone-50 dark:bg-stone-900/50 p-3 rounded-2xl">
                    <p><strong>Uploader:</strong> {{ $track->user->name }}</p>
                    <p><strong>Album:</strong> {{ $track->album->title ?? 'Unknown' }}</p>
                    <p class="text-xs mt-1 text-stone-400 dark:text-stone-500">{{ $track->created_at->format('M d, Y - h:i A') }}</p>
                </div>

                <div class="w-full drop-shadow-sm">
                    <audio class="custom-audio" controls crossorigin playsinline>
                        <source src="{{ asset('storage/' . $track->file_path) }}">
                    </audio>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 bg-white dark:bg-stone-800 rounded-[2rem] border border-dashed border-stone-300 dark:border-stone-700">
                <svg class="w-16 h-16 mx-auto text-stone-300 dark:text-stone-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                <p class="text-stone-500 dark:text-stone-400 font-medium">No tracks found on the platform.</p>
            </div>
        @endforelse
    </div>

    <div x-show="createModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="createModalOpen" x-transition.opacity @click="createModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="createModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Upload Track</h3>
            <form action="{{ route('admin.tracks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Track Title</label>
                    <input type="text" name="title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Artist</label>
                    <input type="text" name="artist" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Assign to Album</label>
                    <select name="album_id" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all appearance-none cursor-pointer">
                        <option value="" disabled selected>Select an album...</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->title }} (by {{ $album->user->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Cover Image <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Audio File</label>
                    <input type="file" name="audio_file" accept="audio/*" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-600 file:text-white hover:file:bg-green-700 transition-all cursor-pointer">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="createModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-semibold rounded-full hover:bg-green-700 shadow-md transition-colors">Upload Track</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="editModalOpen" x-transition.opacity @click="editModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="editModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Edit Track</h3>
            <form :action="'/admin/tracks/' + editTrack.id" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Track Title</label>
                    <input type="text" name="title" x-model="editTrack.title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Artist</label>
                    <input type="text" name="artist" x-model="editTrack.artist" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Change Album</label>
                    <select name="album_id" x-model="editTrack.album_id" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition-all appearance-none cursor-pointer">
                        <option value="" disabled>Select an album...</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->title }} (by {{ $album->user->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Update Cover Image <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Replace Audio File <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="audio_file" accept="audio/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="editModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-semibold rounded-full hover:bg-green-700 shadow-md transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmDelete(event, message) {
        event.preventDefault();
        const form = event.target;

        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#78716c',
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                popup: 'dark:bg-stone-800 dark:text-stone-100 rounded-3xl',
                title: 'dark:text-stone-100',
                confirmButton: 'rounded-full px-6 py-2 font-semibold',
                cancelButton: 'rounded-full px-6 py-2 font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection
