<?php
// ==================== SIDEBAR CONFIG ==================== //
$current_controller = $this->uri->segment(1);
$current_method = $this->uri->segment(2) ?? 'index';
$user_role = $this->session->userdata('role') ?? 'user';
$username = $this->session->userdata('username') ?? 'User';

// Determine role berdasarkan username suffix (fallback jika role tidak tersedia)
$is_admin = $user_role === 'admin' || substr($username, -4) === '.cgk';
$is_superadmin = $user_role === 'super_admin' || substr($username, -3) === '.IT';

// Highlight active menu dengan efek yang lebih menarik
function is_active($controller, $method = null, $current_controller = null, $current_method = null) {
    if ($method !== null) {
        return ($current_controller == $controller && $current_method == $method)
            ? 'bg-gradient-to-r from-blue-500/20 to-purple-500/20 text-white border-l-4 border-blue-400 shadow-lg shadow-blue-500/25'
            : '';
    } else {
        return ($current_controller == $controller && $current_method == 'index')
            ? 'bg-gradient-to-r from-blue-500/20 to-purple-500/20 text-white border-l-4 border-blue-400 shadow-lg shadow-blue-500/25'
            : '';
    }
}

// Logo & branding
$logo_path = base_url('assets/images/logo pasti.png');
$company_name = "Tonella";
?>

<!-- Load Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Dancing+Script:wght@400..700&family=Pacifico&display=swap" rel="stylesheet">

<style>
/* Premium Sidebar Styles */
.sidebar-premium {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    border-right: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    scrollbar-width: thin;
    scrollbar-color: #4B5563 transparent;
}

.sidebar-premium::-webkit-scrollbar {
    width: 4px;
}

/* Smooth scroll */
.sidebar-premium {
    scroll-behavior: smooth;
}

/* Glass morphism effect */
.glass-effect {
    background: rgba(15, 23, 42, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.1);
}

/* Floating animation */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.float-animation {
    animation: float 6s ease-in-out infinite;
}

/* Hover glow effect */
.hover-glow:hover {
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
}

/* Smooth transitions */
.smooth-transition {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* STYLE DARI MENU2.PHP - Brand Title untuk Tonella */
.brand-title {
    font-family: 'Bricolage Grotesque', cursive;
    font-weight: 700;
    font-size: 2rem;
    letter-spacing: 0.02em;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 10px rgba(59, 130, 246, 0.3);
    line-height: 1.2;
}

/* Shine effect */
.shine-effect {
    position: relative;
    overflow: hidden;
}

.shine-effect::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s;
}

.shine-effect:hover::before {
    left: 100%;
}

