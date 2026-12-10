<!DOCTYPE html>
<html lang="uk" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій сайт</title>

    @vite(['resources/scss/reset.scss', 'resources/css/app.css'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="navbar bg-base-200">
        <a href="/about" class="btn btn-ghost">Про нас</a>
        <a href="/contact" class="btn btn-ghost">Контакти</a>
        <a href="/notes" class="btn btn-ghost">Notes</a>

    @guest
        <a href="/login" class="btn btn-ghost">Log In</a>
        <a href="/register" class="btn btn-ghost">Register</a>
    @endguest

    @auth
        <form method="POST" action="/logout">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-ghost">Log Out</button>
        </form>
    @endauth
    </div>


    <main class="max-w-3xl mx-auto p-6">
        {{ $slot }}
    </main>
</body>
</html>
