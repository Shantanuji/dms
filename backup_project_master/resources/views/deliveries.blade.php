<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Deliveries Manager</title>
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
            <a href="/deliveries" class="flex items-center px-3 py-2 text-blue-700 bg-blue-50 rounded-sm text-[13px] font-bold leading-snug border-l-2 border-blue-600 tracking-wide transition-colors border border-brand-100">
                <svg class="w-4 h-4 mr-2.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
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
                <h1 class="text-xl font-semibold text-gray-800">Deliveries Master</h1>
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
            <div class="max-w-7xl mx-auto space-y-6">
                
                <!-- Action Bar -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-4 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-sm uppercase tracking-wider">Scheduled Deliveries</h2>
                    <button @click="openCreateDeliveryModal()" class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Schedule Delivery
                    </button>
                </div>

                <!-- Deliveries Table -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-500 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-gray-200">
                                    <th class="px-6 py-4">Delivery No.</th>
                                    <th class="px-6 py-4">Client</th>
                                    <th class="px-6 py-4">Delivery Date</th>
                                    <th class="px-6 py-4">Workflow Combination</th>
                                    <th class="px-6 py-4">OTP Security</th>
                                    <th class="px-6 py-4 text-right">Total Amount</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700 text-sm">
                                <template x-for="del in deliveries" :key="del.id">
                                    <tr class="hover:bg-brand-50/30 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-900" x-text="del.delivery_number"></td>
                                        <td class="px-6 py-4 font-medium" x-text="getClientName(del.client_id)"></td>
                                        <td class="px-6 py-4 text-xs text-gray-500" x-text="`${String(del.delivery_date).split('T')[0]} ${del.is_temporary ? '(Rush/Ad-Hoc)' : ''}`"></td>
                                        <td class="px-6 py-4 text-xs font-semibold text-slate-600" x-text="del.workflow_combination.replace(/_/g, ' ').toUpperCase()"></td>
                                        <td class="px-6 py-4 text-xs">
                                            <span x-show="del.otp_required" class="inline-flex px-2 py-0.5 rounded bg-blue-50 text-brand-700 font-bold border border-blue-200" x-text="`OTP: ${del.otp_code}`"></span>
                                            <span x-show="!del.otp_required" class="text-gray-400">-</span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-gray-900" x-text="formatPrice(del.total_amount)"></td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold"
                                                  :class="{
                                                     'bg-green-100 text-green-700 border border-green-200': del.status === 'delivered',
                                                     'bg-yellow-100 text-yellow-700 border border-yellow-200': del.status === 'pending',
                                                     'bg-red-100 text-red-700 border border-red-200': ['not_delivered', 'rescheduled'].includes(del.status)
                                                  }"
                                                  x-text="del.status.toUpperCase()"></span>
                                        </td>
                                        <td class="px-3.5 py-3 text-right">
                                            <div class="inline-flex items-center space-x-1">
                                                <button @click="openEditDeliveryModal(del)" title="Edit Delivery (Amount, OTP, Instructions...)" class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 rounded-sm transition inline-flex items-center justify-center">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <button @click="deleteDelivery(del.id)" title="Delete Order" class="p-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-sm transition inline-flex items-center justify-center">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="deliveries.length === 0">
                                    <td colspan="8" class="text-center py-8 text-gray-400">No deliveries registered. Click 'Schedule Delivery' to create one.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Create / Edit Delivery Drawer -->
        <div x-show="deliveryModalOpen" class="fixed inset-0 z-50 flex justify-end" x-cloak>
            <!-- Backdrop -->
            <div x-show="deliveryModalOpen" x-transition.opacity @click="deliveryModalOpen = false" class="absolute inset-0 bg-gray-900 bg-opacity-50"></div>
            
            <!-- Body -->
            <div x-show="deliveryModalOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" 
                 class="relative w-full max-w-2xl bg-white h-full shadow-2xl flex flex-col p-6 overflow-y-auto">
                
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800" x-text="isEditingDelivery ? 'Edit Scheduled Delivery' : 'Schedule Delivery'"></h2>
                        <p class="text-xs text-slate-400" x-show="isEditingDelivery">Update delivery details without changing client master profile.</p>
                    </div>
                    <button @click="deliveryModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form @submit.prevent="saveDelivery();" class="space-y-6 flex-1 flex flex-col justify-between">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Client Dropdown (Zone-Wise Accordion & Fast Searchable Picker for 1000+ Clients) -->
                            <div class="col-span-1 md:col-span-2 relative">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex justify-between items-center">
                                    <span>Select Mapped Client (Zone-Wise Accordion & Search) <span class="text-red-600">*</span></span>
                                    <span class="text-[10px] text-brand-600 font-bold bg-brand-50 px-2 py-0.5 rounded border border-brand-200" x-text="`${activeClients.length} Clients Loaded`"></span>
                                </label>

                                <!-- Hidden Native Input for Form Validation -->
                                <input type="hidden" x-model="deliveryForm.client_id" required>

                                <!-- Trigger Button -->
                                <button type="button" 
                                        @click="clientPickerOpen = !clientPickerOpen" 
                                        class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-sm text-left flex justify-between items-center hover:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition shadow-xs">
                                    <template x-if="selectedClientObject">
                                        <div class="flex items-center space-x-3 overflow-hidden">
                                            <div class="bg-brand-600 text-white text-[10px] font-mono font-bold px-2 py-1 rounded shrink-0" x-text="`ID: #${selectedClientObject.id}`"></div>
                                            <div class="truncate">
                                                <div class="font-bold text-slate-900 text-xs flex items-center space-x-2">
                                                    <span x-text="selectedClientObject.name"></span>
                                                    <span class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded border border-slate-200" x-text="getRouteName(selectedClientObject.area_route_id)"></span>
                                                </div>
                                                <p class="text-[11px] text-slate-500 truncate" x-text="`${selectedClientObject.mobile ? '📱 ' + selectedClientObject.mobile + ' | ' : ''}${selectedClientObject.delivery_address || ''}`"></p>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!selectedClientObject">
                                        <div class="flex items-center space-x-2 text-slate-400 text-xs">
                                            <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                            <span class="font-medium text-slate-600">Click to search or pick client zone-wise (1000+ data)...</span>
                                        </div>
                                    </template>
                                    <svg class="w-4 h-4 text-slate-400 shrink-0 ml-2 transform transition-transform" :class="{ 'rotate-180': clientPickerOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>

                                <!-- Zone-Wise Accordion Dropdown Popover Modal -->
                                <div x-show="clientPickerOpen" 
                                     @click.away="clientPickerOpen = false" 
                                     x-transition:enter="transition ease-out duration-150 transform"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     class="absolute left-0 right-0 top-full mt-1.5 z-50 bg-white border border-slate-200 rounded-sm shadow-2xl overflow-hidden flex flex-col max-h-[420px]" x-cloak>
                                    
                                    <!-- Search & Filter Header -->
                                    <div class="p-3 bg-slate-50 border-b border-slate-200 space-y-2 shrink-0">
                                        <div class="relative">
                                            <input type="text" 
                                                   x-model="clientPickerSearch" 
                                                   placeholder="🔍 Fast search by client name, mobile, address, ID..." 
                                                   class="w-full pl-9 pr-8 py-2 border border-slate-300 rounded-sm text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white">
                                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                            <button x-show="clientPickerSearch" @click="clientPickerSearch = ''" class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 text-xs">✕</button>
                                        </div>

                                        <!-- Route Zone Quick Filter Tabs -->
                                        <div class="flex items-center space-x-1.5 overflow-x-auto pb-1 text-[11px]">
                                            <button type="button" 
                                                    @click="clientPickerZoneTab = 'all'" 
                                                    :class="clientPickerZoneTab === 'all' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                                    class="px-2.5 py-1 rounded-sm transition shrink-0">
                                                All Zones
                                            </button>
                                            <template x-for="r in routes" :key="r.id">
                                                <button type="button" 
                                                        @click="clientPickerZoneTab = String(r.id)" 
                                                        :class="String(clientPickerZoneTab) === String(r.id) ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                                        class="px-2.5 py-1 rounded-sm transition shrink-0 flex items-center space-x-1">
                                                    <span x-text="r.name"></span>
                                                    <span class="bg-black/10 px-1 rounded text-[9px]" x-text="activeClients.filter(c => c.area_route_id == r.id).length"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Accordion Zone Groups List -->
                                    <div class="overflow-y-auto flex-1 p-2 space-y-2 divide-y divide-slate-100">
                                        <template x-for="group in clientsGroupedByZone" :key="group.key">
                                            <div class="pt-1 first:pt-0">
                                                <!-- Zone Accordion Header -->
                                                <button type="button" 
                                                        @click="toggleZoneAccordion(group.key)" 
                                                        class="w-full px-3 py-2 bg-slate-100/80 hover:bg-slate-200/80 rounded-sm flex items-center justify-between text-xs font-bold text-slate-800 transition">
                                                    <div class="flex items-center space-x-2">
                                                        <span class="px-1.5 py-0.5 bg-brand-600 text-white text-[9px] font-mono rounded" x-text="group.code"></span>
                                                        <span x-text="group.name"></span>
                                                        <span class="text-[10px] text-slate-500 font-semibold bg-white border border-slate-200 px-1.5 rounded" x-text="`${group.clients.length} Clients`"></span>
                                                    </div>
                                                    <svg class="w-4 h-4 text-slate-500 transform transition-transform" :class="{ 'rotate-180': !isZoneExpanded(group.key) }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                </button>

                                                <!-- Accordion Body (Client Cards List) -->
                                                <div x-show="isZoneExpanded(group.key)" class="mt-1.5 space-y-1 pl-1">
                                                    <template x-for="client in group.clients" :key="client.id">
                                                        <div @click="selectClientFromPicker(client)" 
                                                             :class="deliveryForm.client_id == client.id ? 'bg-brand-50 border-brand-300 ring-1 ring-brand-400' : 'bg-white hover:bg-slate-50 border-slate-200'"
                                                             class="p-2.5 border rounded-sm cursor-pointer transition flex items-center justify-between space-x-3 group">
                                                            <div class="space-y-0.5 flex-1 min-w-0">
                                                                <div class="flex items-center space-x-2">
                                                                    <span class="text-[10px] font-mono font-bold text-slate-500 bg-slate-100 px-1.5 rounded" x-text="`#${client.id}`"></span>
                                                                    <span class="text-xs font-bold text-slate-900 group-hover:text-brand-600 truncate" x-text="client.name"></span>
                                                                </div>
                                                                <p class="text-[11px] text-slate-500 truncate" x-text="`${client.mobile ? '📱 ' + client.mobile + ' • ' : ''}${client.delivery_address || 'No address'}`"></p>
                                                            </div>
                                                            <div class="shrink-0 text-right">
                                                                <span x-show="deliveryForm.client_id == client.id" class="text-[10px] font-bold bg-brand-600 text-white px-2 py-0.5 rounded shadow-xs">SELECTED</span>
                                                                <span x-show="deliveryForm.client_id != client.id" class="text-[10px] font-medium text-brand-600 group-hover:underline">Select</span>
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <div x-show="group.clients.length === 0" class="text-[11px] text-slate-400 italic py-2 pl-3">
                                                        No clients match filter in this zone.
                                                    </div>
                                                </div>
                                            </div>
                                        </template>

                                    </div>
                                </div>

                                <!-- Auto-Filled Client Details Banner Card -->
                                <div x-show="selectedClientObject" class="mt-2 bg-blue-50/60 border border-blue-200 rounded-sm p-3 space-y-1.5 text-xs text-slate-700">
                                    <div class="flex justify-between items-center font-bold text-slate-900 border-b border-blue-200/80 pb-1">
                                        <span class="flex items-center space-x-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span x-text="`Auto-Filled Details for: ${selectedClientObject.name}`"></span>
                                        </span>
                                        <span class="text-[10px] bg-brand-600 text-white px-2 py-0.5 rounded font-mono font-bold" x-text="`Route: ${getRouteName(selectedClientObject.area_route_id)}`"></span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] pt-0.5">
                                        <div>
                                            <span class="font-semibold text-slate-500 block">📍 Delivery Location:</span>
                                            <span class="text-slate-800 font-medium" x-text="selectedClientObject.delivery_address || 'No address specified'"></span>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-slate-500 block">📱 Contact Number:</span>
                                            <span class="text-slate-800 font-medium" x-text="selectedClientObject.mobile || 'No phone number'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Assign Delivery Route select override -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Assign Delivery Route *</label>
                                <select x-model="deliveryForm.route_id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white" required>
                                    <option value="">Select Route...</option>
                                    <template x-for="r in routes" :key="r.id">
                                        <option :value="r.id" x-text="r.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Bill Number / Invoice No -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Bill / Challan Number *</label>
                                <input type="text" x-model="deliveryForm.bill_number" placeholder="e.g. CHAL-9901" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                            </div>

                            <!-- Delivery Date -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Delivery Date *</label>
                                <input type="date" x-model="deliveryForm.delivery_date" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                            </div>

                            <!-- Bill / Delivery Amount -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Bill Amount (₹)</label>
                                <input type="number" step="0.01" min="0" x-model="deliveryForm.total_amount" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
                            </div>
                        </div>

                        <!-- OTP Code & Status section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-blue-50/60 p-4 border border-blue-200 rounded-sm">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">Verification OTP Code *</label>
                                <div class="flex space-x-2">
                                    <input type="text" x-model="deliveryForm.otp_code" maxlength="6" placeholder="6-digit OTP" class="w-full px-3 py-2 border border-blue-300 rounded-sm text-sm font-mono font-bold tracking-widest text-brand-700 bg-white focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                    <button type="button" @click="generateNewOtp()" title="Generate Random OTP" class="px-3 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-sm transition shrink-0">New OTP</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">Delivery Status</label>
                                <select x-model="deliveryForm.status" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white">
                                    <option value="pending">PENDING</option>
                                    <option value="delivered">DELIVERED</option>
                                    <option value="rescheduled">RESCHEDULED</option>
                                    <option value="not_delivered">NOT DELIVERED</option>
                                </select>
                            </div>
                        </div>

                        <!-- Delivery Requirements Checkbox Group -->
                        <div class="bg-slate-50 p-4 border border-slate-200 rounded-sm space-y-3">
                            <div class="flex justify-between items-center">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-800">Select Delivery Requirements for Client <span class="text-red-600">*</span></label>
                                <span class="text-[10px] text-red-600 font-bold bg-red-50 px-2 py-0.5 border border-red-200 rounded-sm">Mandatory: Select At Least 1</span>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="flex items-center space-x-2 bg-white p-2.5 border border-slate-200 rounded-sm cursor-pointer hover:bg-blue-50/50 transition">
                                    <input type="checkbox" x-model="deliveryForm.req_delivery" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="text-xs font-bold text-slate-700">Delivery Packet Drop</span>
                                </label>

                                <label class="flex items-center space-x-2 bg-white p-2.5 border border-slate-200 rounded-sm cursor-pointer hover:bg-blue-50/50 transition">
                                    <input type="checkbox" x-model="deliveryForm.req_challan" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="text-xs font-bold text-slate-700">Challan Copy Signed</span>
                                </label>

                                <label class="flex items-center space-x-2 bg-white p-2.5 border border-slate-200 rounded-sm cursor-pointer hover:bg-blue-50/50 transition">
                                    <input type="checkbox" x-model="deliveryForm.req_payment" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="text-xs font-bold text-slate-700">Payment Collection</span>
                                </label>
                            </div>
                        </div>

                        <!-- OTP and Rush Order checks -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                            <!-- Mandatory OTP check -->
                            <div class="flex items-center">
                                <input id="otpRequiredCheck" type="checkbox" x-model="deliveryForm.otp_required" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-gray-300 rounded">
                                <label for="otpRequiredCheck" class="ml-2 block text-xs text-slate-700 font-bold select-none cursor-pointer">Mandatory Verification OTP Code</label>
                            </div>
                            
                            <!-- Rush checkbox -->
                            <div class="flex items-center">
                                <input id="temporaryCheck" type="checkbox" x-model="deliveryForm.is_temporary" @change="onTemporaryCheckChange()" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-gray-300 rounded">
                                <label for="temporaryCheck" class="ml-2 block text-xs text-slate-700 font-bold select-none cursor-pointer">Temporary Same-Day Delivery Request (Today)</label>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Drop Instructions</label>
                            <input type="text" x-model="deliveryForm.instructions" placeholder="e.g. Leave at gate or collect signed challan copy" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 flex space-x-3 mt-6">
                        <button type="button" @click="deliveryModalOpen = false" class="flex-1 py-2 border border-gray-300 rounded-sm text-sm font-semibold hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="flex-1 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm" x-text="isEditingDelivery ? 'Update Delivery' : 'Save Delivery'"></button>
                    </div>
                </form>
            </div>
        </div>

    </main>
    @include('pwa-modal')
</body>
</html>
