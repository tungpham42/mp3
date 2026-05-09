@extends('layouts.app')
@section('content')
<div x-data="{ uploadModalOpen: false, editTrackModalOpen: false, editTrackData: {} }">
    <div class="mb-10">
        <a href="{{ route('albums.index') }}" class="text-stone-500 dark:text-stone-400 hover:text-brand dark:hover:text-brand text-sm font-semibold mb-6 inline-flex items-center gap-1 transition-colors">
            &larr; Back to Albums
        </a>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white dark:bg-stone-800 p-6 md:p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-6 text-center md:text-left w-full">
                @if($album->cover_image)
                    <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-32 h-32 md:w-40 md:h-40 object-cover rounded-3xl shadow-md shrink-0 border border-stone-200 dark:border-stone-700">
                @else
                    <div class="w-32 h-32 md:w-40 md:h-40 bg-stone-100 dark:bg-stone-900 rounded-3xl flex items-center justify-center shadow-inner shrink-0 border border-stone-200 dark:border-stone-700 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-stone-400 via-transparent to-transparent"></div>
                        <svg class="w-12 h-12 text-stone-300 dark:text-stone-700 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                @endif

                <div class="flex-grow pt-2">
                    <h2 class="text-4xl font-black text-stone-900 dark:text-stone-100 tracking-tight">{{ $album->title }}</h2>
                    <p class="text-stone-600 dark:text-stone-400 mt-3 text-lg leading-relaxed max-w-2xl">{{ $album->description }}</p>
                </div>
            </div>

            <button @click="uploadModalOpen = true" class="bg-brand hover:bg-brand-hover text-white px-8 py-3.5 rounded-full shadow-lg shadow-brand/30 hover:shadow-xl hover:shadow-brand/40 transition-all hover:-translate-y-1 font-bold shrink-0 w-full md:w-auto mt-4 md:mt-0">
                + Upload Audio
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        @forelse($tracks as $track)
            <div class="bg-white dark:bg-stone-800 p-4 md:p-6 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-700/50 hover:border-brand-light dark:hover:border-stone-600 transition-colors flex flex-col gap-4 relative group">

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-full">
                        @if($track->cover_image)
                            <img src="{{ asset('storage/' . $track->cover_image) }}" alt="{{ $track->title }}" class="w-14 h-14 rounded-full object-cover shadow-sm shrink-0 border-2 border-stone-100 dark:border-stone-700">
                        @elseif($album->cover_image)
                            <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-14 h-14 rounded-full object-cover shadow-sm shrink-0 border-2 border-stone-100 dark:border-stone-700">
                        @else
                            <div class="w-14 h-14 rounded-full bg-brand-light dark:bg-stone-700 flex items-center justify-center text-brand dark:text-stone-300 shrink-0 border border-stone-200 dark:border-stone-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                            </div>
                        @endif

                        <div class="overflow-hidden flex-grow pr-16 md:pr-0">
                            <h3 class="font-bold text-lg text-stone-900 dark:text-stone-100 truncate">{{ $track->title }}</h3>
                            <p class="text-sm font-medium text-stone-500 dark:text-stone-400 truncate">{{ $track->artist }}</p>
                        </div>
                    </div>

                    <div class="absolute top-6 right-6 md:static flex gap-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                        <button @click="editTrackData = {{ json_encode($track) }}; editTrackModalOpen = true" class="p-2 text-stone-400 hover:text-brand dark:hover:text-brand bg-stone-50 dark:bg-stone-700/50 md:bg-transparent rounded-full transition-colors" title="Edit Track">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>

                        <form action="{{ route('tracks.destroy', $track) }}" method="POST" onsubmit="confirmDelete(event, 'Are you sure you want to permanently remove this track?')" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-stone-400 hover:text-red-500 bg-stone-50 dark:bg-stone-700/50 md:bg-transparent rounded-full transition-colors" title="Delete Track">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="w-full drop-shadow-sm mt-2">
                    <audio class="custom-audio" controls crossorigin playsinline>
                        <source src="{{ asset('storage/' . $track->file_path) }}">
                    </audio>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-24 bg-white dark:bg-stone-800 rounded-[2rem] border border-dashed border-stone-300 dark:border-stone-700">
                <svg class="w-16 h-16 mx-auto text-stone-300 dark:text-stone-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                <h3 class="text-xl font-bold text-stone-800 dark:text-stone-200 mb-2">No tracks in this album</h3>
                <p class="text-stone-500 dark:text-stone-400 font-medium">Time to bring this collection to life with some music!</p>
            </div>
        @endforelse
    </div>

    <div x-show="uploadModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="uploadModalOpen" x-transition.opacity @click="uploadModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="uploadModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Upload to {{ $album->title }}</h3>
            <form action="{{ route('tracks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="album_id" value="{{ $album->id }}">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Track Title</label>
                    <input type="text" name="title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Artist</label>
                    <input type="text" name="artist" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Track Cover <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Audio File</label>
                    <input type="file" name="audio_file" accept="audio/*" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-hover transition-all cursor-pointer">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="uploadModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-brand text-white font-semibold rounded-full hover:bg-brand-hover shadow-md transition-colors">Upload Track</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editTrackModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="editTrackModalOpen" x-transition.opacity @click="editTrackModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="editTrackModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Edit Track</h3>
            <form :action="'/tracks/' + editTrackData.id" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Track Title</label>
                    <input type="text" name="title" x-model="editTrackData.title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Artist</label>
                    <input type="text" name="artist" x-model="editTrackData.artist" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Update Cover <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Replace Audio File <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="audio_file" accept="audio/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="editTrackModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-brand text-white font-semibold rounded-full hover:bg-brand-hover shadow-md transition-colors">Save Changes</button>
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
