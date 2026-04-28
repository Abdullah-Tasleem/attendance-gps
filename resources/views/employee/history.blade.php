@extends('layouts.app')
@section('title', 'My Attendance History')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">Attendance History</h1>
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800 transition-colors">← Back to Dashboard</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Clock In</th>
                    <th class="px-6 py-4">Clock Out</th>
                    <th class="px-6 py-4">Location</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $att)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $att->date->format('D, d M Y') }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-green-600">{{ $att->clock_in?->format('H:i:s') ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-red-500">{{ $att->clock_out?->format('H:i:s') ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $att->location?->name ?? 'External' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 {{ $att->status == 'present' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }} text-[10px] uppercase font-bold rounded-md">
                            {{ $att->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(!$att->correction)
                            <button onclick="openCorrectionModal({{ $att->id }}, '{{ $att->date->format('Y-m-d') }}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Correct
                            </button>
                        @else
                            <span class="text-xs text-orange-500 font-medium italic">Pending review</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">No attendance records found.</td>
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

{{-- Correction Modal --}}
<div id="correctionModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-gray-100">
        <form id="correctionForm" method="POST">
            @csrf
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800">Request Correction</h2>
                    <button type="button" onclick="closeCorrectionModal()" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                
                <p class="text-xs text-gray-500">Date: <span id="modalDate" class="font-bold"></span></p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Corrected In</label>
                        <input type="datetime-local" name="requested_clock_in" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Corrected Out</label>
                        <input type="datetime-local" name="requested_clock_out" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Reason for Correction</label>
                    <textarea name="reason" required placeholder="e.g. Forgot to clock in, GPS glitch..." rows="3" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none"></textarea>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="closeCorrectionModal()" class="text-sm font-medium text-gray-500 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 shadow-sm transition-colors">Submit Request</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCorrectionModal(id, date) {
        document.getElementById('modalDate').innerText = date;
        document.getElementById('correctionForm').action = `/attendance/${id}/correction`;
        document.getElementById('correctionModal').classList.remove('hidden');
    }
    function closeCorrectionModal() {
        document.getElementById('correctionModal').classList.add('hidden');
    }
</script>
@endpush