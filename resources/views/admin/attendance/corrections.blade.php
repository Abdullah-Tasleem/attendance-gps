@extends('layouts.app')
@section('title', 'Attendance Corrections')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">Correction Requests</h1>
        <a href="{{ route('admin.attendance.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800 transition-colors">← Back to Logs</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Employee</th>
                    <th class="px-6 py-4">Original Time</th>
                    <th class="px-6 py-4">Requested Time</th>
                    <th class="px-6 py-4">Reason</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($corrections as $cor)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $cor->attendance->user->name }}</div>
                        <div class="text-[10px] text-gray-400 font-bold uppercase">{{ $cor->attendance->date->format('d M Y') }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-400">
                        In: {{ $cor->attendance->clock_in?->format('H:i') }}<br>
                        Out: {{ $cor->attendance->clock_out?->format('H:i') }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-blue-600">
                        In: {{ $cor->requested_clock_in?->format('H:i') ?? '—' }}<br>
                        Out: {{ $cor->requested_clock_out?->format('H:i') ?? '—' }}
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-600 italic">"{{ $cor->reason }}"</p>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <form action="{{ route('admin.attendance.corrections.review', $cor) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="px-3 py-1 bg-green-50 text-green-600 text-xs font-bold rounded hover:bg-green-100 transition-colors">Approve</button>
                        </form>
                        <form action="{{ route('admin.attendance.corrections.review', $cor) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="action" value="rejected">
                            <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 text-xs font-bold rounded hover:bg-red-100 transition-colors">Reject</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">No pending correction requests.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection