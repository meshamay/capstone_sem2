@extends('superadmin.layouts.app')


@section('content')


<main class="fflex-1 p-11 fixed top-[60px] left-[220px] 
    w-[calc(100vw-200px)] h-[calc(100vh-60px)] 
    overflow-hidden bg-gray-100" > 
  <h1 class="text-3xl font-bold mb-6">STAFFS</h1>


    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" placeholder="Search..." class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-3 text-sm focus:outline-none" />
            </div>


            <select class="h-8 px-3 text-sm focus:outline-none">
                <option>STATUS</option>
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>


        <button onclick="openModal('addStaffModal')" class="flex items-center space-x-2 bg-[#A2C4D9C7] font-semibold px-2 py-1 rounded-lg shadow-sm hover:bg-[#C1D2E1] transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <span>ADD STAFF</span>
        </button>
    </div>


    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="table table-zebra w-full">
            <thead class="bg-[#134573] text-white">
                <tr class="text-sm whitespace-nowrap">
                    <th class="py-2 px-5 border-b border-gray-200">STAFF ID NO.</th>
                    <th class="py-2 px-5 border-b border-gray-200">LAST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">FIRST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">ROLE</th>
                    <th class="py-2 px-5 border-b border-gray-200">DATE REGISTERED</th>
                    <th class="py-2 px-5 border-b border-gray-200">STATUS</th>
                    <th class="py-2 px-5 border-b border-gray-200 text-center">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <!-- Row 1 -->
                <tr class="text-sm whitespace-nowrap">
                    <td class="py-2 px-5 text-center border-b border-gray-200">SADM-01</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Bassig</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Richard</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Super Admin</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">20/11/2025</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">
                        <span class="bg-green-200 text-green-800 text-xs font-semibold px-3 py-1 rounded-full w-20 h-6 inline-flex items-center justify-center">Active</span>
                    </td>
                    <td class="py-2 px-5 border-b border-gray-200">
                        <div class="flex justify-center items-center gap-2">
                            <div class="relative group">
                                <button onclick="openModal('viewStaffModal')" class="w-7 h-7 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                        <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z" />
                                        <circle cx="12" cy="12" r="4" fill="white" />
                                        <circle cx="12" cy="12" r="2" fill="#1d72f1ff" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">View</span>
                            </div>
                            <div class="relative group">
                                <button onclick="openModal('editStaffModal')" class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-200 transition text-gray-500 hover:text-gray-800">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">Edit</span>
                            </div>
                            <div class="relative group">
                                <button onclick="openModal('deleteModal')" class="w-7 h-7 flex items-center justify-center rounded hover:bg-red-100 transition text-red-500 hover:text-red-800">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">Delete</span>
                            </div>
                        </div>
                    </td>
                </tr>
                <!-- Row 2 -->
                <tr class="text-sm whitespace-nowrap">
                    <td class="py-2 px-5 text-center border-b border-gray-200">ADM-01</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Blarama</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Maynilyn</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">Admin</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">20/11/2025</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">
                        <span class="bg-red-200 text-red-800 text-xs font-semibold px-3 py-1 rounded-full w-20 h-6 inline-flex items-center justify-center">Inactive</span>
                    </td>
                    <td class="py-2 px-5 border-b border-gray-200">
                        <div class="flex justify-center items-center gap-2">
                            <div class="relative group">
                                <button onclick="" class="w-7 h-7 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                        <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z" />
                                        <circle cx="12" cy="12" r="4" fill="white" />
                                        <circle cx="12" cy="12" r="2" fill="#1d72f1ff" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">View</span>
                            </div>
                            <div class="relative group">
                                <button onclick="" class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-200 transition text-gray-500 hover:text-gray-800">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">Edit</span>
                            </div>
                            <div class="relative group">
                                <button onclick="" class="w-7 h-7 flex items-center justify-center rounded hover:bg-red-100 transition text-red-500 hover:text-red-800">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">Delete</span>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>


</main>


<!-- ADD STAFF MODAL -->
<div id="addStaffModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form action="" method="POST" novalidate>
                @csrf
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                        <input type="text" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                        <input type="text" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">User Name:</label>
                        <input type="text" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                    <div></div>
                </div>
                <div class="grid grid-cols-2 gap-5 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Password:</label>
                        <input type="password" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Confirm Password:</label>
                        <input type="password" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('addStaffModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">CANCEL</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">ADD</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- VIEW STAFF MODAL -->
<div id="viewStaffModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <div class="grid grid-cols-2 gap-5 mb-4">
                <div>
                    <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                    <input type="text" value="Bassig" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                    <input type="text" value="Richard" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-5 mb-4">
                <div>
                    <label class="block text-sm font-medium text-black mb-1">User Name:</label>
                    <input type="text" value="richiebassig" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-black mb-1">Password:</label>
                    <input type="password" value="kaprichie123" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-5 mb-8">
                <div>
                    <label class="block text-sm font-medium text-black mb-1">Date Created:</label>
                    <input type="text" value="20/11/2025" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                </div>
                <div></div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('viewStaffModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm">CLOSE</button>
            </div>
        </div>
    </div>
</div>


<!-- EDIT STAFF MODAL -->
<div id="editStaffModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form action="" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                        <input type="text" value="Bassig" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                        <input type="text" value="Richard" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">User Name:</label>
                        <input type="text" value="richiebassig" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Password:</label>
                        <input type="password" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Confirm Password:</label>
                        <input type="password" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Date Created:</label>
                        <input type="text" value="20/11/2025" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                    <div></div>
                </div>


                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('editStaffModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">CANCEL</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- DELETE STAFF MODAL -->
<div id="deleteModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 text-center">
        <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">Are you sure you want to delete <br> this Staff?</h2>
        <br>
        <p class="text-sm text-black leading-relaxed mb-5">This action cannot be undone.</p>


        <div class="flex justify-center gap-5">
            <button onclick="closeModal('deleteModal')" class="mt-4 bg-[#A2C4D9CC] px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
            <button onclick="confirmDelete()" class="mt-4 bg-[#F01136E6] px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">DELETE</button>
        </div>
    </div>
</div>


<script>
    function openModal(modalId) {
        document.getElementById(modalId)?.classList.remove('hidden');
        document.getElementById('main-content')?.classList.add('blur-sm');
    }


    function closeModal(modalId) {
        document.getElementById(modalId)?.classList.add('hidden');
        document.getElementById('main-content')?.classList.remove('blur-sm');
    }


    function confirmDelete() {
        closeModal('deleteModal');
    }
</script>


@endsection

