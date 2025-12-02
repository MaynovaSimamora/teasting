<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="mb-2"><strong>Nama:</strong> {{ $user->name }}</p>
                <p class="mb-4"><strong>Email:</strong> {{ $user->email }}</p>
                <p class="text-gray-500 text-sm">Halaman profil sederhana (boleh kamu kembangkan nanti).</p>
            </div>
        </div>
    </div>
</x-app-layout>
