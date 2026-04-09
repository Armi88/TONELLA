<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">

<!-- Favicon -->
<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png'); ?>" />
<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/logo pasti.png'); ?>" />
<link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/images/logo pasti.png'); ?>" />

<style>
/* Enhanced Premium Styling */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
  --dark-bg: #0f172a;
  --card-bg: rgba(30, 41, 59, 0.7);
  --card-border: rgba(255, 255, 255, 0.1);
}

body {
  background: var(--dark-bg);
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
}

/* Enhanced Modal styling */
#lowStockModal { 
    display:none; 
    position:fixed; 
    top:0; left:0; 
    width:100%; height:100%; 
    background:rgba(0,0,0,0.8); 
    justify-content:center; 
    align-items:center; 
    z-index:1000; 
    backdrop-filter: blur(8px);
    padding: 20px;
}

#lowStockModal .modal-content { 
    background: var(--card-bg);
    padding: 2rem;
    border-radius: 20px;
    max-width: 1000px;
    width: 95%;
    color: #fff;
    border: 1px solid var(--card-border);
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    backdrop-filter: blur(15px);
    max-height: 90vh;
    overflow-y: auto;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Enhanced Card hover effect */
.card-hover {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid transparent;
    backdrop-filter: blur(10px);
    overflow: hidden;
    position: relative;
}

.card-hover::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
}

.card-hover:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    border-color: rgba(255,255,255,0.1);
}

/* Enhanced Dropdown Animation */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-enter {
    animation: slideDown 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Enhanced Profile Button Pulse Effect */
@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.6);
    }
    50% {
        box-shadow: 0 0 0 8px rgba(99, 102, 241, 0);
    }
}

.profile-btn-active {
    animation: pulse 2s infinite;
}

/* Premium gradient backgrounds for cards */
.total-toner-card {
    background: linear-gradient(135deg, #0ea5e9, #3b82f6);
}

.low-stock-card {
    background: linear-gradient(135deg, #ef4444, #f97316);
}

.total-process-card {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

/* Enhanced chart container */
.chart-container {
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    overflow: hidden;
}

/* Glassmorphism effect for cards */
.glass-card {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
}

/* Enhanced table styling */
.premium-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    background: rgba(30, 41, 59, 0.5);
}

.premium-table th {
    background: rgba(15, 23, 42, 0.9);
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #e2e8f0;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.premium-table td {
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    color: #cbd5e1;
}

.premium-table tr:last-child td {
    border-bottom: none;
}

.premium-table tbody tr {
    transition: all 0.3s ease;
}

.premium-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.08);
    transform: translateX(5px);
}

.premium-table tbody tr:hover td {
    color: #fff;
}

/* Enhanced button styling */
.premium-btn {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border: none;
    border-radius: 12px;
    padding: 0.875rem 1.75rem;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.premium-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.7);
}

/* Low Stock Highlight */
.low-stock-bar {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    border-color: #ef4444 !important;
}

/* Status Badge Styles */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.875rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-critical {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.5);
}

.status-low {
    background: rgba(251, 146, 60, 0.2);
    color: #fdba74;
    border: 1px solid rgba(251, 146, 60, 0.5);
}

.status-badge svg {
    width: 14px;
    height: 14px;
}

/* Icon styles in table */
.table-icon {
    width: 16px;
    height: 16px;
    margin-right: 0.5rem;
    display: inline-block;
    vertical-align: middle;
}

/* Stock badge styles */
.stock-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
}

.stock-badge-critical {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.3);
}

.stock-badge-normal {
    background: rgba(251, 191, 36, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(251, 191, 36, 0.3);
}

/* Printer type badge */
.printer-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    background: rgba(59, 130, 246, 0.15);
    padding: 0.375rem 0.75rem;
    border-radius: 8px;
    font-size: 0.8125rem;
    color: #93c5fd;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

/* Empty state styling */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
}

.empty-state-icon {
    width: 4rem;
    height: 4rem;
    margin: 0 auto 1rem;
    opacity: 0.5;
}

/* NEW: Scrollable chart container */
.scrollable-chart-container {
    position: relative;
    overflow-x: auto;
    overflow-y: hidden;
    padding-bottom: 10px;
}

.scrollable-chart-container::-webkit-scrollbar {
    height: 6px;
}

