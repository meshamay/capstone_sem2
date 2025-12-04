<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resident Details - {{ $user->first_name }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="//unpkg.com/alpinejs" defer></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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

<body class="bg-gray-100" style="font-family: 'Poppins', sans-serif;">

<nav id="top-navbar" class="fixed top-0 left-0 w-full h-20 font-barlow bg-[#134573CC] text-white shadow-md z-30 flex items-center justify-between px-6">
    <div class="flex items-center gap-4">
        <div class="flex items-center space-x-3">
             <a href="{{ route('admin.users.index') }}" class="cursor-pointer md:hidden text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
             </a>
             <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" alt="Mandaluyong Seal" class="w-12 h-12">
             <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
             <div>
                <h1 class="text-xl font-semibold">Barangay Daang Bakal</h1>
                <p class="text-lg font-semibold">Mandaluyong City</p>
             </div>
        </div>
    </div>
</nav>

<main id="main-content" class="grow flex px-12 py-6 gap-8 text-[#1e2e3d] text-[1.05rem] pt-24 max-w-7xl mx-auto h-screen overflow-hidden">

    <section class="w-1/2 flex flex-col h-full overflow-y-auto pr-4 custom-scrollbar">
      <div class="flex items-center gap-6 mb-4">
        <div class="w-40 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center relative overflow-hidden bg-white">

            <img
                src="{{ $user->photo_path ? asset('storage/' . $user->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->first_name.'+'.$user->last_name) }}"
                alt="Profile Image"
                class="w-full h-full object-cover"
                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=User';"
            >

        </div>
        <div class="text-left">
          <h3 class="text-3xl font-bold text-[#1e2e3d]">{{ $user->first_name }} {{ $user->last_name }}</h3>
          <p class="text-gray-600 text-base font-semibold">{{ $user->resident_id ?? 'N/A' }}</p>

          @php
            $statusColor = match(strtolower($user->status)) {
                'approved' => 'bg-green-100 text-green-800 border-green-200',
                'archived' => 'bg-gray-100 text-gray-800 border-gray-200',
                'reject'   => 'bg-red-100 text-red-800 border-red-200',
                default    => 'bg-orange-100 text-orange-800 border-orange-200', // Pending
            };
          @endphp
          <span class="inline-block mt-2 px-3 py-1 text-xs font-bold border rounded-full {{ $statusColor }}">
            {{ strtoupper($user->status) }}
          </span>
        </div>
      </div>

      <h2 class="text-lg font-bold mb-4 ml-1">Personal Information</h2>

      <div class="space-y-5">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">First Name</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->first_name }}</div>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Last Name</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->last_name }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Middle Name</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->middle_name ?? 'N/A' }}</div>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Suffix</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->suffix ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Age</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->age }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Birthdate</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ \Carbon\Carbon::parse($user->birthdate)->format('m/d/Y') }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Birth Place</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->place_of_birth }}</div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Gender</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->gender }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Civil Status</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->civil_status }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Citizenship</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->citizenship ?? 'Filipino' }}</div>
          </div>
        </div>
      </div>
    </section>

    <div class="w-px bg-[#a2c4d9] h-full"></div>

    <section class="w-1/2 flex flex-col h-full overflow-y-auto pr-4 custom-scrollbar">
      <h2 class="text-xl font-bold mb-4">Contact Information</h2>

      <div class="flex gap-6 mb-6">
        <div class="w-1/2">
            <p class="text-xs font-bold mb-1">ID Front</p>
            <div class="w-full h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center overflow-hidden bg-white">
                <img src="{{ $user->id_front_path ? asset('storage/' . $user->id_front_path) : '' }}" alt="Valid ID Front" class="w-full h-full object-cover">
            </div>
        </div>
        <div class="w-1/2">
            <p class="text-xs font-bold mb-1">ID Back</p>
            <div class="w-full h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center overflow-hidden bg-white">
                <img src="{{ $user->id_back_path ? asset('storage/' . $user->id_back_path) : '' }}" alt="Valid ID Back" class="w-full h-full object-cover">
            </div>
        </div>
      </div>

      <div class="space-y-5">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-0">Contact No.</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->contact_number }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-0">Email Address</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->email }}</div>
          </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-0">Address</label>
            <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">{{ $user->address }}</div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">City/Municipality</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">Mandaluyong</div>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Barangay</label>
                <div class="flex items-center bg-gray-200 text-gray-700 rounded-md h-10 text-sm font-medium px-3">Daang Bakal</div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Location Map:</label>
            <div id="map" class="w-full rounded-lg border border-gray-300 z-0" style="height: 120px;"></div>
        </div>
      </div>

      <div class="mt-auto pt-6 flex justify-end gap-3 pb-6">

        <a href="{{ route('admin.users.index') }}"
             class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-2 rounded-md transition text-sm flex items-center">
             CLOSE
        </a>

        @if($user->status !== 'archived')
            <button onclick="openModal('archiveModal')"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-bold px-6 py-2 rounded-md transition text-sm flex items-center gap-2">
                <i data-lucide="archive" class="w-4 h-4"></i> ARCHIVE
            </button>
        @endif

        @if(strtolower($user->status) === 'pending')
            <button onclick="openModal('approveModal')"
                    class="bg-[#239549] hover:bg-green-600 text-white font-bold px-6 py-2 rounded-md transition text-sm flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i> APPROVE
            </button>
        @endif

        <button onclick="openModal('deleteModal')"
                class="bg-[#F01136] hover:bg-red-700 text-white font-bold px-6 py-2 rounded-md transition text-sm flex items-center gap-2">
            <i data-lucide="trash-2" class="w-4 h-4"></i> DELETE
        </button>

      </div>
    </section>
