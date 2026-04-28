@extends('layouts.app')
@section('title', 'GPS Tracking')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">GPS Route Tracking</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Tracked Employees</h2>
            <p class="text-xs text-gray-400 mt-1">Only employees with "GPS Route Tracking" enabled are listed here.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-6">
            @forelse($employees as $emp)
            <div class="p-4 border border-gray-100 rounded-xl hover:border-blue-200 hover:bg-blue-50/30 transition-all group">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $emp->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $emp->department }} • {{ $emp->designation }}</p>
                    </div>
                    <div class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></div>
                </div>
                
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded uppercase">Tracking ON</span>
                    <a href="{{ route('admin.gps.route', $emp) }}" class="text-sm font-medium text-gray-600 group-hover:text-blue-600 flex items-center gap-1">
                        View Route
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-gray-400">
                No employees currently have GPS tracking enabled.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection