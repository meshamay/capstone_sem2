@extends('admin.layouts.app') 

@section('content')

<main class="flex-1 p-11 fixed top-[60px] left-[250px] w-[calc(100vw-250px)] h-[calc(100vh-60px)] overflow-hidden bg-gray-100">
  <h1 class="text-3xl font-bold mb-8">DASHBOARD</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['totalUsers'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">TOTAL USERS</p>
    </div>

    <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['totalRequests'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">TOTAL DOCUMENT REQUESTS</p>
    </div>

    <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['totalComplaints'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">TOTAL COMPLAINTS</p>
    </div>

    <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['completed'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">COMPLETED TRANSACTIONS</p>
    </div>
  </div>

  {{-- SEARCH AND FILTERS (Visual Only for Dashboard) --}}
  <div class="flex justify-between items-center mb-6">
    <div class="flex items-center space-x-4">
      <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#00000080]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        <input type="text" placeholder="Search..." class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-2 text-sm focus:outline-none" />
      </div>

      <div class="flex gap-2 w-fit">
        <select class="h-8 px-3 text-sm focus:outline-none">
          <option>TYPE</option>
          <option>Document Request</option>
          <option>Complaint</option>
        </select>
        <select class="h-8 px-3 text-sm focus:outline-none">
          <option>STATUS</option>
          <option>Pending</option>
          <option>In Progress</option>
          <option>Completed</option>
        </select>
      </div>
    </div>
  </div>

  {{-- TABLE (Live Transaction Data) --}}
  <div class="bg-white shadow-md rounded-lg overflow-hidden h-[calc(100vh-380px)] overflow-y-auto">
    <table class="table table-zebra w-full text-md">
      <thead style="background-color: #134573; color: white; position: sticky; top: 0; z-index: 10;">
        <tr class="text-sm whitespace-nowrap text-center">
          <th class="py-2 px-4 border-b border-gray-200">TRANSACTION NO.</th>
          <th class="py-2 px-4 border-b border-gray-200">LAST NAME</th>
          <th class="py-2 px-4 border-b border-gray-200">FIRST NAME</th>
          <th class="py-2 px-4 border-b border-gray-200">SERVICE TYPE</th>
          <th class="py-2 px-4 border-b border-gray-200">DESCRIPTION</th>
          <th class="py-2 px-4 border-b border-gray-200">DATE FILED</th>
          <th class="py-2 px-4 border-b border-gray-200">DATE COMPLETED</th>
          <th class="py-2 px-4 border-b border-gray-200">STATUS</th>
        </tr>
      </thead>
      <tbody>
        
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
                
                // Status Color Logic
                $statusColor = match($item->status) {
                    'Pending' => 'bg-orange-200 text-orange-800',
                    'In Progress' => 'bg-yellow-200 text-yellow-800',
                    'Completed' => 'bg-green-200 text-green-800',
                    default => 'bg-gray-200 text-gray-800'
                };
            @endphp

            <tr class="text-[0.80rem] whitespace-nowrap hover:bg-gray-50">
                <td class="py-2 px-4 text-center border-b border-gray-200">{{ $transNo }}</td>
                <td class="py-2 px-4 text-center border-b border-gray-200">{{ $user->last_name ?? 'N/A' }}</td>
                <td class="py-2 px-4 text-center border-b border-gray-200">{{ $user->first_name ?? 'N/A' }}</td>
                <td class="py-2 px-4 text-center border-b border-gray-200 font-bold {{ $isDoc ? 'text-blue-600' : 'text-red-600' }}">
                    {{ $serviceType }}
                </td>
                <td class="py-2 px-4 text-center border-b border-gray-200">{{ $description }}</td>
                <td class="py-2 px-4 text-center border-b border-gray-200">{{ $item->created_at->format('d/m/Y') }}</td>
                <td class="py-2 px-4 text-center border-b border-gray-200">
                    {{ $item->date_completed ? \Carbon\Carbon::parse($item->date_completed)->format('d/m/Y') : '--/--/----' }}
                </td>
                <td class="py-2 px-4 text-center border-b border-gray-200">
                    <span class="{{ $statusColor }} text-xs font-semibold px-3 py-1 rounded-full w-24 h-6 inline-flex items-center justify-center">
                        {{ $item->status }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="py-6 text-center text-gray-500">
                    No recent transactions found.
                </td>
            </tr>
        @endforelse

      </tbody>
    </table>
  </div>
</main>

@endsection