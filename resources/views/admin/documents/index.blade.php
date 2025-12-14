@extends('admin.layouts.app')
@section('content')
<main class="flex-1 p-11 fixed top-[60px] left-[220px] w-[calc(100vw-200px)] h-[calc(100vh-60px)] overflow-hidden bg-gray-100"> 
	<h1 class="text-3xl font-bold mb-6">DOCUMENT REQUEST</h1>
	
	{{-- Stats Cards --}}
	<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
		<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
			<p class="text-3xl font-bold text-black">{{ $totalRequests ?? 0 }}</p>
			<p class="text-medium font-semibold text-black mt-1">TOTAL REQUESTS</p>
		</div>
		<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
			<p class="text-3xl font-bold text-black">{{ $pendingCount ?? 0 }}</p>
			<p class="text-medium font-semibold text-black mt-1">pending</p>
		</div>
		<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
			<p class="text-3xl font-bold text-black">{{ $processingCount ?? 0 }}</p>
			<p class="text-medium font-semibold text-black mt-1">in progress</p>
		</div>
		<div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
			<p class="text-3xl font-bold text-black">{{ $completedCount ?? 0 }}</p>
			<p class="text-medium font-semibold text-black mt-1">completed</p>
		</div>
	</div>

	{{-- Search and Filter --}}
	<div class="flex justify-between items-center mb-6">
		<form method="GET" action="{{ route('admin.documents.index') }}" class="flex items-center space-x-4">
			<div class="relative">
				<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#00000080]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
					</svg>
				</div>
				<input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID or Name..." class="w-96 h-8 border border-gray-300 rounded-lg pl-10 pr-3 text-sm focus:outline-none" />
			</div>

			<div class="flex gap-2 w-fit">
				<select name="document_type" onchange="this.form.submit()" class="h-8 px-3 text-sm focus:outline-none w-50 border rounded">
					<option value="">DOCUMENTS TYPES</option>
					<option value="Barangay Clearance" {{ request('document_type') == 'Barangay Clearance' ? 'selected' : '' }}>Barangay Clearance</option>
					<option value="Barangay Certificate" {{ request('document_type') == 'Barangay Certificate' ? 'selected' : '' }}>Barangay Certificate</option>
					<option value="Certificate of Indigency" {{ request('document_type') == 'Certificate of Indigency' ? 'selected' : '' }}>Certificate of Indigency</option>
					<option value="Certificate of Residency" {{ request('document_type') == 'Certificate of Residency' ? 'selected' : '' }}>Certificate of Residency</option>
				</select>

				<select name="status" onchange="this.form.submit()" class="h-8 px-3 text-sm focus:outline-none w-50 border rounded">
					<option value="">STATUS</option>
					<option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>pending</option>
					<option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>in progress</option>
					<option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>completed</option>
				</select>
			</div>
		</form>
	</div>

	{{-- Table --}}
	<div class="bg-white shadow-md rounded-lg overflow-hidden h-[calc(100%-250px)] overflow-y-auto">
		<table class="table w-full text-md">
			<thead style="background-color: #134573; color: white; position: sticky; top: 0; z-index: 10;">
				<tr class="text-sm whitespace-nowrap">
					<th class="py-3 px-4 text-left">TRANSACTION NO.</th>
					<th class="py-3 px-4 text-left">LAST NAME</th>
					<th class="py-3 px-4 text-left">FIRST NAME</th>
					<th class="py-3 px-4 text-left">DOCUMENT TYPE</th>
					<th class="py-3 px-4 text-left">DATE FILED</th>
					<th class="py-3 px-4 text-left">STATUS</th>
					<th class="py-3 px-4 text-left">ACTION</th>
				</tr>
			</thead>
			<tbody>
				@forelse($documentRequests as $request)
				<tr class="text-sm whitespace-nowrap hover:bg-gray-50 border-b border-gray-100">
					<td class="py-2 px-4">{{ $request->tracking_number ?? $request->id }}</td>
					<td class="py-2 px-4">{{ $request->resident->last_name ?? 'N/A' }}</td>
					<td class="py-2 px-4">{{ $request->resident->first_name ?? 'N/A' }}</td>
					<td class="py-2 px-4">{{ $request->document_type }}</td>
					<td class="py-2 px-4">{{ $request->created_at->format('d/m/Y') }}</td>
					
					<td class="py-2 px-4">
						@php
							$colors = [
								'Pending' => 'bg-orange-200 text-orange-800',
								'In Progress' => 'bg-yellow-200 text-yellow-800',
								'Completed' => 'bg-green-200 text-green-800',
								'Rejected' => 'bg-red-200 text-red-800'
							];
							$color = $colors[$request->status] ?? 'bg-gray-200 text-gray-800';
						@endphp
						<span class="{{ $color }} text-xs font-semibold px-3 py-1 rounded-full w-24 h-6 inline-flex items-center justify-center uppercase">
							{{ strtolower($request->status) }}
						</span>
					</td>

					<td class="py-2 px-4">
						<div class="flex items-center space-x-2">

							@php
								// 1. Determine Modal ID
								$modalMap = [
									'Barangay Clearance' => 'modalClearance',
									'Barangay Certificate' => 'modalCertificate',
									'Certificate of Indigency' => 'modalIndigency',
									'Barangay Indigency' => 'modalIndigency',
									'Certificate of Residency' => 'modalResidency',
									'Barangay Residency' => 'modalResidency',
								];
								$targetModal = $modalMap[$request->document_type] ?? 'modalClearance';

								// 2. Extract Specific Data from Relationships
								// Initialize variables
								// We prioritize the parent column for common fields
								$lengthOfResidency = $request->length_of_residency ?? 'N/A';
								$validIdNumber = $request->valid_id_number ?? 'N/A'; // NEW field from parent table
								$registeredVoter = $request->registered_voter ?? 'N/A'; // NEW field from parent table
								
								// Fallback logic for old child fields (if needed)
								$voter = 'N/A';
								$validIdNo = 'N/A'; 

								// LOGIC FOR CERTIFICATE / CLEARANCE
								if (in_array($request->document_type, ['Barangay Certificate', 'Barangay Clearance'])) {
									// These fields might still be needed for printing or complex logic
									if($request->certificateData) {
										$voter = $request->certificateData->is_voter;
										$validIdNo = $request->certificateData->cedula_no;
									} elseif ($request->clearanceData) {
										$voter = $request->clearanceData->is_voter;
										$validIdNo = $request->clearanceData->cedula_no;
									}
								} 
								// LOGIC FOR INDIGENCY
								elseif (in_array($request->document_type, ['Certificate of Indigency', 'Barangay Indigency']) && $request->indigencyData) {
									$lengthOfResidency = $request->length_of_residency ?? $request->indigencyData->resident_years ?? 'N/A';
								}
								// LOGIC FOR RESIDENCY
								elseif (in_array($request->document_type, ['Certificate of Residency', 'Barangay Residency']) && $request->residencyData) {
									$lengthOfResidency = $request->length_of_residency ?? $request->residencyData->resident_years ?? 'N/A';
								}
							@endphp
							
							{{-- View Button --}}
							<div class="relative group">
								<button onclick="openModal('{{ $targetModal }}', this)" 
										class="w-8 h-8 flex items-center justify-center rounded hover:bg-blue-100 transition"
										
										{{-- Personal Info --}}
										data-lname="{{ $request->resident->last_name ?? '' }}"
										data-fname="{{ $request->resident->first_name ?? '' }}"
										data-mname="{{ $request->resident->middle_name ?? '' }}"
										data-suffix="{{ $request->resident->suffix ?? '' }}"
										data-age="{{ $request->resident->age ?? '' }}"
										data-dob="{{ $request->resident?->birthdate?->format('F d, Y') ?? '' }}"
										data-pob="{{ $request->resident->place_of_birth ?? '' }}"
										data-gender="{{ $request->resident->gender ?? '' }}"
										data-civil="{{ $request->resident->civil_status ?? '' }}"
										data-citizenship="{{ $request->resident->citizenship ?? '' }}"
										
										{{-- Specific Request Data (Using Parent Table Columns for reliability) --}}
										data-residency="{{ $lengthOfResidency }}" 
										data-voter="{{ $registeredVoter }}" 
										data-valid-id-no="{{ $validIdNumber }}" 
										data-purpose="{{ $request->purpose ?? '' }}"
										
										{{-- Images --}}
										data-id-front="{{ ($request->resident && $request->resident->id_front_path) ? asset('storage/' . $request->resident->id_front_path) : '' }}"
										data-id-back="{{ ($request->resident && $request->resident->id_back_path) ? asset('storage/' . $request->resident->id_back_path) : '' }}"
										data-proof="{{ ($request->proof_file_path) ? asset('storage/' . $request->proof_file_path) : '' }}"
								>
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 fill-blue-600">
										<path d="M12 5C6 5 2 12 2 12s4 7 10 7 10-7 10-7-4-7-10-7z"/>
										<circle cx="12" cy="12" r="4" fill="white"/>
										<circle cx="12" cy="12" r="2" fill="#1d72f1ff"/>
									</svg>
								</button>
								<span class="absolute z-[100] bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">View</span>
							</div>

							{{-- Process Button --}}
							<div class="relative group">
								<button onclick="openInprogressModal('{{ $request->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-yellow-100 transition">
									<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7 text-yellow-500">
										<path d="M6 2h12v2l-4 5 4 5v2H6v-2l4-5-4-5V2zm2 2v1.382l2.618 3.272L8 11.618V13h8v-1.382l-2.618-3.272L16 5.382V4H8z"/>
									</svg>
								</button>
								<span class="absolute z-[100] bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Process</span>
							</div>

							{{-- Complete Button --}}
							<div class="relative group">
								<button onclick="openCompletedModal('{{ $request->id }}')" class="w-8 h-8 flex items-center justify-center rounded hover:bg-green-100 transition">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-green-600">
										<path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/>
									</svg>
								</button>
								<span class="absolute z-[100] bottom-full mb-1 left-1/2 transform -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Complete</span>
							</div>

						</div>
					</td>
				</tr>
				@empty
				<tr>
					<td colspan="7" class="py-6 text-center text-gray-500">No document requests found.</td>
				</tr>
				@endforelse
			</tbody>
		</table>
	</div>
	<div class="mt-4">
		{{ $documentRequests->links() }}
	</div>
