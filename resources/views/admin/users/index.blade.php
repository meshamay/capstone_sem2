@extends('admin.layouts.app')

@section('content')

<main class="flex-1 p-11 fixed top-[60px] left-[250px] w-[calc(100vw-250px)] h-[calc(100vh-60px)] overflow-hidden bg-gray-100">
    <h1 class="text-3xl font-bold mb-6">USERS</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-7">

        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $totalResidents ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">REGISTERED RESIDENTS</p>
        </div>

        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $maleCount ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">MALE</p>
        </div>

        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $femaleCount ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">FEMALE</p>
        </div>

        <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
            <p class="text-3xl font-bold text-black">{{ $archivedCount ?? 0 }}</p>
            <p class="text-medium font-semibold text-black mt-1">ARCHIVED ACCOUNTS</p>
        </div>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" class="flex justify-between items-center mb-6">

        <div class="flex items-center space-x-4">

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#00000080]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-3 text-sm focus:outline-none" />
                <button type="submit" class="hidden"></button>
            </div>

            <div class="flex gap-2 w-fit">

                <select name="gender" onchange="this.form.submit()" class="h-8 px-3 text-sm focus:outline-none w-full border border-gray-300 rounded-lg">
                    <option value="">GENDER</option> <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Non Binary" {{ request('gender') == 'Non Binary' ? 'selected' : '' }}>Non Binary</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="h-8 px-3 text-sm focus:outline-none w-full border border-gray-300 rounded-lg">
                    <option value="">STATUS</option> <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Reject" {{ request('status') == 'Reject' ? 'selected' : '' }}>Reject</option>
                    <option value="Archived" {{ request('status') == 'Archived' ? 'selected' : '' }}>Archived</option>
                </select>

            </div>
        </div>

        @if(request('search') || request('gender') || request('status'))
            <a href="{{ route('admin.users.index') }}" class="text-sm text-red-600 hover:underline">Clear Filters</a>
        @endif

    </form>

    <div class="bg-white shadow-md rounded-lg overflow-hidden h-[50vh] overflow-y-auto">
        <table class="table table-zebra w-full text-md">

            <thead style="background-color: #134573; color: white; position: sticky; top: 0; z-index: 10;">
                <tr class="text-sm whitespace-nowrap">
                    <th class="py-2 px-5 border-b border-gray-200">RESIDENT ID NO.</th>
                    <th class="py-2 px-5 border-b border-gray-200">LAST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">FIRST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">GENDER</th>
                    <th class="py-2 px-5 border-b border-gray-200">DATE REGISTERED</th>
                    <th class="py-2 px-5 border-b border-gray-200">STATUS</th>
                    <th class="py-2 px-5 border-b border-gray-200">ACTION</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr class="text-sm whitespace-nowrap hover:bg-gray-50">

                    <td class="py-2 px-5 text-center border-b border-gray-200">
                        {{ $user->resident_id ?? 'N/A' }}
                    </td>

                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $user->last_name }}</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $user->first_name }}</td>

                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $user->gender }}</td>

                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $user->created_at->format('m/d/Y') }}</td>

                    <td class="py-2 px-5 text-center border-b border-gray-200">
                        @php
                            $status = strtolower($user->status ?? 'pending');
                            $colorClass = match($status) {
                                'approved', 'accepted' => 'bg-green-200 text-green-800',
                                'reject'   => 'bg-red-200 text-red-800',
                                'archived' => 'bg-gray-200 text-gray-800',
                                default    => 'bg-orange-200 text-orange-800', // Pending
                            };
                        @endphp
                        <span class="{{ $colorClass }} text-xs font-semibold px-3 py-1 rounded-full w-20 h-6 inline-flex items-center justify-center capitalize">
                            {{ $status }}
                        </span>
                    </td>

                    <td class="py-2 px-5 border-b border-gray-200">
                        {{-- 🚀 FIX 1: Set parent container z-index high enough --}}
                        <div class="flex justify-start items-center gap-1.5 ml-4 relative z-30"> 

                            {{-- View Button --}}
                            <div class="relative group">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="w-7 h-7 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                        <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z"/>
                                        <circle cx="12" cy="12" r="4" fill="white"/>
                                        <circle cx="12" cy="12" r="2" fill="#1d72f1ff"/>
                                    </svg>
                                </a>
                                {{-- 🚀 FIX 2: Set tooltip z-index even higher --}}
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 z-50">View</span>
                            </div>

                            {{-- Archive Button --}}
                            <div class="relative group">
                                <button onclick="setModalAction('{{ route('admin.users.archive', $user->id) }}', 'archiveModal')"
                                        class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-200 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-gray-700">
                                        <path d="M3 6h18v4H3V6zm2 6h14v8H5v-8zm7 1l-3 3h6l-3-3z"/>
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 z-50">Archive</span>
                            </div>

                            {{-- Approve Button --}}
                            <div class="relative group">
                                <button onclick="setModalAction('{{ route('admin.users.accept', $user->id) }}', 'approvedModal')"
                                        class="w-7 h-7 flex items-center justify-center rounded hover:bg-green-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-green-600">
                                        <path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/>
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 z-50">Approve</span>
                            </div>

                            {{-- Reject Button --}}
                            <div class="relative group">
                                <button onclick="setModalAction('{{ route('admin.users.destroy', $user->id) }}', 'rejectModal')"
                                        class="w-7 h-7 flex items-center justify-center rounded hover:bg-red-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-red-600">
                                        <path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L12 13.4l-6.3 6.3-1.4-1.4L10.6 12 4.3 5.7l1.4-1.4L12 10.6l6.3-6.3z"/>
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 z-50">Reject</span>
                            </div>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-10 text-gray-500 font-semibold">
                        No users found.
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="flex justify-end mt-4">
        {{ $users->withQueryString()->links() }}
    </div>

    {{-- MODALS (Keep Z-index high for modal and backdrop) --}}

    <div id="archiveModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100]">
        <div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 border-2 border-black relative z-[101] text-center">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 rounded-full border-4 border-gray-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M9 6v12m6-12v12M5 6l1 14h12l1-14" />
                    </svg>
                </div>
            </div>
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">CONFIRM ARCHIVE?</h2>
            <p class="text-xs text-black leading-relaxed mb-5">
                Archiving will deactivate the user temporarily.
            </p>
            <form method="POST" action="">
                @csrf
                @method('PUT') <div class="flex justify-center gap-5">
                    <button type="button" onclick="closeModal('archiveModal')" class="mt-4 bg-[#A2C4D9] hover:bg-[#94B8CC] px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
                    <button type="submit" class="mt-4 bg-gray-500 hover:bg-gray-600 px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">ARCHIVE</button>
                </div>
            </form>
        </div>
    </div>

    <div id="approvedModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100]">
        <div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 border-2 border-black relative z-[101] text-center">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">Approve Resident Registration</h2>
            <p class="text-xs text-black leading-relaxed mb-1">
                Are you sure you want to approve this resident?
            </p>
            <form method="POST" action="">
                @csrf
                @method('PUT') <div class="flex justify-center gap-4">
                    <button type="button" onclick="closeModal('approvedModal')" class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
                    <button type="submit" class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CONFIRM</button>
                </div>
            </form>
        </div>
    </div>

    <div id="rejectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100]">
        <div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 border-2 border-black relative z-[101] text-center">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 rounded-full border-4 border-red-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
            </div>
            <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">REJECT REGISTRATION</h2>
            <p class="text-xs text-black leading-relaxed mb-5">
                Are you sure you want to reject this user? This action cannot be undone.
            </p>
            <form method="POST" action="">
                @csrf
                @method('DELETE') <div class="flex justify-center gap-5">
                    <button type="button" onclick="closeModal('rejectModal')" class="mt-4 bg-[#A2C4D9] hover:bg-[#94B8CC] px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
                    <button type="submit" class="mt-4 bg-[#F01136E5] hover:bg-red-400 px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">REJECT</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sets the action URL for the modal form dynamically based on the user ID
        function setModalAction(actionUrl, modalId) {
            const modal = document.getElementById(modalId);
            const form = modal.querySelector('form');
            if (form) {
                form.action = actionUrl;
            }
            modal.classList.remove('hidden');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
        }
    </script>

</main>

@endsection