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
            padding-top: env(safe-area-inset-top, 0px);
            padding-left: env(safe-area-inset-left, 0px);
            padding-right: env(safe-area-inset-right, 0px);
        }
        ::-webkit-scrollbar { display: none; }
        .safe-bottom {
            padding-bottom: max(12px, env(safe-area-inset-bottom, 12px));
        }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 font-sans antialiased flex flex-col overflow-hidden">

    <!-- PWA Live Floating Toast Alert Notification Banners -->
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

    <div id="pwaDynamicToast" class="fixed top-3 left-4 right-4 z-50 bg-blue-600 text-white px-4 py-3 rounded-md shadow-lg border border-blue-500 flex items-center justify-between transition-all duration-300 hidden">
        <div class="flex items-center space-x-2 text-xs font-bold">
            <i class="fa-solid fa-bell text-base" id="toastIcon"></i>
            <span id="toastMessage">Action completed successfully.</span>
        </div>
        <button onclick="hideToast()" class="text-white/80 hover:text-white text-sm font-bold">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Mobile Top Header Bar (Light Mode, Clean Sharp Corners) -->
    <header class="bg-white border-b border-slate-300 px-4 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm shrink-0">
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="w-10 h-10 rounded-md bg-blue-600 flex items-center justify-center font-bold text-white shadow-sm text-lg">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <span class="absolute -bottom-1 -right-1 w-3 h-3 {{ $user->duty_status === 'on_duty' ? 'bg-emerald-500' : 'bg-slate-400' }} border-2 border-white rounded-sm"></span>
            </div>
            <div>
                <h1 class="font-bold text-slate-900 text-sm leading-tight">{{ $user->name }}</h1>
                <p class="text-xs text-blue-600 font-semibold flex items-center gap-1">
                    <i class="fa-solid fa-circle text-[8px] {{ $user->duty_status === 'on_duty' ? 'text-emerald-500' : 'text-slate-400' }}"></i> 
                    <span>{{ $user->duty_status === 'on_duty' ? 'On Duty' : 'Off Duty' }}</span> • Driver Partner
                </p>
            </div>
        </div>
        
        <div class="flex items-center space-x-2">
            <!-- Notifications Button -->
            <button onclick="toggleNotificationsDrawer()" class="relative w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md border border-slate-300 flex items-center justify-center transition" title="Notifications">
                <i class="fa-solid fa-bell text-xs"></i>
                @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                    <span class="absolute -top-1 -right-1 bg-rose-600 text-white font-mono text-[9px] font-bold w-4 h-4 rounded-sm flex items-center justify-center border border-white">
                        {{ $unreadNotificationCount }}
                    </span>
                @endif
            </button>

            <!-- Profile Button -->
            <button onclick="toggleProfileDrawer()" class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md border border-slate-300 flex items-center justify-center transition" title="Profile">
                <i class="fa-solid fa-circle-user text-xs"></i>
            </button>

            <!-- Refresh Button -->
            <button onclick="window.location.reload()" class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md border border-slate-300 flex items-center justify-center transition" title="Refresh">
                <i class="fa-solid fa-rotate text-xs"></i>
            </button>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="w-9 h-9 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-md border border-rose-200 flex items-center justify-center transition" title="Logout">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 p-4 space-y-4 overflow-y-auto pb-24">
        
        <!-- Live System Clock & Duty Banner -->
        <div class="bg-white border border-slate-300 text-slate-900 rounded-md p-4 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">System Live Time</span>
                    <h2 class="text-sm font-bold text-slate-900 mt-0.5" id="dynamicClock">Loading...</h2>
                </div>
                <form action="{{ route('driver.duty.toggle') }}" method="POST">
                    @csrf
                    <button type="submit" onclick="alert('Updating duty status...')" class="px-3 py-2 {{ $user->duty_status === 'on_duty' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-slate-700 hover:bg-slate-800' }} text-white font-bold rounded-md text-xs shadow-sm transition flex items-center space-x-1.5">
                        <i class="fa-solid {{ $user->duty_status === 'on_duty' ? 'fa-toggle-on' : 'fa-toggle-off' }} text-sm"></i>
                        <span>{{ $user->duty_status === 'on_duty' ? 'Go Off Duty' : 'Go On Duty' }}</span>
                    </button>
                </form>
            </div>

            <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                <div class="flex items-center space-x-1.5">
                    <i class="fa-solid fa-stopwatch text-blue-600"></i>
                    <span>Active Time: <strong class="text-slate-900 font-mono" id="dutyDurationText">{{ $user->active_duty_duration }}</strong></span>
                </div>
                <div class="text-[11px] text-slate-500">
                    Started: <span class="font-medium text-slate-800">{{ $user->duty_started_at ? $user->duty_started_at->format('h:i A') : 'Off Duty' }}</span>
                </div>
            </div>
        </div>

        <!-- Metric KPI Cards (Sharp Corners) -->
        <div class="grid grid-cols-4 gap-2">
            <div class="bg-white border border-slate-300 rounded-md p-2.5 text-center shadow-sm">
                <span class="block text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total</span>
                <span class="text-xl font-bold text-slate-900 mt-0.5 block">{{ $deliveries->count() }}</span>
            </div>
            <div class="bg-white border border-amber-300 rounded-md p-2.5 text-center shadow-sm bg-amber-50/30">
                <span class="block text-[9px] font-bold text-amber-800 uppercase tracking-wider">Pending</span>
                <span class="text-xl font-bold text-amber-700 mt-0.5 block">{{ $pendingCount }}</span>
            </div>
            <div class="bg-white border border-emerald-300 rounded-md p-2.5 text-center shadow-sm bg-emerald-50/30">
                <span class="block text-[9px] font-bold text-emerald-800 uppercase tracking-wider">Done</span>
                <span class="text-xl font-bold text-emerald-700 mt-0.5 block">{{ $completedCount }}</span>
            </div>
            <div class="bg-white border border-rose-300 rounded-md p-2.5 text-center shadow-sm bg-rose-50/30">
                <span class="block text-[9px] font-bold text-rose-800 uppercase tracking-wider">Failed</span>
                <span class="text-xl font-bold text-rose-700 mt-0.5 block">{{ $failedCount ?? 0 }}</span>
            </div>
        </div>

        <!-- Filter Tabs (Sharp Corners) -->
        <div class="flex items-center bg-white p-1 rounded-md border border-slate-300 shadow-sm text-xs font-bold text-slate-600">
            <button onclick="filterStops('all')" id="tab-all" class="flex-1 py-2 rounded-md text-center transition bg-blue-600 text-white shadow-sm font-bold">
                All ({{ $deliveries->count() }})
            </button>
            <button onclick="filterStops('pending')" id="tab-pending" class="flex-1 py-2 rounded-md text-center transition hover:text-slate-900">
                Pending ({{ $pendingCount }})
            </button>
            <button onclick="filterStops('delivered')" id="tab-delivered" class="flex-1 py-2 rounded-md text-center transition hover:text-slate-900">
                Done ({{ $completedCount }})
            </button>
            <button onclick="filterStops('not_delivered')" id="tab-not_delivered" class="flex-1 py-2 rounded-md text-center transition hover:text-slate-900">
                Failed ({{ $failedCount ?? 0 }})
            </button>
        </div>

        <!-- Stop Cards List (Sharp Corners) -->
        <div class="space-y-3">
            @forelse($deliveries as $index => $del)
                <div data-status="{{ $del->status }}" class="stop-card bg-white border border-slate-300 rounded-md p-4 shadow-sm space-y-3 relative">
                    <!-- Stop Header -->
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <div class="flex items-center space-x-2">
                            <span class="w-7 h-7 rounded-md bg-blue-600 text-white font-mono font-bold text-xs flex items-center justify-center">
                                #{{ $index + 1 }}
                            </span>
                            <div>
                                <span class="font-mono font-bold text-sm text-slate-900 block leading-tight">{{ $del->delivery_number }}</span>
                                <span class="text-[10px] text-slate-500 font-semibold">{{ $del->delivery_date ? \Carbon\Carbon::parse($del->delivery_date)->format('d M Y') : 'Today' }}</span>
                            </div>
                        </div>

                        <div>
                            @if($del->status === 'delivered')
                                <span class="px-2 py-0.5 text-xs rounded-md font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Delivered
                                </span>
                            @elseif($del->status === 'partially_delivered')
                                <span class="px-2 py-0.5 text-xs rounded-md font-bold bg-purple-100 text-purple-800 border border-purple-300 flex items-center gap-1">
                                    <i class="fa-solid fa-chart-pie text-purple-600"></i> Partial
                                </span>
                            @elseif($del->status === 'rescheduled')
                                <span class="px-2 py-0.5 text-xs rounded-md font-bold bg-indigo-100 text-indigo-800 border border-indigo-300 flex items-center gap-1">
                                    <i class="fa-solid fa-calendar-days text-indigo-600"></i> Rescheduled
                                </span>
                            @elseif($del->status === 'not_delivered')
                                <span class="px-2 py-0.5 text-xs rounded-md font-bold bg-rose-100 text-rose-800 border border-rose-300 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-xmark text-rose-600"></i> Failed
                                </span>
                            @else
                                <span class="px-2 py-0.5 text-xs rounded-md font-bold bg-amber-100 text-amber-800 border border-amber-300 flex items-center gap-1">
                                    <i class="fa-solid fa-clock text-amber-600"></i> Pending
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Client Details -->
                    <div>
                        <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $del->client->name ?? 'Client Name' }}</h3>
                        <p class="text-xs text-slate-600 mt-1 flex items-start leading-relaxed">
                            <i class="fa-solid fa-location-dot text-rose-600 mr-1.5 mt-0.5 shrink-0 text-sm"></i>
                            <span>{{ $del->client->delivery_address ?? 'No delivery address specified' }}</span>
                        </p>
                    </div>

                    <!-- Items Summary -->
                    @if($del->items && $del->items->count() > 0)
                        <div class="bg-slate-50 p-2.5 rounded-md border border-slate-200 text-xs space-y-1">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Order Items:</span>
                            @foreach($del->items as $item)
                                <div class="flex justify-between text-slate-700">
                                    <span class="font-semibold">{{ $item->product_name }}</span>
                                    <span class="font-mono text-slate-600">x{{ $item->quantity }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Payment Summary -->
                    <div class="p-3 bg-blue-50/50 rounded-md border border-blue-200 text-xs space-y-1">
                        <div class="flex justify-between">
                            <span class="text-slate-600">Invoice Amount:</span>
                            <span class="font-bold text-slate-900">₹{{ number_format($del->total_amount, 2) }}</span>
                        </div>
                        @if($del->previous_due > 0)
                            <div class="flex justify-between">
                                <span class="text-slate-600">Previous Dues:</span>
                                <span class="font-bold text-rose-700">₹{{ number_format($del->previous_due, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between pt-1 border-t border-blue-200">
                            <span class="text-slate-600 font-semibold">Workflow Rule:</span>
                            <span class="font-semibold text-blue-800 capitalize">{{ str_replace('_', ' ', $del->workflow_combination) }}</span>
                        </div>
                    </div>

                    <!-- Action Bar Buttons -->
                    <div class="flex items-center space-x-2 pt-1">
                        @if($del->client && $del->client->mobile)
                            <a href="tel:{{ $del->client->mobile }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-md text-xs font-bold border border-slate-300 flex items-center justify-center space-x-1.5 transition">
                                <i class="fa-solid fa-phone text-emerald-600 text-sm"></i>
                                <span>Call</span>
                            </a>
                        @endif

                        @if($del->client && $del->client->delivery_address)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($del->client->delivery_address) }}" target="_blank" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-md text-xs font-bold border border-slate-300 flex items-center justify-center space-x-1 transition" title="Open Maps">
                                <i class="fa-solid fa-map-location-dot text-blue-600 text-sm"></i>
                                <span>Map</span>
                            </a>
                        @endif

                        <button onclick="openDeliveryModal({{ json_encode($del) }})" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-bold shadow-sm transition flex items-center justify-center space-x-1.5">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Update Status</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-white border border-slate-300 rounded-md text-slate-600 text-sm shadow-sm space-y-2">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-md flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <p class="font-bold text-slate-800 text-base">No Assigned Deliveries</p>
                    <p class="text-xs text-slate-500">All stops for today are complete or no new orders are assigned.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Bottom Navigation Bar (Sharp Corners, Light Theme) -->
    <nav class="bg-white border-t border-slate-300 px-4 py-2 flex items-center justify-around fixed bottom-0 left-0 right-0 z-40 shadow-md shrink-0 safe-bottom">
        <a href="{{ route('pwa.driver') }}" class="flex flex-col items-center text-blue-600 font-bold text-[11px] space-y-0.5">
            <i class="fa-solid fa-truck-fast text-lg"></i>
            <span>Deliveries</span>
        </a>
        <a href="#" onclick="alert('Route Stops: Assigned sequence order #1 to #{{ count($deliveries) }}')" class="flex flex-col items-center text-slate-500 hover:text-slate-800 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-route text-lg"></i>
            <span>Route</span>
        </a>
        <a href="#" onclick="toggleNotificationsDrawer()" class="flex flex-col items-center text-slate-500 hover:text-slate-800 font-medium text-[11px] space-y-0.5 relative">
            <i class="fa-solid fa-bell text-lg"></i>
            <span>Notifications</span>
            @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                <span class="absolute -top-1 right-2 bg-rose-600 w-2 h-2 rounded-sm"></span>
            @endif
        </a>
        <a href="#" onclick="toggleProfileDrawer()" class="flex flex-col items-center text-slate-500 hover:text-slate-800 font-medium text-[11px] space-y-0.5">
            <i class="fa-solid fa-circle-user text-lg"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Notifications Drawer Modal -->
    <div id="notificationsDrawer" class="fixed inset-0 bg-slate-900/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 hidden">
        <div class="bg-white border border-slate-300 rounded-t-md sm:rounded-md w-full max-w-lg p-6 space-y-4 shadow-xl max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-bell text-blue-600 text-lg"></i>
                    <h3 class="text-base font-bold text-slate-900">Driver Notifications</h3>
                </div>
                <button onclick="toggleNotificationsDrawer()" class="w-8 h-8 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="space-y-2">
                @forelse($notifications as $notif)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-md space-y-1">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-900">
                            <span>{{ $notif->title }}</span>
                            <span class="text-[10px] text-slate-500 font-normal">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $notif->message }}</p>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-500 text-xs space-y-2">
                        <i class="fa-solid fa-bell-slash text-xl block text-slate-400"></i>
                        <p>No unread notifications at this time.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Profile Drawer Modal -->
    <div id="profileDrawer" class="fixed inset-0 bg-slate-900/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 hidden">
        <div class="bg-white border border-slate-300 rounded-t-md sm:rounded-md w-full max-w-lg p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-id-card text-blue-600 text-lg"></i>
                    <h3 class="text-base font-bold text-slate-900">Driver Account Profile</h3>
                </div>
                <button onclick="toggleProfileDrawer()" class="w-8 h-8 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Full Name</span>
                    <span class="font-bold text-slate-900">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Username</span>
                    <span class="font-bold text-slate-900">{{ $user->username }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Mobile Number</span>
                    <span class="font-bold text-slate-900">{{ $user->mobile ?? 'Not specified' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Duty Status</span>
                    <span class="font-bold {{ $user->duty_status === 'on_duty' ? 'text-emerald-700' : 'text-slate-600' }}">
                        {{ $user->duty_status === 'on_duty' ? 'On Duty' : 'Off Duty' }}
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="pt-2">
                @csrf
                <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-md font-bold text-xs shadow-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Sign Out of Account</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Status Update Sheet Modal -->
    <div id="driverStatusModal" class="fixed inset-0 bg-slate-900/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 hidden">
        <div class="bg-white border border-slate-300 rounded-t-md sm:rounded-md w-full max-w-lg p-6 space-y-4 shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div>
                    <h3 class="text-base font-bold text-slate-900" id="modalDelTitle">Complete Delivery</h3>
                    <p class="text-xs text-slate-500">Update delivery status & customer verification</p>
                </div>
                <button onclick="document.getElementById('driverStatusModal').classList.add('hidden')" class="w-8 h-8 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form id="driverStatusForm" action="" method="POST" onsubmit="return handleStatusSubmit(event)" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Delivery Outcome Status *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="border border-slate-300 rounded-md p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="delivered" checked class="text-blue-600 focus:ring-blue-500">
                            <span class="text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i> Delivered</span>
                        </label>
                        <label class="border border-slate-300 rounded-md p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="partially_delivered" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-purple-700"><i class="fa-solid fa-chart-pie mr-1"></i> Partial</span>
                        </label>
                        <label class="border border-slate-300 rounded-md p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="rescheduled" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-indigo-700"><i class="fa-solid fa-calendar-days mr-1"></i> Reschedule</span>
                        </label>
                        <label class="border border-slate-300 rounded-md p-3 flex items-center space-x-2 cursor-pointer hover:bg-slate-50 transition font-bold text-xs text-slate-800">
                            <input type="radio" name="status" value="not_delivered" class="text-blue-600 focus:ring-blue-500">
                            <span class="text-rose-700"><i class="fa-solid fa-circle-xmark mr-1"></i> Failed</span>
                        </label>
                    </div>
                </div>

                <!-- Delivery Tasks Checklist based on Workflow Requirements -->
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-md space-y-2">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">Client Delivery Requirements *</label>
                    <div class="space-y-1.5 text-xs text-slate-700">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" id="modalReqDrop" checked disabled class="h-4 w-4 text-blue-600 rounded">
                            <span class="font-bold">Delivery Packet Drop</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" id="modalReqChallan" class="h-4 w-4 text-blue-600 rounded">
                            <span class="font-bold">Challan Copy Signed</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" id="modalReqPayment" class="h-4 w-4 text-blue-600 rounded">
                            <span class="font-bold">Payment Collection</span>
                        </label>
                    </div>
                </div>

                <div id="otpBlock" class="p-3 bg-amber-50 border border-amber-300 rounded-md space-y-2">
                    <label class="block text-xs font-bold text-amber-900 uppercase tracking-wider">Customer OTP Verification Code * <span class="text-rose-600">(Mandatory)</span></label>
                    <input type="text" name="otp_code" id="modalOtpInput" required maxlength="6" placeholder="Enter 6-digit OTP code" class="w-full px-3 py-2 bg-white border border-amber-400 rounded-md text-slate-900 text-base font-mono font-bold text-center tracking-widest focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Challan Number (if physical copy)</label>
                    <input type="text" name="challan_number" id="modalChallanInput" placeholder="Physical Challan #" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-md text-slate-900 text-sm font-medium focus:outline-none focus:ring-1 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Delivery Remarks / Driver Notes</label>
                    <textarea name="remarks" rows="2" placeholder="Recipient notes or remarks..." class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-md text-slate-900 text-sm font-medium focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
                </div>

                <div class="pt-2 flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('driverStatusModal').classList.add('hidden')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-xs font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-bold shadow-sm transition">Submit Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script -->
    <script>
        function updateDynamicClock() {
            const now = new Date();
            const options = { weekday: 'long', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
            const timeStr = now.toLocaleDateString('en-US', options);
            const clockEl = document.getElementById('dynamicClock');
            if (clockEl) {
                clockEl.innerText = timeStr;
            }
        }
        setInterval(updateDynamicClock, 1000);
        updateDynamicClock();

        function filterStops(status) {
            const cards = document.querySelectorAll('.stop-card');
            const tabs = ['all', 'pending', 'delivered', 'not_delivered'];
            
            tabs.forEach(t => {
                const el = document.getElementById('tab-' + t);
                if (el) {
                    if (t === status) {
                        el.className = 'flex-1 py-2 rounded-md text-center transition bg-blue-600 text-white shadow-sm font-bold';
                    } else {
                        el.className = 'flex-1 py-2 rounded-md text-center transition hover:text-slate-900 text-slate-600 font-bold';
                    }
                }
            });

            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                if (status === 'all') {
                    card.style.display = 'block';
                } else if (status === 'pending') {
                    card.style.display = (cardStatus === 'pending' || !cardStatus) ? 'block' : 'none';
                } else {
                    card.style.display = (cardStatus === status) ? 'block' : 'none';
                }
            });
        }

        function toggleNotificationsDrawer() {
            const el = document.getElementById('notificationsDrawer');
            el.classList.toggle('hidden');
        }

        function toggleProfileDrawer() {
            const el = document.getElementById('profileDrawer');
            el.classList.toggle('hidden');
        }

        function openDeliveryModal(del) {
            const modal = document.getElementById('driverStatusModal');
            const form = document.getElementById('driverStatusForm');
            const title = document.getElementById('modalDelTitle');

            title.innerText = 'Update Stop: ' + del.delivery_number;
            form.action = '/driver/deliveries/' + del.id + '/status';

            const wf = (del.workflow_combination || '').toLowerCase();
            document.getElementById('modalReqDrop').checked = wf.includes('drop') || wf.includes('delivery') || !wf;
            document.getElementById('modalReqChallan').checked = wf.includes('challan');
            document.getElementById('modalReqPayment').checked = wf.includes('payment');

            if (del.challan_number) {
                document.getElementById('modalChallanInput').value = del.challan_number;
            }

            modal.classList.remove('hidden');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('pwaDynamicToast');
            const msgEl = document.getElementById('toastMessage');
            const iconEl = document.getElementById('toastIcon');
            if (!toast || !msgEl) return;

            msgEl.innerText = message;
            if (type === 'error') {
                toast.className = 'fixed top-3 left-4 right-4 z-50 bg-rose-600 border-rose-500 text-white px-4 py-3 rounded-md shadow-lg border flex items-center justify-between transition-all duration-300';
                iconEl.className = 'fa-solid fa-circle-exclamation text-base';
            } else {
                toast.className = 'fixed top-3 left-4 right-4 z-50 bg-emerald-600 border-emerald-500 text-white px-4 py-3 rounded-md shadow-lg border flex items-center justify-between transition-all duration-300';
                iconEl.className = 'fa-solid fa-circle-check text-base';
            }
            toast.classList.remove('hidden');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 4000);
        }

        function hideToast() {
            const toast = document.getElementById('pwaDynamicToast');
            if (toast) toast.classList.add('hidden');
        }

        // Auto dismiss session toast alert after 4 seconds
        setTimeout(() => {
            const alertToast = document.getElementById('pwaAlertToast');
            if (alertToast) {
                alertToast.style.opacity = '0';
                setTimeout(() => alertToast.remove(), 300);
            }
        }, 4000);

        function handleStatusSubmit(e) {
            const otpInput = document.getElementById('modalOtpInput');
            if (otpInput && !otpInput.value.trim()) {
                alert('MANDATORY ALERT: Verification OTP Code is required to update delivery status!');
                otpInput.focus();
                e.preventDefault();
                return false;
            }
            alert('Status update submitting with OTP code: ' + otpInput.value);
            return true;
        }

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Driver PWA Service Worker registered:', reg))
                    .catch(err => console.error('SW registration failed:', err));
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
