<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Users -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-3xl font-bold text-blue-600">
                            {{ \App\Models\User::count() }}
                        </div>
                        <div class="text-sm text-gray-500 mt-2">Total Users</div>
                    </div>
                </div>

                <!-- Total Courses -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-3xl font-bold text-green-600">
                            {{ \App\Models\Course::count() }}
                        </div>
                        <div class="text-sm text-gray-500 mt-2">Total Courses</div>
                    </div>
                </div>

                <!-- Total Enrollments -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-3xl font-bold text-purple-600">
                            {{ \App\Models\Enrollment::count() }}
                        </div>
                        <div class="text-sm text-gray-500 mt-2">Total Enrollments</div>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.users.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Manage Users
                        </a>
                        <a href="{{ route('admin.courses.index') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                            Manage Courses
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                            Manage Categories
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
