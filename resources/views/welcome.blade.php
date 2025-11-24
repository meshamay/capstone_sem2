<div class="container mx-auto py-12 px-4">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-800 tracking-wide uppercase">Announcements</h2>
        <div class="w-24 h-1 bg-blue-900 mx-auto mt-2"></div>
    </div>

    @if($announcements->isEmpty())
        <div class="text-center text-gray-500 py-8">
            <p>There are no ongoing announcements at this time.</p>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($announcements as $announcement)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-900 hover:shadow-xl transition duration-300">
                    <div class="p-6">
                        <div class="text-sm text-blue-600 mb-2 font-semibold">
                            {{ $announcement->start_date->format('M d, Y') }} - {{ $announcement->end_date->format('M d, Y') }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $announcement->title }}</h3>
                        <p class="text-gray-600 text-sm line-clamp-3">
                            {{ $announcement->content }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>