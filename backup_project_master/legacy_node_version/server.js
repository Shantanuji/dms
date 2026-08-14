const express = require('express');
const session = require('express-session');
const bcrypt = require('bcryptjs');
const fs = require('fs');
const path = require('path');

const app = express();
const port = process.env.PORT || 3000;
const dbPath = path.join(__dirname, 'db.json');

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Session middleware configuration
app.use(session({
  secret: 'dms_secret_session_key',
  resave: false,
  saveUninitialized: false,
  cookie: { maxAge: 1000 * 60 * 60 * 8 } // 8 hours
}));

// --- Helper Functions to Manage db.json ---
function readDb() {
  try {
    if (!fs.existsSync(dbPath)) {
      return { users: [], clients: [], deliveries: [], routes: [], payments: [], settings: {}, system_notifications: [] };
    }
    const data = fs.readFileSync(dbPath, 'utf8');
    return JSON.parse(data);
  } catch (err) {
    console.error('Error reading JSON DB', err);
    return { users: [], clients: [], deliveries: [], routes: [], payments: [], settings: {}, system_notifications: [] };
  }
}

function writeDb(data) {
  try {
    fs.writeFileSync(dbPath, JSON.stringify(data, null, 2), 'utf8');
  } catch (err) {
    console.error('Error writing JSON DB', err);
  }
}

// Auto-hash plain text passwords on startup
function autoHashPasswords() {
  const db = readDb();
  let updated = false;
  db.users.forEach(u => {
    if (u.password && !u.password.startsWith('$2a$') && !u.password.startsWith('$2b$')) {
      console.log(`Hashing password for user: ${u.username}`);
      u.password = bcrypt.hashSync(u.password, 10);
      updated = true;
    }
  });
  if (updated) {
    writeDb(db);
  }
}

// Run auto-hashing
autoHashPasswords();

// --- Auth Middlewares ---
function requireAuth(req, res, next) {
  if (!req.session || !req.session.userId) {
    return res.status(401).json({ error: 'Unauthorized. Please login.' });
  }
  next();
}

function requireAdmin(req, res, next) {
  if (!req.session || !req.session.userId || req.session.role !== 'super_admin') {
    return res.status(403).json({ error: 'Forbidden. Admin access required.' });
  }
  next();
}

// --- Page Access Protection Middleware ---
app.use((req, res, next) => {
  const reqPath = req.path;
  
  if (reqPath.endsWith('.html') || reqPath === '/' || reqPath === '') {
    const isLogin = reqPath.includes('login.html');
    const isLoggedIn = req.session && req.session.userId;
    
    if (!isLoggedIn && !isLogin) {
      return res.redirect('/login.html');
    }
    
    if (isLoggedIn && isLogin) {
      return res.redirect('/index.html');
    }
    
    // Role restrictions
    if (isLoggedIn && ['delivery_partner', 'client'].includes(req.session.role)) {
      const restrictedPages = [
        'clients.html',
        'deliveries.html',
        'reports.html',
        'payments.html',
        'users.html',
        'settings.html'
      ];
      const requestingRestricted = restrictedPages.some(page => reqPath.includes(page));
      if (requestingRestricted) {
        return res.redirect('/index.html');
      }
    }
  }
  next();
});

// Serve static assets from current directory
app.use(express.static(__dirname));

// Redirect root to dashboard (index.html)
app.get('/', (req, res) => {
  res.redirect('/index.html');
});


// ==========================================
//                 API ROUTES
// ==========================================

// --- Auth Endpoints ---
app.post('/api/auth/login', (req, res) => {
  const { username, password } = req.body;
  if (!username || !password) {
    return res.status(400).json({ error: 'Username and password are required' });
  }

  const db = readDb();
  const user = db.users.find(u => u.username.toLowerCase() === username.toLowerCase() && u.status === 'active');
  
  if (!user) {
    return res.status(401).json({ error: 'Invalid username or password' });
  }

  const isMatch = (user.password.startsWith('$2a$') || user.password.startsWith('$2b$'))
    ? bcrypt.compareSync(password, user.password)
    : password === user.password;

  if (!isMatch) {
    return res.status(401).json({ error: 'Invalid username or password' });
  }

  req.session.userId = user.id;
  req.session.username = user.username;
  req.session.name = user.name;
  req.session.role = user.role;
  req.session.clientId = user.client_id || null;

  res.json({
    message: 'Login successful',
    user: { id: user.id, username: user.username, name: user.name, role: user.role, clientId: user.client_id }
  });
});

