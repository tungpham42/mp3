@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-stone-800 p-10 rounded-[2rem] shadow-xl shadow-brand/5 dark:shadow-none border border-stone-100 dark:border-stone-700 mt-6 mb-12">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-extrabold text-stone-900 dark:text-stone-100 tracking-tight mb-2 flex justify-center items-center gap-3">
            Create an Account
            <svg class="w-8 h-8 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        </h2>
        <p class="text-stone-500 dark:text-stone-400">Join AudioHub and start sharing.</p>
    </div>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Your Name</label>
            <input type="text" name="name" required
                   class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3.5 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Email Address</label>
            <input type="email" name="email" required
                   class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3.5 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Password</label>
            <input type="password" name="password" required
                   class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3.5 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full bg-stone-50 dark:bg-stone-900 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 p-3.5 rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand outline-none transition-all">
        </div>

        <button type="submit" class="w-full bg-brand text-white font-bold py-4 rounded-2xl hover:bg-brand-hover hover:shadow-lg transition-all hover:-translate-y-0.5 text-lg">
            Sign Up Now
        </button>
    </form>

    <div class="mt-8 text-center border-t border-stone-100 dark:border-stone-700/50 pt-6">
        <p class="text-stone-600 dark:text-stone-400 font-medium">
            Already have an account?
            <a href="{{ route('login') }}" class="text-brand hover:text-brand-hover font-bold ml-1 border-b-2 border-brand/20 hover:border-brand transition-colors">Log in</a>
        </p>
    </div>
</div>
@endsection
