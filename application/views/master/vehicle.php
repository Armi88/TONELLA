<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vehicle Management</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Favicon -->
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
    --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    --car-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    --motorcycle-gradient: linear-gradient(135deg, #10b981 0%, #047857 100%);
    --truck-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    --orange-gradient: linear-gradient(135deg, #ff9a3c 0%, #ff6b6b 100%);
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 100vh;
}

.glass-effect {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.glass-card {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    border-color: rgba(255, 255, 255, 0.2);
}

.btn-primary {
    background: var(--primary-gradient);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.btn-success {
    background: var(--success-gradient);
    transition: all 0.3s ease;
}

.btn-warning {
    background: var(--warning-gradient);
    transition: all 0.3s ease;
}

.btn-danger {
    background: var(--danger-gradient);
    transition: all 0.3s ease;
}

.btn-dark {
    background: var(--dark-gradient);
    transition: all 0.3s ease;
}

.btn-orange {
    background: var(--orange-gradient);
    transition: all 0.3s ease;
}

/* PERBAIKAN MODAL STYLING */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    backdrop-filter: blur(10px);
}

.modal-overlay.active {
    display: flex;
    animation: fadeIn 0.3s ease-out;
}

.modal-content {
    background: rgba(30, 41, 59, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
    color: #fff;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    animation: slideInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    max-height: 90vh;
    overflow-y: auto;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideInUp {
    from { 
        transform: translateY(30px) scale(0.95); 
        opacity: 0; 
    }
    to { 
        transform: translateY(0) scale(1); 
        opacity: 1; 
    }
}

/* PERBAIKAN: Field input yang lebih terlihat */
.form-input-enhanced {
    background: rgba(15, 23, 42, 0.9) !important;
    border: 2px solid rgba(59, 130, 246, 0.4) !important;
    color: #f8fafc !important;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.95rem;
    border-radius: 12px;
    padding: 12px 16px;
    width: 100%;
}

.form-input-enhanced:focus {
    background: rgba(15, 23, 42, 0.95) !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
    color: #ffffff !important;
    outline: none;
}

.form-input-enhanced::placeholder {
    color: #94a3b8 !important;
    font-weight: 400;
    opacity: 0.8;
}

.form-label-enhanced {
    color: #e2e8f0 !important;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    display: block;
}

/* PERBAIKAN DROPDOWN STYLING */
.search-box {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    border-radius: 12px;
    padding: 12px 16px;
}

.search-box:focus-within {
    border-color: rgba(102, 126, 234, 0.6);
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.role-select {
    background: transparent;
    border: none;
    outline: none;
    color: #e2e8f0 !important;
    width: 100%;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-right: 2rem;
    font-size: 1rem;
    font-weight: 500;
}

.role-select option {
    background: rgba(30, 41, 59, 0.95);
    color: #e2e8f0;
    padding: 12px;
    border: none;
    font-size: 0.95rem;
}

.role-select:focus {
    box-shadow: none;
    outline: none;
}

.select-wrapper {
    position: relative;
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.select-wrapper:focus-within {
    border-color: rgba(102, 126, 234, 0.6);
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.select-wrapper::after {
    content: '\f078';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #cbd5e1;
    pointer-events: none;
    font-size: 0.875rem;
}

/* PERBAIKAN: Warna ikon yang lebih variatif dan menarik */
.form-icon-enhanced {
    z-index: 10;
    margin-right: 12px;
    font-size: 1rem;
}

.icon-vehicle {
    color: #3b82f6 !important; /* Blue untuk ikon vehicle */
}

.icon-type {
    color: #10b981 !important; /* Green untuk ikon type */
}

.icon-plate {
    color: #f59e0b !important; /* Yellow untuk ikon plate */
}

.icon-price {
    color: #ef4444 !important; /* Red untuk ikon price */
}

.form-group-enhanced {
    margin-bottom: 1.25rem;
}

.form-help-text {
    color: #94a3b8 !important;
    font-size: 0.75rem;
    margin-top: 0.5rem;
    font-style: italic;
}

.floating-action-btn {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--primary-gradient);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    cursor: pointer;
    z-index: 100;
    transition: all 0.3s ease;
}

.floating-action-btn:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 15px 30px rgba(102, 126, 234, 0.5);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.5s ease forwards;
}

.stagger-item {
    opacity: 0;
}

.stagger-item:nth-child(1) { animation-delay: 0.1s; }
.stagger-item:nth-child(2) { animation-delay: 0.2s; }
.stagger-item:nth-child(3) { animation-delay: 0.3s; }
.stagger-item:nth-child(4) { animation-delay: 0.4s; }
.stagger-item:nth-child(5) { animation-delay: 0.5s; }
.stagger-item:nth-child(6) { animation-delay: 0.6s; }

.vehicle-card {
    position: relative;
    overflow: hidden;
}

/* GARIS WARNA DIHAPUS:
.vehicle-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--car-gradient);
}

.vehicle-motorcycle::before { background: var(--motorcycle-gradient); }
.vehicle-truck::before { background: var(--truck-gradient); }
*/

.table-container {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.table-header {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
}

.table-row {
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.table-row:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
}

.type-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.type-car {
    background: var(--car-gradient);
    color: white;
}

.type-motorcycle {
    background: var(--motorcycle-gradient);
    color: white;
}

.type-truck {
    background: var(--truck-gradient);
    color: white;
}

.type-other {
    background: var(--dark-gradient);
    color: white;
}

.text-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .floating-action-btn {
        bottom: 1rem;
        right: 1rem;
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .modal-content {
        padding: 1.5rem;
        margin: 1rem;
    }
    
    .table-container {
        overflow-x: auto;
    }
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: rgba(102, 126, 234, 0.5);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(102, 126, 234, 0.7);
}

/* Filter buttons */
.filter-btn {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.filter-btn.active {
    transform: scale(1.05);
    border-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Price display */
.price-tag {
    background: rgba(34, 197, 94, 0.2);
    border: 1px solid rgba(34, 197, 94, 0.3);
    color: #22c55e;
}

/* Plate number styling */
.plate-number {
    background: rgba(59, 130, 246, 0.2);
    border: 1px solid rgba(59, 130, 246, 0.3);
    color: #3b82f6;
    font-family: 'Courier New', monospace;
    font-weight: bold;
    letter-spacing: 1px;
}

/* PERBAIKAN: Card stats yang lebih proporsional - GARIS WARNA DIHAPUS */
.stats-card {
    min-height: 120px;
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
}

/* GARIS WARNA DIHAPUS:
.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
}

.stats-card:nth-child(2)::before {
    background: linear-gradient(135deg, #8b5cf6, #d946ef);
}
*/

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.5rem;
}

.stats-content {
    flex: 1;
}

.stats-value {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    background: linear-gradient(135deg, #f8fafc, #cbd5e1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stats-label {
    font-size: 0.875rem;
    color: #94a3b8;
    font-weight: 500;
}

.stats-trend {
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 12px;
    background: rgba(34, 197, 94, 0.2);
    color: #22c55e;
    display: inline-flex;
    align-items: center;
    margin-top: 0.25rem;
}

/* Grid layout untuk stats cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 640px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-card {
        min-height: 100px;
        padding: 1.25rem;
    }
    
    .stats-icon {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
    
    .stats-value {
        font-size: 1.5rem;
    }
}

/* Status Badge Colors */
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background: linear-gradient(135deg, #10B981, #059669);
    color: white;
}

.status-inactive {
    background: linear-gradient(135deg, #EF4444, #DC2626);
    color: white;
}

/* Table Row Colors */
.row-inactive {
    background-color: rgba(254, 226, 226, 0.1);
    opacity: 0.7;
}

/* Toggle button styles - DARI PERSONNEL */
.btn-toggle-hide {
    background: rgba(249, 115, 22, 0.2);
    color: #fb923c;
    border: 1px solid rgba(249, 115, 22, 0.3);
    transition: all 0.3s ease;
}

.btn-toggle-hide:hover {
    background: rgba(249, 115, 22, 0.3);
    border-color: rgba(249, 115, 22, 0.5);
    transform: translateY(-2px);
}

.btn-toggle-show {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
    border: 1px solid rgba(34, 197, 94, 0.3);
    transition: all 0.3s ease;
}

.btn-toggle-show:hover {
    background: rgba(34, 197, 94, 0.3);
    border-color: rgba(34, 197, 94, 0.5);
    transform: translateY(-2px);
}

/* Back button styling - DARI PERSONNEL */
.btn-back {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
}
</style>
</head>
<body class="text-gray-100 min-h-screen flex">

<!-- Sidebar -->
<?php $this->load->view('partials/menu'); ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <div class="p-6 flex-grow overflow-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Vehicle Management</h1>
                <p class="text-gray-400 mt-2">Manage your fleet vehicles and transportation</p>
            </div>
            
            <!-- Search and Stats -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="search-box rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" placeholder="Search vehicles..." class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400">
                </div>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-car text-blue-400 mr-2"></i>
                    <span class="text-sm">Total: <?= count($vehicles) ?> vehicles</span>
                </div>
                <a href="<?= site_url('process') ?>" class="btn-dark text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Process
                </a>
            </div>
        </div>

        <!-- Stats Cards - DIUBAH: Lebih proporsional -->
        <div class="stats-grid">
            <!-- Total Vehicles Card -->
            <div class="stats-card glass-card">
                <div class="stats-icon bg-blue-500/20 text-blue-400">
                    <i class="fas fa-car"></i>
                </div>
                <div class="stats-content">
                    <div class="stats-value"><?= count($vehicles) ?></div>
                    <div class="stats-label">Total Vehicles</div>
                    <div class="stats-trend">
                        <i class="fas fa-chart-line mr-1"></i>
                        All fleet vehicles
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-16 h-16 bg-white/5 rounded-full -mr-4 -mt-4"></div>
            </div>
            
            <!-- Active Vehicles Card -->
            <div class="stats-card glass-card">
                <div class="stats-icon bg-green-500/20 text-green-400">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-content">
                    <div class="stats-value">
                        <?= count(array_filter($vehicles, function($v) { return $v->is_active == 1; })) ?>
                    </div>
                    <div class="stats-label">Active Vehicles</div>
                    <div class="stats-trend">
                        <i class="fas fa-eye mr-1"></i>
                        Available for rental
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-16 h-16 bg-white/5 rounded-full -mr-4 -mt-4"></div>
            </div>
            
            <!-- Hidden Vehicles Card -->
            <div class="stats-card glass-card">
                <div class="stats-icon bg-red-500/20 text-red-400">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <div class="stats-content">
                    <div class="stats-value">
                        <?= count(array_filter($vehicles, function($v) { return $v->is_active == 0; })) ?>
                    </div>
                    <div class="stats-label">Hidden Vehicles</div>
                    <div class="stats-trend">
                        <i class="fas fa-ban mr-1"></i>
                        Not available for rental
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-16 h-16 bg-white/5 rounded-full -mr-4 -mt-4"></div>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center active" data-filter="all">
                <i class="fas fa-layer-group text-blue-400 mr-2"></i>
                All Vehicles
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="car">
                <i class="fas fa-car text-blue-400 mr-2"></i>
                Cars
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="motorcycle">
                <i class="fas fa-motorcycle text-green-400 mr-2"></i>
                Motorcycles
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="active">
                <i class="fas fa-check-circle text-green-400 mr-2"></i>
                Active
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="inactive">
                <i class="fas fa-eye-slash text-red-400 mr-2"></i>
                Hidden
            </button>
        </div>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-6 p-4 rounded-lg bg-green-900/50 border border-green-700 text-green-200 flex items-center fade-in">
                <i class="fas fa-check-circle mr-3 text-green-400"></i>
                <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-6 p-4 rounded-lg bg-red-900/50 border border-red-700 text-red-200 flex items-center fade-in">
                <i class="fas fa-exclamation-circle mr-3 text-red-400"></i>
                <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- ========== ACTIVE VEHICLES TABLE ========== -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                <i class="fas fa-eye text-green-400 mr-2"></i> Active Vehicles
            </h2>
            <div class="glass-card table-container">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="table-header">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">No.</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Vehicle Details</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Type</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Plate Number</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Price</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700" id="activeVehicleTableBody">
                        <?php 
                        $activeVehicles = [];
                        if(!empty($vehicles)) {
                            foreach($vehicles as $v) {
                                if(!isset($v->is_active) || $v->is_active == 1) {
                                    $activeVehicles[] = $v;
                                }
                            }
                        }
                        
                        if(!empty($activeVehicles)): 
                            $i=1; 
                            foreach($activeVehicles as $v): 
                                $vehicleType = strtolower($v->type);
                                $typeClass = 'type-other';
                                if (strpos($vehicleType, 'car') !== false || strpos($vehicleType, 'mobil') !== false) {
                                    $typeClass = 'type-car';
                                } elseif (strpos($vehicleType, 'motor') !== false) {
                                    $typeClass = 'type-motorcycle';
                                } 
                        ?>
                        <tr class="table-row stagger-item fade-in" data-type="<?= $vehicleType ?>" data-status="active">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                                        <span class="text-blue-300 text-sm font-medium"><?= $i++ ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                        <i class="fas 
                                            <?php if ($typeClass === 'type-car'): ?>fa-car
                                            <?php elseif ($typeClass === 'type-motorcycle'): ?>fa-motorcycle
                                            <?php else: ?>fa-car<?php endif; ?>
                                            text-white text-sm">
                                        </i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold"><?= htmlspecialchars($v->name, ENT_QUOTES, 'UTF-8') ?></h4>
                                        <p class="text-xs text-gray-400 mt-1">Vehicle ID: VH<?= str_pad($v->id, 4, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="type-badge <?= $typeClass ?>">
                                    <i class="fas 
                                        <?php if ($typeClass === 'type-car'): ?>fa-car
                                        <?php elseif ($typeClass === 'type-motorcycle'): ?>fa-motorcycle
                                        <?php else: ?>fa-car<?php endif; ?>
                                        mr-1">
                                    </i>
                                    <?= htmlspecialchars($v->type, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="plate-number px-3 py-2 rounded text-sm font-mono text-center">
                                    <?= htmlspecialchars($v->plate_number, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="price-tag px-3 py-2 rounded-lg text-center">
                                    <div class="font-bold text-green-400">Rp <?= number_format($v->price ?? 0, 0, ',', '.') ?></div>
                                    <div class="text-xs text-green-300 mt-1">Service Cost</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center space-x-2">
                                    <button 
                                        onclick="openEditModal(
                                            <?= $v->id ?>, 
                                            '<?= htmlspecialchars($v->name, ENT_QUOTES) ?>', 
                                            '<?= htmlspecialchars($v->type, ENT_QUOTES) ?>', 
                                            '<?= htmlspecialchars($v->plate_number, ENT_QUOTES) ?>',
                                            <?= $v->price ?? 0 ?>,
                                            <?= $v->is_active ?>
                                        )" 
                                        class="btn-warning text-gray-900 px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </button>
                                    
                                    <button onclick="confirmToggleVehicle(<?= $v->id ?>, '<?= addslashes($v->name) ?>', 'hide')" 
                                            class="btn-toggle-hide px-3 py-2 rounded-lg text-sm font-medium flex items-center"
                                            title="Hide Vehicle">
                                        <i class="fas fa-eye-slash mr-1"></i> Hide
                                    </button>
                                    
                                    <?php if($this->session->userdata('role') === 'super_admin'): ?>
                                    <button 
                                        onclick="confirmDelete(<?= $v->id ?>, '<?= htmlspecialchars($v->name, ENT_QUOTES) ?>')" 
                                        class="btn-danger text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-car text-4xl mb-3 opacity-50"></i>
                                    <h3 class="text-lg font-medium">No active vehicles available</h3>
                                    <p class="mt-1">Add your first vehicle to get started</p>
                                    <button onclick="openAddModal()" class="btn-primary mt-4 px-4 py-2 rounded-lg text-white">
                                        <i class="fas fa-plus mr-2"></i> Add First Vehicle
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== INACTIVE VEHICLES TABLE ========== -->
        <?php 
        $inactiveVehicles = [];
        if(!empty($vehicles)) {
            foreach($vehicles as $v) {
                if(isset($v->is_active) && $v->is_active == 0) {
                    $inactiveVehicles[] = $v;
                }
            }
        }
        
        if(!empty($inactiveVehicles)): 
        ?>
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-400 mb-4 flex items-center">
                <i class="fas fa-eye-slash text-gray-500 mr-2"></i> Inactive Vehicles
                <span class="ml-2 text-sm bg-gray-700 px-3 py-1 rounded-full"><?= count($inactiveVehicles) ?></span>
            </h2>
            <div class="glass-card table-container opacity-75">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="table-header">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-400">No.</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-400">Vehicle Details</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-400">Type</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-400">Plate Number</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-400">Price</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700" id="inactiveVehicleTableBody">
                        <?php 
                        $i=1;
                        foreach($inactiveVehicles as $v): 
                            $vehicleType = strtolower($v->type);
                            $typeClass = 'type-other';
                            if (strpos($vehicleType, 'car') !== false || strpos($vehicleType, 'mobil') !== false) {
                                $typeClass = 'type-car';
                            } elseif (strpos($vehicleType, 'motor') !== false) {
                                $typeClass = 'type-motorcycle';
                            } 
                            
                        ?>
                        <tr class="table-row fade-in opacity-60" data-type="<?= $vehicleType ?>" data-status="inactive">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gray-500/20 flex items-center justify-center mr-3">
                                        <span class="text-gray-400 text-sm font-medium"><?= $i++ ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-gray-500 to-gray-600 flex items-center justify-center mr-3">
                                        <i class="fas 
                                            <?php if ($typeClass === 'type-car'): ?>fa-car
                                            <?php elseif ($typeClass === 'type-motorcycle'): ?>fa-motorcycle
                                            <?php else: ?>fa-car<?php endif; ?>
                                            text-gray-300 text-sm">
                                        </i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-300"><?= htmlspecialchars($v->name, ENT_QUOTES, 'UTF-8') ?></h4>
                                        <p class="text-xs text-gray-500 mt-1">Vehicle ID: VH<?= str_pad($v->id, 4, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="type-badge <?= $typeClass ?> opacity-70">
                                    <i class="fas 
                                        <?php if ($typeClass === 'type-car'): ?>fa-car
                                        <?php elseif ($typeClass === 'type-motorcycle'): ?>fa-motorcycle
                                        <?php else: ?>fa-car<?php endif; ?>
                                        mr-1">
                                    </i>
                                    <?= htmlspecialchars($v->type, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="plate-number px-3 py-2 rounded text-sm font-mono text-center opacity-70">
                                    <?= htmlspecialchars($v->plate_number, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="price-tag px-3 py-2 rounded-lg text-center opacity-70">
                                    <div class="font-bold text-green-400">Rp <?= number_format($v->price ?? 0, 0, ',', '.') ?></div>
                                    <div class="text-xs text-green-300 mt-1">Service Cost</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center space-x-2">
                                    <button 
                                        onclick="openEditModal(
                                            <?= $v->id ?>, 
                                            '<?= htmlspecialchars($v->name, ENT_QUOTES) ?>', 
                                            '<?= htmlspecialchars($v->type, ENT_QUOTES) ?>', 
                                            '<?= htmlspecialchars($v->plate_number, ENT_QUOTES) ?>',
                                            <?= $v->price ?? 0 ?>,
                                            <?= $v->is_active ?>
                                        )" 
                                        class="btn-warning text-gray-900 px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </button>
                                    
                                    <button onclick="confirmToggleVehicle(<?= $v->id ?>, '<?= addslashes($v->name) ?>', 'show')" 
                                            class="btn-toggle-show px-3 py-2 rounded-lg text-sm font-medium flex items-center"
                                            title="Show Vehicle">
                                        <i class="fas fa-eye mr-1"></i> Show
                                    </button>
                                    
                                    <?php if($this->session->userdata('role') === 'super_admin'): ?>
                                    <button 
                                        onclick="confirmDelete(<?= $v->id ?>, '<?= htmlspecialchars($v->name, ENT_QUOTES) ?>')" 
                                        class="btn-danger text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Floating Action Button -->
<div class="floating-action-btn" onclick="openAddModal()">
    <i class="fas fa-plus"></i>
</div>

<!-- ================= Modals ================= -->

<!-- Add Vehicle Modal -->
<div id="addModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Add New Vehicle</h2>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('master/add_vehicle') ?>" method="post" class="space-y-6">
            <!-- Vehicle Name -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Vehicle Name *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-car form-icon-enhanced icon-vehicle"></i>
                    <input type="text" name="name" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter vehicle name" required>
                </div>
            </div>
            
            <!-- Vehicle Type -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Vehicle Type *</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-tag form-icon-enhanced icon-type"></i>
                    <select name="type" class="role-select" required>
                        <option value="">Select Vehicle Type</option>
                        <option value="Car">Car</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="Van">Van</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <!-- Plate Number -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Plate Number *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-id-card form-icon-enhanced icon-plate"></i>
                    <input type="text" name="plate_number" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter plate number" required>
                </div>
            </div>
            
            <!-- Service Cost -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Service Cost (Rp) *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-tag form-icon-enhanced icon-price"></i>
                    <input type="number" name="price" value="0" min="0" step="1000" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter service cost" required>
                </div>
            </div>
            
            <!-- Status -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Status *</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-eye form-icon-enhanced"></i>
                    <select name="is_active" class="role-select" required>
                        <option value="1">Active</option>
                        <option value="0">Hidden</option>
                    </select>
                </div>
                <p class="form-help-text">Hidden vehicles will not appear in rental menus</p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeAddModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-save mr-2"></i> Add Vehicle
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Edit Vehicle</h2>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="editForm" method="post" class="space-y-6">
            <input type="hidden" name="id" id="edit_id">
            
            <!-- Vehicle Name -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Vehicle Name *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-car form-icon-enhanced icon-vehicle"></i>
                    <input type="text" name="name" id="edit_name" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Vehicle Type -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Vehicle Type *</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-tag form-icon-enhanced icon-type"></i>
                    <select name="type" id="edit_type" class="role-select" required>
                        <option value="">Select Vehicle Type</option>
                        <option value="Car">Car</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="Van">Van</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <!-- Plate Number -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Plate Number *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-id-card form-icon-enhanced icon-plate"></i>
                    <input type="text" name="plate_number" id="edit_plate_number" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Service Cost -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Service Cost (Rp) *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-tag form-icon-enhanced icon-price"></i>
                    <input type="number" min="0" step="1000" name="price" id="edit_price"
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Status -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Status *</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-eye form-icon-enhanced"></i>
                    <select name="is_active" id="edit_is_active" class="role-select" required>
                        <option value="1">Active</option>
                        <option value="0">Hidden</option>
                    </select>
                </div>
                <p class="form-help-text">Hidden vehicles will not appear in rental menus</p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeEditModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-warning px-6 py-3 rounded-xl text-gray-900 font-semibold transition-all flex items-center">
                    <i class="fas fa-edit mr-2"></i> Update Vehicle
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mr-4">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Confirm Deletion</h2>
                <p class="text-sm text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        
        <p class="mb-6 text-gray-300">
            Are you sure you want to delete <strong id="deleteItemName" class="text-red-400"></strong>? All associated data will be permanently removed.
        </p>
        
        <div class="flex justify-end space-x-3">
            <button onclick="closeDeleteModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <a id="deleteConfirmBtn" 
               href="#" 
               class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Permanently
            </a>
        </div>
    </div>
</div>

<!-- Toggle Vehicle Modal -->
<div id="toggleVehicleModal" class="modal-overlay">
    <div class="modal-content max-w-md">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-orange-500/20 mb-4">
                <i class="fas fa-eye-slash text-orange-400 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2" id="toggleVehicleTitle">Toggle Vehicle</h3>
            <p class="text-gray-400 mb-6" id="toggleVehicleMessage"></p>
            <div class="flex justify-center space-x-3">
                <button type="button" onclick="closeToggleVehicleModal()" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                    Cancel
                </button>
                <button id="confirmToggleVehicleBtn" class="btn-orange px-6 py-2 text-white rounded-lg">
                    <i class="fas fa-check mr-2"></i> Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Modal Functions
function openAddModal() {
    document.getElementById('addModal').classList.add('active');
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('active');
}

function openEditModal(id, name, type, plate_number, price, is_active) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_plate_number').value = plate_number;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_is_active').value = is_active;
    document.getElementById('editForm').action = "<?= site_url('master/edit_vehicle/') ?>" + id;
    document.getElementById('editModal').classList.add('active');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('active');
}

function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteConfirmBtn').href = "<?= site_url('master/delete_vehicle/') ?>" + id;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

// Toggle Vehicle Functions - DARI PERSONNEL
function confirmToggleVehicle(id, name, action) {
    const title = action === 'hide' ? 'Hide Vehicle' : 'Show Vehicle';
    const message = action === 'hide' 
        ? 'Are you sure you want to hide "' + name + '"? It will be removed from vehicle dropdowns but history will be preserved.'
        : 'Are you sure you want to show "' + name + '"? It will be available in vehicle dropdowns again.';
    
    document.getElementById('toggleVehicleTitle').textContent = title;
    document.getElementById('toggleVehicleMessage').textContent = message;
    document.getElementById('confirmToggleVehicleBtn').onclick = function() {
        window.location.href = "<?= site_url('master/toggle_vehicle/') ?>" + id;
    };
    document.getElementById('toggleVehicleModal').classList.add('active');
}

function closeToggleVehicleModal() {
    document.getElementById('toggleVehicleModal').classList.remove('active');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    const toggleModal = document.getElementById('toggleVehicleModal');
    
    if (event.target == addModal) {
        closeAddModal();
    }
    if (event.target == editModal) {
        closeEditModal();
    }
    if (event.target == deleteModal) {
        closeDeleteModal();
    }
    if (event.target == toggleModal) {
        closeToggleVehicleModal();
    }
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddModal();
        closeEditModal();
        closeDeleteModal();
        closeToggleVehicleModal();
    }
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    // Search in active vehicle table
    const activeRows = document.querySelectorAll('#activeVehicleTableBody tr');
    activeRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Search in inactive vehicle table
    const inactiveRows = document.querySelectorAll('#inactiveVehicleTableBody tr');
    inactiveRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Filter rows
        const activeRows = document.querySelectorAll('#activeVehicleTableBody tr');
        const inactiveRows = document.querySelectorAll('#inactiveVehicleTableBody tr');
        const allRows = [...activeRows, ...inactiveRows];
        
        allRows.forEach(row => {
            if (filter === 'all') {
                row.style.display = '';
            } else {
                const type = row.getAttribute('data-type');
                const status = row.getAttribute('data-status');
                
                if (filter === 'active' || filter === 'inactive') {
                    // Filter by status
                    if (status === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                } else {
                    // Filter by vehicle type
                    if (type.includes(filter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
        });
    });
});

// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate stagger items
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animationDelay = item.style.animationDelay;
        item.classList.add('fade-in');
    });
});
</script>

</body>
</html>