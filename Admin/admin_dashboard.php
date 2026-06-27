<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Debug: Get the current working directory
$current_dir = getcwd();

// Load users data - try multiple path options
$users = [];
$users_file_options = [
    __DIR__ . '/uploads/users.xml'
];



$users_file_found = '';
foreach ($users_file_options as $path) {
    if (file_exists($path)) {
        $users_file_found = $path;
        $xml = simplexml_load_file($path);
        if ($xml && isset($xml->user)) {
            foreach ($xml->user as $user) {
                $users[] = [
                    'user_id' => (string)$user->user_id,
                    'fullname' => (string)$user->fullname,
                    'email' => (string)$user->email,
                    'contact' => (string)$user->contact,
                    'address' => (string)$user->address,
                    'created_at' => (string)$user->created_at
                ];
            }
        }
        break;
    }
}

// Load orders data - try multiple path options
$orders = [];
$orders_file_options = [
    'uploads/orders.xml',
    './uploads/orders.xml',
    __DIR__ . '/uploads/orders.xml'
];

$orders_file_found = '';
foreach ($orders_file_options as $path) {
    if (file_exists($path)) {
        $orders_file_found = $path;
        $xml = simplexml_load_file($path);
        if ($xml && isset($xml->order)) {
            foreach ($xml->order as $order) {
                $details = [];
                if (isset($order->details)) {
                    foreach ($order->details->children() as $key => $value) {
                        $details[$key] = (string)$value;
                    }
                }
                
                $orders[] = [
                    'order_id' => (string)$order->order_id,
                    'user_id' => (string)$order->user_id,
                    'order_type' => (string)$order->order_type,
                    'file_path' => (string)$order->file_path,
                    'total_price' => isset($order->total_price) ? (string)$order->total_price : '0',
                    'status' => (string)$order->status,
                    'created_at' => (string)$order->created_at,
                    'details' => $details
                ];
            }
        }
        break;
    }
}

// Calculate statistics
$total_users = count($users);
$total_orders = count($orders);
$pending_orders = count(array_filter($orders, function($order) {
    return $order['status'] === 'Pending';
}));
$total_revenue = array_sum(array_column($orders, 'total_price'));

