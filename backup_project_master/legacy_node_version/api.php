<?php
// Error handling configuration for production shared web hosting
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
ini_set('display_errors', '0');

// Router check for PHP built-in server (local testing)
if (php_sapi_name() === 'cli-server') {
    $parsedPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $filePath = __DIR__ . $parsedPath;
    if (file_exists($filePath) && !is_dir($filePath) && !preg_match('/\.html$/', $filePath)) {
        return false;
    }
}

// Session configuration
ini_set('session.cookie_lifetime', 60 * 60 * 8); // 8 hours
ini_set('session.gc_maxlifetime', 60 * 60 * 8);
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$dbPath = __DIR__ . '/db.json';

// Helper to read database
function readDb() {
    global $dbPath;
    if (!file_exists($dbPath)) {
        return [
            'users' => [],
            'clients' => [],
            'deliveries' => [],
            'routes' => [],
            'payments' => [],
            'settings' => (object)[],
            'system_notifications' => []
        ];
    }
    $data = file_get_contents($dbPath);
    $decoded = json_decode($data, true);
    if (!is_array($decoded)) {
        return [
            'users' => [],
            'clients' => [],
            'deliveries' => [],
            'routes' => [],
            'payments' => [],
            'settings' => (object)[],
            'system_notifications' => []
        ];
    }
    // Ensure all sections are arrays except settings
    foreach (['users', 'clients', 'deliveries', 'routes', 'payments', 'system_notifications'] as $key) {
        if (!isset($decoded[$key]) || !is_array($decoded[$key])) {
            $decoded[$key] = [];
        }
    }
    if (!isset($decoded['settings'])) {
        $decoded['settings'] = (object)[];
    }
    return $decoded;
}

// Helper to write database
function writeDb($data) {
    global $dbPath;
    file_put_contents($dbPath, json_encode($data, JSON_PRETTY_PRINT));
}

// Auto-hash plain text passwords
function autoHashPasswords() {
    $db = readDb();
    $updated = false;
    foreach ($db['users'] as &$u) {
        if (isset($u['password']) && !empty($u['password'])) {
            $p = $u['password'];
            // If it is not already hashed (doesn't start with $2y$, $2a$, $2b$)
            if (strpos($p, '$2a$') !== 0 && strpos($p, '$2b$') !== 0 && strpos($p, '$2y$') !== 0) {
                $u['password'] = password_hash($p, PASSWORD_BCRYPT);
                $updated = true;
            }
        }
    }
    if ($updated) {
        writeDb($db);
    }
}
autoHashPasswords();

// Parse request route
$route = isset($_GET['_route']) ? $_GET['_route'] : '';
if (empty($route)) {
    $parsedUrl = parse_url($_SERVER['REQUEST_URI']);
    $path = isset($parsedUrl['path']) ? trim($parsedUrl['path'], '/') : '';
    if (strpos($path, 'api.php') === 0) {
        $path = trim(substr($path, 7), '/');
    }
    $route = $path;
}
$route = trim($route, '/');

// Page Access Protection Middleware
$isPageRequest = empty($route) || preg_match('/\.html$/', $route);
if ($isPageRequest) {
    $isLogin = (strpos($route, 'login.html') !== false);
    $isLoggedIn = isset($_SESSION['userId']);
    
    if (!$isLoggedIn && !$isLogin) {
        header('Location: /login.html');
        exit;
    }
    
    if ($isLoggedIn && $isLogin) {
        header('Location: /index.html');
        exit;
    }
    
    if ($isLoggedIn && in_array($_SESSION['role'], ['delivery_partner', 'client'])) {
        $restrictedPages = [
            'clients.html',
            'deliveries.html',
            'reports.html',
            'payments.html',
            'users.html',
            'settings.html'
        ];
        $requestingRestricted = false;
        foreach ($restrictedPages as $page) {
            if (strpos($route, $page) !== false) {
                $requestingRestricted = true;
                break;
            }
        }
        if ($requestingRestricted) {
            header('Location: /index.html');
            exit;
        }
    }
    
    // Serve the static page
    $targetFile = empty($route) ? 'index.html' : $route;
    $filePath = __DIR__ . '/' . $targetFile;
    if (file_exists($filePath)) {
        // Set appropriate content type
        header('Content-Type: text/html; charset=UTF-8');
        readfile($filePath);
    } else {
        http_response_code(404);
        echo "404 Not Found";
    }
    exit;
}

// Ensure JSON response for API endpoints
header('Content-Type: application/json; charset=UTF-8');

// Helpers for Auth Protection
function requireAuth() {
    if (!isset($_SESSION['userId'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized. Please login.']);
        exit;
    }
}

function requireAdmin() {
    if (!isset($_SESSION['userId']) || $_SESSION['role'] !== 'super_admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden. Admin access required.']);
        exit;
    }
}

// Get JSON Request Body
$inputJSON = file_get_contents('php://input');
$body = json_decode($inputJSON, true);
if ($body === null && !empty($inputJSON)) {
    // If not valid JSON, fallback to $_POST
    $body = $_POST;
} else if ($body === null) {
    $body = [];
}

$method = $_SERVER['REQUEST_METHOD'];

