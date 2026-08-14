<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100 text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Delivery Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
</head>
<body class="h-full bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-slate-300 rounded-md shadow-md p-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-blue-600 rounded-md flex items-center justify-center mx-auto text-xl text-white shadow-sm">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Delivery System</h1>
            <p class="text-xs text-blue-600 font-semibold">Laravel + MySQL Production Edition</p>
        </div>

        @if($errors->any())
            <div class="p-3 bg-rose-50 border border-rose-200 rounded-md text-rose-700 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <p><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="username" id="usernameInput" value="admin" required class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-md text-slate-900 focus:outline-none focus:border-blue-600 text-sm transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="passwordInput" value="admin123" required class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-md text-slate-900 focus:outline-none focus:border-blue-600 text-sm transition">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md shadow-sm transition text-sm flex items-center justify-center space-x-2">
                <span>Sign In to Dashboard</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <!-- Demo Accounts Quick Fill -->
        <div class="pt-4 border-t border-slate-200">
            <span class="block text-xs font-semibold text-slate-500 uppercase text-center mb-3">Quick Demo Logins</span>
            <div class="grid grid-cols-3 gap-2">
                <button onclick="fillAuth('admin', 'admin123')" class="px-2.5 py-2 bg-slate-50 hover:bg-blue-50 border border-slate-300 hover:border-blue-500 text-slate-700 hover:text-blue-700 rounded-md text-xs font-semibold transition text-center">
                    <i class="fa-solid fa-user-shield block text-blue-600 mb-1 text-sm"></i> Admin
                </button>
                <button onclick="fillAuth('driver1', 'admin123')" class="px-2.5 py-2 bg-slate-50 hover:bg-emerald-50 border border-slate-300 hover:border-emerald-500 text-slate-700 hover:text-emerald-700 rounded-md text-xs font-semibold transition text-center">
                    <i class="fa-solid fa-truck block text-emerald-600 mb-1 text-sm"></i> Driver
                </button>
                <button onclick="fillAuth('clientb_991', 'admin123')" class="px-2.5 py-2 bg-slate-50 hover:bg-sky-50 border border-slate-300 hover:border-sky-500 text-slate-700 hover:text-sky-700 rounded-md text-xs font-semibold transition text-center">
                    <i class="fa-solid fa-store block text-sky-600 mb-1 text-sm"></i> Client
                </button>
            </div>
        </div>
    </div>

    <script>
        function fillAuth(username, password) {
            document.getElementById('usernameInput').value = username;
            document.getElementById('passwordInput').value = password;
        }
    </script>
</body>
</html>
