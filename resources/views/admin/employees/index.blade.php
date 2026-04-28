@extends('layouts.app')
@section('title', 'Employees')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">Employees Management</h1>
        <a href="{{ route('admin.employees.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
            + Add Employee
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <form action="{{ route('admin.employees.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or ID..." 
                    class="flex-1 border border-gray-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-900 transition-colors">Search</button>
            </form>
        </div>

        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Employee</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Department</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $emp)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-medium text-gray-800">{{ $emp->name }}</span>
                            <span class="text-xs text-gray-400 font-mono">{{ $emp->employee_id }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @foreach($emp->roles as $role)
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded-full font-medium">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $emp->department ?? '—' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 {{ $emp->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} text-[10px] uppercase font-bold rounded-md">
                            {{ $emp->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.employees.edit', $emp) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                        <form action="{{ route('admin.employees.destroy', $emp) }}" method="POST" class="inline" onsubmit="return confirm('Delete this employee?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($employees->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>
@endsection