<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kursus Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($enrolledCourses as $course)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $course->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ $course->teacher->name }}</p>
                        
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progress</span>
                                <span>{{ $course->progress_percentage }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $course->progress_percentage }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('student.courses.show', $course) }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                            Lanjutkan
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 mb-4">Kamu belum terdaftar di kursus manapun</p>
                    <a href="{{ route('courses.index') }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg">
                        Cari Kursus
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
