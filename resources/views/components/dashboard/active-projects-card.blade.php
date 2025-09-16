<div class="bg-gray-900 shadow rounded-lg p-4 w-full max-w-4xl mx-auto">
    <h2 class="text-lg font-semibold mb-3 text-gray-100 group relative">
        Active Projects

        <div class="inline-block float-right opacity-0 group-hover:opacity-100 transition-opacity duration-500 ease-in-out">
            <a href="{{ route('projects.create') }}"
            class="px-3 py-1 bg-gray-800 text-gray-400 rounded-lg hover:bg-gray-700 hover:text-gray-200 text-sm">
                Add Project
            </a>
        </div>
    </h2>

    @if($projects->isEmpty())
        <a href="{{ route('projects.create') }}"
           class="w-full block border-2 border-dashed border-gray-700 text-gray-400 text-center py-6 rounded-lg hover:bg-gray-800 hover:text-gray-200">
            + Let’s Create a Project
        </a>
    @else
        <div class="grid gap-4">
            @foreach($projects as $project)
                <div class="bg-gray-800 border border-gray-700 rounded-lg p-3 shadow-sm">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-medium text-gray-100">{{ $project->name }}</span>
                        <span class="text-sm text-gray-400">{{ $project->due_date?->format('M d, Y') }}</span>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-indigo-500 h-2 rounded-full"
                             style="width: {{ $project->progress ?? 0 }}%">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
