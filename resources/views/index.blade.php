@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6 flex items-center gap-2">
        📝 My To-Do List
    </h1>

    <a href="{{ route('tasks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-4 inline-block">
        + Add New Task
    </a>

    <div class="bg-white shadow-md rounded p-4">
        <table class="w-full text-left table-auto">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2">Title</th>
                    <th class="px-4 py-2">Description</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Importance</th>
                    <th class="px-4 py-2">Completed</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $task->title }}</td>
                    <td class="px-4 py-2">{{ $task->description }}</td>
                    <td class="px-4 py-2">{{ $task->date }}</td>
                    <td class="px-4 py-2 capitalize">{{ $task->importance }}</td>
                    <td class="px-4 py-2">
                        @if ($task->is_completed)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">✔ Yes</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">❌ No</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm inline-flex items-center">
                            ✏ Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm inline-flex items-center">
                                🗑 Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection