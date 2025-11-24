@extends('layouts.app')

@section('content')
{{-- We need to add Font Awesome for the bell/user icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

{{-- Main layout container --}}
<div class="flex h-screen" style="background-color: #F7F2EB;">

    <aside class="w-64 flex flex-col" style="background-color: #134573;">
        <div class="h-20 flex items-center justify-center border-b border-blue-800">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" alt="Barangay Logo" class="h-12 w-12 rounded-full mr-2">
            <div class="flex flex-col text-white">
                <span class="font-semibold text-lg">Barangay</span>
                <span class="text-sm">Daang Bakal</span>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2 text-white">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
            </a>
            
            <a href="{{ route('admin.users.page') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200" style="background-color: #0C2A4A;">
                <i class="fas fa-users mr-3"></i> Users
            </a>
            
            <a href="{{ route('admin.documents.page') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-file-alt mr-3"></i> Document Request
            </a>
            
            {{-- ... other sidebar links ... --}}
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-exclamation-circle mr-3"></i> Complaints
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-user-tie mr-3"></i> Staffs
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-user-shield mr-3"></i> Barangay Officials
            </a>
           <a href="{{ route('admin.announcements.index') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
            <i class="fas fa-bullhorn mr-3"></i> Announcements
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-chart-bar mr-3"></i> Reports & Analytics
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-history mr-3"></i> Audit Logs
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-20 flex justify-end items-center p-6 bg-white border-b">
            <div class="flex items-center space-x-4">
                <button class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bell fa-lg"></i>
                </button>
                <div class="relative">
                    <button class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user fa-lg text-gray-600"></i>
                        </div>
                        <span class="text-gray-700 font-medium">{{ Auth::user()->username }}</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-1 p-8 overflow-auto">
            
            <h1 class="text-3xl font-bold text-gray-800 mb-6">DASHBOARD</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800">{{ $totalUsers }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">TOTAL USERS</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800">{{ $totalRequests }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">TOTAL REQUEST</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800">{{ $totalComplaints }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">TOTAL COMPLAINTS</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800">{{ $totalCompleted }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">COMPLETED</p>
                </div>
            </div>

            <div class="flex items-center justify-between mb-4">
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2.5 rounded-lg border w-80 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex space-x-4">
                    <select class="rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option disabled selected>DOCUMENT TYPE</option>
                        <option>Complaint</option>
                        <option>Document Request</option>
                    </select>
                    <select class="rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option disabled selected>STATUS</option>
                        <option>Completed</option>
                        <option>In Progress</option>
                        <option>Pending</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                <table class="table w-full">
                    <thead style="background-color: #134573; color: white;">
                        <tr>
                            <th class="p-4">Transaction ID</th>
                            <th class="p-4">Last Name</th>
                            <th class="p-4">First Name</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Date Completed</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentActivity as $activity)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">DOC-{{ $activity->id }}</td>
                                <td class="p-4">{{ $activity->resident->last_name ?? 'N/A' }}</td>
                                <td class="p-4">{{ $activity->resident->first_name ?? 'N/A' }}</td>
                                <td class="p-4">{{ $activity->document_type }}</td>
                                <td class="p-4">{{ $activity->purpose }}</td>
                                <td class="p-4">{{ $activity->created_at->format('m/d/Y') }}</td>
                                <td class="p-4">
                                    {{ $activity->status == 'completed' ? $activity->updated_at->format('m/d/Y') : 'N/A' }}
                                </td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        @if($activity->status == 'completed') bg-green-100 text-green-800
                                        @elseif($activity->status == 'in progress') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($activity->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-b">
                                <td colspan="8" class="text-center p-4 text-gray-500">No recent activity found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $recentActivity->links() }}
            </div>

        </main>
    </div>
</div>
@endsection