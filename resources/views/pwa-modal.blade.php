<!-- PWA Installation Modal Component -->
<div x-show="pwaModalOpen" x-transition x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div @click.away="pwaModalOpen = false" class="bg-white rounded-md shadow-xl max-w-md w-full p-6 border border-slate-300 relative text-left">
        <button @click="pwaModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <div class="text-center mb-5">
            <div class="inline-flex bg-blue-600 text-white p-3 rounded-md shadow-sm mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Install DMS Mobile & Desktop App</h3>
            <p class="text-xs text-slate-500 mt-1">Get fast 1-click access directly from your device home screen</p>
        </div>
        
        <div class="space-y-3 text-xs text-slate-700 bg-slate-50 p-4 rounded-md border border-slate-200 mb-5">
            <div class="flex items-start space-x-2.5">
                <span class="font-bold text-blue-600 shrink-0">Android:</span>
                <span>Tap Chrome menu (<strong>⋮</strong>) at top right and select <strong>"Install App"</strong> or <strong>"Add to Home screen"</strong>.</span>
            </div>
            <div class="flex items-start space-x-2.5">
                <span class="font-bold text-blue-600 shrink-0">iPhone / iOS:</span>
                <span>Tap Safari Share button (<strong>⎋</strong>) at bottom bar & tap <strong>"Add to Home Screen"</strong>.</span>
            </div>
            <div class="flex items-start space-x-2.5">
                <span class="font-bold text-blue-600 shrink-0">Desktop:</span>
                <span>Click the install icon (<strong>⊕</strong>) in your browser address bar.</span>
            </div>
        </div>

        <button @click="pwaModalOpen = false" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-md text-xs shadow-sm transition">
            Got it, thanks!
        </button>
    </div>
</div>
