<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toner</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        --toner-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        --lowstock-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --normal-gradient: linear-gradient(135deg, #10b981 0%, #047857 100%);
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
        max-width: 800px;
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

    /* Style untuk field yang tidak bisa diubah */
    .readonly-field {
        background-color: #374151 !important;
        color: #9CA3AF !important;
        cursor: not-allowed;
        opacity: 0.7;
        border: 1px solid #4B5563 !important;
    }

    .readonly-field:focus {
        background-color: #374151 !important;
        border-color: #4B5563 !important;
        box-shadow: none !important;
        outline: none;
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

    .icon-toner {
        color: #ef4444 !important;
    }

    .icon-printer {
        color: #3b82f6 !important;
    }

    .icon-stock {
        color: #10b981 !important;
    }

    .icon-warning {
        color: #f59e0b !important;
    }

    .icon-price {
        color: #8b5cf6 !important;
    }

    .icon-barcode {
        color: #ec4899 !important;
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

    /* Multiple items styling */
    .item-row {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(59, 130, 246, 0.3);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
        position: relative;
    }

    .item-row-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .remove-item-btn {
        background: rgba(239, 68, 68, 0.2);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #ef4444;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.875rem;
    }

    .remove-item-btn:hover {
        background: rgba(239, 68, 68, 0.3);
        transform: scale(1.05);
    }

    .add-more-btn {
        background: rgba(34, 197, 94, 0.2);
        border: 1px solid rgba(34, 197, 94, 0.4);
        color: #22c55e;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .add-more-btn:hover {
        background: rgba(34, 197, 94, 0.3);
        transform: translateY(-2px);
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

    .toner-card {
        position: relative;
        overflow: hidden;
    }

    .toner-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
    }

    .toner-normal::before { background: var(--normal-gradient); }
    .toner-low::before { background: var(--lowstock-gradient); }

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

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-normal {
        background: var(--normal-gradient);
        color: white;
    }

    .status-low {
        background: var(--lowstock-gradient);
        color: white;
    }

    .price-tag {
        background: rgba(59, 130, 246, 0.2);
        border: 1px solid rgba(59, 130, 246, 0.3);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .serial-number-badge {
        background: rgba(236, 72, 153, 0.2);
        border: 1px solid rgba(236, 72, 153, 0.3);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #ec4899;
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
            width: 95%;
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

    .stock-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }

    .stock-normal { background: #10b981; }
    .stock-low { background: #ef4444; }

    .text-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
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
                <h1 class="text-3xl font-bold text-gradient">Master Data Toner</h1>
                <p class="text-gray-400 mt-2">Manage printer toner inventory and stock levels</p>
            </div>
            
            <!-- Search and Stats -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="search-box rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" placeholder="Search toners..." class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400">
                </div>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-tint text-blue-400 mr-2"></i>
                    <span class="text-sm">Total: <?= count($toners) ?> toners</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-tint text-blue-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Toners</p>
                    <p class="font-semibold"><?= count($toners) ?></p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Normal Stock</p>
                    <p class="font-semibold">
                        <?php
                        $normalCount = 0;
                        if(!empty($toners)) {
                            foreach($toners as $t) {
                                if($t->stock >= $t->min_stock) $normalCount++;
                            }
                        }
                        echo $normalCount;
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Low Stock</p>
                    <p class="font-semibold">
                        <?php
                        $lowCount = 0;
                        if(!empty($toners)) {
                            foreach($toners as $t) {
                                if($t->stock < $t->min_stock) $lowCount++;
                            }
                        }
                        echo $lowCount;
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-print text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Printer Types</p>
                    <p class="font-semibold">
                        <?php
                        $printerTypes = [];
                        if(!empty($toners)) {
                            foreach($toners as $t) {
                                if(!in_array($t->printer_type, $printerTypes)) {
                                    $printerTypes[] = $t->printer_type;
                                }
                            }
                        }
                        echo count($printerTypes);
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center active" data-filter="all">
                <i class="fas fa-layer-group text-blue-400 mr-2"></i>
                All Toners
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="normal">
                <i class="fas fa-check-circle text-green-400 mr-2"></i>
                Normal Stock
            </button>
            <button class="filter-btn glass-card rounded-lg px-4 py-2 text-sm flex items-center" data-filter="low">
                <i class="fas fa-exclamation-triangle text-red-400 mr-2"></i>
                Low Stock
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

        <!-- Toner Table -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">No.</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Toner Details</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Model</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Printer Information</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Stock Status</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Price</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700" id="tonerTableBody">
                    <?php if(!empty($toners)): $i=1; foreach($toners as $t): ?>
                    <?php $isLowStock = $t->stock < $t->min_stock; ?>
                    <tr class="table-row stagger-item fade-in <?= $isLowStock ? 'toner-low' : 'toner-normal' ?>" data-status="<?= $isLowStock ? 'low' : 'normal' ?>">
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
                                    <i class="fas fa-tint text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold"><?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?></h4>
                                    <p class="text-xs text-gray-400 mt-1">Toner Cartridge</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if(!empty($t->serial_number)): ?>
                                <div class="serial-number-badge">
                                    <i class="fas fa-barcode mr-1"></i>
                                    <?= htmlspecialchars($t->serial_number, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-500 text-sm italic">No Serial</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <div class="flex items-center">
                                    <i class="fas fa-print text-gray-400 mr-2 text-xs"></i>
                                    <span class="text-sm"><?= htmlspecialchars($t->printer_type, ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <span class="stock-indicator <?= $isLowStock ? 'stock-low' : 'stock-normal' ?>"></span>
                                    <span class="text-sm font-medium <?= $isLowStock ? 'text-red-400' : 'text-green-400' ?>">
                                        <?= $t->stock ?> units
                                    </span>
                                </div>
                                <div class="text-xs text-gray-400">
                                    Min: <?= $t->min_stock ?> units
                                </div>
                                <div>
                                    <span class="status-badge <?= $isLowStock ? 'status-low' : 'status-normal' ?>">
                                        <i class="fas <?= $isLowStock ? 'fa-exclamation-triangle' : 'fa-check-circle' ?> mr-1"></i>
                                        <?= $isLowStock ? 'Low Stock' : 'Normal' ?>
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="price-tag">
                                <i class="fas fa-tag mr-1 text-blue-400"></i>
                                Rp <?= number_format($t->price, 0, ',', '.') ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center space-x-2">
                                <button 
                                    onclick="openEditModal(
                                        <?= $t->id ?>, 
                                        '<?= htmlspecialchars($t->name, ENT_QUOTES) ?>', 
                                        '<?= htmlspecialchars($t->serial_number ?? '', ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t->printer_type, ENT_QUOTES) ?>', 
                                        <?= $t->stock ?>,
                                        <?= $t->min_stock ?>,
                                        <?= $t->price ?>
                                    )" 
                                    class="btn-warning text-gray-900 px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>
                                <button 
                                    onclick="confirmDelete(<?= $t->id ?>, '<?= htmlspecialchars($t->name, ENT_QUOTES) ?>')" 
                                    class="btn-danger text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-tint text-4xl mb-3 opacity-50"></i>
                                <h3 class="text-lg font-medium">No toner data available</h3>
                                <p class="mt-1">Add your first toner to get started</p>
                                <button onclick="openAddModal()" class="btn-primary mt-4 px-4 py-2 rounded-lg text-white">
                                    <i class="fas fa-plus mr-2"></i> Add First Toner
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="floating-action-btn" onclick="openAddModal()">
    <i class="fas fa-plus"></i>
</div>

<!-- ================= Modals ================= -->

<!-- Add Multiple Toners Modal -->
<div id="addModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Add Multiple Toners</h2>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('master/add_multiple_toners') ?>" method="post" class="space-y-6">
            
            <!-- Items Container -->
            <div id="itemsContainer">
                <!-- Item 1 (Initial) -->
                <div class="item-row" data-item="1">
                    <div class="item-row-header">
                        <h3 class="font-semibold text-blue-300">
                            <i class="fas fa-tint mr-2"></i>Toner #<span class="item-number">1</span>
                        </h3>
                        <button type="button" onclick="removeItem(1)" class="remove-item-btn" style="display: none;">
                            <i class="fas fa-trash mr-1"></i> Remove
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Printer Type -->
                        <div class="form-group-enhanced">
                            <label class="form-label-enhanced">Printer Type *</label>
                            <div class="select-wrapper flex items-center">
                                <i class="fas fa-print form-icon-enhanced icon-printer"></i>
                                <select name="items[0][printer_type]" class="role-select" required>
                                    <option value="">Select Printer Type</option>
                                    <?php foreach($printer_types as $type): ?>
                                        <?php if(isset($type->is_active) && $type->is_active == 1): ?>
                                        <option value="<?= htmlspecialchars($type->printer_type) ?>">
                                            <?= htmlspecialchars($type->printer_type) ?>
                                        </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Toner Name -->
                        <div class="form-group-enhanced">
                            <label class="form-label-enhanced">Toner color *</label>
                            <div class="search-box flex items-center">
                                <i class="fas fa-tint form-icon-enhanced icon-toner"></i>
                                <input type="text" name="items[0][name]" 
                                       class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                                       placeholder="e.g., EPSON L120-Black" required>
                            </div>
                        </div>
                        
                        <!--Model -->
                        <div class="form-group-enhanced">
                            <label class="form-label-enhanced">Model *</label>
                            <div class="search-box flex items-center">
                                <i class="fas fa-barcode form-icon-enhanced icon-barcode"></i>
                                <input type="text" name="items[0][serial_number]" 
                                       class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                                       placeholder="Enter Model" required>
                            </div>
                        </div>
                        
                        
                        
                        <!-- Stock -->
                        <div class="form-group-enhanced">
                            <label class="form-label-enhanced">Initial Stock *</label>
                            <div class="search-box flex items-center">
                                <i class="fas fa-boxes form-icon-enhanced icon-stock"></i>
                                <input type="number" name="items[0][stock]" min="0" value="0" 
                                       class="w-full bg-transparent border-none outline-none text-gray-200" required>
                            </div>
                        </div>
                        
                        <!-- Min Stock -->
                        <div class="form-group-enhanced">
                            <label class="form-label-enhanced">Minimum Stock *</label>
                            <div class="search-box flex items-center">
                                <i class="fas fa-exclamation-triangle form-icon-enhanced icon-warning"></i>
                                <input type="number" name="items[0][min_stock]" min="0" value="0" 
                                       class="w-full bg-transparent border-none outline-none text-gray-200" required>
                            </div>
                        </div>
                        
                        <!-- Price -->
                        <div class="form-group-enhanced md:col-span-2">
                            <label class="form-label-enhanced">Price (Rp) *</label>
                            <div class="search-box flex items-center">
                                <i class="fas fa-tag form-icon-enhanced icon-price"></i>
                                <input type="number" name="items[0][price]" min="0" value="0" step="1000" 
                                       class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                                       placeholder="Unit price" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add More Button -->
            <div class="text-center">
                <button type="button" onclick="addMoreItem()" class="add-more-btn">
                    <i class="fas fa-plus-circle"></i>
                    Add More Toner
                </button>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="closeAddModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-save mr-2"></i> Add All Toners
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Toner Modal - Stock TIDAK BISA diubah -->
<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Edit Toner</h2>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="editForm" method="post" class="space-y-6">
            <input type="hidden" name="id" id="edit_id">
            
            <!-- Toner Name -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Toner Name *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-tint form-icon-enhanced icon-toner"></i>
                    <input type="text" name="name" id="edit_name" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Serial Number -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Serial Number *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-barcode form-icon-enhanced icon-barcode"></i>
                    <input type="text" name="serial_number" id="edit_serial_number" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Printer Type -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer Type *</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-print form-icon-enhanced icon-printer"></i>
                    <select name="printer_type" id="edit_printer_type" class="role-select" required>
                        <option value="">Select Printer Type</option>
                        <?php foreach($printer_types as $type): ?>
                            <?php if(isset($type->is_active) && $type->is_active == 1): ?>
                            <option value="<?= htmlspecialchars($type->printer_type) ?>">
                                <?= htmlspecialchars($type->printer_type) ?>
                            </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <!-- Stock Information -->
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Stock *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-boxes form-icon-enhanced icon-stock"></i>
                        <input type="number" name="stock" id="edit_stock" min="0" 
                               class="w-full bg-transparent border-none outline-none text-gray-200 readonly-field" 
                               readonly
                               disabled
                               required>
                    </div>
                    <p class="mt-1 text-xs text-gray-400 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        Stock cannot be changed directly
                    </p>
                </div>
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Minimum Stock *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-exclamation-triangle form-icon-enhanced icon-warning"></i>
                        <input type="number" name="min_stock" id="edit_min_stock" min="0" 
                               class="w-full bg-transparent border-none outline-none text-gray-200" required>
                    </div>
                </div>
            </div>
            
            <!-- Price -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Price (Rp) *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-tag form-icon-enhanced icon-price"></i>
                    <input type="number" name="price" id="edit_price" min="0" step="1000" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeEditModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-warning px-6 py-3 rounded-xl text-gray-900 font-semibold transition-all flex items-center">
                    <i class="fas fa-edit mr-2"></i> Update Toner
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
            <a id="deleteConfirmBtn" href="#" 
               class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Permanently
            </a>
        </div>
    </div>
</div>

<script>
let itemCounter = 1;

// Generate printer type options for dynamic forms
const printerTypeOptions = `<?php 
    $options = '<option value="">Select Printer Type</option>';
    foreach($printer_types as $type) {
        if(isset($type->is_active) && $type->is_active == 1) {
            $options .= '<option value="' . htmlspecialchars($type->printer_type) . '">' . htmlspecialchars($type->printer_type) . '</option>';
        }
    }
    echo $options;
?>`;

// Modal Functions
function openAddModal() {
    document.getElementById('addModal').classList.add('active');
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('active');
    // Reset form
    itemCounter = 1;
    document.getElementById('itemsContainer').innerHTML = getItemHTML(0, true);
}

function openEditModal(id, name, serialNumber, printerType, stock, minStock, price) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_serial_number').value = serialNumber;
    document.getElementById('edit_printer_type').value = printerType;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_min_stock').value = minStock;
    document.getElementById('edit_price').value = price;
    document.getElementById('editForm').action = "<?= site_url('master/edit_toner/') ?>" + id;
    document.getElementById('editModal').classList.add('active');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('active');
}

function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteConfirmBtn').href = "<?= site_url('master/delete_toner/') ?>" + id;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

// Add more item functionality
function addMoreItem() {
    const container = document.getElementById('itemsContainer');
    const newItemHTML = getItemHTML(itemCounter, false);
    container.insertAdjacentHTML('beforeend', newItemHTML);
    itemCounter++;
    updateRemoveButtons();
}

function getItemHTML(index, isFirst) {
    return `
        <div class="item-row fade-in" data-item="${index + 1}">
            <div class="item-row-header">
                <h3 class="font-semibold text-blue-300">
                    <i class="fas fa-tint mr-2"></i>Toner #<span class="item-number">${index + 1}</span>
                </h3>
                <button type="button" onclick="removeItem(${index + 1})" class="remove-item-btn" style="${isFirst ? 'display: none;' : ''}">
                    <i class="fas fa-trash mr-1"></i> Remove
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Toner Name *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tint form-icon-enhanced icon-toner"></i>
                        <input type="text" name="items[${index}][name]" 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                               placeholder="e.g., EPSON L120-Black" required>
                    </div>
                </div>
                
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Serial Number *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-barcode form-icon-enhanced icon-barcode"></i>
                        <input type="text" name="items[${index}][serial_number]" 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                               placeholder="Enter Serial Number" required>
                    </div>
                </div>
                
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Printer Type *</label>
                    <div class="select-wrapper flex items-center">
                        <i class="fas fa-print form-icon-enhanced icon-printer"></i>
                        <select name="items[${index}][printer_type]" class="role-select" required>
                            ${printerTypeOptions}
                        </select>
                    </div>
                </div>
                
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Initial Stock *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-boxes form-icon-enhanced icon-stock"></i>
                        <input type="number" name="items[${index}][stock]" min="0" value="0" 
                               class="w-full bg-transparent border-none outline-none text-gray-200" required>
                    </div>
                </div>
                
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Minimum Stock *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-exclamation-triangle form-icon-enhanced icon-warning"></i>
                        <input type="number" name="items[${index}][min_stock]" min="0" value="0" 
                               class="w-full bg-transparent border-none outline-none text-gray-200" required>
                    </div>
                </div>
                
                <div class="form-group-enhanced md:col-span-2">
                    <label class="form-label-enhanced">Price (Rp) *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag form-icon-enhanced icon-price"></i>
                        <input type="number" name="items[${index}][price]" min="0" value="0" step="1000" 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                               placeholder="Unit price" required>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function removeItem(itemNumber) {
    const items = document.querySelectorAll('.item-row');
    if(items.length > 1) {
        const itemToRemove = document.querySelector(`[data-item="${itemNumber}"]`);
        if(itemToRemove) {
            itemToRemove.remove();
            updateItemNumbers();
            updateRemoveButtons();
        }
    }
}

function updateItemNumbers() {
    const items = document.querySelectorAll('.item-row');
    items.forEach((item, index) => {
        item.setAttribute('data-item', index + 1);
        const numberSpan = item.querySelector('.item-number');
        if(numberSpan) {
            numberSpan.textContent = index + 1;
        }
    });
}

function updateRemoveButtons() {
    const items = document.querySelectorAll('.item-row');
    const removeButtons = document.querySelectorAll('.remove-item-btn');
    
    if(items.length <= 1) {
        removeButtons.forEach(btn => btn.style.display = 'none');
    } else {
        removeButtons.forEach(btn => btn.style.display = 'inline-flex');
    }
}

// Close modals when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target == addModal) {
        closeAddModal();
    }
    if (event.target == editModal) {
        closeEditModal();
    }
    if (event.target == deleteModal) {
        closeDeleteModal();
    }
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddModal();
        closeEditModal();
        closeDeleteModal();
    }
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tonerTableBody tr');
    
    rows.forEach(row => {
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
        const rows = document.querySelectorAll('#tonerTableBody tr');
        rows.forEach(row => {
            if (filter === 'all') {
                row.style.display = '';
            } else {
                const status = row.getAttribute('data-status');
                if (status === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    });
});

// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animationDelay = item.style.animationDelay;
        item.classList.add('fade-in');
    });
});
</script>

</body>
</html>