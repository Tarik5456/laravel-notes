<x-layout>
    <h1>Контакти</h1>

    <form method="POST" action="/contact">
        @csrf
        <input type="text" name="name" placeholder="Ваше ім'я">
        <button type="submit">Надіслати</button>
    </form>

    @if (session('name'))
        <p>Привіт, {{ session('name') }}!</p>
    @endif
</x-layout>
