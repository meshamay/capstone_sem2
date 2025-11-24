@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush

@section('content')
{{-- Main Layout Wrapper --}}
<div class="flex h-screen w-full overflow-hidden" style="background-color: #F7F2EB;">

    {{-- SIDEBAR --}}
    <aside class="w-64 flex-shrink-0 flex flex-col" style="background-color: #134573;">
        <div class="h-20 flex items-center justify-center border-b border-blue-800">
            {{-- Replace with your actual logo path --}}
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
                <i class="fas fa-    
        </nav>     
    </aside>

    {{-- MAIN CONTENT AREA --}}
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <main class="flex-1 p-8 overflow-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">ANNOUNCEMENTS</h1>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="p-6 rounded-lg shadow-md bg-blue-200 text-center">
                    <p class="text-4xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">TOTAL ANNOUNCEMENTS</p>
                </div>
                <div class="p-6 rounded-lg shadow-md bg-blue-200 text-center">
                    <p class="text-4xl font-bold text-gray-800">{{ $stats['ended'] }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">ENDED ANNOUNCEMENTS</p>
                </div>
                <div class="p-6 rounded-lg shadow-md bg-blue-200 text-center">
                    <p class="text-4xl font-bold text-gray-800">{{ $stats['ongoing'] }}</p>
                    <p class="text-sm font-semibold text-gray-600 mt-2">ONGOING ANNOUNCEMENTS</p>
                </div>
            </div>

            <div class="flex justify-between items-center mb-4">
                <div class="flex space-x-4">
                     {{-- Search Form --}}
                     <form action="{{ route('admin.announcements.index') }}" method="GET" class="flex shadow-sm">
                        <input type="text" name="search" placeholder="Search title..." value="{{ request('search') }}" class="input input-bordered w-64 rounded-r-none focus:outline-none">
                        <button type="submit" class="btn btn-square rounded-l-none bg-blue-900 text-white hover:bg-blue-800 border-none">
                            <i class="fas fa-search"></i>
                        </button>
                     </form>
                </div>

                {{-- MODAL TRIGGER (Label for Checkbox) --}}
                <label for="add-announcement-modal" class="btn bg-blue-200 text-gray-800 border-none hover:bg-blue-300 cursor-pointer shadow-md">
                    ADD ANNOUNCEMENT <i class="fas fa-plus-circle ml-2"></i>
                </label>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead style="background-color: #134573; color: white;">
                            <tr>
                                <th class="p-4 text-left">Image</th>
                                <th class="p-4 text-left">Title</th>
                                <th class="p-4 text-left">Start Date</th>
                                <th class="p-4 text-left">End Date</th>
                                <th class="p-4 text-left">Status</th>
                                <th class="p-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($announcements as $item)
                                @php
                                    $now = \Carbon\Carbon::today();
                                    $status = 'Ongoing';
                                    if($item->end_date < $now) $status = 'Ended';
                                    elseif($item->status == 'inactive') $status = 'Inactive';
                                @endphp
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        @if($item->image_path)
                                            <img src="{{ $item->image_path }}" alt="Img" class="w-10 h-10 rounded object-cover border">
                                        @else
                                            <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-4 font-bold uppercase text-gray-700">{{ $item->title }}</td>
                                    <td class="p-4 text-gray-600">{{ $item->start_date->format('M d, Y') }}</td>
                                    <td class="p-4 text-gray-600">{{ $item->end_date->format('M d, Y') }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                            {{ $status == 'Ongoing' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td class="p-4 flex justify-center space-x-2">
                                        {{-- Delete Action --}}
                                        <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-circle btn-ghost text-red-600 hover:bg-red-100">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center p-8 text-gray-500 italic">No announcements found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $announcements->links() }}
            </div>

        </main>
    </div>
</div>

{{-- ====================================================================== --}}
{{-- NO-JS MODAL STRUCTURE --}}
{{-- Placed completely outside the flex containers to prevent layout breakage --}}
{{-- ====================================================================== --}}

<input type="checkbox" id="add-announcement-modal" class="modal-toggle" />
<div class="modal" role="dialog">
    {{-- Modal Box --}}
    <div class="modal-box w-11/12 max-w-lg bg-[#F7F2EB] border border-gray-200 shadow-2xl rounded-xl">
        
        {{-- Header --}}
        <h3 class="font-bold text-xl mb-6 flex items-center text-gray-800 border-b border-gray-300 pb-4">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="h-10 w-10 rounded-full mr-3 shadow-sm"> 
            Add New Announcement
        </h3>
        
        {{-- Form --}}
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf

            <div class="form-control w-full mb-4">
                <label class="label"><span class="label-text font-bold text-gray-700">Title:</span></label>
                <input type="text" name="title" class="input input-bordered w-full focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Enter title..." required />
            </div>

            <div class="form-control w-full mb-4">
                <label class="label"><span class="label-text font-bold text-gray-700">Image Link (URL):</span></label>
                <input type="url" name="image_path" placeholder="https://example.com/image.jpg" class="input input-bordered w-full focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                <label class="label"><span class="label-text-alt text-gray-500">Optional: Paste a direct link to an image.</span></label>
XVC     
            <div class="form-control w-full mb-4">
                <label class="label"><span class="label-text font-bold text-gray-700">Content:</span></label>
                <textarea name="content" class="textarea textarea-bordered h-32 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Write the details here..." required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="form-control w-full">
                    <label class="label"><span class="label-text font-bold text-gray-700">Start Date:</span></label>
                    <input type="date" name="start_date" class="input input-bordered w-full" required />
                </div>

                <div class="form-control w-full">
                    <label class="label"><span class="label-text font-bold text-gray-700">End Date:</span></label>
                    <input type="date" name="end_date" class="input input-bordered w-full" required />
                </div>
            </div>

            <div class="modal-action flex justify-end gap-2 border-t border-gray-300 pt-4">
                {{-- Cancel Button --}}
                <label for="add-announcement-modal" class="btn btn-ghost hover:bg-gray-200 text-gray-700">Cancel</label>
                
                {{-- Submit Button --}}
                <button type="submit" class="btn bg-[#134573] hover:bg-blue-900 text-white border-none px-6">Add Announcement</button>
            </div>
        </form>
    </div>
    {{-- Background Click to Close --}}
    <label class="modal-backdrop" for="add-announcement-modal">Close</label>
</div>
@endsection