</main>

{{-- ================= MODALS START HERE ================= --}}

{{-- Modal 1: Clearance --}}
<div id="modalClearance" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100001]">
	<div class="bg-gray-100 w-[750px] h-[620px] rounded-3xl overflow-hidden flex flex-col">
		<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl gap-3">
			<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 object-cover">
			<h1 class="text-white text-lg font-bold">Barangay Daang Bakal</h1>
		</div>
		<div class="px-8 py-5 flex-1 overflow-y-auto">
			<h2 class="text-xl font-bold mb-6 text-gray-900">REQUEST FOR BARANGAY CLEARANCE</h2>
			<form class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
				<div><label class="font-semibold text-gray-700">Last Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">First Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Middle Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Suffix:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Age:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Date of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Place of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Gender:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Civil Status:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Citizenship:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div class="col-span-2 mt-4"><label class="font-semibold text-gray-700">Valid ID Attachment</label>
					<div class="mt-2 grid grid-cols-2 gap-4">
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-front w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Front of Valid ID</span>
						</button>
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-back w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Back of Valid ID</span>
						</button>
					</div>
				</div>
				<div class="col-span-2 my-4"><label class="font-bold text-gray-800 mt-6 mb-4 block">---------------------------------------------------------------------------------</label></div>
				<div><label class="font-semibold text-gray-700">Length of Residency:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Valid ID Number:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Registered Voter:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Purpose of Request:</label><input class="w-full border border-gray-700 rounded-md px-3 py-6 mt-1" disabled></div>
			</form>
			<div class="flex justify-end"><button onclick="closeModal('modalClearance')" class="bg-[#A2C4D9] mt-4 hover:bg-gray-400 text-gray-900 px-5 py-1.5 rounded-xl text-[12px] font-bold">CLOSE</button></div>
		</div>
	</div>
