@extends('layouts.app')

{{-- Add Font Awesome for icons (if not in your main layout) --}}
@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    {{-- This is needed for Alpine.js to get the CSRF token for PUT/DELETE requests --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="flex h-screen" style="background-color: #F7F2EB;">

    <aside class="w-64 flex flex-col" style="background-color: #134573;">
        <div class="h-20 flex items-center justify-center border-b border-blue-800">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="h-12 w-12 rounded-full mr-2">
            <div class="flex flex-col text-white">
                <span class="font-semibold text-lg">Barangay</span>
                <span class="text-sm">Daang Bakal</span>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2 text-white">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
            </a>
            
            <a href="{{ route('admin.users.page') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200" style="background-color: #0C2A4A;">
                <i class="fas fa-users mr-3"></i> Users
            </a>
            
            <a href="{{ route('admin.documents.page') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-file-alt mr-3"></i> Document Request
            </a>
            
            {{-- ... other sidebar links ... --}}
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-exclamation-circle mr-3"></i> Complaints
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-user-tie mr-3"></i> Staffs
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-user-shield mr-3"></i> Barangay Officials
            </a>
           <a href="{{ route('admin.announcements.index') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
            <i class="fas fa-bullhorn mr-3"></i> Announcements
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-chart-bar mr-3"></i> Reports & Analytics
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                <i class="fas fa-history mr-3"></i> Audit Logs
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-20 flex justify-end items-center p-6 bg-white border-b">
            <div class="flex items-center space-x-4">
                <button class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bell fa-lg"></i>
                </button>
                <div class="relative">
                    <button class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user fa-lg text-gray-600"></i>
                        </div>
                        <span class="text-gray-700 font-medium">{{ Auth::user()->username }}</span>
                    </button>
                </div>
            </div>
        </header>

        <div x-data="usersPage()" x-init="init()" class="flex-1 p-8 overflow-auto">
            
            <h1 class="text-3xl font-bold text-gray-800 mb-6">USERS</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800" x-text="stats.totalResidents">0</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">TOTAL REGISTERED RESIDENT</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800" x-text="stats.totalMale">0</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">MALE</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800" x-text="stats.totalFemale">0</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">FEMALE</p>
                </div>
                <div class="p-6 rounded-lg shadow-md" style="background-color: #EBF0F4;">
                    <p class="text-5xl font-bold text-gray-800" x-text="stats.totalArchived">0</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">ARCHIVED ACCOUNTS</p>
                </div>
            </div>

            <div class="flex items-center justify-between mb-4">
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" placeholder="Search..." 
                           class="pl-10 pr-4 py-2.5 rounded-lg border w-80 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           x-model.debounce.500ms="filters.search" @input="loadUsers(1)">
                </div>
                <div class="flex space-x-4">
                    <select class="rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            x-model="filters.gender" @change="loadUsers(1)">
                        <option value="">GENDER (ALL)</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <select class="rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            x-model="filters.status" @change="loadUsers(1)">
                        <option value="">STATUS (ALL)</option>
                        <option value="pending">Pending</option>
                        <option value="accepted">Accepted</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                <table class="table table-zebra w-full">
                    <thead style="background-color: #134573; color: white;">
                        <tr>
                            <th class="p-4">Resident ID</th>
                            <th class="p-4">Last Name</th>
                            <th class="p-4">First Name</th>
                            <th class="p-4">Gender</th>
                            <th class="p-4">Date Registered</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="user in users" :key="user.id">
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4" x-text="user.resident_id"></td>
                                <td class="p-4" x-text="user.last_name"></td>
                                <td class="p-4" x-text="user.first_name"></td>
                                <td class="p-4" x-text="user.gender"></td>
                                <td class="p-4" x-text="new Date(user.created_at).toLocaleDateString()"></td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold"
                                          :class="{
                                            'bg-green-100 text-green-800': user.status == 'accepted',
                                            'bg-yellow-100 text-yellow-800': user.status == 'archived',
                                            'bg-gray-100 text-gray-800': user.status == 'pending'
                                          }"
                                          x-text="user.status">
                                    </span>
                                </td>
                                <td class="p-4 flex space-x-2">
                                    <button @click="openViewModal(user.id)" class="btn btn-sm btn-info btn-outline btn-circle">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button x-show="user.status == 'pending'" @click="openAcceptModal(user)" class="btn btn-sm btn-success btn-outline btn-circle">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button x-show="user.status == 'accepted'" @click="openArchiveModal(user)" class="btn btn-sm btn-warning btn-outline btn-circle">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                    <button @click="openRejectModal(user)" class="btn btn-sm btn-error btn-outline btn-circle">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="users.length === 0">
                            <tr class="border-b">
                                <td colspan="7" class="text-center p-4 text-gray-500">No users found.</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            
            <dialog id="accept_modal" class="modal" :class="{'modal-open': showAcceptModal}">
                <div class="modal-box w-96">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
                        <h3 class="font-bold text-lg">Approved Resident Registration</h3>
                        <p class="py-4 text-center">Are you sure you want to approve <strong x-text="selectedUser.first_name"></strong>'s account? Once approved, they will gain access to the system.</p>
                        <div class="modal-action w-full">
                            <button @click="showAcceptModal = false" class="btn btn-ghost flex-1">Cancel</button>
                            <button @click="acceptUser()" class="btn btn-success flex-1">Confirm</button>
                        </div>
                    </div>
                </div>
            </dialog>

            <dialog id="archive_modal" class="modal" :class="{'modal-open': showArchiveModal}">
                <div class="modal-box w-96">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-archive text-yellow-500 text-6xl mb-4"></i>
                        <h3 class="font-bold text-lg">Are you sure you want to archive this account?</h3>
                        <p class="py-4 text-center">Archiving will deactivate the user temporarily, but their data will still remain stored in the system.</p>
                        <div class="modal-action w-full">
                            <button @click="showArchiveModal = false" class="btn btn-ghost flex-1">Cancel</button>
                            <button @click="archiveUser()" class="btn btn-warning flex-1">Archive</button>
                        </div>
                    </div>
                </div>
            </dialog>

            <dialog id="reject_modal" class="modal" :class="{'modal-open': showRejectModal}">
                <div class="modal-box w-96">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-times-circle text-red-500 text-6xl mb-4"></i>
                        <h3 class="font-bold text-lg">Reject Resident Registration</h3>
                        <p class="py-4 text-center">Are you sure you want to reject this registration? Once submitted, the data will be automatically lost.</p>
                        <div class="modal-action w-full">
                            <button @click="showRejectModal = false" class="btn btn-ghost flex-1">Cancel</button>
                            <button @click="rejectUser()" class="btn btn-error flex-1">Reject</button>
                        </div>
                    </div>
                </div>
            </dialog>

            <dialog id="view_modal" class="modal" :class="{'modal-open': showViewModal}">
                <div class="modal-box max-w-4xl" style="background-color: #F7F2EB;">
                    <button @click="showViewModal = false" class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-4">
                        <div class="col-span-1 space-y-4">
                            <div class="w-40 h-40 rounded-lg bg-gray-200 flex items-center justify-center">
                                <img :src="viewUser.photo_url" alt="Profile Photo" class="w-full h-full object-cover rounded-lg" x-if="viewUser.photo_url">
                                <i class="fas fa-user fa-3x text-gray-400" x-if="!viewUser.photo_url"></i>
                            </div>
                            <h2 class="text-2xl font-bold" x-text="viewUser.first_name + ' ' + viewUser.last_name"></h2>
                            <p class="text-gray-600" x-text="'Resident - ' + viewUser.resident_id"></p>

                            <h3 class="text-lg font-semibold border-b pb-1">Personal Information</h3>
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <strong>Last Name:</strong> <span x-text="viewUser.last_name"></span>
                                <strong>First Name:</strong> <span x-text="viewUser.first_name"></span>
                                <strong>Middle Name:</strong> <span x-text="viewUser.middle_name"></span>
                                <strong>Suffix:</strong> <span x-text="viewUser.suffix"></span>
                                <strong>Age:</strong> <span x-text="viewUser.age"></span>
                                <strong>Date of Birth:</strong> <span x-text="viewUser.birthdate ? new Date(viewUser.birthdate).toLocaleDateString() : ''"></span>
                                <strong>Place of Birth:</strong> <span x-text="viewUser.place_of_birth"></span>
                                <strong>Gender:</strong> <span x-text="viewUser.gender"></span>
                                <strong>Civil Status:</strong> <span x-text="viewUser.civil_status"></span>
                                <strong>Citizenship:</strong> <span x-text="viewUser.citizenship"></span>
                            </div>
                        </div>
                        <div class="col-span-2 space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-1">Contact Information</h3>
                            <div class="flex space-x-4">
                                <div class="w-40 h-40 rounded-lg bg-gray-200 flex items-center justify-center">
                                    <img :src="viewUser.id_front_url" alt="ID Front" class="w-full h-full object-cover rounded-lg" x-if="viewUser.id_front_url">
                                    <i class="fas fa-id-card fa-3x text-gray-400" x-if="!viewUser.id_front_url"></i>
                                </div>
                                <div class="w-40 h-40 rounded-lg bg-gray-200 flex items-center justify-center">
                                    <img :src="viewUser.id_back_url" alt="ID Back" class="w-full h-full object-cover rounded-lg" x-if="viewUser.id_back_url">
                                    <i class="fas fa-id-card fa-3x text-gray-400" x-if="!viewUser.id_back_url"></i>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <strong>Contact Number:</strong> <span x-text="viewUser.contact_number"></span>
                                <strong>Email Address:</strong> <span x-text="viewUser.email"></span>
                                <strong>House Number / Street:</strong> <span x-text="viewUser.address"></span>
                                <strong>Barangay:</strong> <span>Brgy. Daang Bakal</span>
                                <strong>City / Municipality:</strong> <span>Mandaluyong City</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-action">
                        <button @click="showViewModal = false" class="btn">Close</button>
                    </div>
                </div>
            </dialog>

        </div> </div> </div>
@endsection

@push('scripts')
{{-- Alpine.js is assumed to be in layouts.app.blade.php --}}
<script>
    function usersPage() {
        return {
            // --- DATA PROPERTIES ---
            stats: { totalResidents: 0, totalMale: 0, totalFemale: 0, totalArchived: 0 },
            users: [],
            selectedUser: {},
            viewUser: {},
            filters: {
                search: '',
                gender: '',
                status: 'pending' // Default to showing pending users
            },
            
            // --- MODAL PROPERTIES ---
            showAcceptModal: false,
            showArchiveModal: false,
            showRejectModal: false,
            showViewModal: false,
            
            // --- INITIALIZATION ---
            init() {
                // Get the CSRF token from the meta tag
                this.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                
                // Load users when the page starts
                this.loadUsers();
            },
            
            // --- DATA FETCHING ---
            async loadUsers(page = 1) {
                // Build the query URL with filters
                const params = new URLSearchParams({
                    page: page,
                    search: this.filters.search,
                    gender: this.filters.gender,
                    status: this.filters.status,
                });

                try {
                    // Calls your ResidentManagementController@index method
                    const response = await fetch(`/api/admin/residents?${params.toString()}`);
                    const data = await response.json();
                    
                    this.users = data.users;
                    this.stats = data.stats;
                } catch (error) {
                    console.error('Error loading users:', error);
                    alert('Error loading users. Check console.');
                }
            },
            
            // --- MODAL CONTROLS ---
            openAcceptModal(user) {
                this.selectedUser = user;
                this.showAcceptModal = true;
            },
            openArchiveModal(user) {
                this.selectedUser = user;
                this.showArchiveModal = true;
            },
            openRejectModal(user) {
                this.selectedUser = user;
                this.showRejectModal = true;
            },
            async openViewModal(userId) {
                if (!userId) return;
                try {
                    // Calls your ResidentManagementController@show method
                    const response = await fetch(`/api/admin/residents/${userId}`);
                    this.viewUser = await response.json();
                    
                    // Creates full image URLs from the stored paths
                    this.viewUser.photo_url = this.viewUser.photo_path ? `/storage/${this.viewUser.photo_path}` : null;
                    this.viewUser.id_front_url = this.viewUser.id_front_path ? `/storage/${this.viewUser.id_front_path}` : null;
                    this.viewUser.id_back_url = this.viewUser.id_back_path ? `/storage/${this.viewUser.id_back_path}` : null;
                    
                    this.showViewModal = true;
                } catch (error) {
                    console.error('Error fetching user details:', error);
                }
            },
            
            // --- API ACTIONS ---
            async acceptUser() {
                // Calls your ResidentManagementController@accept method
                await this.sendRequest(`/api/admin/residents/${this.selectedUser.id}/accept`, 'PUT');
                this.showAcceptModal = false;
            },
            async archiveUser() {
                // Calls your ResidentManagementController@archive method
                await this.sendRequest(`/api/admin/residents/${this.selectedUser.id}/archive`, 'PUT');
                this.showArchiveModal = false;
            },
            async rejectUser() {
                // Calls your ResidentManagementController@destroy method
                await this.sendRequest(`/api/admin/residents/${this.selectedUser.id}`, 'DELETE');
                this.showRejectModal = false;
            },
            
            // --- GENERIC API SENDER ---
            async sendRequest(url, method) {
                try {
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Accept': 'application/json',
                        },
                    });
                    
                    if (!response.ok) {
                        const data = await response.json();
                        throw new Error(data.message || 'Server responded with an error.');
                    }
                    
                    // Refresh the user list to show the change
                    this.loadUsers(); 
                    
                } catch (error) {
                    console.error('API Action Error:', error);
                    alert('An error occurred: ' + error.message);
                }
            }
        };
    }
</script>
@endpush