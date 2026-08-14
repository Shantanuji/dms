<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('client')->latest()->get();
        $clients = Client::all();
        return view('users.index', compact('users', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'nullable|email|max:255',
            'mobile' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,delivery_partner,client',
            'client_id' => 'nullable|exists:clients,id',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($request->password);
        $validated['status'] = 'active';

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User account created!');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,delivery_partner,client',
            'status' => 'required|in:active,inactive',
            'client_id' => 'nullable|exists:clients,id',
            'password' => 'nullable|string|min:6',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User account updated!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted!');
    }
}
