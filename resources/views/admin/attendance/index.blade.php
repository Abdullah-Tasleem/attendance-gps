@extends('layouts.app')
@section('title', 'Attendance Logs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">Attendance Logs</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.attendance.export') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                Export CSV
            </a>
            <a href="{{ route('admin.attendance.corrections') }}" class="px-4 py-2 bg-orange-500 text-white rounded-lg text-sm font-medium hover:bg-orange-600 transition-colors">
                Pending Corrections
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <form action="{{ route('admin.attendance.index') }}" method="GET" class="flex flex-wrap gap-3">
                <input type="date" name="date" value="{{ request('date', today()->format('Y-m-d')) }}" 
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Employee name..." 
                    class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                
                <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-900 transition-colors">Filter</button>
            </form>
        </div>

        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Employee</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Clock In</th>
                    <th class="px-6 py-4">Clock Out</th>
                    <th class="px-6 py-4">Location</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $att)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $att->user->name }}</div>
                        <div class="text-[10px] text-gray-400 uppercase font-bold">{{ $att->user->employee_id }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $att->date->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-green-600">{{ $att->clock_in?->format('H:i:s') ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-red-500">{{ $att->clock_out?->format('H:i:s') ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $att->location?->name ?? 'External' }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusClass = [
                                'present' => 'bg-green-50 text-green-600',
                                'late'    => 'bg-yellow-50 text-yellow-600',
                                'absent'  => 'bg-red-50 text-red-600',
                            ][$att->status] ?? 'bg-gray-50 text-gray-600';
                        @endphp
                        <span class="px-2 py-1 {{ $statusClass }} text-[10px] uppercase font-bold rounded-md">
                            {{ $att->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">No attendance records found for this date.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($attendances->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $attendances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection