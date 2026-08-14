// Updated client-side library for paper/wholesale DMS workflows

document.addEventListener('alpine:init', () => {
    Alpine.data('globalApp', () => ({
        sidebarOpen: false,
        user: { name: '', role: '', clientId: null },
        clients: [],
        deliveries: [],
        routes: [],
        payments: [],
        users: [],
        notifications: [],
        reportsData: null,
        loading: false,
        settings: { business_name: 'Paper Wholesale DMS', currency: '₹' },

        // Modals & UI Toggles
        clientModalOpen: false,
        userModalOpen: false,
        deliveryModalOpen: false,
        credentialsModalOpen: false,
        newCredentials: { username: '', password: '' },

        // Forms
        clientForm: { id: null, name: '', mobile: '', email: '', delivery_address: '', billing_address: '', area_route_id: '', subcategory_id: '', sameAsDelivery: false },
        userForm: { id: null, name: '', username: '', password: '', role: 'delivery_partner', mobile: '', email: '', status: 'active' },
        deliveryForm: {
            client_id: '',
            bill_number: '',
            route_id: '',
            delivery_date: new Date().toISOString().split('T')[0],
            instructions: '',
            workflow_combination: 'delivery_payment',
            otp_required: false,
            is_temporary: false,
            items: [{ product_name: '', quantity: 1, unit_price: 0 }]
        },
        paymentForm: { client_id: '', delivery_id: '', amount_received: '', payment_method: 'cash', notes: '' },

        // Filters & Search
        clientSearch: '',
        deliveryFilterTab: 'today', // 'today' or 'all'
        notificationsOpen: false,

        async init() {
            // Validate login status
            try {
                const res = await fetch('/api/auth/me');
                if (!res.ok) {
                    window.location.href = '/login.html';
                    return;
                }
                const data = await res.json();
                if (data.loggedIn) {
                    this.user = data.user;
                } else {
                    window.location.href = '/login.html';
                    return;
                }
            } catch (err) {
                window.location.href = '/login.html';
                return;
            }

            this.fetchSettings();

            // Page-specific initialization hooks
            const pageName = this.getCurrentPage();
            if (pageName === 'index.html' || pageName === 'index') {
                this.loadDashboard();
            } else if (pageName === 'clients.html') {
                this.loadClientsPage();
            } else if (pageName === 'deliveries.html') {
                this.loadDeliveriesPage();
            } else if (pageName === 'manual-routes.html') {
                this.loadRoutesPage();
            } else if (pageName === 'payments.html') {
                this.loadPaymentsPage();
            } else if (pageName === 'users.html') {
                this.loadUsersPage();
            } else if (pageName === 'reports.html') {
                this.loadReportsPage();
            } else if (pageName === 'settings.html') {
                this.loadSettingsPage();
            }
        },

        getCurrentPage() {
            const path = window.location.pathname;
            return path.split('/').pop() || 'index.html';
        },

        async logout() {
            try {
                await fetch('/api/auth/logout', { method: 'POST' });
                window.location.href = '/login.html';
            } catch (err) {
                console.error('Logout error', err);
            }
        },

        async fetchSettings() {
            try {
                const res = await fetch('/api/settings');
                if (res.ok) {
                    this.settings = await res.json();
                }
            } catch (e) {
                console.error(e);
            }
        },

        formatPrice(amount) {
            const sym = this.settings.currency || '₹';
            const num = parseFloat(amount) || 0;
            return `${sym} ${num.toFixed(2)}`;
        },

        // --- Dashboard Loader ---
        dashboardStats: {
            totalClients: 0,
            activeRoutes: 0,
            todaysDeliveries: 0,
            pendingDeliveries: 0,
            completedDeliveries: 0,
            temporaryDeliveries: 0
        },
        recentDeliveries: [],
        partnerAssignedRoutes: [],
        clientActiveDeliveries: [], // For Client Portal view
        async loadDashboard() {
            this.loading = true;
            try {
                // Fetch Clients
                const clientsRes = await fetch('/api/clients');
                const allClients = await clientsRes.json();
                this.clients = allClients;
                this.dashboardStats.totalClients = allClients.length;

                // Fetch routes
                const routesRes = await fetch('/api/routes');
                const allRoutes = await routesRes.json();
                this.routes = allRoutes;
                this.dashboardStats.activeRoutes = allRoutes.length;

                // Fetch deliveries
                const delRes = await fetch('/api/deliveries?show_all=true');
                const allDeliveries = await delRes.json();
                this.deliveries = allDeliveries;

                const todayStr = new Date().toISOString().split('T')[0];
                const activeDels = allDeliveries.filter(d => d.delivery_date === todayStr || d.is_temporary === true);
                
                this.dashboardStats.todaysDeliveries = activeDels.length;
                this.dashboardStats.pendingDeliveries = activeDels.filter(d => d.status === 'pending').length;
                this.dashboardStats.completedDeliveries = activeDels.filter(d => d.status === 'delivered').length;
                this.dashboardStats.temporaryDeliveries = activeDels.filter(d => d.is_temporary === true).length;
                
                // Show latest 10 active operational drops on dashboard
                this.recentDeliveries = activeDels.slice(-10).reverse();

                // If Client Portal, filter their deliveries
                if (this.user.role === 'client') {
                    this.clientActiveDeliveries = allDeliveries.filter(d => d.client_id === this.user.clientId);
                }

                // If driver, load assigned routes
                if (this.user.role === 'delivery_partner') {
                    const myRoutesRes = await fetch('/api/routes');
                    this.partnerAssignedRoutes = await myRoutesRes.json();
                }

                // If Admin, load notifications
                if (this.user.role === 'super_admin') {
                    const notifyRes = await fetch('/api/notifications');
                    if (notifyRes.ok) {
                        this.notifications = await notifyRes.json();
                    }
                }
            } catch (err) {
                console.error('Error loading dashboard stats', err);
            } finally {
                this.loading = false;
            }
        },

        // --- Clients Master Page ---
        async loadClientsPage() {
            // Load routes list for dropdown select mapping
            try {
                const routesRes = await fetch('/api/routes');
                this.routes = await routesRes.json();
            } catch(e) {}
            this.loadClients();
        },
        async loadClients() {
            try {
                const res = await fetch('/api/clients');
                this.clients = await res.json();
            } catch (e) { console.error(e); }
        },
        get filteredClients() {
            if (!this.clientSearch) return this.clients;
            const q = this.clientSearch.toLowerCase();
            return this.clients.filter(c => c.name.toLowerCase().includes(q) || c.mobile.includes(q));
        },
        openClientModal(client = null) {
            if (client) {
                this.clientForm = { ...client, sameAsDelivery: client.billing_address === client.delivery_address };
            } else {
                this.clientForm = { id: null, name: '', mobile: '', email: '', delivery_address: '', billing_address: '', area_route_id: '', sameAsDelivery: true };
            }
            this.clientModalOpen = true;
        },
        syncBillingAddress() {
            if (this.clientForm.sameAsDelivery) {
                this.clientForm.billing_address = this.clientForm.delivery_address;
            }
        },
        async saveClient() {
            this.syncBillingAddress();
            const method = this.clientForm.id ? 'PUT' : 'POST';
            const url = this.clientForm.id ? `/api/clients/${this.clientForm.id}` : '/api/clients';
            
            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.clientForm)
                });
                if (res.ok) {
                    const data = await res.json();
                    this.clientModalOpen = false;
                    this.loadClients();
                    
                    // If creating a new client, show their portal username and password
                    if (method === 'POST' && data.credentials) {
                        this.newCredentials = data.credentials;
                        this.credentialsModalOpen = true;
                    }
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save client master.');
                }
            } catch (e) {
                console.error(e);
            }
        },
        async deleteClient(id) {
            if (!confirm('Are you sure you want to delete this client and their portal account?')) return;
            try {
                const res = await fetch(`/api/clients/${id}`, { method: 'DELETE' });
                if (res.ok) this.loadClients();
            } catch (e) { console.error(e); }
        },

        // --- Deliveries Page ---
        selectedClientDefaultRouteName: '',
        async loadDeliveriesPage() {
            this.loadClients(); // Populate clients select dropdown
            try {
                const routesRes = await fetch('/api/routes');
                this.routes = await routesRes.json();
                
                const res = await fetch('/api/deliveries?show_all=true');
                this.deliveries = await res.json();
            } catch (e) { console.error(e); }
        },
        onDeliveryClientChange() {
            const client = this.clients.find(c => c.id === parseInt(this.deliveryForm.client_id));
            if (client && client.area_route_id) {
                const route = this.routes.find(r => r.id === client.area_route_id);
                this.selectedClientDefaultRouteName = route ? route.name : 'Unknown Route';
                this.deliveryForm.route_id = client.area_route_id;
            } else {
                this.selectedClientDefaultRouteName = 'No Route Assigned';
                this.deliveryForm.route_id = '';
            }
        },
        addDeliveryItem() {
            this.deliveryForm.items.push({ product_name: '', quantity: 1, unit_price: 0 });
        },
        removeDeliveryItem(index) {
            this.deliveryForm.items.splice(index, 1);
        },
        get deliveryTotalAmount() {
            return this.deliveryForm.items.reduce((acc, item) => {
                const qty = parseInt(item.quantity) || 0;
                const price = parseFloat(item.unit_price) || 0;
                return acc + (qty * price);
            }, 0);
        },
        async saveDelivery() {
            try {
                const res = await fetch('/api/deliveries', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.deliveryForm)
                });
                if (res.ok) {
                    alert('Delivery order scheduled successfully.');
                    this.loadDeliveriesPage();
                    this.deliveryForm = {
                        client_id: '',
                        bill_number: '',
                        route_id: '',
                        delivery_date: new Date().toISOString().split('T')[0],
                        instructions: '',
                        workflow_combination: 'delivery_payment',
                        otp_required: false,
                        is_temporary: false,
                        items: [{ product_name: '', quantity: 1, unit_price: 0 }]
                    };
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save delivery.');
                }
            } catch (e) { console.error(e); }
        },
        async updateDeliveryStatus(id, status, challan = '', pMode = 'cash') {
            const delivery = this.deliveries.find(d => d.id === id);
            
            // Handle OTP verification flow for driver deliveries
            if (status === 'delivered' && delivery && delivery.otp_required) {
                const code = prompt('SECURITY DROPPING: Enter client verification OTP code to proceed:');
                if (!code) return;
                
                try {
                    const verifyRes = await fetch(`/api/deliveries/${id}/verify-otp`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ otp: code })
                    });
                    
                    if (verifyRes.ok) {
                        alert('OTP verification complete. Drop confirmed.');
                        this.loadDashboard();
                        
                        // If payment combination is selected, log payment record automatically
                        if (['delivery_payment', 'delivery_payment_challan'].includes(delivery.workflow_combination)) {
                            this.logAutomatedPayment(delivery, pMode);
                        }
                    } else {
                        const err = await verifyRes.json();
                        alert(err.error || 'Verification failed.');
                    }
                } catch(e) { console.error(e); }
                return;
            }

            // Normal status update (no OTP or rescheduled/failed status)
            try {
                const res = await fetch(`/api/deliveries/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ status, challan_number: challan })
                });
                if (res.ok) {
                    this.loadDashboard();
                    alert('Delivery status updated.');
                    
                    // If marked delivered and payment included, record payment log
                    if (status === 'delivered' && delivery && ['delivery_payment', 'delivery_payment_challan'].includes(delivery.workflow_combination)) {
                        this.logAutomatedPayment(delivery, pMode);
                    }
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to update delivery.');
                }
            } catch (e) { console.error(e); }
        },
        async logAutomatedPayment(delivery, method) {
            try {
                await fetch('/api/payments', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        client_id: delivery.client_id,
                        delivery_id: delivery.id,
                        amount_received: delivery.total_amount,
                        payment_method: method,
                        notes: `Automated ledger capture on driver drop DEL-${delivery.delivery_number}`
                    })
                });
            } catch(e) {
                console.error('Failed to log payment transaction.', e);
            }
        },

        // --- Permanent Routes & Drag & Drop Category Page ---
        routeForm: { id: null, name: '', category: '', driver_id: '', notes: '', route_code: '' },
        subCategoryModalOpen: false,
        subCategoryForm: { route_id: null, id: null, name: '', code: '', driver_id: '' },
        driversList: [],
        routeSearchQuery: '',
        draggedClient: null,
        dragTargetRouteId: null,
        dragTargetSubcategoryId: null,
        toastMessage: '',
        toastType: 'info',

        showToast(msg, type = 'success') {
            this.toastMessage = msg;
            this.toastType = type;
            setTimeout(() => { this.toastMessage = ''; }, 3500);
        },

        async loadRoutesPage() {
            try {
                const [rRes, cRes, uRes] = await Promise.all([
                    fetch('/api/routes'),
                    fetch('/api/clients'),
                    fetch('/api/users')
                ]);

                if (rRes.ok) this.routes = await rRes.json();
                if (cRes.ok) this.clients = await cRes.json();
                if (uRes.ok) {
                    const allUsers = await uRes.json();
                    this.driversList = allUsers.filter(u => u.role === 'delivery_partner');
                }
            } catch(e) {
                console.error('Error loading routes data', e);
            }
        },

        openEditRouteModal(route) {
            if (!route) {
                this.routeForm = { id: null, name: '', category: '', driver_id: '', notes: '', route_code: `R-${Math.floor(100 + Math.random() * 900)}` };
            } else {
                this.routeForm = {
                    id: route.id,
                    name: route.name,
                    category: route.category || route.name,
                    driver_id: route.driver_id || '',
                    notes: route.notes || '',
                    route_code: route.route_code || ''
                };
            }
        },

        async saveRoute() {
            const isEdit = !!this.routeForm.id;
            const url = isEdit ? `/api/routes/${this.routeForm.id}` : '/api/routes';
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.routeForm)
                });

                if (res.ok) {
                    await this.loadRoutesPage();
                    this.routeForm = { id: null, name: '', category: '', driver_id: '', notes: '', route_code: '' };
                    this.showToast(isEdit ? 'Route zone updated successfully!' : 'New route category created!');
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save route category.');
                }
            } catch (e) { console.error(e); }
        },

        async deleteRoute(id) {
            if (!confirm('Are you sure you want to delete this route category? Mapped clients will need re-assigning.')) return;
            try {
                const res = await fetch(`/api/routes/${id}`, { method: 'DELETE' });
                if (res.ok) {
                    await this.loadRoutesPage();
                    this.showToast('Route category deleted.');
                }
            } catch (e) { console.error(e); }
        },

        // Subcategory modal methods
        openSubCategoryModal(routeId, sub = null) {
            if (!sub) {
                this.subCategoryForm = { route_id: routeId, id: null, name: '', code: '', driver_id: '' };
            } else {
                this.subCategoryForm = {
                    route_id: routeId,
                    id: sub.id,
                    name: sub.name,
                    code: sub.code || '',
                    driver_id: sub.driver_id || ''
                };
            }
            this.subCategoryModalOpen = true;
        },

        async saveSubCategory() {
            if (!this.subCategoryForm.name || !this.subCategoryForm.route_id) {
                alert('Subcategory name is required.');
                return;
            }
            const routeId = this.subCategoryForm.route_id;
            try {
                const res = await fetch(`/api/routes/${routeId}/subcategories`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.subCategoryForm)
                });
                if (res.ok) {
                    this.subCategoryModalOpen = false;
                    await this.loadRoutesPage();
                    this.showToast('Sub-location area added to route!');
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save subcategory.');
                }
            } catch(e) { console.error(e); }
        },

        async deleteSubCategory(routeId, subId) {
            if (!confirm('Delete this sub-location area?')) return;
            try {
                const res = await fetch(`/api/routes/${routeId}/subcategories/${subId}`, { method: 'DELETE' });
                if (res.ok) {
                    await this.loadRoutesPage();
                    this.showToast('Sub-location deleted.');
                }
            } catch (e) { console.error(e); }
        },

        // --- Drag and Drop Client Handlers ---
        onClientDragStart(event, client) {
            this.draggedClient = client;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', JSON.stringify(client));
        },

        onDragOver(event, routeId, subId = null) {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            this.dragTargetRouteId = routeId;
            this.dragTargetSubcategoryId = subId;
        },

        onDragLeave(event) {
            this.dragTargetRouteId = null;
            this.dragTargetSubcategoryId = null;
        },

        async onClientDrop(event, targetRouteId, targetSubId = null) {
            event.preventDefault();
            this.dragTargetRouteId = null;
            this.dragTargetSubcategoryId = null;

            let clientData = this.draggedClient;
            if (!clientData) {
                try {
                    clientData = JSON.parse(event.dataTransfer.getData('text/plain'));
                } catch(e) {}
            }

            if (!clientData || !clientData.id) return;

            await this.reassignClientRoute(clientData.id, targetRouteId, targetSubId);
            this.draggedClient = null;
        },

        async reassignClientRoute(clientId, targetRouteId, targetSubId = null) {
            try {
                const res = await fetch('/api/clients/reassign-route', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        client_id: clientId,
                        target_route_id: targetRouteId,
                        target_subcategory_id: targetSubId
                    })
                });

                if (res.ok) {
                    const clientObj = this.clients.find(c => c.id === clientId);
                    const clientName = clientObj ? clientObj.name : 'Client';
                    this.showToast(`Reassigned ${clientName} to new route area!`);
                    await this.loadRoutesPage();
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to reassign client.');
                }
            } catch (e) { console.error(e); }
        },

        // --- Payments Ledger Page ---
        async loadPaymentsPage() {
            this.loadClients();
            try {
                const res = await fetch('/api/payments');
                this.payments = await res.json();
            } catch (e) { console.error(e); }
        },
        async savePayment() {
            try {
                const res = await fetch('/api/payments', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.paymentForm)
                });
                if (res.ok) {
                    alert('Payment transaction recorded.');
                    this.loadPaymentsPage();
                    this.paymentForm = { client_id: '', delivery_id: '', amount_received: '', payment_method: 'cash', notes: '' };
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save payment.');
                }
            } catch (e) { console.error(e); }
        },

        // --- Users Page ---
        async loadUsersPage() {
            try {
                const res = await fetch('/api/users');
                if (res.ok) this.users = await res.json();
            } catch (e) { console.error(e); }
        },
        async saveUser() {
            const method = this.userForm.id ? 'PUT' : 'POST';
            const url = this.userForm.id ? `/api/users/${this.userForm.id}` : '/api/users';
            
            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.userForm)
                });
                if (res.ok) {
                    this.loadUsersPage();
                    this.userModalOpen = false;
                } else {
                    const err = await res.json();
                    alert(err.error || 'Failed to save user.');
                }
            } catch (e) { console.error(e); }
        },
        async deleteUser(id) {
            if (!confirm('Are you sure?')) return;
            try {
                const res = await fetch(`/api/users/${id}`, { method: 'DELETE' });
                if (res.ok) this.loadUsersPage();
            } catch (e) { console.error(e); }
        },

        // --- Reports Page ---
        reportsMetrics: { totalDeliveries: 0, completed: 0, pending: 0, failed: 0, totalOutstanding: 0, totalCollected: 0 },
        clientDuesList: [],
        driverPerformancesList: [],
        async loadReportsPage() {
            try {
                const res = await fetch('/api/reports');
                if (res.ok) {
                    const data = await res.json();
                    this.reportsMetrics = data.metrics;
                    this.clientDuesList = data.clientDues;
                    this.driverPerformancesList = data.driverPerformance;
                    this.drawReportsCharts();
                }
            } catch (e) { console.error(e); }
        },
        drawReportsCharts() {
            if (typeof Chart === 'undefined') return;
            const timeCtx = document.getElementById('timeChart');
            if (timeCtx) {
                new Chart(timeCtx, {
                    type: 'bar',
                    data: {
                        labels: ['May 1', 'May 3', 'May 5', 'May 7', 'May 9', 'May 11', 'Today'],
                        datasets: [{
                            label: 'Completed Deliveries',
                            data: [5, 10, 8, 12, 9, 15, this.reportsMetrics.completed],
                            backgroundColor: '#3b82f6',
                            borderRadius: 6
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
        },
        exportCSV(type) {
            let csvContent = "data:text/csv;charset=utf-8,";
            if (type === 'deliveries') {
                csvContent += "Metric,Value\n";
                csvContent += `Total Deliveries,${this.reportsMetrics.totalDeliveries}\n`;
                csvContent += `Completed,${this.reportsMetrics.completed}\n`;
                csvContent += `Pending,${this.reportsMetrics.pending}\n`;
                csvContent += `Failed,${this.reportsMetrics.failed}\n`;
            } else if (type === 'clients') {
                csvContent += "Client Name,Outstanding Due\n";
                this.clientDuesList.forEach(c => { csvContent += `"${c.name}",${c.due}\n`; });
            }
            
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `${type}_report.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },

        // --- Settings Page ---
        async loadSettingsPage() {
            await this.fetchSettings();
        },
        async saveSettings() {
            try {
                const res = await fetch('/api/settings', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.settings)
                });
                if (res.ok) alert('Settings updated.');
            } catch (e) { console.error(e); }
        },

        getClientName(clientId) {
            const c = this.clients.find(cl => cl.id === clientId);
            return c ? c.name : 'Unknown Client';
        }
    }));
});
