@extends('layouts.admin', ['title' => 'Complaint Details'])

@section('content')
<div class="container mx-auto px-4 py-8">
    
    {{-- Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.complaints.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Back to Complaints List</span>
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p class="font-bold">Success</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gray-800 text-white px-6 py-4">
            <h1 class="text-xl font-bold">Complaint Details - {{ $complaint->transaction_no }}</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
            {{-- Left Column: Complaint Info --}}
            <div class="md:col-span-2 space-y-6">
                <h2 class="text-lg font-semibold border-b pb-2">Incident Information</h2>
                <div>
                    <strong class="block text-gray-600">Complainant:</strong>
                    <span>{{ $complaint->user->first_name }} {{ $complaint->user->last_name }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Date of Incident:</strong>
                    <span>{{ \Carbon\Carbon::parse($complaint->incident_date)->format('F d, Y') }} at {{ \Carbon\Carbon::parse($complaint->incident_time)->format('h:i A') }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Defendant's Name:</strong>
                    <span>{{ $complaint->defendant_name }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Defendant's Address:</strong>
                    <span>{{ $complaint->defendant_address }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Complaint Type:</strong>
                    <span>{{ $complaint->complaint_type }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Complaint Statement:</strong>
                    <p class="mt-1 text-gray-800 bg-gray-50 p-3 rounded-md">{{ $complaint->complaint_statement }}</p>
                </div>
            </div>

            {{-- Right Column: Status & Actions --}}
            <div class="space-y-6">
                <h2 class="text-lg font-semibold border-b pb-2">Status & Management</h2>
                <div>
                    <strong class="block text-gray-600">Level of Urgency:</strong>
                    <span class="font-bold 
                        @if($complaint->level_urgency == 'High') text-red-600
                        @elseif($complaint->level_urgency == 'Medium') text-yellow-600
                        @else text-green-600 @endif">
                        {{ $complaint->level_urgency }}
                    </span>
                </div>
                <div>
                    <strong class="block text-gray-600">Current Status:</strong>
                    <span class="font-bold uppercase
                        @if($complaint->status == 'Pending') text-yellow-600
                        @elseif($complaint->status == 'In Progress') text-blue-600
                        @elseif($complaint->status == 'Completed') text-green-600
                        @else text-gray-600 @endif">
                        {{ $complaint->status }}
                    </span>
                </div>
                <div>
                    <strong class="block text-gray-600">Date Filed:</strong>
                    <span>{{ $complaint->created_at->format('F d, Y') }}</span>
                </div>
                <div>
                    <strong class="block text-gray-600">Date Resolved:</strong>
                    <span>{{ $complaint->date_completed ? \Carbon\Carbon::parse($complaint->date_completed)->format('F d, Y') : 'Not yet resolved' }}</span>
                </div>

                {{-- Update Status Form --}}
                <div class="pt-4 border-t">
                    <form action="{{ route('admin.complaints.updateStatus', $complaint) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Update Status:</label>
                        <div class="flex items-center space-x-2">
                            <select name="status" id="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="Pending" @if($complaint->status == 'Pending') selected @endif>Pending</option>
                                <option value="In Progress" @if($complaint->status == 'In Progress') selected @endif>In Progress</option>
                                <option value="Completed" @if($complaint->status == 'Completed') selected @endif>Completed</option>
                            </select>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                        </div>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection