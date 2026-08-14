// Updated client-side library for paper/wholesale DMS workflows with dynamic Base URL & Auto Setup helpers

window.getBaseUrl = function() {
    const meta = document.querySelector('meta[name="base-url"]');
    if (meta && meta.content) return meta.content.replace(/\/$/, '');
    const loc = window.location;
    return loc.origin + loc.pathname.replace(/\/(login|dashboard|clients|deliveries|routes|payments|reports|users|settings|setup)(\.html)?$/i, '').replace(/\/$/, '');
};

window.apiUrl = function(endpoint) {
    const clean = endpoint.replace(/^\//, '');
    const base = window.getBaseUrl();
    return base ? `${base}/${clean}` : `/${clean}`;
};

window.safeFetchJson = async function(url, options = {}) {
    const fullUrl = window.apiUrl(url);
    const defaultHeaders = { 'Accept': 'application/json' };
    options.headers = Object.assign(defaultHeaders, options.headers || {});
    
    const res = await fetch(fullUrl, options);
    const contentType = res.headers.get('content-type') || '';
    
    if (contentType.includes('application/json')) {
        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.error || data.message || `HTTP error ${res.status}`);
        }
        return data;
    } else {
        const text = await res.text();
        if (res.status === 401) {
            window.location.href = window.apiUrl('login');
            return null;
        }
        if (text.includes('SQLSTATE') || text.includes('Database') || text.includes('Connection refused')) {
            throw new Error('Database configuration issue detected. Please visit /setup');
        }
        throw new Error(`Server returned HTML error (${res.status}). Database or server setup required at /setup`);
    }
};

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
        pwaModalOpen: false,
        clientModalOpen: false,
        userModalOpen: false,
        deliveryModalOpen: false,
        isEditingDelivery: false,
        editingDeliveryId: null,
        clientPickerOpen: false,
        clientPickerSearch: '',
        clientPickerZoneTab: 'all',
        expandedZones: {},
        credentialsModalOpen: false,
        newCredentials: { username: '', password: '' },

        // Forms
        clientForm: { id: null, name: '', mobile: '', email: '', delivery_address: '', billing_address: '', area_route_id: '', subcategory_id: '', sameAsDelivery: false },
        userForm: { id: null, name: '', username: '', password: '', role: 'delivery_partner', mobile: '', email: '', status: 'active', client_id: '' },
        deliveryForm: {
            id: null,
            client_id: '',
            bill_number: '',
            route_id: '',
            delivery_date: new Date().toISOString().split('T')[0],
            instructions: '',
            req_delivery: true,
            req_challan: true,
            req_payment: false,
            workflow_combination: 'Delivery + Challan Signed',
            otp_required: true,
            otp_code: '',
            is_temporary: false,
            total_amount: 0,
            status: 'pending',
            items: []
        },
        paymentForm: { client_id: '', delivery_id: '', amount_received: '', payment_method: 'cash', notes: '' },
        quickAssignForm: { client_id: '', target_route_id: '' },
        quickClientForm: { name: '', mobile: '', delivery_address: '', area_route_id: '' },

        // PWA State & Installation
        canInstallPwa: true,
        deferredPrompt: null,
        pwaModalOpen: false,
        isOffline: !navigator.onLine,

        // Filters & Search
        clientSearch: '',
        deliveryFilterTab: 'today', // 'today' or 'all'
        notificationsOpen: false,

        async init() {
            // Register PWA Service Worker
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register(window.apiUrl('/sw.js'))
                        .then(reg => console.log('DMS PWA Service Worker registered:', reg.scope))
                        .catch(err => console.error('Service Worker registration failed:', err));
                });
            }

            // Capture PWA Install Prompt
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.deferredPrompt = e;
                this.canInstallPwa = true;
            });

            // Track online / offline connectivity status
            window.addEventListener('online', () => { this.isOffline = false; });
            window.addEventListener('offline', () => { this.isOffline = true; });

            // Validate login status
            try {
                const data = await window.safeFetchJson('api/auth/me');
                if (data && data.loggedIn) {
                    this.user = data.user;
                } else {
                    window.location.href = window.apiUrl('login');
                    return;
                }
            } catch (err) {
                window.location.href = window.apiUrl('login');
                return;
            }

            this.fetchSettings();

            // Page-specific initialization hooks
            const pageName = this.getCurrentPage();
            if (pageName === 'index.html' || pageName === 'index' || pageName === '' || pageName === 'dashboard') {
                this.loadDashboard();
            } else if (pageName === 'clients.html' || pageName === 'clients') {
                this.loadClientsPage();
            } else if (pageName === 'deliveries.html' || pageName === 'deliveries') {
                this.loadDeliveriesPage();
            } else if (pageName === 'manual-routes.html' || pageName === 'routes' || pageName === 'manual-routes') {
                this.loadRoutesPage();
            } else if (pageName === 'payments.html' || pageName === 'payments') {
                this.loadPaymentsPage();
            } else if (pageName === 'users.html' || pageName === 'users') {
                this.loadUsersPage();
            } else if (pageName === 'reports.html' || pageName === 'reports') {
                this.loadReportsPage();
            } else if (pageName === 'settings.html' || pageName === 'settings') {
                this.loadSettingsPage();
            }
        },

        getCurrentPage() {
            const path = window.location.pathname;
            return path.split('/').pop() || 'dashboard';
        },

        async logout() {
            try {
                await fetch(window.apiUrl('api/auth/logout'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
            } catch (err) {
                console.error('Logout error:', err);
            } finally {
                window.location.href = window.apiUrl('login');
            }
        },

        async installPwaApp() {
            if (this.deferredPrompt) {
                this.deferredPrompt.prompt();
                const { outcome } = await this.deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    console.log('User accepted PWA install prompt');
                }
                this.deferredPrompt = null;
            } else {
                this.pwaModalOpen = true;
            }
        },


        async fetchSettings() {
            try {
                const data = await window.safeFetchJson('api/settings');
                if (data) {
                    this.settings = data;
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
                const allClients = await window.safeFetchJson('api/clients');
                this.clients = allClients || [];
                this.dashboardStats.totalClients = this.clients.length;

                // Fetch routes
                const allRoutes = await window.safeFetchJson('api/routes');
                this.routes = allRoutes || [];
                this.dashboardStats.activeRoutes = this.routes.length;

                // Fetch deliveries
                const allDeliveries = await window.safeFetchJson('api/deliveries?show_all=true');
                this.deliveries = allDeliveries || [];

                const todayStr = new Date().toISOString().split('T')[0];
                const activeDels = (allDeliveries || []).filter(d => d.delivery_date === todayStr || d.is_temporary === true);
                
                this.dashboardStats.todaysDeliveries = activeDels.length;
                this.dashboardStats.pendingDeliveries = activeDels.filter(d => d.status === 'pending').length;
                this.dashboardStats.completedDeliveries = activeDels.filter(d => d.status === 'delivered').length;
                this.dashboardStats.temporaryDeliveries = activeDels.filter(d => d.is_temporary === true).length;
                
                // Show latest 10 active operational drops on dashboard
                this.recentDeliveries = activeDels.slice(-10).reverse();

                // If Client Portal, filter their deliveries
                if (this.user.role === 'client') {
                    this.clientActiveDeliveries = (allDeliveries || []).filter(d => d.client_id === this.user.clientId);
                }

                // If driver, load assigned routes
                if (this.user.role === 'delivery_partner') {
                    const myRoutes = await window.safeFetchJson('api/routes');
                    this.partnerAssignedRoutes = myRoutes || [];
                }

                // If Admin, load notifications
                if (this.user.role === 'super_admin') {
                    const notify = await window.safeFetchJson('api/notifications');
                    if (notify) {
                        this.notifications = notify;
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
            try {
                this.routes = await window.safeFetchJson('api/routes');
            } catch(e) {}
            this.loadClients();
        },
        async loadClients() {
            try {
                this.clients = await window.safeFetchJson('api/clients') || [];
            } catch (e) { console.error(e); }
        },
        currentPage: 1,
        pageSize: 10,
        importModalOpen: false,
        
        get filteredClients() {
            if (!this.clientSearch) return this.clients;
            const q = this.clientSearch.toLowerCase();
            return this.clients.filter(c => c.name.toLowerCase().includes(q) || c.mobile.includes(q));
        },

        get activeClients() {
            return this.clients.filter(c => c.status !== 'inactive');
        },

        get selectedClientObject() {
            if (!this.deliveryForm || !this.deliveryForm.client_id) return null;
            return this.clients.find(c => c.id == this.deliveryForm.client_id) || null;
        },

        getRouteName(routeId) {
            if (!routeId) return 'General / Unassigned Zone';
            const r = (this.routes || []).find(rt => rt.id == routeId);
            return r ? r.name : 'General / Unassigned Zone';
        },

        toggleZoneAccordion(zoneKey) {
            this.expandedZones[zoneKey] = !(this.expandedZones[zoneKey] !== false);
        },

        isZoneExpanded(zoneKey) {
            return this.expandedZones[zoneKey] !== false;
        },

        selectClientFromPicker(client) {
            this.deliveryForm.client_id = client.id;
            if (client.area_route_id) {
                this.deliveryForm.route_id = client.area_route_id;
            }
            if (!this.deliveryForm.instructions) {
                this.deliveryForm.instructions = client.delivery_address ? `Deliver to: ${client.delivery_address}` : '';
            }
            this.clientPickerOpen = false;
        },

        onDeliveryClientChange() {
            if (this.deliveryForm.client_id) {
                const client = this.clients.find(c => c.id == this.deliveryForm.client_id);
                if (client) {
                    if (client.area_route_id) {
                        this.deliveryForm.route_id = client.area_route_id;
                    }
                    if (!this.deliveryForm.instructions) {
                        this.deliveryForm.instructions = client.delivery_address ? `Deliver to: ${client.delivery_address}` : '';
                    }
                }
            }
        },

        async quickReassignClient() {
            if (!this.quickAssignForm.client_id || !this.quickAssignForm.target_route_id) {
                alert('Please select both a client and target route zone.');
                return;
            }
            await this.reassignClientRoute(this.quickAssignForm.client_id, this.quickAssignForm.target_route_id);
            this.quickAssignForm = { client_id: '', target_route_id: '' };
        },

        async quickCreateClient() {
            if (!this.quickClientForm.name || !this.quickClientForm.mobile || !this.quickClientForm.area_route_id) {
                alert('Please fill in Client Name, Mobile, and Assign Route Zone.');
                return;
            }
            try {
                const data = await window.safeFetchJson('api/clients', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.quickClientForm)
                });
                if (data) {
                    const createdClient = data.client || data;
                    this.showToast(`Client ${createdClient.name || ''} created & assigned to route zone!`);
                    await this.loadClients();
                    await this.loadRoutesPage();
                    this.quickClientForm = { name: '', mobile: '', delivery_address: '', area_route_id: '' };
                }
            } catch(e) {
                alert(e.message || 'Failed to create client.');
            }
        },

        onRouteClientChange() {
            if (this.routeForm.client_id) {
                const client = this.clients.find(c => c.id == this.routeForm.client_id);
                if (client) {
                    if (!this.routeForm.name) {
                        this.routeForm.name = `${client.name} Zone`;
                    }
                    if (!this.routeForm.route_code) {
                        const codePrefix = client.name.replace(/[^a-zA-Z]/g, '').substring(0, 3).toUpperCase() || 'RT';
                        this.routeForm.route_code = `R-${codePrefix}`;
                    }
                }
            }
        },

        get clientsGroupedByZone() {
            let active = this.activeClients || [];
            if (this.clientPickerSearch) {
                const q = this.clientPickerSearch.toLowerCase();
                active = active.filter(c => 
                    (c.name && c.name.toLowerCase().includes(q)) || 
                    (c.mobile && c.mobile.includes(q)) || 
                    (c.delivery_address && c.delivery_address.toLowerCase().includes(q)) ||
                    (String(c.id).includes(q))
                );
            }

            if (this.clientPickerZoneTab !== 'all') {
                active = active.filter(c => String(c.area_route_id) === String(this.clientPickerZoneTab));
            }

            const groups = [];
            
            // Group by known routes
            (this.routes || []).forEach(route => {
                const routeClients = active.filter(c => c.area_route_id == route.id);
                if (routeClients.length > 0 || !this.clientPickerSearch) {
                    groups.push({
                        id: route.id,
                        key: 'route_' + route.id,
                        name: route.name,
                        code: route.route_code || ('R-' + route.id),
                        clients: routeClients
                    });
                }
            });

            // Group unassigned clients
            const unassigned = active.filter(c => !c.area_route_id || !this.routes.some(r => r.id == c.area_route_id));
            if (unassigned.length > 0) {
                groups.push({
                    id: null,
                    key: 'unassigned',
                    name: 'Unassigned Route Zone',
                    code: 'UNASSIGNED',
                    clients: unassigned
                });
            }

            return groups;
        },

        async toggleClientStatus(client) {
            const newStatus = client.status === 'inactive' ? 'active' : 'inactive';
            try {
                await window.safeFetchJson(`api/clients/${client.id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ status: newStatus })
                });
                client.status = newStatus;
            } catch (err) {
                console.error('Error toggling client status', err);
            }
        },

        get paginatedClients() {
            const start = (this.currentPage - 1) * this.pageSize;
            return this.filteredClients.slice(start, start + this.pageSize);
        },

        get totalClientPages() {
            return Math.ceil(this.filteredClients.length / this.pageSize) || 1;
        },

        downloadSampleCsv() {
            window.location.href = window.apiUrl('download/sample-clients-template.csv');
        },

        exportClientsToCsv() {
            let csv = "Name,Mobile,Email,Delivery Address,Username\n";
            this.filteredClients.forEach(c => {
                csv += `"${c.name}","${c.mobile}","${c.email || ''}","${c.delivery_address || ''}","${c.client_username || ''}"\n`;
            });
            const encodedUri = encodeURI("data:text/csv;charset=utf-8," + csv);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "clients_export.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },

        async uploadCsvFile(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = async (e) => {
                const text = e.target.result;
                const lines = text.split('\n').map(l => l.trim()).filter(l => l);
                if (lines.length <= 1) {
                    alert('CSV file is empty or missing data rows.');
                    return;
                }

                const clients = [];
                for (let i = 1; i < lines.length; i++) {
                    const parts = lines[i].split(',').map(p => p.replace(/^"|"$/g, '').trim());
                    if (parts.length >= 2 && parts[0] && parts[1]) {
                        clients.push({
                            name: parts[0],
                            mobile: parts[1],
                            email: parts[2] || '',
                            delivery_address: parts[3] || 'Default Location',
                            billing_address: parts[4] || parts[3] || 'Default Location'
                        });
                    }
                }

                if (clients.length === 0) {
                    alert('No valid client records found in CSV file.');
                    return;
                }

                try {
                    const data = await window.safeFetchJson('api/clients/import', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ clients })
                    });
                    if (data) {
                        alert(data.message || `${clients.length} clients imported successfully!`);
                        this.importModalOpen = false;
                        this.loadClients();
                    }
                } catch (err) {
                    alert(err.message || 'Error uploading CSV file.');
                }
            };
            reader.readAsText(file);
        },

        openClientModal(client = null) {
            if (client) {
                this.clientForm = { ...client, sameAsDelivery: client.billing_address === client.delivery_address };
            } else {
                this.clientForm = { id: null, name: '', mobile: '', email: '', delivery_address: '', billing_address: '', area_route_id: 1, sameAsDelivery: true };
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
            const endpoint = this.clientForm.id ? `api/clients/${this.clientForm.id}` : 'api/clients';
            
            try {
                const data = await window.safeFetchJson(endpoint, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.clientForm)
                });
                if (data) {
                    this.clientModalOpen = false;
                    this.loadClients();
                    
                    if (method === 'POST' && data.credentials) {
                        this.newCredentials = data.credentials;
                        this.credentialsModalOpen = true;
                    }
                }
            } catch (e) {
                alert(e.message || 'Failed to save client master.');
            }
        },
        async deleteClient(id) {
            if (!confirm('Are you sure you want to delete this client and their portal account?')) return;
            try {
                await window.safeFetchJson(`api/clients/${id}`, { method: 'DELETE' });
                this.loadClients();
            } catch (e) { alert(e.message || 'Error deleting client'); }
        },

        // --- Deliveries Page ---
        selectedClientDefaultRouteName: '',
        async loadDeliveriesPage() {
            this.loadClients();
            try {
                this.routes = await window.safeFetchJson('api/routes') || [];
                this.deliveries = await window.safeFetchJson('api/deliveries?show_all=true') || [];
            } catch (e) { console.error(e); }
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
        getIndianTodayDate() {
            const today = new Date();
            const y = today.getFullYear();
            const m = String(today.getMonth() + 1).padStart(2, '0');
            const d = String(today.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        },
        getIndianTomorrowDate() {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const y = tomorrow.getFullYear();
            const m = String(tomorrow.getMonth() + 1).padStart(2, '0');
            const d = String(tomorrow.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        },
        onTemporaryCheckChange() {
            if (this.deliveryForm.is_temporary) {
                this.deliveryForm.delivery_date = this.getIndianTodayDate();
            } else {
                this.deliveryForm.delivery_date = this.getIndianTomorrowDate();
            }
        },

        openCreateDeliveryModal() {
            this.isEditingDelivery = false;
            this.editingDeliveryId = null;
            this.deliveryForm = {
                id: null,
                client_id: '',
                bill_number: '',
                route_id: '',
                delivery_date: this.getIndianTomorrowDate(),
                instructions: '',
                req_delivery: true,
                req_challan: true,
                req_payment: false,
                workflow_combination: 'Delivery + Challan Signed',
                otp_required: true,
                otp_code: String(Math.floor(100000 + Math.random() * 900000)),
                is_temporary: false,
                total_amount: 0,
                status: 'pending',
                items: []
            };
            this.deliveryModalOpen = true;
        },

        openEditDeliveryModal(del) {
            this.isEditingDelivery = true;
            this.editingDeliveryId = del.id;

            const workflow = del.workflow_combination || '';
            const req_delivery = workflow.toLowerCase().includes('delivery');
            const req_challan = workflow.toLowerCase().includes('challan');
            const req_payment = workflow.toLowerCase().includes('payment');

            this.deliveryForm = {
                id: del.id,
                client_id: del.client_id,
                bill_number: del.delivery_number || '',
                route_id: del.route_id || '',
                delivery_date: del.delivery_date ? String(del.delivery_date).split('T')[0] : this.getIndianTodayDate(),
                instructions: del.instructions || '',
                req_delivery: req_delivery || (!req_challan && !req_payment),
                req_challan: req_challan,
                req_payment: req_payment,
                workflow_combination: del.workflow_combination || 'Delivery + Challan Signed',
                otp_required: del.otp_required !== undefined ? Boolean(del.otp_required) : true,
                otp_code: del.otp_code || String(Math.floor(100000 + Math.random() * 900000)),
                is_temporary: Boolean(del.is_temporary),
                total_amount: del.total_amount || 0,
                status: del.status || 'pending',
                items: del.items || []
            };
            this.deliveryModalOpen = true;
        },

        generateNewOtp() {
            this.deliveryForm.otp_code = String(Math.floor(100000 + Math.random() * 900000));
        },

        async saveDelivery() {
            if (!this.deliveryForm.req_delivery && !this.deliveryForm.req_challan && !this.deliveryForm.req_payment) {
                alert('Mandatory Requirement: Please select at least one delivery task requirement for this client (Delivery Packet Drop, Challan Copy Signed, or Payment Collection).');
                return;
            }

            const selectedTasks = [];
            if (this.deliveryForm.req_delivery) selectedTasks.push('Delivery');
            if (this.deliveryForm.req_challan) selectedTasks.push('Challan Signed');
            if (this.deliveryForm.req_payment) selectedTasks.push('Payment Collection');

            this.deliveryForm.workflow_combination = selectedTasks.join(' + ');

            const isEdit = this.isEditingDelivery && this.editingDeliveryId;
            const endpoint = isEdit ? `api/deliveries/${this.editingDeliveryId}` : 'api/deliveries';
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const data = await window.safeFetchJson(endpoint, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.deliveryForm)
                });
                if (data) {
                    alert(isEdit ? 'Delivery order updated successfully.' : 'Delivery order scheduled successfully.');
                    if (typeof this.loadDeliveriesPage === 'function') {
                        this.loadDeliveriesPage();
                    }
                    if (typeof this.loadDashboard === 'function') {
                        this.loadDashboard();
                    }
                    this.deliveryModalOpen = false;
                    this.isEditingDelivery = false;
                    this.editingDeliveryId = null;
                }
            } catch (e) {
                alert(e.message || 'Failed to save delivery.');
            }
        },

        async deleteDelivery(id) {
            if (!confirm('Are you sure you want to delete this delivery challan?')) return;
            try {
                await window.safeFetchJson(`api/deliveries/${id}`, { method: 'DELETE' });
                this.loadDeliveriesPage();
            } catch (e) { alert(e.message || 'Error deleting delivery'); }
        },
        async updateDeliveryStatus(id, status, challan = '', pMode = 'cash') {
            const delivery = this.deliveries.find(d => d.id === id);
            
            if (status === 'delivered' && delivery && delivery.otp_required) {
                const code = prompt('SECURITY DROPPING: Enter client verification OTP code to proceed:');
                if (!code) return;
                
                try {
                    const data = await window.safeFetchJson(`api/deliveries/${id}/verify-otp`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ otp: code })
                    });
                    
                    if (data) {
                        alert('OTP verification complete. Drop confirmed.');
                        this.loadDashboard();
                        
                        if (['delivery_payment', 'delivery_payment_challan'].includes(delivery.workflow_combination)) {
                            this.logAutomatedPayment(delivery, pMode);
                        }
                    }
                } catch(e) {
                    alert(e.message || 'Verification failed.');
                }
                return;
            }

            try {
                const data = await window.safeFetchJson(`api/deliveries/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ status, challan_number: challan })
                });
                if (data) {
                    this.loadDashboard();
                    alert('Delivery status updated.');
                    
                    if (status === 'delivered' && delivery && ['delivery_payment', 'delivery_payment_challan'].includes(delivery.workflow_combination)) {
                        this.logAutomatedPayment(delivery, pMode);
                    }
                }
            } catch (e) {
                alert(e.message || 'Failed to update delivery.');
            }
        },
        async logAutomatedPayment(delivery, method) {
            try {
                await window.safeFetchJson('api/payments', {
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
                    window.safeFetchJson('api/routes'),
                    window.safeFetchJson('api/clients'),
                    window.safeFetchJson('api/users')
                ]);

                if (rRes) this.routes = rRes;
                if (cRes) this.clients = cRes;
                if (uRes) {
                    this.driversList = uRes.filter(u => u.role === 'delivery_partner');
                }
            } catch(e) {
                console.error('Error loading routes data', e);
            }
        },

        openEditRouteModal(route) {
            if (!route) {
                this.routeForm = { id: null, name: '', category: '', driver_id: '', notes: '', route_code: `R-${Math.floor(100 + Math.random() * 900)}`, client_id: '' };
            } else {
                this.routeForm = {
                    id: route.id,
                    name: route.name,
                    category: route.category || route.name,
                    driver_id: route.driver_id || '',
                    notes: route.notes || '',
                    route_code: route.route_code || '',
                    client_id: ''
                };
            }
        },

        async saveRoute() {
            const isEdit = !!this.routeForm.id;
            const endpoint = isEdit ? `api/routes/${this.routeForm.id}` : 'api/routes';
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const data = await window.safeFetchJson(endpoint, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.routeForm)
                });

                if (data) {
                    await this.loadClients();
                    await this.loadRoutesPage();
                    this.routeForm = { id: null, name: '', category: '', driver_id: '', notes: '', route_code: '', client_id: '' };
                    this.showToast(isEdit ? 'Route zone updated successfully!' : 'New route category created!');
                }
            } catch (e) { alert(e.message || 'Failed to save route category.'); }
        },

        async deleteRoute(id) {
            if (!confirm('Are you sure you want to delete this route category? Mapped clients will need re-assigning.')) return;
            try {
                await window.safeFetchJson(`api/routes/${id}`, { method: 'DELETE' });
                await this.loadRoutesPage();
                this.showToast('Route category deleted.');
            } catch (e) { alert(e.message || 'Error deleting route.'); }
        },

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
                const data = await window.safeFetchJson(`api/routes/${routeId}/subcategories`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.subCategoryForm)
                });
                if (data) {
                    this.subCategoryModalOpen = false;
                    await this.loadRoutesPage();
                    this.showToast('Sub-location area added to route!');
                }
            } catch(e) { alert(e.message || 'Failed to save subcategory.'); }
        },

        async deleteSubCategory(routeId, subId) {
            if (!confirm('Delete this sub-location area?')) return;
            try {
                await window.safeFetchJson(`api/routes/${routeId}/subcategories/${subId}`, { method: 'DELETE' });
                await this.loadRoutesPage();
                this.showToast('Sub-location deleted.');
            } catch (e) { alert(e.message || 'Error deleting subcategory'); }
        },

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
                const data = await window.safeFetchJson('api/clients/reassign-route', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        client_id: clientId,
                        target_route_id: targetRouteId,
                        target_subcategory_id: targetSubId
                    })
                });

                if (data) {
                    const clientObj = this.clients.find(c => c.id === clientId);
                    const clientName = clientObj ? clientObj.name : 'Client';
                    this.showToast(`Reassigned ${clientName} to new route area!`);
                    await this.loadRoutesPage();
                }
            } catch (e) { alert(e.message || 'Failed to reassign client.'); }
        },

        // --- Payments Ledger Page ---
        async loadPaymentsPage() {
            this.loadClients();
            try {
                this.payments = await window.safeFetchJson('api/payments') || [];
            } catch (e) { console.error(e); }
        },
        async savePayment() {
            try {
                const data = await window.safeFetchJson('api/payments', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.paymentForm)
                });
                if (data) {
                    alert('Payment transaction recorded.');
                    this.loadPaymentsPage();
                    this.paymentForm = { client_id: '', delivery_id: '', amount_received: '', payment_method: 'cash', notes: '' };
                }
            } catch (e) { alert(e.message || 'Failed to save payment.'); }
        },

        // --- Users Page ---
        async loadUsersPage() {
            this.loadClients();
            try {
                this.users = await window.safeFetchJson('api/users') || [];
            } catch (e) { console.error(e); }
        },
        openUserModal(usr = null) {
            this.loadClients();
            if (usr) {
                this.userForm = {
                    id: usr.id,
                    name: usr.name || '',
                    username: usr.username || '',
                    password: '',
                    role: usr.role || 'delivery_partner',
                    mobile: usr.mobile || '',
                    email: usr.email || '',
                    status: usr.status || 'active',
                    client_id: usr.client_id || ''
                };
            } else {
                this.userForm = {
                    id: null,
                    name: '',
                    username: '',
                    password: '',
                    role: 'delivery_partner',
                    mobile: '',
                    email: '',
                    status: 'active',
                    client_id: ''
                };
            }
            this.userModalOpen = true;
        },
        async saveUser() {
            const method = this.userForm.id ? 'PUT' : 'POST';
            const endpoint = this.userForm.id ? `api/users/${this.userForm.id}` : 'api/users';
            
            try {
                const data = await window.safeFetchJson(endpoint, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.userForm)
                });
                if (data) {
                    this.loadUsersPage();
                    this.userModalOpen = false;
                }
            } catch (e) { alert(e.message || 'Failed to save user.'); }
        },
        async deleteUser(id) {
            if (!confirm('Are you sure?')) return;
            try {
                await window.safeFetchJson(`api/users/${id}`, { method: 'DELETE' });
                this.loadUsersPage();
            } catch (e) { alert(e.message || 'Error deleting user'); }
        },

        // --- Reports Page ---
        reportsMetrics: { totalDeliveries: 0, completed: 0, pending: 0, failed: 0, totalOutstanding: 0, totalCollected: 0 },
        clientDuesList: [],
        driverPerformancesList: [],
        async loadReportsPage() {
            try {
                const data = await window.safeFetchJson('api/reports');
                if (data) {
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
                const data = await window.safeFetchJson('api/settings', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.settings)
                });
                if (data) alert('Settings updated.');
            } catch (e) { alert(e.message || 'Failed to update settings'); }
        },

        getClientName(clientId) {
            const c = this.clients.find(cl => cl.id === clientId);
            return c ? c.name : 'Unknown Client';
        }
    }));
});
