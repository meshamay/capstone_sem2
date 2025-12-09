@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>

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

<body class="font-poppins bg-gray-100 text-slate-800 min-h-screen flex flex-col">

<!-- TOP NAVBAR -->
<nav id="top-navbar" class="fixed top-0 left-0 w-full h-[80px] font-barlow bg-[#134573CC] text-white shadow-md z-30 flex items-center justify-between px-6">

    <div class="flex items-center gap-4">

        <!-- LOGOS -->
        <div class="flex items-center space-x-3">
            <label for="sidebar-toggle" class="cursor-pointer md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </label>

            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" class="w-12 h-12">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="w-12 h-12 rounded-full object-cover">

            <div>
                <h1 class="text-xl font-semibold">Barangay Daang Bakal</h1>
                <p class="text-lg font-semibold">Mandaluyong City</p>
            </div>
        </div>

    </div>

    <!-- RIGHT SIDE: PROFILE & NOTIFICATIONS -->
    <div class="flex items-center gap-6">

        <!-- PROFILE SECTION -->
        <div class="flex items-center pl-6 border-l border-blue-300/30 h-8">

            <div class="text-right mr-3 hidden sm:block">
                <p class="text-md font-bold text-white leading-none">
                    {{ $user->first_name }} {{ $user->last_name }}
                </p>
                <p class="text-xs text-blue-200 font-medium mt-1">
                    {{ ucfirst($user->role ?? 'Resident') }}
                </p>
            </div>

            <div>
                <a href="{{ route('user.profile') }}" class="h-10 w-10 rounded-full overflow-hidden bg-white/10 border border-white/40 flex items-center justify-center">
                    @if($user->photo_path)
                        <img src="{{ asset('storage/'.$user->photo_path) }}" class="h-full w-full object-cover">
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

<main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Welcome Card -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-blue-50 to-indigo-50 border border-blue-100 shadow-sm group mt-24">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-0 rounded-full blur-3xl"></div>
        <div class="relative p-8 md:p-10">
            <h1 class="text-3xl md:text-4xl font-bold mb-3 text-[#134573]">Welcome back, {{ $user->first_name }}!</h1>
            <p class="text-slate-600 text-lg leading-relaxed">
                Access your barangay services quickly. Manage requests, file complaints, and view your history all in one place.
            </p>

            <br>

            <div class="flex flex-wrap gap-4 md:gap-8 text-sm font-medium text-white inline-flex px-6 py-3 rounded-xl shadow-sm backdrop-blur-sm border border-white/40 bg-[#4A6F95]">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M11.54 22.351..." />
                    </svg>
                    <span>{{ $user->address ?? 'No address set' }}</span>
                </div>

                <div class="w-px h-4 bg-slate-400 hidden md:block"></div>

                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M7.5 6a4.5..." />
                    </svg>
                    <span class="tracking-wider text-white font-bold">{{ $user->resident_id ?? 'RS-00000' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Recent Activities -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#4A6F95]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Recent Activity
                </h2>
                <a href="#" class="text-sm text-[#4A6F95] font-bold hover:underline">View All</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-100">
                    <!-- Example Activity -->
                    <div class="p-5 hover:bg-[#f3f6f9] transition duration-150 group">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-slate-800 group-hover:text-[#4A6F95] transition">Noise Disturbance Complaint</h3>
                                <div class="flex items-center gap-3 mt-1 text-xs text-slate-500">
                                    <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-gray-600 font-medium">CMP-T9634</span>
                                    <span>&bull;</span>
                                    <span>Filed Oct 22, 2025</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#4A6F95]/10 text-[#4A6F95]">
                                In Progress
                            </span>
                        </div>
                    </div>

                    <!-- Additional activity items can be added similarly -->
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-slate-800">Quick Actions</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                <a href="{{ route('user.document-requests.index') }}" class="group block p-6 bg-white rounded-xl shadow-sm border border-gray-200 hover:border-[#4A6F95] hover:shadow-md transition-all duration-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-16 h-16 bg-[#A9C5D6] opacity-20 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-[#e0ecf3] rounded-lg flex items-center justify-center text-[#4A6F95] mb-4 group-hover:bg-[#4A6F95] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 group-hover:text-[#4A6F95]">Request Document</h3>
                        <p class="text-sm text-slate-500 mt-1">Request certificates, and clearances online.</p>
                    </div>
                </a>

                <a href="{{ route('user.complaints.index') }}" class="group block p-6 bg-white rounded-xl shadow-sm border border-gray-200 hover:border-red-500 hover:shadow-md transition-all duration-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-16 h-16 bg-red-100 opacity-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center text-red-600 mb-4 group-hover:bg-red-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 group-hover:text-red-700">File a Complaint</h3>
                        <p class="text-sm text-slate-500 mt-1">File issues and problems in the barangay.</p>
                    </div>
                </a>
            </div>
        </div>

    </div>

</main>

</body>
</html>