// Admin secure bypass login link
app.get('/api/auth/bypass-login', (req, res) => {
  const { client_id, token } = req.query;
  if (!client_id || !token) {
    return res.status(400).send('Missing query parameters.');
  }

  // Check master token validation
  if (token !== 'super_admin_bypass_secret') {
    return res.status(403).send('Invalid bypass token.');
  }

  const db = readDb();
  let user = db.users.find(u => u.client_id === parseInt(client_id) && u.role === 'client');
  
  if (!user) {
    const client = db.clients.find(c => c.id === parseInt(client_id));
    if (!client) {
      return res.status(404).send('Client not found.');
    }
    const username = client.client_username || `client_${client.name.replace(/\s+/g, '').toLowerCase()}_${Math.floor(100 + Math.random() * 900)}`;
    const plainPassword = `pass_${Math.floor(100000 + Math.random() * 900000)}`;
    
    user = {
      id: db.users.length > 0 ? Math.max(...db.users.map(u => u.id)) + 1 : 1,
      name: `${client.name} Portal`,
      username,
      password: bcrypt.hashSync(plainPassword, 10),
      role: 'client',
      mobile: client.mobile || '',
      email: client.email || '',
      status: 'active',
      client_id: client.id
    };
    
    client.client_username = username;
    db.users.push(user);
    writeDb(db);
    console.log(`Auto-created missing portal account for ${client.name}: Username: ${username}, Password: ${plainPassword}`);
  }

  req.session.userId = user.id;
  req.session.username = user.username;
  req.session.name = user.name;
  req.session.role = 'client';
  req.session.clientId = user.client_id;

  res.redirect('/index.html');
});

app.get('/api/auth/me', (req, res) => {
  if (!req.session || !req.session.userId) {
    return res.status(401).json({ loggedIn: false });
  }
  res.json({
    loggedIn: true,
    user: {
      id: req.session.userId,
      username: req.session.username,
      name: req.session.name,
      role: req.session.role,
      clientId: req.session.clientId
    }
  });
});

app.post('/api/auth/logout', (req, res) => {
  req.session.destroy((err) => {
    if (err) {
      return res.status(500).json({ error: 'Could not log out' });
    }
    res.clearCookie('connect.sid');
    res.json({ message: 'Logout successful' });
  });
});


// --- Clients Endpoints ---
app.get('/api/clients', requireAuth, (req, res) => {
  const db = readDb();
  res.json(db.clients);
});

app.post('/api/clients', requireAdmin, (req, res) => {
  const { name, mobile, email, delivery_address, billing_address, area_route_id, subcategory_id } = req.body;
  if (!name || !mobile || !delivery_address || !area_route_id) {
    return res.status(400).json({ error: 'Name, Mobile, Delivery Address, and Area Route are mandatory.' });
  }

  const db = readDb();
  const clientId = db.clients.length > 0 ? Math.max(...db.clients.map(c => c.id)) + 1 : 1;

  // Auto-assign subcategory_id if not explicitly provided
  const routeId = parseInt(area_route_id);
  let subId = subcategory_id ? parseInt(subcategory_id) : null;
  if (!subId) {
    const route = db.routes.find(r => r.id === routeId);
    if (route && route.subcategories && route.subcategories.length > 0) {
      subId = route.subcategories[0].id;
    }
  }

  // Auto-generate client credentials
  const username = `client_${name.replace(/\s+/g, '').toLowerCase()}_${Math.floor(100 + Math.random() * 900)}`;
  const plainPassword = `pass_${Math.floor(100000 + Math.random() * 900000)}`;

  const newClient = {
    id: clientId,
    name,
    mobile,
    email: email || '',
    delivery_address,
    billing_address: billing_address || delivery_address,
    area_route_id: routeId,
    subcategory_id: subId,
    sequence_order: 1,
    client_username: username
  };

  const newUser = {
    id: db.users.length > 0 ? Math.max(...db.users.map(u => u.id)) + 1 : 1,
    name: `${name} Portal`,
    username,
    password: bcrypt.hashSync(plainPassword, 10),
    role: 'client',
    mobile,
    email: email || '',
    status: 'active',
    client_id: clientId
  };

  db.clients.push(newClient);
  db.users.push(newUser);
  writeDb(db);

  console.log('----------------------------------------------------');
  console.log(`CLIENT ACCOUNT CREATED: ${name} (Client ID: ${clientId})`);
  console.log(`Mapped to Route ID: ${routeId}, Subcategory ID: ${subId}`);
  console.log(`Username: ${username}`);
  console.log(`Password: ${plainPassword}`);
  console.log('----------------------------------------------------');

  res.status(201).json({
    client: newClient,
    credentials: { username, password: plainPassword }
  });
});

