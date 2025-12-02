<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold mb-6">{{ $course->name }}</h1>
                
                <div class="space-y-4">
                    @foreach($course->contents as $content)
                    <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                        <div class="flex items-center">
                            @if(isset($progressData[$content->id]) && $progressData[$content->id])
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-gray-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16z"/>
                                </svg>
                            @endif
                            <div>
                                <h3 class="font-semibold">{{ $content->title }}</h3>
                            </div>
                        </div>
                        <a href="{{ route('student.lesson.show', $content) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Buka
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
