@extends('layouts.app')

@section('title', 'Reports - Delivery Management System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Reports & Performance Analytics</h1>
            <p class="text-sm text-slate-400">Filter delivery completion metrics, payment totals, and driver performance</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-sm font-semibold border border-slate-700 transition flex items-center space-x-2">
            <i class="fa-solid fa-print"></i>
            <span>Print Report</span>
        </button>
    </div>

    <!-- Date Range Filter -->
    <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-900/90 p-4 rounded-xl border border-slate-800">
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">Start Date</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2 bg-slate-950 border border-slate-700/60 rounded-xl text-white text-sm">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-indigo-600/30 transition">
                Apply Date Filter
            </button>
        </div>
    </form>

    <!-- Report Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Revenue Collected</p>
            <p class="text-3xl font-extrabold text-emerald-400 mt-1">₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <p class="text-xs font-semibold text-slate-400 uppercase">Completed Deliveries</p>
            <p class="text-3xl font-extrabold text-indigo-400 mt-1">{{ $deliveredCount }}</p>
        </div>
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <p class="text-xs font-semibold text-slate-400 uppercase">Pending Orders</p>
            <p class="text-3xl font-extrabold text-amber-400 mt-1">{{ $pendingCount }}</p>
        </div>
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <p class="text-xs font-semibold text-slate-400 uppercase">Failed / Rescheduled</p>
            <p class="text-3xl font-extrabold text-rose-400 mt-1">{{ $failedCount }}</p>
        </div>
    </div>
</div>
@endsection
