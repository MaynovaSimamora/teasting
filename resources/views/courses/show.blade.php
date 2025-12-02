<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-xl overflow-hidden">
                <div class="h-64 bg-gradient-to-r from-blue-500 to-purple-600"></div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ $course->category->name }}</span>
                            <h1 class="text-4xl font-bold mt-2">{{ $course->name }}</h1>
                            <p class="text-gray-600 mt-2">Oleh: {{ $course->teacher->name }}</p>
                        </div>
                        @auth
                            @if(auth()->user()->isStudent())
                                @if($isEnrolled)
                                    <a href="{{ route('student.courses.show', $course) }}" class="bg-green-500 text-white px-6 py-3 rounded-lg">
                                        Lanjutkan Belajar
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                                            Daftar Sekarang
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg">
                                Login untuk Daftar
                            </a>
                        @endauth
                    </div>

                    <div class="prose max-w-none">
                        <h2>Tentang Kursus</h2>
                        <p>{{ $course->description }}</p>
                        
                        <h3>Durasi</h3>
                        <p>{{ $course->start_date->format('d M Y') }} - {{ $course->end_date->format('d M Y') }}</p>

                        <h3>Materi ({{ $course->contents->count() }} materi)</h3>
                        <ul>
                            @foreach($course->contents as $content)
                            <li>{{ $content->title }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