</main>

<div id="approveModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-[480px] rounded-2xl shadow-xl p-8 border border-gray-200 text-center relative animate-fade-in-up">
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                <i data-lucide="check" class="w-8 h-8 text-green-600"></i>
            </div>
        </div>
        <h2 class="font-bold text-xl mb-2 text-gray-800">Approve User?</h2>
        <p class="text-sm text-gray-500 mb-6">Are you sure you want to approve <strong>{{ $user->first_name }}</strong>? They will gain access to the system.</p>

        <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="flex justify-center gap-4">
                <button type="button" onclick="closeModal('approveModal')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold text-sm transition">Cancel</button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold text-sm transition">Confirm Approve</button>
            </div>
        </form>
    </div>
</div>

<div id="archiveModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-[480px] rounded-2xl shadow-xl p-8 border border-gray-200 text-center relative animate-fade-in-up">
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center">
                <i data-lucide="archive" class="w-8 h-8 text-gray-600"></i>
            </div>
        </div>
        <h2 class="font-bold text-xl mb-2 text-gray-800">Archive User?</h2>
        <p class="text-sm text-gray-500 mb-6">This will deactivate the account of <strong>{{ $user->first_name }}</strong>. Data will be preserved.</p>

        <form action="{{ route('admin.users.archive', $user->id) }}" method="POST">
            @csrf
            @method('DELETE') <div class="flex justify-center gap-4">
                <button type="button" onclick="closeModal('archiveModal')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold text-sm transition">Cancel</button>
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg font-semibold text-sm transition">Archive User</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-[480px] rounded-2xl shadow-xl p-8 border border-gray-200 text-center relative animate-fade-in-up">
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
            </div>
        </div>
        <h2 class="font-bold text-xl mb-2 text-gray-800">Delete Permanently?</h2>
        <p class="text-sm text-gray-500 mb-6">You are about to delete <strong>{{ $user->first_name }}</strong>. This action <span class="text-red-600 font-bold">cannot be undone</span>.</p>

        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-center gap-4">
                <button type="button" onclick="closeModal('deleteModal')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold text-sm transition">Cancel</button>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-semibold text-sm transition">Delete User</button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Modal Logic
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.getElementById('main-content').classList.add('blur-sm');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
        document.getElementById('main-content').classList.remove('blur-sm');
    }

    // Initialize Map
    document.addEventListener('DOMContentLoaded', () => {
        // Use user coordinates or default to Mandaluyong Hall
        const lat = {{ $user->latitude ?? 14.5794 }};
        const lng = {{ $user->longitude ?? 121.0359 }};

        const map = L.map('map').setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        L.marker([lat, lng]).addTo(map);

        // Disable zoom/scroll for display only
        map.dragging.disable();
        map.touchZoom.disable();
        map.doubleClickZoom.disable();
        map.scrollWheelZoom.disable();
    });
</script>

<style>
    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #c1d2e1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #a2c4d9;
    }
</style>

</body>
</html>
