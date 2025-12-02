<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-8">Semua Kursus</h1>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($courses as $course)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                    <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600"></div>
                    <div class="p-6">
                        <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">
                            {{ $course->category->name }}
                        </span>
                        <h3 class="mt-2 text-xl font-bold">{{ $course->name }}</h3>
                        <p class="mt-2 text-gray-600">{{ Str::limit($course->description, 100) }}</p>
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-500">{{ $course->teacher->name }}</div>
                            <a href="{{ route('courses.show', $course) }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                                Lihat
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-xl text-gray-500">Belum ada kursus</p>
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
