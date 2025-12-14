@extends('layouts.user', ['title' => 'Request a Document'])

@section('content')

{{-- Global Backdrop --}}
<div id="modal-backdrop" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 transition-opacity duration-300"></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6 ml-40 justify-center w-full">
	<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
		<p class="text-3xl font-bold text-black">{{ $stats['pending'] ?? 0 }}</p>
		<p class="text-medium font-semibold text-black mt-1">Pending</p>
	</div>
	<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
		<p class="text-3xl font-bold text-black">{{ $stats['processing'] ?? 0 }}</p>
		<p class="text-medium font-semibold text-black mt-1">In Progress</p>
	</div>
	<div class="p-5 rounded-lg shadow-md" style="background-color: #EBF0F4;">
		<p class="text-3xl font-bold text-black">{{ $stats['completed'] ?? 0 }}</p>
		<p class="text-medium font-semibold text-black mt-1">COMPLETED</p>
	</div>
</div>

<div class="flex justify-between items-center mb-5 relative">
	<h3 class="text-lg font-bold text-gray-800">List of Document Request</h3>

	<div class="relative inline-block text-left" x-data="{ open: false, selectDocument(type) { const modalId = { 'Barangay Certificate': 'modalCertificate', 'Barangay Clearance': 'modalClearance', 'Barangay Indigency': 'modalIndigency', 'Barangay Residency': 'modalResidency' }[type]; if (modalId) { openModal(modalId); } } }">
		<button @click="open = !open" class="bg-[#A2C4D9] text-black px-4 py-2 text-sm rounded-md font-semibold hover:bg-[#cbd4e0] focus:outline-none">
			Document Request ⏷
		</button>
		
		<div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg z-50">
			<ul class="text-gray-700 text-sm">
				<li @click="selectDocument('Barangay Certificate'); open = false" class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Barangay Certificate</li>
				<li @click="selectDocument('Barangay Clearance'); open = false" class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Barangay Clearance</li>
				<li @click="selectDocument('Barangay Indigency'); open = false" class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Barangay Indigency</li>
				<li @click="selectDocument('Barangay Residency'); open = false" class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Barangay Residency</li>
			</ul>
		</div>
	</div>
</div>

<div class="bg-white shadow-lg rounded-xl overflow-hidden">
<table class="table w-full text-md border-collapse">
<thead style="background-color: #134573; color: white;">
	<tr class="text-sm whitespace-nowrap">
		<th class="px-4 py-2 border-b border-gray-200">TRANSACTION ID</th>
		<th class="px-4 py-2 border-b border-gray-200">LAST NAME</th>
		<th class="px-4 py-2 border-b border-gray-200">FIRST NAME</th>
		<th class="px-4 py-2 border-b border-gray-200">DOCUMENT TYPE</th>
		<th class="px-4 py-2 border-b border-gray-200">PURPOSE</th>
		<th class="px-4 py-2 border-b border-gray-200">DATE REQUESTED</th>
		<th class="px-4 py-2 border-b border-gray-200">STATUS</th>
	</tr>
</thead>
	<tbody>
		@forelse($myRequests as $request)
		<tr class="text-sm font-thin text-center hover:bg-gray-50">
			<td class="px-4 py-2 border-b border-gray-200">{{ $request->tracking_number ?? 'N/A' }}</td>
			<td class="px-4 py-2 border-b border-gray-200">{{ Auth::user()->last_name }}</td>
			<td class="px-4 py-2 border-b border-gray-200">{{ Auth::user()->first_name }}</td>
			<td class="px-4 py-2 border-b border-gray-200">{{ $request->document_type }}</td>
			
			<td class="px-4 py-2 border-b border-gray-200">
				{{ \Illuminate\Support\Str::before($request->purpose, ' |') }}
			</td>

			<td class="px-4 py-2 border-b border-gray-200">{{ $request->created_at->format('d/m/Y') }}</td>
			<td class="px-4 py-2 border-b border-gray-200">
				@if($request->status == 'pending')
					<span class="text-yellow-600 font-bold uppercase">Pending</span>
				@elseif($request->status == 'in progress')
					<span class="text-blue-600 font-bold uppercase">In Progress</span>
				@elseif($request->status == 'completed')
					<span class="text-green-600 font-bold uppercase">Completed</span>
				@else
					<span class="text-gray-600 font-bold uppercase">{{ $request->status }}</span>
				@endif
			</td>
		</tr>
		@empty
		<tr>
			<td colspan="7" class="text-center py-6 text-gray-500">You have no document requests yet.</td>
		</tr>
		@endforelse
	</table>
</div>

