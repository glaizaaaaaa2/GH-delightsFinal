<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::latest();

            return DataTables::of($users)
                ->addColumn('avatar', fn ($u) => '<img src="' . $u->photoUrl() . '" width="50" class="rounded-circle">')
                ->addColumn('status_badge', fn ($u) => $u->status === 'active'
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>')
                ->addColumn('role_badge', fn ($u) => $u->role === 'admin'
                    ? '<span class="badge bg-primary">Admin</span>'
                    : '<span class="badge bg-secondary">Customer</span>')
                ->addColumn('actions', fn ($u) => '
                    <a href="' . route('admin.users.edit', $u) . '" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-' . ($u->status === 'active' ? 'danger' : 'success') . '"
                        hx-post="' . route('admin.users.toggle-status', $u) . '"
                        hx-swap="none"
                        onclick="toggleStatus(' . $u->id . ')">
                        ' . ($u->status === 'active' ? 'Deactivate' : 'Activate') . '
                    </button>
                ')
                ->rawColumns(['avatar', 'status_badge', 'role_badge', 'actions'])
                ->make(true);
        }

        return view('admin.users.index');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'role'   => 'required|in:admin,customer',
            'status' => 'required|in:active,inactive',
            'photo'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'email', 'role', 'status', 'phone', 'address');

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($user->photo);
            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        return response()->json(['status' => $user->status]);
    }
}
