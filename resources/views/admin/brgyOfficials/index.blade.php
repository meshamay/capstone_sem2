@extends('admin.layouts.app')


@section('content')


<main class="fflex-1 p-11 fixed top-[60px] left-[220px]
    w-[calc(100vw-200px)] h-[calc(100vh-60px)]
    overflow-hidden bg-gray-100">
    <h1 class="text-3xl font-bold mb-6">BARANGAY OFFICIALS</h1>

    @if(session('success'))
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-2 text-sm">
            <ul class="list-disc ml-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex justify-end items-center mb-6">
        <button onclick="openModal('addOfficialModal')" class="flex items-center space-x-2 bg-[#A2C4D9C7] font-semibold px-3 py-2 rounded-lg shadow-sm hover:bg-[#C1D2E1] transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <span>ADD OFFICIAL</span>
        </button>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="table table-zebra w-full">
            <thead class="bg-[#134573] text-white">
                <tr class="text-sm whitespace-nowrap">
                    <th class="py-2 px-5 border-b border-gray-200">LAST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">FIRST NAME</th>
                    <th class="py-2 px-5 border-b border-gray-200">MIDDLE INITIAL</th>
                    <th class="py-2 px-5 border-b border-gray-200">POSITION</th>
                    <th class="py-2 px-5 border-b border-gray-200 text-center">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($officials as $official)
                    @php
                        $photoUrl = $official->photo_path ? asset('storage/'.$official->photo_path) : null;
                    @endphp
                    <tr class="text-sm whitespace-nowrap">
                        <td class="py-2 px-5 text-center border-b border-gray-200">{{ $official->last_name }}</td>
                        <td class="py-2 px-5 text-center border-b border-gray-200">{{ $official->first_name }}</td>
                        <td class="py-2 px-5 text-center border-b border-gray-200">{{ $official->middle_initial }}</td>
                        <td class="py-2 px-5 text-center border-b border-gray-200">{{ $official->position }}</td>
                        <td class="py-2 px-5 text-center border-b border-gray-200">
                            <div class="flex justify-center items-center gap-2">
                                <button onclick="openViewOfficial(@js(['last_name' => $official->last_name, 'first_name' => $official->first_name, 'middle_initial' => $official->middle_initial, 'position' => $official->position, 'photo' => $photoUrl]))" class="w-7 h-7 flex items-center justify-center rounded hover:bg-blue-100 transition" aria-label="View">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
                                        <path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z" />
                                        <circle cx="12" cy="12" r="4" fill="white" />
                                        <circle cx="12" cy="12" r="2" fill="#1d72f1ff" />
                                    </svg>
                                </button>
                                <button onclick="openEditOfficial(@js(['id' => $official->id, 'last_name' => $official->last_name, 'first_name' => $official->first_name, 'middle_initial' => $official->middle_initial, 'position' => $official->position, 'photo' => $photoUrl]))" class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-200 transition text-gray-600" aria-label="Edit">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button type="button" onclick="openDeleteOfficial({{ $official->id }}, '{{ $official->first_name }} {{ $official->last_name }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-red-100 transition text-red-600 cursor-pointer" aria-label="Delete">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 px-5 text-center text-gray-500">No officials yet. Add one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>


<!-- ADD OFFICIAL MODAL -->
<div id="addOfficialModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form action="{{ route('admin.brgyOfficials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex gap-8 mb-6">
                    <div class="w-[250px] flex flex-col items-center pt-2">
                        <div class="relative flex h-[215px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200 transition hover:bg-gray-300">
                            <img id="addPhotoPreview" src="https://via.placeholder.com/400x400.png?text=Add+Photo" alt="Staff Photo" class="absolute inset-0 w-full h-full object-cover">
                            <div id="addCameraIconPlaceholder" class="flex items-center justify-center w-full h-full hidden">
                                <svg class="mx-auto h-10 w-10 text-[#66AABB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.437 4h3.126a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <label class="cursor-pointer mt-3 bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg shadow-md text-sm">
                            UPLOAD PHOTO
                            <input type="file" name="photo" id="photoInput" class="hidden" accept="image/*" onchange="previewImage(event, 'addPhotoPreview', 'addCameraIconPlaceholder', 'addPhotoThumb')">
                        </label>
                    </div>
                    <div class="flex-1 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                            <input type="text" name="last_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                            <input type="text" name="first_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Middle Initial:</label>
                            <input type="text" name="middle_initial" maxlength="5" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Position:</label>
                            <input type="text" name="position" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('addOfficialModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm">CANCEL</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">ADD</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- VIEW OFFICIAL MODAL -->
<div id="viewOfficialModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <div class="flex gap-8 mb-6">
                <div class="w-[250px] flex flex-col items-center pt-2">
                    <div class="relative flex h-[215px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200">
                        <img id="viewPhotoPreview"
                             src="#"
                             alt="Staff Photo"
                             class="absolute inset-0 w-full h-full object-cover">
                    </div>
                </div>
                <div class="flex-1 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                        <input id="viewLastName" type="text" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                        <input id="viewFirstName" type="text" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Middle Initial:</label>
                        <input id="viewMiddleInitial" type="text" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Position:</label>
                        <input id="viewPosition" type="text" readonly class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white text-gray-500">
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="button" onclick="closeModal('viewOfficialModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm">CLOSE</button>
            </div>
        </div>
    </div>
</div>


<!-- EDIT OFFICIAL MODAL -->
<div id="editOfficialModal" class="hidden fixed top-[80px] left-[240px] right-0 bottom-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[600px] rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-[#134573CC] px-3 py-3 flex items-center gap-3">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Seal" class="w-12 h-12 rounded-full object-cover">
            <h2 class="text-white font-semibold text-lg tracking-wide font-['Barlow_Semi_Condensed']">Barangay Daang Bakal</h2>
        </div>
        <div class="p-8">
            <form id="editOfficialForm" action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="flex gap-8 mb-6">
                    <div class="w-[250px] flex flex-col items-center pt-2">
                        <div class="relative flex h-[215px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200 transition hover:bg-gray-300">
                            <div id="editCameraIconPlaceholder" class="flex items-center justify-center w-full h-full hidden">
                                <svg class="mx-auto h-10 w-10 text-[#66AABB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.437 4h3.126a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <img id="editPhotoPreview" src="https://via.placeholder.com/400x400.png?text=Add+Photo" alt="Staff Photo" class="absolute inset-0 w-full h-full object-cover">
                        </div>
                        <label class="cursor-pointer mt-3 bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg shadow-md text-sm">
                            UPLOAD PHOTO
                            <input type="file" name="photo" class="hidden" accept="image/*" onchange="previewImage(event, 'editPhotoPreview', 'editCameraIconPlaceholder', 'editPhotoThumb')">
                        </label>
                    </div>
                    <div class="flex-1 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Last Name:</label>
                            <input id="editLastName" type="text" name="last_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">First Name:</label>
                            <input id="editFirstName" type="text" name="first_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Middle Initial:</label>
                            <input id="editMiddleInitial" type="text" name="middle_initial" maxlength="5" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-black mb-1">Position:</label>
                            <input id="editPosition" type="text" name="position" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none bg-white" required>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('editOfficialModal')" class="bg-[#A2C4D9C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm">CLOSE</button>
                    <button type="submit" class="bg-[#239549C7] text-black font-semibold py-1.5 px-3 rounded-lg text-sm transition shadow-sm">SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- DELETE OFFICIAL MODAL -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 text-center">
        <h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">Are you sure you want to delete <br> this Official?</h2>
        <br>
        <p class="text-sm text-black leading-relaxed mb-5">This action cannot be undone.</p>

        <form id="deleteOfficialForm" method="POST" action="#">
            @csrf
            @method('DELETE')
            <div class="flex justify-center gap-5">
                <button type="button" onclick="closeModal('deleteModal')" class="mt-4 bg-[#A2C4D9C7] px-6 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
                <button type="submit" style="background-color: #dc2626;" class="mt-4 px-6 py-1 rounded-2xl text-sm font-semibold text-white transition hover:opacity-90">DELETE</button>
            </div>
        </form>
    </div>
</div>


<script>
    function openModal(modalId) {
        document.getElementById(modalId)?.classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId)?.classList.add('hidden');
    }

    function previewImage(event, previewImageId, iconPlaceholderId, thumbId = null) {
        const input = event.target;
        const reader = new FileReader();

        reader.onload = function() {
            const dataURL = reader.result;
            const preview = document.getElementById(previewImageId);
            const icon = document.getElementById(iconPlaceholderId);
            const thumb = thumbId ? document.getElementById(thumbId) : null;

            if (preview) {
                preview.src = dataURL;
                preview.classList.remove('hidden');
            }
            if (icon) {
                icon.classList.add('hidden');
            }
            if (thumb) {
                thumb.src = dataURL;
            }
        };

        if (input.files && input.files[0]) {
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openViewOfficial(data) {
        document.getElementById('viewLastName').value = data.last_name || '';
        document.getElementById('viewFirstName').value = data.first_name || '';
        document.getElementById('viewMiddleInitial').value = data.middle_initial || '';
        document.getElementById('viewPosition').value = data.position || '';

        const photo = document.getElementById('viewPhotoPreview');
        const thumb = document.getElementById('viewPhotoThumb');
        const fallback = 'https://via.placeholder.com/400x400.png?text=Add+Photo';
        const hasPhoto = data.photo && typeof data.photo === 'string' && data.photo.trim() !== '';
        photo.onerror = () => { photo.onerror = null; photo.src = fallback; };
        photo.src = hasPhoto ? data.photo : fallback;
        if (thumb) {
            thumb.src = hasPhoto ? data.photo : 'https://via.placeholder.com/200x200.png?text=Preview';
        }

        openModal('viewOfficialModal');
    }

    function openEditOfficial(data) {
        document.getElementById('editOfficialForm').action = `/admin/brgy-officials/${data.id}`;
        document.getElementById('editLastName').value = data.last_name || '';
        document.getElementById('editFirstName').value = data.first_name || '';
        document.getElementById('editMiddleInitial').value = data.middle_initial || '';
        document.getElementById('editPosition').value = data.position || '';

        const photo = document.getElementById('editPhotoPreview');
        const icon = document.getElementById('editCameraIconPlaceholder');
        const thumb = document.getElementById('editPhotoThumb');
        const fallback = 'https://via.placeholder.com/400x400.png?text=Add+Photo';
        if (data.photo) {
            photo.src = data.photo;
            photo.classList.remove('hidden');
            icon.classList.add('hidden');
            if (thumb) thumb.src = data.photo;
        } else {
            photo.classList.add('hidden');
            icon.classList.remove('hidden');
            if (thumb) thumb.src = 'https://via.placeholder.com/200x200.png?text=Preview';
            photo.src = fallback;
        }

        openModal('editOfficialModal');
    }

    function openDeleteOfficial(id, name) {
        document.getElementById('deleteOfficialForm').action = `/admin/brgy-officials/${id}`;
        openModal('deleteModal');
    }
</script>


@endsection