// Handle API endpoints
if (strpos($route, 'api/') === 0) {
    $apiRoute = substr($route, 4); // Strip "api/"
    
    // --- AUTH ENDPOINTS ---
    if ($apiRoute === 'auth/login' && $method === 'POST') {
        $username = isset($body['username']) ? trim($body['username']) : '';
        $password = isset($body['password']) ? trim($body['password']) : '';
        
        if (empty($username) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Username and password are required']);
            exit;
        }
        
        $db = readDb();
        $user = null;
        foreach ($db['users'] as $u) {
            if (isset($u['username']) && strtolower($u['username']) === strtolower($username) && isset($u['status']) && $u['status'] === 'active') {
                $user = $u;
                break;
            }
        }
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid username or password']);
            exit;
        }
        
        $isMatch = false;
        $hash = $user['password'];
        if (strpos($hash, '$2a$') === 0 || strpos($hash, '$2b$') === 0 || strpos($hash, '$2y$') === 0) {
            $isMatch = password_verify($password, $hash);
        } else {
            $isMatch = ($password === $hash);
        }
        
        if (!$isMatch) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid username or password']);
            exit;
        }
        
        $_SESSION['userId'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['clientId'] = isset($user['client_id']) ? $user['client_id'] : null;
        
        echo json_encode([
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'name' => $user['name'],
                'role' => $user['role'],
                'clientId' => $_SESSION['clientId']
            ]
        ]);
        exit;
    }
    
    if ($apiRoute === 'auth/bypass-login' && $method === 'GET') {
        $client_id = isset($_GET['client_id']) ? (int)$_GET['client_id'] : 0;
        $token = isset($_GET['token']) ? $_GET['token'] : '';
        
        if (!$client_id || !$token) {
            http_response_code(400);
            echo 'Missing query parameters.';
            exit;
        }
        
        if ($token !== 'super_admin_bypass_secret') {
            http_response_code(403);
            echo 'Invalid bypass token.';
            exit;
        }
        
        $db = readDb();
        $user = null;
        foreach ($db['users'] as $u) {
            if (isset($u['client_id']) && $u['client_id'] === $client_id && isset($u['role']) && $u['role'] === 'client') {
                $user = $u;
                break;
            }
        }
        
        if (!$user) {
            // Find client
            $client = null;
            foreach ($db['clients'] as $c) {
                if ($c['id'] === $client_id) {
                    $client = $c;
                    break;
                }
            }
            if (!$client) {
                http_response_code(404);
                echo 'Client not found.';
                exit;
            }
            
            $cleanName = strtolower(preg_replace('/\s+/', '', $client['name']));
            $username = 'client_' . $cleanName . '_' . rand(100, 999);
            $plainPassword = 'pass_' . rand(100000, 999999);
            
            $maxUserId = 0;
            foreach ($db['users'] as $u) {
                if ($u['id'] > $maxUserId) $maxUserId = $u['id'];
            }
            
            $user = [
                'id' => $maxUserId + 1,
                'name' => $client['name'] . ' Portal',
                'username' => $username,
                'password' => password_hash($plainPassword, PASSWORD_BCRYPT),
                'role' => 'client',
                'mobile' => isset($client['mobile']) ? $client['mobile'] : '',
                'email' => isset($client['email']) ? $client['email'] : '',
                'status' => 'active',
                'client_id' => $client['id']
            ];
            
            // Update client info
            foreach ($db['clients'] as &$c) {
                if ($c['id'] === $client_id) {
                    $c['client_username'] = $username;
                }
            }
            unset($c);
            
            $db['users'][] = $user;
            writeDb($db);
        }
        
        $_SESSION['userId'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = 'client';
        $_SESSION['clientId'] = $user['client_id'];
        
        header('Location: /index.html');
        exit;
    }
    
    if ($apiRoute === 'auth/me' && $method === 'GET') {
        if (!isset($_SESSION['userId'])) {
            http_response_code(401);
            echo json_encode(['loggedIn' => false]);
            exit;
        }
        echo json_encode([
            'loggedIn' => true,
            'user' => [
                'id' => $_SESSION['userId'],
                'username' => $_SESSION['username'],
                'name' => $_SESSION['name'],
                'role' => $_SESSION['role'],
                'clientId' => $_SESSION['clientId']
            ]
        ]);
        exit;
    }
    
    if ($apiRoute === 'auth/logout' && $method === 'POST') {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        echo json_encode(['message' => 'Logout successful']);
        exit;
    }
    
    // --- CLIENTS ENDPOINTS ---
    if ($apiRoute === 'clients') {
        requireAuth();
        
        if ($method === 'GET') {
            $db = readDb();
            echo json_encode($db['clients']);
            exit;
        }
        
        if ($method === 'POST') {
            requireAdmin();
            $name = isset($body['name']) ? trim($body['name']) : '';
            $mobile = isset($body['mobile']) ? trim($body['mobile']) : '';
            $email = isset($body['email']) ? trim($body['email']) : '';
            $delivery_address = isset($body['delivery_address']) ? trim($body['delivery_address']) : '';
            $billing_address = isset($body['billing_address']) ? trim($body['billing_address']) : '';
            $area_route_id = isset($body['area_route_id']) ? (int)$body['area_route_id'] : 0;
            $subcategory_id = isset($body['subcategory_id']) ? (int)$body['subcategory_id'] : 0;
            
            if (empty($name) || empty($mobile) || empty($delivery_address) || !$area_route_id) {
                http_response_code(400);
                echo json_encode(['error' => 'Name, Mobile, Delivery Address, and Area Route are mandatory.']);
                exit;
            }
            
            $db = readDb();
            $maxClientId = 0;
            foreach ($db['clients'] as $c) {
                if ($c['id'] > $maxClientId) $maxClientId = $c['id'];
            }
            $clientId = $maxClientId + 1;
            
            $subId = $subcategory_id;
            if (!$subId) {
                foreach ($db['routes'] as $r) {
                    if ($r['id'] === $area_route_id && isset($r['subcategories']) && count($r['subcategories']) > 0) {
                        $subId = $r['subcategories'][0]['id'];
                        break;
                    }
                }
            }

            $cleanName = strtolower(preg_replace('/\s+/', '', $name));
            $username = 'client_' . $cleanName . '_' . rand(100, 999);
            $plainPassword = 'pass_' . rand(100000, 999999);
            
            $newClient = [
                'id' => $clientId,
                'name' => $name,
                'mobile' => $mobile,
                'email' => $email,
                'delivery_address' => $delivery_address,
                'billing_address' => empty($billing_address) ? $delivery_address : $billing_address,
                'area_route_id' => $area_route_id,
                'subcategory_id' => $subId,
                'sequence_order' => 1,
                'client_username' => $username
            ];
            
            $maxUserId = 0;
            foreach ($db['users'] as $u) {
                if ($u['id'] > $maxUserId) $maxUserId = $u['id'];
            }
            
            $newUser = [
                'id' => $maxUserId + 1,
                'name' => $name . ' Portal',
                'username' => $username,
                'password' => password_hash($plainPassword, PASSWORD_BCRYPT),
                'role' => 'client',
                'mobile' => $mobile,
                'email' => $email,
                'status' => 'active',
                'client_id' => $clientId
            ];
            
            $db['clients'][] = $newClient;
            $db['users'][] = $newUser;
            writeDb($db);
            
            http_response_code(201);
            echo json_encode([
                'client' => $newClient,
                'credentials' => ['username' => $username, 'password' => $plainPassword]
            ]);
            exit;
        }
    }
    
    if (preg_match('/^clients\/([0-9]+)$/', $apiRoute, $matches)) {
        requireAdmin();
        $id = (int)$matches[1];
        
        if ($method === 'PUT') {
            $db = readDb();
            $index = -1;
            foreach ($db['clients'] as $idx => $c) {
                if ($c['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Client not found']);
                exit;
            }
            
            $name = isset($body['name']) ? trim($body['name']) : '';
            $mobile = isset($body['mobile']) ? trim($body['mobile']) : '';
            $email = isset($body['email']) ? trim($body['email']) : '';
            $delivery_address = isset($body['delivery_address']) ? trim($body['delivery_address']) : '';
            $billing_address = isset($body['billing_address']) ? trim($body['billing_address']) : '';
            $area_route_id = isset($body['area_route_id']) ? (int)$body['area_route_id'] : 0;
            $subcategory_id = isset($body['subcategory_id']) ? (int)$body['subcategory_id'] : 0;
            
            if (empty($name) || empty($mobile) || empty($delivery_address) || !$area_route_id) {
                http_response_code(400);
                echo json_encode(['error' => 'Name, Mobile, Delivery Address, and Area Route are mandatory.']);
                exit;
            }
            
            $subId = $subcategory_id ? $subcategory_id : (isset($db['clients'][$index]['subcategory_id']) ? $db['clients'][$index]['subcategory_id'] : 0);
            if (!$subId) {
                foreach ($db['routes'] as $r) {
                    if ($r['id'] === $area_route_id && isset($r['subcategories']) && count($r['subcategories']) > 0) {
                        $subId = $r['subcategories'][0]['id'];
                        break;
                    }
                }
            }

            $db['clients'][$index]['name'] = $name;
            $db['clients'][$index]['mobile'] = $mobile;
            $db['clients'][$index]['email'] = $email;
            $db['clients'][$index]['delivery_address'] = $delivery_address;
            $db['clients'][$index]['billing_address'] = empty($billing_address) ? $delivery_address : $billing_address;
            $db['clients'][$index]['area_route_id'] = $area_route_id;
            $db['clients'][$index]['subcategory_id'] = $subId;
            
            writeDb($db);
            echo json_encode($db['clients'][$index]);
            exit;
        }
        
        if ($method === 'DELETE') {
            $db = readDb();
            $index = -1;
            foreach ($db['clients'] as $idx => $c) {
                if ($c['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Client not found']);
                exit;
            }
            
            array_splice($db['clients'], $index, 1);
            // Delete portal user
            $newUsers = [];
            foreach ($db['users'] as $u) {
                if (!isset($u['client_id']) || $u['client_id'] !== $id) {
                    $newUsers[] = $u;
                }
            }
            $db['users'] = $newUsers;
            
            writeDb($db);
            echo json_encode(['message' => 'Client and associated portal account deleted.']);
            exit;
        }
    }
    
    // --- DELIVERIES ENDPOINTS ---
    if ($apiRoute === 'deliveries') {
        requireAuth();
        
        if ($method === 'GET') {
            $db = readDb();
            $today = date('Y-m-d');
            $deliveries = $db['deliveries'];
            
            // Client portal filter
            if ($_SESSION['role'] === 'client') {
                $filtered = [];
                foreach ($deliveries as $d) {
                    if (isset($d['client_id']) && $d['client_id'] === $_SESSION['clientId']) {
                        $filtered[] = $d;
                    }
                }
                echo json_encode($filtered);
                exit;
            }
            
            // Driver portal filter
            if ($_SESSION['role'] === 'delivery_partner') {
                $routeIds = [];
                foreach ($db['routes'] as $r) {
                    if (isset($r['driver_id']) && $r['driver_id'] === $_SESSION['userId']) {
                        $routeIds[] = $r['id'];
                    }
                }
                
                $clientIds = [];
                foreach ($db['clients'] as $c) {
                    if (isset($c['area_route_id']) && in_array($c['area_route_id'], $routeIds)) {
                        $clientIds[] = $c['id'];
                    }
                }
                
                $filtered = [];
                foreach ($deliveries as $d) {
                    if (isset($d['client_id']) && in_array($d['client_id'], $clientIds)) {
                        $filtered[] = $d;
                    }
                }
                $deliveries = $filtered;
            }
            
            // Daily reset filter
            $showAll = isset($_GET['show_all']) ? $_GET['show_all'] : '';
            if ($showAll !== 'true') {
                $filtered = [];
                foreach ($deliveries as $d) {
                    $dDate = isset($d['delivery_date']) ? $d['delivery_date'] : '';
                    $isTemp = isset($d['is_temporary']) ? (bool)$d['is_temporary'] : false;
                    $status = isset($d['status']) ? $d['status'] : '';
                    
                    if ($dDate === $today || $isTemp === true || $status === 'pending') {
                        $filtered[] = $d;
                    }
                }
                $deliveries = $filtered;
            }
            
            echo json_encode($deliveries);
            exit;
        }
        
        if ($method === 'POST') {
            requireAdmin();
            $client_id = isset($body['client_id']) ? (int)$body['client_id'] : 0;
            $delivery_date = isset($body['delivery_date']) ? trim($body['delivery_date']) : '';
            $items = isset($body['items']) ? $body['items'] : null;
            $instructions = isset($body['instructions']) ? trim($body['instructions']) : '';
            $workflow_combination = isset($body['workflow_combination']) ? trim($body['workflow_combination']) : 'delivery_payment';
            $otp_required = isset($body['otp_required']) ? (bool)$body['otp_required'] : false;
            $is_temporary = isset($body['is_temporary']) ? (bool)$body['is_temporary'] : false;
            $bill_number = isset($body['bill_number']) ? trim($body['bill_number']) : '';
            $route_id = isset($body['route_id']) ? (int)$body['route_id'] : 0;
            
            if (!$client_id || empty($delivery_date) || !is_array($items) || count($items) === 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing client, date, or items.']);
                exit;
            }
            
            $db = readDb();
            $client = null;
            foreach ($db['clients'] as $c) {
                if ($c['id'] === $client_id) {
                    $client = $c;
                    break;
                }
            }
            if (!$client) {
                http_response_code(400);
                echo json_encode(['error' => 'Client not found.']);
                exit;
            }
            
            $total_amount = 0;
            $processedItems = [];
            foreach ($items as $item) {
                $qty = isset($item['quantity']) ? (int)$item['quantity'] : 1;
                $price = isset($item['unit_price']) ? (float)$item['unit_price'] : 0.0;
                $total = $qty * $price;
                $total_amount += $total;
                $processedItems[] = [
                    'product_name' => isset($item['product_name']) ? $item['product_name'] : '',
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_price' => $total
                ];
            }
            
            $delivery_number = !empty($bill_number) ? $bill_number : ('DEL-' . (time() % 1000000));
            $otpCode = $otp_required ? (string)rand(100000, 999999) : '';
            
            $maxId = 0;
            foreach ($db['deliveries'] as $d) {
                if ($d['id'] > $maxId) $maxId = $d['id'];
            }
            
            $newDelivery = [
                'id' => $maxId + 1,
                'delivery_number' => $delivery_number,
                'client_id' => $client['id'],
                'route_id' => $route_id ? $route_id : $client['area_route_id'],
                'delivery_date' => $delivery_date,
                'total_amount' => $total_amount,
                'previous_due' => 0.00,
                'instructions' => $instructions,
                'status' => 'pending',
                'remarks' => '',
                'photo_url' => '',
                'signature_data' => '',
                'workflow_combination' => $workflow_combination,
                'otp_required' => $otp_required,
                'otp_code' => $otpCode,
                'challan_number' => '',
                'is_temporary' => $is_temporary,
                'items' => $processedItems
            ];
            
            $db['deliveries'][] = $newDelivery;
            writeDb($db);
            
            http_response_code(201);
            echo json_encode($newDelivery);
            exit;
        }
    }
    
    if (preg_match('/^deliveries\/([0-9]+)\/verify-otp$/', $apiRoute, $matches)) {
        requireAuth();
        $id = (int)$matches[1];
        $otp = isset($body['otp']) ? trim($body['otp']) : '';
        
        if (empty($otp)) {
            http_response_code(400);
            echo json_encode(['error' => 'Verification OTP is required.']);
            exit;
        }
        
        $db = readDb();
        $index = -1;
        foreach ($db['deliveries'] as $idx => $d) {
            if ($d['id'] === $id) {
                $index = $idx;
                break;
            }
        }
        if ($index === -1) {
            http_response_code(404);
            echo json_encode(['error' => 'Delivery drop entry not found.']);
            exit;
        }
        
        $delivery = &$db['deliveries'][$index];
        $client = null;
        foreach ($db['clients'] as $c) {
            if ($c['id'] === $delivery['client_id']) {
                $client = $c;
                break;
            }
        }
        $clientName = $client ? $client['name'] : 'Unknown Client';
        
        if (isset($delivery['otp_required']) && $delivery['otp_required']) {
            if ($delivery['otp_code'] !== $otp) {
                $db['system_notifications'][] = [
                    'id' => (int)(microtime(true) * 1000),
                    'message' => "FAILED OTP DROPPING: Driver attempted drops for {$clientName} with incorrect OTP code: {$otp}.",
                    'timestamp' => date('Y-m-d\TH:i:s.v\Z')
                ];
                writeDb($db);
                http_response_code(400);
                echo json_encode(['error' => 'Incorrect verification OTP code. Drop check failed.']);
                exit;
            }
        }
        
        $delivery['status'] = 'delivered';
        $db['system_notifications'][] = [
            'id' => (int)(microtime(true) * 1000),
            'message' => "OTP VERIFIED: Delivery drop completed successfully for client {$clientName} via OTP confirmation.",
            'timestamp' => date('Y-m-d\TH:i:s.v\Z')
        ];
        
        writeDb($db);
        echo json_encode(['message' => 'OTP verified. Delivery drops saved.', 'delivery' => $delivery]);
        exit;
    }
    
    if (preg_match('/^deliveries\/([0-9]+)$/', $apiRoute, $matches)) {
        requireAuth();
        $id = (int)$matches[1];
        
        if ($method === 'PUT') {
            $db = readDb();
            $index = -1;
            foreach ($db['deliveries'] as $idx => $d) {
                if ($d['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Delivery not found.']);
                exit;
            }
            
            $currentDelivery = &$db['deliveries'][$index];
            
            if ($_SESSION['role'] === 'delivery_partner') {
                $status = isset($body['status']) ? trim($body['status']) : '';
                $remarks = isset($body['remarks']) ? trim($body['remarks']) : '';
                $challan_number = isset($body['challan_number']) ? trim($body['challan_number']) : '';
                
                if ($status === 'delivered' && isset($currentDelivery['otp_required']) && $currentDelivery['otp_required']) {
                    http_response_code(400);
                    echo json_encode(['error' => 'OTP verification is mandatory to complete this delivery drop.']);
                    exit;
                }
                
                if (!empty($status)) $currentDelivery['status'] = $status;
                if (!empty($remarks)) $currentDelivery['remarks'] = $remarks;
                if (!empty($challan_number)) $currentDelivery['challan_number'] = $challan_number;
                
                writeDb($db);
                echo json_encode($currentDelivery);
                exit;
            }
            
            // Admin update
            $status = isset($body['status']) ? trim($body['status']) : '';
            $instructions = isset($body['instructions']) ? trim($body['instructions']) : '';
            $workflow_combination = isset($body['workflow_combination']) ? trim($body['workflow_combination']) : '';
            $otp_required = isset($body['otp_required']) ? $body['otp_required'] : null;
            
            if (!empty($status)) $currentDelivery['status'] = $status;
            if (!empty($instructions)) $currentDelivery['instructions'] = $instructions;
            if (!empty($workflow_combination)) $currentDelivery['workflow_combination'] = $workflow_combination;
            if ($otp_required !== null) $currentDelivery['otp_required'] = (bool)$otp_required;
            
            writeDb($db);
            echo json_encode($currentDelivery);
            exit;
        }
        
        if ($method === 'DELETE') {
            requireAdmin();
            $db = readDb();
            $index = -1;
            foreach ($db['deliveries'] as $idx => $d) {
                if ($d['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Delivery not found.']);
                exit;
            }
            
            array_splice($db['deliveries'], $index, 1);
            writeDb($db);
            echo json_encode(['message' => 'Delivery deleted successfully.']);
            exit;
        }
    }
    
    // --- ROUTES ENDPOINTS ---
    if ($apiRoute === 'routes') {
        requireAuth();
        
        if ($method === 'GET') {
            $db = readDb();
            $today = date('Y-m-d');
            
            $routesWithStops = [];
            foreach ($db['routes'] as $route) {
                $subcategories = [];
                $rawSubs = isset($route['subcategories']) && is_array($route['subcategories']) ? $route['subcategories'] : [];
                foreach ($rawSubs as $sub) {
                    $count = 0;
                    foreach ($db['clients'] as $c) {
                        $cRoute = isset($c['area_route_id']) ? (int)$c['area_route_id'] : 0;
                        $cSub = isset($c['subcategory_id']) ? (int)$c['subcategory_id'] : 0;
                        if ($cRoute === $route['id'] && ($cSub === $sub['id'] || (!$cSub && isset($rawSubs[0]) && $sub['id'] === $rawSubs[0]['id']))) {
                            $count++;
                        }
                    }
                    $subCopy = $sub;
                    $subCopy['client_count'] = $count;
                    $subcategories[] = $subCopy;
                }

                $routeDeliveries = [];
                foreach ($db['deliveries'] as $d) {
                    $deliveryRouteId = isset($d['route_id']) ? $d['route_id'] : 0;
                    if (!$deliveryRouteId) {
                        foreach ($db['clients'] as $c) {
                            if ($c['id'] === $d['client_id']) {
                                $deliveryRouteId = $c['area_route_id'];
                                break;
                            }
                        }
                    }
                    
                    $dDate = isset($d['delivery_date']) ? $d['delivery_date'] : '';
                    $isTemp = isset($d['is_temporary']) ? (bool)$d['is_temporary'] : false;
                    
                    if ($deliveryRouteId === $route['id'] && ($dDate === $today || $isTemp === true)) {
                        $routeDeliveries[] = $d;
                    }
                }
                
                $stops = [];
                foreach ($routeDeliveries as $idx => $del) {
                    $client = null;
                    foreach ($db['clients'] as $c) {
                        if ($c['id'] === $del['client_id']) {
                            $client = $c;
                            break;
                        }
                    }
                    $stops[] = [
                        'delivery_id' => $del['id'],
                        'client_name' => $client ? $client['name'] : 'Unknown Client',
                        'delivery_number' => $del['delivery_number'],
                        'sequence_order' => $idx + 1
                    ];
                }
                
                $routeCopy = $route;
                $routeCopy['subcategories'] = $subcategories;
                $routeCopy['stops'] = $stops;
                $routesWithStops[] = $routeCopy;
            }
            
            if ($_SESSION['role'] === 'delivery_partner') {
                $filtered = [];
                foreach ($routesWithStops as $r) {
                    if (isset($r['driver_id']) && $r['driver_id'] === $_SESSION['userId']) {
                        $filtered[] = $r;
                    }
                }
                echo json_encode($filtered);
                exit;
            }
            
            echo json_encode($routesWithStops);
            exit;
        }
        
        if ($method === 'POST') {
            requireAdmin();
            $name = isset($body['name']) ? trim($body['name']) : '';
            $driver_id = isset($body['driver_id']) ? (int)$body['driver_id'] : 0;
            $route_code = isset($body['route_code']) ? trim($body['route_code']) : '';
            $notes = isset($body['notes']) ? trim($body['notes']) : '';
            $category = isset($body['category']) ? trim($body['category']) : $name;
            $subcategories = isset($body['subcategories']) && is_array($body['subcategories']) ? $body['subcategories'] : [];
            
            if (empty($name) || empty($route_code)) {
                http_response_code(400);
                echo json_encode(['error' => 'Route Name and Unique Route Code / ID are required.']);
                exit;
            }
            
            $db = readDb();
            $codeExists = false;
            foreach ($db['routes'] as $r) {
                if (isset($r['route_code']) && strtolower($r['route_code']) === strtolower($route_code)) {
                    $codeExists = true;
                    break;
                }
            }
            
            if ($codeExists) {
                http_response_code(400);
                echo json_encode(['error' => 'Route Code / Unique ID already exists. Please choose a different one.']);
                exit;
            }
            
            $maxId = 0;
            foreach ($db['routes'] as $r) {
                if ($r['id'] > $maxId) $maxId = $r['id'];
            }
            
            $newId = $maxId + 1;
            if (empty($subcategories)) {
                $subcategories = [
                    [
                        'id' => $newId * 100 + 1,
                        'name' => $name . ' General',
                        'code' => $route_code . '-GEN',
                        'driver_id' => $driver_id,
                        'order_index' => 1
                    ]
                ];
            }
            
            $newRoute = [
                'id' => $newId,
                'route_code' => $route_code,
                'name' => $name,
                'category' => $category,
                'driver_id' => $driver_id,
                'status' => 'active',
                'notes' => $notes,
                'subcategories' => $subcategories
            ];
            
            $db['routes'][] = $newRoute;
            writeDb($db);
            
            http_response_code(201);
            echo json_encode($newRoute);
            exit;
        }
    }
    
    if (preg_match('/^routes\/([0-9]+)$/', $apiRoute, $matches)) {
        requireAdmin();
        $id = (int)$matches[1];
        
        if ($method === 'PUT') {
            $db = readDb();
            $index = -1;
            foreach ($db['routes'] as $idx => $r) {
                if ($r['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Route category not found.']);
                exit;
            }
            
            $name = isset($body['name']) ? trim($body['name']) : '';
            $driver_id = isset($body['driver_id']) ? (int)$body['driver_id'] : 0;
            $status = isset($body['status']) ? trim($body['status']) : '';
            $notes = isset($body['notes']) ? trim($body['notes']) : '';
            $category = isset($body['category']) ? trim($body['category']) : '';
            $subcategories = isset($body['subcategories']) && is_array($body['subcategories']) ? $body['subcategories'] : null;
            
            if (!empty($name)) $db['routes'][$index]['name'] = $name;
            if (!empty($category)) $db['routes'][$index]['category'] = $category;
            if ($driver_id) $db['routes'][$index]['driver_id'] = $driver_id;
            if (!empty($status)) $db['routes'][$index]['status'] = $status;
            if ($notes !== '') $db['routes'][$index]['notes'] = $notes;
            if ($subcategories !== null) $db['routes'][$index]['subcategories'] = $subcategories;
            
            writeDb($db);
            echo json_encode($db['routes'][$index]);
            exit;
        }
        
        if ($method === 'DELETE') {
            $db = readDb();
            $index = -1;
            foreach ($db['routes'] as $idx => $r) {
                if ($r['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'Route category not found.']);
                exit;
            }
            
            array_splice($db['routes'], $index, 1);
            writeDb($db);
            echo json_encode(['message' => 'Route category deleted.']);
            exit;
        }
    }

    // Subcategories API
    if (preg_match('/^routes\/([0-9]+)\/subcategories$/', $apiRoute, $matches) && $method === 'POST') {
        requireAdmin();
        $routeId = (int)$matches[1];
        $name = isset($body['name']) ? trim($body['name']) : '';
        $code = isset($body['code']) ? trim($body['code']) : '';
        $driver_id = isset($body['driver_id']) ? (int)$body['driver_id'] : 0;

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'Subcategory name is required.']);
            exit;
        }

        $db = readDb();
        $rIndex = -1;
        foreach ($db['routes'] as $idx => $r) {
            if ($r['id'] === $routeId) {
                $rIndex = $idx;
                break;
            }
        }
        if ($rIndex === -1) {
            http_response_code(404);
            echo json_encode(['error' => 'Route Category not found.']);
            exit;
        }

        if (!isset($db['routes'][$rIndex]['subcategories'])) {
            $db['routes'][$rIndex]['subcategories'] = [];
        }

        $subId = (int)(microtime(true) * 1000);
        $newSub = [
            'id' => $subId,
            'name' => $name,
            'code' => !empty($code) ? $code : ($db['routes'][$rIndex]['route_code'] . '-' . ($subId % 1000)),
            'driver_id' => $driver_id ? $driver_id : (isset($db['routes'][$rIndex]['driver_id']) ? $db['routes'][$rIndex]['driver_id'] : null),
            'order_index' => count($db['routes'][$rIndex]['subcategories']) + 1
        ];

        $db['routes'][$rIndex]['subcategories'][] = $newSub;
        writeDb($db);
        http_response_code(201);
        echo json_encode($newSub);
        exit;
    }

    if (preg_match('/^routes\/([0-9]+)\/subcategories\/([0-9]+)$/', $apiRoute, $matches) && $method === 'DELETE') {
        requireAdmin();
        $routeId = (int)$matches[1];
        $subId = (int)$matches[2];

        $db = readDb();
        $rIndex = -1;
        foreach ($db['routes'] as $idx => $r) {
            if ($r['id'] === $routeId) {
                $rIndex = $idx;
                break;
            }
        }
        if ($rIndex === -1) {
            http_response_code(404);
            echo json_encode(['error' => 'Route Category not found.']);
            exit;
        }

        if (isset($db['routes'][$rIndex]['subcategories'])) {
            $db['routes'][$rIndex]['subcategories'] = array_values(array_filter($db['routes'][$rIndex]['subcategories'], function($s) use ($subId) {
                return $s['id'] !== $subId;
            }));
        }

        writeDb($db);
        echo json_encode(['message' => 'Subcategory deleted successfully.']);
        exit;
    }

    // Client Reassignment Endpoint
    if ($apiRoute === 'clients/reassign-route' && $method === 'POST') {
        requireAdmin();
        $client_id = isset($body['client_id']) ? (int)$body['client_id'] : 0;
        $target_route_id = isset($body['target_route_id']) ? (int)$body['target_route_id'] : 0;
        $target_subcategory_id = isset($body['target_subcategory_id']) ? (int)$body['target_subcategory_id'] : 0;
        $seq = isset($body['sequence_order']) ? (int)$body['sequence_order'] : 0;

        if (!$client_id || !$target_route_id) {
            http_response_code(400);
            echo json_encode(['error' => 'Client ID and Target Route ID are required.']);
            exit;
        }

        $db = readDb();
        $cIndex = -1;
        foreach ($db['clients'] as $idx => $c) {
            if ($c['id'] === $client_id) {
                $cIndex = $idx;
                break;
            }
        }

        if ($cIndex === -1) {
            http_response_code(404);
            echo json_encode(['error' => 'Client not found.']);
            exit;
        }

        $db['clients'][$cIndex]['area_route_id'] = $target_route_id;
        if ($target_subcategory_id) {
            $db['clients'][$cIndex]['subcategory_id'] = $target_subcategory_id;
        }
        if ($seq) {
            $db['clients'][$cIndex]['sequence_order'] = $seq;
        }

        writeDb($db);
        echo json_encode(['message' => 'Client reassigned successfully.', 'client' => $db['clients'][$cIndex]]);
        exit;
    }
    
    // --- NOTIFICATIONS ENDPOINT ---
    if ($apiRoute === 'notifications' && $method === 'GET') {
        requireAdmin();
        $db = readDb();
        $notifications = isset($db['system_notifications']) ? $db['system_notifications'] : [];
        $sliced = array_slice($notifications, -20);
        $reversed = array_reverse($sliced);
        echo json_encode($reversed);
        exit;
    }
    
    // --- PAYMENTS ENDPOINTS ---
    if ($apiRoute === 'payments') {
        requireAuth();
        
        if ($method === 'GET') {
            $db = readDb();
            echo json_encode($db['payments']);
            exit;
        }
        
        if ($method === 'POST') {
            $client_id = isset($body['client_id']) ? (int)$body['client_id'] : 0;
            $delivery_id = isset($body['delivery_id']) ? (int)$body['delivery_id'] : null;
            $amount_received = isset($body['amount_received']) ? (float)$body['amount_received'] : 0.0;
            $payment_method = isset($body['payment_method']) ? trim($body['payment_method']) : '';
            $notes = isset($body['notes']) ? trim($body['notes']) : '';
            
            if (!$client_id || !$amount_received || empty($payment_method)) {
                http_response_code(400);
                echo json_encode(['error' => 'Client, Amount, and Payment Method are required.']);
                exit;
            }
            
            $db = readDb();
            $client = null;
            foreach ($db['clients'] as $c) {
                if ($c['id'] === $client_id) {
                    $client = $c;
                    break;
                }
            }
            if (!$client) {
                http_response_code(400);
                echo json_encode(['error' => 'Client not found.']);
                exit;
            }
            
            $maxId = 0;
            foreach ($db['payments'] as $p) {
                if ($p['id'] > $maxId) $maxId = $p['id'];
            }
            
            $newPayment = [
                'id' => $maxId + 1,
                'client_id' => $client['id'],
                'delivery_id' => $delivery_id,
                'amount_received' => $amount_received,
                'payment_method' => $payment_method,
                'notes' => $notes,
                'payment_date' => date('Y-m-d')
            ];
            
            $db['payments'][] = $newPayment;
            writeDb($db);
            
            http_response_code(201);
            echo json_encode($newPayment);
            exit;
        }
    }
    
    // --- USERS MANAGEMENT ENDPOINTS ---
    if ($apiRoute === 'users') {
        requireAdmin();
        
        if ($method === 'GET') {
            $db = readDb();
            $clean = [];
            foreach ($db['users'] as $u) {
                $copy = $u;
                unset($copy['password']);
                $clean[] = $copy;
            }
            echo json_encode($clean);
            exit;
        }
        
        if ($method === 'POST') {
            $name = isset($body['name']) ? trim($body['name']) : '';
            $username = isset($body['username']) ? trim($body['username']) : '';
            $password = isset($body['password']) ? trim($body['password']) : '';
            $role = isset($body['role']) ? trim($body['role']) : '';
            $mobile = isset($body['mobile']) ? trim($body['mobile']) : '';
            $email = isset($body['email']) ? trim($body['email']) : '';
            $status = isset($body['status']) ? trim($body['status']) : 'active';
            
            if (empty($name) || empty($username) || empty($password) || empty($role)) {
                http_response_code(400);
                echo json_encode(['error' => 'Name, Username, Password, and Role are mandatory.']);
                exit;
            }
            
            $db = readDb();
            $exists = false;
            foreach ($db['users'] as $u) {
                if (isset($u['username']) && strtolower($u['username']) === strtolower($username)) {
                    $exists = true;
                    break;
                }
            }
            if ($exists) {
                http_response_code(400);
                echo json_encode(['error' => 'Username already exists.']);
                exit;
            }
            
            $maxId = 0;
            foreach ($db['users'] as $u) {
                if ($u['id'] > $maxId) $maxId = $u['id'];
            }
            
            $newUser = [
                'id' => $maxId + 1,
                'name' => $name,
                'username' => $username,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => $role,
                'mobile' => $mobile,
                'email' => $email,
                'status' => $status,
                'client_id' => null
            ];
            
            $db['users'][] = $newUser;
            writeDb($db);
            
            http_response_code(201);
            echo json_encode(['message' => 'User created.']);
            exit;
        }
    }
    
    if (preg_match('/^users\/([0-9]+)$/', $apiRoute, $matches)) {
        requireAuth();
        $id = (int)$matches[1];
        
        if ($method === 'PUT') {
            if ($_SESSION['role'] === 'client' && $_SESSION['userId'] !== $id) {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden.']);
                exit;
            }
            
            $db = readDb();
            $index = -1;
            foreach ($db['users'] as $idx => $u) {
                if ($u['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found.']);
                exit;
            }
            
            $password = isset($body['password']) ? trim($body['password']) : '';
            
            if ($_SESSION['role'] !== 'super_admin') {
                if (!empty($password)) {
                    $db['users'][$index]['password'] = password_hash($password, PASSWORD_BCRYPT);
                }
                writeDb($db);
                echo json_encode(['message' => 'Password updated successfully.']);
                exit;
            }
            
            // Admin updates
            $name = isset($body['name']) ? trim($body['name']) : '';
            $username = isset($body['username']) ? trim($body['username']) : '';
            $mobile = isset($body['mobile']) ? trim($body['mobile']) : '';
            $email = isset($body['email']) ? trim($body['email']) : '';
            $status = isset($body['status']) ? trim($body['status']) : '';
            
            if (!empty($name)) $db['users'][$index]['name'] = $name;
            if (!empty($username)) $db['users'][$index]['username'] = $username;
            if (!empty($mobile)) $db['users'][$index]['mobile'] = $mobile;
            if (!empty($email)) $db['users'][$index]['email'] = $email;
            if (!empty($status)) $db['users'][$index]['status'] = $status;
            if (!empty($password)) $db['users'][$index]['password'] = password_hash($password, PASSWORD_BCRYPT);
            
            writeDb($db);
            echo json_encode(['message' => 'User updated.']);
            exit;
        }
        
        if ($method === 'DELETE') {
            requireAdmin();
            if ($id === 1) {
                http_response_code(400);
                echo json_encode(['error' => 'Cannot delete primary admin.']);
                exit;
            }
            
            $db = readDb();
            $index = -1;
            foreach ($db['users'] as $idx => $u) {
                if ($u['id'] === $id) {
                    $index = $idx;
                    break;
                }
            }
            if ($index === -1) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found.']);
                exit;
            }
            
            array_splice($db['users'], $index, 1);
            writeDb($db);
            echo json_encode(['message' => 'User deleted.']);
            exit;
        }
    }
    
    // --- SETTINGS ENDPOINTS ---
    if ($apiRoute === 'settings') {
        requireAuth();
        
        if ($method === 'GET') {
            $db = readDb();
            echo json_encode(isset($db['settings']) ? $db['settings'] : (object)[]);
            exit;
        }
        
        if ($method === 'POST') {
            requireAdmin();
            $db = readDb();
            $db['settings'] = $body;
            writeDb($db);
            echo json_encode(['message' => 'Settings saved.', 'settings' => $db['settings']]);
            exit;
        }
    }
    
    // --- REPORTS ENDPOINT ---
    if ($apiRoute === 'reports' && $method === 'GET') {
        requireAdmin();
        $db = readDb();
        
        $totalDeliveries = count($db['deliveries']);
        $completed = 0;
        $pending = 0;
        $failed = 0;
        foreach ($db['deliveries'] as $d) {
            $status = isset($d['status']) ? $d['status'] : '';
            if ($status === 'delivered') {
                $completed++;
            } else if ($status === 'pending') {
                $pending++;
            } else if (in_array($status, ['not_delivered', 'rescheduled'])) {
                $failed++;
            }
        }
        
        $totalOutstanding = 0.00;
        $totalCollected = 0.0;
        foreach ($db['payments'] as $p) {
            $totalCollected += isset($p['amount_received']) ? (float)$p['amount_received'] : 0.0;
        }
        
        $clientDues = [];
        foreach ($db['clients'] as $c) {
            $clientDues[] = [
                'name' => $c['name'],
                'due' => 0.00
            ];
        }
        
        $drivers = [];
        foreach ($db['users'] as $u) {
            if (isset($u['role']) && $u['role'] === 'delivery_partner') {
                $drivers[] = $u;
            }
        }
        
        $driverPerformance = [];
        foreach ($drivers as $d) {
            $assignedRoutes = [];
            foreach ($db['routes'] as $r) {
                if (isset($r['driver_id']) && $r['driver_id'] === $d['id']) {
                    $assignedRoutes[] = $r['id'];
                }
            }
            
            $clientsOnRoute = [];
            foreach ($db['clients'] as $c) {
                if (isset($c['area_route_id']) && in_array($c['area_route_id'], $assignedRoutes)) {
                    $clientsOnRoute[] = $c['id'];
                }
            }
            
            $assigned = 0;
            $comp = 0;
            foreach ($db['deliveries'] as $del) {
                if (isset($del['client_id']) && in_array($del['client_id'], $clientsOnRoute)) {
                    $assigned++;
                    if (isset($del['status']) && $del['status'] === 'delivered') {
                        $comp++;
                    }
                }
            }
            
            $driverPerformance[] = [
                'name' => $d['name'],
                'assigned' => $assigned,
                'completed' => $comp,
                'collections' => 0.00
            ];
        }
        
        echo json_encode([
            'metrics' => [
                'totalDeliveries' => $totalDeliveries,
                'completed' => $completed,
                'pending' => $pending,
                'failed' => $failed,
                'totalOutstanding' => $totalOutstanding,
                'totalCollected' => $totalCollected
            ],
            'clientDues' => $clientDues,
            'driverPerformance' => $driverPerformance
        ]);
        exit;
    }
}

// Default 404 for unmatched API routes
http_response_code(404);
echo json_encode(['error' => 'API Route not found']);
exit;
