<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        if ($request->approval_status === 'pending') {
            $query->where('is_approved', false)->where('role', '!=', 'admin');
        }

        $users = $query->latest()->paginate(15);
        $pendingCount = User::where('is_approved', false)->where('role', '!=', 'admin')->count();
        return view('admin.users.index', compact('users', 'pendingCount'));
    }

    public function pendingApproval()
    {
        $users = User::where('is_approved', false)
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(15);
        $pendingCount = $users->total();
        return view('admin.users.pending-approval', compact('users', 'pendingCount'));
    }

    public function approve(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin users do not need approval.');
        }

        $user->approve(auth()->user());

        return back()->with('success', 'User ' . $user->name . ' has been approved successfully.');
    }

    public function approveBulk(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $count = 0;
        foreach ($request->user_ids as $userId) {
            $user = User::find($userId);
            if ($user && !$user->isAdmin() && !$user->is_approved) {
                $user->approve(auth()->user());
                $count++;
            }
        }

        return back()->with('success', $count . ' users approved successfully.');
    }

    public function show(User $user)
    {
        return redirect()->route('admin.users.edit', $user);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,doctor,receptionist,patient',
            'phone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_approved'] = true; // Admin-created users are auto-approved
        
        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,doctor,receptionist,patient',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