.scrollable-chart-container::-webkit-scrollbar-track {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 3px;
}

.scrollable-chart-container::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.5);
    border-radius: 3px;
}

.scrollable-chart-container::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.7);
}

.chart-wrapper {
    min-width: 600px; /* Minimum width for chart */
    position: relative;
    height: 320px;
}

/* Chart navigation controls */
.chart-navigation {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.chart-nav-btn {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #cbd5e1;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.chart-nav-btn:hover {
    background: rgba(99, 102, 241, 0.2);
    color: white;
    border-color: rgba(99, 102, 241, 0.5);
}

.chart-nav-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.chart-nav-btn:disabled:hover {
    background: rgba(30, 41, 59, 0.7);
    color: #cbd5e1;
    border-color: rgba(255, 255, 255, 0.1);
}

.chart-position-indicator {
    font-size: 0.875rem;
    color: #94a3b8;
    min-width: 120px;
    text-align: center;
}

/* Responsive table */
@media (max-width: 768px) {
    #lowStockModal .modal-content {
        padding: 1.5rem;
        width: 98%;
        max-height: 95vh;
    }
    
    .premium-table {
        font-size: 0.875rem;
    }
    
    .premium-table th,
    .premium-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .chart-wrapper {
        min-width: 500px;
    }
}
</style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex flex-col">

