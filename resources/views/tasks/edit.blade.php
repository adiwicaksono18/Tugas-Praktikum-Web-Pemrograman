@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Tugas</h1>

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $task->description) }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-1">Date</label>
            <input type="date" name="date" value="{{ old('date', $task->date) }}" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block font-medium mb-1">Level of Importance</label>
            <select name="importance" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Pilih</option>
                <option value="less important" {{ old('importance', $task->importance) == 'less important' ? 'selected' : '' }}>less important</option>
                <option value="important" {{ old('importance', $task->importance) == 'important' ? 'selected' : '' }}>important</option>
                <option value="very important" {{ old('importance', $task->importance) == 'very important' ? 'selected' : '' }}>very important</option>
            </select>

        </div>

        <div class="flex items-center">
            <input type="checkbox" name="completed" {{ old('completed', $task->completed) ? 'checked' : '' }} class="mr-2">
            <label for="completed">Selesai</label>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('tasks.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection