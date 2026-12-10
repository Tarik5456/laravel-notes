<x-layout title="Log In">
    <form method="POST" action="/login" class="space-y-2">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="input">
        <x-error name="email" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="input">
        <x-error name="password" />

        <button type="submit" class="btn btn-primary">Log In</button>
    </form>
</x-layout>
