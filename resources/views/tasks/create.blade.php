<x-layout>
    <h1>Нове завдання</h1>
    <form method="POST" action="/tasks">
        @csrf
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Назва">
        @error('title') <p style="color:red">{{ $message }}</p> @enderror

        <select name="status">
            <option value="new">Нове</option>
            <option value="done">Виконано</option>
        </select>

        <input type="date" name="due_date" value="{{ old('due_date') }}">
        @error('due_date') <p style="color:red">{{ $message }}</p> @enderror

        <button>Зберегти</button>
    </form>
</x-layout>
