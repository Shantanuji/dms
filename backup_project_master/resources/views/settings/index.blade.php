@extends('layouts.app')

@section('title', 'Settings - Delivery Management System')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">System Settings</h1>
        <p class="text-sm text-gray-500">Configure business information and default application settings</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        <form action="{{ route('dashboard') }}" method="GET" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Business Name</label>
                <input type="text" name="business_name" value="Paper Wholesale DMS" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-800 text-sm focus:outline-none focus:border-brand-600">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Currency Symbol</label>
                    <input type="text" name="currency" value="₹" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-800 text-sm focus:outline-none focus:border-brand-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Timezone</label>
                    <input type="text" name="timezone" value="Asia/Kolkata" readonly class="w-full px-4 py-2.5 bg-gray-100 border border-gray-300 rounded-lg text-gray-600 text-sm">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-lg text-sm transition">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
