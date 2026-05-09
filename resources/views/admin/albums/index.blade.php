@extends('layouts.app')

@section('content')
<div x-data="{ createModalOpen: false, editModalOpen: false, editAlbum: {} }">
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-stone-500 dark:text-stone-400 hover:text-purple-600 dark:hover:text-purple-400 text-sm font-semibold mb-4 inline-flex items-center gap-1 transition-colors">
                &larr; Back to Dashboard
            </a>
            <h2 class="text-4xl font-extrabold text-stone-900 dark:text-stone-100 tracking-tight flex items-center gap-3">
                Manage Albums
                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </h2>
            <p class="text-stone-500 dark:text-stone-400 mt-2 text-lg">Browse and manage collections created by all users.</p>
        </div>

        <button @click="createModalOpen = true" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5 font-semibold flex items-center justify-center gap-2 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Album
        </button>
    </div>

    <div class="bg-white dark:bg-stone-800 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 overflow-hidden">
        <div class="divide-y divide-stone-100 dark:divide-stone-700/50">
            @forelse($albums as $album)
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50 dark:hover:bg-stone-700/30 transition-colors">
                    <div class="flex items-center gap-4">
                        @if($album->cover_image)
                            <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-12 h-12 rounded-2xl object-cover shrink-0 border border-stone-200 dark:border-stone-700">
                        @else
                            <div class="w-12 h-12 rounded-2xl bg-purple-50 dark:bg-stone-700 flex items-center justify-center text-purple-500 dark:text-purple-400 shrink-0 border border-stone-100 dark:border-stone-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                        @endif

                        <div>
                            <h3 class="font-bold text-lg text-stone-900 dark:text-stone-100">{{ $album->title }}</h3>
                            <p class="text-sm text-stone-500 dark:text-stone-400">Created by <span class="font-semibold text-stone-700 dark:text-stone-300">{{ $album->user->name }}</span></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 sm:gap-6">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-stone-900 dark:text-stone-200">Date</p>
                            <p class="text-sm text-stone-500 dark:text-stone-400">{{ $album->created_at->format('M d, Y') }}</p>
                        </div>
                        <span class="bg-stone-100 dark:bg-stone-900 text-stone-600 dark:text-stone-300 text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap">
                            {{ $album->tracks_count }} Tracks
                        </span>

                        <div class="flex items-center gap-1 border-l border-stone-200 dark:border-stone-700 pl-4 sm:pl-6 ml-2 sm:ml-0">
                            <button @click="editAlbum = {{ json_encode($album) }}; editModalOpen = true" class="p-2 text-stone-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors" title="Edit Album">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" onsubmit="confirmDelete(event, 'Are you sure you want to permanently delete this album and all its tracks?')" class="m-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-stone-400 hover:text-red-600 transition-colors" title="Delete Album">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-stone-500 dark:text-stone-400">No albums found on the platform.</div>
            @endforelse
        </div>
    </div>

    <div x-show="createModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="createModalOpen" x-transition.opacity @click="createModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="createModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Create Album</h3>
            <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Title</label>
                    <input type="text" name="title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Cover Image <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300 cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none resize-none"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="createModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-purple-600 text-white font-semibold rounded-full hover:bg-purple-700 shadow-md transition-colors">Create Album</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="editModalOpen" x-transition.opacity @click="editModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="editModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Edit Album</h3>
            <form :action="'/admin/albums/' + editAlbum.id" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Title</label>
                    <input type="text" name="title" x-model="editAlbum.title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Update Cover <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300 cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Description</label>
                    <textarea name="description" x-model="editAlbum.description" rows="3" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none resize-none"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="editModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-purple-600 text-white font-semibold rounded-full hover:bg-purple-700 shadow-md transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmDelete(event, message) {
        event.preventDefault(); // Prevent standard form submission
        const form = event.target; // Get the specific form triggered

        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Tailwind red-500
            cancelButtonColor: '#78716c', // Tailwind stone-500
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                popup: 'dark:bg-stone-800 dark:text-stone-100 rounded-3xl',
                title: 'dark:text-stone-100',
                confirmButton: 'rounded-full px-6 py-2 font-semibold',
                cancelButton: 'rounded-full px-6 py-2 font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // Programmatically submit the form if confirmed
            }
        });
    }
</script>
@endsection
