@php
    $linkClasses = 'block rounded-md px-3 py-2 text-sm text-gray-200 transition hover:bg-gray-800 hover:text-white';
@endphp

<aside class="w-full bg-gray-900 p-5 text-gray-100 md:w-64 md:shrink-0">
    <div class="mb-6 text-xl font-bold text-white">
        Task Manager
    </div>
    <nav class="space-y-1">
        @auth
        <a href="{{ route('tasks.index') }}" class="{{ $linkClasses }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}" class="{{ $linkClasses }}">
            Create Task
        </a>

        <div class="mt-6! border-t border-gray-700 pt-4">
            <div class="text-xs text-gray-400">Logged in as</div>
            <div class="mt-1 mb-3 text-sm font-semibold text-white">{{ auth()->user()->name }}</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit" class="text-sm">Log out</x-button>
            </form>
        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="{{ $linkClasses }}">Log in</a>
        <a href="{{ route('register') }}" class="{{ $linkClasses }}">Register</a>
        @endguest
    </nav>

</aside>
