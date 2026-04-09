<?php
// ==================== SIDEBAR CONFIG ==================== //
$current_controller = $this->uri->segment(1);
$current_method = $this->uri->segment(2) ?? 'index';
$user_role = $this->session->userdata('role') ?? 'user';
$username = $this->session->userdata('username') ?? 'User';

// Determine role berdasarkan username suffix (fallback jika role tidak tersedia)
$is_admin = $user_role === 'admin' || substr($username, -4) === '.cgk';
$is_superadmin = $user_role === 'super_admin' || substr($username, -3) === '.IT';

// Logo & branding
$logo_path = base_url('assets/images/logo pasti.png');
$company_name = "Tonella";

// HELPER FUNCTION - Inline version to avoid redeclare
$get_active_class = function($controller, $method = null) use ($current_controller, $current_method) {
    if ($method !== null) {
        return ($current_controller == $controller && $current_method == $method)
            ? 'bg-gradient-to-r from-blue-500/20 to-purple-500/20 text-white border-l-4 border-blue-400 shadow-lg shadow-blue-500/25'
            : '';
    } else {
        return ($current_controller == $controller && $current_method == 'index')
            ? 'bg-gradient-to-r from-blue-500/20 to-purple-500/20 text-white border-l-4 border-blue-400 shadow-lg shadow-blue-500/25'
            : '';
    }
};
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
    z-index: 1000;
}

.sidebar-premium::-webkit-scrollbar {
    width: 4px;
}

.sidebar-premium::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.sidebar-premium::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.5);
    border-radius: 4px;
}

.sidebar-premium::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.7);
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

/* Brand Title untuk Tonella */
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
.icon-red { color: #ef4444; }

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
    cursor: pointer;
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
    overflow-y: auto;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    max-height: 0;
    opacity: 0;
}

.submenu.expanded {
    max-height: 600px;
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
    cursor: pointer;
    background: rgba(15, 23, 42, 0.9);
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

/* Custom scrollbar untuk submenu */
.submenu::-webkit-scrollbar {
    width: 3px;
}

.submenu::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 3px;
}

.submenu::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.5);
    border-radius: 3px;
}

.submenu::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.7);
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

/* ==================== LOGOUT MODAL STYLES ==================== */
.logout-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

.logout-modal.show {
    display: flex;
}

.logout-modal-content {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 16px;
    padding: 2rem;
    width: 90%;
    max-width: 400px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
    position: relative;
    overflow: hidden;
}

.logout-modal-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(220, 38, 38, 0.2) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(239, 68, 68, 0.3);
}

.logout-modal-icon i {
    width: 40px;
    height: 40px;
    color: #ef4444;
}

.logout-modal-title {
    font-size: 1.5rem;
    font-weight: 700;
    text-align: center;
    color: white;
    margin-bottom: 0.5rem;
}

.logout-modal-message {
    text-align: center;
    color: #d1d5db;
    margin-bottom: 2rem;
    line-height: 1.5;
}

.logout-modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.logout-modal-btn {
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    font-size: 0.9rem;
    min-width: 120px;
}

.logout-modal-btn-cancel {
    background: rgba(255, 255, 255, 0.1);
    color: #d1d5db;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.logout-modal-btn-cancel:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    transform: translateY(-2px);
}

