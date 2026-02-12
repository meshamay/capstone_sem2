@extends('admin.layouts.app') 

@section('content')

<main class="flex-1 p-8 fixed top-[80px] left-[240px] w-[calc(100vw-240px)] h-[calc(100vh-80px)] overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-4xl font-semibold bg-gradient-to-r from-[#134573] to-[#0f3a5f] bg-clip-text text-transparent">DASHBOARD</h1>
      <p class="text-gray-500 text-sm mt-1">Welcome back! Here's your system overview.</p>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg hover:border-blue-200 transition duration-300 ease-in-out">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-gray-500 text-sm font-medium">Total Users</p>
          <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['totalUsers'] ?? 0 }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-4 rounded-xl shadow-sm">
          <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg hover:border-emerald-200 transition duration-300 ease-in-out">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-gray-500 text-sm font-medium">Document Requests</p>
          <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['totalRequests'] ?? 0 }}</p>
        </div>
        <div class="bg-gradient-to-br from-emerald-100 to-emerald-200 p-4 rounded-xl shadow-sm">
          <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg hover:border-amber-200 transition duration-300 ease-in-out">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-gray-500 text-sm font-medium">Complaints</p>
          <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['totalComplaints'] ?? 0 }}</p>
        </div>
        <div class="bg-gradient-to-br from-amber-100 to-amber-200 p-4 rounded-xl shadow-sm">
          <svg class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg hover:border-green-200 transition duration-300 ease-in-out">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-gray-500 text-sm font-medium">Completed</p>
          <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['completed'] ?? 0 }}</p>
        </div>
        <div class="bg-gradient-to-br from-green-100 to-green-200 p-4 rounded-xl shadow-sm">
          <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>
    </div>
  </div>

  {{-- SEARCH AND FILTERS --}}
  <form method="GET" action="{{ route('admin.dashboard') }}" class="flex justify-between items-center mb-6 gap-4">
    <div class="flex items-center gap-3 flex-1">
      <div class="relative w-full max-w-md">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        <input type="text" name="search" placeholder="Search transactions..." value="{{ request('search') }}" class="w-full h-10 border border-gray-200 rounded-lg pl-11 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition" />
      </div>

      <select name="type" class="h-10 px-4 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-white w-44" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="Document Request" {{ request('type') == 'Document Request' ? 'selected' : '' }}>Document Request</option>
        <option value="Complaint" {{ request('type') == 'Complaint' ? 'selected' : '' }}>Complaint</option>
      </select>
      <select name="status" class="h-10 px-4 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-white w-40" onchange="this.form.submit()">
        <option value="">All Status</option>
        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
      </select>
    </div>
  </form>

  {{-- TABLE (Live Transaction Data) --}}
  <div class="bg-white shadow-xl rounded-xl border border-gray-100 overflow-hidden">
    {{-- Fixed Header --}}
    <table class="w-full text-sm" style="table-layout: fixed;">
      <thead style="background: linear-gradient(135deg, #134573 0%, #0d2d47 100%); color: white;" class="shadow-sm">
        <tr class="text-xs font-semibold uppercase tracking-widest text-center">
          <th class="py-5 px-6 w-1/8">Transaction No.</th>
          <th class="py-5 px-6 w-1/8">Last Name</th>
          <th class="py-5 px-6 w-1/8">First Name</th>
          <th class="py-5 px-6 w-1/8">Service Type</th>
          <th class="py-5 px-6 w-1/8">Description</th>
          <th class="py-5 px-6 w-1/8">Date Filed</th>
          <th class="py-5 px-6 w-1/8">Date Completed</th>
          <th class="py-5 px-6 w-1/8 pr-14 text-center pl-16">Status</th>
        </tr>
      </thead>
    </table>
    {{-- Scrollable Body --}}
    <div class="overflow-x-auto overflow-y-auto max-h-[360px]">
      <table class="w-full text-sm" style="table-layout: fixed;">
        <tbody class="divide-y divide-gray-100">
        
        @forelse ($transactions as $item)
            @php
                // Determine if it's a Document Request or Complaint
                $isDoc = $item instanceof \App\Models\DocumentRequest;
                
                // Get the User/Resident object
                $user = $isDoc ? ($item->resident ?? null) : ($item->user ?? null); 
                
                // Fields mapping
                $transNo = $isDoc ? ($item->tracking_number ?? 'N/A') : ($item->transaction_no ?? 'N/A');
                $serviceType = $isDoc ? 'Document Request' : 'Complaint';
                $description = $isDoc ? ($item->document_type ?? 'N/A') : ($item->complaint_type ?? 'N/A');
                
                // Status Color Logic (case-insensitive)
                $statusLower = strtolower($item->status);
                $statusColor = match($statusLower) {
                    'pending' => 'bg-amber-100 text-amber-800 border border-amber-300',
                    'in progress' => 'bg-blue-100 text-blue-800 border border-blue-300',
                    'completed' => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
                    default => 'bg-gray-100 text-gray-800 border border-gray-300'
                };
                // Normalize status display with proper capitalization
                $statusDisplay = ucfirst(strtolower($item->status));
            @endphp

            <tr class="hover:bg-blue-50/70 transition-colors duration-150 ease-in-out text-center">
                <td class="py-5 px-6 w-1/8 font-semibold text-gray-900">{{ $transNo }}</td>
                <td class="py-5 px-6 w-1/8 text-gray-700">{{ $user->last_name ?? 'N/A' }}</td>
                <td class="py-5 px-6 w-1/8 text-gray-700">{{ $user->first_name ?? 'N/A' }}</td>
                <td class="py-5 px-6 w-1/8">
                    <span class="font-semibold text-sm {{ $isDoc ? 'text-blue-700' : 'text-red-700' }}">
                        {{ $serviceType }}
                    </span>
                </td>
                <td class="py-5 px-6 w-1/8 text-gray-600">{{ $description }}</td>
                <td class="py-5 px-6 w-1/8 text-gray-600 text-sm">{{ $item->created_at->format('d/m/Y') }}</td>
                <td class="py-5 px-6 w-1/8 text-gray-600 text-sm">
                    {{ $item->date_completed ? \Carbon\Carbon::parse($item->date_completed)->format('d/m/Y') : '—' }}
                </td>
                <td class="py-5 px-6 w-1/8">
                    <span class="{{ $statusColor }} text-xs font-bold px-3 py-2 rounded-full inline-block whitespace-nowrap shadow-sm">
                        {{ $statusDisplay }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="py-16 text-center text-gray-400 text-sm">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="font-medium">No transactions found</p>
                    <p class="text-xs mt-1">Try adjusting your search filters</p>
                </td>
            </tr>
        @endforelse

        </tbody>
      </table>
    </div>
  </div>
</main>

@endsection