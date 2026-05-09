@extends('layouts.app')

@section('content')
<div class="mb-10 flex items-center gap-3">
    <h2 class="text-4xl font-extrabold text-stone-900 dark:text-stone-100 tracking-tight">Admin Headquarters</h2>
    <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
</div>
<p class="text-stone-500 dark:text-stone-400 mt-2 text-lg mb-10">Welcome back. Here is what's happening on AudioHub.</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white dark:bg-stone-800 p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 flex items-center gap-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-brand-light dark:bg-stone-700 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="w-16 h-16 rounded-2xl bg-brand-light dark:bg-stone-700 flex items-center justify-center text-brand dark:text-stone-300 relative z-10 shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <div class="relative z-10">
            <p class="text-stone-500 dark:text-stone-400 font-semibold text-sm uppercase tracking-wider mb-1">Total Users</p>
            <p class="text-4xl font-extrabold text-stone-900 dark:text-stone-100">{{ $stats['total_users'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-stone-800 p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 flex items-center gap-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-brand-light dark:bg-stone-700 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="w-16 h-16 rounded-2xl bg-brand-light dark:bg-stone-700 flex items-center justify-center text-brand dark:text-stone-300 relative z-10 shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
        <div class="relative z-10">
            <p class="text-stone-500 dark:text-stone-400 font-semibold text-sm uppercase tracking-wider mb-1">Total Albums</p>
            <p class="text-4xl font-extrabold text-stone-900 dark:text-stone-100">{{ $stats['total_albums'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-stone-800 p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 flex items-center gap-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-brand-light dark:bg-stone-700 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="w-16 h-16 rounded-2xl bg-brand-light dark:bg-stone-700 flex items-center justify-center text-brand dark:text-stone-300 relative z-10 shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
        </div>
        <div class="relative z-10">
            <p class="text-stone-500 dark:text-stone-400 font-semibold text-sm uppercase tracking-wider mb-1">Total Tracks</p>
            <p class="text-4xl font-extrabold text-stone-900 dark:text-stone-100">{{ $stats['total_tracks'] }}</p>
        </div>
    </div>
</div>

<div class="mb-12">
    <h3 class="text-2xl font-bold text-stone-900 dark:text-stone-100 mb-6">Quick Management</h3>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <a href="{{ route('admin.users') }}" class="block bg-white dark:bg-stone-800 p-6 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 hover:shadow-lg transition-all hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 dark:bg-stone-700 text-blue-600 dark:text-blue-400 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-stone-900 dark:text-stone-100">Manage Users</h4>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-1">View and edit members</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.albums') }}" class="block bg-white dark:bg-stone-800 p-6 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 hover:shadow-lg transition-all hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-purple-50 dark:bg-stone-700 text-purple-600 dark:text-purple-400 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-stone-900 dark:text-stone-100">Manage Albums</h4>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-1">Moderate collections</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.tracks') }}" class="block bg-white dark:bg-stone-800 p-6 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 hover:shadow-lg transition-all hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-50 dark:bg-stone-700 text-green-600 dark:text-green-400 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-stone-900 dark:text-stone-100">Manage Tracks</h4>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-1">Review uploaded audio</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white dark:bg-stone-800 p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50">
        <h3 class="text-2xl font-bold text-stone-900 dark:text-stone-100 mb-6">Newest Members</h3>
        <div class="space-y-4">
            @forelse($recentUsers as $user)
                <div class="flex items-center justify-between p-4 rounded-2xl hover:bg-stone-50 dark:hover:bg-stone-700/50 transition-colors border border-transparent hover:border-stone-100 dark:hover:border-stone-600">
                    <div>
                        <p class="font-bold text-stone-900 dark:text-stone-100">{{ $user->name }}</p>
                        <p class="text-sm text-stone-500 dark:text-stone-400">{{ $user->email }}</p>
                    </div>
                    <span class="text-xs font-semibold text-stone-400 dark:text-stone-500">
                        {{ $user->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <p class="text-stone-500 dark:text-stone-400 text-center py-4">No users found.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white dark:bg-stone-800 p-8 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50">
        <h3 class="text-2xl font-bold text-stone-900 dark:text-stone-100 mb-6">Latest Uploads</h3>
        <div class="space-y-4">
            @forelse($recentTracks as $track)
                <div class="flex items-center justify-between p-4 rounded-2xl hover:bg-stone-50 dark:hover:bg-stone-700/50 transition-colors border border-transparent hover:border-stone-100 dark:hover:border-stone-600">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-brand/10 dark:bg-stone-700 flex items-center justify-center text-brand dark:text-stone-300 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 dark:text-stone-100">{{ $track->title }}</p>
                            <p class="text-sm text-stone-500 dark:text-stone-400">by {{ $track->user->name }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-stone-400 dark:text-stone-500">
                        {{ $track->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <p class="text-stone-500 dark:text-stone-400 text-center py-4">No tracks uploaded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
