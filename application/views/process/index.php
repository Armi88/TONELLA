<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toner Process</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
    --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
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
    max-width: 700px;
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

/* Readonly Input Styling */
.form-input-readonly {
    background: rgba(15, 23, 42, 0.95) !important;
    border: 2px solid rgba(59, 130, 246, 0.3) !important;
    color: #f8fafc !important;
    cursor: not-allowed;
    opacity: 0.8;
}

.form-input-readonly:focus {
    background: rgba(15, 23, 42, 0.95) !important;
    border-color: rgba(59, 130, 246, 0.3) !important;
    box-shadow: none !important;
}

/* PERBAIKAN: Warna ikon yang lebih variatif dan menarik */
.form-icon-enhanced {
    z-index: 10;
    margin-right: 12px;
    font-size: 1rem;
}

.icon-date {
    color: #3b82f6 !important;
}

.icon-user {
    color: #10b981 !important;
}

.icon-printer {
    color: #8b5cf6 !important;
}

.icon-ink {
    color: #ef4444 !important;
}

.icon-quantity {
    color: #f59e0b !important;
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

/* PERBAIKAN: Floating Action Button */
.floating-action-btn {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    width: auto;
    height: 60px;
    border-radius: 30px;
    background: var(--primary-gradient);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 1rem;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    cursor: pointer;
    z-index: 100;
    transition: all 0.3s ease;
    padding: 0 24px;
    font-weight: 600;
    gap: 8px;
}

.floating-action-btn:hover {
    transform: translateY(-3px);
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

/* Table styling */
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
        height: 50px;
        padding: 0 20px;
        font-size: 0.9rem;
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

/* Ink row styling */
.ink-row {
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.ink-row:hover {
    border-color: rgba(59, 130, 246, 0.3);
    background: rgba(30, 41, 59, 0.7);
}

.quantity-input {
    background: rgba(15, 23, 42, 0.9);
    border: 2px solid rgba(59, 130, 246, 0.4);
    border-radius: 8px;
    padding: 8px 12px;
    color: #f8fafc;
    font-weight: 500;
    transition: all 0.3s ease;
}

.quantity-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    outline: none;
}

/* GRAND TOTAL STYLING - UPDATED */
.grand-total-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.grand-total-amount {
    font-size: 3rem;
    font-weight: 700;
    letter-spacing: -1px;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

.period-select {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 0.75rem 1rem;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    min-width: 250px;
}

.period-select:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
}

.period-select option {
    background: #374151;
    color: white;
    padding: 12px;
}

.period-breakdown {
    background: rgba(30, 41, 59, 0.8);
    padding: 1.5rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.grand-total-label {
    font-size: 1.1rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .grand-total-amount {
        font-size: 2rem !important;
    }
    
    .period-breakdown {
        padding: 1rem !important;
    }
    
    .period-select {
        min-width: 200px;
        width: 100%;
    }
    
    .grand-total-section {
        padding: 1.5rem;
    }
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
                <h1 class="text-3xl font-bold text-gradient">Toner Process Management</h1>
                <p class="text-gray-400 mt-2">Track and manage all toner replacement processes</p>
            </div>
            
            <!-- Search and Stats -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="search-box rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" placeholder="Search process..." class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400">
                </div>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-history text-blue-400 mr-2"></i>
                    <span class="text-sm">Total: <?= count($processes) ?> processes</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-print text-blue-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Printers</p>
                    <p class="font-semibold"><?= count($printers) ?></p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-tint text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Toner Types</p>
                    <p class="font-semibold"><?= count($inks) ?></p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-users text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Personnel</p>
                    <p class="font-semibold"><?= count($personnel) ?></p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-sync-alt text-yellow-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">This Month</p>
                    <p class="font-semibold">
                        <?php
                        $currentMonth = date('Y-m');
                        $monthCount = 0;
                        if(!empty($processes)) {
                            foreach($processes as $p) {
                                if(strpos($p->date, $currentMonth) === 0) {
                                    $monthCount++;
                                }
                            }
                        }
                        echo $monthCount;
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- ================= GRAND TOTAL SECTION - UPDATED ================= -->
        <?php if ($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'super_admin'): ?>
        <div class="grand-total-section">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-medium flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        Grand Total
                    </h3>
                    <p class="text-sm text-gray-400">
                        <?php if (isset($grand_total_data)): ?>
                            <?php if ($grand_total_data['mode'] === 'verified'): ?>
                                <span class="text-green-400">
                                    <i class="fas fa-check-circle"></i>
                                    Data dari Monthly Report Verified
                                </span>
                            <?php elseif ($grand_total_data['mode'] === 'live'): ?>
                                <span class="text-yellow-400">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Data Live (Belum Verified) - Nilai dapat berubah
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400">
                                    Pilih periode untuk melihat Grand Total
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Period Selector -->
                <select class="period-select" onchange="window.location.href='<?= site_url('process') ?>?period='+this.value">
                    <option value="">-- Pilih Periode --</option>
                    <?php if (isset($periods) && !empty($periods)): ?>
                        <?php foreach ($periods as $period): ?>
                            <option value="<?= $period['from_date'] ?> - <?= $period['to_date'] ?>"
                                    <?= (isset($selected_period) && $selected_period === $period['from_date'].' - '.$period['to_date']) ? 'selected' : '' ?>>
                                <?= $period['display'] ?> 
                                <?= $period['is_verified'] ? '✓ Verified' : '(Pending)' ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Grand Total Display -->
            <div class="text-center">
                <?php if (isset($grand_total_data) && $grand_total_data['grand_total'] > 0): ?>
                    <div class="grand-total-label">
                        <?php 
                        if (isset($grand_total_data['from_date'])) {
                            echo date('F Y', strtotime($grand_total_data['from_date']));
                        }
                        ?>
                    </div>
                    
                    <div class="grand-total-amount">
                        Rp <?= number_format($grand_total_data['grand_total'], 0, ',', '.') ?>
                    </div>

                    <!-- Breakdown Details -->
                    <?php if (isset($grand_total_data['breakdown'])): ?>
                    <div class="period-breakdown mt-4">
                        <h4 class="text-sm font-medium mb-3 text-gray-400">Breakdown:</h4>
                        
                        <?php $breakdown = $grand_total_data['breakdown']; ?>
                        
                        <!-- Section I: Rental -->
                        <div class="mb-3">
                            <div class="text-xs text-gray-500 mb-2">Section I - Rental:</div>
                            <?php if (isset($breakdown['section_1'])): ?>
                                <div class="space-y-1 text-sm">
                                    <div class="flex justify-between">
                                        <span>Printer:</span>
                                        <span>Rp <?= number_format($breakdown['section_1']['printer_total'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Personnel:</span>
                                        <span>Rp <?= number_format($breakdown['section_1']['personnel_total'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Vehicle:</span>
                                        <span>Rp <?= number_format($breakdown['section_1']['vehicle_total'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between font-medium border-t border-gray-700 pt-1">
                                        <span>Subtotal I:</span>
                                        <span>Rp <?= number_format($breakdown['section_1']['subtotal'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Section II: Toner/Ink -->
                        <div class="mb-3">
                            <div class="text-xs text-gray-500 mb-2">Section II - Toner/Ink:</div>
                            <?php if (isset($breakdown['section_2'])): ?>
                                <div class="space-y-1 text-sm">
                                    <div class="flex justify-between">
                                        <span>Ink Cost:</span>
                                        <span>Rp <?= number_format($breakdown['section_2']['ink_total'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between font-medium border-t border-gray-700 pt-1">
                                        <span>Subtotal II:</span>
                                        <span>Rp <?= number_format($breakdown['section_2']['subtotal'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Grand Total Calculation -->
                        <div class="border-t-2 border-gray-600 pt-2 mt-2">
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Total Harga I + II:</span>
                                    <span>Rp <?= number_format($breakdown['total_harga'], 0, ',', '.') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>DPP Nilai Lain :</span>
                                    <span>Rp <?= number_format($breakdown['dpp_lain'], 0, ',', '.') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>PPN 12%:</span>
                                    <span>Rp <?= number_format($breakdown['ppn'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- No data / No period selected -->
                    <div class="text-gray-400 py-8">
                        <i class="fas fa-info-circle text-4xl mb-3"></i>
                        <p><?= isset($grand_total_data['message']) ? $grand_total_data['message'] : 'Pilih periode untuk melihat Grand Total' ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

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

        <!-- Toner Process Table -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">No.</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Date</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Printer</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Type</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Location</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Serial No.</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">IP Address</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Toner</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Qty</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Personel</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700" id="processTableBody">
                    <?php if(!empty($processes)): $i=1; foreach($processes as $p): ?>
                    <tr class="table-row stagger-item fade-in">
                        <td class="px-6 py-4 whitespace-nowrap"><?= $i++ ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-day text-blue-400 mr-2"></i>
                                <?= htmlspecialchars($p->date ?? '-') ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-print text-purple-400 mr-2"></i>
                                <?= htmlspecialchars($p->printer_name ?? '-') ?>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?= htmlspecialchars($p->printer_type ?? '-') ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-red-400 mr-2"></i>
                                <?= htmlspecialchars($p->printer_location ?? '-') ?>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?= htmlspecialchars($p->printer_serial ?? '-') ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-network-wired text-green-400 mr-2"></i>
                                <?= htmlspecialchars($p->printer_ip ?? '-') ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-tint text-blue-300 mr-2"></i>
                                <?= htmlspecialchars($p->ink_name) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-500/20 text-blue-300 text-sm font-medium">
                                <?= htmlspecialchars($p->qty) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-user text-yellow-400 mr-2"></i>
                                <?= htmlspecialchars($p->personel ?? '-') ?>
                            </div>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button onclick="confirmDelete(<?= $p->id ?>)" 
                                    class="btn-danger text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="11" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                                <h3 class="text-lg font-medium">No process data available</h3>
                                <p class="mt-1">Add your first toner process to get started</p>
                                <button onclick="openAddModal()" class="btn-primary mt-4 px-4 py-2 rounded-lg text-white">
                                    <i class="fas fa-plus mr-2"></i> Add First Process
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Floating Action Button -->
<div class="floating-action-btn" onclick="openAddModal()">
    <i class="fas fa-plus"></i>
    <span>Add</span>
</div>

<!-- ================= Modals ================= -->

<!-- Add Process Modal -->
<div id="addModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Add Toner Process</h2>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('process/add') ?>" method="post" class="space-y-6" id="processForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Date -->
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Date</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-calendar form-icon-enhanced icon-date"></i>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" 
                               class="w-full bg-transparent border-none outline-none text-gray-200" required>
                    </div>
                </div>
                
                <!-- Personnel -->
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">Personnel (Teknisi)</label>
                    
                    <?php if(isset($current_user_role) && $current_user_role == 'user'): ?>
                        <!-- UNTUK USER BIASA: Readonly, hanya nama mereka sendiri -->
                        <div class="search-box flex items-center" style="background: rgba(15, 23, 42, 0.95); border: 2px solid rgba(59, 130, 246, 0.3);">
                            <i class="fas fa-user form-icon-enhanced icon-user"></i>
                            <input type="text" 
                                name="personel" 
                                value="<?= htmlspecialchars($current_user_name) ?>" 
                                class="w-full bg-transparent border-none outline-none text-gray-200 font-medium"
                                readonly required>
                            <i class="fas fa-lock text-gray-500 ml-2" title="Tidak dapat diubah"></i>
                        </div>
                        <p class="form-help-text">
                            <i class="fas fa-info-circle mr-1"></i>
                            Anda login sebagai: <?= htmlspecialchars($current_user_name) ?>
                        </p>
                    <?php else: ?>
                        <!-- UNTUK ADMIN/SUPER_ADMIN: Dropdown normal -->
                        <div class="select-wrapper flex items-center">
                            <i class="fas fa-user form-icon-enhanced icon-user"></i>
                            <select name="personel" class="role-select" required>
                                <option value="">-- Select Personnel --</option>
                                <?php foreach($personnel as $p): ?>
                                <option value="<?= htmlspecialchars($p->name) ?>">
                                    <?= htmlspecialchars($p->name) ?> - <?= htmlspecialchars($p->phone) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="form-help-text">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pilih teknisi yang melakukan penggantian toner
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Printer Type -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer Type</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-print form-icon-enhanced icon-printer"></i>
                    <select name="printer_type" id="printerTypeSelect" class="role-select" required>
                        <option value="">-- Select Printer Type --</option>
                        <?php foreach($printer_types as $type): ?>
                        <option value="<?= htmlspecialchars($type->printer_type) ?>">
                            <?= htmlspecialchars($type->printer_type) ?> (<?= $type->toner_count ?> toners)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="form-help-text">
                    <i class="fas fa-info-circle mr-1"></i>
                    Select printer type first to load available toners
                </p>
            </div>

            <!-- Printer Selection -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer Lokasi</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-print form-icon-enhanced icon-printer"></i>
                    <select name="printer_id" id="printerSelect" class="role-select" required>
                        <option value="">-- Select Printer --</option>
                        <?php foreach($printers as $pr): ?>
                        <option value="<?= $pr->id ?>" data-type="<?= htmlspecialchars($pr->type) ?>">
                            <?= htmlspecialchars($pr->printer_id.' - '.$pr->type.' - '.$pr->location) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Ink Details -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Toner Details</label>
                <div id="inkList">
                    <div class="ink-row" data-row="0">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label-enhanced">Toner Type</label>
                                <div class="select-wrapper flex items-center">
                                    <i class="fas fa-tint form-icon-enhanced icon-ink"></i>
                                    <select name="ink_id[]" class="role-select toner-select" required disabled>
                                        <option value="">-- Select Printer Type First --</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label-enhanced">Quantity</label>
                                <div class="search-box flex items-center">
                                    <i class="fas fa-hashtag form-icon-enhanced icon-quantity"></i>
                                    <input type="number" name="qty[]" value="1" min="1" 
                                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="addInkRow()" id="addMoreBtn" disabled
                        class="text-sm text-blue-400 hover:text-blue-300 flex items-center mt-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-plus-circle mr-2"></i> Add More Toner
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeAddModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-save mr-2"></i> Save Process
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
        
        <p class="mb-6 text-gray-300">Are you sure you want to delete this toner process? All associated data will be permanently removed.</p>
        
        <div class="flex justify-end space-x-3">
            <button onclick="closeDeleteModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <a id="confirmDeleteBtn" 
               href="#" 
               class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Permanently
            </a>
        </div>
    </div>
</div>

<script>
// Global variable untuk menyimpan data toner
let currentTonerData = [];

// Modal Functions
function openAddModal() {
    document.getElementById('addModal').classList.add('active');
    resetForm();
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('active');
    resetForm();
}

function resetForm() {
    document.getElementById('processForm').reset();
    currentTonerData = [];
    
    // Reset ink list ke satu row
    const inkList = document.getElementById('inkList');
    inkList.innerHTML = `
        <div class="ink-row" data-row="0">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label-enhanced">Toner Type</label>
                    <div class="select-wrapper flex items-center">
                        <i class="fas fa-tint form-icon-enhanced icon-ink"></i>
                        <select name="ink_id[]" class="role-select toner-select" required disabled>
                            <option value="">-- Select Printer Type First --</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Quantity</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-hashtag form-icon-enhanced icon-quantity"></i>
                        <input type="number" name="qty[]" value="1" min="1" 
                               class="w-full bg-transparent border-none outline-none text-gray-200" required>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Reset printer selection
    const printerSelect = document.getElementById('printerSelect');
    const printerOptions = printerSelect.querySelectorAll('option');
    printerOptions.forEach(option => {
        option.style.display = '';
    });
    
    // Disable add more button
    document.getElementById('addMoreBtn').disabled = true;
}

// Event listener untuk perubahan printer type
document.addEventListener('DOMContentLoaded', function() {
    const printerTypeSelect = document.getElementById('printerTypeSelect');
    const printerSelect = document.getElementById('printerSelect');
    
    // Filter printer berdasarkan type yang dipilih
    printerTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        
        // Filter printer options
        const printerOptions = printerSelect.querySelectorAll('option');
        printerOptions.forEach(option => {
            if (option.value === '' || option.getAttribute('data-type') === selectedType) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
        
        // Reset printer selection
        printerSelect.value = '';
        
        if (!selectedType) {
            updateTonerDropdowns([]);
            document.getElementById('addMoreBtn').disabled = true;
            return;
        }
        
        // Show loading state
        showLoadingState();
        
        // AJAX request untuk mendapatkan toner berdasarkan printer type
        fetch('<?= site_url("process/get_toner_by_printer_type") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'printer_type=' + encodeURIComponent(selectedType)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentTonerData = data.toners;
                updateTonerDropdowns(data.toners);
                document.getElementById('addMoreBtn').disabled = false;
            } else {
                showError(data.message || 'No toner available for this printer type');
                updateTonerDropdowns([]);
                document.getElementById('addMoreBtn').disabled = true;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Failed to load toner data. Please try again.');
            updateTonerDropdowns([]);
            document.getElementById('addMoreBtn').disabled = true;
        });
    });
});

function showLoadingState() {
    const tonerSelects = document.querySelectorAll('.toner-select');
    tonerSelects.forEach(select => {
        select.disabled = true;
        select.innerHTML = '<option value="">Loading toners...</option>';
    });
}

function updateTonerDropdowns(toners) {
    const tonerSelects = document.querySelectorAll('.toner-select');
    
    tonerSelects.forEach(select => {
        // Clear existing options
        select.innerHTML = '';
        
        if (toners.length === 0) {
            select.innerHTML = '<option value="">No toner available</option>';
            select.disabled = true;
        } else {
            // Add default option
            select.innerHTML = '<option value="">-- Select Toner --</option>';
            
            // Add toner options
            toners.forEach(toner => {
                const option = document.createElement('option');
                option.value = toner.id;
                option.textContent = toner.display_text;
                option.dataset.stock = toner.stock;
                option.dataset.price = toner.price;
                
                // Disable jika stock habis
                if (toner.stock <= 0) {
                    option.disabled = true;
                    option.textContent += ' - OUT OF STOCK';
                }
                
                select.appendChild(option);
            });
            
            select.disabled = false;
        }
    });
}

function showError(message) {
    // Buat temporary alert
    const alertDiv = document.createElement('div');
    alertDiv.className = 'mb-4 p-4 rounded-lg bg-red-900/50 border border-red-700 text-red-200 flex items-center fade-in';
    alertDiv.innerHTML = `
        <i class="fas fa-exclamation-circle mr-3 text-red-400"></i>
        ${message}
    `;
    
    const form = document.getElementById('processForm');
    form.insertBefore(alertDiv, form.firstChild);
    
    // Remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

let inkRowCounter = 1;

function addInkRow() {
    if (currentTonerData.length === 0) {
        showError('Please select a printer type first');
        return;
    }
    
    const html = `
    <div class="ink-row fade-in" data-row="${inkRowCounter}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label-enhanced">Toner Type</label>
                <div class="select-wrapper flex items-center">
                    <i class="fas fa-tint form-icon-enhanced icon-ink"></i>
                    <select name="ink_id[]" class="role-select toner-select" required>
                        <option value="">-- Select Toner --</option>
                        ${currentTonerData.map(toner => `
                            <option value="${toner.id}" ${toner.stock <= 0 ? 'disabled' : ''}>
                                ${toner.display_text}${toner.stock <= 0 ? ' - OUT OF STOCK' : ''}
                            </option>
                        `).join('')}
                    </select>
                </div>
            </div>
            <div>
                <label class="form-label-enhanced">Quantity</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-hashtag form-icon-enhanced icon-quantity"></i>
                    <input type="number" name="qty[]" value="1" min="1" 
                           class="w-full bg-transparent border-none outline-none text-gray-200" required>
                </div>
            </div>
        </div>
        <div class="flex justify-end mt-3">
            <button type="button" onclick="removeInkRow(this)" 
                    class="text-sm text-red-400 hover:text-red-300 flex items-center transition-colors">
                <i class="fas fa-trash mr-1"></i> Remove
            </button>
        </div>
    </div>`;
    
    document.getElementById('inkList').insertAdjacentHTML('beforeend', html);
    inkRowCounter++;
}

function removeInkRow(button) {
    button.closest('.ink-row').remove();
}

function confirmDelete(id) {
    document.getElementById('confirmDeleteBtn').href = '<?= site_url("process/delete") ?>/'+id;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target == addModal) {
        closeAddModal();
    }
    if (event.target == deleteModal) {
        closeDeleteModal();
    }
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddModal();
        closeDeleteModal();
    }
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#processTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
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

// Helper function to format number
function formatNumber(num) {
    if (!num && num !== 0) return '0';
    return parseFloat(num).toLocaleString('id-ID');
}
</script>

</body>
</html>