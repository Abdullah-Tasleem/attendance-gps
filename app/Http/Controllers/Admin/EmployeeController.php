<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = User::with('roles')
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('employee_id', 'like', "%{$request->search}%")
            )
            ->paginate(20);

        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $roles     = Role::all();
        $locations = Location::where('is_active', true)->get();
        $managers  = User::role(['admin', 'manager'])->get();
        return view('admin.employees.create', compact('roles', 'locations', 'managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users',
            'employee_id'           => 'required|unique:users',
            'phone'                 => 'nullable|string',
            'department'            => 'nullable|string',
            'designation'           => 'nullable|string',
            'role'                  => 'required|exists:roles,name',
            'manager_id'            => 'nullable|exists:users,id',
            'locations'             => 'nullable|array',
            'locations.*'           => 'exists:locations,id',
            'gps_tracking_enabled'  => 'boolean',
            'password'              => 'required|min:8',
        ]);

        $user = User::create([
            ...$validated,
            'password' => bcrypt($validated['password']),
            'gps_tracking_enabled' => $request->boolean('gps_tracking_enabled'),
        ]);

        $user->assignRole($validated['role']);

        if ($request->locations) {
            $user->locations()->sync($request->locations);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Employee created.');
    }

    public function edit(User $employee)
    {
        $roles     = Role::all();
        $locations = Location::where('is_active', true)->get();
        $managers  = User::role(['admin', 'manager'])->where('id', '!=', $employee->id)->get();
        return view('admin.employees.edit', compact('employee', 'roles', 'locations', 'managers'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'phone'                => 'nullable|string',
            'department'           => 'nullable|string',
            'designation'          => 'nullable|string',
            'role'                 => 'required|exists:roles,name',
            'manager_id'           => 'nullable|exists:users,id',
            'locations'            => 'nullable|array',
            'gps_tracking_enabled' => 'boolean',
        ]);

        $employee->update([
            ...$validated,
            'gps_tracking_enabled' => $request->boolean('gps_tracking_enabled'),
        ]);

        $employee->syncRoles([$validated['role']]);
        $employee->locations()->sync($request->locations ?? []);

        return redirect()->route('admin.employees.index')->with('success', 'Employee updated.');
    }

    public function destroy(User $employee)
    {
        $employee->delete();
        return back()->with('success', 'Employee removed.');
    }
}