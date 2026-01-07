<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $materi['judul'] }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <p class="text-gray-700 dark:text-gray-200 mb-4">{{ $materi['materi'] }}</p>

            <h3 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Daftar Chapter</h3>
            <ul class="space-y-2">
                @foreach($materi['chapters'] as $chapter_id => $chapter)
                <li class="flex justify-between items-center bg-gray-100 dark:bg-gray-700 p-4 rounded">
                    <span>{{ $chapter['judul'] }}</span>
                    <a href="{{ route('chapter', ['materi_id' => $id, 'chapter_id' => $chapter_id]) }}" 
                       class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                       Buka Chapter
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
