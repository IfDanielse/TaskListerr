<div class="bg-gray-800 p-4 rounded-xl shadow-md">
    <h2 class="text-xl font-semibold text-white mb-4">Active Tasks</h2>

    <div class="space-y-3">
        @foreach ($tasks as $task)
            @php
                $statusClass = match($task['status']) {
                    'overdue' => 'bg-red-500 text-white',
                    'due-soon' => 'bg-yellow-500 text-gray-900',
                    default => 'bg-green-500 text-white'
                };
            @endphp

            <div class="flex justify-between items-center bg-gray-900 p-3 rounded-lg">
                <span class="text-gray-200">{{ $task['title'] }}</span>
                <span class="px-2 py-1 text-xs rounded {{ $statusClass }}">
                    {{ ucfirst($task['status']) }}
                </span>
            </div>
        @endforeach
    </div>
</div>
