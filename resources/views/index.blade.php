@extends('layouts.app')

@section('title', 'DMS Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Loading Indicator -->
    <div x-show="loading" class="flex justify-center items-center py-10">
        <svg class="animate-spin h-8 w-8 text-brand-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </div>

    <div x-show="!loading">
        <!-- ========================================== -->
        <!--     SUPER ADMIN / MANAGEMENT DASHBOARD     -->
        <!-- ========================================== -->
        <div x-show="!user.role || user.role === 'super_admin' || user.role === 'admin'" class="space-y-6">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-5 flex items-center relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500"></div>
                    <div class="rounded-sm bg-blue-50 p-3 mr-4 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Clients Master</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="dashboardStats.totalClients || 0"></p>
                    </div>
                </div>

                <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-5 flex items-center relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-purple-500"></div>
                    <div class="rounded-sm bg-purple-50 p-3 mr-4 text-purple-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Route Divisions</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="dashboardStats.activeRoutes || 0"></p>
                    </div>
                </div>

                <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-5 flex items-center relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-orange-500"></div>
                    <div class="rounded-sm bg-orange-50 p-3 mr-4 text-orange-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Daily Scheduled</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="dashboardStats.todaysDeliveries || 0"></p>
                    </div>
                </div>

                <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-5 flex items-center relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-500"></div>
                    <div class="rounded-sm bg-emerald-50 p-3 mr-4 text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Completed Drops</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="dashboardStats.completedDeliveries || 0"></p>
                    </div>
                </div>
            </div>

            <!-- Quick Operational Actions & Live Dispatch Feed -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Live Deliveries Summary Feed -->
                <div class="lg:col-span-2 bg-white rounded-sm shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-bold text-gray-800 text-base">Active Dispatch & Operational Status</h3>
                            <p class="text-xs text-gray-500">Real-time status of today's drops and temporary orders</p>
                        </div>
                        <a href="{{ url('/deliveries') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">View All Deliveries &rarr;</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                                <tr>
                                    <th class="p-3">Challan / Bill</th>
                                    <th class="p-3">Client</th>
                                    <th class="p-3">Zone Route</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="del in recentDeliveries" :key="del.id">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="p-3 font-mono font-bold text-brand-600" x-text="`DEL-${del.delivery_number}`"></td>
                                        <td class="p-3 font-semibold text-slate-800" x-text="getClientName(del.client_id)"></td>
                                        <td class="p-3 text-slate-500" x-text="getRouteName(del.route_id)"></td>
                                        <td class="p-3">
                                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                                                  :class="del.status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : (del.status === 'rescheduled' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800')"
                                                  x-text="del.status"></span>
                                        </td>
                                        <td class="p-3 text-right">
                                            <button @click="openEditDeliveryModal(del)" class="text-slate-500 hover:text-brand-600 font-bold">Edit</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="recentDeliveries.length === 0">
                                    <td colspan="5" class="p-6 text-center text-slate-400 text-xs">No active deliveries recorded today. Click Schedule Delivery to begin.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions Widget -->
                <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-base mb-1">Quick Operational Dispatch</h3>
                        <p class="text-xs text-gray-500 mb-5">Common administrative tasks and route tools</p>

                        <div class="space-y-3">
                            <button @click="openCreateDeliveryModal()" class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-sm shadow-sm transition flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                <span>Schedule New Delivery</span>
                            </button>

                            <a href="{{ url('/clients') }}" class="w-full py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-sm transition flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                <span>Add Client Master</span>
                            </a>

                            <a href="{{ url('/routes') }}" class="w-full py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-sm transition flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                <span>Manage Route Zones</span>
                            </a>

                            <a href="{{ url('/setup') }}" class="w-full py-2.5 px-4 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-sm border border-amber-200 transition flex items-center justify-center space-x-2">
                                <span><i class="fa-solid fa-bolt mr-1"></i> Database Setup & Installer</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                        <span class="text-[11px] text-slate-400 font-medium">System Status: <strong class="text-emerald-600 font-bold">Online & Active</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!--           DRIVER PORTAL VIEW               -->
        <!-- ========================================== -->
        <div x-show="user.role === 'delivery_partner'" class="space-y-6" x-cloak>
            <div class="bg-brand-600 text-white rounded-sm p-6 shadow-md">
                <h2 class="text-xl font-bold">Welcome, <span x-text="user.name"></span></h2>
                <p class="text-xs text-brand-100 mt-1">Delivery Partner Dispatch Portal</p>
            </div>

            <div class="bg-white rounded-sm border border-slate-200 p-6 shadow-sm">
                <h3 class="font-bold text-slate-800 text-base mb-4">Assigned Delivery Drops</h3>
                <div class="space-y-4">
                    <template x-for="del in recentDeliveries" :key="del.id">
                        <div class="p-4 border rounded-sm flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0"
                             :class="del.status === 'delivered' ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200'">
                            <div>
                                <span class="font-mono font-bold text-brand-600 text-xs" x-text="`DEL-${del.delivery_number}`"></span>
                                <h4 class="font-bold text-slate-900 text-sm mt-0.5" x-text="getClientName(del.client_id)"></h4>
                                <p class="text-xs text-slate-500 mt-1" x-text="del.instructions || 'Standard Drop'"></p>
                            </div>

                            <div class="flex items-center space-x-2">
                                <template x-if="del.status === 'pending'">
                                    <button @click="updateDeliveryStatus(del.id, 'delivered')" class="px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded shadow hover:bg-emerald-700 transition">
                                        Mark Delivered
                                    </button>
                                </template>
                                <span class="px-3 py-1 text-xs font-bold uppercase rounded"
                                      :class="del.status === 'delivered' ? 'bg-emerald-200 text-emerald-900' : 'bg-slate-200 text-slate-700'"
                                      x-text="del.status"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!--           CLIENT PORTAL VIEW               -->
        <!-- ========================================== -->
        <div x-show="user.role === 'client'" class="space-y-6" x-cloak>
            <div class="bg-slate-900 text-white rounded-sm p-6 shadow-md">
                <h2 class="text-xl font-bold">Client Portal</h2>
                <p class="text-xs text-slate-400 mt-1">Track your active deliveries and bills</p>
            </div>

            <div class="bg-white rounded-sm border border-slate-200 p-6 shadow-sm">
                <h3 class="font-bold text-slate-800 text-base mb-4">Your Active Deliveries</h3>
                <div class="space-y-3">
                    <template x-for="del in clientActiveDeliveries" :key="del.id">
                        <div class="p-4 border border-slate-200 rounded-sm flex justify-between items-center bg-slate-50">
                            <div>
                                <span class="font-mono font-bold text-brand-600 text-xs" x-text="`DEL-${del.delivery_number}`"></span>
                                <p class="text-xs text-slate-500 mt-1" x-text="`Delivery Date: ${del.delivery_date}`"></p>
                            </div>
                            <div>
                                <span class="px-3 py-1 text-xs font-bold uppercase rounded bg-blue-100 text-blue-800" x-text="del.status"></span>
                            </div>
                        </div>
                    </template>
                    <div x-show="clientActiveDeliveries.length === 0" class="text-center py-6 text-slate-400 text-xs font-semibold">
                        No active deliveries found for your account.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
