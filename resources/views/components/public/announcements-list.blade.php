@props(['announcements'])


<section id="announcements" class="bg-white py-12 px-4 font-sans text-slate-900">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-barlow text-3xl md:text-4xl font-black text-center mb-8 tracking-tight uppercase">
            ANNOUNCEMENTS
        </h2>


    <div class="flex items-center gap-3 mb-8">
    <!-- Icon -->
    <div class="flex justify-center items-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3212/3212803.png"
             alt="Announcements"
             class="w-10 h-11 object-contain">  <!-- Smaller & matches search bar -->
    </div>

    <!-- Search Bar -->
    <div class="flex-grow">
        <form action="" method="GET" class="relative w-full">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>

            <input type="text" name="search" placeholder="Search..."
                class="w-full h-10 pl-10 pr-4 text-sm text-gray-700 bg-white border 
                       border-gray-300 rounded-lg focus:outline-none focus:ring-2 
                       focus:ring-slate-400 focus:border-transparent placeholder-gray-400 shadow-sm">
        </form>
    </div>
</div>



        <div class="flex gap-7 mb-4">
            <div class="w-20 md:w-24 flex-shrink-0 flex justify-center">
                <a href="#"
                    class="inline-block border-b-2 border-black font-bold text-xs tracking-wider pb-0.5 uppercase text-black">
                    ALL
                </a>
            </div>
            <div class="flex-grow border-b border-transparent"></div>
        </div>


        <div class="space-y-0">
            @foreach($announcements as $announcement)
                <div class="flex gap-4 group">


                    <div class="w-20 md:w-24 flex-shrink-0 text-right pt-1">
                        @php
                            $createdDate = \Carbon\Carbon::parse($announcement->created_at);
                            $endDate = isset($announcement->end_date) ? \Carbon\Carbon::parse($announcement->end_date) : null;
                           
                            $isExpired = $endDate && $endDate->isPast();
                        @endphp
                        <div class="font-bold text-lg md:text-xl uppercase leading-none text-black font-barlow {{ $isExpired ? 'opacity-50' : '' }}">
                            {{ $createdDate->format('M d') }}
                        </div>
                    </div>


                    <div class="flex-grow border-l-2 border-gray-300 pl-5 pb-8 relative">
                        <h3 class="text-lg md:text-xl font-bold uppercase text-black mb-1 leading-tight font-barlow {{ $isExpired ? 'opacity-60 decoration-slate-400' : '' }}">
                            {{ $announcement->title }}
                        </h3>


                        <div class="mb-2">
                            @if($isExpired)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800 border border-red-200">
                                    🔴 EXPIRED: {{ $endDate->format('M d, Y') }}
                                </span>
                            @elseif($endDate)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800 border border-green-200">
                                    🟢 VALID UNTIL: {{ $endDate->format('M d, Y') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                    ∞ NO EXPIRATION
                                </span>
                            @endif
                        </div>


                        <p class="text-xs md:text-sm text-gray-700 leading-relaxed font-sans {{ $isExpired ? 'opacity-60' : '' }}">
                            {{ Str::limit($announcement->content, 200) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>


        <div class="mt-4 text-center text-xs md:text-sm text-gray-800 font-sans">
            Para sa karagdagang mga update, bisitahin lamang ang Opisyal na Facebook Page ng Barangay Daang Bakal!
        </div>


    </div>
</section>