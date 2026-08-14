<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Payments Ledger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Lato', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        [x-cloak] { display: none !important; }
    </style>
    <!-- PWA Manifest & Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="base-url" content="{{ url('/') }}">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="DMS App">
    <link rel="apple-touch-icon" href="/icons/icon-192.svg">
    <link rel="icon" type="image/svg+xml" href="/icons/icon-192.svg">

    <!-- Shared DMS Alpine framework script -->
    <script src="dms-client.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans leading-normal flex h-screen overflow-hidden antialiased tracking-normal" x-data="globalApp" x-cloak>

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-gray-900 bg-opacity-50 lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 flex flex-col transition-transform duration-300 shadow-[2px_0_8px_-4px_rgba(0,0,0,0.1)] lg:static lg:translate-x-0">
        <!-- Logo -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-100 shrink-0">
            <div class="flex items-center text-brand-600 font-bold text-xl tracking-tight">
                <div class="bg-brand-600 text-white p-1.5 rounded-sm mr-2.5 shadow-sm shadow-brand-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                DMS
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Nav Links -->
        <nav class="flex-1 overflow-y-auto py-5 px-4 space-y-1.5">
            <a href="/dashboard" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="/clients" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Clients
            </a>
            <a href="/deliveries" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                Deliveries
            </a>
            <a href="/routes" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                Routes
            </a>
            <a href="/reports" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Reports
            </a>
            <a href="/payments" class="flex items-center px-3 py-2 text-blue-700 bg-blue-50 rounded-sm text-[13px] font-bold leading-snug border-l-2 border-blue-600 tracking-wide transition-colors border border-brand-100">
                <svg class="w-4 h-4 mr-2.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Payments
            </a>
            <a href="/users" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Users
            </a>
            <div class="pt-4 mt-4 border-t border-gray-100 space-y-1">
                <a href="/settings" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                    <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Settings
                </a>
                <button @click="logout()" class="w-full flex items-center px-3 py-2.5 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-sm font-medium transition-colors border border-transparent text-left">
                    <svg class="w-4 h-4 mr-2.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Offline Warning Banner -->
        <div x-show="isOffline" x-cloak class="bg-amber-500 text-slate-950 font-bold px-4 py-2 text-xs flex items-center justify-center gap-2 sticky top-0 z-50 shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m-2.828-2.828a5 5 0 010-7.072m-2.828 2.828a1 1 0 010 1.414M4 4l16 16"></path></svg>
            <span>Offline Mode: Internet connection unavailable. Displaying cached data.</span>
        </div>

        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-8 shrink-0 z-10">
            <div class="flex items-center">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 mr-3 text-gray-500 hover:text-gray-700 focus:outline-none rounded-md hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="text-xl font-semibold text-gray-800">Payments Ledger</h1>
            </div>
            <div class="flex items-center text-sm space-x-3">
                <button @click="installPwaApp()" class="flex items-center space-x-2 text-xs bg-brand-600 hover:bg-brand-700 text-white font-bold py-1.5 px-3 rounded shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>📲 Install App</span>
                </button>
                <span class="font-medium text-gray-700 hidden sm:block" x-text="user.name"></span>
            </div>
        </header>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto p-4 lg:p-8 bg-gray-50/50">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                
                <!-- Left Column: Record Payment Form -->
                <div class="lg:col-span-1 bg-white rounded-sm shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                    <div class="space-y-6">
                        <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3 uppercase tracking-wider">Record Payment</h2>
                        
                        <form @submit.prevent="savePayment">
                            <div class="space-y-4">
                                <!-- Select Client -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1.5">Select Client *</label>
                                    <select x-model="paymentForm.client_id" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white" required>
                                        <option value="">Choose Client...</option>
                                        <template x-for="c in clients" :key="c.id">
                                            <option :value="c.id" x-text="c.name"></option>
                                        </template>
                                    </select>
                                </div>

                                <!-- Amount Received -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1.5">Amount Received (₹) *</label>
                                    <input type="number" step="0.01" min="1" x-model="paymentForm.amount_received" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                </div>

                                <!-- Mode -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1.5">Payment Method *</label>
                                    <select x-model="paymentForm.payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white" required>
                                        <option value="cash">Cash</option>
                                        <option value="upi">UPI / QR Scan</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="card">Card Reader</option>
                                    </select>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1.5">Internal Notes</label>
                                    <input type="text" x-model="paymentForm.notes" placeholder="Transaction ID, check no., etc" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
                                </div>

                                <button type="submit" class="w-full mt-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm transition-colors">
                                    Record Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Ledger List -->
                <div class="lg:col-span-2 bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-gray-100 bg-white">
                        <h2 class="font-bold text-gray-800 text-base uppercase tracking-wider">Transaction History</h2>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-500 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-gray-200">
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Client</th>
                                    <th class="px-6 py-3 text-right">Amount Paid</th>
                                    <th class="px-6 py-3">Mode</th>
                                    <th class="px-6 py-3">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700 text-xs lg:text-sm">
                                <template x-for="p in payments" :key="p.id">
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 text-gray-500" x-text="p.payment_date"></td>
                                        <td class="px-6 py-4 font-bold text-gray-900" x-text="getClientName(p.client_id)"></td>
                                        <td class="px-6 py-4 text-right font-bold text-green-600" x-text="formatPrice(p.amount_received)"></td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200" x-text="p.payment_method.toUpperCase()"></span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-400 text-xs truncate max-w-xs" x-text="p.notes || '-'"></td>
                                    </tr>
                                </template>
                                <tr x-show="payments.length === 0">
                                    <td colspan="5" class="text-center py-8 text-gray-400">No payment records logged in this session.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>
    @include('pwa-modal')
</body>
</html>
