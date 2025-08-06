@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📋 My To-Do List</h1>

    <div class="mb-4">
        <a href="{{ route('tasks.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            ➕ Add New Task
        </a>
    </div>

    @if ($tasks->count() > 0)
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Title</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Description</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Importance</th>
                    <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Completed</th>
                    <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tasks as $task)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                        {{ $task->title }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $task->description }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $task->date }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 capitalize">
                        {{ $task->importance }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if ($task->is_completed)
                        <span class="inline-block px-2 py-1 text-sm bg-green-100 text-green-800 rounded-full">
                            ✅ Yes
                        </span>
                        @else
                        <span class="inline-block px-2 py-1 text-sm bg-red-100 text-red-800 rounded-full">
                            ❌ No
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('tasks.edit', $task->id) }}"
                            class="inline-block px-3 py-1 text-sm text-white bg-yellow-500 rounded hover:bg-yellow-600 transition">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                            class="inline-block"
                            onsubmit="return confirm('Are you sure you want to delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-1 text-sm text-white bg-red-600 rounded hover:bg-red-700 transition">
                                🗑️ Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-gray-600 mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
        <strong>No tasks found.</strong> Let's get productive! ➕ Add one.
    </div>
    @endif
</div>
@endsection