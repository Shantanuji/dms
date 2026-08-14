<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Delivery Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
</head>
<body class="h-full bg-slate-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-14 h-14 bg-gradient-to-tr from-indigo-600 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto text-2xl text-white shadow-xl shadow-indigo-500/20">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Delivery System</h1>
            <p class="text-xs text-indigo-400 font-medium">Laravel 10 + SQLite + Tailwind Edition</p>
        </div>

        @if($errors->any())
            <div class="p-3 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-400 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <p><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="username" id="usernameInput" value="admin" required class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-700/60 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="passwordInput" value="admin123" required class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-700/60 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm transition">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-600/30 transition text-sm flex items-center justify-center space-x-2">
                <span>Sign In to Dashboard</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <!-- Demo Accounts Quick Fill -->
        <div class="pt-4 border-t border-slate-800/80">
            <span class="block text-xs font-semibold text-slate-400 uppercase text-center mb-3">Quick Demo Logins</span>
            <div class="grid grid-cols-3 gap-2">
                <button onclick="fillAuth('admin', 'admin123')" class="px-2.5 py-2 bg-slate-800 hover:bg-indigo-900/50 border border-slate-700 hover:border-indigo-500 text-slate-300 hover:text-white rounded-lg text-xs font-medium transition text-center">
                    <i class="fa-solid fa-user-shield block text-indigo-400 mb-1 text-sm"></i> Admin
                </button>
                <button onclick="fillAuth('driver2', 'admin123')" class="px-2.5 py-2 bg-slate-800 hover:bg-emerald-900/50 border border-slate-700 hover:border-emerald-500 text-slate-300 hover:text-white rounded-lg text-xs font-medium transition text-center">
                    <i class="fa-solid fa-truck block text-emerald-400 mb-1 text-sm"></i> Driver
                </button>
                <button onclick="fillAuth('clientb_991', 'admin123')" class="px-2.5 py-2 bg-slate-800 hover:bg-cyan-900/50 border border-slate-700 hover:border-cyan-500 text-slate-300 hover:text-white rounded-lg text-xs font-medium transition text-center">
                    <i class="fa-solid fa-store block text-cyan-400 mb-1 text-sm"></i> Client B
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
