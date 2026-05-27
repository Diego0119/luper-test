<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Tenant info banner --}}
            <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                <p class="text-indigo-800 text-sm font-medium">
                    Tenant: <span class="font-bold">{{ tenant('id') }}</span>
                    &nbsp;&mdash;&nbsp;
                    Logged in as: <span class="font-bold">{{ auth()->user()->email }}</span>
                </p>
            </div>

            {{-- Flash success --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg p-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- ========== NOTES COLUMN ========== --}}
                <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Notes</h3>

                    {{-- Create note form --}}
                    <form method="POST" action="{{ route('notes.store') }}">
                        @csrf
                        <div class="space-y-2">
                            <textarea
                                name="content"
                                rows="3"
                                placeholder="Write a note…"
                                maxlength="1000"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                required
                            >{{ old('content') }}</textarea>
                            @error('content')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                                Add Note
                            </button>
                        </div>
                    </form>

                    {{-- Notes list --}}
                    @if ($notes->isEmpty())
                        <p class="text-gray-400 text-sm italic">No notes yet.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach ($notes as $note)
                                <li class="flex items-start justify-between bg-gray-50 rounded-md p-3">
                                    <p class="text-sm text-gray-800 whitespace-pre-wrap break-words flex-1 mr-3">{{ $note->content }}</p>
                                    <form method="POST" action="{{ route('notes.destroy', $note) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Delete this note?')"
                                            class="text-red-500 hover:text-red-700 text-xs font-medium shrink-0">
                                            Delete
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- ========== FILES COLUMN ========== --}}
                <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Files</h3>

                    {{-- Upload form --}}
                    <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-2">
                            <input
                                type="file"
                                name="file"
                                required
                                class="block w-full text-sm text-gray-600
                                       file:mr-3 file:py-2 file:px-4
                                       file:rounded-md file:border-0
                                       file:text-sm file:font-medium
                                       file:bg-indigo-50 file:text-indigo-700
                                       hover:file:bg-indigo-100"
                            />
                            @error('file')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                                Upload File
                            </button>
                        </div>
                    </form>

                    {{-- Files list --}}
                    @if ($files->isEmpty())
                        <p class="text-gray-400 text-sm italic">No files uploaded yet.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach ($files as $file)
                                <li class="flex items-center justify-between bg-gray-50 rounded-md p-3">
                                    <div class="flex-1 mr-3 min-w-0">
                                        <p class="text-sm text-gray-800 font-medium truncate">{{ $file->original_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $file->size_formatted }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ route('files.download', $file) }}"
                                            class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">
                                            Download
                                        </a>
                                        <form method="POST" action="{{ route('files.destroy', $file) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Delete this file?')"
                                                class="text-red-500 hover:text-red-700 text-xs font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

            </div>{{-- /grid --}}
        </div>
    </div>
</x-app-layout>
