<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Layout</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#fefbf7] min-h-screen overflow-hidden flex flex-col">

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Homepage </title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5efe7] font-sans min-h-screen flex flex-col overflow-hidden">

  <header class="bg-[#134573CC] text-white flex justify-between items-center px-6 py-3 flex-none">
    <div class="flex items-center space-x-3">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Mandaluyong_seal.svg/1024px-Mandaluyong_seal.svg.png" alt="Logo1" class="w-10 h-10">
       <div class="w-10 h-10 rounded-full overflow-hidden">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&s" 
           alt="Logo2" 
           class="w-full h-full object-cover">
    </div>

      <div>
        <h1 class="text-lg font-bold leading-tight">Barangay Daang Bakal</h1>
        <p class="text-sm text-gray-200">Mandaluyong City</p>
      </div>
    </div>

    <div class="flex items-center space-x-5">
      <button class="relative hover:text-gray-200 transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2" stroke="currentColor" class="w-6 h-6">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M14.857 17.657A4.001 4.001 0 0112 19a4.001 4.001 0 01-2.857-1.343M5 8a7 7 0 1114 0c0 3.387 1.095 5.387 1.905 6.495A1 1 0 0120 16H4a1 1 0 01-.905-1.505C4.905 13.387 6 11.387 6 8z" />
        </svg>
        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
      </button>

      <div class="bg-white text-[#2e5478] p-2 rounded-full hover:bg-gray-100 transition cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 9A3.75 3.75 0 1112 5.25 3.75 3.75 0 0115.75 9zM4.5 19.5a8.25 8.25 0 1115 0v.75H4.5v-.75z" />
        </svg>
      </div>
    </div>
  </header>

  <main class="flex-grow flex px-12 py-6 gap-8 text-[#1e2e3d] text-[1.05rem]">

    <section class="w-1/2 flex flex-col">
      <div class="flex items-center gap-6 mb-4">
        <div class="w-40 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center relative">
          <i data-lucide="camera" class="w-10 h-10 text-[#a2c4d9]"></i>
        </div>
        <div class="text-left">
          <h3 class="text-3xl font-bold text-[#1e2e3d]">Juan Dela Cruz</h3>
          <p class="text-gray-600 text-base font-semibold">RS-001</p>
        </div>
      </div>

      <h2 class="text-lg font-bold mb-4 ml-1">Personal Information</h2>

      <div class="space-y-5">
        <div class="grid grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Last Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Cruz</div>
          </div>
          <div>
 
            <label class="block text-sm font-medium mb-1">First Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3"> Juan</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Middle Name</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Dela</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Suffix</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3"></div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Age</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">26</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Date of Birth</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">03/23/2003</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Place of Birth</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">San Juan City</div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Gender</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3"> Male</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Civil Status</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Single </div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Citizenship</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Filipino </div>
          </div>
        </div>
      </div>
    </section>

    <div class="w-px bg-[#a2c4d9]"></div>

    <section class="w-1/2 flex flex-col">
      <h2 class="text-xl font-bold mb-4">Contact Information</h2>

      <div class="flex gap-6 mb-6">
        <div class="w-60 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center">
          <i data-lucide="camera" class="w-10 h-10 text-[#a2c4d9]"></i>
        </div>
        <div class="w-60 h-36 border-4 border-[#a2c4d9] rounded-xl flex items-center justify-center">
          <i data-lucide="camera" class="w-10 h-10 text-[#a2c4d9]"></i>
        </div>
      </div>

      <div class="space-y-5">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Contact No.</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">09284163795</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Email Address</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">juandelacruz@gmail.com</div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">House/Unit No.,Street</label>
           <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3"> 45-B Sen.Neptali St.</div>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Barangay</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Daang Bakal </div>
          </div>
        </div>

         <div class="grid grid-cols-2 gap-4">
       <div>
            <label class="block text-sm font-medium mb-1">City/Municipality</label>
            <div class="flex items-center bg-gray-200 text-gray-500 rounded-md h-10 text-sm font-medium px-3">Mandaluyong </div>
          </div>
        </div>

          <div id="backButton" class="flex justify-end mt-6">
      <button class="bg-[#A2C4D9] hover:bg-[#94B8CC] text-m text-black font-bold px-6 py-1 rounded-2xl transition-all duration-200 shadow-sm">
        BACK
      </button>
    </div>
      </div> 

    </section>
  </main>

  <script>
    lucide.createIcons();


    document.addEventListener('DOMContentLoaded', () => {
  const backButton = document.getElementById('backButton');
  if (backButton) {
    backButton.addEventListener('click', () => {
      window.location.href = 'user-homepage'; 
    });
  }
});

  </script>

</body>

</html>