</div>

{{-- Modal 2: Certificate --}}
<div id="modalCertificate" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100001]">
	<div class="bg-gray-100 w-[750px] h-[620px] rounded-3xl overflow-hidden flex flex-col">
		<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl gap-3">
			<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 object-cover">
			<h1 class="text-white text-lg font-bold">Barangay Daang Bakal</h1>
		</div>
		<div class="px-8 py-5 flex-1 overflow-y-auto">
			<h2 class="text-xl font-bold mb-6 text-gray-900">REQUEST FOR BARANGAY CERTIFICATE</h2>
			<form class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
				<div><label class="font-semibold text-gray-700">Last Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">First Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Middle Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Suffix:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Age:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Date of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Place of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Gender:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Civil Status:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Citizenship:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div class="col-span-2 mt-4"><label class="font-semibold text-gray-700">Valid ID Attachment</label>
					<div class="mt-2 grid grid-cols-2 gap-4">
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-front w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Front of Valid ID</span>
						</button>
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-back w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Back of Valid ID</span>
						</button>
					</div>
				</div>
				<div class="col-span-2 my-4"><label class="font-bold text-gray-800 mt-6 mb-4 block">---------------------------------------------------------------------------------</label></div>
				<div><label class="font-semibold text-gray-700">Length of Residency:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Valid ID Number:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Registered Voter:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Purpose of Request:</label><input class="w-full border border-gray-700 rounded-md px-3 py-6 mt-1" disabled></div>
			</form>
			<div class="flex justify-end"><button onclick="closeModal('modalCertificate')" class="bg-[#A2C4D9] mt-4 hover:bg-gray-400 text-gray-900 px-5 py-1.5 rounded-xl text-[12px] font-bold">CLOSE</button></div>
		</div>
	</div>
