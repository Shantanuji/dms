<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Interactive Route & Subcategory Masters</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,400;800&display=swap" rel="stylesheet">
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

        .drop-target-active {
            border-color: #2563eb !important;
            background-color: #eff6ff !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }
        .drag-handle {
            cursor: grab;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
    </style>
    <!-- Shared DMS Alpine framework script -->
    <script src="dms-client.js"></script>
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

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-gray-800 font-sans flex h-screen overflow-hidden antialiased" x-data="globalApp" x-cloak>

    <!-- Notification Toast -->
    <div x-show="toastMessage" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-5 py-3 rounded-sm shadow-xl flex items-center space-x-3 text-sm font-medium border border-slate-700" x-cloak>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
        <span x-text="toastMessage"></span>
    </div>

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
            <a href="/routes" class="flex items-center px-3 py-2 text-blue-700 bg-blue-50 rounded-sm text-[13px] font-bold leading-snug border-l-2 border-blue-600 tracking-wide transition-colors border border-brand-100">
                <svg class="w-4 h-4 mr-2.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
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
                <div>
                    <h1 class="text-xl font-bold text-gray-800 tracking-tight">Routes</h1>
                    <p class="text-xs text-gray-500 hidden sm:block">Organize Kalyan, Thane, and regional routes with sub-locations & drag-and-drop client assignment</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 text-sm">
                <button @click="installPwaApp()" class="flex items-center space-x-2 text-xs bg-brand-600 hover:bg-brand-700 text-white font-bold py-1.5 px-3 rounded shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>📲 Install App</span>
                </button>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-600 mr-1.5"></span>
                    <span x-text="`${routes.length} Route Zones`"></span>
                </span>
                <span class="font-medium text-gray-700 hidden sm:block" x-text="user.name"></span>
            </div>
        </header>

        <!-- Scrollable Main Workspace -->
        <div class="flex-1 overflow-y-auto p-4 lg:p-8 bg-slate-50/50">
            <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6 lg:gap-8">
                
                <!-- Left Column: Add / Edit Route Form & Metrics -->
                <div class="w-full lg:w-96 flex flex-col gap-6 shrink-0">
                    <!-- Category Form Card -->
                    <div class="bg-white rounded-sm shadow-sm border border-slate-200/80 p-6">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-5">
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center" x-text="routeForm.id ? 'Edit Route Category' : 'Create Route Zone'"></h2>
                            <button x-show="routeForm.id" @click="routeForm = { id: null, name: '', category: '', driver_id: '', notes: '', route_code: '' }" class="text-xs text-brand-600 hover:underline">Clear</button>
                        </div>
                        
                        <form @submit.prevent="saveRoute">
                            <div class="space-y-4">
                                <!-- Select Client -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Select Client</label>
                                    <select x-model="routeForm.client_id" @change="onRouteClientChange()" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white">
                                        <option value="">Choose Client...</option>
                                        <template x-for="c in activeClients" :key="c.id">
                                            <option :value="c.id" x-text="`${c.name} (${getRouteName(c.area_route_id)})`"></option>
                                        </template>
                                    </select>
                                </div>

                                <!-- Route Code -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Route Code / ID *</label>
                                    <input type="text" x-model="routeForm.route_code" placeholder="e.g. R-KLN or R-THN" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                                </div>

                                <!-- Route / Category Name -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category / Zone Name *</label>
                                    <input type="text" x-model="routeForm.name" placeholder="e.g. Kalyan Zone or Thane Zone" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                                </div>

                                <!-- Assign Delivery Partner -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Assigned Delivery Partner</label>
                                    <select x-model="routeForm.driver_id" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white">
                                        <option value="">Unassigned</option>
                                        <template x-for="driver in driversList" :key="driver.id">
                                            <option :value="driver.id" x-text="driver.name"></option>
                                        </template>
                                    </select>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Area & Suburb Notes</label>
                                    <input type="text" x-model="routeForm.notes" placeholder="e.g. Kalyan West, East, Kala Talav & Dombivli" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm transition-all mt-6 flex items-center justify-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span x-text="routeForm.id ? 'Update Route Category' : 'Save Route Category'"></span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Quick Client Route Assigner & Direct Creation Card -->
                    <div class="bg-white rounded-sm shadow-sm border border-slate-200/80 p-5 space-y-4" x-data="{ routeTab: 'assign' }">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Client Route Management</h3>
                            <div class="flex space-x-1 bg-slate-100 p-0.5 rounded-sm">
                                <button type="button" @click="routeTab = 'assign'" :class="routeTab === 'assign' ? 'bg-brand-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-1 rounded-sm text-[10px] transition">Map Client</button>
                                <button type="button" @click="routeTab = 'create'" :class="routeTab === 'create' ? 'bg-brand-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-1 rounded-sm text-[10px] transition">+ Create Client</button>
                            </div>
                        </div>

                        <!-- Tab 1: Map Existing Client to Route Zone -->
                        <form x-show="routeTab === 'assign'" @submit.prevent="quickReassignClient">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Select Client *</label>
                                    <select x-model="quickAssignForm.client_id" class="w-full px-3 py-2 border border-slate-300 rounded-sm text-xs bg-white focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                        <option value="">Select client to map...</option>
                                        <template x-for="c in activeClients" :key="c.id">
                                            <option :value="c.id" x-text="`${c.name} (${getRouteName(c.area_route_id)})`"></option>
                                        </template>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Assign Route Zone *</label>
                                    <select x-model="quickAssignForm.target_route_id" class="w-full px-3 py-2 border border-slate-300 rounded-sm text-xs bg-white focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                        <option value="">Select Target Zone...</option>
                                        <template x-for="r in routes" :key="r.id">
                                            <option :value="r.id" x-text="r.name"></option>
                                        </template>
                                    </select>
                                </div>

                                <button type="submit" class="w-full py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-xs font-semibold shadow-xs transition">
                                    Map Client to Route Zone
                                </button>
                            </div>
                        </form>

                        <!-- Tab 2: Create Client Directly & Auto-Assign Route -->
                        <form x-show="routeTab === 'create'" @submit.prevent="quickCreateClient">
                            <div class="space-y-2.5">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Client Name *</label>
                                    <input type="text" x-model="quickClientForm.name" placeholder="e.g. SS BOOKS Mart" class="w-full px-3 py-1.5 border border-slate-300 rounded-sm text-xs focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Mobile *</label>
                                    <input type="tel" x-model="quickClientForm.mobile" placeholder="Phone number" class="w-full px-3 py-1.5 border border-slate-300 rounded-sm text-xs focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Delivery Address *</label>
                                    <input type="text" x-model="quickClientForm.delivery_address" placeholder="e.g. Kalyan Khadakapada" class="w-full px-3 py-1.5 border border-slate-300 rounded-sm text-xs focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Assign Route Zone *</label>
                                    <select x-model="quickClientForm.area_route_id" class="w-full px-3 py-1.5 border border-slate-300 rounded-sm text-xs bg-white focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                                        <option value="">Select Target Zone...</option>
                                        <template x-for="r in routes" :key="r.id">
                                            <option :value="r.id" x-text="r.name"></option>
                                        </template>
                                    </select>
                                </div>

                                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-sm text-xs font-semibold shadow-xs transition">
                                    Create Client & Auto-Assign Route
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- System Statistics Card -->
                    <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-sm p-6 shadow-md border border-slate-700/50">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Route Distribution Overview</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-800/80 rounded-sm p-3.5 border border-slate-700">
                                <p class="text-2xl font-bold text-brand-400" x-text="routes.length"></p>
                                <p class="text-xs text-slate-400 font-medium mt-0.5">Route Zones</p>
                            </div>
                            <div class="bg-slate-800/80 rounded-sm p-3.5 border border-slate-700">
                                <p class="text-2xl font-bold text-emerald-400" x-text="routes.reduce((acc, r) => acc + (r.subcategories ? r.subcategories.length : 0), 0)"></p>
                                <p class="text-xs text-slate-400 font-medium mt-0.5">Sub-Locations</p>
                            </div>
                            <div class="col-span-2 bg-slate-800/80 rounded-sm p-3.5 border border-slate-700 flex justify-between items-center">
                                <div>
                                    <p class="text-xl font-bold text-amber-400" x-text="clients.length"></p>
                                    <p class="text-xs text-slate-400 font-medium">Total Mapped Clients</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-1 bg-amber-400/10 text-amber-300 text-xs rounded-sm border border-amber-400/20 font-semibold">
                                        Drag & Drop Ready
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Route Category Cards with Sub-locations & Drag-Drop Client Containers -->
                <div class="flex-1 bg-white rounded-sm shadow-sm border border-slate-200/80 p-6 flex flex-col">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4 mb-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 uppercase tracking-wider">Active Route Zones & Sub-Locations</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Drag client badges into any sub-location container to reassign their delivery route instantly</p>
                        </div>
                        
                        <!-- Search Filter -->
                        <div class="relative w-full sm:w-64">
                            <input type="text" x-model="routeSearchQuery" placeholder="Search zone or client..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-sm text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>

                    <!-- Routes Categories Loop -->
                    <div class="space-y-6">
                        <template x-for="route in routes.filter(r => !routeSearchQuery || r.name.toLowerCase().includes(routeSearchQuery.toLowerCase()) || (r.subcategories && r.subcategories.some(s => s.name.toLowerCase().includes(routeSearchQuery.toLowerCase()))))" :key="route.id">
                            <div class="border border-slate-200 rounded-sm p-5 bg-slate-50/40 space-y-4 hover:border-slate-300 transition-all shadow-sm">
                                
                                <!-- Route Zone Header -->
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-3">
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2.5 py-1 bg-brand-600 text-white rounded-sm text-xs font-bold shadow-sm" x-text="route.route_code"></span>
                                        <h3 class="font-bold text-slate-900 text-base" x-text="route.name"></h3>
                                        <span class="text-xs text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded-full font-medium" x-text="`Driver: ${driversList.find(d => d.id === route.driver_id)?.name || 'Unassigned'}`"></span>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2">
                                        <button @click="openSubCategoryModal(route.id)" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-sm text-xs font-semibold transition-colors border border-emerald-200 flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            <span>Add Sub-Location</span>
                                        </button>
                                        <button @click="openEditRouteModal(route)" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-sm text-xs font-semibold transition-colors border border-slate-200">Edit</button>
                                        <button @click="deleteRoute(route.id)" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-sm text-xs font-semibold transition-colors border border-red-200">Delete</button>
                                    </div>
                                </div>

                                <!-- Description / Boundary -->
                                <p x-show="route.notes" class="text-xs text-slate-500 italic" x-text="`Boundary Note: ${route.notes}`"></p>

                                <!-- Subcategories & Client Drag Drop Containers -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                                    <template x-for="sub in (route.subcategories || [])" :key="sub.id">
                                        <div class="bg-white border-2 border-dashed border-slate-200 rounded-sm p-4 transition-all duration-200 flex flex-col justify-between"
                                             :class="{ 'drop-target-active': dragTargetSubcategoryId === sub.id }"
                                             @dragover="onDragOver($event, route.id, sub.id)"
                                             @dragleave="onDragLeave($event)"
                                             @drop="onClientDrop($event, route.id, sub.id)">
                                            
                                            <!-- Subcategory Header -->
                                            <div class="flex justify-between items-center mb-3">
                                                <div class="flex items-center space-x-2">
                                                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                                                    <h4 class="font-bold text-slate-800 text-xs" x-text="sub.name"></h4>
                                                    <span class="text-[10px] font-mono bg-slate-100 px-1.5 py-0.5 rounded text-slate-500" x-text="sub.code"></span>
                                                </div>
                                                <div class="flex items-center space-x-1.5">
                                                    <span class="px-2 py-0.5 bg-brand-50 text-brand-700 rounded-full text-[10px] font-bold" x-text="`${clients.filter(c => c.area_route_id === route.id && (c.subcategory_id === sub.id || (!c.subcategory_id && sub.id === (route.subcategories[0]?.id)))).length} Clients`"></span>
                                                    <button @click="deleteSubCategory(route.id, sub.id)" class="text-slate-400 hover:text-red-500 p-0.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Mapped Clients Items (Draggable) -->
                                            <div class="space-y-2.5 min-h-[60px] bg-slate-50/70 p-2.5 rounded-sm border border-slate-100">
                                                <template x-for="client in clients.filter(c => c.area_route_id === route.id && (c.subcategory_id === sub.id || (!c.subcategory_id && sub.id === (route.subcategories[0]?.id))))" :key="client.id">
                                                    <div draggable="true"
                                                         @dragstart="onClientDragStart($event, client)"
                                                         class="drag-handle bg-white p-3 rounded-sm border border-slate-200 shadow-xs hover:shadow-md transition-all flex flex-col space-y-1.5 group hover:border-brand-300">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center space-x-2">
                                                                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-brand-50 text-brand-700 font-mono" x-text="`ID: #${client.id}`"></span>
                                                                <p class="text-xs font-bold text-slate-900" x-text="client.name"></p>
                                                            </div>
                                                            <span class="text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md" x-text="client.mobile || 'No Mobile'"></span>
                                                        </div>
                                                        
                                                        <!-- Delivery address location details -->
                                                        <div class="flex items-start space-x-1.5 pl-6">
                                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                            <p class="text-xs text-slate-600 font-medium leading-tight" x-text="client.delivery_address || 'No address provided'"></p>
                                                        </div>
                                                    </div>
                                                </template>

                                                <!-- Empty Drop Hint -->
                                                <div x-show="clients.filter(c => c.area_route_id === route.id && (c.subcategory_id === sub.id || (!c.subcategory_id && sub.id === (route.subcategories[0]?.id)))).length === 0" 
                                                     class="h-full py-5 text-center text-slate-400 text-xs flex flex-col items-center justify-center border border-dashed border-slate-200 rounded-sm">
                                                    <svg class="w-5 h-5 mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                                    <span>Drag & drop client address card here</span>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        
                        <div x-show="routes.length === 0" class="text-center py-12 text-slate-400 text-sm bg-slate-50 rounded-sm border border-dashed border-slate-200">
                            No route zones mapped yet. Use the form on the left to create Kalyan or Thane route zones.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal for Adding Sub-location Area -->
    <div x-show="subCategoryModalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-slate-900 bg-opacity-50" @click="subCategoryModalOpen = false"></div>
            
            <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-sm z-10">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-base font-bold text-slate-900">Add Sub-Location Area</h3>
                    <button @click="subCategoryModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form @submit.prevent="saveSubCategory">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1">Sub-Location Name *</label>
                            <input type="text" x-model="subCategoryForm.name" placeholder="e.g. Kalyan West or Kala Talav" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 text-slate-500 mb-1">Area Code (Optional)</label>
                            <input type="text" x-model="subCategoryForm.code" placeholder="e.g. KLN-W" class="w-full px-3.5 py-2 border border-slate-300 rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        </div>
                        <div class="pt-4 flex justify-end space-x-3">
                            <button type="button" @click="subCategoryModalOpen = false" class="px-4 py-2 border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-sm text-sm font-semibold">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm">Save Sub-Location</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('pwa-modal')
</body>
</html>