app.put('/api/clients/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.clients.findIndex(c => c.id === id);
  if (index === -1) return res.status(404).json({ error: 'Client not found' });

  const { name, mobile, email, delivery_address, billing_address, area_route_id, subcategory_id } = req.body;
  if (!name || !mobile || !delivery_address || !area_route_id) {
    return res.status(400).json({ error: 'Name, Mobile, Delivery Address, and Area Route are mandatory.' });
  }

  const routeId = parseInt(area_route_id);
  let subId = subcategory_id ? parseInt(subcategory_id) : db.clients[index].subcategory_id;
  if (!subId) {
    const route = db.routes.find(r => r.id === routeId);
    if (route && route.subcategories && route.subcategories.length > 0) {
      subId = route.subcategories[0].id;
    }
  }

  db.clients[index] = {
    ...db.clients[index],
    name,
    mobile,
    email: email || '',
    delivery_address,
    billing_address: billing_address || delivery_address,
    area_route_id: routeId,
    subcategory_id: subId
  };

  writeDb(db);
  res.json(db.clients[index]);
});

app.delete('/api/clients/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.clients.findIndex(c => c.id === id);
  if (index === -1) return res.status(404).json({ error: 'Client not found' });

  db.clients.splice(index, 1);
  // Delete portal user as well
  db.users = db.users.filter(u => u.client_id !== id);
  writeDb(db);
  res.json({ message: 'Client and associated portal account deleted.' });
});


// --- Deliveries CRUD (Filter active by date / Same-day) ---
app.get('/api/deliveries', requireAuth, (req, res) => {
  const db = readDb();
  const today = new Date().toISOString().split('T')[0];
  
  let deliveries = db.deliveries;
  
  // Client portal filter
  if (req.session.role === 'client') {
    return res.json(deliveries.filter(d => d.client_id === req.session.clientId));
  }

  // Driver portal filter
  if (req.session.role === 'delivery_partner') {
    const partnerRoutes = db.routes.filter(r => r.driver_id === req.session.userId);
    const routeIds = partnerRoutes.map(r => r.id);
    
    // Find clients on these routes
    const clientsOnRoute = db.clients.filter(c => routeIds.includes(c.area_route_id));
    const clientIds = clientsOnRoute.map(c => c.id);
    
    deliveries = deliveries.filter(d => clientIds.includes(d.client_id));
  }

  // Daily reset filter: Hide previous day's deliveries unless show_all is specified
  if (req.query.show_all !== 'true') {
    deliveries = deliveries.filter(d => d.delivery_date === today || d.is_temporary === true || d.status === 'pending');
  }

  res.json(deliveries);
});

