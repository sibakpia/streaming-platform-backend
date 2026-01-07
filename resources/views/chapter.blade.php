<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $materi['judul'] }} - {{ $chapter['judul'] }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Video -->
            @foreach($chapter['video'] as $video)
            <div class="mb-4">
                <video controls class="w-full rounded-md shadow">
                    <source src="{{ asset('storage/videos/' . $video) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            @endforeach

            <!-- File download -->
            @if(!empty($chapter['file']))
                @foreach($chapter['file'] as $file)
                <div class="mb-2">
                    <a href="{{ asset('storage/files/' . $file) }}" download
                       class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                       Download {{ $file }}
                    </a>
                </div>
                @endforeach
            @endif

            <!-- Navigation -->
            <div class="mt-4">
                <a href="{{ route('materi', $materi_id) }}" class="text-indigo-600 hover:underline">
                    ← Kembali ke Materi
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