<div class="flex justify-end mt-40">
	<a href="{{ route('home') }}">
	<button class="bg-[#A2C4D9] hover:bg-[#94B8CC] text-xs text-black font-extrabold px-6 py-1.5 rounded-md transition-all duration-200 shadow-sm">
		BACK
	</button>
	</a>
</div>

{{-- ================================================================================= --}}
{{-- MODAL 1: Barangay Certificate --}}
<div id="modalCertificate" class="hidden fixed inset-0 flex items-center justify-center z-[60]" onclick="if(event.target === this) closeModal('modalCertificate')">
<div class="bg-gray-100 w-[500px] h-[550px] rounded-3xl overflow-hidden flex flex-col">
	<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl">
		<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 border-white object-cover mr-3">
		<h1 class="text-white font-sans font-bold">Barangay Daang Bakal</h1>
	</div>
	<div class="px-8 py-6 text-left flex-1 flex flex-col justify-between">
		<div>
			<h2 class="text-center text-medium font-bold mb-10 text-gray-900">
				APPLICATION FORM FOR BARANGAY CERTIFICATE
			</h2>
			
			<form id="formCertificate">
				@csrf
				<input type="hidden" name="document_type" value="Barangay Certificate">

				<div class="space-y-8">
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Length of Residency:</label>
						<input type="text" name="length_of_residency" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 1: Valid ID Number --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Valid ID Number:</label>
						<input type="text" name="valid_id_number" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 2: Registered Voter --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Registered Voter:</span></label>
						<select name="registered_voter" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-800" required>
							<option value="" disabled selected hidden>Select</option>
							<option value="Yes">Yes</option>
							<option value="No">No</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Purpose of Request:</span></label>
						<input type="text" name="purpose" required class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
				<br>
					<div class="flex items-start mb-6">
						<input type="checkbox" required class="mt-0.9 mr-2 border-gray-400 rounded">
						<label class="text-[10px] text-gray-600 leading-snug">I certify that the information provided above is accurate and complete to the best of my knowledge.</label>
					</div>
				</div>

				<div class="flex justify-end gap-2 mt-6">
					<button type="button" onclick="closeModal('modalCertificate')" class="bg-[#A2C4D9] hover:bg-gray-400 text-gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">CANCEL</button>
					<button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-md text-[10px] font-bold">SUBMIT</button>
				</div>
			</form>
			</div>
		</div>
</div>
</div>

{{-- MODAL 2: Barangay Clearance --}}
<div id="modalClearance" class="hidden fixed inset-0 flex items-center justify-center z-[60]" onclick="if(event.target === this) closeModal('modalClearance')">
<div class="bg-gray-100 w-[500px] h-[550px] rounded-3xl overflow-hidden flex flex-col">
	<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl">
		<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 border-white object-cover mr-3">
		<h1 class="text-white font-sans font-bold">Barangay Daang Bakal</h1>
	</div>
	<div class="px-8 py-6 text-left flex-1 flex flex-col justify-between">
		<div>
			<h2 class="text-center text-medium font-bold mb-8 text-gray-800">
				APPLICATION FORM FOR BARANGAY CLEARANCE
			</h2>
			
			<form id="formClearance">
				@csrf
				<input type="hidden" name="document_type" value="Barangay Clearance">

				<div class="space-y-8">
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Length of Residency:</label>
						<input type="text" name="length_of_residency" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 1: Valid ID Number --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Valid ID Number:</label>
						<input type="text" name="valid_id_number" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 2: Registered Voter --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Registered Voter:</span></label>
						<select name="registered_voter" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-800" required>
							<option value="" disabled selected hidden>Select</option>
							<option value="Yes">Yes</option>
							<option value="No">No</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Purpose of Request:</span></label>
						<input type="text" name="purpose" required class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
				<br>
					<div class="flex items-start mb-6">
						<input type="checkbox" required class="mt-0.9 mr-2 border-gray-400 rounded">
						<label class="text-[10px] text-gray-600 leading-snug">I certify that the information provided above is accurate and complete to the best of my knowledge.</label>
					</div>
				</div>

				<div class="flex justify-end gap-2 mt-6">
					<button type="button" onclick="closeModal('modalClearance')" class="bg-[#A2C4D9] hover:bg-gray-400 text-gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">CANCEL</button>
					<button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-md text-[10px] font-bold">SUBMIT</button>
				</div>
			</form>
			</div>
		</div>
</div>
</div>