<div class="flex flex-1">
    <?php $this->load->view('partials/menu'); ?>
    <div class="flex-1 p-6 flex flex-col">

        <!-- Enhanced Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 space-y-4 sm:space-y-0">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-500 to-purple-500 bg-clip-text text-transparent">Dashboard Overview</h1>
                <p class="text-sm text-gray-400 mt-2">Welcome back! Here's what's happening today</p>
            </div>
            
            <!-- Clock and Profile -->
            <div class="flex items-center space-x-4">
                <!-- Enhanced Clock -->
                <div class="text-right glass-card px-4 py-2">
                    <p class="text-sm font-medium text-gray-200"><?= date('l, d F Y') ?></p>
                    <p id="currentTime" class="text-xs text-blue-400 font-mono"><?= date('H:i:s') ?></p>
                </div>
                
                <!-- Enhanced Profile Dropdown -->
                <div class="relative">
                    <button id="profileBtn" 
                            class="flex items-center space-x-3 glass-card hover:bg-gray-700 px-4 py-2 rounded-xl transition-all duration-300 border border-gray-700 hover:border-blue-500 group focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        <!-- Enhanced Avatar Circle -->
                        <?php 
                            $avatar = $this->session->userdata('avatar');
                            if(!empty($avatar) && file_exists('./assets/images/profile/' . $avatar)): 
                        ?>
                            <img src="<?= base_url('assets/images/profile/' . $avatar) ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover shadow-lg group-hover:scale-110 transition-transform duration-300 border-2 border-transparent group-hover:border-blue-500">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center font-bold text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <?= strtoupper(substr($this->session->userdata('username') ?? 'A', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <!-- Username (hidden on mobile) -->
                        <span class="hidden sm:block font-medium text-white"><?= htmlspecialchars($this->session->userdata('username') ?? 'Admin') ?></span>
                        <!-- Dropdown Icon -->
                        <i data-feather="chevron-down" class="w-4 h-4 text-gray-400 group-hover:text-white transition-all duration-300" id="dropdownIcon"></i>
                    </button>
                    
                    <!-- Enhanced Dropdown Menu -->
                    <div id="profileDropdown" 
                         class="absolute right-0 mt-3 w-64 glass-card rounded-xl shadow-2xl hidden z-50 border border-gray-700 overflow-hidden backdrop-blur-lg">
                        <!-- Enhanced User Info Header -->
                        <div class="px-4 py-4 bg-gradient-to-r from-blue-500 to-purple-500">
                            <div class="flex items-center space-x-3">
                                <?php if(!empty($avatar) && file_exists('./assets/images/profile/' . $avatar)): ?>
                                    <img src="<?= base_url('assets/images/profile/' . $avatar) ?>" alt="Avatar" class="w-14 h-14 rounded-full object-cover shadow-lg border-2 border-white border-opacity-50 bg-white">
                                <?php else: ?>
                                    <div class="w-14 h-14 rounded-full bg-white bg-opacity-20 flex items-center justify-center font-bold text-white text-xl shadow-lg backdrop-blur-sm border border-white border-opacity-20">
                                        <?= strtoupper(substr($this->session->userdata('username') ?? 'A', 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-1">
                                    <p class="font-semibold text-white truncate"><?= htmlspecialchars($this->session->userdata('username') ?? 'Admin') ?></p>
                                    <p class="text-xs text-blue-100 capitalize"><?= htmlspecialchars($this->session->userdata('role') ?? 'User') ?></p>
                                    <div class="mt-1 flex items-center space-x-1">
                                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                        <span class="text-xs text-green-200">Online</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Enhanced Menu Items -->
                        <div class="py-2">
                            <a href="<?= site_url('profile'); ?>" 
                               class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-700 text-gray-300 hover:text-white transition-all duration-200 group">
                                <div class="w-9 h-9 rounded-full bg-gray-700 group-hover:bg-blue-600 flex items-center justify-center transition-all duration-200 group-hover:scale-110">
                                    <i data-feather="user" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium">My Profile</p>
                                    <p class="text-xs text-gray-500">View and edit profile</p>
                                </div>
                                <i data-feather="chevron-right" class="w-4 h-4 text-gray-500 group-hover:text-white"></i>
                            </a>
                            
                            <div class="border-t border-gray-700 my-2"></div>
                            
                            <a href="<?= site_url('auth/logout'); ?>" 
                               class="flex items-center space-x-3 px-4 py-3 hover:bg-red-900 hover:bg-opacity-30 text-gray-300 hover:text-red-400 transition-all duration-200 group">
                                <div class="w-9 h-9 rounded-full bg-gray-700 group-hover:bg-red-600 flex items-center justify-center transition-all duration-200 group-hover:scale-110">
                                    <i data-feather="log-out" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium">Logout</p>
                                    <p class="text-xs text-gray-500 group-hover:text-red-300">Sign out of account</p>
                                </div>
                                <i data-feather="chevron-right" class="w-4 h-4 text-gray-500 group-hover:text-red-400"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Total Toner -->
            <div class="card-hover total-toner-card rounded-2xl shadow-xl p-6 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white bg-opacity-10 rounded-full -mr-12 -mt-12"></div>
                <div class="relative z-10">
                    <h2 class="text-sm opacity-90 mb-2 font-medium">Total Toner</h2>
                    <p class="text-3xl font-bold"><?= $total_inks ?? 0 ?></p>
                </div>
                <div class="self-end p-3 bg-white bg-opacity-20 rounded-full mt-4 relative z-10">
                    <i data-feather="droplet" class="w-8 h-8"></i>
                </div>
                <div class="flex items-center text-sm opacity-90 mt-2 relative z-10">
                    <i data-feather="trending-up" class="w-4 h-4 mr-1"></i>
                    <span>All Items</span>
                </div>
            </div>

            <!-- Low Stock Ink -->
            <div id="lowStockCard" class="card-hover low-stock-card rounded-2xl shadow-xl p-6 flex flex-col justify-between cursor-pointer hover:opacity-90 transition-all relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white bg-opacity-10 rounded-full -mr-12 -mt-12"></div>
                <div class="relative z-10">
                    <h2 class="text-sm opacity-90 mb-2 font-medium">Low Stock Alert</h2>
                    <p class="text-3xl font-bold"><?= $low_stock_count ?? 0 ?></p>
                </div>
                <div class="self-end p-3 bg-white bg-opacity-20 rounded-full mt-4 relative z-10">
                    <i data-feather="alert-circle" class="w-8 h-8"></i>
                </div>
                <div class="flex items-center text-sm opacity-90 mt-2 relative z-10">
                    <i data-feather="info" class="w-4 h-4 mr-1"></i>
                    <span>Click for details</span>
                </div>
            </div>

            <!-- Total Process -->
            <div class="card-hover total-process-card rounded-2xl shadow-xl p-6 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white bg-opacity-10 rounded-full -mr-12 -mt-12"></div>
                <div class="relative z-10">
                    <h2 class="text-sm opacity-90 mb-2 font-medium">Total Process</h2>
                    <p class="text-3xl font-bold"><?= $total_processes ?? 0 ?></p>
                </div>
                <div class="self-end p-3 bg-white bg-opacity-20 rounded-full mt-4 relative z-10">
                    <i data-feather="repeat" class="w-8 h-8"></i>
                </div>
                <div class="flex items-center text-sm opacity-90 mt-2 relative z-10">
                    <i data-feather="list" class="w-4 h-4 mr-1"></i>
                    <span>All Processes</span>
                </div>
            </div>
        </div> 

        <!-- Enhanced Chart: Stock vs Minimum Stock -->
        <div class="chart-container p-6 mb-8">
            <h2 class="text-xl font-semibold mb-6 flex items-center">
                <i data-feather="bar-chart-2" class="w-5 h-5 mr-3 text-blue-400"></i>
                Stock Toner Analysis
            </h2>
            
            <!-- Scrollable Chart Container -->
            <div class="scrollable-chart-container">
                <div class="chart-wrapper">
                    <canvas id="chartStock"></canvas>
                </div>
            </div>
            
            <!-- Chart Navigation Controls -->
            <div class="chart-navigation">
                <button id="chartPrevBtn" class="chart-nav-btn">
                    <i data-feather="chevron-left" class="w-4 h-4"></i>
                    Previous
                </button>
                
                <div id="chartPosition" class="chart-position-indicator">
                    Items <span id="currentRange">1-10</span> of <span id="totalItems"><?= isset($stockLabelsCount) ? $stockLabelsCount : 0 ?></span>
                </div>
                
                <button id="chartNextBtn" class="chart-nav-btn">
                    Next
                    <i data-feather="chevron-right" class="w-4 h-4"></i>
                </button>
            </div>
            
            <!-- Enhanced Legend -->
            <div class="flex flex-wrap gap-4 text-sm mt-6 justify-center">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    <span class="text-gray-300">Current Stock</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-gray-300">Minimum Stock</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                    <span class="text-gray-300">Low Stock</span>
                </div>
            </div>
        </div>

        <!-- ============= ENHANCED LOW STOCK MODAL WITH PRINTER TYPE ============= -->
        <div id="lowStockModal" class="flex">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
                    <div>
                        <h2 class="text-2xl font-bold flex items-center gap-3 text-red-400">
                        <i data-feather="alert-triangle" class="w-7 h-7"></i>
                        Low Stock Toner Alert
                    </h2>
                        <p class="text-sm text-gray-400 mt-1">Items requiring immediate attention</p>
                    </div>
                    <button id="closeLowStockModal" class="text-gray-400 hover:text-white transition-colors p-2 hover:bg-gray-700 rounded-lg">
                        <i data-feather="x" class="w-6 h-6"></i>
                    </button>
                </div>
                
                <!-- Table Container -->
                <div class="overflow-x-auto rounded-xl border border-gray-700">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th class="text-left">No</th>
                                <th class="text-left">Toner Name</th>
                                <th class="text-left">Printer Type</th>
                                <th class="text-left">Current Stock</th>
                                <th class="text-left">Min Stock</th>
                                <th class="text-left">Difference</th>
                                <th class="text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($low_stock_inks)): ?>
                                <?php $no = 1; foreach($low_stock_inks as $ink): ?>
                                    <?php 
                                    $difference = $ink->stock - $ink->min_stock;
                                    $percentage = ($ink->stock / $ink->min_stock) * 100;
                                    $isCritical = $percentage < 50;
                                    ?>
                                    <tr>
                                        <!-- No -->
                                        <td class="font-semibold text-gray-300"><?= $no++ ?></td>
                                        
                                        <!-- Toner Name -->
                                        <td class="font-medium">
                                            <div class="flex items-center gap-2">
                                                <i data-feather="droplet" class="table-icon text-red-400"></i>
                                                <span class="text-gray-100"><?= htmlspecialchars($ink->name, ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        </td>
                                        
                                        <!-- Printer Type -->
                                        <td>
                                            <div class="printer-type-badge">
                                                <i data-feather="printer" class="table-icon"></i>
                                                <span><?= htmlspecialchars($ink->printer_type ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        </td>
                                        
                                        <!-- Current Stock -->
                                        <td>
                                            <span class="stock-badge stock-badge-critical">
                                                <i data-feather="package" class="w-3 h-3"></i>
                                                <?= $ink->stock ?> units
                                            </span>
                                        </td>
                                        
                                        <!-- Min Stock -->
                                        <td>
                                            <span class="stock-badge stock-badge-normal">
                                                <i data-feather="shield" class="w-3 h-3"></i>
                                                <?= $ink->min_stock ?> units
                                            </span>
                                        </td>
                                        
                                        <!-- Difference -->
                                        <td>
                                            <span class="text-red-400 font-semibold">
                                                <?= $difference ?> units
                                            </span>
                                            <span class="text-xs text-gray-500 block mt-1">
                                                (<?= number_format($percentage, 1) ?>%)
                                            </span>
                                        </td>
                                        
                                        <!-- Status -->
                                        <td>
                                            <span class="status-badge <?= $isCritical ? 'status-critical' : 'status-low' ?>">
                                                <i data-feather="<?= $isCritical ? 'x-circle' : 'alert-triangle' ?>" class="w-3 h-3"></i>
                                                <?= $isCritical ? 'Critical' : 'Low Stock' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <i data-feather="check-circle" class="empty-state-icon text-green-400"></i>
                                        <p class="text-lg font-medium text-gray-300">All Toners Well Stocked</p>
                                        <p class="text-sm text-gray-500 mt-2">No items require immediate attention</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Modal Footer -->
                <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-700">
                    <div class="text-sm text-gray-400">
                        <i data-feather="info" class="w-4 h-4 inline mr-1"></i>
                        Total low stock items: <span class="text-white font-semibold"><?= isset($low_stock_inks) && is_array($low_stock_inks) ? count($low_stock_inks) : 0 ?></span>
                    </div>
                    <button id="closeLowStockModalBtn" class="premium-btn bg-gradient-to-r from-red-500 to-orange-500">
                        <i data-feather="x" class="w-4 h-4"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>

        <?php $this->load->view('partials/footer'); ?>
    </div>
</div>

<script src="https://unpkg.com/feather-icons"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initialize Feather Icons
    feather.replace();

    // ===== PROFILE DROPDOWN FUNCTIONALITY =====
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');
    const dropdownIcon = document.getElementById('dropdownIcon');
    
    if(profileBtn && profileDropdown) {
        // Toggle dropdown on button click
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Toggle dropdown
            const isHidden = profileDropdown.classList.contains('hidden');
            
            if(isHidden) {
                // Show dropdown
                profileDropdown.classList.remove('hidden');
                profileDropdown.classList.add('dropdown-enter');
                
                // Rotate icon
                if(dropdownIcon) {
                    dropdownIcon.style.transform = 'rotate(180deg)';
                }
                
                // Add active state to button
                profileBtn.classList.add('profile-btn-active');
            } else {
                // Hide dropdown
                profileDropdown.classList.add('hidden');
                
                // Reset icon rotation
                if(dropdownIcon) {
                    dropdownIcon.style.transform = 'rotate(0deg)';
                }
                
                // Remove active state from button
                profileBtn.classList.remove('profile-btn-active');
            }
            
            // Re-initialize feather icons
            feather.replace();
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
                
                // Reset icon rotation
                if(dropdownIcon) {
                    dropdownIcon.style.transform = 'rotate(0deg)';
                }
                
                // Remove active state from button
                profileBtn.classList.remove('profile-btn-active');
            }
        });
        
        // Prevent dropdown from closing when clicking inside it
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        // Close dropdown on ESC key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape' && !profileDropdown.classList.contains('hidden')) {
                profileDropdown.classList.add('hidden');
                
                // Reset icon rotation
                if(dropdownIcon) {
                    dropdownIcon.style.transform = 'rotate(0deg)';
                }
                
                // Remove active state from button
                profileBtn.classList.remove('profile-btn-active');
            }
        });
    }

    // ===== UPDATE TIME EVERY SECOND =====
    function updateTime() {
        const timeEl = document.getElementById('currentTime');
        if(timeEl) {
            const now = new Date();
            timeEl.textContent = now.toLocaleTimeString('en-US', { 
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
    }
    
    // Update time immediately and then every second
    updateTime();
    setInterval(updateTime, 1000);

    // ===== LOW STOCK MODAL =====
    const lowStockCard = document.getElementById('lowStockCard');
    const lowStockModal = document.getElementById('lowStockModal');
    const closeLowStockModal = document.getElementById('closeLowStockModal');
    const closeLowStockModalBtn = document.getElementById('closeLowStockModalBtn');
    
    if(lowStockCard && lowStockModal){
        lowStockCard.addEventListener('click', () => { 
            lowStockModal.style.display='flex'; 
            // Re-initialize feather icons in modal
            setTimeout(() => {
                feather.replace();
            }, 100);
        });
    }
    
    if(closeLowStockModal){
        closeLowStockModal.addEventListener('click', () => { 
            lowStockModal.style.display='none'; 
        });
    }
    
    if(closeLowStockModalBtn){
        closeLowStockModalBtn.addEventListener('click', () => { 
            lowStockModal.style.display='none'; 
        });
    }
    
    // Close modal when clicking outside
    if(lowStockModal) {
        lowStockModal.addEventListener('click', function(e) {
            if(e.target === this) {
                this.style.display = 'none';
            }
        });
    }
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape' && lowStockModal.style.display === 'flex') {
            lowStockModal.style.display = 'none';
        }
    });

    // ===== CHART: STOCK =====
    const ctxStock = document.getElementById('chartStock');
    if(ctxStock) {
        // PERBAIKAN: Pastikan data selalu berupa array, bahkan jika null dari PHP
        const stockLabels = <?= isset($stockLabels) ? $stockLabels : '[]' ?>;
        const stockData = <?= isset($stockData) ? $stockData : '[]' ?>;
        const minStockData = <?= isset($minStockData) ? $minStockData : '[]' ?>;
        const stockColors = <?= isset($stockColors) ? $stockColors : '[]' ?>;
        
        // PERBAIKAN: Validasi data sebelum digunakan
        const validStockLabels = Array.isArray(stockLabels) ? stockLabels : [];
        const validStockData = Array.isArray(stockData) ? stockData : [];
        const validMinStockData = Array.isArray(minStockData) ? minStockData : [];
        const validStockColors = Array.isArray(stockColors) ? stockColors : [];
        
        // PERBAIKAN: Pastikan elemen navigasi ada sebelum mengaksesnya
        const chartPositionElement = document.getElementById('chartPosition');
        const currentRangeElement = document.getElementById('currentRange');
        const totalItemsElement = document.getElementById('totalItems');
        const chartPrevBtn = document.getElementById('chartPrevBtn');
        const chartNextBtn = document.getElementById('chartNextBtn');

        // Chart configuration for scrollable view
        const itemsPerView = 10; // Number of items to show at once
        let currentStartIndex = 0;
        
        // Get visible data based on current position
        function getVisibleData() {
            const endIndex = Math.min(currentStartIndex + itemsPerView, validStockLabels.length);
            return {
                labels: validStockLabels.slice(currentStartIndex, endIndex),
                stockData: validStockData.slice(currentStartIndex, endIndex),
                minStockData: validMinStockData.slice(currentStartIndex, endIndex),
                colors: validStockColors.slice(currentStartIndex, endIndex)
            };
        }
        
        // Update navigation controls
        function updateNavigation() {
            // PERBAIKAN: Validasi elemen navigasi sebelum mengaksesnya
            if (!currentRangeElement || !totalItemsElement || !chartPrevBtn || !chartNextBtn) {
                console.warn('Navigation elements not found');
                return;
            }
            
            const totalItems = validStockLabels.length;
            const currentEndIndex = Math.min(currentStartIndex + itemsPerView, totalItems);
            
            // PERBAIKAN: Handle case ketika tidak ada data
            if (totalItems === 0) {
                currentRangeElement.textContent = '0-0';
                totalItemsElement.textContent = '0';
                chartPrevBtn.disabled = true;
                chartNextBtn.disabled = true;
                return;
            }
            
            // Update position indicator
            currentRangeElement.textContent = `${currentStartIndex + 1}-${currentEndIndex}`;
            totalItemsElement.textContent = totalItems;
            
            // Update button states
            chartPrevBtn.disabled = currentStartIndex === 0;
            chartNextBtn.disabled = currentEndIndex >= totalItems;
            
            // Re-initialize feather icons
            feather.replace();
        }
        
        // Navigation event handlers - dengan validasi elemen
        if (chartPrevBtn && chartNextBtn) {
            chartPrevBtn.addEventListener('click', function() {
                if (currentStartIndex > 0) {
                    currentStartIndex = Math.max(0, currentStartIndex - itemsPerView);
                    updateChart();
                }
            });
            
            chartNextBtn.addEventListener('click', function() {
                if (currentStartIndex + itemsPerView < validStockLabels.length) {
                    currentStartIndex += itemsPerView;
                    updateChart();
                }
            });
        }
        
        // Fungsi untuk menentukan warna berdasarkan status stock
        function getBarColors(stockData, minStockData) {
            return stockData.map((stock, index) => {
                const minStock = minStockData[index];
                // Jika stock <= minStock, beri warna merah (low stock)
                if (stock <= minStock) {
                    return 'rgba(239, 68, 68, 0.9)'; // Red for low stock
                }
                // Jika stock > minStock, gunakan warna dari array stockColors
                return stockColors[index] ? stockColors[index].replace('0.8', '0.9') : 'rgba(59, 130, 246, 0.9)';
            });
        }

        // Fungsi untuk menentukan border color
        function getBorderColors(stockData, minStockData) {
            return stockData.map((stock, index) => {
                const minStock = minStockData[index];
                // Jika stock <= minStock, beri border merah
                if (stock <= minStock) {
                    return 'rgba(239, 68, 68, 1)'; // Red border for low stock
                }
                // Jika stock > minStock, gunakan border dari array stockColors
                return stockColors[index] ? stockColors[index].replace('0.8', '1') : 'rgba(59, 130, 246, 1)';
            });
        }
        
        let chartInstance = null;
        
        // Function to update the chart
        function updateChart() {
            const visibleData = getVisibleData();
            
            const barColors = getBarColors(visibleData.stockData, visibleData.minStockData);
            const borderColors = getBorderColors(visibleData.stockData, visibleData.minStockData);
            
            // Destroy existing chart if it exists
            if (chartInstance) {
                chartInstance.destroy();
            }
            
            // Create new chart
            chartInstance = new Chart(ctxStock.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: visibleData.labels,
                    datasets: [
                        {
                            label: 'Current Stock',
                            data: visibleData.stockData,
                            backgroundColor: barColors,
                            borderColor: borderColors,
                            borderWidth: 2,
                            borderRadius: 8,
                            borderSkipped: false,
                        },
                        {
                            label: 'Minimum Stock',
                            data: visibleData.minStockData,
                            backgroundColor: 'rgba(245, 158, 11, 0.8)',
                            borderColor: 'rgba(245, 158, 11, 1)',
                            borderWidth: 2,
                            borderRadius: 8,
                            borderSkipped: false,
                            borderDash: [5, 5]
                        }
                    
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                color: '#e2e8f0',
                                font: { size: 12, weight: '500' },
                                padding: 15,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            titleColor: '#f1f5f9',
                            bodyColor: '#cbd5e1',
                            borderColor: '#334155',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) label += ': ';
                                    label += context.parsed.y + ' units';
                                    return label;
                                },
                                afterLabel: function(context) {
                                    if (context.datasetIndex === 0) {
                                        const stock = context.parsed.y;
                                        const minStock = visibleData.minStockData[context.dataIndex];
                                        const diff = stock - minStock;
                                        if (diff < 0) {
                                            return '⚠️ Need ' + Math.abs(diff) + ' more units';
                                        } else if (diff === 0) {
                                            return '⚠️ At minimum level';
                                        } else {
                                            return '✓ ' + diff + ' units above minimum';
                                        }
                                    }
                                    return '';
                                },
                                // Tambahkan warna background untuk low stock items
                                beforeBody: function(context) {
                                    if (context[0].datasetIndex === 0) {
                                        const stock = context[0].parsed.y;
                                        const minStock = visibleData.minStockData[context[0].dataIndex];
                                        if (stock <= minStock) {
                                            return ['🚨 LOW STOCK ALERT'];
                                        }
                                    }
                                    return [];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { 
                                color: 'rgba(71, 85, 105, 0.3)', 
                                display: true,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 11 },
                                maxRotation: 0,
                                minRotation: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { 
                                color: 'rgba(71, 85, 105, 0.3)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 11 },
                                stepSize: 5
                            },
                            title: {
                                display: true,
                                text: 'Stock Quantity',
                                color: '#94a3b8',
                                font: { size: 12, weight: '500' }
                            }
                        }
                    }
                }
            });
            
            // Update navigation controls
            updateNavigation();
        }
        
        // Initialize the chart
        updateChart();
    }

    console.log('✅ Premium Dashboard initialized successfully');
});
</script>
</body>
</html>