app.post('/api/deliveries', requireAdmin, (req, res) => {
  const { client_id, delivery_date, instructions, workflow_combination, otp_required, is_temporary, items, bill_number, route_id } = req.body;
  if (!client_id || !delivery_date || !items || items.length === 0) {
    return res.status(400).json({ error: 'Missing client, date, or items.' });
  }

  const db = readDb();
  const client = db.clients.find(c => c.id === parseInt(client_id));
  if (!client) return res.status(400).json({ error: 'Client not found.' });

  let total_amount = 0;
  const processedItems = items.map(item => {
    const qty = parseInt(item.quantity) || 1;
    const price = parseFloat(item.unit_price) || 0;
    const total = qty * price;
    total_amount += total;
    return { product_name: item.product_name, quantity: qty, unit_price: price, total_price: total };
  });

  const delivery_number = bill_number || ('DEL-' + (Date.now() % 1000000));
  
  // Generate 6 digit OTP if OTP check is enabled
  const otpCode = otp_required ? Math.floor(100000 + Math.random() * 900000).toString() : '';

  const newDelivery = {
    id: db.deliveries.length > 0 ? Math.max(...db.deliveries.map(d => d.id)) + 1 : 1,
    delivery_number,
    client_id: client.id,
    route_id: parseInt(route_id) || client.area_route_id,
    delivery_date,
    total_amount,
    previous_due: 0.00,
    instructions: instructions || '',
    status: 'pending',
    remarks: '',
    photo_url: '',
    signature_data: '',
    workflow_combination: workflow_combination || 'delivery_payment',
    otp_required: !!otp_required,
    otp_code: otpCode,
    challan_number: '',
    is_temporary: !!is_temporary,
    items: processedItems
  };

  db.deliveries.push(newDelivery);
  writeDb(db);
  res.status(201).json(newDelivery);
});

// OTP validation endpoint
app.put('/api/deliveries/:id/verify-otp', requireAuth, (req, res) => {
  const id = parseInt(req.params.id);
  const { otp } = req.body;
  if (!otp) return res.status(400).json({ error: 'Verification OTP is required.' });

  const db = readDb();
  const index = db.deliveries.findIndex(d => d.id === id);
  if (index === -1) return res.status(404).json({ error: 'Delivery drop entry not found.' });

  const delivery = db.deliveries[index];
  const client = db.clients.find(c => c.id === delivery.client_id);

  if (delivery.otp_required) {
    if (delivery.otp_code !== otp.trim()) {
      // Log failed attempt alert
      db.system_notifications.push({
        id: Date.now(),
        message: `FAILED OTP DROPPING: Driver attempted drops for ${client.name} with incorrect OTP code: ${otp}.`,
        timestamp: new Date().toISOString()
      });
      writeDb(db);
      return res.status(400).json({ error: 'Incorrect verification OTP code. Drop check failed.' });
    }
  }

  // Validation complete
  delivery.status = 'delivered';
  db.system_notifications.push({
    id: Date.now(),
    message: `OTP VERIFIED: Delivery drop completed successfully for client ${client.name} via OTP confirmation.`,
    timestamp: new Date().toISOString()
  });

  writeDb(db);
  res.json({ message: 'OTP verified. Delivery drops saved.', delivery });
});

app.put('/api/deliveries/:id', requireAuth, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.deliveries.findIndex(d => d.id === id);
  if (index === -1) return res.status(404).json({ error: 'Delivery not found.' });

  const currentDelivery = db.deliveries[index];

  if (req.session.role === 'delivery_partner') {
    const { status, remarks, challan_number } = req.body;
    
    // Enforce OTP checks for delivery completion if configured
    if (status === 'delivered' && currentDelivery.otp_required) {
      return res.status(400).json({ error: 'OTP verification is mandatory to complete this delivery drop.' });
    }

    currentDelivery.status = status || currentDelivery.status;
    currentDelivery.remarks = remarks || currentDelivery.remarks;
    currentDelivery.challan_number = challan_number || currentDelivery.challan_number;
    
    writeDb(db);
    return res.json(currentDelivery);
  }

  // Admin update
  const { status, instructions, workflow_combination, otp_required } = req.body;
  currentDelivery.status = status || currentDelivery.status;
  currentDelivery.instructions = instructions || currentDelivery.instructions;
  currentDelivery.workflow_combination = workflow_combination || currentDelivery.workflow_combination;
  currentDelivery.otp_required = otp_required !== undefined ? !!otp_required : currentDelivery.otp_required;

  writeDb(db);
  res.json(currentDelivery);
});

app.delete('/api/deliveries/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.deliveries.findIndex(d => d.id === id);
  if (index === -1) return res.status(404).json({ error: 'Delivery not found.' });

  db.deliveries.splice(index, 1);
  writeDb(db);
  res.json({ message: 'Delivery deleted successfully.' });
});


// --- Routes & Subcategories Endpoints (Permanent Master Routes) ---
app.get('/api/routes', requireAuth, (req, res) => {
  const db = readDb();
  const today = new Date().toISOString().split('T')[0];

  const routesWithStops = db.routes.map(route => {
    // Ensure subcategories array exists
    const subcategories = (route.subcategories || []).map(sub => {
      // Find mapped clients for this subcategory
      const subClients = db.clients.filter(c => c.area_route_id === route.id && (c.subcategory_id === sub.id || (!c.subcategory_id && sub.id === (route.subcategories[0]?.id))));
      return {
        ...sub,
        client_count: subClients.length
      };
    });

    const routeDeliveries = db.deliveries.filter(d => {
      const deliveryRouteId = d.route_id || (db.clients.find(c => c.id === d.client_id)?.area_route_id);
      return deliveryRouteId === route.id && (d.delivery_date === today || d.is_temporary === true);
    });

    const stops = routeDeliveries.map((del, idx) => {
      const client = db.clients.find(c => c.id === del.client_id);
      return {
        delivery_id: del.id,
        client_name: client ? client.name : 'Unknown Client',
        delivery_number: del.delivery_number,
        sequence_order: idx + 1
      };
    });

    return {
      ...route,
      subcategories,
      stops
    };
  });

  if (req.session.role === 'delivery_partner') {
    return res.json(routesWithStops.filter(r => r.driver_id === req.session.userId));
  }

  res.json(routesWithStops);
});

app.post('/api/routes', requireAdmin, (req, res) => {
  const { name, driver_id, notes, route_code, category, subcategories } = req.body;
  if (!name || !route_code) {
    return res.status(400).json({ error: 'Route Name and Unique Route Code / ID are required.' });
  }

  const db = readDb();
  const codeExists = db.routes.some(r => r.route_code && r.route_code.toLowerCase() === route_code.trim().toLowerCase());
  if (codeExists) {
    return res.status(400).json({ error: 'Route Code / Unique ID already exists. Please choose a different one.' });
  }

  const newId = db.routes.length > 0 ? Math.max(...db.routes.map(r => r.id)) + 1 : 1;
  const initialSubs = Array.isArray(subcategories) && subcategories.length > 0 ? subcategories : [
    { id: newId * 100 + 1, name: `${name} General`, code: `${route_code}-GEN`, driver_id: parseInt(driver_id) || null, order_index: 1 }
  ];

  const newRoute = {
    id: newId,
    route_code: route_code.trim(),
    name: name.trim(),
    category: (category || name).trim(),
    driver_id: parseInt(driver_id) || null,
    status: 'active',
    notes: notes || '',
    subcategories: initialSubs
  };

  db.routes.push(newRoute);
  writeDb(db);
  res.status(201).json(newRoute);
});

app.put('/api/routes/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.routes.findIndex(r => r.id === id);
  if (index === -1) return res.status(404).json({ error: 'Route category not found.' });

  const { name, driver_id, status, notes, category, subcategories } = req.body;
  db.routes[index] = {
    ...db.routes[index],
    name: name ? name.trim() : db.routes[index].name,
    category: category ? category.trim() : (db.routes[index].category || db.routes[index].name),
    driver_id: driver_id !== undefined ? (parseInt(driver_id) || null) : db.routes[index].driver_id,
    status: status || db.routes[index].status,
    notes: notes !== undefined ? notes : db.routes[index].notes,
    subcategories: Array.isArray(subcategories) ? subcategories : (db.routes[index].subcategories || [])
  };

  writeDb(db);
  res.json(db.routes[index]);
});

app.delete('/api/routes/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  const db = readDb();
  const index = db.routes.findIndex(r => r.id === id);
  if (index === -1) return res.status(404).json({ error: 'Route category not found.' });

  db.routes.splice(index, 1);
  writeDb(db);
  res.json({ message: 'Route category deleted successfully.' });
});

