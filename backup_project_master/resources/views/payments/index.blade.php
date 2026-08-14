@extends('layouts.app')

@section('title', 'Payments & Ledger - Delivery Management System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Payments & Client Ledger</h1>
            <p class="text-sm text-slate-400">Record cash/UPI/card collections and manage outstanding balances</p>
        </div>
        <button onclick="document.getElementById('recordPaymentModal').classList.remove('hidden')" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-emerald-600/30 transition flex items-center space-x-2">
            <i class="fa-solid fa-hand-holding-dollar"></i>
            <span>Record Payment</span>
        </button>
    </div>

    <!-- Payments Ledger Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="p-4">Payment Date</th>
                        <th class="p-4">Client Name</th>
                        <th class="p-4">Delivery Ref</th>
                        <th class="p-4">Amount Received</th>
                        <th class="p-4">Method</th>
                        <th class="p-4">Notes</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($payments as $pay)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 text-xs text-slate-400 font-mono">{{ $pay->payment_date ? $pay->payment_date->format('Y-m-d') : 'N/A' }}</td>
                            <td class="p-4 font-bold text-white">{{ $pay->client->name ?? 'N/A' }}</td>
                            <td class="p-4 font-mono text-xs text-slate-400">{{ $pay->delivery->delivery_number ?? 'General Dues' }}</td>
                            <td class="p-4 font-bold text-emerald-400">₹{{ number_format($pay->amount_received, 2) }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-xs rounded-lg font-semibold bg-slate-800 border border-slate-700 text-slate-300 uppercase">
                                    {{ $pay->payment_method }}
                                </span>
                            </td>
                            <td class="p-4 text-xs text-slate-400">{{ $pay->notes ?: '-' }}</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('payments.destroy', $pay->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete payment log?')">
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
                            <td colspan="7" class="p-8 text-center text-slate-500">No payment logs recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Record Payment -->
<div id="recordPaymentModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Record Payment</h3>
            <button onclick="document.getElementById('recordPaymentModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('payments.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Select Client *</label>
                <select name="client_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">-- Choose Client --</option>
                    @foreach($clients as $cli)
                        <option value="{{ $cli->id }}">{{ $cli->name }} (Due: ₹{{ number_format($cli->outstanding_balance, 0) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Amount Received (₹) *</label>
                <input type="number" step="0.01" name="amount_received" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm font-bold text-emerald-400 focus:outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Payment Method *</label>
                    <select name="payment_method" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="cash">Cash</option>
                        <option value="upi">UPI / GPay / PhonePe</option>
                        <option value="bank_transfer">Bank Transfer (NEFT)</option>
                        <option value="card">Credit / Debit Card</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Notes / Transaction ID</label>
                <textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
            </div>
            <div class="pt-4 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('recordPaymentModal').classList.add('hidden')" class="px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-600/30">Save Payment Log</button>
            </div>
        </form>
    </div>
</div>
@endsection
