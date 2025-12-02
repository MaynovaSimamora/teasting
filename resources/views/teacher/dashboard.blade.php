<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Teacher Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Selamat Datang, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-600 mb-6">Kursus yang kamu ajar: {{ auth()->user()->coursesAsTeacher->count() }}</p>
                    
                    <a href="{{ route('teacher.courses.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                        Kelola Kursus
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
