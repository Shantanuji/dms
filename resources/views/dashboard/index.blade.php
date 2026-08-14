@extends('layouts.app')

@section('title', 'Dashboard - Delivery Management System')

@section('content')
<div class="space-y-8">
    <!-- Header Banner -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-indigo-900/40 via-slate-900 to-slate-900 p-6 rounded-2xl border border-indigo-500/20 shadow-xl">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Super Admin Dashboard</h1>
            <p class="text-sm text-slate-400 mt-1">Live operational view powered by Laravel & SQLite</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('deliveries.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
                <i class="fa-solid fa-plus"></i>
                <span>Create Delivery</span>
            </a>
            <a href="{{ route('clients.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold rounded-xl text-sm border border-slate-700 transition flex items-center space-x-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Client</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Clients</p>
                    <p class="text-3xl font-extrabold text-white mt-1">{{ $totalClients }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between">
                <span>Active Dues Tracked</span>
                <span class="text-indigo-400 font-semibold">100%</span>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Today's Deliveries</p>
                    <p class="text-3xl font-extrabold text-white mt-1">{{ $todaysDeliveries }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between">
                <span>Pending: <strong class="text-amber-400">{{ $pendingDeliveries }}</strong></span>
                <span>Completed: <strong class="text-emerald-400">{{ $completedDeliveries }}</strong></span>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Delivery Partners</p>
                    <p class="text-3xl font-extrabold text-white mt-1">{{ $totalDrivers }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between">
                <span>PWA Field App</span>
                <span class="text-emerald-400 font-semibold">Active</span>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Dues</p>
                    <p class="text-3xl font-extrabold text-rose-400 mt-1">₹{{ number_format($pendingPayments, 2) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-500/10 text-rose-400 border border-rose-500/20 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between">
                <span>Ledger Balance</span>
                <a href="{{ route('payments.index') }}" class="text-rose-400 hover:underline font-semibold">View Dues &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Active Routes & Recent Deliveries Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Deliveries Table (2 cols) -->
        <div class="lg:col-span-2 bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-white flex items-center space-x-2">
                    <i class="fa-solid fa-boxes-packing text-indigo-400"></i>
                    <span>Recent Deliveries</span>
                </h2>
                <a href="{{ route('deliveries.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300">View All &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="p-3">Delivery #</th>
                            <th class="p-3">Client</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Workflow</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($recentDeliveries as $del)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="p-3 font-semibold text-white">{{ $del->delivery_number }}</td>
                                <td class="p-3">{{ $del->client->name ?? 'N/A' }}</td>
                                <td class="p-3 font-semibold">₹{{ number_format($del->total_amount, 2) }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-medium bg-slate-800 border border-slate-700 text-slate-300">
                                        {{ str_replace('_', ' ', $del->workflow_combination) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    @if($del->status === 'delivered')
                                        <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Delivered</span>
                                    @elseif($del->status === 'pending')
                                        <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending</span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">{{ ucfirst($del->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-slate-500">No deliveries recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Manual Route Zones (1 col) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-white flex items-center space-x-2">
                    <i class="fa-solid fa-route text-emerald-400"></i>
                    <span>Route Zones</span>
                </h2>
                <a href="{{ route('routes.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300">Manage &rarr;</a>
            </div>

            <div class="space-y-3">
                @foreach($routes as $rt)
                    <div class="p-4 bg-slate-950/60 rounded-xl border border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="px-2 py-0.5 text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded mr-2">{{ $rt->route_code }}</span>
                            <span class="font-semibold text-white text-sm">{{ $rt->name }}</span>
                            <p class="text-xs text-slate-400 mt-1">{{ $rt->notes }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-slate-300">{{ $rt->clients_count }} Clients</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
