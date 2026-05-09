@extends('layouts.app')
@section('content')
<div x-data="{ modalOpen: false, editModalOpen: false, editAlbum: {} }">
    <div class="flex justify-between items-end mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-stone-800 dark:text-stone-100 tracking-tight">My Collections</h2>
            <p class="text-stone-500 dark:text-stone-400 mt-2">Manage your beautiful albums.</p>
        </div>
        <button @click="modalOpen = true" class="bg-brand hover:bg-brand-hover text-white px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5 font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            New Album
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($albums as $album)
            <div class="bg-white dark:bg-stone-800 p-6 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-stone-100 dark:border-stone-700/50 group relative flex flex-col">

                <a href="{{ route('albums.show', $album) }}" class="absolute inset-0 z-0"></a>

                <div class="absolute top-4 right-4 z-10 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <button @click="editAlbum = {{ json_encode($album) }}; editModalOpen = true" class="p-2.5 bg-white/90 dark:bg-stone-900/90 backdrop-blur-md rounded-full text-stone-600 dark:text-stone-300 hover:text-brand dark:hover:text-brand shadow-sm border border-stone-200 dark:border-stone-700 transition-colors" title="Edit Album">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <form action="{{ route('albums.destroy', $album) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this album and all its tracks?')" class="m-0">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2.5 bg-white/90 dark:bg-stone-900/90 backdrop-blur-md rounded-full text-stone-600 dark:text-stone-300 hover:text-red-600 dark:hover:text-red-500 shadow-sm border border-stone-200 dark:border-stone-700 transition-colors" title="Delete Album">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>

                <div class="w-full aspect-square mb-6 rounded-3xl overflow-hidden bg-stone-100 dark:bg-stone-900 flex items-center justify-center relative shadow-inner pointer-events-none">
                    @if($album->cover_image)
                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-stone-400 via-transparent to-transparent"></div>
                        <svg class="w-16 h-16 text-stone-300 dark:text-stone-700 group-hover:text-brand transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    @endif
                </div>

                <h3 class="font-bold text-2xl text-stone-900 dark:text-stone-50 truncate group-hover:text-brand transition-colors relative z-10 pointer-events-none">{{ $album->title }}</h3>
                <p class="text-sm text-stone-500 dark:text-stone-400 mt-2 leading-relaxed flex-grow relative z-10 pointer-events-none">{{ Str::limit($album->description, 60) }}</p>

                <div class="mt-5 flex items-center gap-2 relative z-10 pointer-events-none">
                    <span class="bg-stone-100 dark:bg-stone-700/50 text-stone-600 dark:text-stone-300 text-xs font-bold px-4 py-1.5 rounded-full border border-stone-200 dark:border-stone-600">
                        {{ $album->tracks->count() }} Tracks
                    </span>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 bg-white dark:bg-stone-800 rounded-[2rem] border border-dashed border-stone-300 dark:border-stone-700">
                <svg class="w-16 h-16 mx-auto text-stone-300 dark:text-stone-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <p class="text-stone-500 dark:text-stone-400 font-medium">You haven't created any albums yet.</p>
            </div>
        @endforelse
    </div>

    <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="modalOpen" x-transition.opacity @click="modalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="modalOpen" x-transition.scale.origin.bottom class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100 flex items-center gap-2">
                Create New Album
            </h3>
            <form action="{{ route('albums.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Title</label>
                    <input type="text" name="title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Cover Image <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Description <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <textarea name="description" rows="3" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all resize-none"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="modalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-brand text-white font-semibold rounded-full hover:bg-brand-hover shadow-md transition-colors">Create Album</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="editModalOpen" x-transition.opacity @click="editModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="editModalOpen" x-transition.scale.origin.bottom class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100 flex items-center gap-2">
                Edit Album
            </h3>
            <form :action="'/albums/' + editAlbum.id" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Title</label>
                    <input type="text" name="title" x-model="editAlbum.title" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Update Cover Image <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <input type="file" name="cover_image" accept="image/*" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 p-2 rounded-2xl text-sm text-stone-600 dark:text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-200 dark:file:bg-stone-700 file:text-stone-700 dark:file:text-stone-200 hover:file:bg-stone-300 dark:hover:file:bg-stone-600 transition-all cursor-pointer">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Description <span class="text-stone-400 font-normal">(Optional)</span></label>
                    <textarea name="description" x-model="editAlbum.description" rows="3" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all resize-none"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="editModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-brand text-white font-semibold rounded-full hover:bg-brand-hover shadow-md transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
