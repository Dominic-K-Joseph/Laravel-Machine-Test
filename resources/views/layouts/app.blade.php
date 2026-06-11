<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager') — Task Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="h-full">

<div class="min-h-full">
    <!-- Navbar -->
    <nav class="bg-indigo-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="text-white font-bold text-xl">TaskAI</span>
                    </a>
                    <a href="{{ route('dashboard') }}"
                        class="text-indigo-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium
                               {{ request()->routeIs('dashboard') ? 'bg-indigo-800 text-white' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('tasks.index') }}"
                        class="text-indigo-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium
                               {{ request()->routeIs('tasks.*') ? 'bg-indigo-800 text-white' : '' }}">
                        Tasks
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    {{-- <span class="text-indigo-200 text-sm">{{ Auth::user()->name }}</span> --}}
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        {{ Auth::user()->isAdmin() ? 'bg-yellow-400 text-yellow-900' : 'bg-indigo-500 text-white' }}">
                        {{ Auth::user()->isAdmin() ? 'Admin' : 'User' }}
                    </span>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('tasks.trashed') }}"
                            class="text-indigo-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tasks.trashed') ? 'bg-indigo-800 text-white' : '' }}">
                            Trash
                        </a>
                        @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-indigo-200 hover:text-white text-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto mt-4 px-4">
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Page Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>
</div>

</body>
</html>