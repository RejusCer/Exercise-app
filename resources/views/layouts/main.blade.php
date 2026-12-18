<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/css/app.scss', "resources/js/app.js"])
    @endif

</head>

<body class="main-layout">
    <header class="sticky top-0 left-0 flex z-100  p-4 pb-10">
        <div class="flex w-full justify-between items-center z-50">
            <div>
                <h1>{{ $title ?: "Dashboard" }}</h1>
            </div>
            <div class="flex flex-row align-center items-center gap-4 ">
                <div>
                    Sveikas, {{ Auth::user()->name }}
                </div>
                @if (session('success'))
                    <p>{{ session('success') }}</p>
                @endif

                <form action="{{ route('users.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link-button">Atsijungti</button>
                </form>
            </div>
        </div>
        <div class="z-10 exe-dark-gray-bg absolute top-0 left-0 w-full h-full opacity-50"></div>
    </header>

    <div>
        @yield('content')
    </div>
</body>
</html>
