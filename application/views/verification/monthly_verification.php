<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title; ?> - Tonella</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
<style>
:root {
    --primary-color: #3b82f6;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --dark-color: #1e293b;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: #0f172a;
    min-height: 100vh;
}

.glass-effect {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.glass-card {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    transition: all 0.3s ease;
}

.glass-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    border-color: rgba(255, 255, 255, 0.12);
}

.btn-primary {
    background-color: var(--primary-color);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
}

.btn-success {
    background-color: var(--success-color);
    transition: all 0.3s ease;
}

.btn-success:hover {
    background-color: #059669;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.btn-warning {
    background-color: var(--warning-color);
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background-color: #d97706;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
}

.btn-danger {
    background-color: var(--danger-color);
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background-color: #dc2626;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
}

.btn-dark {
    background-color: var(--dark-color);
    transition: all 0.3s ease;
}

.btn-dark:hover {
    background-color: #334155;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(30, 41, 59, 0.3);
}

.badge-pending {
    background-color: var(--warning-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
}

.badge-verified {
    background-color: var(--success-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
}

.badge-rejected {
    background-color: var(--danger-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
}

.tab-active {
    border-bottom: 2px solid var(--primary-color);
    color: var(--primary-color);
    font-weight: 600;
}

.stat-card {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-overlay.active {
    display: flex;
    animation: fadeIn 0.3s ease-out;
}

.modal-content {
    background: rgba(30, 41, 59, 0.95);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
    color: #fff;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    animation: slideInUp 0.3s ease-out;
    max-height: 90vh;
    overflow-y: auto;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideInUp {
    from { 
        transform: translateY(20px); 
        opacity: 0; 
    }
    to { 
        transform: translateY(0); 
        opacity: 1; 
    }
}

.form-input-enhanced {
    background: rgba(15, 23, 42, 0.8) !important;
    border: 1px solid rgba(59, 130, 246, 0.3) !important;
    color: #f8fafc !important;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.95rem;
    border-radius: 8px;
    padding: 10px 14px;
    width: 100%;
}

.form-input-enhanced:focus {
    background: rgba(15, 23, 42, 0.9) !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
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

.text-gradient {
    color: #e2e8f0;
    font-weight: 700;
}

.table-container {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.table-header {
    background: rgba(30, 41, 59, 0.8);
}

.table-row {
    transition: all 0.2s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.table-row:hover {
    background: rgba(255, 255, 255, 0.03);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.4s ease forwards;
}

.stagger-item {
    opacity: 0;
}

.stagger-item:nth-child(1) { animation-delay: 0.05s; }
.stagger-item:nth-child(2) { animation-delay: 0.1s; }
.stagger-item:nth-child(3) { animation-delay: 0.15s; }
.stagger-item:nth-child(4) { animation-delay: 0.2s; }
.stagger-item:nth-child(5) { animation-delay: 0.25s; }
.stagger-item:nth-child(6) { animation-delay: 0.3s; }

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 8px;
}

::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.5);
    border-radius: 8px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.7);
}

/* Improved typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
}

/* Card border accents dengan warna yang sesuai */
.card-pending {
    border-left: 4px solid var(--warning-color);
}

.card-verified {
    border-left: 4px solid var(--success-color);
}

.card-rejected {
    border-left: 4px solid var(--danger-color);
}

/* NEW: Signers card styles */
.signer-card-vendor {
    border-left: 4px solid #3b82f6;
    background: rgba(59, 130, 246, 0.1);
}

.signer-card-organik1 {
    border-left: 4px solid #10b981;
    background: rgba(16, 185, 129, 0.1);
}

.signer-card-organik2 {
    border-left: 4px solid #f59e0b;
    background: rgba(245, 158, 11, 0.1);
}

.signer-card-empty {
    border-left: 4px solid #6b7280;
    background: rgba(107, 114, 128, 0.1);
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
                <h1 class="text-3xl font-bold text-gradient"><?= $title; ?></h1>
                <p class="text-gray-400 mt-2">Verifikasi dan approve monthly report yang disubmit oleh admin</p>
            </div>
            
            <div class="flex gap-2">
                <a href="<?= base_url('monthly-verification/history'); ?>" class="btn-dark px-4 py-2 rounded-lg text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-history mr-2"></i>History
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Card -->
            <div class="stat-card card-pending">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Pending</p>
                        <h3 class="text-3xl font-bold text-amber-400"><?= $pending_count; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-amber-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Verified Card -->
            <div class="stat-card card-verified">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Verified</p>
                        <h3 class="text-3xl font-bold text-emerald-400"><?= $verified_count; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-emerald-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Rejected Card -->
            <div class="stat-card card-rejected">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Rejected</p>
                        <h3 class="text-3xl font-bold text-red-400"><?= $rejected_count; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-red-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- NEW: Signers Information Section -->
        <?php 
        $selected_signers = json_decode($report->selected_signers ?? '{}', true);
        if ($selected_signers && !empty(array_filter($selected_signers))): 
        ?>
        <div class="glass-card rounded-xl p-6 mb-8">
            <h3 class="text-xl font-bold text-gradient mb-4 flex items-center">
                <i class="fas fa-signature mr-3 text-purple-400"></i>
                Penandatangan yang Dipilih Admin
            </h3>
            
            <div class="bg-purple-900 bg-opacity-20 border border-purple-700 border-opacity-30 p-4 rounded-lg mb-6">
                <p class="text-sm text-purple-300 flex items-start">
                    <i class="fas fa-info-circle mr-2 mt-1 flex-shrink-0"></i>
                    Admin telah memilih penandatangan berikut untuk report ini. Setelah diverifikasi, penandatangan ini akan muncul di PDF.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Vendor Signer -->
                <?php if (!empty($selected_signers['vendor'])): ?>
                    <?php 
                    $this->load->model('Signer_model');
                    $vendor = $this->Signer_model->get_signer_by_id($selected_signers['vendor']);
                    ?>
                    <div class="signer-card-vendor rounded-lg p-4 border border-blue-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-building text-blue-400 mr-2"></i>
                            <h4 class="font-semibold text-blue-300">Vendor</h4>
                        </div>
                        <?php if ($vendor): ?>
                            <div class="space-y-1 text-sm">
                                <p><strong class="text-blue-200">Nama:</strong> <span class="text-white"><?= $vendor->name ?></span></p>
                                <p><strong class="text-blue-200">Perusahaan:</strong> <span class="text-white"><?= $vendor->company ?></span></p>
                                <p><strong class="text-blue-200">Posisi:</strong> <span class="text-white"><?= $vendor->position ?></span></p>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-400">Data tidak ditemukan</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="signer-card-empty rounded-lg p-4 border border-gray-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-building text-gray-400 mr-2"></i>
                            <h4 class="font-semibold text-gray-400">Vendor</h4>
                        </div>
                        <p class="text-sm text-gray-500">Tidak dipilih</p>
                    </div>
                <?php endif; ?>
                
                <!-- Organik 1 Signer -->
                <?php if (!empty($selected_signers['organik1'])): ?>
                    <?php 
                    $organik1 = $this->Signer_model->get_signer_by_id($selected_signers['organik1']);
                    ?>
                    <div class="signer-card-organik1 rounded-lg p-4 border border-green-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-user-tie text-green-400 mr-2"></i>
                            <h4 class="font-semibold text-green-300">Organik 1</h4>
                        </div>
                        <?php if ($organik1): ?>
                            <div class="space-y-1 text-sm">
                                <p><strong class="text-green-200">Nama:</strong> <span class="text-white"><?= $organik1->name ?></span></p>
                                <p><strong class="text-green-200">Perusahaan:</strong> <span class="text-white"><?= $organik1->company ?></span></p>
                                <p><strong class="text-green-200">Posisi:</strong> <span class="text-white"><?= $organik1->position ?></span></p>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-400">Data tidak ditemukan</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="signer-card-empty rounded-lg p-4 border border-gray-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-user-tie text-gray-400 mr-2"></i>
                            <h4 class="font-semibold text-gray-400">Organik 1</h4>
                        </div>
                        <p class="text-sm text-gray-500">Tidak dipilih</p>
                    </div>
                <?php endif; ?>
                
                <!-- Organik 2 Signer -->
                <?php if (!empty($selected_signers['organik2'])): ?>
                    <?php 
                    $organik2 = $this->Signer_model->get_signer_by_id($selected_signers['organik2']);
                    ?>
                    <div class="signer-card-organik2 rounded-lg p-4 border border-yellow-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-user-check text-yellow-400 mr-2"></i>
                            <h4 class="font-semibold text-yellow-300">Organik 2</h4>
                        </div>
                        <?php if ($organik2): ?>
                            <div class="space-y-1 text-sm">
                                <p><strong class="text-yellow-200">Nama:</strong> <span class="text-white"><?= $organik2->name ?></span></p>
                                <p><strong class="text-yellow-200">Perusahaan:</strong> <span class="text-white"><?= $organik2->company ?></span></p>
                                <p><strong class="text-yellow-200">Posisi:</strong> <span class="text-white"><?= $organik2->position ?></span></p>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-400">Data tidak ditemukan</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="signer-card-empty rounded-lg p-4 border border-gray-700 border-opacity-30">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-user-check text-gray-400 mr-2"></i>
                            <h4 class="font-semibold text-gray-400">Organik 2</h4>
                        </div>
                        <p class="text-sm text-gray-500">Tidak dipilih</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div class="glass-card rounded-xl p-4 mb-8">
            <div class="flex gap-2">
                <a href="<?= base_url('monthly-verification?status=pending'); ?>" 
                   class="flex-1 text-center py-3 rounded-lg transition <?= $filter_status === 'pending' ? 'tab-active bg-blue-500 bg-opacity-10' : 'hover:bg-gray-700'; ?>">
                    <i class="fas fa-clock mr-2"></i>Pending
                </a>
                <a href="<?= base_url('monthly-verification?status=verified'); ?>" 
                   class="flex-1 text-center py-3 rounded-lg transition <?= $filter_status === 'verified' ? 'tab-active bg-blue-500 bg-opacity-10' : 'hover:bg-gray-700'; ?>">
                    <i class="fas fa-check-circle mr-2"></i>Verified
                </a>
                <a href="<?= base_url('monthly-verification?status=rejected'); ?>" 
                   class="flex-1 text-center py-3 rounded-lg transition <?= $filter_status === 'rejected' ? 'tab-active bg-blue-500 bg-opacity-10' : 'hover:bg-gray-700'; ?>">
                    <i class="fas fa-times-circle mr-2"></i>Rejected
                </a>
            </div>
        </div>

        <!-- Reports Table -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Report #</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Admin</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Period</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Submitted</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700" id="reportsTableBody">
                    <?php if (empty($reports)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-5xl mb-3 opacity-50"></i>
                                <h3 class="text-lg font-medium">No <?= $filter_status; ?> reports found</h3>
                                <p class="text-sm mt-2">Check other tabs or come back later</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($reports as $report): ?>
                    <tr class="table-row stagger-item fade-in">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-blue-400"><?= $report->report_number; ?></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white text-xs font-bold"><?= strtoupper(substr($report->admin_name, 0, 2)); ?></span>
                                </div>
                                <div>
                                    <div class="font-medium"><?= $report->admin_name; ?></div>
                                    <div class="text-xs text-gray-400"><?= $report->admin_email ?? 'Admin User'; ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                <div class="font-medium"><?= date('d M Y', strtotime($report->from_date)); ?></div>
                                <div class="text-gray-400">to <?= date('d M Y', strtotime($report->to_date)); ?></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                            <div><?= date('d M Y', strtotime($report->created_at)); ?></div>
                            <div class="text-xs"><?= date('H:i', strtotime($report->created_at)); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($report->status === 'pending'): ?>
                                <span class="badge-pending"><i class="fas fa-clock mr-1"></i>Pending</span>
                            <?php elseif ($report->status === 'verified'): ?>
                                <span class="badge-verified"><i class="fas fa-check mr-1"></i>Verified</span>
                            <?php else: ?>
                                <span class="badge-rejected"><i class="fas fa-times mr-1"></i>Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center gap-2">
                                <?php if ($report->status === 'pending'): ?>
                                    <!-- Approve Button -->
                                    <button onclick="approveReport(<?= $report->id; ?>, '<?= $report->report_number; ?>')" 
                                            class="btn-success text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center" title="Approve">
                                        <i class="fas fa-check mr-1"></i> Approve
                                    </button>
                                    <!-- Reject Button -->
                                    <button onclick="rejectReport(<?= $report->id; ?>, '<?= $report->report_number; ?>')" 
                                            class="btn-danger text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center" title="Reject">
                                        <i class="fas fa-times mr-1"></i> Reject
                                    </button>
                                <?php endif; ?>
                                <!-- View Detail Button -->
                                <a href="<?= base_url('monthly-verification/detail/' . $report->id); ?>" 
                                   class="btn-primary text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center" title="View Detail">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Approve Report</h2>
            <button onclick="closeApproveModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <p class="text-gray-400 mb-6">Report: <span id="approveReportNumber" class="font-mono text-blue-400"></span></p>
        
        <form id="approveForm" method="POST" action="<?= base_url('monthly-verification/approve'); ?>" class="space-y-6">
            <input type="hidden" id="approveReportId" name="report_id">
            
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Notes (Optional)</label>
                <textarea name="notes" rows="3" 
                          class="form-input-enhanced"
                          placeholder="Add any verification notes..."></textarea>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeApproveModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-success px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-check mr-2"></i> Approve
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Reject Report</h2>
            <button onclick="closeRejectModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <p class="text-gray-400 mb-6">Report: <span id="rejectReportNumber" class="font-mono text-blue-400"></span></p>
        
        <form id="rejectForm" method="POST" action="<?= base_url('monthly-verification/reject'); ?>" class="space-y-6">
            <input type="hidden" id="rejectReportId" name="report_id">
            
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Rejection Reason <span class="text-red-400">*</span></label>
                <textarea name="notes" rows="4" required
                          class="form-input-enhanced"
                          placeholder="Please provide a clear reason for rejection..."></textarea>
                <p class="text-xs text-gray-500 mt-2">This will be visible to the admin who submitted the report</p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeRejectModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-times mr-2"></i> Reject
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Modal Functions
function approveReport(reportId, reportNumber) {
    document.getElementById('approveReportId').value = reportId;
    document.getElementById('approveReportNumber').textContent = reportNumber;
    document.getElementById('approveModal').classList.add('active');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.remove('active');
}

function rejectReport(reportId, reportNumber) {
    document.getElementById('rejectReportId').value = reportId;
    document.getElementById('rejectReportNumber').textContent = reportNumber;
    document.getElementById('rejectModal').classList.add('active');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('active');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    
    if (event.target == approveModal) {
        closeApproveModal();
    }
    if (event.target == rejectModal) {
        closeRejectModal();
    }
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeApproveModal();
        closeRejectModal();
    }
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