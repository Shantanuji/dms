@extends('layouts.app')

@section('title', 'Deliveries - Delivery Management System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Deliveries & Orders</h1>
            <p class="text-sm text-slate-400">Manage order dispatches, OTP verifications, and delivery workflows</p>
        </div>
        <a href="{{ route('deliveries.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Create New Delivery Order</span>
        </a>
    </div>

    <!-- Deliveries Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="p-4">Delivery #</th>
                        <th class="p-4">Client</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Items / Total</th>
                        <th class="p-4">Workflow</th>
                        <th class="p-4">OTP Required</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($deliveries as $del)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 font-mono font-bold text-white">{{ $del->delivery_number }}</td>
                            <td class="p-4 font-semibold text-slate-200">{{ $del->client->name ?? 'N/A' }}</td>
                            <td class="p-4 text-xs text-slate-400">{{ $del->delivery_date->format('Y-m-d') }}</td>
                            <td class="p-4">
                                <div class="font-bold text-emerald-400">₹{{ number_format($del->total_amount, 2) }}</div>
                                <div class="text-xs text-slate-500">{{ $del->items->count() }} item(s)</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-xs rounded-lg font-medium bg-slate-800 border border-slate-700 text-slate-300">
                                    {{ str_replace('_', ' ', $del->workflow_combination) }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($del->otp_required)
                                    <span class="px-2 py-0.5 text-xs bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded font-mono font-bold">
                                        OTP: {{ $del->otp_code }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">No OTP</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($del->status === 'delivered')
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Delivered</span>
                                @elseif($del->status === 'pending')
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">{{ ucfirst($del->status) }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('deliveries.destroy', $del->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete delivery order?')">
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
                            <td colspan="8" class="p-8 text-center text-slate-500">No deliveries registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
