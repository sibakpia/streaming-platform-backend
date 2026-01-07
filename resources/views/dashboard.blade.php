<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Materi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            @foreach($materis as $id => $materi)
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $materi['judul'] }}</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">{{ $materi['caption'] }}</p>

                <!-- Link ke halaman materi -->
                <a href="{{ route('materi', $id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Lihat Materi
                </a>
            </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
