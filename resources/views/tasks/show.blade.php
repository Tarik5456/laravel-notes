<x-layout>
    <h1>{{ $task->title }}</h1>
    <p>Статус: {{ $task->status }}</p>
    <p>Термін: {{ $task->due_date }}</p>
    <a href="/tasks">Назад</a>
</x-layout>
