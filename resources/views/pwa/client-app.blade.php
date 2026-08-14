<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100 text-slate-800 select-none">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Client Portal App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0284c7">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Client App">
    <link rel="apple-touch-icon" href="/icons/icon-192.svg">
    <link rel="icon" type="image/svg+xml" href="/icons/icon-192.svg">
    <style>
        body {
            touch-action: manipulation;
            overscroll-behavior-y: none;
            -webkit-tap-highlight-color: transparent;
        }
        ::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 font-sans antialiased flex flex-col overflow-hidden">

    <!-- PWA Live Floating Toast Alert Notification Banner -->
    @if(session('success') || session('status') || $errors->any())
        <div id="pwaAlertToast" class="fixed top-3 left-4 right-4 z-50 {{ $errors->any() ? 'bg-rose-600 border-rose-500' : 'bg-emerald-600 border-emerald-500' }} text-white px-4 py-3 rounded-md shadow-lg border flex items-center justify-between transition-all duration-300">
            <div class="flex items-center space-x-2 text-xs font-bold">
                <i class="fa-solid {{ $errors->any() ? 'fa-circle-exclamation' : 'fa-circle-check' }} text-base"></i>
                <span>{{ session('success') ?? session('status') ?? ($errors->first() ?? 'Operation completed.') }}</span>
            </div>
            <button onclick="document.getElementById('pwaAlertToast').remove()" class="text-white/80 hover:text-white text-sm font-bold">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Mobile Top App Bar -->
    <header class="bg-white border-b border-slate-300 px-4 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-md bg-sky-600 flex items-center justify-center font-bold text-white shadow-sm text-lg">
                <i class="fa-solid fa-store"></i>
            </div>
            <div>
                <h1 class="font-bold text-slate-900 text-sm leading-tight">{{ $client->name ?? 'Client Portal' }}</h1>
                <p class="text-xs text-sky-600 font-semibold">Client Mobile App</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="text-slate-500 hover:text-red-600 p-2 rounded-md transition" title="Logout">
                <i class="fa-solid fa-right-from-bracket text-base"></i>
            </button>
        </form>
    </header>

    <!-- Main Mobile Content Area -->
    <main class="flex-1 p-4 space-y-4 overflow-y-auto pb-20">
        <!-- Outstanding Balance Card (Sharp Corners) -->
        <div class="bg-white border border-slate-300 text-slate-900 rounded-md p-5 shadow-sm space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Total Outstanding Balance</span>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-bold text-slate-900">₹{{ number_format($outstandingBalance, 2) }}</span>
                <span class="px-2.5 py-1 text-xs bg-slate-100 text-slate-700 border border-slate-300 rounded-md font-bold">Ledger Dues</span>
            </div>
            <p class="text-xs text-slate-600 flex items-center pt-2 border-t border-slate-200">
                <i class="fa-solid fa-location-dot mr-1.5 text-rose-600"></i>
                <span>{{ $client->delivery_address ?? 'Registered location' }}</span>
            </p>
        </div>

        <!-- Orders History & Live Delivery Status -->
        <div class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Delivery Orders</h2>
                <span class="text-xs font-semibold text-sky-600">{{ count($deliveries) }} Orders</span>
            </div>

            @forelse($deliveries as $del)
                <div class="bg-white border border-slate-300 rounded-md p-4 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-bold text-sm text-sky-900">{{ $del->delivery_number }}</span>
                        @if($del->status === 'delivered')
                            <span class="px-2.5 py-1 text-xs rounded-md font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">Delivered</span>
                        @else
                            <span class="px-2.5 py-1 text-xs rounded-md font-bold bg-amber-100 text-amber-800 border border-amber-300">Pending</span>
                        @endif
                    </div>

                    <div class="text-xs text-slate-600 space-y-1.5 pt-1">
                        <div class="flex justify-between">
                            <span>Delivery Date:</span>
                            <span class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($del->delivery_date)->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total Amount:</span>
                            <span class="font-bold text-slate-900">₹{{ number_format($del->total_amount, 2) }}</span>
                        </div>
                        @if($del->otp_code)
                            <div class="flex justify-between items-center p-2.5 bg-amber-50 rounded-md border border-amber-300 text-amber-900">
                                <span class="font-bold">Verification OTP:</span>
                                <span class="font-mono font-bold tracking-widest text-base text-amber-800 bg-white px-2.5 py-0.5 rounded-sm border border-amber-300">{{ $del->otp_code }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-white border border-slate-300 rounded-md text-slate-500 text-sm shadow-sm space-y-2">
                    <i class="fa-solid fa-box-open text-3xl text-slate-400 block"></i>
                    <p class="font-bold text-slate-700">No Orders Available</p>
                    <p class="text-xs text-slate-500">No recent orders registered for your account.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- App Bottom Navigation Bar -->
    <nav class="bg-white border-t border-slate-300 px-6 py-2 flex items-center justify-around fixed bottom-0 left-0 right-0 z-40 shadow-md shrink-0">
        <a href="{{ route('pwa.client') }}" class="flex flex-col items-center text-sky-600 font-bold text-[11px] space-y-0.5">
            <i class="fa-solid fa-boxes-packing text-lg"></i>
            <span>Orders</span>
        </a>
        <a href="#" onclick="alert('Client Ledger Statement: Balance ₹{{ number_format($outstandingBalance, 2) }}')" class="flex flex-col items-center text-slate-500 hover:text-slate-700 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-file-invoice-dollar text-lg"></i>
            <span>Ledger</span>
        </a>
        <a href="#" onclick="alert('Customer Support: Call admin at 9876543210')" class="flex flex-col items-center text-slate-500 hover:text-slate-700 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-headset text-lg"></i>
            <span>Support</span>
        </a>
    </nav>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Client PWA Service Worker Registered', reg))
                    .catch(err => console.error('SW Registration failed', err));
            });
        }
    </script>

    @if(session('success') || session('status'))
        <script>
            alert(@json(session('success') ?? session('status')));
        </script>
    @endif
    @if($errors->any())
        <script>
            alert(@json($errors->first()));
        </script>
    @endif
</body>
</html>