// Create/Update Subcategory under Route
app.post('/api/routes/:id/subcategories', requireAdmin, (req, res) => {
  const routeId = parseInt(req.params.id);
  const { name, code, driver_id } = req.body;
  if (!name) return res.status(400).json({ error: 'Subcategory name is required.' });

  const db = readDb();
  const route = db.routes.find(r => r.id === routeId);
  if (!route) return res.status(404).json({ error: 'Parent Route Category not found.' });

  if (!route.subcategories) route.subcategories = [];

  const subId = Date.now();
  const newSub = {
    id: subId,
    name: name.trim(),
    code: code ? code.trim() : `${route.route_code}-${subId % 1000}`,
    driver_id: parseInt(driver_id) || route.driver_id || null,
    order_index: route.subcategories.length + 1
  };

  route.subcategories.push(newSub);
  writeDb(db);
  res.status(201).json(newSub);
});

// Delete Subcategory
app.delete('/api/routes/:routeId/subcategories/:subId', requireAdmin, (req, res) => {
  const routeId = parseInt(req.params.routeId);
  const subId = parseInt(req.params.subId);

  const db = readDb();
  const route = db.routes.find(r => r.id === routeId);
  if (!route) return res.status(404).json({ error: 'Route Category not found.' });

  if (route.subcategories) {
    route.subcategories = route.subcategories.filter(s => s.id !== subId);
  }

  writeDb(db);
  res.json({ message: 'Subcategory deleted successfully.' });
});

// Client Drag & Drop Route Reassignment
app.post('/api/clients/reassign-route', requireAdmin, (req, res) => {
  const { client_id, target_route_id, target_subcategory_id, sequence_order } = req.body;
  if (!client_id || !target_route_id) {
    return res.status(400).json({ error: 'Client ID and Target Route ID are required.' });
  }

  const db = readDb();
  const client = db.clients.find(c => c.id === parseInt(client_id));
  if (!client) return res.status(404).json({ error: 'Client not found.' });

  client.area_route_id = parseInt(target_route_id);
  if (target_subcategory_id) {
    client.subcategory_id = parseInt(target_subcategory_id);
  }
  if (sequence_order !== undefined) {
    client.sequence_order = parseInt(sequence_order);
  }

  writeDb(db);
  res.json({ message: 'Client reassigned successfully.', client });
});


// --- Notifications Endpoint ---
app.get('/api/notifications', requireAdmin, (req, res) => {
  const db = readDb();
  // Return last 20 notifications
  res.json((db.system_notifications || []).slice(-20).reverse());
});


// --- Payments Endpoints ---
app.get('/api/payments', requireAuth, (req, res) => {
  const db = readDb();
  res.json(db.payments);
});

app.post('/api/payments', requireAuth, (req, res) => {
  const { client_id, delivery_id, amount_received, payment_method, notes } = req.body;
  if (!client_id || !amount_received || !payment_method) {
    return res.status(400).json({ error: 'Client, Amount, and Payment Method are required.' });
  }

  const db = readDb();
  const client = db.clients.find(c => c.id === parseInt(client_id));
  if (!client) return res.status(400).json({ error: 'Client not found.' });

  const newPayment = {
    id: db.payments.length > 0 ? Math.max(...db.payments.map(p => p.id)) + 1 : 1,
    client_id: client.id,
    delivery_id: delivery_id ? parseInt(delivery_id) : null,
    amount_received: parseFloat(amount_received),
    payment_method,
    notes: notes || '',
    payment_date: new Date().toISOString().split('T')[0]
  };

  db.payments.push(newPayment);
  writeDb(db);
  res.status(201).json(newPayment);
});


// --- Users management Endpoints ---
app.get('/api/users', requireAdmin, (req, res) => {
  const db = readDb();
  const clean = db.users.map(({ password, ...u }) => u);
  res.json(clean);
});

