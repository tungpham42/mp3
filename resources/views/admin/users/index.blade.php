@extends('layouts.app')

@section('content')
<div x-data="{ createModalOpen: false, editModalOpen: false, editUser: {} }">
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-stone-500 dark:text-stone-400 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-semibold mb-4 inline-flex items-center gap-1 transition-colors">
                &larr; Back to Dashboard
            </a>
            <h2 class="text-4xl font-extrabold text-stone-900 dark:text-stone-100 tracking-tight flex items-center gap-3">
                Manage Users
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </h2>
            <p class="text-stone-500 dark:text-stone-400 mt-2 text-lg">View and manage all registered members.</p>
        </div>

        <button @click="createModalOpen = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5 font-semibold flex items-center justify-center gap-2 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            Add User
        </button>
    </div>

    <div class="bg-white dark:bg-stone-800 rounded-[2rem] shadow-sm border border-stone-100 dark:border-stone-700/50 overflow-hidden">
        <div class="divide-y divide-stone-100 dark:divide-stone-700/50">
            @forelse($users as $user)
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50 dark:hover:bg-stone-700/30 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 dark:bg-stone-700 flex items-center justify-center text-blue-500 dark:text-blue-400 font-bold text-xl shrink-0 border border-stone-200 dark:border-stone-600">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-stone-900 dark:text-stone-100 flex items-center gap-2">
                                {{ $user->name }}
                                @if($user->is_admin)
                                    <span class="bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-500 text-xs px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wide border border-yellow-200 dark:border-yellow-700/50">Admin</span>
                                @endif
                            </h3>
                            <p class="text-sm text-stone-500 dark:text-stone-400">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 sm:gap-6">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-stone-900 dark:text-stone-200">Joined</p>
                            <p class="text-sm text-stone-500 dark:text-stone-400">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>

                        <div class="flex items-center gap-1 border-l border-stone-200 dark:border-stone-700 pl-4 sm:pl-6 ml-2 sm:ml-0">
                            <button @click="editUser = {{ json_encode($user) }}; editModalOpen = true" class="p-2 text-stone-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors" title="Edit User">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>

                            @if(Auth::id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="confirmDelete(event, 'Are you sure you want to delete this user? ALL of their albums and tracks will be permanently removed!')" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-stone-400 hover:text-red-600 transition-colors" title="Delete User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            @else
                                <div class="p-2 w-9 h-9" title="You cannot delete yourself"></div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-stone-500 dark:text-stone-400">No users found.</div>
            @endforelse
        </div>
    </div>

    <div x-show="createModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="createModalOpen" x-transition.opacity @click="createModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="createModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Add New User</h3>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Name</label>
                    <input type="text" name="name" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="mb-8">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_admin" value="1" class="w-5 h-5 rounded border-stone-300 text-blue-600 focus:ring-blue-500 dark:border-stone-600 dark:bg-stone-900 dark:ring-offset-stone-800">
                        <span class="text-sm font-semibold text-stone-700 dark:text-stone-300">Grant Admin Privileges</span>
                    </label>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="createModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow-md transition-colors">Create User</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="editModalOpen" x-transition.opacity @click="editModalOpen = false" class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm dark:bg-black/60"></div>
        <div x-show="editModalOpen" x-transition.scale class="bg-white dark:bg-stone-800 rounded-[2rem] p-8 w-full max-w-md relative z-10 shadow-2xl border border-stone-100 dark:border-stone-700">
            <h3 class="text-2xl font-bold mb-6 text-stone-800 dark:text-stone-100">Edit User</h3>
            <form :action="'/admin/users/' + editUser.id" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Name</label>
                    <input type="text" name="name" x-model="editUser.name" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Email Address</label>
                    <input type="email" name="email" x-model="editUser.email" required class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">New Password <span class="text-stone-400 font-normal">(Leave blank to keep current)</span></label>
                    <input type="password" name="password" class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>

                <div class="mb-8" x-show="editUser.id !== {{ Auth::id() }}">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_admin" value="1" x-model="editUser.is_admin" class="w-5 h-5 rounded border-stone-300 text-blue-600 focus:ring-blue-500 dark:border-stone-600 dark:bg-stone-900 dark:ring-offset-stone-800">
                        <span class="text-sm font-semibold text-stone-700 dark:text-stone-300">Admin Privileges</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="editModalOpen = false" class="px-6 py-2.5 rounded-full font-semibold text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow-md transition-colors">Save Changes</button>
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
            title: 'Delete User?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#78716c',
            confirmButtonText: 'Yes, remove them!',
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