/* Custom icon colors */
.icon-orange { color: #f97316; }
.icon-amber { color: #f59e0b; }
.icon-yellow { color: #eab308; }
.icon-lime { color: #84cc16; }
.icon-emerald { color: #10b981; }
.icon-cyan { color: #06b6d4; }
.icon-blue { color: #3b82f6; }
.icon-indigo { color: #6366f1; }
.icon-purple { color: #8b5cf6; }
.icon-pink { color: #ec4899; }
.icon-rose { color: #f43f5e; }
.icon-violet { color: #a78bfa; }
.icon-fuchsia { color: #d946ef; }

/* User info styles */
.user-avatar {
    background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
}

.role-badge {
    background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
}

/* Enhanced menu item styles */
.menu-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #d1d5db;
}

.menu-item:hover {
    background-color: rgba(255, 255, 255, 0.05);
    color: white;
}

.menu-item.active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
    color: white;
    border-left: 4px solid #3b82f6;
}

/* ==================== DROPDOWN STYLING ==================== */

/* Container dropdown utama */
.menu-item-dropdown {
    position: relative;
    margin: 0.25rem 0;
}

/* Trigger dropdown */
.dropdown-trigger {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #d1d5db;
    cursor: pointer;
    position: relative;
}

.dropdown-trigger:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    color: white;
}

.dropdown-trigger.active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
    color: white;
    border-left: 3px solid #3b82f6;
}

/* Icon dropdown */
.dropdown-icon {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-left: auto;
}

.dropdown-icon.rotated {
    transform: rotate(180deg);
}

/* Submenu styling */
.submenu {
    list-style: none;
    padding-left: 1.5rem;
    margin: 0.5rem 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    max-height: 0;
    opacity: 0;
}

.submenu.expanded {
    max-height: 200px;
    opacity: 1;
}

.submenu-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.625rem 1rem;
    color: #9ca3af;
    text-decoration: none;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    position: relative;
    margin: 0.125rem 0;
}

.submenu-item:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
    color: #3b82f6;
    transform: translateX(5px);
}

.submenu-item.active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.25) 0%, rgba(139, 92, 246, 0.25) 100%);
    color: #3b82f6;
    border-left: 2px solid #3b82f6;
}

.submenu-item i {
    width: 16px;
    height: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Badge styling untuk pending count */
.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.25rem;
    height: 1.25rem;
    padding: 0 0.375rem;
    font-size: 0.7rem;
    font-weight: 700;
    border-radius: 9999px;
    margin-left: auto;
    animation: pulse 2s infinite;
}

.badge-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.badge-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Gradient border effect */
.submenu-item::before {
    content: '';
    position: absolute;
    left: -0.5rem;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 0;
    background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
    border-radius: 2px;
    transition: height 0.3s ease;
}

.submenu-item:hover::before,
.submenu-item.active::before {
    height: 60%;
}

/* Enhanced visual feedback */
.dropdown-trigger {
    position: relative;
    overflow: hidden;
}

.dropdown-trigger::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.6s;
}

.dropdown-trigger:hover::after {
    left: 100%;
}

/* Specific styling untuk Super Admin dropdown */
#monthlyDropdown .submenu-item,
#dailyDropdown .submenu-item {
    background: rgba(139, 92, 246, 0.05);
    border-left: 1px solid rgba(139, 92, 246, 0.2);
}

#monthlyDropdown .submenu-item:hover,
#dailyDropdown .submenu-item:hover {
    background: rgba(139, 92, 246, 0.1);
    border-left-color: rgba(139, 92, 246, 0.5);
}

/* Specific styling untuk Admin dropdown */
#adminMonthlyDropdown .submenu-item {
    background: rgba(59, 130, 246, 0.05);
    border-left: 1px solid rgba(59, 130, 246, 0.2);
}

#adminMonthlyDropdown .submenu-item:hover {
    background: rgba(59, 130, 246, 0.1);
    border-left-color: rgba(59, 130, 246, 0.5);
}

