<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Admin BengkelKu</title>
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full">
<div x-data="{ open: false }" x-init="open = window.innerWidth >= 1024" class="min-h-full">

    <!-- Backdrop mobile -->
    <div x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

    <!-- Sidebar -->
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 w-64 transform bg-indigo-900 text-white transition-transform duration-200">
        <div class="flex h-16 items-center px-6 text-xl font-bold">
            BengkelKu <span class="ml-1 text-indigo-300">Admin</span>
        </div>
        <nav class="mt-4 space-y-1 px-3">
            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }}">
                Dashboard
            </a>
            {{-- Menu berikut menyusul di M2+ --}}
            <a href="#" class="block rounded-md px-3 py-2 text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">Booking</a>
            <a href="#" class="block rounded-md px-3 py-2 text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">Services</a>
            <a href="#" class="block rounded-md px-3 py-2 text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">Spare Parts</a>
            <a href="#" class="block rounded-md px-3 py-2 text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">Users</a>
        </nav>
    </aside>

    <!-- Konten -->
    <div class="lg:pl-64">
        <header class="sticky top-0 z-10 flex h-16 items-center justify-between bg-white px-4 shadow-sm sm:px-6">
            <button @click="open = !open" class="rounded-md p-2 text-gray-600 hover:bg-gray-100 lg:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div></div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-medium text-gray-900">{{ auth()->user()?->name }}</p>
                    <p class="text-xs capitalize text-gray-500">{{ auth()->user()?->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>