</div>

{{-- Modal 3: Indigency --}}
<div id="modalIndigency" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100001]">
	<div class="bg-gray-100 w-[750px] h-[620px] rounded-3xl overflow-hidden flex flex-col">
		<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl gap-3">
			<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 object-cover">
			<h1 class="text-white text-lg font-bold">Barangay Daang Bakal</h1>
		</div>
		<div class="px-8 py-5 flex-1 overflow-y-auto">
			<h2 class="text-xl font-bold mb-6 text-gray-900">REQUEST FOR INDIGENCY CLEARANCE</h2>
			<form class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
				<div><label class="font-semibold text-gray-700">Last Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">First Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Middle Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Suffix:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Age:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Date of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Place of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Gender:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Civil Status:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Citizenship:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div class="col-span-2 mt-4"><label class="font-semibold text-gray-700">Valid ID Attachment</label>
					<div class="mt-2 grid grid-cols-2 gap-4">
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-front w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Front of Valid ID</span>
						</button>
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-back w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Back of Valid ID</span>
						</button>
					</div>
				</div>
				<div class="col-span-2 my-4"><label class="font-bold text-gray-800 mt-6 mb-4 block">---------------------------------------------------------------------------------</label></div>
				<div><label class="font-semibold text-gray-700">Certificate of Being Indigent:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Other Purpose:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div class="col-span-2 mt-4 grid grid-cols-2 gap-4 items-start">
					
					{{-- INDIGENCY PROOF SECTION --}}
					<div>
						<label class="font-semibold text-gray-700 mb-2 block">Proof of Request</label>
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-proof-img w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Uploaded Photo/File</span>
						</button>
					</div>
					
					<div><label class="font-semibold text-gray-700 mb-2 block">Purpose of Request:</label><input class="w-full border border-gray-700 rounded-md px-3 py-12" disabled></div>
				</div>
			</form>
			<div class="flex justify-end"><button onclick="closeModal('modalIndigency')" class="bg-[#A2C4D9] mt-4 hover:bg-gray-400 text-gray-900 px-5 py-1.5 rounded-xl text-[12px] font-bold">CLOSE</button></div>
		</div>
	</div>
</div>

