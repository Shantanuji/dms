@extends('layouts.app')

@section('title', 'DMS - Clients Master')
@section('page_title', 'Clients Master Registry')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Action Bar -->
    <div class="bg-white rounded-sm shadow-sm border border-gray-200 p-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <input type="text" x-model="clientSearch" @input="currentPage = 1" placeholder="Search clients by name or mobile..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 focus:border-brand-500">
        </div>

        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end">
            <button @click="importModalOpen = true" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-sm text-xs font-bold uppercase tracking-wider transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Import CSV
            </button>

            <button @click="exportClientsToCsv()" class="px-3.5 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-sm text-xs font-bold uppercase tracking-wider transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export CSV
            </button>

            <button @click="openClientModal()" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-xs font-bold uppercase tracking-wider shadow-sm transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add New Client
            </button>
        </div>
    </div>

    <!-- Client List Table -->
    <div class="bg-white rounded-sm shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-gray-200">
                        <th class="px-3.5 py-3 w-28">Client ID</th>
                        <th class="px-3.5 py-3">Client Name</th>
                        <th class="px-3.5 py-3">Contact Info</th>
                        <th class="px-3.5 py-3">Portal Username</th>
                        <th class="px-3.5 py-3">Delivery Address</th>
                        <th class="px-3.5 py-3 w-20">Status</th>
                        <th class="px-3.5 py-3 text-right w-48">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700 text-xs">
                    <template x-for="client in paginatedClients" :key="client.id">
                        <tr class="hover:bg-blue-50/20 transition-colors">
                            <td class="px-3.5 py-3">
                                <span class="font-mono font-bold text-[11px] bg-slate-100 text-slate-700 px-2 py-0.5 border border-slate-200 rounded-sm select-all" x-text="`CLT-${String(client.id).padStart(4, '0')}`"></span>
                            </td>
                            <td class="px-3.5 py-3">
                                <div class="font-bold text-slate-900 text-xs" x-text="client.name"></div>
                            </td>
                            <td class="px-3.5 py-3">
                                <div class="font-medium text-slate-800" x-text="client.mobile"></div>
                                <div class="text-[11px] text-slate-400" x-text="client.email || 'No email'"></div>
                            </td>
                            <td class="px-3.5 py-3">
                                <span class="font-mono text-[11px] text-blue-600 bg-blue-50 px-1.5 py-0.5 border border-blue-100 rounded-sm font-semibold select-all" x-text="client.client_username"></span>
                            </td>
                            <td class="px-3.5 py-3 text-slate-500 truncate max-w-[180px]" x-text="client.delivery_address" :title="client.delivery_address"></td>
                            <td class="px-3.5 py-3">
                                <button @click="toggleClientStatus(client)" 
                                        title="Click to Toggle Active / Inactive" 
                                        class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-sm transition cursor-pointer select-none" 
                                        :class="client.status === 'inactive' ? 'text-slate-600 bg-slate-100 border border-slate-300 hover:bg-slate-200' : 'text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100'">
                                    <span class="w-1.5 h-1.5 mr-1 rounded-full" :class="client.status === 'inactive' ? 'bg-slate-400' : 'bg-emerald-500'"></span>
                                    <span x-text="client.status === 'inactive' ? 'Inactive' : 'Active'"></span>
                                </button>
                            </td>
                            <td class="px-3.5 py-3 text-right">
                                <div class="inline-flex items-center space-x-1">
                                    <!-- Direct secure admin bypass login icon -->
                                    <a :href="`/api/auth/bypass-login?client_id=${client.id}&token=super_admin_bypass_secret`" target="_blank" title="Login to Client Portal" class="p-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-sm transition inline-flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                    </a>
                                    <!-- Edit icon -->
                                    <button @click="openClientModal(client)" title="Edit Client Details" class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 rounded-sm transition inline-flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <!-- Delete icon -->
                                    <button @click="deleteClient(client.id)" title="Delete Client Account" class="p-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-sm transition inline-flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredClients.length === 0">
                        <td colspan="7" class="text-center py-8 text-gray-400">No clients found matching your search.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-3 border-t border-gray-200 bg-gray-50/50 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-600">
            <div class="flex items-center space-x-2">
                <span>Showing</span>
                <span class="font-bold" x-text="filteredClients.length === 0 ? 0 : ((currentPage - 1) * pageSize) + 1"></span>
                <span>to</span>
                <span class="font-bold" x-text="Math.min(currentPage * pageSize, filteredClients.length)"></span>
                <span>of</span>
                <span class="font-bold" x-text="filteredClients.length"></span>
                <span>clients</span>

                <select x-model.number="pageSize" @change="currentPage = 1" class="ml-3 px-2 py-1 border border-gray-300 rounded-sm text-xs bg-white focus:outline-none">
                    <option :value="10">10 / page</option>
                    <option :value="25">25 / page</option>
                    <option :value="50">50 / page</option>
                    <option :value="100">100 / page</option>
                </select>
            </div>

            <div class="flex items-center space-x-1.5">
                <button @click="currentPage--" :disabled="currentPage <= 1" class="px-3 py-1.5 border border-gray-300 rounded-sm bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed font-medium">Previous</button>
                <span class="px-3 py-1.5 font-bold text-slate-800 bg-white border border-gray-200 rounded-sm" x-text="`Page ${currentPage} of ${totalClientPages}`"></span>
                <button @click="currentPage++" :disabled="currentPage >= totalClientPages" class="px-3 py-1.5 border border-gray-300 rounded-sm bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed font-medium">Next</button>
            </div>
        </div>
    </div>

