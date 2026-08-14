@extends('layouts.app')

@section('title', 'Create Delivery - Delivery Management System')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Create New Delivery Order</h1>
            <p class="text-sm text-slate-400">Add products, assign client, set workflow and OTP rules</p>
        </div>
        <a href="{{ route('deliveries.index') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-sm font-semibold border border-slate-700 transition">
            &larr; Back to Deliveries
        </a>
    </div>

    <form action="{{ route('deliveries.store') }}" method="POST" class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Delivery # *</label>
                <input type="text" name="delivery_number" value="{{ $nextDeliveryNo }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm font-mono font-bold focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Client *</label>
                <select name="client_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">-- Select Client --</option>
                    @foreach($clients as $cli)
                        <option value="{{ $cli->id }}">{{ $cli->name }} (Due: ₹{{ number_format($cli->outstanding_balance, 0) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Delivery Date *</label>
                <input type="date" name="delivery_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Workflow Combination *</label>
                <select name="workflow_combination" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="delivery_only">Delivery Only (Standard Dropoff)</option>
                    <option value="delivery_payment" selected>Delivery + Payment Collection</option>
                    <option value="delivery_payment_challan">Delivery + Payment + Physical Challan</option>
                </select>
            </div>
            <div class="flex items-center space-x-3 pt-6">
                <input type="checkbox" name="otp_required" id="otp_required" value="1" checked class="w-5 h-5 accent-indigo-600 rounded">
                <label for="otp_required" class="text-sm font-semibold text-slate-200">Require Customer OTP Verification on Delivery</label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Delivery Instructions</label>
            <textarea name="instructions" rows="2" placeholder="e.g. Call before arrival, leave with store manager" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
        </div>

        <!-- Dynamic Product Items -->
        <div class="pt-4 border-t border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-white">Order Items</h3>
                <button type="button" onclick="addItemRow()" class="px-3 py-1.5 bg-emerald-950 text-emerald-400 border border-emerald-800/60 rounded-lg text-xs font-semibold hover:bg-emerald-900 transition">
                    + Add Item Row
                </button>
            </div>

            <div id="itemsContainer" class="space-y-3">
                <div class="item-row grid grid-cols-12 gap-3 items-center">
                    <div class="col-span-6">
                        <input type="text" name="items[0][product_name]" placeholder="Product Name (e.g. Pan Kraft Paper 80GSM)" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
                    </div>
                    <div class="col-span-2">
                        <input type="number" name="items[0][quantity]" value="10" min="1" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
                    </div>
                    <div class="col-span-3">
                        <input type="number" step="0.01" name="items[0][unit_price]" value="100" min="0" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
                    </div>
                    <div class="col-span-1 text-center">
                        <button type="button" onclick="removeItemRow(this)" class="text-slate-500 hover:text-rose-400"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-600/30 text-sm transition">
                Create & Save Delivery Order
            </button>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;
    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-12 gap-3 items-center';
        row.innerHTML = `
            <div class="col-span-6">
                <input type="text" name="items[${itemIndex}][product_name]" placeholder="Product Name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
            </div>
            <div class="col-span-2">
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
            </div>
            <div class="col-span-3">
                <input type="number" step="0.01" name="items[${itemIndex}][unit_price]" value="0" min="0" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700/60 rounded-lg text-white text-sm">
            </div>
            <div class="col-span-1 text-center">
                <button type="button" onclick="removeItemRow(this)" class="text-slate-500 hover:text-rose-400"><i class="fa-solid fa-trash-can"></i></button>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('.item-row').remove();
        }
    }
</script>
@endsection
