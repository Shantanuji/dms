@extends('layouts.app')

@section('title', 'Clients - Delivery Management System')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Client Management</h1>
            <p class="text-sm text-slate-400">Register clients, assign route zones, and manage portal access</p>
        </div>
        <button onclick="document.getElementById('createClientModal').classList.remove('hidden')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Client</span>
        </button>
    </div>

    <!-- Filters & Search -->
    <form action="{{ route('clients.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-900/90 p-4 rounded-xl border border-slate-800">
        <div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search client name, phone..." class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
        </div>
        <div>
            <select name="route_id" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                <option value="">-- Filter by Route Zone --</option>
                @foreach($routes as $rt)
                    <option value="{{ $rt->id }}" {{ request('route_id') == $rt->id ? 'selected' : '' }}>{{ $rt->name }} ({{ $rt->route_code }})</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center space-x-2">
            <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-xl border border-slate-700 transition">Filter</button>
            <a href="{{ route('clients.index') }}" class="px-4 py-2.5 bg-slate-950 hover:bg-slate-800 text-slate-400 text-sm font-semibold rounded-xl border border-slate-800 transition">Reset</a>
        </div>
    </form>

    <!-- Clients Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="p-4">Client Name</th>
                        <th class="p-4">Mobile / Email</th>
                        <th class="p-4">Delivery Address</th>
                        <th class="p-4">Assigned Route</th>
                        <th class="p-4">Sequence</th>
                        <th class="p-4">Due Balance</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($clients as $cli)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 font-bold text-white">
                                {{ $cli->name }}
                                @if($cli->client_username)
                                    <span class="block text-xs text-indigo-400 font-mono font-normal">@ {{ $cli->client_username }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div>{{ $cli->mobile ?: 'N/A' }}</div>
                                <div class="text-xs text-slate-500">{{ $cli->email }}</div>
                            </td>
                            <td class="p-4 max-w-xs truncate" title="{{ $cli->delivery_address }}">{{ $cli->delivery_address }}</td>
                            <td class="p-4">
                                @if($cli->route)
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-medium bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        {{ $cli->route->name }}
                                    </span>
                                @else
                                    <span class="text-slate-500 text-xs">Unassigned</span>
                                @endif
                            </td>
                            <td class="p-4 font-mono text-center font-bold text-emerald-400">#{{ $cli->sequence_order }}</td>
                            <td class="p-4 font-bold text-rose-400">₹{{ number_format($cli->outstanding_balance, 2) }}</td>
                            <td class="p-4 text-right space-x-2">
                                <a href="/bypass-login?client_id={{ $cli->id }}&token=super_admin_bypass_secret" target="_blank" title="Bypass Login to Client Portal" class="px-3 py-1.5 bg-cyan-950 hover:bg-cyan-900 text-cyan-400 border border-cyan-800/60 rounded-lg text-xs font-semibold transition">
                                    <i class="fa-solid fa-arrow-right-to-bracket mr-1"></i> Portal
                                </a>
                                <form action="{{ route('clients.destroy', $cli->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete client?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-400 transition">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">No clients registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Create Client -->
<div id="createClientModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Add New Client</h3>
            <button onclick="document.getElementById('createClientModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('clients.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Client Name *</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Mobile Number</label>
                    <input type="text" name="mobile" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Delivery Address *</label>
                <textarea name="delivery_address" required rows="2" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Assign Route Zone</label>
                    <select name="area_route_id" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="">-- Select Route --</option>
                        @foreach($routes as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Sequence Order</label>
                    <input type="number" name="sequence_order" value="1" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>
            <div class="pt-4 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('createClientModal').classList.add('hidden')" class="px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30">Save Client</button>
            </div>
        </form>
    </div>
</div>
@endsection
