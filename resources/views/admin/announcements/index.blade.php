@extends('admin.layouts.app')


@section('content')


<main class="fflex-1 p-11 fixed top-[60px] left-[220px] 
    w-[calc(100vw-200px)] h-[calc(100vh-60px)] 
    overflow-hidden bg-gray-100" > 
  <h1 class="text-3xl font-bold mb-6">ANNOUNCEMENTS</h1>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
        <p class="text-3xl font-bold text-[#000000]">{{ $totalAnnouncements }}</p>
        <p class="text-medium font-semibold text-[#000000] mt-1">TOTAL ANNOUNCEMENTS</p>
      </div>


      <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
        <p class="text-3xl font-bold text-[#000000]">{{ $ongoingCount }}</p>
        <p class="text-medium font-semibold text-[#000000] mt-1">ONGOING</p>
      </div>


      <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
        <p class="text-3xl font-bold text-[#000000]">{{ $endedCount }}</p>
        <p class="text-medium font-semibold text-[#000000] mt-1">ENDED</p>
      </div>
    </div>


    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-4">
        <div class="relative inline-block">
          <button onclick="document.getElementById('hiddenDatePicker').showPicker()"class="flex items-center h-8 px-3 text-sm bg-white cursor-pointer"
          >CALENDAR
          </button>
         
          <input type="date" id="hiddenDatePicker" class="absolute opacity-0 pointer-events-none w-0 h-0"onchange="console.log('Date selected:', this.value)" />
    </div>
        <select class="h-8 px-3 text-sm focus:outline-none">
          <option>STATUS</option>
          <option>Ongoing</option>
          <option>Ended</option>
        </select>
      </div>


        <button onclick="openModal('addAnnouncementModal')" class="flex items-center space-x-2 bg-[#A2C4D9C7] font-semibold px-2 py-1 rounded-lg shadow-sm hover:bg-[#C1D2E1] transition">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
        </svg>
            <span>ADD ANNOUNCEMENT</span>
        </button>
    </div>


    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="table table-zebra w-full">
            <thead class="bg-[#134573] text-white">
                <tr class="text-sm whitespace-nowrap">
                    <th class="py-2 px-5 border-b border-gray-200">TITLE</th>
                    <th class="py-2 px-5 border-b border-gray-200">START DATE</th>
                    <th class="py-2 px-5 border-b border-gray-200">END DATE</th>
                    <th class="py-2 px-5 border-b border-gray-200">STATUS</th>
                    <th class="py-2 px-5 border-b border-gray-200 text-center">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                <tr class="text-sm whitespace-nowrap">
                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $announcement->title }}</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $announcement->start_date->format('d/m/Y') }}</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">{{ $announcement->end_date ? $announcement->end_date->format('d/m/Y') : 'N/A' }}</td>
                    <td class="py-2 px-5 text-center border-b border-gray-200">
                        <span class="bg-{{ $announcement->status === 'ongoing' ? 'green' : 'red' }}-200 text-{{ $announcement->status === 'ongoing' ? 'green' : 'red' }}-800 text-xs font-semibold px-3 py-1 rounded-full w-20 h-6 inline-flex items-center justify-center">{{ ucfirst($announcement->status) }}</span>
                    </td>
                    <td class="py-2 px-5 border-b border-gray-200">
                        <div class="flex justify-center items-center gap-2">
                            <div class="relative group">
                                <button onclick="openViewModal(this)" 
                                    data-title="{{ $announcement->title }}"
                                    data-content="{{ $announcement->content }}"
                                    data-start="{{ $announcement->start_date->format('d/m/Y') }}"
                                    data-end="{{ $announcement->end_date ? $announcement->end_date->format('d/m/Y') : 'N/A' }}"
                                    class="w-7 h-7 flex items-center justify-center rounded hover:bg-blue-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                        <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z" />
                                        <circle cx="12" cy="12" r="4" fill="white" />
                                        <circle cx="12" cy="12" r="2" fill="#1d72f1ff" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">View</span>
                            </div>
                            <div class="relative group">
                                <button onclick="openEditModal(this)" 
                                    data-id="{{ $announcement->id }}"
                                    data-title="{{ $announcement->title }}"
                                    data-content="{{ $announcement->content }}"
                                    data-start="{{ $announcement->start_date->format('Y-m-d') }}"
                                    data-end="{{ $announcement->end_date ? $announcement->end_date->format('Y-m-d') : '' }}"
                                    class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-200 transition text-gray-500 hover:text-gray-800">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">Edit</span>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 px-5 text-center border-b border-gray-200">No announcements found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>


