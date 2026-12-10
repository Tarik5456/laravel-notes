<x-layout title="Register">
    <form method="POST" action="/register" class="space-y-2">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="input">
        <x-error name="name" />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="input">
        <x-error name="email" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="input">
        <x-error name="password" />

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="input">

        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</x-layout>