/* Special icon styling untuk Verification History */
.icon-history {
    background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Special effect untuk verification items */
.verification-item {
    position: relative;
    overflow: hidden;
}

.verification-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 3px;
    height: 100%;
    background: linear-gradient(to bottom, #8b5cf6, #d946ef);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.verification-item:hover::before,
.verification-item.active::before {
    transform: scaleY(1);
}

/* Animation untuk verification badge */
@keyframes badge-pulse {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
    }
    50% { 
        transform: scale(1.1);
        box-shadow: 0 0 0 5px rgba(245, 158, 11, 0);
    }
}

.badge-pulse {
    animation: badge-pulse 2s infinite;
}
</style>

<!-- Sidebar -->
<div class="w-72 sidebar-premium flex flex-col text-gray-200 font-['Inter'] z-50 smooth-transition">

    <!-- Enhanced Brand Header -->
    <div class="relative p-6 flex items-center gap-4 border-b border-gray-700/50 flex-shrink-0 glass-effect">
        <!-- Logo dengan style premium -->
        <div class="w-12 h-12 rounded-xl overflow-hidden flex items-center justify-center shadow-lg ring-2 ring-blue-500/30 float-animation">
            <img src="<?= $logo_path ?>" class="w-full h-full object-cover rounded-xl">
        </div>
        
        <!-- Text tonella dengan brand-title -->
        <div class="flex-1">
            <h2 class="brand-title"><?= $company_name ?></h2>
        </div>
    </div>

    <!-- User Info Section -->
    <div class="p-6 border-b border-gray-700/50 flex-shrink-0 glass-effect">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 user-avatar rounded-full flex items-center justify-center shadow-lg">
                <span class="text-lg font-bold text-white">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">
                    <?= htmlspecialchars($username) ?>
                </p>
                <p class="text-xs text-gray-400 capitalize mt-1">
                    <?php 
                        if($is_superadmin) {
                            echo '<span class="role-badge px-2 py-1 rounded-full text-xs text-white">Super Admin</span>';
                        } elseif($is_admin) {
                            echo '<span class="bg-blue-500 px-2 py-1 rounded-full text-xs text-white">Administrator</span>';
                        } else {
                            echo '<span class="bg-gray-600 px-2 py-1 rounded-full text-xs text-white">User</span>';
                        }
                    ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Enhanced Navigation Menu -->
    <nav class="flex-1 p-5 space-y-2 overflow-y-auto">
        <!-- Main Menu Section - Available for all roles -->
        <div class="mb-6">
            <p class="px-3 py-2 text-gray-400 text-xs uppercase tracking-widest font-semibold flex items-center">
                <span class="w-1 h-4 bg-gradient-to-b from-blue-500 to-purple-500 rounded mr-2"></span>
                MAIN MENU
            </p>
            
            <div class="space-y-1 mt-2">
                <!-- Dashboard -->
                <a href="<?= base_url('dashboard') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect <?= is_active('dashboard', null, $current_controller, $current_method) ?>">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-600/10 flex items-center justify-center group-hover:from-blue-500/20 group-hover:to-blue-600/20 smooth-transition">
                        <i data-feather="home" class="w-5 h-5 text-blue-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Dashboard</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-blue-400"></i>
                    </div>
                </a>

                <!-- Stok Toner - TERSEDIA UNTUK SEMUA ROLE (User, Admin, Super Admin) -->
                <a href="<?= base_url('ink') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect <?= is_active('ink', null, $current_controller, $current_method) ?>">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/10 to-emerald-600/10 flex items-center justify-center group-hover:from-green-500/20 group-hover:to-emerald-600/20 smooth-transition">
                        <i data-feather="droplet" class="w-5 h-5 text-green-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Stok Toner</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-green-400"></i>
                    </div>
                </a>

                <!-- Toner Process -->
                <a href="<?= base_url('process') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect <?= is_active('process', 'index', $current_controller, $current_method) ?>">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/10 to-pink-600/10 flex items-center justify-center group-hover:from-purple-500/20 group-hover:to-pink-600/20 smooth-transition">
                        <i data-feather="repeat" class="w-5 h-5 text-purple-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Toner Process</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-purple-400"></i>
                    </div>
                </a>

                <!-- Rental -->
                <a href="<?= base_url('rental') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect <?= is_active('rental', null, $current_controller, $current_method) ?>">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500/10 to-rose-600/10 flex items-center justify-center group-hover:from-pink-500/20 group-hover:to-rose-600/20 smooth-transition">
                        <i data-feather="truck" class="w-5 h-5 text-pink-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Rental</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-pink-400"></i>
                    </div>
                </a>
            </div>
        </div>

        <!-- Master Data Section - Hanya untuk Admin & Super Admin -->
        <?php if($is_admin || $is_superadmin): ?>
        <div class="mb-6">
            <p class="px-3 py-2 text-gray-400 text-xs uppercase tracking-widest font-semibold flex items-center">
                <span class="w-1 h-4 bg-gradient-to-b from-yellow-500 to-red-500 rounded mr-2"></span>
                MASTER DATA
            </p>
            
            <div class="space-y-1 mt-2 ml-2">
                <?php 
                $master_items = [
                    ['url' => 'master/personnel', 'icon' => 'users', 'color' => 'orange', 'text' => 'Personnel', 'icon_color' => 'icon-orange'],
                    ['url' => 'master/signer', 'icon' => 'pen-tool', 'color' => 'amber', 'text' => 'Signer', 'icon_color' => 'icon-amber'],
                    ['url' => 'master/vehicle', 'icon' => 'truck', 'color' => 'lime', 'text' => 'Vehicle', 'icon_color' => 'icon-lime'],
                    ['url' => 'master/printer', 'icon' => 'printer', 'color' => 'cyan', 'text' => 'Printer', 'icon_color' => 'icon-cyan'],
                    ['url' => 'master/toner', 'icon' => 'droplet', 'color' => 'blue', 'text' => 'Toner', 'icon_color' => 'icon-blue']
                ];

                // Tambahkan User Management hanya untuk Super Admin
                if($is_superadmin) {
                    $master_items[] = ['url' => 'master/user_management', 'icon' => 'user-check', 'color' => 'purple', 'text' => 'User Management', 'icon_color' => 'icon-purple'];
                }

                foreach($master_items as $item): 
                    // Handle URL untuk user_management (tidak ada prefix master/)
                    if($item['url'] === 'master/user_management') {
                        $is_active_item = is_active('user_management', null, $current_controller, $current_method);
                    } else {
                        $is_active_item = is_active(explode('/', $item['url'])[0], explode('/', $item['url'])[1], $current_controller, $current_method);
                    }
                ?>
                <a href="<?= base_url($item['url']) ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 smooth-transition group <?= $is_active_item ?>">
                    <div class="w-8 h-8 rounded-lg bg-<?= $item['color'] ?>-500/10 flex items-center justify-center group-hover:bg-<?= $item['color'] ?>-500/20 smooth-transition">
                        <i data-feather="<?= $item['icon'] ?>" class="w-4 h-4 <?= $item['icon_color'] ?> group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-300 group-hover:text-white smooth-transition"><?= $item['text'] ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Reports Section - Hanya untuk Admin & Super Admin -->
        <?php if($is_admin || $is_superadmin): ?>
        <div class="mb-6">
            <p class="px-3 py-2 text-gray-400 text-xs uppercase tracking-widest font-semibold flex items-center">
                <span class="w-1 h-4 bg-gradient-to-b from-red-500 to-pink-500 rounded mr-2"></span>
                REPORTS
            </p>
            
            <div class="space-y-1 mt-2 ml-2">
                <?php 
                $report_items = [
                    ['url' => 'setreport', 'icon' => 'file-text', 'color' => 'emerald', 'text' => 'Daily Report', 'icon_color' => 'icon-emerald'],
                    ['url' => 'tonerstatus', 'icon' => 'bar-chart-2', 'color' => 'blue', 'text' => 'Toner Status', 'icon_color' => 'icon-blue']
                ];
                
                // ============ ADMIN: Monthly Report (DROPDOWN) ============
                if($is_admin && !$is_superadmin): 
                ?>
                <div class="menu-item-dropdown">
                    <a href="#" class="dropdown-trigger" onclick="toggleDropdown('adminMonthlyDropdown'); return false;">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                            <i data-feather="calendar" class="w-4 h-4 icon-indigo"></i>
                        </div>
                        <span class="text-sm font-medium flex-1">Monthly Report</span>
                        <i data-feather="chevron-down" class="w-4 h-4 dropdown-icon" id="adminMonthlyDropdownIcon"></i>
                    </a>

                    <ul class="submenu" id="adminMonthlyDropdown">
                        <li>
                            <a href="<?= base_url('monthly'); ?>" class="submenu-item <?= ($current_controller == 'monthly' && $current_method == 'index') ? 'active' : '' ?>">
                                <div class="w-6 h-6 rounded-md bg-blue-500/10 flex items-center justify-center">
                                    <i data-feather="file-text" class="w-3 h-3 icon-blue"></i>
                                </div>
                                <span>Monthly Reports</span>
                            </a>
                        </li>
                        <li>
                            <!-- PERUBAHAN: Verification History menjadi Verification History (combined) -->
                            <a href="<?= base_url('verification/history'); ?>" class="submenu-item verification-item <?= ($current_controller == 'verification' && $current_method == 'history') ? 'active' : '' ?>">
                                <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 flex items-center justify-center">
                                    <i data-feather="archive" class="w-3 h-3 icon-history"></i>
                                </div>
                                <span>Verification History</span>
                                <span class="text-xs text-gray-500">(Daily + Monthly)</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- TAMPILKAN Daily Report dan Toner Status untuk Admin -->
                <?php
                foreach($report_items as $item): 
                    $is_active_item = is_active($item['url'], 'index', $current_controller, $current_method);
                ?>
                <a href="<?= base_url($item['url']) ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 smooth-transition group <?= $is_active_item ?>">
                    <div class="w-8 h-8 rounded-lg bg-<?= $item['color'] ?>-500/10 flex items-center justify-center group-hover:bg-<?= $item['color'] ?>-500/20 smooth-transition">
                        <i data-feather="<?= $item['icon'] ?>" class="w-4 h-4 <?= $item['icon_color'] ?> group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-300 group-hover:text-white smooth-transition"><?= $item['text'] ?></span>
                </a>
                <?php endforeach; ?>
                
                <?php endif; ?>

                <?php 
                // ============ SUPERADMIN: Monthly Report (DROPDOWN) ============
                if($is_superadmin): 
                ?>
                <div class="menu-item-dropdown">
                    <a href="#" class="dropdown-trigger" onclick="toggleDropdown('monthlyDropdown'); return false;">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                            <i data-feather="calendar" class="w-4 h-4 icon-indigo"></i>
                        </div>
                        <span class="text-sm font-medium flex-1">Monthly Report</span>
                        <i data-feather="chevron-down" class="w-4 h-4 dropdown-icon" id="monthlyDropdownIcon"></i>
                    </a>

                    <ul class="submenu" id="monthlyDropdown">
                        <!-- Monthly Verification -->
                        <li>
                            <a href="<?= base_url('monthly-verification'); ?>" class="submenu-item <?= ($current_controller == 'monthly-verification' && $current_method == 'index') ? 'active' : '' ?>">
                                <div class="w-6 h-6 rounded-md bg-green-500/10 flex items-center justify-center">
                                    <i data-feather="check-circle" class="w-3 h-3 icon-emerald"></i>
                                </div>
                                <span>Monthly Verification</span>
                                <?php
                                if (class_exists('Monthly_verification_model')) {
                                    $this->load->model('Monthly_verification_model');
                                    $pending_count = $this->Monthly_verification_model->count_by_status('pending');
                                    if ($pending_count > 0):
                                ?>
                                <span class="badge badge-warning badge-pulse"><?= $pending_count; ?></span>
                                <?php 
                                    endif;
                                }
                                ?>
                            </a>
                        </li>
                        
                        <!-- Daily Verification (Moved into Monthly dropdown) -->
                        <li>
                            <a href="<?= base_url('daily-verification'); ?>" class="submenu-item <?= ($current_controller == 'daily-verification' && $current_method == 'index') ? 'active' : '' ?>">
                                <div class="w-6 h-6 rounded-md bg-cyan-500/10 flex items-center justify-center">
                                    <i data-feather="calendar-check" class="w-3 h-3 icon-cyan"></i>
                                </div>
                                <span>Daily Verification</span>
                                <?php
                                if (class_exists('Daily_verification_model')) {
                                    $this->load->model('Daily_verification_model');
                                    $daily_pending_count = $this->Daily_verification_model->count_by_status('pending');
                                    if ($daily_pending_count > 0):
                                ?>
                                <span class="badge badge-warning badge-pulse"><?= $daily_pending_count; ?></span>
                                <?php 
                                    endif;
                                }
                                ?>
                            </a>
                        </li>
                        
                        <!-- Combined Verification History -->
                        <li>
                            <a href="<?= base_url('verification/history'); ?>" class="submenu-item verification-item <?= ($current_controller == 'verification' && $current_method == 'history') ? 'active' : '' ?>">
                                <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 flex items-center justify-center">
                                    <i data-feather="archive" class="w-3 h-3 icon-history"></i>
                                </div>
                                <span>Verification History</span>
                                <span class="text-xs text-gray-500">(Daily + Monthly)</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- TAMPILKAN Daily Report dan Toner Status untuk Superadmin -->
                <?php
                foreach($report_items as $item): 
                    $is_active_item = is_active($item['url'], 'index', $current_controller, $current_method);
                ?>
                <a href="<?= base_url($item['url']) ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 smooth-transition group <?= $is_active_item ?>">
                    <div class="w-8 h-8 rounded-lg bg-<?= $item['color'] ?>-500/10 flex items-center justify-center group-hover:bg-<?= $item['color'] ?>-500/20 smooth-transition">
                        <i data-feather="<?= $item['icon'] ?>" class="w-4 h-4 <?= $item['icon_color'] ?> group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-300 group-hover:text-white smooth-transition"><?= $item['text'] ?></span>
                </a>
                <?php endforeach; ?>
                
                <?php endif; ?> <!-- ✅ HANYA SATU endif untuk if($is_superadmin) -->
            </div>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Enhanced Logout Section -->
    <div class="p-5 border-t border-gray-700/50 flex-shrink-0 glass-effect">
        <a href="<?= base_url('auth/logout') ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl 
                  bg-gradient-to-r from-red-500/10 to-pink-500/10 
                  hover:from-red-500/20 hover:to-pink-500/20
                  border border-red-500/20 hover:border-red-500/40
                  text-red-300 hover:text-red-200 
                  smooth-transition group shine-effect"
           onclick="return confirm('Are you sure you want to logout?')">
            <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center group-hover:bg-red-500/20 smooth-transition">
                <i data-feather="log-out" class="w-5 h-5 text-red-400 group-hover:scale-110 smooth-transition"></i>
            </div>
            <div class="flex-1">
                <span class="font-semibold">Logout</span>
                <p class="text-xs text-red-400/70 group-hover:text-red-400/90">Sign out of account</p>
            </div>
            <i data-feather="chevron-right" class="w-4 h-4 text-red-400 opacity-0 group-hover:opacity-100 smooth-transition"></i>
        </a>
    </div>

</div>

<!-- Spacer untuk konten agar tidak tertutup sidebar fixed -->
<div class="w-72 flex-shrink-0"></div>

<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace();
    
    // Enhanced dropdown functionality
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const icon = document.getElementById(dropdownId + 'Icon');
        const trigger = document.querySelector(`[onclick="toggleDropdown('${dropdownId}')"]`);
        
        if (dropdown && icon) {
            // Toggle expanded class for smooth animation
            dropdown.classList.toggle('expanded');
            icon.classList.toggle('rotated');
            
            // Add active class to trigger when expanded
            if (trigger) {
                trigger.classList.toggle('active');
            }
            
            // Close other dropdowns if needed
            closeOtherDropdowns(dropdownId);
        }
    }

    function closeOtherDropdowns(exceptDropdownId) {
        const allDropdowns = document.querySelectorAll('.submenu');
        const allIcons = document.querySelectorAll('.dropdown-icon');
        const allTriggers = document.querySelectorAll('.dropdown-trigger');
        
        allDropdowns.forEach(dropdown => {
            if (dropdown.id !== exceptDropdownId) {
                dropdown.classList.remove('expanded');
            }
        });
        
        allIcons.forEach(icon => {
            if (!icon.id.includes(exceptDropdownId)) {
                icon.classList.remove('rotated');
            }
        });
        
        allTriggers.forEach(trigger => {
            if (!trigger.getAttribute('onclick')?.includes(exceptDropdownId)) {
                trigger.classList.remove('active');
            }
        });
    }

    // Auto-expand dropdown jika halaman aktif ada di submenu
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const dropdowns = document.querySelectorAll('.submenu');
        
        dropdowns.forEach(dropdown => {
            const links = dropdown.querySelectorAll('a');
            let isActive = false;
            
            links.forEach(link => {
                const href = link.getAttribute('href');
                if (href && currentPath.includes(href.replace(window.location.origin, ''))) {
                    isActive = true;
                    link.classList.add('active');
                }
            });
            
            if (isActive) {
                const dropdownId = dropdown.getAttribute('id');
                dropdown.classList.add('expanded');
                
                const icon = document.getElementById(dropdownId + 'Icon');
                if (icon) {
                    icon.classList.add('rotated');
                }
                
                const trigger = document.querySelector(`[onclick="toggleDropdown('${dropdownId}')"]`);
                if (trigger) {
                    trigger.classList.add('active');
                }
            }
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.menu-item-dropdown')) {
            const expandedDropdowns = document.querySelectorAll('.submenu.expanded');
            expandedDropdowns.forEach(dropdown => {
                dropdown.classList.remove('expanded');
                
                const dropdownId = dropdown.getAttribute('id');
                const icon = document.getElementById(dropdownId + 'Icon');
                if (icon) {
                    icon.classList.remove('rotated');
                }
                
                const trigger = document.querySelector(`[onclick="toggleDropdown('${dropdownId}')"]`);
                if (trigger) {
                    trigger.classList.remove('active');
                }
            });
        }
    });

    // Additional interactive effects
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover sound effects (optional)
        const menuItems = document.querySelectorAll('nav a');
        menuItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>