@extends('admin.layouts.app')

@section('content')

<main class="fflex-1 p-11 fixed top-[60px] left-[220px]
    w-[calc(100vw-200px)] h-[calc(100vh-60px)]
    overflow-hidden bg-gray-100" >
    <h1 class="text-3xl font-bold mb-6">COMPLAINTS</h1>

    {{-- CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['total'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">TOTAL COMPLAINTS</p>
        </div>
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['pending'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">PENDING</p>
        </div>
        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $stats['in_progress'] ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">IN PROGRESS</p>
        </div>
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
                    <input type="text" name="search" placeholder="Search..." 
                           value="{{ request('search') }}"
                           class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-3 text-sm focus:outline-none" />
                </div>

                <div class="flex gap-2 w-fit">
                    <select name="complaint_type" class="h-8 px-3 text-sm focus:outline-none w-55" onchange="this.form.submit()">
                        <option value="">COMPLAINT TYPE</option>
                        <option value="Community Issues" @selected(request('complaint_type') == 'Community Issues')>Community Issues</option>
                        <option value="Physical Harrasments" @selected(request('complaint_type') == 'Physical Harrasments')>Physical Harrasments</option>
                        <option value="Neighbor Dispute" @selected(request('complaint_type') == 'Neighbor Dispute')>Neighbor Dispute</option>
                        <option value="Money Problems" @selected(request('complaint_type') == 'Money Problems')>Money Problems</option>
                        <option value="Misbehavior" @selected(request('complaint_type') == 'Misbehavior')>Misbehavior</option>
                        <option value="Others" @selected(request('complaint_type') == 'Others')>Others</option>
                    </select>

                    <select name="status" class="h-8 px-3 text-sm focus:outline-none w-50" onchange="this.form.submit()">
                        <option value="">STATUS</option>
                        <option value="Pending" @selected(request('status') == 'Pending')>Pending</option>
                        <option value="In Progress" @selected(request('status') == 'In Progress')>In Progress</option>
                        <option value="Completed" @selected(request('status') == 'Completed')>Completed</option>
                    </select>
                    <button type="submit" class="bg-[#A2C4D9] hover:bg-blue-100 px-4 py-1 rounded-md text-sm font-semibold">Filter</button>
                </div>
            </div>
        </div>
    </form>

    {{-- TABLE --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden h-[calc(100vh-350px)] overflow-y-auto">
        <table class="table table-zebra w-full text-md">
            <thead style="background-color: #134573; color: white; position: sticky; top: 0; z-index: 50;"> 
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
                            <div class="flex space-x-3 items-center relative z-20 hover:z-[60]"> 

                                <div class="relative group">
                                    {{-- 🚀 FIX: Links to specific modal ID for this row --}}
                                    <button type="button" onclick="openModal('viewModal-{{ $complaint->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                            <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z"/>
                                            <circle cx="12" cy="12" r="4" fill="white"/>
                                            <circle cx="12" cy="12" r="2" fill="#1d72f1ff"/>
                                        </svg>
                                    </button>
                                    <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-30">View</span>
                                </div>

                                {{-- Action Buttons --}}
                                @if ($complaint->status !== 'Completed')
                                    <div class="relative group">
                                        <button onclick="openStatusModal('inprogressModal', '{{ $complaint->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-yellow-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7 text-yellow-500">
                                                <path d="M6 2h12v2l-4 5 4 5v2H6v-2l4-5-4-5V2zm2 2v1.382l2.618 3.272L8 11.618V13h8v-1.382l-2.618-3.272L16 5.382V4H8z"/>
                                            </svg>
                                        </button>
                                        <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-30">In progress</span>
                                    </div>

                                    <div class="relative group">
                                        <button onclick="openStatusModal('completedModal', '{{ $complaint->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-green-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-green-600">
                                                <path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/>
                                            </svg>
                                        </button>
                                        <span class="absolute bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-30">Completed</span>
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
    
    <div class="mt-4">
        {{ $complaints->links() }}
    </div>

    {{-- ======================================================= --}}
    {{--  MODALS FOR STATUS UPDATES (Generic, ID set via JS)     --}}
    {{-- ======================================================= --}}

    <div id="inprogressModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[90]">
        <div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 relative z-[100] text-center">
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">ACCEPT COMPLAINT FILE</h2>
            <p class="text-xs text-black leading-relaxed mb-1">
                You are accepting the complaint file. This action cannot be undone.
            </p>
            <form id="inprogressForm" method="POST" action="">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="In Progress">
                <div class="flex justify-center gap-5">
                    <button type="button" onclick="closeStatusModal('inprogressModal')" class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition gap-4">CANCEL</button>
                    <button type="submit" class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CONFIRM</button>
                </div>
            </form>
        </div>
    </div>

    <div id="completedModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[90]">
        <div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 relative z-[100] text-center">
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">COMPLAINT FILE COMPLETION</h2>
            <p class="text-xs text-black leading-relaxed mb-1">
                You have resolved the case. Once confirmed the complaint record will be moved to "Completed" status.
            </p>
            <form id="completedForm" method="POST" action="">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="Completed">
                <div class="flex justify-center gap-5">
                    <button type="button" onclick="closeStatusModal('completedModal')" class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition gap-4">CANCEL</button>
                    <button type="submit" class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CONFIRM</button>
                </div>
            </form>
        </div>
    </div>
    
    {{-- ========================================================================= --}}
    {{--  🚀 DYNAMIC VIEW MODALS LOOP (This generates a unique modal for EACH row) --}}
    {{-- ========================================================================= --}}
    
    @foreach ($complaints as $c)
        @php $u = $c->user; @endphp
        
        {{-- UNIQUE ID FOR EVERY MODAL --}}
        <div id="viewModal-{{ $c->id }}" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100001]">
            <div class="bg-gray-100 w-[750px] h-[620px] rounded-3xl overflow-hidden flex flex-col">
                
                {{-- Modal Header --}}
                <div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl gap-3">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 object-cover">
                    <h1 class="text-white text-lg font-bold">Barangay Daang Bakal - Transaction {{ $c->transaction_no }}</h1>
                </div>

                {{-- Modal Body --}}
                <div class="px-8 py-5 flex-1 overflow-y-auto text-left">
                    <h2 class="text-xl font-bold mb-6 text-gray-900">COMPLAINT FILE</h2>

                    <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        {{-- USER INFO --}}
                        <div class="col-span-2"><h3 class="font-bold text-blue-800 border-b pb-1 mb-2">Complainant Information</h3></div>

                        <div><label class="font-semibold text-gray-700">Last Name:</label>
                             <input value="{{ $u->last_name ?? 'N/A' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>
                        <div><label class="font-semibold text-gray-700">First Name:</label>
                             <input value="{{ $u->first_name ?? 'N/A' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>
                        <div><label class="font-semibold text-gray-700">Resident ID:</label>
                             <input value="{{ $u->resident_id ?? 'N/A' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>
                        <div><label class="font-semibold text-gray-700">Contact No:</label>
                             <input value="{{ $u->contact_number ?? 'N/A' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>
                        <div><label class="font-semibold text-gray-700">Address:</label>
                             <input value="{{ $u->address ?? 'N/A' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>
                        <div><label class="font-semibold text-gray-700">Gender/Age:</label>
                             <input value="{{ $u->gender ?? '' }} / {{ $u->age ?? '' }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-gray-200"></div>

                        {{-- ATTACHMENTS --}}
                        <div class="col-span-2 mt-2">
                            <label class="font-semibold text-gray-700">Valid ID Attachments</label>
                            <div class="mt-2 grid grid-cols-2 gap-4">
                                <div class="border-2 border-dashed border-gray-500 rounded-xl py-2 flex flex-col items-center text-sm w-full h-32 justify-center">
                                    @if($u && $u->id_front_path)
                                        <img src="{{ asset('storage/' . $u->id_front_path) }}" class="h-full w-auto object-contain cursor-pointer" onclick="window.open(this.src)">
                                    @else <span class="text-red-500">No Front ID</span> @endif
                                </div>
                                <div class="border-2 border-dashed border-gray-500 rounded-xl py-2 flex flex-col items-center text-sm w-full h-32 justify-center">
                                    @if($u && $u->id_back_path)
                                        <img src="{{ asset('storage/' . $u->id_back_path) }}" class="h-full w-auto object-contain cursor-pointer" onclick="window.open(this.src)">
                                    @else <span class="text-red-500">No Back ID</span> @endif
                                </div>
                            </div>
                        </div>

                        {{-- DIVIDER --}}
                        <div class="col-span-2 my-2"><hr class="border-gray-400"></div>

                        {{-- COMPLAINT INFO --}}
                        <div class="col-span-2"><h3 class="font-bold text-blue-800 border-b pb-1 mb-2">Incident Details</h3></div>

                        <div><label class="font-semibold text-gray-700">Incident Date:</label>
                             <input value="{{ $c->incident_date }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        <div><label class="font-semibold text-gray-700">Incident Time:</label>
                             <input value="{{ $c->incident_time }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        <div><label class="font-semibold text-gray-700">Defendant Name:</label>
                             <input value="{{ $c->defendant_name }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        <div><label class="font-semibold text-gray-700">Defendant Address:</label>
                             <input value="{{ $c->defendant_address }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        <div><label class="font-semibold text-gray-700">Urgency:</label>
                             <input value="{{ $c->level_urgency }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        <div><label class="font-semibold text-gray-700">Complaint Type:</label>
                             <input value="{{ $c->complaint_type }}" readonly class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1 bg-white"></div>
                        
                        <div class="col-span-2">
                            <label class="font-semibold text-gray-700">Statement:</label>
                            <textarea readonly class="w-full border border-gray-700 rounded-md px-3 py-2 mt-1 bg-white h-24">{{ $c->complaint_statement }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button onclick="closeModal('viewModal-{{ $c->id }}')" class="bg-[#A2C4D9] mt-4 hover:bg-gray-400 text-gray-900 px-5 py-1.5 rounded-xl text-[12px] font-bold">
                            CLOSE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    <script>
    // GENERIC MODAL FUNCTIONS
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    // STATUS MODAL FUNCTIONS
    function openStatusModal(modalId, complaintId) {
        const modal = document.getElementById(modalId);
        const form = document.getElementById(modalId === 'inprogressModal' ? 'inprogressForm' : 'completedForm');
        
        if (form) {
            // Construct the URL manually to ensure it works regardless of route naming issues.
            form.action = "{{ url('admin/complaints') }}/" + complaintId;
        }

        if(modal) modal.classList.remove('hidden');
    }

    function closeStatusModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    </script>

</main>

@endsection