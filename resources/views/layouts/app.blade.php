<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Attendance System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-bold text-gray-800">AttendanceGPS</a>
                
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="text-sm {{ request()->routeIs('dashboard') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">Dashboard</a>
                    <a href="{{ route('attendance.history') }}" class="text-sm {{ request()->routeIs('attendance.history') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">History</a>
                    
                    @role('admin|super_admin')
                    <div class="h-4 w-px bg-gray-200 mx-2"></div>
                    <a href="{{ route('admin.employees.index') }}" class="text-sm {{ request()->routeIs('admin.employees.*') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">Employees</a>
                    <a href="{{ route('admin.locations.index') }}" class="text-sm {{ request()->routeIs('admin.locations.*') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">Locations</a>
                    <a href="{{ route('admin.attendance.index') }}" class="text-sm {{ request()->routeIs('admin.attendance.*') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">Logs</a>
                    <a href="{{ route('admin.gps.index') }}" class="text-sm {{ request()->routeIs('admin.gps.*') ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-800' }}">GPS Tracking</a>
                    @endrole
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex flex-col items-end">
                    <span class="text-sm font-bold text-gray-800 leading-tight">{{ auth()->user()->name }}</span>
                    <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">{{ auth()->user()->roles->first()?->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-500 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @livewireScripts
    @stack('scripts')
</body>
</html>