</div>

<!-- Modals -->
<div x-show="clientModalOpen" class="fixed inset-0 z-50 flex justify-end" x-cloak>
    <div x-show="clientModalOpen" x-transition.opacity @click="clientModalOpen = false" class="absolute inset-0 bg-gray-900 bg-opacity-50"></div>
    
    <div x-show="clientModalOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" 
         class="relative w-full max-w-md bg-white h-full shadow-2xl flex flex-col p-6 overflow-y-auto">
        
        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
            <h2 class="text-lg font-bold text-gray-800" x-text="clientForm.id ? 'Edit Client Profile' : 'Register New Client Master'"></h2>
            <button @click="clientModalOpen = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form @submit.prevent="saveClient" class="space-y-4 flex-1">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Client Name *</label>
                <input type="text" x-model="clientForm.name" placeholder="Enter business name" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Mobile Number *</label>
                <input type="tel" x-model="clientForm.mobile" placeholder="Contact number" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email (Optional)</label>
                <input type="email" x-model="clientForm.email" placeholder="Billing email" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Delivery Address Drop point *</label>
                <textarea rows="2" x-model="clientForm.delivery_address" @input="syncBillingAddress()" placeholder="Drop point physical location" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" required></textarea>
            </div>
            <div class="flex items-center mb-2">
                <input id="sameAddressCheck" type="checkbox" x-model="clientForm.sameAsDelivery" @change="syncBillingAddress()" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-gray-300 rounded">
                <label for="sameAddressCheck" class="ml-2 block text-xs text-slate-500 font-semibold select-none cursor-pointer">Billing Address same as Delivery Drop</label>
            </div>
            <div x-show="!clientForm.sameAsDelivery">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Billing Address *</label>
                <input type="text" x-model="clientForm.billing_address" placeholder="Physical invoicing address" class="w-full px-3 py-2 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-brand-500" :required="!clientForm.sameAsDelivery">
            </div>
            <div class="pt-4 border-t border-gray-100 flex space-x-3">
                <button type="button" @click="clientModalOpen = false" class="flex-1 py-2 border border-gray-300 rounded-sm text-sm font-semibold hover:bg-slate-50">Cancel</button>
                <button type="submit" class="flex-1 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold shadow-sm">Save Client</button>
            </div>
        </form>
    </div>
</div>

<div x-show="credentialsModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
    <div class="bg-white rounded-sm p-6 max-w-md w-full border border-slate-200 shadow-xl space-y-4 text-center">
        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
        <div>
            <h3 class="text-base font-bold text-gray-800">Client Portal Registered</h3>
            <p class="text-xs text-gray-500 mt-1">Credentials have been generated. Share these details with the client for portal login.</p>
        </div>
        
        <div class="bg-slate-50 border border-slate-200 rounded-sm p-4 font-mono text-left text-xs space-y-2">
            <p class="text-gray-600"><span class="font-bold text-slate-700">Username:</span> <span class="font-bold text-brand-600 select-all" x-text="newCredentials.username"></span></p>
            <p class="text-gray-600"><span class="font-bold text-slate-700">Password:</span> <span class="font-bold text-slate-900 select-all" x-text="newCredentials.password"></span></p>
        </div>

        <button type="button" @click="credentialsModalOpen = false" class="w-full py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-sm text-sm font-semibold transition-colors">
            Done
        </button>
    </div>
</div>

<div x-show="importModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
    <div class="bg-white rounded-sm p-6 max-w-md w-full border border-slate-200 shadow-xl space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-slate-800">Bulk Client CSV Import</h3>
            <button @click="importModalOpen = false" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="bg-blue-50/60 border border-blue-100 p-3.5 rounded-sm text-xs text-blue-800 space-y-2">
            <p class="font-bold">Instructions:</p>
            <p>Upload a CSV file containing client records. Headers: <code class="font-mono bg-white px-1 py-0.5 rounded border border-blue-200">Name, Mobile, Email, DeliveryAddress, BillingAddress</code>.</p>
            <button type="button" @click="downloadSampleCsv()" class="inline-flex items-center text-blue-700 font-bold hover:underline">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Sample CSV Template
            </button>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Select CSV File</label>
            <input type="file" accept=".csv" @change="uploadCsvFile($event)" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-sm file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 border border-slate-300 rounded-sm p-1 cursor-pointer">
        </div>

        <div class="pt-2 flex justify-end">
            <button type="button" @click="importModalOpen = false" class="px-4 py-2 border border-gray-300 rounded-sm text-xs font-semibold hover:bg-slate-50">Cancel</button>
        </div>
    </div>
</div>
@endsection