.logout-modal-btn-confirm {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.logout-modal-btn-confirm:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { 
        opacity: 0;
        transform: translateY(30px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive design untuk modal */
@media (max-width: 480px) {
    .logout-modal-content {
        margin: 1rem;
        padding: 1.5rem;
    }
    
    .logout-modal-actions {
        flex-direction: column;
    }
    
    .logout-modal-btn {
        min-width: auto;
        width: 100%;
    }
}

/* Responsive adjustments */
@media (max-height: 800px) {
    .submenu.expanded {
        max-height: 50vh;
    }
}

@media (max-height: 600px) {
    .submenu.expanded {
        max-height: 40vh;
    }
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
            <?php 
                $avatar = $this->session->userdata('avatar');
                if(!empty($avatar) && file_exists('./assets/images/profile/' . $avatar)): 
            ?>
                <img src="<?= base_url('assets/images/profile/' . $avatar) ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover shadow-lg border-2 border-blue-500/30">
            <?php else: ?>
                <div class="w-12 h-12 user-avatar rounded-full flex items-center justify-center shadow-lg">
                    <span class="text-lg font-bold text-white">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </span>
                </div>
            <?php endif; ?>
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
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect smooth-navigation <?= $get_active_class('dashboard', null) ?>"
                   onclick="handleSmoothNavigation(this, event)">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-600/10 flex items-center justify-center group-hover:from-blue-500/20 group-hover:to-blue-600/20 smooth-transition">
                        <i data-feather="home" class="w-5 h-5 text-blue-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Dashboard</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-blue-400"></i>
                    </div>
                </a>

                <!-- Stok Toner -->
                <a href="<?= base_url('ink') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect smooth-navigation <?= $get_active_class('ink', null) ?>"
                   onclick="handleSmoothNavigation(this, event)">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/10 to-emerald-600/10 flex items-center justify-center group-hover:from-green-500/20 group-hover:to-emerald-600/20 smooth-transition">
                        <i data-feather="droplet" class="w-5 h-5 text-green-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">PO Toner Masuk</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 smooth-transition">
                        <i data-feather="chevron-right" class="w-4 h-4 text-green-400"></i>
                    </div>
                </a>

                <!-- Toner Process -->
                <a href="<?= base_url('process') ?>" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect smooth-navigation <?= $get_active_class('process', 'index') ?>"
                   onclick="handleSmoothNavigation(this, event)">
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
                   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/5 smooth-transition group shine-effect smooth-navigation <?= $get_active_class('rental', null) ?>"
                   onclick="handleSmoothNavigation(this, event)">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500/10 to-rose-600/10 flex items-center justify-center group-hover:from-pink-500/20 group-hover:to-rose-600/20 smooth-transition">
                        <i data-feather="truck" class="w-5 h-5 text-pink-400 group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-white smooth-transition">Data Sewa</span>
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
                    ['url' => 'master/personnel', 'icon' => 'users', 'color' => 'orange', 'text' => 'Personnel', 'icon_color' => 'icon-orange', 'controller' => 'master', 'method' => 'personnel'],
                    ['url' => 'master/signer', 'icon' => 'pen-tool', 'color' => 'amber', 'text' => 'Signer', 'icon_color' => 'icon-amber', 'controller' => 'master', 'method' => 'signer'],
                    ['url' => 'master/vehicle', 'icon' => 'truck', 'color' => 'lime', 'text' => 'Vehicle', 'icon_color' => 'icon-lime', 'controller' => 'master', 'method' => 'vehicle'],
                    ['url' => 'master/printer', 'icon' => 'printer', 'color' => 'cyan', 'text' => 'Printer', 'icon_color' => 'icon-cyan', 'controller' => 'master', 'method' => 'printer'],
                    ['url' => 'master/toner', 'icon' => 'droplet', 'color' => 'blue', 'text' => 'Toner', 'icon_color' => 'icon-blue', 'controller' => 'master', 'method' => 'toner']
                ];

                // Tambahkan User Management hanya untuk Super Admin
                if($is_superadmin) {
                    $master_items[] = ['url' => 'user_management', 'icon' => 'user-check', 'color' => 'purple', 'text' => 'User Management', 'icon_color' => 'icon-purple', 'controller' => 'user_management', 'method' => null];
                }

                foreach($master_items as $item): 
                    $is_active_item = $get_active_class($item['controller'], $item['method']);
                ?>
                <a href="<?= base_url($item['url']) ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 smooth-transition group smooth-navigation <?= $is_active_item ?>"
                   onclick="handleSmoothNavigation(this, event)">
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
                <!-- ============ ADMIN: Monthly Report (DROPDOWN) ============ -->
                <?php if($is_admin && !$is_superadmin): ?>
                <div class="menu-item-dropdown">
                    <a href="#" class="dropdown-trigger" onclick="toggleDropdown('adminMonthlyDropdown'); return false;">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                            <i data-feather="calendar" class="w-4 h-4 icon-indigo"></i>
                        </div>
                        <span class="text-sm font-medium flex-1">Monthly Report</span>
                        <i data-feather="chevron-down" class="w-4 h-4 dropdown-icon" id="adminMonthlyDropdownIcon"></i>
                    </a>

                    <ul class="submenu" id="adminMonthlyDropdown">
                        <!-- Daily Report -->
                        <li>
                            <a href="<?= base_url('setreport'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'setreport' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-emerald-500/10 flex items-center justify-center">
                                    <i data-feather="file-text" class="w-3 h-3 icon-emerald"></i>
                                </div>
                                <span>Daily Report</span>
                            </a>
                        </li>
                        
                        <!-- Monthly Reports -->
                        <li>
                            <a href="<?= base_url('monthly'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'monthly' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-blue-500/10 flex items-center justify-center">
                                    <i data-feather="calendar" class="w-3 h-3 icon-blue"></i>
                                </div>
                                <span>Monthly Reports</span>
                            </a>
                        </li>
                        
                        <!-- Verification History -->
                        <li>
                            <a href="<?= base_url('verification/history'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'verification' && $current_method == 'history') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 flex items-center justify-center">
                                    <i data-feather="archive" class="w-3 h-3 icon-purple"></i>
                                </div>
                                <span>Verification History</span>
                                <span class="text-xs text-gray-500">(Daily + Monthly)</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <?php endif; ?>

                 <!-- ============ SUPERADMIN: Monthly Report (DROPDOWN) ============ -->
                 <?php if($is_superadmin): ?>
                <div class="menu-item-dropdown">
                    <a href="#" class="dropdown-trigger" onclick="toggleDropdown('monthlyDropdown'); return false;">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                            <i data-feather="calendar" class="w-4 h-4 icon-indigo"></i>
                        </div>
                        <span class="text-sm font-medium flex-1">Monthly Report</span>
                        <i data-feather="chevron-down" class="w-4 h-4 dropdown-icon" id="monthlyDropdownIcon"></i>
                    </a>

                    <ul class="submenu" id="monthlyDropdown">
                        <!-- Daily Report -->
                        <li>
                            <a href="<?= base_url('setreport'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'setreport' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-emerald-500/10 flex items-center justify-center">
                                    <i data-feather="file-text" class="w-3 h-3 icon-emerald"></i>
                                </div>
                                <span>Daily Report</span>
                            </a>
                        </li>

                        <!-- Monthly Reports -->
                        <li>
                            <a href="<?= base_url('monthly'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'monthly' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-blue-500/10 flex items-center justify-center">
                                    <i data-feather="calendar" class="w-3 h-3 icon-blue"></i>
                                </div>
                                <span>Monthly Reports</span>
                            </a>
                        </li>
                        
                        <!-- Monthly Verification -->
                        <li>
                            <a href="<?= base_url('monthly-verification'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'monthly-verification' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-green-500/10 flex items-center justify-center">
                                    <i data-feather="check-square" class="w-3 h-3 icon-emerald"></i>
                                </div>
                                <span>Monthly Check</span>
                            </a>
                        </li>

                        <!-- Daily Check -->
                        <li>
                            <a href="<?= base_url('daily-verification'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'daily-verification' && $current_method == 'index') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-cyan-500/10 flex items-center justify-center">
                                    <i data-feather="check-circle" class="w-3 h-3 icon-emerald"></i>
                                </div>
                                <span>Daily Check</span>
                            </a>
                        </li>
                        
                        <!-- Combined Verification History -->
                        <li>
                            <a href="<?= base_url('verification/history'); ?>" class="submenu-item smooth-navigation <?= ($current_controller == 'verification' && $current_method == 'history') ? 'active' : '' ?>"
                               onclick="handleSmoothNavigation(this, event)">
                                <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 flex items-center justify-center">
                                    <i data-feather="archive" class="w-3 h-3 icon-purple"></i>
                                </div>
                                <span>Verification History</span>
                                <span class="text-xs text-gray-500">(Daily + Monthly)</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <?php endif; ?>
                
                <!-- Toner Status -->
                <a href="<?= base_url('tonerstatus') ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 smooth-transition group smooth-navigation <?= $get_active_class('tonerstatus', 'index') ?>"
                   onclick="handleSmoothNavigation(this, event)">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 smooth-transition">
                        <i data-feather="bar-chart-2" class="w-4 h-4 icon-blue group-hover:scale-110 smooth-transition"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-300 group-hover:text-white smooth-transition">Toner Status</span>
                </a>
            </div>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Enhanced Logout Section -->
    <div class="p-5 flex-shrink-0 glass-effect">
        <a href="#" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl 
                  bg-gradient-to-r from-red-500/10 to-pink-500/10 
                  hover:from-red-500/20 hover:to-pink-500/20
                  border border-red-500/20 hover:border-red-500/40
                  text-red-300 hover:text-red-200 
                  smooth-transition group shine-effect"
           onclick="showLogoutModal(); return false;">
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

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="logout-modal">
    <div class="logout-modal-content">
        <div class="logout-modal-icon">
            <i data-feather="log-out"></i>
        </div>
        <h3 class="logout-modal-title">Confirm Logout</h3>
        <p class="logout-modal-message">
            Are you sure you want to sign out of your account?<br>
            You will need to log in again to access the system.
        </p>
        <div class="logout-modal-actions">
            <button type="button" class="logout-modal-btn logout-modal-btn-cancel" onclick="hideLogoutModal()">
                Cancel
            </button>
            <button type="button" class="logout-modal-btn logout-modal-btn-confirm" onclick="performLogout()">
                Yes, Logout
            </button>
        </div>
    </div>
</div>

<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace();
    
    // ==================== SIDEBAR SCROLL PERSISTENCE ==================== //
    // Simpan referensi ke sidebar
    const sidebar = document.querySelector('.sidebar-premium');
    
    // Save sidebar scroll position before navigation
    function saveSidebarScrollPosition() {
        if (sidebar) {
            const scrollPosition = sidebar.scrollTop;
            sessionStorage.setItem('sidebarScrollPosition', scrollPosition);
        }
    }
    
    // ==================== SMOOTH NAVIGATION FUNCTION ==================== //
    function handleSmoothNavigation(element, event) {
        event.preventDefault();
        const targetUrl = element.getAttribute('href');
        
        // Simpan scroll position sidebar sebelum navigasi
        saveSidebarScrollPosition();
        
        element.classList.add('opacity-70');
        window.location.href = targetUrl;
    }
    
    // Restore sidebar scroll position when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const savedScrollPosition = sessionStorage.getItem('sidebarScrollPosition');
        
        if (savedScrollPosition && sidebar) {
            // Gunakan setTimeout untuk memastikan DOM sudah sepenuhnya ter-render
            setTimeout(() => {
                sidebar.scrollTop = parseInt(savedScrollPosition);
            }, 100);
        }
    });

    // Enhanced dropdown functionality
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const icon = document.getElementById(dropdownId + 'Icon');
        const trigger = document.querySelector(`[onclick="toggleDropdown('${dropdownId}')"]`);
        
        if (dropdown && icon) {
            dropdown.classList.toggle('expanded');
            icon.classList.toggle('rotated');
            
            if (trigger) {
                trigger.classList.toggle('active');
            }
            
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

    // ==================== LOGOUT MODAL FUNCTIONS ==================== //
    function showLogoutModal() {
        const modal = document.getElementById('logoutModal');
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function hideLogoutModal() {
        const modal = document.getElementById('logoutModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    function performLogout() {
        window.location.href = '<?= base_url('auth/logout') ?>';
    }

    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hideLogoutModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideLogoutModal();
        }
    });
</script>