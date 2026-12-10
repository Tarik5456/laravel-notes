<x-layout>
    <h1>Редагування</h1>
    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        @error('title') <p style="color:red">{{ $message }}</p> @enderror

        <select name="status">
            <option value="new" @selected($task->status == 'new')>Нове</option>
            <option value="done" @selected($task->status == 'done')>Виконано</option>
        </select>

        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}">
        @error('due_date') <p style="color:red">{{ $message }}</p> @enderror

        <button>Зберегти</button>
    </form>
</x-layout>
