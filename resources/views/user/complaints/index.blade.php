@extends('admin.layouts.app', ['title' => 'Complaints'])

@section('content')
{{-- Assuming $stats is passed from the controller with keys: 'pending', 'processing', 'completed' --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6 justify-center w-full">
  <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['pending'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">PENDING</p>
  </div>
  <div class="p-4 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['processing'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">IN PROGRESS</p>
  </div>
  <div class="p-5 rounded-lg shadow-md" style="background-color: #EBF0F4;">
      <p class="text-3xl font-bold text-black">{{ $stats['completed'] ?? 0 }}</p>
      <p class="text-medium font-semibold text-black mt-1">COMPLETED</p>
  </div>
</div>

<div class="flex justify-between items-center mb-5 relative">
  <h3 class="text-lg font-bold text-gray-800">List of Complaints</h3> 
  <button id="addButton" class="bg-[#A2C4D9] text-black px-4 py-1 text-sm rounded-md font-semibold hover:bg-[#cbd4e0]" onclick="openModal('modalGeneralComplaint')">
    File a Complaint +
  </button>
</div>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
<table class="table table-zebra w-full text-md border-collapse">
<thead style="background-color: #134573; color: white;">
  <tr class="text-sm whitespace-nowrap">
        <th class="px-4 py-2 border-b border-gray-200">TRANSACTION ID</th>
        <th class="px-4 py-2 border-b border-gray-200">LAST NAME</th>
        <th class="px-4 py-2 border-b border-gray-200">FIRST NAME</th>
        <th class="px-4 py-2 border-b border-gray-200">COMPLAINT TYPE</th>
        <th class="px-4 py-2 border-b border-gray-200">DATE FILED</th>
        <th class="px-4 py-2 border-b border-gray-200">DATE RESOLVE</th>
        <th class="px-4 py-2 border-b border-gray-200">STATUS</th>
      </tr>
    </thead>
    <tbody>
      {{-- Assuming $complaints is passed from the controller --}}
      @forelse ($complaints ?? [] as $complaint)
      <tr class="text-sm font-thin text-center hover:bg-gray-50">
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->tracking_number ?? 'N/A' }}</td>
        {{-- Assuming the complaint has a relationship with the user who filed it --}}
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->user->last_name ?? 'N/A' }}</td>
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->user->first_name ?? 'N/A' }}</td>
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->complaint_type ?? 'N/A' }}</td>
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->created_at->format('m/d/Y') }}</td>
        <td class="px-4 py-2 border-b border-gray-200">{{ $complaint->resolved_at ? $complaint->resolved_at->format('m/d/Y') : '--/--/----' }}</td>
        <td class="px-4 py-2 border-b border-gray-200">
            @if($complaint->status == 'pending')
                <span class="text-yellow-600 font-bold uppercase">Pending</span>
            @elseif($complaint->status == 'in progress')
                <span class="text-blue-600 font-bold uppercase">In Progress</span>
            @elseif($complaint->status == 'completed')
                <span class="text-green-600 font-bold uppercase">Completed</span>
            @else
                <span class="text-gray-600 font-bold uppercase">{{ $complaint->status ?? 'N/A' }}</span>
            @endif
        </td>
      </tr>
      @empty
      <tr>
          <td colspan="7" class="text-center py-6 text-gray-500">No complaints have been filed yet.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="flex justify-end mt-40">
<a href="{{ route('home') }}">
<button class="bg-[#A2C4D9] hover:bg-[#94B8CC] text-xs text-black font-extrabold px-6 py-1.5 rounded-md transition-all duration-200 shadow-sm">
BACK
</button>
</a>
</div>

<div id="modalGeneralComplaint" class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black/40 backdrop-blur-sm">
<div class="bg-gray-100 w-[520px] rounded-3xl overflow-hidden flex flex-col pointer-events-auto">
  <div class="bg-[#2e5478] flex items-center px-4 py-3 rounded-t-3xl">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxqDxTyUPRaADhPEUlOlFYUnvFckf-ruIw5Q&sg" class="w-10 h-10 rounded-full border-2 border-white object-cover mr-3">
    <h1 class="text-white font-sans font-bold">Barangay Daang Bakal</h1>
  </div>
  <div class="px-8 py-6 flex-1 overflow-y-auto">
    <h2 class="text-center text-lg font-bold text-gray-800 mb-6 tracking-wide">
      GENERAL COMPLAINT FORM
    </h2>
    <form class="space-y-4">
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Incident Date:</label>
        <input type="date" class="w-[60%] border border-black rounded-sm px-3 py-1 text-sm focus:ring-blue-500 focus:outline-none bg-white">
      </div>
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Incident Time:</label>
        <input type="time" class="w-[60%] border border-black rounded-sm px-3 py-1 text-sm focus:ring-blue-500 focus:outline-none bg-white">
      </div>
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Defendant's Name:</label>
        <input type="text" placeholder="" class="w-[60%] border border-black rounded-sm px-3 py-1 text-sm focus:ring-blue-500 focus:outline-none bg-white">
      </div>
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Defendant's Address:</label>
        <input type="text" class="w-[60%] border border-black rounded-sm px-3 py-1 text-sm focus:ring-blue-500 focus:outline-none bg-white">
      </div>
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Level of Urgency:</label>
        <select id="levelOfUrgency" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-400"
          onchange="this.classList.remove('text-gray-400'); this.classList.add('text-gray-900');">
          <option value="" disabled selected hidden>Select</option>
          <option value="normal">Low(Non-urgent)</option>
          <option value="moderate">Medium(Normal)</option>
          <option value="priority">High(Urgent)</option>
        </select>
      </div>
      <div class="flex items-center justify-between">
        <label for="description" class="text-sm font-medium text-gray-800 w-[45%]">Types of Complaints:</label>
        <select id="description" name="description" class="w-[60%] border border-black rounded-sm px-3 py-1.5 text-sm text-gray-400"
          onchange="toggleSpecifyField(); this.classList.remove('text-gray-400'); this.classList.add('text-gray-900');">
          <option value="" disabled selected hidden>Types of Complaints</option>
          <option value="Community Issues">Community Issues (e.g., noise, garbage, vandalism etc.)</option>
          <option value="Minor Fights">Physical Harrasments (e.g., Unwanted touching, punching, hitting etc.)</option>
          <option value="Neighbor Disputes">Neighbor Disputes (e.g., arguments, boundary issues, property damage etc.)</option>
          <option value="Money Problems">Money Problems (e.g., unpaid debts, rent issues, loan disputes etc.)</option>
          <option value="Minor Fights">Misbehavior  (e.g., insults, verbal arguing or shouting, bullying etc.)</option>
          <option value="Others">Others (please specify)</option>
        </select>
      </div>
      <div id="specifyField" class="hidden mt-1.5 ml-[45%] w-[55%]">
        <input type="text" id="specifyInput" name="specifyInput" class="border-b border-gray-400 focus:border-black w-full outline-none transition-all duration-300" placeholder="Please specify..." onfocus="removePlaceholder()" onblur="restorePlaceholder()">
      </div>
      <div class="flex items-center justify-between">
        <label class="text-sm font-medium text-gray-800 w-[45%]">Complaint Statement:</label>
        <textarea placeholder="" class="w-[60%] border border-black rounded-sm px-3 py-1 text-sm resize-none focus:ring-blue-500 focus:outline-none h-22 bg-white"></textarea>
      </div>
    <br>
      <div class="flex items-start mt-2">
        <input type="checkbox" class="mt-0.8 mr-2 border-gray-400 rounded">
        <label class="text-[10px] text-gray-600 leading-snug">I certify that the information provided above is accurate and complete to the best of my knowledge.</label>
      </div>
    </form>
  </div>
<div class="flex justify-end gap-3 bg-gray-100 px-8 py-3 rounded-b-2xl mb-3">
  <button type="button" onclick="closeModal('modalGeneralComplaint')" 
          class="bg-[#A2C4D9] hover:bg-gray-400 text-gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">CANCEL</button>
  <button type="button" onclick="submitRequest('modalGeneralComplaint')" 
          class="bg-green-600 hover:bg-green-700 gray-900 px-4 py-1.5 rounded-md text-[10px] font-bold">SUBMIT</button>
  </div>
</div>
</div>
</div>

<div id="successModal" class="hidden fixed inset-0 bg-black/30 backdrop-blur-none flex items-center justify-center z-50">
<div class="bg-[#DDE1E5] w-[480px] rounded-2xl shadow-xl p-10 relative z-50 text-center">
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
    Barangay officials will review your complaint and get back to you as soon as possible.
    Expect an initial response within 24-48 hours.
  </p>
  <button onclick="closeSuccessModal()" 
          class="mt-7 bg-[#A2C4D9] hover:bg-[#94B8CC] px-7 py-1 rounded-2xl text-sm font-semibold text-black transition">
    CLOSE
  </button>
</div>
</div>

<script>
function openModal(id) {
  document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
  document.getElementById(id).classList.add('hidden');
}
function submitRequest(modalId) {
  closeModal(modalId);
  document.getElementById("successModal").classList.remove("hidden");
}
function closeSuccessModal() {
  document.getElementById("successModal").classList.add("hidden");
}
function toggleSpecifyField() {
  const select = document.getElementById('description');
  const specify = document.getElementById('specifyField');
  specify.classList.toggle('hidden', select.value !== 'Others');
}
function removePlaceholder() {
  document.getElementById('specifyInput').placeholder = '';
}
function restorePlaceholder() {
  document.getElementById('specifyInput').placeholder = 'Please specify...';
}
</script>

@endsection