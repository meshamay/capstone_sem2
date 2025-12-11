@extends('layouts.app')


@section('content')


<main class="fflex-1 p-11 fixed top-[60px] left-[220px]
    w-[calc(100vw-200px)] h-[calc(100vh-60px)]
    overflow-hidden bg-gray-100" >
    <h1 class="text-3xl font-bold mb-6">COMPLAINTS</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Card 1: TOTAL --}}
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['total'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">TOTAL COMPLAINTS</p>
        </div>

        {{-- Card 2: PENDING --}}
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['pending'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">PENDING</p>
        </div>

        {{-- Card 3: IN PROGRESS --}}
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['in_progress'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">IN PROGRESS</p>
        </div>

        {{-- Card 4: COMPLETED --}}
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['completed'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">COMPLETED</p>
        </div>
    </div>


    {{-- SEARCH AND FILTER --}}
    <form method="GET" action="{{ route('admin.complaints.index') }}">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#00000080]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" placeholder="Search..." class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-3 text-sm focus:outline-none" />
                </div>

                <div class="flex gap-2 w-fit">
                    <select name="complaint_type" class="h-8 px-3 text-sm focus:outline-none w-55">
                        <option value="">COMPLAINT TYPE</option>
                        <option value="Community Issues">Community Issues </option>
                        <option value="Physical Harrasments">Physical Harrasments</option>
                        <option value="Neighbor Dispute">Neighbor Dispute</option>
                        <option value="Money Problems">Money Problems</option>
                        <option value="Misbehavior">Misbehavior</option>
                        <option value="Others">Others</option>
                    </select>

                    <select name="status" class="h-8 px-3 text-sm focus:outline-none w-50">
                        <option value="">STATUS</option>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                    <button type="submit" class="bg-[#A2C4D9] hover:bg-blue-100 px-4 py-1 rounded-md text-sm font-semibold">Filter</button>
                </div>
            </div>
        </div>
    </form>

    <div class="bg-white shadow-md rounded-lg overflow-hidden h-[calc(100vh-350px)] overflow-y-auto">
        <table class="table table-zebra w-full text-md">
            <thead style="background-color: #134573; color: white; position: sticky; top: 0; z-index: 10;">
                <tr class="text-sm whitespace-nowrap">
                    <th class="py-1.5 px-4">TRANSACTION NO.</th>
                    <th class="py-1.5 px-4">LAST NAME</th>
                    <th class="py-1.5px-4">FIRST NAME</th>
                    <th class="py-1.5 px-4">COMPLAINT TYPE</th>
                    <th class="py-1.5 px-4">DATE FILED</th>
                    <th class="py-1.5 px-4">DATE COMPLETED</th>
                    <th class="py-1.5 px-4">STATUS</th>
                    <th class="py-1.5 px-4">ACTION</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($complaints as $complaint)
                @php
                    $status_color = [
                        'Pending' => 'bg-orange-200 text-orange-800',
                        'In Progress' => 'bg-yellow-200 text-yellow-800',
                        'Completed' => 'bg-green-200 text-green-800',
                    ][$complaint->status] ?? 'bg-gray-200 text-gray-800';
                    $user = $complaint->user;
                @endphp
                <tr class="text-sm whitespace-nowrap hover:bg-gray-50">
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $complaint->transaction_no }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $user->last_name ?? 'N/A' }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $user->first_name ?? 'N/A' }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $complaint->complaint_type }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $complaint->created_at->format('d/m/Y') }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">{{ $complaint->date_completed ? \Carbon\Carbon::parse($complaint->date_completed)->format('d/m/Y') : '--/--/---' }}</td>
                    <td class="py-1.5 px-4 text-center border-b border-gray-200">
                        <span class="{{ $status_color }} text-xs font-semibold px-3 py-1 rounded-full w-20 h-6 inline-flex items-center justify-center">
                            {{ $complaint->status }}
                        </span>
                    </td>
                    <td class="py-1.5 px-4 border-b border-gray-200">
                        <div class="flex justify-start items-center">
                            <div class="flex space-x-3 items-center">

                                <div class="relative group">
                                    <a href="{{ route('admin.complaints.show', $complaint->id) }}" class="w-8 h-8 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                            <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z"/>
                                            <circle cx="12" cy="12" r="4" fill="white"/>
                                            <circle cx="12" cy="12" r="2" fill="#1d72f1ff"/>
                                        </svg>
                                    </a>
                                    <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">View</span>
                                </div>

                                {{-- Action Buttons (Only show if not Completed) --}}
                                @if ($complaint->status !== 'Completed')
                                    <div class="relative group">
                                        <button onclick="openStatusModal('inprogressModal', '{{ $complaint->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-yellow-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7 text-yellow-500">
                                                <path d="M6 2h12v2l-4 5 4 5v2H6v-2l4-5-4-5V2zm2 2v1.382l2.618 3.272L8 11.618V13h8v-1.382l-2.618-3.272L16 5.382V4H8z"/>
                                            </svg>
                                        </button>
                                        <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">In progress</span>
                                    </div>

                                    <div class="relative group">
                                        <button onclick="openStatusModal('completedModal', '{{ $complaint->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-green-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-green-600">
                                                <path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/>
                                            </svg>
                                        </button>
                                        <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Completed</span>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="py-6 text-center text-gray-500">No complaints found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    <div class="mt-4">
        {{-- Use the standard links() call. It will work now that the controller is fixed. --}}
        {{ $complaints->links() }}
    </div>

    <div id="inprogressModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-60">
        {{-- Modal Content --}}
        <div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 border-2 border-black relative z-50 text-center">
            
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">ACCEPT COMPLAINT FILE</h2>
            <p class="text-xs text-black leading-relaxed mb-1">
                You are accepting the complaint file.
                This action cannot be undone. <br><br>
                Once confirmed complaint will be moved to "In Progress" status.
            </p>

            <form id="inprogressForm" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="In Progress">
                
                <button type="button" onclick="closeStatusModal('inprogressModal')"
                        class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition gap-4">
                    CANCEL
                </button>
                <button type="submit"
                        class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">
                    CONFIRM
                </button>
            </form>
        </div>
    </div>


    <div id="completedModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-60">

        <div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 border-2 border-black relative z-50 text-center">

            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">COMPLAINT FILE COMPLETION</h2>
            <p class="text-xs text-black leading-relaxed mb-1">
                You have resolved the case.
                <br><br>
                Once confirmed the complaint record will be moved to "Completed" status.
            </p>

            <form id="completedForm" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="Completed">
                
                <button type="button" onclick="closeStatusModal('completedModal')"
                        class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition gap-4">
                    CANCEL
                </button>
                <button type="submit"
                        class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">
                    CONFIRM
                </button>
            </form>
        </div>
    </div>
    
    
    <div id="complaintModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-100001 ">
        {{-- This modal is no longer needed, as clicking 'View' links directly to the show route we created. --}}
    </div>


    <script>
    // ADDED: Open modal
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    // ADDED: Close modal
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    // Function to open Status Modals (In Progress/Completed)
    function openStatusModal(modalId, complaintId) {
        const modal = document.getElementById(modalId);
        const form = document.getElementById(modalId === 'inprogressModal' ? 'inprogressForm' : 'completedForm');
        
        if (form) {
            // The route 'admin.complaints.update' was not defined, so we construct the URL manually.
            form.action = "{{ url('admin/complaints') }}/" + complaintId;
        }

        if(modal) modal.classList.remove('hidden');
    }

    // Function to close Status Modals (reusable)
    function closeStatusModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    </script>


</main>

@endsection