{{-- MODAL 3: Barangay Indigency --}}
<div id="modalIndigency" class="hidden fixed inset-0 flex items-center justify-center z-[60]" onclick="if(event.target === this) closeModal('modalIndigency')">
<div class="bg-gray-100 w-[500px] h-[550px] rounded-3xl overflow-hidden flex flex-col">
	<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl">
		<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 border-white object-cover mr-3">
		<h1 class="text-white font-sans font-bold">Barangay Daang Bakal</h1>
	</div>
	<div class="px-8 py-6 text-left flex-1 flex flex-col justify-between overflow-y-auto">
		<div>
			<h2 class="text-center text-medium font-bold mb-8 text-gray-800">
				APPLICATION FORM FOR BARANGAY INDIGENCY
			</h2>
			
			<form id="formIndigency" enctype="multipart/form-data">
				@csrf
				<input type="hidden" name="document_type" value="Barangay Indigency">

				<div class="space-y-2">
					{{-- 🚀 FIX 1: Length of Residency --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Length of Residency:</label>
						<input type="text" name="length_of_residency" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 2: Valid ID Number --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Valid ID Number:</label>
						<input type="text" name="valid_id_number" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 3: Registered Voter --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Registered Voter:</span></label>
						<select name="registered_voter" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-800" required>
							<option value="" disabled selected hidden>Select</option>
							<option value="Yes">Yes</option>
							<option value="No">No</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Years of Residency:</label>
						<input type="text" name="resident_years" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">
							Certificate of being<br>
							<span class="text-gray-800 inline">Indigent:</span>
						</label>
						<select name="indigency_category" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-400">
							<option value="" disabled selected hidden>Select</option>
							<option value="Medical">Medical</option>
							<option value="Educational">Educational</option>
							<option value="Burial">Burial</option>
							<option value="Legal">Legal</option>
							<option value="Financial">Financial</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Other Purpose: </label>
						<input type="text" name="other_purpose" placeholder="" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Proof of Request:</label>
						<input type="file" name="proof_file" class="w-[57%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Purpose of Request:</label>
						<input type="text" name="purpose" required class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
					<div class="flex items-start mt-2">
						<input type="checkbox" required class="mt-0.9 mr-2 border-gray-400 rounded">
						<label class="text-[10px] text-gray-600 leading-snug">I certify that the information provided above is accurate and complete to the best of my knowledge.</label>
					</div>
				</div>

				<div class="flex justify-end gap-2 mt-6">
					<button type="button" onclick="closeModal('modalIndigency')" class="bg-[#A2C4D9] hover:bg-gray-400 text-gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">CANCEL</button>
					<button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-md text-[10px] font-bold">SUBMIT</button>
				</div>
			</form>
			</div>
		</div>
</div>
</div>

{{-- MODAL 4: Barangay Residency --}}
<div id="modalResidency" class="hidden fixed inset-0 flex items-center justify-center z-[60]" onclick="if(event.target === this) closeModal('modalResidency')">
<div class="bg-gray-100 w-[500px] h-[550px] rounded-3xl overflow-hidden flex flex-col">
	<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl">
		<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 border-white object-cover mr-3">
		<h1 class="text-white font-sans font-bold">Barangay Daang Bakal</h1>
	</div>
	<div class="px-8 py-6 text-left flex-1 flex flex-col justify-between">
		<div>
			<h2 class="text-center text-medium font-bold mb-8 text-gray-800">
				APPLICATION FORM FOR BARANGAY RESIDENCY
			</h2>
			
			<form id="formResidency">
				@csrf
				<input type="hidden" name="document_type" value="Barangay Residency">

				<div class="space-y-8">
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Length of Residency:</label>
						<input type="text" name="length_of_residency" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 1: Valid ID Number --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Valid ID Number:</label>
						<input type="text" name="valid_id_number" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					{{-- 🚀 FIX 2: Registered Voter --}}
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Registered Voter:</span></label>
						<select name="registered_voter" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-800" required>
							<option value="" disabled selected hidden>Select</option>
							<option value="Yes">Yes</option>
							<option value="No">No</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Civil Status:</label>
						<select name="civil_status" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-800" required>
							<option value="" disabled selected hidden>Select</option>
							<option value="Single">Single</option>
							<option value="Married">Married</option>
							<option value="Widowed">Widowed</option>
							<option value="Divorced">Divorced</option>
						</select>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Citizenship:</label>
						<input type="text" name="citizenship" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Years of Residency:</label>
						<input type="text" name="resident_years" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none" required>
					</div>
					<div class="flex items-center justify-between">
						<label class="text-sm font-medium text-gray-800 w-[45%]">Purpose of Request:</span></label>
						<input type="text" name="purpose" required class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm focus:ring-blue-500 focus:outline-none">
					</div>
				<br>
					<div class="flex items-start mb-6">
						<input type="checkbox" required class="mt-0.9 mr-2 border-gray-400 rounded">
						<label class="text-[10px] text-gray-600 leading-snug">I certify that the information provided above is accurate and complete to the best of my knowledge.</label>
					</div>
				</div>

				<div class="flex justify-end gap-2 mt-6">
					<button type="button" onclick="closeModal('modalResidency')" class="bg-[#A2C4D9] hover:bg-gray-400 text-gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">CANCEL</button>
					<button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-md text-[10px] font-bold">SUBMIT</button>
				</div>
			</form>
			</div>
		</div>
</div>
</div>

{{-- ... (Success Modals and Scripts remain unchanged) ... --}}

@if(session('success'))
<div id="sessionSuccessModal" class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-[9999]">
	<div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 relative z-[9999] text-center">
		<div class="flex justify-center mb-4">
			<div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
				<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
				</svg>
			</div>
		</div>
		<h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">
			REQUEST SUBMITTED SUCCESSFULLY!
		</h2>
		<br>
		<p class="text-xs text-black leading-relaxed">
			Transaction ID: {{ session('success_id') }} <br>
			Your request will be processed within 1 day. You may claim your
			document at the barangay once it’s ready for release.
		</p>
		<button onclick="document.getElementById('sessionSuccessModal').remove()" 
				class="mt-7 bg-[#A2C4D9] hover:bg-[#94B8CC] px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">
			CLOSE
		</button>
	</div>
</div>
@endif

<div id="ajaxSuccessModal" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-[9999]">
	<div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 relative z-[9999] text-center">
		<div class="flex justify-center mb-4">
			<div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
				<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
				</svg>
			</div>
		</div>
		<h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">
			REQUEST SUBMITTED SUCCESSFULLY!
		</h2>
		<br>
		<p id="ajaxSuccessMessage" class="text-xs text-black leading-relaxed"></p>
		<button onclick="window.location.reload()" class="mt-7 bg-[#A2C4D9] hover:bg-[#94B8CC] px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">
			CLOSE
		</button>
	</div>
</div>

<script>
	const backdrop = document.getElementById('modal-backdrop');

	function openModal(id) {
		document.getElementById(id).classList.remove('hidden');
		backdrop.classList.remove('hidden');
	}
	function closeModal(id) {
		document.getElementById(id).classList.add('hidden');
		backdrop.classList.add('hidden');
	}

	// Close on ESC
	document.addEventListener('keydown', function(event) {
		if (event.key === "Escape") {
			['modalCertificate', 'modalClearance', 'modalIndigency', 'modalResidency'].forEach(id => {
				const modal = document.getElementById(id);
				if (modal && !modal.classList.contains('hidden')) {
					closeModal(id);
				}
			});
		}
	});

	document.addEventListener('DOMContentLoaded', function () {
		backdrop.classList.add('hidden'); // Ensure backdrop is hidden on load

		// Move success modals to body to ensure they cover the header
		['sessionSuccessModal', 'ajaxSuccessModal'].forEach(id => {
			const el = document.getElementById(id);
			if (el) document.body.appendChild(el);
		});

		const forms = {
			'formCertificate': 'modalCertificate',
			'formClearance': 'modalClearance',
			'formIndigency': 'modalIndigency',
			'formResidency': 'modalResidency'
		};

		for (const formId in forms) {
			const form = document.getElementById(formId);
			if (form) {
				form.addEventListener('submit', function (e) {
					e.preventDefault();
					submitForm(form, forms[formId]);
				});
			}
		}
	});

	async function submitForm(form, modalId) {
		const formData = new FormData(form);
		const submitButton = form.querySelector('button[type="submit"]');
		submitButton.disabled = true;
		submitButton.textContent = 'SUBMITTING...';

		// You can add logic here to clear old validation messages

		try {
			const response = await fetch("{{ route('user.document.store') }}", {
				method: 'POST',
				body: formData,
				headers: {
					'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
					'Accept': 'application/json',
				},
			});

			if (response.status === 422) { // Validation error
				const data = await response.json();
				let errorMessages = 'Please fix the following errors:\n';
				for (const key in data.errors) {
					errorMessages += `- ${data.errors[key][0]}\n`;
				}
				alert(errorMessages);
			} else if (response.ok) {
				const data = await response.json();
				closeModal(modalId);
				
				const successModal = document.getElementById('ajaxSuccessModal');
				const successMessage = document.getElementById('ajaxSuccessMessage');
				successMessage.innerHTML = `Transaction ID: ${data.tracking_number} <br> Your request will be processed within 1 day. You may claim your document at the barangay once it’s ready for release.`;
				successModal.classList.remove('hidden');
			} else {
				const errorText = await response.text();
				throw new Error('An unexpected error occurred. Please try again. Status: ' + response.status + '. Response: ' + errorText);
			}
		} catch (error) {
			alert(error.message);
		} finally {
			submitButton.disabled = false;
			submitButton.textContent = 'SUBMIT';
		}
	}
</script>

@endsection