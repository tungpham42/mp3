<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" x-init="$watch('darkMode', val => { localStorage.setItem('theme', val ? 'dark' : 'light'); if(val) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark'); })" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Hub</title>
    <meta name="author" content="Tùng Phạm">
    <meta property="og:title" content="@yield('title', 'Music Hub')">
    <meta property="og:description" content="@yield('meta_description', 'Listen to your favorite music anytime, anywhere. Discover new artists and create your perfect playlist.')">

    <meta property="og:image" content="@yield('og_image', asset('img/og_image.jpg'))">
    <meta property="og:image:width" content="1200" >
    <meta property="og:image:height" content="630" >
    <meta property="og:image:alt" content="Music Hub" >
    <link rel="apple-touch-icon" href="{{ url('/') }}/img/app-icons/apple-touch-icon-iphone.png">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ url('/') }}/img/app-icons/apple-touch-icon-ipad.png">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ url('/') }}/img/app-icons/apple-touch-icon-iphone-retina.png">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ url('/') }}/img/app-icons/apple-touch-icon-ipad-retina.png">
    <link rel="icon" sizes="32x32" href="{{ url('/') }}/img/favicon-32x32.png" >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#f97316',
                            hover: '#ea580c',
                            light: '#ffedd5',
                            dark: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { transition: background-color 0.2s ease, color 0.2s ease; }
    </style>

    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />

    <style>
        :root {
            --plyr-color-main: #f97316;
            --plyr-audio-controls-background: #fafaf9; /* stone-50 */
            --plyr-audio-control-color: #57534e; /* stone-600 */
        }

        .dark {
            --plyr-audio-controls-background: #1c1917; /* stone-900 */
            --plyr-audio-control-color: #d6d3d1; /* stone-300 */
        }

        /* Compact, subtle player */
        .plyr--audio .plyr__controls {
            border-radius: 12px !important;
            padding: 0.25rem 0.75rem !important;
            border: 1px solid rgba(168, 162, 158, 0.15);
            background: transparent !important;
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 dark:bg-stone-900 dark:text-stone-200 min-h-screen font-sans antialiased selection:bg-brand/20 selection:text-brand-dark dark:selection:text-brand-light">

    <nav class="bg-white/70 dark:bg-stone-950/70 backdrop-blur-md sticky top-0 z-40 border-b border-stone-200/60 dark:border-stone-800/60 transition-colors">
        <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="text-xl font-bold tracking-tight text-brand flex items-center gap-2">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M19.362 3.125a.75.75 0 0 0-.817-.156l-9 4.026a.75.75 0 0 0-.471.7v7.5A3.75 3.75 0 1 0 12.824 18V9.122l8.25-3.69v5.856a3.75 3.75 0 1 0 2.25 3.42V4.5a.75.75 0 0 0-.962-.714ZM8.324 16.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0ZM20.324 12.75a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" clip-rule="evenodd"/></svg>
                Music Hub
            </a>

            <div class="flex gap-4 items-center font-medium text-sm">
                <button @click="darkMode = !darkMode" class="p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors text-stone-500 dark:text-stone-400 focus:outline-none">
                    <svg x-show="darkMode" style="display: none;" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>

                @auth
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="flex items-center gap-1.5 text-stone-600 dark:text-stone-300 hover:text-brand dark:hover:text-brand transition-colors focus:outline-none py-1">
                            <span class="font-semibold">{{ Auth::user()->name }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 opacity-70" :class="{'rotate-180': dropdownOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="dropdownOpen"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                             style="display: none;"
                             class="absolute right-0 mt-2 w-48 bg-white dark:bg-stone-800 rounded-xl shadow-lg border border-stone-100 dark:border-stone-700/50 overflow-hidden z-50">

                            <div class="p-1.5 space-y-0.5">
                                @if(Auth::user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-sm font-medium text-yellow-600 dark:text-yellow-500 hover:bg-stone-50 dark:hover:bg-stone-700/50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        Admin Panel
                                    </a>
                                    <div class="h-px bg-stone-100 dark:bg-stone-700/50 my-1 mx-2"></div>
                                @endif

                                <a href="{{ route('albums.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-sm font-medium text-stone-600 dark:text-stone-300 hover:bg-stone-50 dark:hover:bg-stone-700/50 hover:text-brand rounded-lg transition-colors">
                                    <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    My Albums
                                </a>

                                <div class="h-px bg-stone-100 dark:bg-stone-700/50 my-1 mx-2"></div>

                                <form action="{{ route('logout') }}" method="POST" class="block m-0">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50/50 dark:hover:bg-red-900/10 rounded-lg transition-colors text-left">
                                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-stone-500 hover:text-brand transition-colors">Log in</a>
                    <a href="{{ route('register') }}" class="bg-brand/10 text-brand hover:bg-brand hover:text-white px-4 py-1.5 rounded-lg font-medium transition-all">Sign up</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto mt-8 px-4 pb-20">
        @yield('content')
    </main>

    <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const players = Plyr.setup('.custom-audio', {
                controls: ['play', 'progress', 'current-time', 'mute', 'volume'],
                settings: []
            });

            const swalCustomClass = {
                popup: 'dark:bg-stone-800 dark:text-stone-100 rounded-2xl shadow-xl border border-stone-100 dark:border-stone-700/50',
                title: 'text-lg font-bold dark:text-stone-100',
                confirmButton: 'bg-brand hover:bg-brand-hover text-white rounded-lg px-5 py-2 text-sm font-medium'
            };

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session("success") }}',
                    confirmButtonColor: '#f97316',
                    customClass: swalCustomClass
                });
            @endif
            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Notice',
                    text: '{{ session("info") }}',
                    confirmButtonColor: '#f97316',
                    customClass: swalCustomClass
                });
            @endif
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: `<ul class="text-left text-sm text-red-500 space-y-1">@foreach ($errors->all() as $error)<li>&bull; {{ $error }}</li>@endforeach</ul>`,
                    confirmButtonColor: '#f97316',
                    customClass: swalCustomClass
                });
            @endif
        });
    </script>
</body>
</html>