{{-- Modal 4: Residency --}}
<div id="modalResidency" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100001]">
	<div class="bg-gray-100 w-[750px] h-[620px] rounded-3xl overflow-hidden flex flex-col">
		<div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl gap-3">
			<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 object-cover">
			<h1 class="text-white text-lg font-bold">Barangay Daang Bakal</h1>
		</div>
		<div class="px-8 py-5 flex-1 overflow-y-auto">
			<h2 class="text-xl font-bold mb-6 text-gray-900">REQUEST FOR RESIDENCY</h2>
			<form class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
				<div><label class="font-semibold text-gray-700">Last Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">First Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Middle Name:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Suffix:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Age:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Date of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Place of Birth:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Gender:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Civil Status:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Citizenship:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div class="col-span-2 mt-4"><label class="font-semibold text-gray-700">Valid ID Attachment</label>
					<div class="mt-2 grid grid-cols-2 gap-4">
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-front w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Front of Valid ID</span>
						</button>
						<button type="button" class="border-2 border-dashed border-gray-500 rounded-xl py-6 flex flex-col items-center text-sm w-full bg-white overflow-hidden">
							<img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" class="js-id-back w-10 opacity-70 mb-2 object-contain transition-all duration-300">
							<span class="mt-2">Back of Valid ID</span>
						</button>
					</div>
				</div>
				<div class="col-span-2 my-4"><label class="font-bold text-gray-800 mt-6 mb-4 block">---------------------------------------------------------------------------------</label></div>
				<div><label class="font-semibold text-gray-700">Length of Residency:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Valid ID Number:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Registered Voter:</label><input class="w-full border border-gray-700 rounded-md px-3 py-1.5 mt-1" disabled></div>
				<div><label class="font-semibold text-gray-700">Purpose of Request:</label><input class="w-full border border-gray-700 rounded-md px-3 py-6 mt-1" disabled></div>
			</form>
			<div class="flex justify-end"><button onclick="closeModal('modalResidency')" class="bg-[#A2C4D9] mt-4 hover:bg-gray-400 text-gray-900 px-5 py-1.5 rounded-xl text-[12px] font-bold">CLOSE</button></div>
		</div>
	</div>
</div>

{{-- Modal 5: Process Confirmation --}}
<div id="inprogressModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-60">
	<div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 relative z-50 text-center">
		<div class="flex justify-center mb-4">
			<div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
				<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
				</svg>
			</div>
		</div>
		<h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">ACCEPT DOCUMENT REQUEST</h2>
		<p class="text-xs text-black text-center leading-relaxed mb-1">
			You are accepting the document request. This action cannot be undone. Once confirmed document request will be moved to "In Progress" status.
		</p>

		<form id="inprogressForm" method="POST" action="">
			@csrf
			@method('PUT')
			<input type="hidden" name="status" value="in progress">
			<div class="flex justify-center gap-5">
				<button type="button" onclick="closeInprogressModal()" class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
				<button type="submit" class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CONFIRM</button>
			</div>
		</form>
	</div>
</div>

{{-- Modal 6: Complete Confirmation --}}
<div id="completedModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-60">
	<div class="bg-gray-100 w-[480px] rounded-2xl shadow-xl p-10 relative z-50 text-center">
		<div class="flex justify-center mb-4">
			<div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
				<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
				</svg>
			</div>
		</div>
		<h2 class="font-extrabold text-xl mb-3 text-black tracking-wide">DOCUMENT REQUEST COMPLETION</h2>
		<p class="text-xs text-black text-center leading-relaxed mb-1">
			You have done the document request and now ready to pick up. Once confirmed document request will be moved to "Completed" status.
		</p>

		<form id="completedForm" method="POST" action="">
			@csrf
			@method('PUT')
			<input type="hidden" name="status" value="completed">
			<div class="flex justify-center gap-5">
				<button type="button" onclick="closeCompletedModal()" class="mt-7 bg-[#A2C4D9] hover:bg-blue-100 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CANCEL</button>
				<button type="submit" class="mt-7 bg-[#239549C7] hover:bg-green-400 px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">CONFIRM</button>
			</div>
		</form>
	</div>
</div>

