<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Reports</title>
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

    <!-- Dynamic reports charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <a href="/reports" class="flex items-center px-3 py-2 text-blue-700 bg-blue-50 rounded-sm text-[13px] font-bold leading-snug border-l-2 border-blue-600 tracking-wide transition-colors border border-brand-100">
                <svg class="w-4 h-4 mr-2.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Reports
            </a>
            <a href="/payments" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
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
                <h1 class="text-xl font-semibold text-gray-800">Reports Dashboard</h1>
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
            <div class="max-w-7xl mx-auto space-y-6" x-data="{ currentReportTab: 'deliveries' }">
                
                <!-- Report Tabs -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-2 overflow-x-auto flex space-x-2">
                    <button @click="currentReportTab = 'deliveries'" 
                            :class="currentReportTab === 'deliveries' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                            class="px-5 py-2.5 text-sm font-semibold rounded-sm whitespace-nowrap transition-colors">
                        Delivery Report
                    </button>
                    <button @click="currentReportTab = 'clients'"
                            :class="currentReportTab === 'clients' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                            class="px-5 py-2.5 text-sm font-medium rounded-sm whitespace-nowrap transition-colors">
                        Client Dues Report
                    </button>
                    <button @click="currentReportTab = 'drivers'"
                            :class="currentReportTab === 'drivers' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                            class="px-5 py-2.5 text-sm font-medium rounded-sm whitespace-nowrap transition-colors">
                        Delivery Partner Performance
                    </button>
                </div>

                <!-- Export Bar -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-4 lg:p-5 flex justify-between items-center">
                    <div>
                        <h2 class="font-bold text-gray-800 text-sm uppercase tracking-wider" x-text="`DMS ${currentReportTab.toUpperCase()} LEDGER`"></h2>
                    </div>
                    <button @click="exportCSV(currentReportTab)" class="px-5 py-2 text-sm font-semibold text-white bg-orange-500 hover:bg-orange-600 rounded-sm shadow-sm transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Export CSV
                    </button>
                </div>

                <!-- Summary Cards Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                    <div class="bg-white rounded-sm shadow-sm border border-brand-100 p-5 border-l-4 border-l-blue-500">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Deliveries</p>
                        <p class="text-3xl font-bold text-gray-800" x-text="reportsMetrics.totalDeliveries"></p>
                    </div>
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-5 border-l-4 border-l-green-500">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Completed</p>
                        <p class="text-3xl font-bold text-gray-800" x-text="reportsMetrics.completed"></p>
                    </div>
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-5 border-l-4 border-l-yellow-400">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending</p>
                        <p class="text-3xl font-bold text-gray-800" x-text="reportsMetrics.pending"></p>
                    </div>
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-5 border-l-4 border-l-red-400">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Failed / Delayed</p>
                        <p class="text-3xl font-bold text-gray-800" x-text="reportsMetrics.failed"></p>
                    </div>
                </div>

                <!-- Tabular & Charts Data depending on Tab -->
                
                <!-- Deliveries Report View -->
                <div x-show="currentReportTab === 'deliveries'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Over Time bar chart -->
                    <div class="lg:col-span-2 bg-white rounded-sm shadow-sm border border-gray-200 p-6 flex flex-col h-[350px]">
                        <h3 class="text-sm font-semibold text-gray-800 mb-6 uppercase tracking-wider text-center">Deliveries Over Time</h3>
                        <div class="relative flex-1 min-h-0">
                            <canvas id="timeChart"></canvas>
                        </div>
                    </div>
                    <!-- Stats summary list -->
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wider border-b border-slate-100 pb-3">Financial Overview</h3>
                        <div class="space-y-4 py-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 text-sm">Total Money Collected</span>
                                <span class="text-lg font-bold text-green-600" x-text="formatPrice(reportsMetrics.totalCollected)"></span>
                            </div>
                            <div class="flex justify-between items-center border-t border-slate-100 pt-3">
                                <span class="text-gray-500 text-sm">Total Outstanding Balance</span>
                                <span class="text-lg font-bold text-red-500" x-text="formatPrice(reportsMetrics.totalOutstanding)"></span>
                            </div>
                        </div>
                        <div class="bg-brand-50 border border-brand-100 p-4 rounded-sm text-xs text-brand-700 font-medium">
                            Use the export feature to view detailed product invoices and delivery signatures.
                        </div>
                    </div>
                </div>

                <!-- Client Dues View -->
                <div x-show="currentReportTab === 'clients'" class="bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800 text-sm uppercase">Client-wise Balance Ledger</h3>
                    </div>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase border-b border-slate-200">
                                <th class="px-6 py-3">Client Name</th>
                                <th class="px-6 py-3 text-right">Outstanding Due Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <template x-for="c in clientDuesList" :key="c.name">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-bold text-gray-900" x-text="c.name"></td>
                                    <td class="px-6 py-4 text-right font-extrabold text-red-600" x-text="formatPrice(c.due)"></td>
                                </tr>
                            </template>
                            <tr x-show="clientDuesList.length === 0">
                                <td colspan="2" class="text-center py-6 text-slate-400">No client outstanding dues logged.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Driver Performance View -->
                <div x-show="currentReportTab === 'drivers'" class="space-y-6">
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-6 flex flex-col h-[350px]">
                        <h3 class="text-sm font-semibold text-gray-800 mb-6 uppercase tracking-wider text-center">Driver Performance Chart</h3>
                        <div class="relative flex-1 min-h-0">
                            <canvas id="performanceChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase border-b border-slate-200">
                                    <th class="px-6 py-3">Driver Name</th>
                                    <th class="px-6 py-3 text-center">Assigned Deliveries</th>
                                    <th class="px-6 py-3 text-center">Completed Deliveries</th>
                                    <th class="px-6 py-3 text-right">Money Collected</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                <template x-for="d in driverPerformancesList" :key="d.name">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 font-bold text-gray-900" x-text="d.name"></td>
                                        <td class="px-6 py-4 text-center" x-text="d.assigned"></td>
                                        <td class="px-6 py-4 text-center font-semibold text-green-600" x-text="d.completed"></td>
                                        <td class="px-6 py-4 text-right font-extrabold text-brand-600" x-text="formatPrice(d.collections)"></td>
                                    </tr>
                                </template>
                                <tr x-show="driverPerformancesList.length === 0">
                                    <td colspan="4" class="text-center py-6 text-slate-400">No driver metrics recorded.</td>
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