// Get active tab
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - iPrint</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>iPrint Admin</h2>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="?tab=overview" class="nav-item <?php echo $active_tab === 'overview' ? 'active' : ''; ?>">
                    <span class="icon">📊</span> Overview
                </a>
                <a href="?tab=orders" class="nav-item <?php echo $active_tab === 'orders' ? 'active' : ''; ?>">
                    <span class="icon">📦</span> Orders
                </a>
                <a href="?tab=users" class="nav-item <?php echo $active_tab === 'users' ? 'active' : ''; ?>">
                    <span class="icon">👥</span> Users
                </a>
            
            </nav>
            
            <div class="sidebar-footer">
                <a href="admin_logout.php" class="btn btn-logout">Logout</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>
                    <?php 
                    switch($active_tab) {
                        case 'orders': echo 'Orders Management'; break;
                        case 'users': echo 'Users Management'; break;
                        default: echo 'Dashboard Overview'; break;
                    }
                    ?>
                </h1>
                <div class="header-actions">
                    <span class="date"><?php echo date('F d, Y'); ?></span>
                </div>
            </header>
            
            <?php if ($active_tab === 'debug'): ?>
                <!-- Debug Tab -->
                <div class="content-section">
                    <h2>Debug Information</h2>
                    <div style="background: #f7fafc; padding: 20px; border-radius: 8px; font-family: monospace; font-size: 13px;">
                        <p><strong>Current Working Directory:</strong> <?php echo $current_dir; ?></p>
                        <p><strong>Script Directory (__DIR__):</strong> <?php echo __DIR__; ?></p>
                        <p><strong>Users File Found:</strong> <?php echo $users_file_found ? $users_file_found : 'NOT FOUND'; ?></p>
                        <p><strong>Orders File Found:</strong> <?php echo $orders_file_found ? $orders_file_found : 'NOT FOUND'; ?></p>
                        <p><strong>Users Loaded:</strong> <?php echo count($users); ?></p>
                        <p><strong>Orders Loaded:</strong> <?php echo count($orders); ?></p>
                        <hr style="margin: 15px 0;">
                        <p><strong>Checking File Paths:</strong></p>
                        <ul style="list-style: none; padding-left: 0;">
                            <li>✓ uploads/users.xml exists: <?php echo file_exists('uploads/users.xml') ? 'YES' : 'NO'; ?></li>
                            <li>✓ uploads/orders.xml exists: <?php echo file_exists('uploads/orders.xml') ? 'YES' : 'NO'; ?></li>
                            <li>✓ ./uploads/users.xml exists: <?php echo file_exists('./uploads/users.xml') ? 'YES' : 'NO'; ?></li>
                            <li>✓ ./uploads/orders.xml exists: <?php echo file_exists('./uploads/orders.xml') ? 'YES' : 'NO'; ?></li>
                        </ul>
                    </div>
                </div>
                
            <?php elseif ($active_tab === 'overview'): ?>
                <!-- Overview Tab -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3><?php echo $total_users; ?></h3>
                            <p>Total Users</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div class="stat-info">
                            <h3><?php echo $total_orders; ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-info">
                            <h3><?php echo $pending_orders; ?></h3>
                            <p>Pending Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <h3>₱<?php echo number_format($total_revenue, 2); ?></h3>
                            <p>Total Revenue</p>
                        </div>
                    </div>
                </div>
                
                <div class="content-section">
                    <h2>Recent Orders</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Type</th>
                                    <th>User ID</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $recent_orders = array_slice($orders, -10);
                                $recent_orders = array_reverse($recent_orders);
                                foreach ($recent_orders as $order): 
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                        <td><span class="badge badge-type"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['order_type']))); ?></span></td>
                                        <td><?php echo htmlspecialchars($order['user_id']); ?></td>
                                        <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($recent_orders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No orders found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php elseif ($active_tab === 'orders'): ?>
                <!-- Orders Tab -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>All Orders</h2>
                        <div class="filter-group">
                            <select id="statusFilter" class="filter-select">
                                <option value="">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <select id="typeFilter" class="filter-select">
                                <option value="">All Types</option>
                                <option value="document">Document</option>
                                <option value="tarpaulin">Tarpaulin</option>
                                <option value="stickers">Stickers</option>
                                <option value="business_cards">Business Cards</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table" id="ordersTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Type</th>
                                    <th>User ID</th>
                                    <th>Details</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_reverse($orders) as $order): ?>
                                    <tr data-status="<?php echo strtolower($order['status']); ?>" data-type="<?php echo strtolower($order['order_type']); ?>">
                                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                        <td><span class="badge badge-type"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['order_type']))); ?></span></td>
                                        <td><?php echo htmlspecialchars($order['user_id']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick='showOrderDetails(<?php echo json_encode($order); ?>)'>View</button>
                                        </td>
                                        <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="admin_update_order.php?order_id=<?php echo urlencode($order['order_id']); ?>&status=Completed" class="btn btn-sm btn-success" onclick="return confirm('Mark as completed?')">Complete</a>
                                                <a href="admin_update_order.php?order_id=<?php echo urlencode($order['order_id']); ?>&status=Cancelled" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this order?')">Cancel</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No orders found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php elseif ($active_tab === 'users'): ?>
                <!-- Users Tab -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>All Users</h2>
                        <div class="search-box">
                            <input type="text" id="userSearch" placeholder="Search users..." class="search-input">
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table" id="usersTable">
                            <thead>
                                <tr>
                                    <th>User ID</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_reverse($users) as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                                        <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['contact']); ?></td>
                                        <td><?php echo htmlspecialchars($user['address']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <!-- Order Details Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Order Details</h2>
            <div id="orderDetailsContent"></div>
        </div>
    </div>
    
    <script>
        // Filter orders by status and type
        document.getElementById('statusFilter')?.addEventListener('change', filterOrders);
        document.getElementById('typeFilter')?.addEventListener('change', filterOrders);
        
        function filterOrders() {
            const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
            const typeFilter = document.getElementById('typeFilter').value.toLowerCase();
            const rows = document.querySelectorAll('#ordersTable tbody tr');
            
            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                const type = row.getAttribute('data-type');
                
                const statusMatch = !statusFilter || status === statusFilter;
                const typeMatch = !typeFilter || type === typeFilter;
                
                row.style.display = (statusMatch && typeMatch) ? '' : 'none';
            });
        }
        
        // Search users
        document.getElementById('userSearch')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // Show order details modal
        function showOrderDetails(order) {
            let detailsHtml = `
                <div class="order-details">
                    <p><strong>Order ID:</strong> ${order.order_id}</p>
                    <p><strong>User ID:</strong> ${order.user_id}</p>
                    <p><strong>Type:</strong> ${order.order_type.replace(/_/g, ' ')}</p>
                    <p><strong>Total Price:</strong> ₱${parseFloat(order.total_price).toFixed(2)}</p>
                    <p><strong>Status:</strong> <span class="badge badge-${order.status.toLowerCase()}">${order.status}</span></p>
                    <p><strong>Created:</strong> ${order.created_at}</p>
                    <p><strong>File:</strong> ${order.file_path || 'N/A'}</p>
                    <h3>Order Specifications:</h3>
                    <ul>
            `;
            
            for (const [key, value] of Object.entries(order.details)) {
                detailsHtml += `<li><strong>${key.replace(/_/g, ' ').toUpperCase()}:</strong> ${value}</li>`;
            }
            
            detailsHtml += `</ul></div>`;
            
            document.getElementById('orderDetailsContent').innerHTML = detailsHtml;
            document.getElementById('orderModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>