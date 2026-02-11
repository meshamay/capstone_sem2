@props(['announcements'])


<section id="announcements" class="relative bg-gradient-to-b from-slate-50 via-white to-slate-50 pt-12 sm:pt-20 md:pt-32 pb-12 sm:pb-16 md:pb-24 px-3 sm:px-4 font-sans text-slate-900 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03]">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, #0052CC 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-8 sm:mb-10 md:mb-12 lg:mb-16">
            <h2 class="font-barlow font-black text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight text-[#0052CC] mb-2 sm:mb-3 md:mb-4">
                ANNOUNCEMENTS
            </h2>
            <div class="w-16 sm:w-20 md:w-24 h-1 md:h-1.5 bg-gradient-to-r from-[#0052CC] via-[#1565C0] to-[#FFD700] mx-auto rounded-full mb-3 sm:mb-4 md:mb-6"></div>
            <p class="text-slate-600 text-xs sm:text-sm md:text-base lg:text-base font-light max-w-2xl mx-auto leading-relaxed px-2 sm:px-4">Stay informed with the latest news and updates from Barangay Daang Bakal</p>
        </div>

        @php
            $activeAnnouncements = $announcements->filter(function ($announcement) {
                $endDate = isset($announcement->end_date) ? \Carbon\Carbon::parse($announcement->end_date) : null;

                return !$endDate || !$endDate->isPast();
            });
        @endphp

        @if($activeAnnouncements->count())
            <!-- Announcements Carousel -->
            <div class="relative">
                <div class="hidden sm:flex absolute inset-y-0 left-0 items-center pl-1 sm:-left-6 z-10">
                    <button id="announcements-carousel-prev" type="button" class="p-2 md:p-3 rounded-full bg-white shadow-lg hover:shadow-xl text-[#0052CC] hover:bg-blue-50 border-2 border-blue-100 transition-all duration-300 hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 md:h-5 w-4 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <div class="hidden sm:flex absolute inset-y-0 right-0 items-center pr-1 sm:-right-6 z-10">
                    <button id="announcements-carousel-next" type="button" class="p-2 md:p-3 rounded-full bg-white shadow-lg hover:shadow-xl text-[#0052CC] hover:bg-blue-50 border-2 border-blue-100 transition-all duration-300 hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 md:h-5 w-4 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <div id="announcements-carousel" class="overflow-x-auto no-scrollbar px-3 sm:px-4 md:px-12">
                    <div class="flex gap-3 sm:gap-4 md:gap-6 lg:gap-8 py-4 px-2 md:px-6 {{ $activeAnnouncements->count() === 1 ? 'justify-center' : '' }}">
                        @foreach($activeAnnouncements as $announcement)
                            @php
                                $createdDate = \Carbon\Carbon::parse($announcement->created_at);
                                $endDate = isset($announcement->end_date) ? \Carbon\Carbon::parse($announcement->end_date) : null;
                            @endphp
                            
                            <div class="flex-shrink-0 w-full max-w-2xl">
                                <div class="group h-full w-full bg-white/90 backdrop-blur-sm shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-100 hover:-translate-y-1 ring-1 ring-transparent hover:ring-blue-100">
                    <!-- Gradient Header -->
                    <div class="relative h-1 bg-gradient-to-r from-[#0052CC] via-[#1565C0] to-[#0D47A1]"></div>
                    
                    <div class="p-5 md:p-7">
                        <!-- Date & Status -->
                        <div class="flex items-start justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="bg-white rounded-xl p-4 border border-blue-100 shadow-sm">
                                    <div class="text-4xl font-black text-[#0052CC] font-barlow leading-none">{{ $createdDate->format('d') }}</div>
                                    <div class="text-sm text-blue-600 font-bold uppercase tracking-wider mt-1">{{ $createdDate->format('M') }}</div>
                                </div>
                            </div>
                            
                            @if($endDate)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-green-50 text-green-600 border border-green-200">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                                    ACTIVE
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5"></span>
                                    ONGOING
                                </span>
                            @endif
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 mb-3 leading-tight group-hover:text-[#0052CC] transition-colors line-clamp-2 font-barlow">
                            {{ $announcement->title }}
                        </h3>
                        
                        <!-- Content Preview -->
                        <p class="text-xs md:text-sm text-slate-600 leading-relaxed mb-5 line-clamp-3">
                            {{ Str::limit($announcement->content, 150) }}
                        </p>
                        
                        <!-- Expiration Info -->
                        @if($endDate)
                            <div class="flex items-center gap-2 text-xs text-slate-500 mb-5 pb-5 border-t border-slate-100 pt-5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="font-semibold">Valid until:</span> 
                                <span class="text-slate-700 font-medium">{{ $endDate->format('M d, Y') }}</span>
                            </div>
                        @endif
                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="text-center text-slate-600 text-base sm:text-lg">No active announcements available.</div>
        @endif
        
        <!-- Footer Text -->
        <div class="mt-12 md:mt-16 text-center px-4">
            <a href="https://www.facebook.com/share/1C1z18ud4n/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 md:gap-3 px-4 md:px-6 py-2 md:py-3 bg-white rounded-full shadow-md border border-slate-200 hover:shadow-lg hover:border-blue-300 transition-all duration-300">
                <svg class="w-4 md:w-5 h-4 md:h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <p class="text-xs md:text-sm text-slate-600 font-medium">For more updates, visit the <span class="font-bold text-slate-900">Official Facebook Page</span> of Barangay Daang Bakal</p>
            </a>
        </div>
    </div>
</section>

<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    (function() {
        const container = document.getElementById('announcements-carousel');
        const prev = document.getElementById('announcements-carousel-prev');
        const next = document.getElementById('announcements-carousel-next');

        if (!container || !prev || !next) return;

        const scrollByAmount = () => Math.max(container.clientWidth * 0.7, 280);

        prev.addEventListener('click', () => {
            container.scrollBy({ left: -scrollByAmount(), behavior: 'smooth' });
        });

        next.addEventListener('click', () => {
            container.scrollBy({ left: scrollByAmount(), behavior: 'smooth' });
        });
    })();
</script>