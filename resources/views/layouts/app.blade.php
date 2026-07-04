<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'ToDo App')</title>
    @vite("./resources/css/app.css")
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="min-h-screen bg-gray-50">
    <nav class="flex items-center justify-between px-6 py-3 text-white bg-purple-700">
        <a href="{{ auth()->check() ? route('todos.index') : route('login') }}" class="text-xl font-bold">ToDo App</a>
        <div class="flex items-center gap-4">
            @auth
                <span class="text-sm">سلام، {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1 bg-purple-900 rounded-lg hover:bg-purple-800">
                        خروج
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">ورود</a>
                <a href="{{ route('register') }}" class="hover:underline">ثبت‌نام</a>
            @endauth
        </div>
    </nav>

    <main>
        @if (session('status'))
            <div class="max-w-2xl p-3 mx-auto mt-4 text-green-800 bg-green-100 border border-green-300 rounded">
                @switch(session('status'))
                    @case('created')
                        تسک با موفقیت اضافه شد.
                        @break
                    @case('updated')
                        تسک با موفقیت ویرایش شد.
                        @break
                    @case('deleted')
                        تسک حذف شد.
                        @break
                    @default
                        {{ session('status') }}
                @endswitch
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
