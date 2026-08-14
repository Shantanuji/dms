@extends('layouts.app')

@section('title', 'Routes - Delivery Management System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Routes</h1>
            <p class="text-sm text-slate-400">Configure zone routes, driver assignments, and client dropoff sequences</p>
        </div>
        <button onclick="document.getElementById('createRouteModal').classList.remove('hidden')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add Route Zone</span>
        </button>
    </div>

    <!-- Routes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($routes as $rt)
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 text-xs font-mono font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded-lg">
                            {{ $rt->route_code }}
                        </span>
                        <form action="{{ route('routes.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('Delete route zone?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-500 hover:text-rose-400 text-sm"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>

                    <h3 class="text-lg font-bold text-white">{{ $rt->name }}</h3>
                    <p class="text-xs text-slate-400">{{ $rt->notes ?: 'No description' }}</p>

                    <div class="p-3 bg-slate-950/60 rounded-xl border border-slate-800 text-xs space-y-1">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Assigned Driver:</span>
                            <span class="font-semibold text-emerald-400">{{ $rt->driver->name ?? 'Unassigned' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Clients Count:</span>
                            <span class="font-semibold text-white">{{ $rt->clients->count() }} clients</span>
                        </div>
                    </div>

                    <!-- Subcategories -->
                    <div class="space-y-2 pt-2">
                        <span class="text-xs font-semibold text-slate-400 uppercase">Subcategory Routes</span>
                        <div class="space-y-1.5">
                            @forelse($rt->subcategories as $sub)
                                <div class="px-3 py-2 bg-slate-800/60 rounded-lg text-xs flex items-center justify-between border border-slate-700/50">
                                    <span class="font-medium text-slate-200">{{ $sub->name }}</span>
                                    <span class="font-mono text-slate-400">#{{ $sub->order_index }}</span>
                                </div>
                            @empty
                                <div class="text-xs text-slate-500 italic">No subcategories created.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Create Route -->
<div id="createRouteModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Add New Route Zone</h3>
            <button onclick="document.getElementById('createRouteModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('routes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Route Name *</label>
                <input type="text" name="name" placeholder="e.g. Kalyan Zone" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Route Code *</label>
                <input type="text" name="route_code" placeholder="e.g. R-KLN" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Assign Driver</label>
                <select name="driver_id" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">-- Select Driver --</option>
                    @foreach($drivers as $drv)
                        <option value="{{ $drv->id }}">{{ $drv->name }} ({{ $drv->username }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
            </div>
            <div class="pt-4 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('createRouteModal').classList.add('hidden')" class="px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30">Save Route Zone</button>
            </div>
        </form>
    </div>
</div>
@endsection
