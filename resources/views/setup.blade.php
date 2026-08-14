<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Database Setup & Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Lato', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8' }
                    }
                }
            }
        }
    </script>
    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="base-url" content="{{ url('/') }}">
</head>
<body class="bg-slate-50 text-gray-800 font-sans min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-xl p-6" x-data="setupWizard()">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex bg-brand-600 text-white p-3.5 rounded-xl shadow-lg shadow-brand-200 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Delivery Management System</h1>
            <p class="text-slate-500 text-sm mt-1">Database Link & Automatic Setup Wizard</p>
        </div>

        <!-- Setup Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 p-6 md:p-8">
            
            <!-- Status Badge -->
            <div class="mb-6 p-4 rounded-xl text-sm font-medium border flex items-start space-x-3"
                 :class="status.migrated ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : (status.connected ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-rose-50 border-rose-200 text-rose-800')">
                <div class="mt-0.5 shrink-0">
                    <template x-if="status.migrated">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </template>
                    <template x-if="!status.migrated">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </template>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-base" x-text="status.migrated ? 'Database Connected & Ready' : (status.connected ? 'Database Connected (Tables Required)' : 'Database Not Configured')"></h4>
                    <p class="text-xs mt-1 opacity-90" x-text="status.message"></p>
                </div>
            </div>

            <!-- Global Error / Success Messages -->
            <div x-show="errorMessage" x-cloak class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 text-sm p-4 rounded-xl flex items-start">
                <span x-text="errorMessage"></span>
            </div>
            <div x-show="successMessage" x-cloak class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm p-4 rounded-xl flex items-start">
                <span x-text="successMessage"></span>
            </div>

            <!-- Tab Mode Selector -->
            <div class="flex rounded-xl bg-slate-100 p-1 mb-6">
                <button @click="mode = 'auto'" :class="mode === 'auto' ? 'bg-white shadow text-brand-600 font-bold' : 'text-slate-600 font-medium'" class="flex-1 py-2.5 rounded-lg text-xs transition">
                    ⚡ 1-Click Auto Setup
                </button>
                <button @click="mode = 'custom'" :class="mode === 'custom' ? 'bg-white shadow text-brand-600 font-bold' : 'text-slate-600 font-medium'" class="flex-1 py-2.5 rounded-lg text-xs transition">
                    🛠️ Custom MySQL Setup
                </button>
            </div>

            <!-- Mode 1: Auto Setup -->
            <div x-show="mode === 'auto'">
                <div class="bg-blue-50/60 border border-blue-100 rounded-xl p-4 mb-6">
                    <h3 class="font-bold text-slate-800 text-sm mb-1">How 1-Click Auto Setup Works:</h3>
                    <ul class="text-xs text-slate-600 space-y-1.5 list-disc list-inside">
                        <li>Automatically links database & creates required tables</li>
                        <li>Seeds initial system routes, subcategories, and settings</li>
                        <li>Creates default login: <strong class="text-slate-800">admin / admin123</strong></li>
                        <li>Works instantly on any web server URL, domain, or subfolder</li>
                    </ul>
                </div>

                <button @click="runAutoSetup" :disabled="loading" 
                        class="w-full py-3.5 px-4 bg-brand-600 hover:bg-brand-700 active:bg-brand-800 text-white font-bold rounded-xl shadow-lg shadow-brand-200 transition flex items-center justify-center space-x-2 text-sm">
                    <template x-if="loading">
                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </template>
                    <span x-text="loading ? 'Linking & Configuring Database...' : '🚀 Auto Setup & Link Database Now'"></span>
                </button>
            </div>

            <!-- Mode 2: Custom MySQL Setup -->
            <div x-show="mode === 'custom'" x-cloak>
                <form @submit.prevent="runCustomSetup">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">DB Host</label>
                            <input type="text" x-model="form.db_host" placeholder="127.0.0.1" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">DB Port</label>
                            <input type="text" x-model="form.db_port" placeholder="3306" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Database Name</label>
                        <input type="text" x-model="form.db_database" placeholder="dms_database" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">DB Username</label>
                            <input type="text" x-model="form.db_username" placeholder="root" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">DB Password</label>
                            <input type="password" x-model="form.db_password" placeholder="••••••••" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" :disabled="loading" 
                            class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow transition flex items-center justify-center space-x-2 text-sm">
                        <template x-if="loading">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="loading ? 'Connecting & Installing...' : 'Save MySQL & Run Setup'"></span>
                    </button>
                </form>
            </div>

            <!-- Login Link if database is ready -->
            <div x-show="status.migrated" class="mt-6 pt-6 border-t border-slate-100 text-center">
                <a :href="getApiUrl('login')" class="inline-flex items-center text-sm font-bold text-brand-600 hover:text-brand-700 hover:underline">
                    Proceed to Login Page &rarr;
                </a>
            </div>
        </div>
    </div>

    <script>
        function setupWizard() {
            return {
                mode: 'auto',
                loading: false,
                errorMessage: '',
                successMessage: '',
                status: {
                    connected: {{ $dbConnected ? 'true' : 'false' }},
                    migrated: {{ $dbMigrated ? 'true' : 'false' }},
                    message: '{{ addslashes($dbMessage) }}'
                },
                form: {
                    db_connection: 'mysql',
                    db_host: '127.0.0.1',
                    db_port: '3306',
                    db_database: 'dms_db',
                    db_username: 'root',
                    db_password: ''
                },

                getBaseUrl() {
                    const meta = document.querySelector('meta[name="base-url"]');
                    if (meta && meta.content) return meta.content.replace(/\/$/, '');
                    const loc = window.location;
                    return loc.origin + loc.pathname.replace(/\/(setup|login|dashboard|clients|deliveries|routes|payments|reports|users|settings)(\.html)?$/i, '').replace(/\/$/, '');
                },

                getApiUrl(endpoint) {
                    const clean = endpoint.replace(/^\//, '');
                    const base = this.getBaseUrl();
                    return base ? `${base}/${clean}` : `/${clean}`;
                },

                runAutoSetup() {
                    this.loading = true;
                    this.errorMessage = '';
                    this.successMessage = '';

                    fetch(this.getApiUrl('api/setup/auto'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            this.successMessage = data.message;
                            this.status.migrated = true;
                            this.status.connected = true;
                            setTimeout(() => {
                                window.location.href = this.getApiUrl('login');
                            }, 1500);
                        } else {
                            this.errorMessage = data.error || 'Setup failed';
                        }
                    })
                    .catch(err => {
                        this.loading = false;
                        this.errorMessage = 'Network or server error: ' + err.message;
                    });
                },

                runCustomSetup() {
                    this.loading = true;
                    this.errorMessage = '';
                    this.successMessage = '';

                    fetch(this.getApiUrl('api/setup/save'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.form)
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            this.successMessage = data.message;
                            this.status.migrated = true;
                            this.status.connected = true;
                            setTimeout(() => {
                                window.location.href = this.getApiUrl('login');
                            }, 1500);
                        } else {
                            this.errorMessage = data.error || 'Custom setup failed';
                        }
                    })
                    .catch(err => {
                        this.loading = false;
                        this.errorMessage = 'Error connecting to database: ' + err.message;
                    });
                }
            }
        }
    </script>
</body>
</html>
