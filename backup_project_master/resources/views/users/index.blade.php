@extends('layouts.app')

@section('title', 'Users - Delivery Management System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">User Account Management</h1>
            <p class="text-sm text-slate-400">Manage Super Admin, Delivery Partner, and Client login accounts</p>
        </div>
        <button onclick="document.getElementById('createUserModal').classList.remove('hidden')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Add User Account</span>
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="p-4">User Name</th>
                        <th class="p-4">Username</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Contact</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($users as $usr)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 font-bold text-white">{{ $usr->name }}</td>
                            <td class="p-4 font-mono text-indigo-400 font-semibold">{{ $usr->username }}</td>
                            <td class="p-4">
                                @if($usr->role === 'super_admin')
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-purple-500/10 text-purple-400 border border-purple-500/20">Super Admin</span>
                                @elseif($usr->role === 'delivery_partner')
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Delivery Partner</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">Client User</span>
                                @endif
                            </td>
                            <td class="p-4 text-xs text-slate-400">{{ $usr->mobile ?: $usr->email }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-emerald-500/10 text-emerald-400">Active</span>
                            </td>
                            <td class="p-4 text-right">
                                @if($usr->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $usr->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete user account?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-400 transition">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Create User -->
<div id="createUserModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Add New User Account</h3>
            <button onclick="document.getElementById('createUserModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Username *</label>
                <input type="text" name="username" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Role *</label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="super_admin">Super Admin</option>
                        <option value="delivery_partner">Delivery Partner (Driver)</option>
                        <option value="client">Client User</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>
            <div class="pt-4 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('createUserModal').classList.add('hidden')" class="px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30">Save User Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