<!-- ADD ANNOUNCEMENT MODAL -->
<div id="addAnnouncementModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form action="{{ route('admin.announcements.store') }}" method="POST" novalidate>
                @csrf
                <div class="grid gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Title:</label>
                        <input type="text" name="title" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Description:</label>
                        <textarea name="content" class="h-28 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white resize-none" required></textarea>
                    </div>
                    <div>
                       <label class="mb-1 block text-sm font-medium text-black">Start Date:</label>
                       <input type="date" name="start_date" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-black invalid:text-gray-500 focus:outline-none focus:ring-0" required>
                    </div>
                     <div>
                       <label class="mb-1 block text-sm font-medium text-black">End Date:</label>
                       <input type="date" name="end_date" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-black invalid:text-gray-500 focus:outline-none focus:ring-0">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('addAnnouncementModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">CANCEL</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">ADD</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- VIEW ANNOUNCEMENT MODAL -->
<div id="viewAnnouncementModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form action="" method="POST" novalidate>
                @csrf
                <div class="grid gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Title:</label>
                        <input type="text" id="viewTitle" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Description:</label>
                        <textarea id="viewContent" readonly class="h-28 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500 resize-none"
                        ></textarea>
                    </div>
                    <div>
                       <label class="mb-1 block text-sm font-medium text-black">Start Date:</label>
                       <input type="text" id="viewStartDate" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                     <div>
                       <label class="mb-1 block text-sm font-medium text-black">End Date:</label>
                       <input type="text" id="viewEndDate" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('viewAnnouncementModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">CLOSE</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- EDIT ANNOUNCEMENT MODAL  -->
<div id="editAnnouncementModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form id="editAnnouncementForm" action="" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="grid gap-5 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Title:</label>
                        <input type="text" name="title" id="editTitle" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Description:</label>
                        <textarea name="content" id="editContent" class="h-28 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small resize-none"
                        ></textarea>
                    </div>
                    <div>
                       <label class="mb-1 block text-sm font-medium text-black">Start Date:</label>
                       <div class="relative">
                           <input type="date" name="start_date" id="editStartDate" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small appearance-none">
                           <button type="button" onclick="document.getElementById('editStartDate').showPicker()" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500">
                           </button>
                       </div>
                    </div>
                    <div>
                       <label class="mb-1 block text-sm font-medium text-black">End Date:</label>
                       <div class="relative">
                           <input type="date" name="end_date" id="editEndDate" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-black font-small appearance-none">
                           <button type="button" onclick="document.getElementById('editEndDate').showPicker()" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500">
                           </button>
                       </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('editAnnouncementModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">CANCEL</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">SAVE CHANGES</button>
                </div>
            </form>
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

    function openEditModal(button) {
        const id = button.dataset.id;
        const title = button.dataset.title;
        const content = button.dataset.content;
        const start = button.dataset.start;
        const end = button.dataset.end;

        // Update Form Action URL
        const form = document.getElementById('editAnnouncementForm');
        form.action = "{{ route('admin.announcements.index') }}/" + id;

        // Populate Fields
        document.getElementById('editTitle').value = title;
        document.getElementById('editContent').value = content;
        document.getElementById('editStartDate').value = start;
        document.getElementById('editEndDate').value = end;

        openModal('editAnnouncementModal');
    }

    function openViewModal(button) {
        document.getElementById('viewTitle').value = button.dataset.title;
        document.getElementById('viewContent').value = button.dataset.content;
        document.getElementById('viewStartDate').value = button.dataset.start;
        document.getElementById('viewEndDate').value = button.dataset.end;

        openModal('viewAnnouncementModal');
    }
</script>


@endsection
