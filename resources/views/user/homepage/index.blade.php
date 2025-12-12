@extends('layouts.user', ['title' => 'User Homepage'])

@section('content')
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-blue-50 to-indigo-50 border border-blue-100 shadow-sm group">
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
                        <path fill-rule="evenodd" d="M11.54 22.351l-5.225-5.225a3.125 3.125 0 010-4.418l5.225-5.225a3.125 3.125 0 014.418 0l5.225 5.225a3.125 3.125 0 010 4.418l-5.225 5.225a3.125 3.125 0 01-4.418 0z" clip-rule="evenodd" />
                        <path d="M12 13a3 3 0 100-6 3 3 0 000 6z" />
                    </svg>
                    <span>{{ $user->address ?? 'No address set' }}</span>
                </div>

                <div class="w-px h-4 bg-slate-400 hidden md:block"></div>

                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                    </svg>
                    <span class="tracking-wider text-white font-bold">{{ $user->resident_id ?? 'RS-00000' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">

        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#4A6F95]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Recent Activity
                </h2>
                {{-- Note: This link defaults to document requests, user can navigate elsewhere --}}
                <a href="{{ route('user.document-requests.index') }}" class="text-sm text-[#4A6F95] font-bold hover:underline">View All</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @forelse ($recentActivities as $activity)
                        
                        {{-- ================================================= --}}
                        {{--  1. RENDER DOCUMENT REQUEST                       --}}
                        {{-- ================================================= --}}
                        @if ($activity instanceof \App\Models\DocumentRequest)
                            <a href="{{ route('user.document-requests.index') }}" class="p-5 hover:bg-[#f3f6f9] transition duration-150 group block">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-slate-800 group-hover:text-[#4A6F95] transition">Document Request: {{ $activity->document_type }}</h3>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-slate-500">
                                            <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-gray-600 font-medium">{{ $activity->tracking_number }}</span>
                                            <span>&bull;</span>
                                            <span>Filed {{ $activity->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                    {{-- Status Badge for Documents --}}
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold',
                                        'bg-amber-500/10 text-amber-600' => strtolower($activity->status) == 'pending',
                                        'bg-[#4A6F95]/10 text-[#4A6F95]' => strtolower($activity->status) == 'in progress',
                                        'bg-green-500/10 text-green-600' => strtolower($activity->status) == 'completed',
                                        'bg-red-500/10 text-red-600' => strtolower($activity->status) == 'rejected',
                                    ])>
                                        {{ ucwords($activity->status) }}
                                    </span>
                                </div>
                            </a>

                        {{-- ================================================= --}}
                        {{--  2. RENDER COMPLAINT REQUEST                      --}}
                        {{-- ================================================= --}}
                        @elseif ($activity instanceof \App\Models\Complaint)
                            <a href="{{ route('user.complaints.index') }}" class="p-5 hover:bg-[#f3f6f9] transition duration-150 group block">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-slate-800 group-hover:text-red-600 transition">Complaint: {{ $activity->complaint_type }}</h3>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-slate-500">
                                            {{-- 🚀 FIX: Changed $activity->id to $activity->transaction_no --}}
                                            <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-gray-600 font-medium">{{ $activity->transaction_no }}</span>
                                            <span>&bull;</span>
                                            <span>Filed {{ $activity->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                    
                                    {{-- 🚀 FIX: Adjusted Status Logic to match DB (Capitalized) --}}
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold',
                                        // Pending Status
                                        'bg-amber-500/10 text-amber-600' => $activity->status === 'Pending',
                                        // In Progress Status
                                        'bg-yellow-500/10 text-yellow-600' => $activity->status === 'In Progress',
                                        // Completed Status
                                        'bg-green-500/10 text-green-600' => $activity->status === 'Completed',
                                        // Fallback/Default
                                        'bg-gray-500/10 text-gray-600' => !in_array($activity->status, ['Pending', 'In Progress', 'Completed']),
                                    ])>
                                        {{ ucwords($activity->status) }}
                                    </span>
                                </div>
                            </a>
                        @endif

                    @empty
                        <div class="p-5 text-center text-slate-500">
                            <p>No recent activity to show.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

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
@endsection