<script>
// Open View Modal and Populate Data
function openModal(modalId, button) {
	const modal = document.getElementById(modalId);
	if(!modal) return;

	// 1. Get Data from Button attributes
	const d = button.dataset;

	// 2. Helper function to find input by Label text inside this specific modal
	const setField = (labelText, value) => {
		// Find all labels in this modal
		const labels = modal.querySelectorAll('label');
		labels.forEach(label => {
			// Check if label contains the text (case insensitive, trimmed)
			if (label.textContent.trim().includes(labelText)) {
				// Find the input/textarea immediately following the label
				const input = label.nextElementSibling; 
				
				// Safety check: ensure input exists and is an input/textarea field
				if (input && (input.tagName === 'INPUT' || input.tagName === 'TEXTAREA')) {
					// Handle null/undefined values gracefully
					input.value = (value && value !== 'undefined' && value !== 'null') ? value : '';
				}
			}
		});
	};

	// 3. Populate Fields
	setField('Last Name:', d.lname);
	setField('First Name:', d.fname);
	setField('Middle Name:', d.mname);
	setField('Suffix:', d.suffix);
	setField('Age:', d.age);
	setField('Date of Birth:', d.dob);
	setField('Place of Birth:', d.pob);
	setField('Gender:', d.gender);
	setField('Civil Status:', d.civil);
	setField('Citizenship:', d.citizenship);
	
	// --- Specific Data Fields ---
	// 🚀 FIX: Length of Residency (from parent table)
	setField('Length of Residency:', d.residency); 
	
	// 🚀 FIX: Valid ID Number (from parent table)
	setField('Valid ID Number:', d.validIdNo); 
	
	// 🚀 FIX: Registered Voter (from parent table)
	setField('Registered Voter:', d.voter); 
	
	// Purpose fields (Handles "Purpose of Request" and "Other Purpose" in Indigency)
	setField('Purpose of Request:', d.purpose);
	setField('Other Purpose:', d.purpose); 
	
	// Indigency specific text
	setField('Certificate of Being Indigent:', 'Indigency Request'); 

	// 4. Update Images Logic (Switch between Icon and Photo)
	const defaultIcon = "https://cdn-icons-png.flaticon.com/512/685/685655.png";
	
	// Select the specific images using the classes we added to the modal HTML
	const frontImg = modal.querySelector('.js-id-front');
	const backImg = modal.querySelector('.js-id-back');
	const proofImg = modal.querySelector('.js-proof-img'); // For Indigency Modal

	// Helper to toggle image styles
	const updateImage = (imgElement, imageSrc) => {
		if (!imgElement) return;

		if (imageSrc && imageSrc !== '') {
			// Show real photo
			imgElement.src = imageSrc;
			imgElement.classList.remove('w-10', 'opacity-70', 'mb-2'); 
			imgElement.classList.add('w-full', 'h-40', 'px-2', 'object-contain'); 
		} else {
			// Show default icon
			imgElement.src = defaultIcon;
			imgElement.classList.add('w-10', 'opacity-70', 'mb-2'); 
			imgElement.classList.remove('w-full', 'h-40', 'px-2', 'object-contain'); 
		}
	};

	updateImage(frontImg, d.idFront);
	updateImage(backImg, d.idBack);
	updateImage(proofImg, d.proof); // Indigency proof

	// 5. Show Modal
	modal.classList.remove('hidden');
}

function closeModal(id) {
	document.getElementById(id).classList.add('hidden');
}

// Open In Progress Modal
function openInprogressModal(requestId) {
	const modal = document.getElementById('inprogressModal');
	const form = document.getElementById('inprogressForm');
	// 🚨 WARNING: Update this to use the route() helper if possible for robustness!
	form.action = "/admin/documents/" + requestId + "/status";
	modal.classList.remove('hidden');
}
function closeInprogressModal() {
	document.getElementById('inprogressModal').classList.add('hidden');
}

// Open Completed Modal
function openCompletedModal(requestId) {
	const modal = document.getElementById('completedModal');
	const form = document.getElementById('completedForm');
	// 🚨 WARNING: Update this to use the route() helper if possible for robustness!
	form.action = "/admin/documents/" + requestId + "/status";
	modal.classList.remove('hidden');
}
function closeCompletedModal() {
	document.getElementById('completedModal').classList.add('hidden');
}
</script>
@endsection