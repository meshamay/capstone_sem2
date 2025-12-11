<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'User Panel' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        barlow: ['Barlow Semi Condensed', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="font-poppins bg-gray-100 text-slate-800 min-h-screen">

<nav id="top-navbar" class="fixed top-0 left-0 w-full h-[80px] font-barlow bg-[#134573CC] text-white shadow-md z-30 flex items-center justify-between px-6">

    <div class="flex items-center gap-4">

        <div class="flex items-center space-x-3">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" class="w-12 h-12">
                <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="w-12 h-12 rounded-full object-cover">

                <div>
                    <h1 class="text-xl font-semibold">Barangay Daang Bakal</h1>
                    <p class="text-lg font-semibold">Mandaluyong City</p>
                </div>
            </a>
        </div>

    </div>

    <div class="flex items-center gap-6">

        <div x-data="{ 
            open: false, 
            notifications: [], 
            count: 0,
            fetchNotifications() {
                // In a real app, replace this with your actual route or logic
                // For now, let's just simulate empty notifications or fetch from an endpoint if it exists
                // fetch('{{ route('notifications.getUnread') }}') ...
                console.log('Fetching notifications...');
            },
            markAsRead() {
                // fetch('{{ route('notifications.markAsRead') }}', ...
                this.notifications = [];
                this.count = 0;
                this.open = false;
            }
        }" 
        x-init="fetchNotifications"
        @click.away="open = false"
        class="relative">
            
            <button @click="open = !open" class="relative p-2 text-white rounded-full hover:bg-white/10 focus:outline-none">
                <span class="sr-only">View notifications</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-5.982-6H12a6 6 0 00-5 5.917V14.158a2.032 2.032 0 01-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span x-show="count > 0" x-text="count" class="absolute top-1 right-1 block h-4 w-4 text-xs text-center rounded-full bg-red-500 ring-2 ring-white" style="display: none;"></span>
            </button>

            <div x-show="open" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl overflow-hidden z-50 text-slate-800" style="display: none;">
                <div class="p-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Notifications</h3>
                    <button @click="markAsRead" class="text-sm text-blue-500 hover:underline">Mark all as read</button>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    <template x-if="notifications.length > 0">
                        <template x-for="notification in notifications" :key="notification.id">
                            <a :href="notification.link" class="block p-4 border-b hover:bg-gray-100">
                                <p class="text-sm" x-text="notification.message"></p>
                                <p class="text-xs text-gray-500 mt-1" x-text="new Date(notification.created_at).toLocaleString()"></p>
                            </a>
                        </template>
                    </template>
                    <template x-if="notifications.length === 0">
                        <p class="p-4 text-sm text-center text-gray-500">No new notifications.</p>
                    </template>
                </div>
            </div>
        </div>

        <div class="flex items-center pl-6 border-l border-blue-300/30 h-8">

            <div class="text-right mr-3 hidden sm:block">
                <p class="text-md font-bold text-white leading-none">
                    {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                </p>
                <p class="text-xs text-blue-200 font-medium mt-1">
                    {{ ucfirst(Auth::user()->role ?? 'Resident') }}
                </p>
            </div>

            <div>
                <a href="{{ route('user.profile') }}" class="h-10 w-10 rounded-full overflow-hidden bg-white/10 border border-white/40 flex items-center justify-center">
                    @if(Auth::user()->photo_path)
                        <img src="{{ asset('storage/'.Auth::user()->photo_path) }}" class="h-full w-full object-cover">
                    @else
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    @endif
                </a>
            </div>

        </div>
    </div>

</nav>

@auth
    {{-- This is for regular logged-in users (residents) --}}
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 space-y-8 mt-20">
        @yield('content')
    </main>
@endauth

</body>
</html>