<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Data Management</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        --toner-gradient: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
        --normal-gradient: linear-gradient(135deg, #10b981 0%, #047857 100%);
        --lowstock-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --printer-gradient: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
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
        border-radius: 16px;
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

    .stats-card {
        position: relative;
        overflow: hidden;
    }

    .section-header {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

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

    .search-box {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        border-radius: 12px;
        padding: 12px 16px;
    }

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

    .form-label-enhanced {
        color: #e2e8f0 !important;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .toner-card {
        position: relative;
        overflow: hidden;
    }

    .price-badge {
        background: rgba(34, 197, 94, 0.2);
        border: 1px solid rgba(34, 197, 94, 0.3);
        color: #22c55e;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .text-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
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

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .modal-content {
            padding: 1.5rem;
            margin: 1rem;
            width: 95%;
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

    /* Enhanced card styles */
    .card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }

    .card-title {
        font-weight: 700;
        font-size: 1.125rem;
        color: #f8fafc;
        margin-bottom: 0.25rem;
    }

    .card-subtitle {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .card-info {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }

    .info-icon {
        width: 16px;
        text-align: center;
    }

    .info-text {
        color: #cbd5e1;
    }

    .card-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        flex: 1;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        transition: all 0.2s ease;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    /* Enhanced Personnel Card */
    .personnel-card {
        position: relative;
        overflow: hidden;
    }

    .personnel-icon {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .personnel-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .personnel-info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .personnel-info-label {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .personnel-info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .personnel-total-card {
        background: rgba(15, 23, 42, 0.6);
        border-radius: 8px;
        padding: 0.75rem;
        margin-top: 0.5rem;
        border-left: 3px solid #3b82f6;
    }

    .personnel-total-label {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .personnel-total-value {
        font-size: 1rem;
        font-weight: 700;
        color: #3b82f6;
    }

    /* Enhanced Vehicle Card */
    .vehicle-card {
        position: relative;
        overflow: hidden;
    }

    .vehicle-icon {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .vehicle-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .vehicle-info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .vehicle-info-label {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .vehicle-info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .vehicle-total-card {
        background: rgba(15, 23, 42, 0.6);
        border-radius: 8px;
        padding: 0.75rem;
        margin-top: 0.5rem;
        border-left: 3px solid #22c55e;
    }

    .vehicle-total-label {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .vehicle-total-value {
        font-size: 1rem;
        font-weight: 700;
        color: #22c55e;
    }

    /* Printer-specific enhancements */
    .printer-card {
        position: relative;
        overflow: hidden;
    }

    .printer-icon {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .printer-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .printer-info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .printer-info-label {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .printer-info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .printer-total-card {
        background: rgba(15, 23, 42, 0.6);
        border-radius: 8px;
        padding: 0.75rem;
        margin-top: 0.5rem;
        border-left: 3px solid #f59e0b;
    }

    .printer-total-label {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .printer-total-value {
        font-size: 1rem;
        font-weight: 700;
        color: #f59e0b;
    }

    .price-value {
        color: #22c55e;
    }

    .qty-value {
        color: #3b82f6;
    }

    .total-value {
        color: #f59e0b;
    }

    .divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 0.75rem 0;
    }

    /* Enhanced button styles for all cards */
    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        color: white;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        box-shadow: 0 8px 16px rgba(245, 158, 11, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
    }

    .btn-toggle {
        background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
        color: white;
    }

    .btn-toggle:hover {
        background: linear-gradient(135deg, #4b5563 0%, #6b7280 100%);
        box-shadow: 0 8px 16px rgba(107, 114, 128, 0.3);
    }

    /* Hidden Printer Card Styles */
    .hidden-printer-card {
        opacity: 0.5;
        filter: blur(1px);
        position: relative;
    }

    .hidden-printer-card:hover {
        opacity: 0.7;
        filter: blur(0.5px);
        transform: translateY(-3px);
    }

    .hidden-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(107, 114, 128, 0.9);
        color: #e5e7eb;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 10;
    }

    .btn-success {
        background: var(--success-gradient);
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
    }

    /* Modal Confirmation Styles */
    .confirmation-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }

    .confirmation-icon.warning {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
    }

    .confirmation-icon.danger {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .confirmation-icon.info {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .confirmation-title {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .confirmation-message {
        text-align: center;
        color: #cbd5e1;
        margin-bottom: 2rem;
        line-height: 1.5;
    }

    .confirmation-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .confirmation-actions button {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 120px;
    }

    .confirmation-actions button:hover {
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
                <h1 class="text-3xl font-bold text-gradient">Rental Data Management</h1>
                <p class="text-gray-400 mt-2">Manage personnel, vehicles, and printer rental data</p>
            </div>
            
            <!-- Search and Stats -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="search-box rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" placeholder="Search data..." class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400">
                </div>
            </div>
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

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="glass-card stats-card rounded-xl p-4 flex items-center stagger-item fade-in">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-users text-blue-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Personnel</p>
                    <p class="font-semibold"><?= $statistics['personnel_count'] ?></p>
                </div>
            </div>
            
            <div class="glass-card stats-card rounded-xl p-4 flex items-center stagger-item fade-in">
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-car text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Vehicles</p>
                    <p class="font-semibold"><?= $statistics['vehicle_count'] ?></p>
                </div>
            </div>
            
            <div class="glass-card stats-card rounded-xl p-4 flex items-center stagger-item fade-in">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-print text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Printers</p>
                    <p class="font-semibold"><?= $statistics['printer_count'] ?></p>
                </div>
            </div>
        </div>

        <!-- Personnel Section -->
        <div class="mb-8">
            <div class="section-header">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-users text-blue-400"></i>
                    Personnel Data
                </h2>
                <p class="text-sm text-gray-400 mt-1">Technical personnel for printer maintenance</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(!empty($personnel_data)): ?>
                    <?php foreach($personnel_data as $person): ?>
                    <div class="glass-card personnel-card p-5 stagger-item fade-in">
                        <div class="card-header">
                            <div class="flex items-center">
                                <div class="card-icon personnel-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h3 class="card-title"><?= htmlspecialchars($person->name) ?></h3>
                                    <p class="card-subtitle"><?= htmlspecialchars($person->description) ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="personnel-info-grid">
                            <div class="personnel-info-item">
                                <span class="personnel-info-label">Phone</span>
                                <span class="personnel-info-value"><?= htmlspecialchars($person->phone) ?></span>
                            </div>
                            <div class="personnel-info-item">
                                <span class="personnel-info-label">Harga Sewa</span>
                                <span class="personnel-info-value price-value">Rp <?= number_format($person->price, 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <!-- <div class="personnel-total-card">
                            <span class="personnel-total-label">Total Value</span>
                            <span class="personnel-total-value">Rp <?= number_format($person->price, 0, ',', '.') ?></span>
                        </div> -->
                        
                        <div class="card-actions mt-4">
                            <button onclick="editPersonnel(<?= $person->id ?>, '<?= addslashes($person->name) ?>', '<?= $person->phone ?>', <?= $person->price ?>)" 
                                    class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button onclick="confirmDeletePersonnel(<?= $person->id ?>, '<?= addslashes($person->name) ?>')" 
                                    class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-8 text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>No personnel data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Vehicle Section -->
        <div class="mb-8">
            <div class="section-header">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-car text-green-400"></i>
                    Vehicle Data
                </h2>
                <p class="text-sm text-gray-400 mt-1">Service vehicles for maintenance operations</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(!empty($vehicle_data)): ?>
                    <?php foreach($vehicle_data as $vehicle): ?>
                    <div class="glass-card vehicle-card p-5 stagger-item fade-in">
                        <div class="card-header">
                            <div class="flex items-center">
                                <div class="card-icon vehicle-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div>
                                    <h3 class="card-title"><?= htmlspecialchars($vehicle->name) ?></h3>
                                    <p class="card-subtitle"><?= htmlspecialchars($vehicle->description) ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="vehicle-info-grid">
                            <div class="vehicle-info-item">
                                <span class="vehicle-info-label">Type</span>
                                <span class="vehicle-info-value"><?= htmlspecialchars($vehicle->description) ?></span>
                            </div>
                            <div class="vehicle-info-item">
                                <span class="vehicle-info-label">Plate</span>
                                <span class="vehicle-info-value"><?= htmlspecialchars($vehicle->extra_info) ?></span>
                            </div>
                            <div class="vehicle-info-item">
                                <span class="vehicle-info-label">Harga Sewa</span>
                                <span class="vehicle-info-value price-value">Rp <?= number_format($vehicle->price, 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <!-- <div class="vehicle-total-card">
                            <span class="vehicle-total-label">Total Value</span>
                            <span class="vehicle-total-value">Rp <?= number_format($vehicle->price, 0, ',', '.') ?></span>
                        </div> -->
                        
                        <div class="card-actions mt-4">
                            <button onclick="editVehicle(<?= $vehicle->id ?>, '<?= addslashes($vehicle->name) ?>', '<?= addslashes($vehicle->description) ?>', '<?= addslashes($vehicle->extra_info) ?>', <?= $vehicle->price ?>)" 
                                    class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button onclick="confirmDeleteVehicle(<?= $vehicle->id ?>, '<?= addslashes($vehicle->name) ?>')" 
                                    class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-8 text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>No vehicle data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Printer Type Section -->
        <div class="mb-8">
            <div class="section-header">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <i class="fas fa-print text-blue-400"></i>
                            Active printer Type Data
                        </h2>
                        <p class="text-sm text-gray-400 mt-1">Manage printer types for rental</p>
                    </div>
                    <button onclick="openAddPrinterTypeModal()" class="btn-primary px-4 py-2 rounded-lg font-semibold">
                        <i class="fas fa-plus mr-2"></i> Add Printer Type
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(!empty($printer_types_data)): ?>
                    <?php foreach($printer_types_data as $printer_type): ?>
                    <?php if($printer_type->is_active == 1): ?>
                    <div class="glass-card printer-card p-5 stagger-item fade-in">
                        <div class="card-header">
                            <div class="flex items-center">
                                <div class="card-icon printer-icon">
                                    <i class="fas fa-print"></i>
                                </div>
                                <div>
                                    <h3 class="card-title"><?= htmlspecialchars($printer_type->printer_type) ?></h3>
                                    <p class="card-subtitle"><?= htmlspecialchars($printer_type->description) ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="printer-info-grid">
                            <div class="printer-info-item">
                                <span class="printer-info-label">Harga Sewa</span>
                                <span class="printer-info-value price-value">Rp <?= number_format($printer_type->price, 0, ',', '.') ?></span>
                            </div>
                            <div class="printer-info-item">
                                <span class="printer-info-label">Quantity</span>
                                <span class="printer-info-value qty-value"><?= $printer_type->qty ?> Unit</span>
                            </div>
                        </div>

                        <div class="printer-total-card">
                            <span class="printer-total-label">Total Value</span>
                            <span class="printer-total-value">Rp <?= number_format($printer_type->price * $printer_type->qty, 0, ',', '.') ?></span>
                        </div>
                        
                        <div class="card-actions mt-4">
                            <button onclick="editPrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>', '<?= addslashes($printer_type->description) ?>', <?= $printer_type->price ?>, <?= $printer_type->qty ?>, <?= $printer_type->is_active ?>)" 
                                    class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button onclick="confirmTogglePrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>', 'hide')" 
                                    class="btn-action btn-toggle">
                                <i class="fas fa-eye-slash"></i> Inactive
                            </button>
                            <?php 
                            // Only show delete button for superadmin (.IT or .itspr suffix)
                            $is_superadmin = false;
                            if(isset($username)) {
                                $is_superadmin = (strpos($username, '.IT') !== false || strpos($username, '.itspr') !== false);
                            } elseif(isset($user_data['username'])) {
                                $is_superadmin = (strpos($user_data['username'], '.IT') !== false || strpos($user_data['username'], '.itspr') !== false);
                            }
                            
                            if($is_superadmin): 
                            ?>
                            <button onclick="confirmDeletePrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>')" 
                                    class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-8 text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>No printer types available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Hidden Printer Types Section -->
        <?php 
        $hidden_printers = array_filter($printer_types_data, function($pt) {
            return $pt->is_active == 0;
        });

        if(!empty($hidden_printers)): ?>
        <div class="mb-8 mt-8">
            <div class="section-header">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-eye-slash text-gray-400"></i>
                    Inactive Printer Types
                </h2>
                <p class="text-sm text-gray-400 mt-1">These printers are hidden from rental list and reports</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach($hidden_printers as $printer_type): ?>
                <div class="glass-card printer-card p-5 stagger-item fade-in hidden-printer-card" style="position: relative;">
                    <!-- Badge Inactive -->
                    <div class="hidden-badge">
                        <i class="fas fa-eye-slash mr-1"></i> Inactive
                    </div>
                    
                    <div class="card-header">
                        <div class="flex items-center">
                            <div class="card-icon printer-icon" style="opacity: 0.5;">
                                <i class="fas fa-print"></i>
                            </div>
                            <div>
                                <h3 class="card-title"><?= htmlspecialchars($printer_type->printer_type) ?></h3>
                                <p class="card-subtitle text-gray-500"><?= htmlspecialchars($printer_type->description) ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="printer-info-grid">
                        <div class="printer-info-item">
                            <span class="printer-info-label">Price per Unit</span>
                            <span class="printer-info-value price-value">Rp <?= number_format($printer_type->price, 0, ',', '.') ?></span>
                        </div>
                        <div class="printer-info-item">
                            <span class="printer-info-label">Quantity</span>
                            <span class="printer-info-value qty-value"><?= $printer_type->qty ?> Unit</span>
                        </div>
                    </div>

                    <div class="printer-total-card">
                        <span class="printer-total-label">Total Value</span>
                        <span class="printer-total-value">Rp <?= number_format($printer_type->price * $printer_type->qty, 0, ',', '.') ?></span>
                    </div>
                    
                    <div class="card-actions mt-4">
                        <button onclick="editPrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>', '<?= addslashes($printer_type->description) ?>', <?= $printer_type->price ?>, <?= $printer_type->qty ?>, <?= $printer_type->is_active ?>)" 
                                class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="confirmTogglePrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>', 'show')" 
                                class="btn-action btn-success">
                            <i class="fas fa-eye"></i> Active
                        </button>
                        <?php 
                        // Only show delete button for superadmin (.IT or .itspr suffix)
                        $is_superadmin = false;
                        if(isset($username)) {
                            $is_superadmin = (strpos($username, '.IT') !== false || strpos($username, '.itspr') !== false);
                        } elseif(isset($user_data['username'])) {
                            $is_superadmin = (strpos($user_data['username'], '.IT') !== false || strpos($user_data['username'], '.itspr') !== false);
                        }
                        
                        if($is_superadmin): 
                        ?>
                        <button onclick="confirmDeletePrinterType(<?= $printer_type->id ?>, '<?= addslashes($printer_type->printer_type) ?>')" 
                                class="btn-action btn-delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODALS -->

<!-- Edit Personnel Modal -->
<div id="editPersonnelModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Edit Personnel</h2>
            <button onclick="closeEditPersonnelModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="editPersonnelForm" method="POST">
            <div class="space-y-4">
                <div>
                    <label class="form-label-enhanced">Name *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-user text-blue-400 mr-3"></i>
                        <input type="text" name="name" id="edit_personnel_name" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Phone *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-phone text-green-400 mr-3"></i>
                        <input type="text" name="phone" id="edit_personnel_phone" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Price (Rp) *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag text-yellow-400 mr-3"></i>
                        <input type="number" name="price" id="edit_personnel_price" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEditPersonnelModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-warning px-6 py-3 rounded-xl text-white font-semibold">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div id="editVehicleModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Edit Vehicle</h2>
            <button onclick="closeEditVehicleModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="editVehicleForm" method="POST">
            <div class="space-y-4">
                <div>
                    <label class="form-label-enhanced">Name *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-car text-green-400 mr-3"></i>
                        <input type="text" name="name" id="edit_vehicle_name" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Type *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag text-purple-400 mr-3"></i>
                        <input type="text" name="type" id="edit_vehicle_type" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Plate Number *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-id-card text-pink-400 mr-3"></i>
                        <input type="text" name="plate_number" id="edit_vehicle_plate" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
                <div>
                    <label class="form-label-enhanced">Price (Rp) *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag text-yellow-400 mr-3"></i>
                        <input type="number" name="price" id="edit_vehicle_price" required
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEditVehicleModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-warning px-6 py-3 rounded-xl text-white font-semibold">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Printer Type Modal - UPDATED -->
<div id="addPrinterTypeModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Add New Printer Type</h2>
            <button onclick="closeAddPrinterTypeModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('rental/add_printer_type') ?>" method="POST">
            <div class="space-y-4">
                <!-- Printer Type -->
                <div>
                    <label class="form-label-enhanced">Printer Type *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-print text-blue-400 mr-3"></i>
                        <input type="text" name="printer_type" required 
                               placeholder="Enter printer type (e.g., HP LaserJet Pro M404)"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- ✅ FIELD BARU: Description -->
                <div>
                    <label class="form-label-enhanced">Description *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-align-left text-purple-400 mr-3"></i>
                        <input type="text" name="description" required 
                               placeholder="Enter description (e.g., Sewa Printer HP LaserJet Pro M404)"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Description will be used in Master Data dropdown and Monthly Report
                    </p>
                </div>

                <!-- Rental Price -->
                <div>
                    <label class="form-label-enhanced">Rental Price (Rp) *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag text-green-400 mr-3"></i>
                        <input type="number" name="price" required
                               placeholder="Enter rental price per unit"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="form-label-enhanced">Quantity *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-boxes text-cyan-400 mr-3"></i>
                        <input type="number" name="qty" value="1" required
                               placeholder="Number of units"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- Active Status -->
                <div>
                    <label class="form-label-enhanced flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4">
                        <span>Active (Show in rental list)</span>
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeAddPrinterTypeModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-primary px-6 py-3 rounded-xl text-white font-semibold">
                    <i class="fas fa-plus mr-2"></i> Add Printer Type
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Printer Type Modal - UPDATED -->
<div id="editPrinterTypeModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Edit Printer Type</h2>
            <button onclick="closeEditPrinterTypeModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('rental/update_printer_type') ?>" method="POST" id="editPrinterTypeForm">
            <input type="hidden" name="id" id="edit_printer_type_id">
            
            <div class="space-y-4">
                <!-- Printer Type -->
                <div>
                    <label class="form-label-enhanced">Printer Type *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-print text-blue-400 mr-3"></i>
                        <input type="text" name="printer_type" id="edit_printer_type" required 
                               placeholder="Enter printer type"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- ✅ FIELD BARU: Description -->
                <div>
                    <label class="form-label-enhanced">Description *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-align-left text-purple-400 mr-3"></i>
                        <input type="text" name="description" id="edit_description" required 
                               placeholder="Enter description"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Description will be used in Master Data dropdown and Monthly Report
                    </p>
                </div>

                <!-- Rental Price -->
                <div>
                    <label class="form-label-enhanced">Rental Price (Rp) *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-tag text-green-400 mr-3"></i>
                        <input type="number" name="price" id="edit_price" required
                               placeholder="Enter rental price per unit"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="form-label-enhanced">Quantity *</label>
                    <div class="search-box flex items-center">
                        <i class="fas fa-boxes text-cyan-400 mr-3"></i>
                        <input type="number" name="qty" id="edit_qty" required
                               placeholder="Number of units"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400">
                    </div>
                </div>

                <!-- Active Status -->
                <div>
                    <label class="form-label-enhanced flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="w-4 h-4">
                        <span>Active (Show in rental list)</span>
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEditPrinterTypeModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-success px-6 py-3 rounded-xl text-white font-semibold">
                    <i class="fas fa-save mr-2"></i> Update Printer Type
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="modal-overlay">
    <div class="modal-content">
        <div class="confirmation-icon danger">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h2 class="confirmation-title">Confirm Deletion</h2>
        <p class="confirmation-message" id="deleteConfirmationMessage">
            Are you sure you want to delete this item? This action cannot be undone.
        </p>
        <div class="confirmation-actions">
            <button onclick="closeDeleteConfirmationModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <a id="deleteConfirmBtn" href="#" 
               class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete
            </a>
        </div>
    </div>
</div>

<!-- Toggle Confirmation Modal -->
<div id="toggleConfirmationModal" class="modal-overlay">
    <div class="modal-content">
        <div class="confirmation-icon info">
            <i class="fas fa-eye"></i>
        </div>
        <h2 class="confirmation-title" id="toggleConfirmationTitle">Confirm Action</h2>
        <p class="confirmation-message" id="toggleConfirmationMessage">
            Are you sure you want to perform this action?
        </p>
        <div class="confirmation-actions">
            <button onclick="closeToggleConfirmationModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <a id="toggleConfirmBtn" href="#" 
               class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-check mr-2"></i> Confirm
            </a>
        </div>
    </div>
</div>

<script>
// Personnel Functions
function editPersonnel(id, name, phone, price) {
    document.getElementById('editPersonnelModal').classList.add('active');
    document.getElementById('editPersonnelForm').action = '<?= site_url('rental/edit_personnel/') ?>' + id;
    document.getElementById('edit_personnel_name').value = name;
    document.getElementById('edit_personnel_phone').value = phone;
    document.getElementById('edit_personnel_price').value = price;
}

function closeEditPersonnelModal() {
    document.getElementById('editPersonnelModal').classList.remove('active');
}

function confirmDeletePersonnel(id, name) {
    document.getElementById('deleteConfirmationMessage').textContent = 
        'Are you sure you want to delete personnel: ' + name + '? This action cannot be undone.';
    document.getElementById('deleteConfirmBtn').href = '<?= site_url('rental/delete_personnel/') ?>' + id;
    document.getElementById('deleteConfirmationModal').classList.add('active');
}

// Vehicle Functions
function editVehicle(id, name, type, plate, price) {
    document.getElementById('editVehicleModal').classList.add('active');
    document.getElementById('editVehicleForm').action = '<?= site_url('rental/edit_vehicle/') ?>' + id;
    document.getElementById('edit_vehicle_name').value = name;
    document.getElementById('edit_vehicle_type').value = type;
    document.getElementById('edit_vehicle_plate').value = plate;
    document.getElementById('edit_vehicle_price').value = price;
}

function closeEditVehicleModal() {
    document.getElementById('editVehicleModal').classList.remove('active');
}

function confirmDeleteVehicle(id, name) {
    document.getElementById('deleteConfirmationMessage').textContent = 
        'Are you sure you want to delete vehicle: ' + name + '? This action cannot be undone.';
    document.getElementById('deleteConfirmBtn').href = '<?= site_url('rental/delete_vehicle/') ?>' + id;
    document.getElementById('deleteConfirmationModal').classList.add('active');
}

// Printer Type Functions
function openAddPrinterTypeModal() {
    document.getElementById('addPrinterTypeModal').classList.add('active');
}

function closeAddPrinterTypeModal() {
    document.getElementById('addPrinterTypeModal').classList.remove('active');
}

// ✅ FUNGSI YANG DIMODIFIKASI: editPrinterType sekarang menerima parameter description
function editPrinterType(id, printerType, description, price, qty, isActive = 1) {
    document.getElementById('edit_printer_type_id').value = id;
    document.getElementById('edit_printer_type').value = printerType;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_qty').value = qty;
    
    const activeCheckbox = document.getElementById('edit_is_active');
    if (isActive == 1) {
        activeCheckbox.checked = true;
    } else {
        activeCheckbox.checked = false;
    }
    
    document.getElementById('editPrinterTypeModal').classList.add('active');
}

function closeEditPrinterTypeModal() {
    document.getElementById('editPrinterTypeModal').classList.remove('active');
}

// ✅ UPDATED: Function untuk populate edit modal dengan AJAX
function openEditPrinterTypeModal(id) {
    // Fetch printer type data via AJAX
    fetch('<?= site_url("rental/get_printer_type") ?>/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const printerType = data.data;
                
                // Populate form fields
                document.getElementById('edit_printer_type_id').value = printerType.id;
                document.getElementById('edit_printer_type').value = printerType.printer_type;
                
                // ✅ POPULATE DESCRIPTION FIELD
                document.getElementById('edit_description').value = printerType.description || '';
                
                document.getElementById('edit_price').value = printerType.harga_printer;
                document.getElementById('edit_qty').value = printerType.printer_count;
                document.getElementById('edit_is_active').checked = printerType.is_active == 1;
                
                // Show modal
                document.getElementById('editPrinterTypeModal').classList.add('active');
            } else {
                alert('Failed to load printer type data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load printer type data');
        });
}

function confirmTogglePrinterType(id, name, action) {
    const title = action === 'hide' ? 'Hide Printer Type' : 'Show Printer Type';
    const message = action === 'hide' 
        ? 'Are you sure you want to hide "' + name + '"? This will remove it from rental lists and reports.'
        : 'Are you sure you want to show "' + name + '"? This will make it available in rental lists and reports.';
    
    document.getElementById('toggleConfirmationTitle').textContent = title;
    document.getElementById('toggleConfirmationMessage').textContent = message;
    document.getElementById('toggleConfirmBtn').href = '<?= site_url('rental/toggle_printer_type/') ?>' + id;
    document.getElementById('toggleConfirmationModal').classList.add('active');
}

function confirmDeletePrinterType(id, name) {
    document.getElementById('deleteConfirmationMessage').textContent = 
        'Are you sure you want to delete printer type: ' + name + '? This action cannot be undone.';
    document.getElementById('deleteConfirmBtn').href = '<?= site_url('rental/delete_printer_type/') ?>' + id;
    document.getElementById('deleteConfirmationModal').classList.add('active');
}

// Modal Close Functions
function closeDeleteConfirmationModal() {
    document.getElementById('deleteConfirmationModal').classList.remove('active');
}

function closeToggleConfirmationModal() {
    document.getElementById('toggleConfirmationModal').classList.remove('active');
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.glass-card');
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Close modal on outside click
document.querySelectorAll('.modal-overlay').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if(e.target === this) {
            this.classList.remove('active');
        }
    });
});

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditPersonnelModal();
        closeEditVehicleModal();
        closeAddPrinterTypeModal();
        closeEditPrinterTypeModal();
        closeDeleteConfirmationModal();
        closeToggleConfirmationModal();
    }
});

// Animate elements on load
document.addEventListener('DOMContentLoaded', function() {
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animation = 'fadeIn 0.5s ease forwards';
    });
});
</script>

</body>
</html>