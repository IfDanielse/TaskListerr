@extends('layouts.app')

@section('content')
    <div class="bg-gray-800 p-6 rounded-xl shadow-md max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold text-white mb-6">Create New Project</h1>

        <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-200">Project Name</label>
                <input type="text" name="name" id="name" required
                       class="mt-1 block w-full px-3 py-2 bg-gray-900 border border-gray-700 rounded-md text-gray-100 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-200">Description</label>
                <textarea name="description" id="description" rows="4"
                          class="mt-1 block w-full px-3 py-2 bg-gray-900 border border-gray-700 rounded-md text-gray-100 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="columns-2">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-200">Start Date</label>
                    <input type="date" name="start_date" id="start_date"
                        class="mt-1 block w-full px-3 py-2 bg-gray-900 border border-gray-700 rounded-md text-gray-100 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        value="{{ old('start_date') }}">
                    @error('start_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-200">Due Date</label>
                    <input type="date" name="end_date" id="end_date"
                        class="mt-1 block w-full px-3 py-2 bg-gray-900 border border-gray-700 rounded-md text-gray-100 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        value="{{ old('end_date') }}">
                    @error('end_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>



            <div class="flex justify-end space-x-4">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 bg-gray-700 text-gray-200 rounded-md hover:bg-gray-600">Cancel</a>

                <x-form.button color="pink" type="submit">Submit</x-form.button>
            </div>
        </form>
    </div>
@endsection
