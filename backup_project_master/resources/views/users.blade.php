<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Users Manager</title>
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
            <a href="/payments" class="flex items-center px-3 py-2 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-sm text-[13px] font-medium transition-colors border border-transparent">
                <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Payments
            </a>
            <a href="/users" class="flex items-center px-3 py-2 text-blue-700 bg-blue-50 rounded-sm text-[13px] font-bold leading-snug border-l-2 border-blue-600 tracking-wide transition-colors border border-brand-100">
                <svg class="w-4 h-4 mr-2.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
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
                <h1 class="text-xl font-semibold text-gray-800">Users Administration</h1>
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
                    <h2 class="font-bold text-gray-800 text-sm uppercase tracking-wider">Registered System Users</h2>
                    <button @click="openUserModal()" class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add User
                    </button>
                </div>

                <!-- User Directory Table -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-500 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-gray-200">
                                    <th class="px-6 py-4">Name</th>
                                    <th class="px-6 py-4">Username</th>
                                    <th class="px-6 py-4">Role</th>
                                    <th class="px-6 py-4">Mobile</th>
                                    <th class="px-6 py-4">Email</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700 text-sm">
                                <template x-for="usr in users" :key="usr.id">
                                    <tr class="hover:bg-brand-50/30 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-900" x-text="usr.name"></td>
                                        <td class="px-6 py-4 font-medium text-slate-600" x-text="usr.username"></td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                                  :class="{
                                                      'bg-purple-100 text-purple-700 border border-purple-200': usr.role === 'super_admin',
                                                      'bg-blue-100 text-brand-700 border border-blue-200': usr.role === 'delivery_partner',
                                                      'bg-emerald-100 text-emerald-700 border border-emerald-200': usr.role === 'client'
                                                  }"
                                                  x-text="usr.role === 'super_admin' ? 'Super Admin' : (usr.role === 'client' ? 'Client Portal User' : 'Delivery Partner')"></span>
                                        </td>
                                        <td class="px-6 py-4" x-text="usr.mobile || '-'"></td>
                                        <td class="px-6 py-4 text-gray-500" x-text="usr.email || '-'"></td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold"
                                                  :class="usr.status === 'active' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200'"
                                                  x-text="usr.status.toUpperCase()"></span>
                                        </td>
                                        <td class="px-3.5 py-3 text-right">
                                            <div class="inline-flex items-center space-x-1">
                                                <button @click="openUserModal(usr)" title="Edit User" class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 rounded-sm transition inline-flex items-center justify-center">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <button x-show="usr.id !== 1" @click="deleteUser(usr.id)" title="Delete User" class="p-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-sm transition inline-flex items-center justify-center">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Slide-over User Form Modal -->
    <div x-show="userModalOpen" class="fixed inset-0 z-50 flex justify-end" x-cloak>
        <!-- Modal Backdrop -->
        <div x-show="userModalOpen" x-transition.opacity @click="userModalOpen = false" class="absolute inset-0 bg-gray-900 bg-opacity-50"></div>
        
        <!-- Modal Drawer Body -->
        <div x-show="userModalOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" 
             class="relative w-full max-w-sm bg-white h-full shadow-2xl flex flex-col p-6 overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <h2 class="text-lg font-bold text-gray-800" x-text="userForm.id ? 'Edit User Credentials' : 'Register New User'"></h2>
                <button @click="userModalOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="saveUser" class="space-y-4 flex-1">
                <!-- Name -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">User Full Name *</label>
                    <input type="text" x-model="userForm.name" placeholder="e.g. John Doe" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Username *</label>
                    <input type="text" x-model="userForm.username" placeholder="e.g. johndoe" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password *</label>
                    <input type="password" x-model="userForm.password" :placeholder="userForm.id ? 'Leave blank to keep current' : 'Enter login password'" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" :required="!userForm.id">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">System Access Role *</label>
                    <select x-model="userForm.role" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white" required>
                        <option value="super_admin">Super Admin (Full System Control)</option>
                        <option value="delivery_partner">Delivery Partner (Mobile Driver App)</option>
                        <option value="client">Client Portal User (Client View & OTP)</option>
                    </select>
                </div>

                <!-- Map to Client Account (Visible when Role is 'client') -->
                <div x-show="userForm.role === 'client'" class="bg-emerald-50/60 p-3 border border-emerald-200 rounded-sm space-y-1">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-emerald-800">Map To Client Profile *</label>
                    <select x-model="userForm.client_id" class="w-full px-3 py-2 border border-emerald-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white">
                        <option value="">Select Client Account...</option>
                        <template x-for="c in clients" :key="c.id">
                            <option :value="c.id" x-text="`${c.name} (${c.mobile || 'No Mobile'})`"></option>
                        </template>
                    </select>
                    <p class="text-[10px] text-emerald-600">Links user to client profile so they can view scheduled drops & verification OTPs.</p>
                </div>

                <!-- Mobile -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Mobile Number</label>
                    <input type="tel" x-model="userForm.mobile" placeholder="Mobile phone" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
                    <input type="email" x-model="userForm.email" placeholder="Email address" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                    <select x-model="userForm.status" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 bg-white">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="pt-4 border-t border-gray-100 flex space-x-3">
                    <button type="button" @click="userModalOpen = false" class="flex-1 py-2 border border-gray-300 rounded-sm text-sm font-semibold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="flex-1 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm">Save User</button>
                </div>
            </form>
        </div>
    </div>
    @include('pwa-modal')
</body>
</html>
