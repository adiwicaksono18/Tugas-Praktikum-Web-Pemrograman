@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">➕ Add New Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-2">Title</label>
            <input type="text" name="title" id="title"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                required>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" id="description" rows="4"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                required></textarea>
        </div>

        <div class="mb-4">
            <label for="date" class="block text-gray-700 font-medium mb-2">Date</label>
            <input type="date" name="date" id="date"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                required>
        </div>

        <div class="mb-4">
            <label for="importance" class="block text-gray-700 font-medium mb-2">Importance</label>
            <select name="importance" id="importance"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                required>
                <option value="important">Important</option>
                <option value="less important">Less Important</option>
                <option value="not important">Not Important</option>
            </select>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Save Task</button>
        </div>
    </form>
</div>
@endsection
