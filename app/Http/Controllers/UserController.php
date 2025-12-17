<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);
        
        $users = User::with('department')->paginate(15);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $this->authorize('create', User::class);
        
        $departments = Department::all();
        return view('users.create', compact('departments'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in('billing_staff', 'manager', 'admin')],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        // Require department for billing staff and managers
        if (in_array($validated['role'], ['billing_staff', 'manager'])) {
            if (!$validated['department_id']) {
                return back()->withErrors(['department_id' => 'Department is required for this role.']);
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        // Log the action
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'model' => 'User',
            'model_id' => $user->id,
            'details' => "Created user: {$user->name} ({$user->role})",
        ]);

        return redirect()->route('users.index')->with('success', "User '{$user->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        
        $departments = Department::all();
        return view('users.edit', compact('user', 'departments'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in('billing_staff', 'manager', 'admin')],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        // Require department for billing staff and managers
        if (in_array($validated['role'], ['billing_staff', 'manager'])) {
            if (!$validated['department_id']) {
                return back()->withErrors(['department_id' => 'Department is required for this role.']);
            }
        }

        $changes = [];

        if ($user->name !== $validated['name']) {
            $changes['name'] = "{$user->name} → {$validated['name']}";
        }

        if ($user->email !== $validated['email']) {
            $changes['email'] = "{$user->email} → {$validated['email']}";
        }

        if ($user->role !== $validated['role']) {
            $changes['role'] = "{$user->role} → {$validated['role']}";
        }

        if ($user->department_id !== $validated['department_id']) {
            $oldDept = $user->department ? $user->department->name : 'None';
            $newDept = Department::find($validated['department_id']) ? Department::find($validated['department_id'])->name : 'None';
            $changes['department'] = "$oldDept → $newDept";
        }

        if ($validated['password']) {
            $changes['password'] = 'Updated';
            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->department_id = $validated['department_id'] ?? null;
        $user->save();

        // Log the action
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'model' => 'User',
            'model_id' => $user->id,
            'details' => 'Updated: ' . implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($changes), $changes)),
        ]);

        return redirect()->route('users.index')->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        $name = $user->name;
        
        // Log the action before deleting
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'model' => 'User',
            'model_id' => $user->id,
            'details' => "Deleted user: {$user->name} ({$user->role})",
        ]);

        $user->delete();

        return redirect()->route('users.index')->with('success', "User '$name' deleted successfully.");
    }
}
