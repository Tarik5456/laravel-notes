<x-layout>
    <h1>Завдання</h1>
    <a href="/tasks/create">Нове завдання</a>

    @foreach ($tasks as $task)
        <p>
            <b>{{ $task->title }}</b> | {{ $task->status }} | {{ $task->due_date }}
            <a href="/tasks/{{ $task->id }}">Показати</a>
            <a href="/tasks/{{ $task->id }}/edit">Змінити</a>
        </p>
        <form method="POST" action="/tasks/{{ $task->id }}">
            @csrf
            @method('DELETE')
            <button>Видалити</button>
        </form>
        <hr>
    @endforeach
</x-layout>
