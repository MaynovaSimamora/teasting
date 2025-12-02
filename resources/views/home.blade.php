<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Homepage
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Hero sederhana --}}
            <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">
                        Platform Kursus Daring
                    </h1>
                    <p class="text-gray-600">
                        Belajar bersama instruktur berpengalaman, pantau progres, dan selesaikan course dengan materi terstruktur.
                    </p>
                </div>
            </div>

            {{-- Search --}}
            <div class="bg-white shadow-sm sm:rounded-lg mb-4">
                <div class="p-4">
                    <form method="GET" action="{{ route('courses.index') }}">
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari kursus..."
                                    class="w-full px-4 py-2 rounded-md border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                >
                            </div>
                            <div>
                                <select
                                    name="category_id"
                                    class="w-full px-4 py-2 rounded-md border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                >
                                    <option value="">Semua Kategori</option>
                                    @isset($categories)
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Kursus Terpopuler --}}
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                        Kursus Terpopuler
                    </h2>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($popularCourses as $course)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $course->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $course->enrollments_count ?? 0 }} siswa
                                    </span>
                                </div>
                                <h3 class="text-sm font-semibold text-gray-900 mb-1">
                                    {{ $course->name }}
                                </h3>
                                <p class="text-xs text-gray-600 mb-3">
                                    {{ \Illuminate\Support\Str::limit($course->description, 80) }}
                                </p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500">
                                        {{ $course->teacher->name ?? 'Unknown' }}
                                    </span>
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">
                                        Lihat detail
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada kursus tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
