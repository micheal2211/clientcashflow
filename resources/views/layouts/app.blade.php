<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ClientFlow CRM')</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-50 text-gray-900">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 shrink-0 border-r bg-white">

            <!-- Logo -->
            <div class="flex h-16 items-center border-b px-6">
                <div>
                    <h1 class="text-xl font-bold text-indigo-600">
                        ClientFlow
                    </h1>

                    <p class="text-xs text-gray-500">
                        CRM Platform
                    </p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="space-y-1 p-4">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>📊</span>
                    Dashboard
                </a>

                <a href="{{ route('customers') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>👥</span>
                    Customers
                </a>

                <a href="{{ route('leads') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>🎯</span>
                    Leads
                </a>

                <a href="{{ route('deals') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>💼</span>
                    Deals
                </a>

                <a href="{{ route('tasks') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>✓</span>
                    Tasks
                </a>

                <a href="{{ route('meetings') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>📅</span>
                    Meetings
                </a>

                <a href="{{ route('reports') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>📈</span>
                    Reports
                </a>

                <div class="my-4 border-t"></div>

                @if(auth()->check() && auth()->user()->role === 'owner')
    <a href="{{ route('team.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
        <span>👤</span>
        Team Management
    </a>
@endif

                <a href="{{ route('settings') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                    <span>⚙️</span>
                    Settings
                </a>

                                <!-- Logout -->
                <div class="my-4 border-t"></div>

                <form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit"
            class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-red-600 hover:bg-red-50">
        <span>🚪</span>
        Logout
    </button>
</form>

            </nav>

        </aside>


        <!-- RIGHT SIDE -->
        <div class="min-w-0 flex-1">

            <!-- TOP HEADER -->
            <header class="flex h-16 items-center justify-between border-b bg-white px-8">

                <p class="text-sm text-gray-500">
                    CRM Dashboard
                </p>

                <div class="flex items-center gap-4">

                    <button class="rounded-lg p-2 hover:bg-gray-100">
                        🔔
                    </button>

                    <div class="flex items-center gap-3">

                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-sm font-semibold text-white">
                            M
                        </div>

                        <div>
                            <p class="text-sm font-medium">
                                Michael
                            </p>

                            <p class="text-xs text-gray-500">
                                Administrator
                            </p>
                        </div>

                    </div>

                </div>

            </header>


            <!-- PAGE CONTENT -->
            <main class="min-h-screen bg-gray-50 p-8">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>