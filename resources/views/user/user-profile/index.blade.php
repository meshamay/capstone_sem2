<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Layout</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="//unpkg.com/alpinejs" defer></script>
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
            <label for="sidebar-toggle" class="cursor-pointer md:hidden">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </label>

            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" alt="Mandaluyong Seal" class="w-12 h-12">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">

            <div>
              <h1 class="text-xl font-semibold">Barangay Daang Bakal</h1>
              <p class="text-lg font-semibold">Mandaluyong City</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-6">

        <div class="flex items-center space-x-5">
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="relative p-2 rounded-full hover:bg-gray-100/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>
                
                <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-3 w-80 bg-white shadow-lg rounded-xl border border-gray-100 overflow-hidden z-50 text-gray-800" style="display: none;">
                    <div class="p-4 border-b"><h3 class="text-lg font-semibold">Notifications</h3></div>
                    <div class="p-4 text-sm text-gray-500">No new notifications</div>
                </div>
            </div>
        </div>

        <div class="flex items-center pl-6 border-l border-blue-300/30 h-8">
            <div class="text-right mr-3 hidden sm:block">
                <p class="text-md font-bold text-white leading-none">{{ $user->first_name }} {{ $user->last_name }}</p>
                <p class="text-xs text-blue-200 font-medium mt-1">Resident</p>
            </div>

            <div class="h-10 w-10 rounded-full bg-white/10 border border-white/40 flex items-center justify-center overflow-hidden">
                @if($user->photo_path)
                    <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <img src="https://via.placeholder.com/150" alt="Default" class="w-full h-full object-cover">
                @endif
            </div>
        </div>
    </div>
</nav>

<br>

<main class="grow flex px-12 py-6 gap-8 text-[#1e2e3d] text-[1.05rem] pt-20 max-w-7xl mx-auto">

    <section class="w-1/2 flex flex-col">
      <div class="flex items-center gap-6 mb-4">
        <div class="w-40 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center relative overflow-hidden bg-white">
            @if($user->photo_path)
                <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Profile Picture" class="w-full h-full object-cover">
            @else
                <span class="text-gray-400 font-bold">NO IMG</span>
            @endif
        </div>
        <div class="text-left">
          <h3 class="text-3xl font-bold text-[#1e2e3d]">{{ $user->first_name }} {{ $user->last_name }}</h3>
          <p class="text-gray-600 text-base font-semibold">{{ $user->resident_id }}</p>
        </div>
      </div>

      <h2 class="text-lg font-bold mb-4 ml-1">Personal Information</h2>

      <div class="space-y-5">
        <div class="grid grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Last Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->last_name }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">First Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->first_name }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Middle Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->middle_name }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Suffix</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->suffix }}</div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Age</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->age }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Date of Birth</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->birthdate }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Place of Birth</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->place_of_birth }}</div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Gender</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->gender }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Civil Status</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->civil_status }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Citizenship</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->citizenship }}</div>
          </div>
        </div>
      </div>
    </section>

    <div class="w-px bg-[#a2c4d9]"></div>

    <section class="w-1/2 flex flex-col">
      <h2 class="text-xl font-bold mb-4">Contact Information</h2>

      <div class="flex gap-6 mb-6">
        <div class="w-60 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center overflow-hidden bg-white relative">
            <span class="absolute top-1 left-2 text-[10px] font-bold text-gray-400 bg-white/80 px-1 rounded z-10">ID FRONT</span>
            @if($user->id_front_path)
                <img src="{{ asset('storage/' . $user->id_front_path) }}" alt="Valid ID Front" class="w-full h-full object-cover">
            @else
                <span class="text-gray-400 text-xs">No Image</span>
            @endif
        </div>
        
        <div class="w-60 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center overflow-hidden bg-white relative">
            <span class="absolute top-1 left-2 text-[10px] font-bold text-gray-400 bg-white/80 px-1 rounded z-10">ID BACK</span>
            @if($user->id_back_path)
                <img src="{{ asset('storage/' . $user->id_back_path) }}" alt="Valid ID Back" class="w-full h-full object-cover">
            @else
                <span class="text-gray-400 text-xs">No Image</span>
            @endif
        </div>
      </div>

      <div class="space-y-5">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Contact No.</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->contact_number }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Email Address</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->email }}</div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">House/Unit No., Street</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">{{ $user->address }}</div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Barangay</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Daang Bakal</div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
           <div>
            <label class="block text-sm font-semibold mb-1">City/Municipality</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Mandaluyong</div>
          </div>
        </div>
        
        <br>

        <div class="flex justify-end mt-40">
            <a href="{{ route('home') }}">
                <button class="bg-[#A2C4D9] hover:bg-[#94B8CC] text-xs text-black font-extrabold px-6 py-1.5 rounded-md transition-all duration-200 shadow-sm">
                    BACK
                </button>
            </a>
        </div>
      </div>

    </section>
</main>

<script>
    lucide.createIcons();
</script>

</body>
</html>