<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100 text-slate-800 select-none">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Driver Delivery Field App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Driver Field App">
    <link rel="apple-touch-icon" href="/icons/icon-192.svg">
    <link rel="icon" type="image/svg+xml" href="/icons/icon-192.svg">
    <style>
        body {
            touch-action: manipulation;
            overscroll-behavior-y: none;
            -webkit-tap-highlight-color: transparent;
        }
        ::-webkit-scrollbar { display: none; }
        .active-tab-indicator {
            box-shadow: 0 -2px 0 0 #2563eb inset;
        }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 font-sans antialiased flex flex-col overflow-hidden">

    <!-- Mobile Top App Header Bar -->
    <header class="bg-white border-b border-slate-200/80 px-4 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm shrink-0">
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center font-bold text-white shadow-md shadow-blue-500/20 text-lg">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
            </div>
            <div>
                <h1 class="font-black text-slate-900 text-sm leading-tight tracking-tight">{{ $user->name }}</h1>
                <p class="text-[11px] text-blue-600 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-circle text-[8px] text-emerald-500 animate-pulse"></i> On Duty • Driver Partner
                </p>
            </div>
        </div>
        
        <div class="flex items-center space-x-2">
            <button onclick="window.location.reload()" class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center transition active:scale-95" title="Refresh Stops">
                <i class="fa-solid fa-rotate text-xs"></i>
            </button>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="w-9 h-9 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center transition active:scale-95" title="Logout">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- Main Mobile Scroll Area -->
    <main class="flex-1 p-4 space-y-4 overflow-y-auto pb-24">
        <!-- Driver KPI Summary Cards -->
        <div class="grid grid-cols-3 gap-2.5">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-3 text-center shadow-sm">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</span>
                <span class="text-2xl font-black text-slate-900 mt-0.5 block">{{ $deliveries->count() }}</span>
            </div>
            <div class="bg-white border border-amber-200/80 rounded-2xl p-3 text-center shadow-sm bg-amber-50/20">
                <span class="block text-[10px] font-bold text-amber-700 uppercase tracking-wider">Pending</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $pendingCount }}</span>
            </div>
            <div class="bg-white border border-emerald-200/80 rounded-2xl p-3 text-center shadow-sm bg-emerald-50/20">
                <span class="block text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Done</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $completedCount }}</span>
            </div>
        </div>

        <!-- Interactive Stop Filter Tabs -->
        <div class="flex items-center bg-white p-1 rounded-2xl border border-slate-200/80 shadow-sm text-xs font-bold text-slate-500">
            <button onclick="filterStops('all')" id="tab-all" class="flex-1 py-2 rounded-xl text-center transition bg-blue-600 text-white shadow-sm">
                All ({{ $deliveries->count() }})
            </button>
            <button onclick="filterStops('pending')" id="tab-pending" class="flex-1 py-2 rounded-xl text-center transition hover:text-slate-800">
                Pending ({{ $pendingCount }})
            </button>
            <button onclick="filterStops('delivered')" id="tab-delivered" class="flex-1 py-2 rounded-xl text-center transition hover:text-slate-800">
                Done ({{ $completedCount }})
            </button>
        </div>

        <!-- Stop Sequence Card List -->
        <div class="space-y-3">
            @forelse($deliveries as $index => $del)
                <div data-status="{{ $del->status }}" class="stop-card bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm space-y-3 relative transition active:scale-[0.995]">
                    <!-- Top Card Header: Stop # and Status Badge -->
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-7 h-7 rounded-xl bg-blue-600 text-white font-mono font-bold text-xs flex items-center justify-center shadow-sm">
                                #{{ $index + 1 }}
                            </span>
                            <div>
                                <span class="font-mono font-bold text-sm text-slate-900 block leading-tight">{{ $del->delivery_number }}</span>
                                <span class="text-[10px] text-slate-400 font-semibold">{{ $del->delivery_date ? \Carbon\Carbon::parse($del->delivery_date)->format('d M Y') : 'Today' }}</span>
                            </div>
                        </div>

                        <div>
                            @if($del->status === 'delivered')
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Delivered
                                </span>
                            @elseif($del->status === 'partially_delivered')
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                    <i class="fa-solid fa-pie-chart text-purple-600"></i> Partial
                                </span>
                            @elseif($del->status === 'rescheduled')
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                    <i class="fa-solid fa-calendar text-indigo-600"></i> Rescheduled
                                </span>
                            @elseif($del->status === 'not_delivered')
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    <i class="fa-solid fa-circle-xmark text-rose-600"></i> Failed
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-amber-100 text-amber-800 border border-amber-200 flex items-center gap-1">
                                    <i class="fa-solid fa-clock text-amber-600"></i> Pending
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Client & Location Details -->
                    <div>
                        <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $del->client->name ?? 'Client Name' }}</h3>
                        <p class="text-xs text-slate-600 mt-1 flex items-start leading-relaxed">
                            <i class="fa-solid fa-location-dot text-rose-500 mr-1.5 mt-0.5 shrink-0 text-sm"></i>
                            <span>{{ $del->client->delivery_address ?? 'No delivery address specified' }}</span>
                        </p>
                    </div>

                    <!-- Order Items Summary -->
                    @if($del->items && $del->items->count() > 0)
                        <div class="bg-slate-50/80 p-2.5 rounded-xl border border-slate-200/60 text-xs space-y-1">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Order Items:</span>
                            @foreach($del->items as $item)
                                <div class="flex justify-between text-slate-700">
                                    <span class="font-semibold">{{ $item->product_name }}</span>
                                    <span class="font-mono text-slate-500">x{{ $item->quantity }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Invoice & Payment breakdown -->
                    <div class="p-3 bg-blue-50/40 rounded-xl border border-blue-100 text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Invoice Amount:</span>
                            <span class="font-bold text-slate-900">₹{{ number_format($del->total_amount, 2) }}</span>
                        </div>
                        @if($del->previous_due > 0)
                            <div class="flex justify-between">
                                <span class="text-slate-500">Previous Dues:</span>
                                <span class="font-bold text-rose-600">₹{{ number_format($del->previous_due, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between pt-1 border-t border-blue-100">
                            <span class="text-slate-500 font-semibold">Workflow Rule:</span>
                            <span class="font-semibold text-blue-700 capitalize">{{ str_replace('_', ' ', $del->workflow_combination) }}</span>
                        </div>
                    </div>

                    <!-- Action Bar Buttons -->
                    <div class="flex items-center space-x-2 pt-1">
                        @if($del->client && $del->client->mobile)
                            <a href="tel:{{ $del->client->mobile }}" class="px-4 py-3 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 rounded-xl text-xs font-bold border border-slate-300 flex items-center justify-center space-x-1.5 transition">
                                <i class="fa-solid fa-phone text-emerald-600 text-sm"></i>
                                <span>Call</span>
                            </a>
                        @endif

                        @if($del->client && $del->client->delivery_address)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($del->client->delivery_address) }}" target="_blank" class="px-3 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold border border-slate-300 flex items-center justify-center space-x-1 transition" title="Open Navigation Maps">
                                <i class="fa-solid fa-map-location-dot text-blue-600 text-sm"></i>
                                <span>Map</span>
                            </a>
                        @endif

                        <button onclick="openDeliveryModal({{ json_encode($del) }})" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition flex items-center justify-center space-x-1.5">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Update Status</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center bg-white border border-slate-200 rounded-2xl text-slate-500 text-sm shadow-sm space-y-3">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-2xl">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <p class="font-bold text-slate-800 text-base">No Assigned Deliveries</p>
                    <p class="text-xs text-slate-400">All stops for today are complete or no new orders are assigned.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Native App Bottom Navigation Bar -->
    <nav class="bg-white border-t border-slate-200 px-6 py-2 flex items-center justify-around fixed bottom-0 left-0 right-0 z-40 shadow-lg shrink-0">
        <a href="{{ route('pwa.driver') }}" class="flex flex-col items-center text-blue-600 font-bold text-[11px] space-y-0.5">
            <i class="fa-solid fa-truck-fast text-lg"></i>
            <span>Stops</span>
        </a>
        <a href="#" onclick="alert('Route Map: Follow assigned stop sequence order #1 to #{{ count($deliveries) }}.')" class="flex flex-col items-center text-slate-400 hover:text-slate-600 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-route text-lg"></i>
            <span>Route</span>
        </a>
        <a href="#" onclick="alert('Support Hotline: Contact Admin Dispatch at 9876543210')" class="flex flex-col items-center text-slate-400 hover:text-slate-600 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-headset text-lg"></i>
            <span>Support</span>
        </a>
        <a href="#" onclick="alert('Driver Account: {{ $user->name }} ({{ $user->username }})')" class="flex flex-col items-center text-slate-400 hover:text-slate-600 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-circle-user text-lg"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Slide-up Light-Theme Status Update Sheet Modal -->
    <div id="driverStatusModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 hidden">
        <div class="bg-white border border-slate-200 rounded-t-3xl sm:rounded-2xl w-full max-w-lg p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div>
                    <h3 class="text-base font-bold text-slate-900" id="modalDelTitle">Complete Delivery</h3>
                    <p class="text-xs text-slate-500">Update delivery outcome & customer verification</p>
                </div>
                <button onclick="document.getElementById('driverStatusModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form id="driverStatusForm" action="" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Delivery Outcome Status *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="border border-slate-200 rounded-xl p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="delivered" checked class="text-blue-600 focus:ring-blue-500">
                            <span class="text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i> Delivered</span>
                        </label>
                        <label class="border border-slate-200 rounded-xl p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="partially_delivered" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-purple-700"><i class="fa-solid fa-pie-chart mr-1"></i> Partial</span>
                        </label>
                        <label class="border border-slate-200 rounded-xl p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="rescheduled" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-indigo-700"><i class="fa-solid fa-calendar mr-1"></i> Reschedule</span>
                        </label>
                        <label class="border border-slate-200 rounded-xl p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="not_delivered" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-rose-700"><i class="fa-solid fa-circle-xmark mr-1"></i> Failed</span>
                        </label>
                    </div>
                </div>

                <div id="otpBlock" class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-2 hidden">
                    <label class="block text-xs font-bold text-amber-800 uppercase tracking-wider">Customer OTP Verification Code *</label>
                    <input type="text" name="otp_code" placeholder="Enter 6-digit OTP code" class="w-full px-4 py-3 bg-white border border-amber-300 rounded-xl text-slate-900 text-lg font-mono font-bold text-center tracking-widest focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Challan Number (if physical copy)</label>
                    <input type="text" name="challan_number" placeholder="Physical Challan #" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Delivery Remarks / Driver Notes</label>
                    <textarea name="remarks" rows="2" placeholder="Recipient notes or remarks..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="pt-2 flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('driverStatusModal').classList.add('hidden')" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Cancel</button>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition">Submit Status</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function filterStops(status) {
            const cards = document.querySelectorAll('.stop-card');
            const tabs = ['all', 'pending', 'delivered'];
            
            tabs.forEach(t => {
                const el = document.getElementById('tab-' + t);
                if (el) {
                    if (t === status) {
                        el.className = 'flex-1 py-2 rounded-xl text-center transition bg-blue-600 text-white shadow-sm';
                    } else {
                        el.className = 'flex-1 py-2 rounded-xl text-center transition hover:text-slate-800 text-slate-500';
                    }
                }
            });

            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                if (status === 'all') {
                    card.style.display = 'block';
                } else if (status === 'pending') {
                    card.style.display = (cardStatus === 'pending' || !cardStatus) ? 'block' : 'none';
                } else if (status === 'delivered') {
                    card.style.display = (cardStatus === 'delivered') ? 'block' : 'none';
                }
            });
        }

        function openDeliveryModal(del) {
            const modal = document.getElementById('driverStatusModal');
            const form = document.getElementById('driverStatusForm');
            const title = document.getElementById('modalDelTitle');
            const otpBlock = document.getElementById('otpBlock');

            title.innerText = 'Update Stop: ' + del.delivery_number;
            form.action = '/driver/deliveries/' + del.id + '/status';

            if (del.otp_required) {
                otpBlock.classList.remove('hidden');
            } else {
                otpBlock.classList.add('hidden');
            }

            modal.classList.remove('hidden');
        }

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Driver PWA Service Worker registered:', reg))
                    .catch(err => console.error('SW registration failed:', err));
            });
        }
    </script>
</body>
</html>
