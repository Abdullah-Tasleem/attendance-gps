@extends('layouts.app')
@section('title', 'Add Employee')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800">Add New Employee</h1>
        <a href="{{ route('admin.employees.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800 transition-colors">← Back to List</a>
    </div>

    <form action="{{ route('admin.employees.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        <div class="p-8 space-y-6">
            {{-- Personal Details --}}
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Employee ID</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}" required placeholder="EMP001" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('employee_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Department</label>
                    <input type="text" name="department" value="{{ old('department') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Designation</label>
                    <input type="text" name="designation" value="{{ old('designation') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Auth & Permissions --}}
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">System Role</label>
                    <select name="role" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Password</label>
                    <input type="password" name="password" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="space-y-3">
                <label class="text-xs font-semibold text-gray-500 uppercase block">Allowed Locations</label>
                <div class="grid grid-cols-2 gap-3 max-h-40 overflow-y-auto p-3 border border-gray-100 rounded-lg bg-gray-50/50">
                    @foreach($locations as $loc)
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" name="locations[]" value="{{ $loc->id }}" class="rounded text-blue-600 focus:ring-blue-500">
                            {{ $loc->name }}
                        </label>
                    @endforeach
                </div>
                @if($locations->isEmpty())
                    <p class="text-xs text-orange-500 italic">No locations defined. Please add locations first.</p>
                @endif
            </div>

            <div class="flex items-center gap-3 p-4 bg-blue-50/50 rounded-xl border border-blue-100">
                <input type="checkbox" name="gps_tracking_enabled" value="1" id="gps-toggle" class="rounded text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                <label for="gps-toggle" class="cursor-pointer">
                    <span class="block text-sm font-bold text-blue-800">Enable GPS Route Tracking</span>
                    <span class="block text-xs text-blue-600/70">When enabled, employee location will be logged every 2 minutes while clocked in.</span>
                </label>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-5 border-t border-gray-100 flex justify-end gap-3">
            <button type="submit" class="bg-blue-600 text-white rounded-lg px-8 py-2.5 text-sm font-bold hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all">
                Create Employee
            </button>
        </div>
    </form>
</div>
@endsection