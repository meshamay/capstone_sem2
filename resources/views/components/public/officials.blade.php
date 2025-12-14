<section id="officials" class="bg-[#bfd6e7] py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="text-center">
            <h2 class="font-barlow font-black text-4xl md:text-5xl uppercase tracking-tight mb-10 text-black">
                BARANGAY OFFICIALS
            </h2>
        </div>

        @php
            $captain = $officials->first(function ($o) {
                return strcasecmp($o->position, 'Barangay Captain') === 0 || strcasecmp($o->position, 'Punong Barangay') === 0;
            });
            $others = $officials->filter(function ($o) use ($captain) {
                if (!$captain) {
                    return true;
                }

                return $o->id !== $captain->id;
            });
        @endphp

        @if($captain)
            @php
                $captainPhoto = $captain->photo_path
                    ? asset('storage/'.$captain->photo_path)
                    : 'https://via.placeholder.com/400x400.png?text=No+Photo';
            @endphp
            <div class="flex justify-center mb-8">
                <div class="bg-white rounded-lg shadow-md overflow-hidden w-60">
                    <div class="h-60 bg-gray-100 flex items-end justify-center">
                        <img src="{{ $captainPhoto }}" alt="{{ $captain->first_name }} {{ $captain->last_name }}"
                             class="h-full w-full object-contain">
                    </div>
                    <div class="p-3">
                        <h3 class="font-barlow font-bold text-lg text-black uppercase mb-0.5">
                            {{ $captain->first_name }} {{ $captain->middle_initial }} {{ $captain->last_name }}
                        </h3>
                        <p class="font-sans text-[10px] font-medium text-gray-600 uppercase tracking-wider">Barangay Captain</p>
                    </div>
                </div>
            </div>
        @endif

        @if($others->count())
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-1 sm:-left-4">
                    <button id="officials-carousel-prev" type="button" class="p-2 rounded-full bg-white shadow hover:bg-gray-100 text-gray-700 hover:text-black border border-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <div class="absolute inset-y-0 right-0 flex items-center pr-1 sm:-right-4">
                    <button id="officials-carousel-next" type="button" class="p-2 rounded-full bg-white shadow hover:bg-gray-100 text-gray-700 hover:text-black border border-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <div id="officials-carousel" class="overflow-x-auto no-scrollbar px-12">
                    <div class="flex gap-4 py-2 px-6">
                        @foreach($others as $official)
                            @php
                                $photo = $official->photo_path
                                    ? asset('storage/'.$official->photo_path)
                                    : 'https://via.placeholder.com/400x400.png?text=No+Photo';
                            @endphp
                            <div class="flex-shrink-0 w-60">
                                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:-translate-y-1 transition-transform">
                                    <div class="h-48 bg-gray-100">
                                        <img src="{{ $photo }}" alt="{{ $official->first_name }} {{ $official->last_name }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-3">
                                        <h3 class="font-barlow font-bold text-sm text-black uppercase leading-tight">
                                            {{ $official->first_name }} {{ $official->middle_initial }} {{ $official->last_name }}
                                        </h3>
                                        <p class="font-sans text-[10px] font-medium text-gray-600 uppercase mt-1">{{ $official->position }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif(!$captain)
            <div class="text-center text-gray-600">No officials available.</div>
        @endif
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
        const container = document.getElementById('officials-carousel');
        const prev = document.getElementById('officials-carousel-prev');
        const next = document.getElementById('officials-carousel-next');

        if (!container || !prev || !next) return;

        const scrollByAmount = () => Math.max(container.clientWidth * 0.7, 240);

        prev.addEventListener('click', () => {
            container.scrollBy({ left: -scrollByAmount(), behavior: 'smooth' });
        });

        next.addEventListener('click', () => {
            container.scrollBy({ left: scrollByAmount(), behavior: 'smooth' });
        });
    })();
</script>