app.post('/api/users', requireAdmin, (req, res) => {
  const { name, username, password, role, mobile, email, status } = req.body;
  if (!name || !username || !password || !role) {
    return res.status(400).json({ error: 'Name, Username, Password, and Role are mandatory.' });
  }

  const db = readDb();
  const exists = db.users.some(u => u.username.toLowerCase() === username.toLowerCase());
  if (exists) return res.status(400).json({ error: 'Username already exists.' });

  const newUser = {
    id: db.users.length > 0 ? Math.max(...db.users.map(u => u.id)) + 1 : 1,
    name,
    username,
    password: bcrypt.hashSync(password, 10),
    role,
    mobile: mobile || '',
    email: email || '',
    status: status || 'active',
    client_id: null
  };

  db.users.push(newUser);
  writeDb(db);
  res.status(201).json({ message: 'User created.' });
});

app.put('/api/users/:id', requireAuth, (req, res) => {
  const id = parseInt(req.params.id);
  
  // User profile password updates
  if (req.session.role === 'client' && req.session.userId !== id) {
    return res.status(403).json({ error: 'Forbidden.' });
  }

  const db = readDb();
  const index = db.users.findIndex(u => u.id === id);
  if (index === -1) return res.status(404).json({ error: 'User not found.' });

  const { name, username, password, mobile, email, status } = req.body;
  
  if (req.session.role !== 'super_admin') {
    // Clients/partners can only update password
    if (password) {
      db.users[index].password = bcrypt.hashSync(password, 10);
    }
    writeDb(db);
    return res.json({ message: 'Password updated successfully.' });
  }

  // Admin update
  db.users[index].name = name || db.users[index].name;
  db.users[index].username = username || db.users[index].username;
  db.users[index].mobile = mobile || db.users[index].mobile;
  db.users[index].email = email || db.users[index].email;
  db.users[index].status = status || db.users[index].status;
  
  if (password) {
    db.users[index].password = bcrypt.hashSync(password, 10);
  }

  writeDb(db);
  res.json({ message: 'User updated.' });
});

app.delete('/api/users/:id', requireAdmin, (req, res) => {
  const id = parseInt(req.params.id);
  if (id === 1) return res.status(400).json({ error: 'Cannot delete primary admin.' });

  const db = readDb();
  db.users = db.users.filter(u => u.id !== id);
  writeDb(db);
  res.json({ message: 'User deleted.' });
});


// --- Settings & Reports Endpoint ---
app.get('/api/settings', requireAuth, (req, res) => {
  const db = readDb();
  res.json(db.settings || {});
});

app.post('/api/settings', requireAdmin, (req, res) => {
  const db = readDb();
  db.settings = req.body;
  writeDb(db);
  res.json({ message: 'Settings saved.', settings: db.settings });
});

app.get('/api/reports', requireAdmin, (req, res) => {
  const db = readDb();
  
  const totalDeliveries = db.deliveries.length;
  const completed = db.deliveries.filter(d => d.status === 'delivered').length;
  const pending = db.deliveries.filter(d => d.status === 'pending').length;
  const failed = db.deliveries.filter(d => ['not_delivered', 'rescheduled'].includes(d.status)).length;
  
  const totalOutstanding = 0.00; // Removed client outstanding balance master totals
  const totalCollected = db.payments.reduce((acc, p) => acc + p.amount_received, 0);

  const clientDues = db.clients.map(c => ({
    name: c.name,
    due: 0.00 // Cleaned balance calculations
  }));

  const drivers = db.users.filter(u => u.role === 'delivery_partner');
  const driverPerformance = drivers.map(d => {
    const assignedRoutes = db.routes.filter(r => r.driver_id === d.id);
    const routeIds = assignedRoutes.map(r => r.id);
    const clientsOnRoute = db.clients.filter(c => routeIds.includes(c.area_route_id));
    const clientIds = clientsOnRoute.map(c => c.id);
    
    const driverDeliveries = db.deliveries.filter(del => clientIds.includes(del.client_id));
    const completedDel = driverDeliveries.filter(del => del.status === 'delivered').length;
    
    return {
      name: d.name,
      assigned: driverDeliveries.length,
      completed: completedDel,
      collections: 0.00
    };
  });

  res.json({
    metrics: { totalDeliveries, completed, pending, failed, totalOutstanding, totalCollected },
    clientDues,
    driverPerformance
  });
});

app.listen(port, () => {
  console.log(`DMS Express server listening at http://localhost:${port}`);
});
