<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('student.courses.show', $course) }}" class="text-blue-500 hover:underline mb-4 inline-block">
                ← Kembali ke Kursus
            </a>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-6 text-white">
                    <h1 class="text-3xl font-bold">{{ $content->title }}</h1>
                    <p class="mt-2">{{ $course->name }} • Materi {{ $content->order + 1 }} dari {{ $totalContents }}</p>
                </div>

                <div class="p-8">
                    <div class="mb-6">
                        <div class="flex justify-between text-sm mb-2">
                            <span>Progress: {{ $progress }}%</span>
                            <span>Selesai: {{ $completedContents }}/{{ $totalContents }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-green-500 h-3 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>

                    <div class="prose max-w-none mb-8">
                        {!! $content->body !!}
                    </div>

                    <div class="flex space-x-4">
                        @if(!$isCompleted)
                        <form method="POST" action="{{ route('student.progress.update', $content) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="bg-green-500 text-white px-8 py-3 rounded-lg hover:bg-green-600">
                                ✅ Tandai Selesai
                            </button>
                        </form>
                        @else
                        <span class="bg-green-100 text-green-800 px-8 py-3 rounded-lg font-semibold">✓ Sudah Selesai</span>
                        @endif

                        @if($nextContent)
                        <a href="{{ route('student.lesson.show', $nextContent) }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg hover:bg-blue-600">
                            Lanjutkan →
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
