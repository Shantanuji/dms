<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMS - Secure Login</title>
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
        [x-cloak] { display: none !important; }
    </style>
    <!-- PWA Manifest & Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="DMS App">
    <meta name="base-url" content="{{ url('/') }}">
    <link rel="apple-touch-icon" href="/icons/icon-192.svg">
    <link rel="icon" type="image/svg+xml" href="/icons/icon-192.svg">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-gray-800 font-sans h-screen w-screen flex items-center justify-center antialiased">

    <div class="w-full max-w-md p-6" x-data="loginForm()">
        <!-- Brand Logo & Header -->
        <div class="text-center mb-8">
            <div class="inline-flex bg-brand-600 text-white p-3 rounded-sm shadow-lg shadow-brand-200 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Delivery Management System</h1>
            <p class="text-gray-500 text-sm mt-1.5">Sign in to manage your routes and deliveries</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-sm shadow-xl shadow-slate-100 border border-slate-200/60 p-8">
            <!-- Error Alert -->
            <div x-show="errorMessage" x-transition x-cloak class="mb-5 bg-red-50 border border-red-200 text-red-700 text-sm p-4 rounded-sm flex items-start">
                <svg class="w-5 h-5 mr-2.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <span x-html="errorMessage"></span>
                    <template x-if="showSetupLink">
                        <div class="mt-2">
                            <a :href="getApiUrl('setup')" class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded shadow transition">
                                ⚡ Click to Auto Setup Database
                            </a>
                        </div>
                    </template>
                </div>
            </div>

            <form @submit.prevent="submitLogin">
                <!-- Username Input -->
                <div class="mb-5">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Username</label>
                    <input type="text" x-model="username" placeholder="e.g. admin or driver1" 
                           class="w-full px-4 py-3 rounded-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition text-sm font-medium placeholder-slate-400" 
                           required>
                </div>

                <!-- Password Input -->
                <div class="mb-6">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Password</label>
                    <input type="password" x-model="password" placeholder="••••••••" 
                           class="w-full px-4 py-3 rounded-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition text-sm font-medium placeholder-slate-400" 
                           required>
                </div>

                <!-- Submit Button -->
                <button type="submit" :disabled="loading" 
                        class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white rounded-sm font-semibold shadow-md shadow-brand-100 hover:shadow-lg hover:shadow-brand-200 transition focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 flex items-center justify-center">
                    <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="loading ? 'Signing in...' : 'Sign In'"></span>
                </button>
            </form>
        </div>

        <!-- Help Info & Auto Setup Link -->
            <p class="text-xs text-slate-400 font-medium">Demo Password: <span class="text-slate-600 font-bold">admin123</span></p>
            <p class="text-xs text-slate-400 font-medium">Usernames: <span class="text-slate-600 font-bold">admin</span> | <span class="text-slate-600 font-bold">driver1</span> | <span class="text-slate-600 font-bold">driver2</span></p>
                <a :href="getApiUrl('setup')" class="text-xs text-brand-600 hover:text-brand-700 font-bold underline inline-flex items-center">
                    <i class="fa-solid fa-wrench mr-1"></i> Need Database Setup / Migration? Click Here
                </a>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                username: 'admin',
                password: 'admin123',
                loading: false,
                errorMessage: '',
                showSetupLink: false,

                getBaseUrl() {
                    const meta = document.querySelector('meta[name="base-url"]');
                    if (meta && meta.content) return meta.content.replace(/\/$/, '');
                    const loc = window.location;
                    return loc.origin + loc.pathname.replace(/\/(login|dashboard|clients|deliveries|routes|payments|reports|users|settings|setup)(\.html)?$/i, '').replace(/\/$/, '');
                },

                getApiUrl(endpoint) {
                    const clean = endpoint.replace(/^\//, '');
                    const base = this.getBaseUrl();
                    return base ? `${base}/${clean}` : `/${clean}`;
                },

                async submitLogin() {
                    this.loading = true;
                    this.errorMessage = '';
                    this.showSetupLink = false;
                    
                    try {
                        const targetUrl = this.getApiUrl('api/auth/login');
                        const res = await fetch(targetUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                username: this.username,
                                password: this.password
                            })
                        });

                        const contentType = res.headers.get('content-type') || '';
                        if (contentType.includes('application/json')) {
                            const data = await res.json();
                            if (!res.ok) {
                                throw new Error(data.error || data.message || 'Invalid username or password');
                            }
                            // Successful login -> Redirect based on role
                            window.location.href = data.redirect || this.getApiUrl('dashboard');
                        } else {
                            // Non-JSON HTML response (e.g. server error or DB uninitialized)
                            this.showSetupLink = true;
                            throw new Error('Database or server is not fully configured. Please click Auto Setup below to configure database.');
                        }
                    } catch (err) {
                        this.errorMessage = err.message;
                        if (err.message.includes('Unexpected token') || err.message.includes('JSON')) {
                            this.showSetupLink = true;
                            this.errorMessage = 'Server returned non-JSON response. Your database requires setup.';
                        }
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>
