@extends('layouts.app')

@section('content')
<div x-data="playlistManager">

    <div class="mb-12 p-8 rounded-2xl bg-gradient-to-r from-stone-100 to-white dark:from-stone-800/80 dark:to-stone-800/30 border border-stone-200/60 dark:border-stone-700/50 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm">
        <div class="text-center sm:text-left">
            <h1 class="text-2xl md:text-3xl font-bold text-stone-800 dark:text-stone-100 mb-2 tracking-tight">
                Discover the Community Sound
            </h1>
            <p class="text-sm md:text-base text-stone-500 dark:text-stone-400 max-w-md leading-relaxed">
                Explore fresh artists, curate your playlist, and experience the rhythm of our global creator network.
            </p>
        </div>
        <div class="shrink-0">
            @auth
                <a href="{{ route('albums.index') }}" class="bg-brand text-white hover:bg-brand-hover px-6 py-2.5 rounded-lg font-medium text-sm transition-colors shadow-sm inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Upload Track
                </a>
            @else
                <a href="{{ route('register') }}" class="bg-stone-800 dark:bg-white text-white dark:text-stone-900 hover:bg-stone-700 dark:hover:bg-stone-100 px-6 py-2.5 rounded-lg font-medium text-sm transition-colors shadow-sm">
                    Start Listening
                </a>
            @endauth
        </div>
    </div>

    @if($albums->count() > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-5 px-1">
            <h2 class="text-xl font-bold text-stone-800 dark:text-stone-100 tracking-tight">Featured Collections</h2>
            @auth
                <a href="{{ route('albums.index') }}" class="text-stone-400 hover:text-brand text-sm font-medium transition-colors">View All &rarr;</a>
            @endauth
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($albums as $album)
                <div @click="openAlbumModal({{ json_encode($album) }})" role="button" tabindex="0" class="flex items-center gap-4 bg-white dark:bg-stone-800 p-3 rounded-2xl shadow-sm border border-stone-100 dark:border-stone-700/50 hover:border-brand/30 dark:hover:border-brand/30 transition-colors group cursor-pointer outline-none focus:ring-2 focus:ring-brand/50">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-stone-100 dark:bg-stone-900 shrink-0 border border-stone-100 dark:border-stone-700/50">
                        @if($album->cover_image)
                            <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-stone-300 dark:text-stone-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow min-w-0 pr-2">
                        <h3 class="font-semibold text-stone-800 dark:text-stone-100 truncate group-hover:text-brand transition-colors text-base">{{ $album->title }}</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5 truncate">{{ $album->tracks->count() }} Tracks</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="mb-5 px-1">
        <h2 class="text-xl font-bold text-stone-800 dark:text-stone-100 tracking-tight">Trending Tracks</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @forelse($tracks as $track)
            <div class="group bg-white dark:bg-stone-800/80 p-3 rounded-2xl shadow-sm border border-stone-100 dark:border-stone-700/50 flex flex-col gap-3 transition-colors hover:border-brand/20">

                <div class="flex items-center gap-3 w-full">
                    <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0 bg-stone-100 dark:bg-stone-700">
                        @if($track->cover_image)
                            <img src="{{ asset('storage/' . $track->cover_image) }}" class="w-full h-full object-cover">
                        @elseif($track->album && $track->album->cover_image)
                            <img src="{{ asset('storage/' . $track->album->cover_image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-stone-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-grow min-w-0">
                        <h3 class="font-semibold text-sm text-stone-800 dark:text-stone-100 truncate" title="{{ $track->title }}">
                            {{ $track->title }}
                        </h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 truncate" title="{{ $track->artist }}">
                            {{ $track->artist }} &bull; {{ $track->user->name }}
                        </p>
                    </div>

                    <button @click="addToPlaylist({{ $track->id }}, '{{ addslashes($track->title) }}', '{{ addslashes($track->artist) }}', '{{ asset('storage/' . $track->file_path) }}')"
                            class="shrink-0 p-2 rounded-lg text-stone-400 hover:text-brand hover:bg-brand/10 transition-colors" title="Add to Playlist">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>

                <div class="w-full bg-stone-50 dark:bg-stone-900/30 rounded-xl overflow-hidden">
                    <audio class="custom-audio" controls crossorigin playsinline>
                        <source src="{{ asset('storage/' . $track->file_path) }}">
                    </audio>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 px-6 bg-white dark:bg-stone-800/30 rounded-2xl border border-dashed border-stone-200 dark:border-stone-700 text-center">
                <svg class="w-10 h-10 mx-auto text-stone-300 dark:text-stone-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                <p class="text-stone-500 dark:text-stone-400 text-sm font-medium mb-4">No tracks uploaded yet.</p>
                @auth
                    <a href="{{ route('albums.index') }}" class="text-brand font-medium text-sm hover:underline">Upload the first track</a>
                @endauth
            </div>
        @endforelse
    </div>

    <div x-show="isAlbumModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="isAlbumModalOpen" x-transition.opacity @click="isAlbumModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="isAlbumModalOpen" x-transition.scale.origin.center class="bg-white dark:bg-stone-800 rounded-2xl w-full max-w-2xl relative z-10 shadow-xl border border-stone-100 dark:border-stone-700/80 max-h-[85vh] flex flex-col overflow-hidden">

            <button @click="isAlbumModalOpen = false" class="absolute top-4 right-4 p-1.5 rounded-lg bg-stone-100 dark:bg-stone-700/50 text-stone-500 hover:text-stone-800 dark:hover:text-stone-200 transition-colors z-10 focus:outline-none">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>

            <div class="p-6 bg-stone-50 dark:bg-stone-800/80 border-b border-stone-100 dark:border-stone-700/50 flex gap-5 shrink-0">
                <div class="w-24 h-24 rounded-xl overflow-hidden bg-stone-200 dark:bg-stone-700 shrink-0 border border-stone-200/50 dark:border-stone-600/50">
                    <template x-if="selectedAlbum && selectedAlbum.cover_image">
                        <img :src="'/storage/' + selectedAlbum.cover_image" class="w-full h-full object-cover">
                    </template>
                    <template x-if="selectedAlbum && !selectedAlbum.cover_image">
                        <div class="w-full h-full flex items-center justify-center text-stone-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                    </template>
                </div>
                <div class="flex-grow min-w-0 pt-1 pr-4">
                    <p class="text-[10px] font-bold text-brand uppercase tracking-widest mb-1">Album</p>
                    <h2 class="text-2xl font-bold text-stone-900 dark:text-stone-100 truncate" x-text="selectedAlbum ? selectedAlbum.title : ''"></h2>
                    <p class="text-sm text-stone-500 dark:text-stone-400 mt-1 line-clamp-2 leading-relaxed" x-text="selectedAlbum ? selectedAlbum.description : ''"></p>
                </div>
            </div>

            <div class="overflow-y-auto p-4 flex-grow custom-scrollbar bg-white dark:bg-stone-800">
                <template x-if="selectedAlbum && selectedAlbum.tracks && selectedAlbum.tracks.length > 0">
                    <ul class="space-y-2">
                        <template x-for="(track, index) in selectedAlbum.tracks" :key="track.id">
                            <li class="flex flex-col p-3 rounded-xl bg-stone-50 dark:bg-stone-800/40 border border-stone-100 dark:border-stone-700/30 group gap-2">

                                <div class="flex items-center justify-between gap-3 w-full pl-1">
                                    <div class="flex items-center gap-3 flex-grow min-w-0">
                                        <span class="text-xs text-stone-400 font-medium w-4 shrink-0" x-text="index + 1"></span>
                                        <div class="min-w-0">
                                            <h4 class="font-semibold text-sm text-stone-800 dark:text-stone-200 truncate" x-text="track.title"></h4>
                                            <p class="text-[11px] text-stone-500 dark:text-stone-400 truncate" x-text="track.artist"></p>
                                        </div>
                                    </div>
                                    <button @click="addToPlaylist(track.id, track.title, track.artist, '/storage/' + track.file_path)" class="p-1.5 text-stone-400 hover:text-brand bg-white dark:bg-stone-700 rounded-md shadow-sm border border-stone-200 dark:border-stone-600 transition-colors" title="Add to Playlist">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>

                                <div class="w-full pl-7">
                                    <div class="w-full rounded-lg overflow-hidden bg-white dark:bg-stone-900/50" x-init="$nextTick(() => { new Plyr($el.querySelector('audio'), {controls: ['play', 'progress', 'current-time', 'mute', 'volume'], settings: []}) })">
                                        <audio class="custom-audio" controls crossorigin playsinline :src="'/storage/' + track.file_path"></audio>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="selectedAlbum && (!selectedAlbum.tracks || selectedAlbum.tracks.length === 0)">
                    <div class="text-center py-10">
                        <p class="text-sm text-stone-500 dark:text-stone-400">No tracks available in this collection.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <button @click="isPlaylistOpen = true" x-show="playlist.length > 0" x-transition.opacity class="fixed bottom-6 right-6 z-40 bg-stone-800 dark:bg-stone-100 text-white dark:text-stone-900 px-5 py-3 rounded-xl shadow-lg font-medium text-sm flex items-center gap-2 hover:-translate-y-0.5 transition-transform" style="display: none;">
        <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
        Playlist
        <span class="bg-brand text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md" x-text="playlist.length"></span>
    </button>

    <div x-show="isPlaylistOpen" style="display: none;" class="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <div x-show="isPlaylistOpen" x-transition.opacity @click="isPlaylistOpen = false" class="absolute inset-0 bg-stone-900/20 dark:bg-black/40 backdrop-blur-sm transition-opacity"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="isPlaylistOpen"
                     x-transition:enter="transform transition ease-out duration-200"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in duration-150"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full"
                     class="pointer-events-auto w-screen max-w-sm">

                    <div class="flex h-full flex-col overflow-y-scroll bg-stone-50 dark:bg-stone-900 shadow-xl border-l border-stone-200/50 dark:border-stone-800">
                        <div class="px-5 py-4 border-b border-stone-200/60 dark:border-stone-800 bg-white/80 dark:bg-stone-900/80 backdrop-blur-md flex items-center justify-between sticky top-0 z-10">
                            <h2 class="text-base font-bold text-stone-800 dark:text-stone-100 flex items-center gap-2">
                                Queue
                            </h2>
                            <button @click="isPlaylistOpen = false" type="button" class="p-1.5 text-stone-400 hover:text-stone-600 dark:hover:text-stone-300 rounded-md bg-stone-100 dark:bg-stone-800 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="flex-1 px-4 py-5">
                            <template x-if="playlist.length === 0">
                                <p class="text-sm text-stone-500 dark:text-stone-400 text-center mt-10">Your queue is empty.</p>
                            </template>

                            <ul role="list" class="flex flex-col gap-3">
                                <template x-for="track in playlist" :key="track.id">
                                    <li class="bg-white dark:bg-stone-800 p-3 rounded-xl border border-stone-100 dark:border-stone-700/50 relative shadow-sm">
                                        <div class="pr-6 mb-2">
                                            <h4 class="text-sm font-semibold text-stone-800 dark:text-stone-200 truncate" x-text="track.title"></h4>
                                            <p class="text-xs text-stone-500 dark:text-stone-400" x-text="track.artist"></p>
                                        </div>
                                        <div class="w-full bg-stone-50 dark:bg-stone-900/30 rounded-lg overflow-hidden" x-init="$nextTick(() => { new Plyr($el.querySelector('audio'), {controls: ['play', 'progress', 'current-time'], settings: []}) })">
                                            <audio class="custom-audio" controls crossorigin playsinline :src="track.fileUrl"></audio>
                                        </div>
                                        <button @click="removeFromPlaylist(track.id)" class="absolute top-3 right-3 text-stone-300 hover:text-red-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <template x-if="playlist.length > 0">
                            <div class="p-4 bg-white dark:bg-stone-800 border-t border-stone-200/50 dark:border-stone-700/50">
                                <button @click="clearPlaylist()" class="w-full py-2 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/10 hover:bg-red-100 dark:hover:bg-red-900/20 transition-colors">
                                    Clear Queue
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('playlistManager', () => ({
            playlist: JSON.parse(localStorage.getItem('audiohub_playlist') || '[]'),
            isPlaylistOpen: false,
            isAlbumModalOpen: false,
            selectedAlbum: null,

            openAlbumModal(album) {
                this.selectedAlbum = album;
                this.isAlbumModalOpen = true;
            },

            addToPlaylist(id, title, artist, fileUrl) {
                if (!this.playlist.find(t => t.id === id)) {
                    this.playlist.push({ id, title, artist, fileUrl });
                    this.savePlaylist();

                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'success',
                        title: 'Added to Queue',
                        showConfirmButton: false,
                        timer: 1500,
                        background: document.documentElement.classList.contains('dark') ? '#292524' : '#ffffff',
                        color: document.documentElement.classList.contains('dark') ? '#e7e5e4' : '#292524',
                        iconColor: '#f97316'
                    });
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'info',
                        title: 'Already in Queue',
                        showConfirmButton: false,
                        timer: 1500,
                        background: document.documentElement.classList.contains('dark') ? '#292524' : '#ffffff',
                        color: document.documentElement.classList.contains('dark') ? '#e7e5e4' : '#292524',
                        iconColor: '#f97316'
                    });
                }
            },

            removeFromPlaylist(id) {
                this.playlist = this.playlist.filter(t => t.id !== id);
                this.savePlaylist();
            },

            clearPlaylist() {
                this.playlist = [];
                this.savePlaylist();
            },

            savePlaylist() {
                localStorage.setItem('audiohub_playlist', JSON.stringify(this.playlist));
            }
        }));
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #e7e5e4;
        border-radius: 10px;
    }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #44403c; }
</style>
@endsection
