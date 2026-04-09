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
    --field-color: #374151; /* New gray color for fields */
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

.btn-secondary {
    background-color: #6b7280;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background-color: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(107, 114, 128, 0.3);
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
    background: rgba(55, 65, 81, 0.8) !important; /* Changed to gray */
    border: 1px solid rgba(156, 163, 175, 0.4) !important; /* Changed to gray */
    color: #f8fafc !important;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.95rem;
    border-radius: 8px;
    padding: 10px 14px;
    width: 100%;
}

.form-input-enhanced:focus {
    background: rgba(55, 65, 81, 0.9) !important; /* Changed to gray */
    border-color: #9ca3af !important; /* Changed to gray */
    box-shadow: 0 0 0 2px rgba(156, 163, 175, 0.2) !important; /* Changed to gray */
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
    background: rgba(30, 41, 59, 0.8); /* Kembali ke warna asli (biru gelap) */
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
    background: rgba(30, 41, 59, 0.5); /* Kembali ke warna asli */
    border-radius: 8px;
}

::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.5); /* Kembali ke warna asli */
    border-radius: 8px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.7); /* Kembali ke warna asli */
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

/* Filter button styles */
.filter-btn {
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.filter-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
}

.filter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.badge-count {
    background: rgba(239, 68, 68, 0.8);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: bold;
}

/* NEW: Bulk Action Toolbar Styles */
#bulkActionToolbar {
    transition: all 0.3s ease;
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
                <h1 class="text-3xl font-bold text-gradient"><?= $page_title ?></h1>
                <p class="text-gray-400 mt-2"><?= $page_subtitle ?></p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Card -->
            <div class="stat-card card-pending">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Pending</p>
                        <h3 class="text-3xl font-bold text-amber-400"><?= $pending_count ?></h3>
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
                        <h3 class="text-3xl font-bold text-emerald-400"><?= $verified_count ?></h3>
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
                        <h3 class="text-3xl font-bold text-red-400"><?= $rejected_count ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-red-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-xl p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Status Filter -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300 mb-3">
                        <i class="fas fa-filter mr-2"></i>Filter by Status
                    </label>
                    <div class="flex gap-2 flex-wrap">
                        <a href="<?= base_url('daily-verification?status=pending') ?>" 
                           class="filter-btn <?= $current_status == 'pending' ? 'active' : '' ?>">
                            <i class="fas fa-clock mr-2"></i>Pending
                            <?php if ($pending_count > 0): ?>
                                <span class="badge-count"><?= $pending_count ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?= base_url('daily-verification?status=verified') ?>" 
                           class="filter-btn <?= $current_status == 'verified' ? 'active' : '' ?>">
                            <i class="fas fa-check-circle mr-2"></i>Verified
                        </a>
                        <a href="<?= base_url('daily-verification?status=rejected') ?>" 
                           class="filter-btn <?= $current_status == 'rejected' ? 'active' : '' ?>">
                            <i class="fas fa-times-circle mr-2"></i>Rejected
                        </a>
                        <a href="<?= base_url('daily-verification') ?>" 
                           class="filter-btn <?= $current_status == '' ? 'active' : '' ?>">
                            <i class="fas fa-list mr-2"></i>All
                        </a>
                    </div>
                </div>

                <!-- Date Range Filter -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300 mb-3">
                        <i class="fas fa-calendar mr-2"></i>Filter by Date
                    </label>
                    <form method="GET" class="flex gap-2">
                        <input type="hidden" name="status" value="<?= $current_status ?>">
                        <input type="date" 
                               name="date_from" 
                               value="<?= $date_from ?>"
                               class="form-input-enhanced"
                               placeholder="From">
                        <input type="date" 
                               name="date_to" 
                               value="<?= $date_to ?>"
                               class="form-input-enhanced"
                               placeholder="To">
                        <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-white font-semibold flex items-center">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                        <?php if ($date_from || $date_to): ?>
                        <a href="<?= base_url('daily-verification?status=' . $current_status) ?>" 
                           class="btn-dark px-4 py-2 rounded-lg text-white font-semibold flex items-center">
                            <i class="fas fa-times mr-2"></i>Clear
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- BULK ACTION TOOLBAR - UPDATED VERSION -->
        <!-- Tambahkan button Reject All Selected -->
        <!-- ============================================ -->
        <div id="bulkActionToolbar" class="glass-card rounded-xl p-4 mb-6 hidden">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <!-- Selection Info -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-double text-blue-400 text-lg"></i>
                    </div>
                    <div>
                        <div class="text-white font-semibold">
                            <span id="selectedCount">0</span> report(s) selected
                        </div>
                        <div class="text-xs text-gray-400">
                            Ready for bulk action
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button onclick="previewBulkApprove()" 
                            class="btn-primary px-4 py-2 rounded-lg text-white font-semibold flex items-center transition-all">
                        <i class="fas fa-eye mr-2"></i>
                        Preview Selected
                    </button>
                    <button onclick="openBulkApproveModal()" 
                            class="btn-success px-4 py-2 rounded-lg text-white font-semibold flex items-center transition-all">
                        <i class="fas fa-check-circle mr-2"></i>
                        Approve All Selected
                    </button>
                    <!-- NEW: Reject All Button -->
                    <button onclick="openBulkRejectModal()" 
                            class="btn-danger px-4 py-2 rounded-lg text-white font-semibold flex items-center transition-all">
                        <i class="fas fa-times-circle mr-2"></i>
                        Reject All Selected
                    </button>
                    <button onclick="clearSelection()" 
                            class="btn-secondary px-4 py-2 rounded-lg text-white font-semibold flex items-center transition-all">
                        <i class="fas fa-times mr-2"></i>
                        Clear Selection
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- UPDATED TABLE DENGAN CHECKBOXES -->
        <!-- ============================================ -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <!-- NEW: Checkbox Column -->
                        <?php if ($current_status === 'pending'): ?>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">
                            <input type="checkbox" 
                                   id="selectAll" 
                                   class="w-4 h-4 cursor-pointer"
                                   onchange="toggleSelectAll(this)">
                        </th>
                        <?php endif; ?>
                        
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
                        <td colspan="<?= ($current_status === 'pending') ? '8' : '7' ?>" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-5xl mb-3 opacity-50"></i>
                                <h3 class="text-lg font-medium">
                                    <?php if ($current_status === 'pending'): ?>
                                        Tidak ada daily report yang menunggu verifikasi
                                    <?php elseif ($current_status === 'verified'): ?>
                                        Tidak ada daily report yang sudah diverifikasi
                                    <?php elseif ($current_status === 'rejected'): ?>
                                        Tidak ada daily report yang ditolak
                                    <?php else: ?>
                                        Belum ada daily report yang disubmit untuk verifikasi
                                    <?php endif; ?>
                                </h3>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($reports as $report): ?>
                    <tr class="table-row stagger-item fade-in" data-report-id="<?= $report->id ?>">
                        <!-- NEW: Checkbox Column -->
                        <?php if ($current_status === 'pending'): ?>
                        <td class="px-6 py-4 text-center">
                            <input type="checkbox" 
                                   class="report-checkbox w-4 h-4 cursor-pointer" 
                                   value="<?= $report->id ?>"
                                   onchange="updateSelectedCount()">
                        </td>
                        <?php endif; ?>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-blue-400"><?= $report->report_number ?></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white text-xs font-bold"><?= strtoupper(substr($report->admin_name, 0, 2)); ?></span>
                                </div>
                                <div>
                                    <div class="font-medium"><?= $report->admin_name ?></div>
                                    <div class="text-xs text-gray-400">Admin User</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                <div class="font-medium">
                                    <?= isset($report->period_label) ? $report->period_label : date('d M Y', strtotime($report->report_date)) ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                            <div><?= date('d M Y', strtotime($report->submitted_at)) ?></div>
                            <div class="text-xs"><?= date('H:i', strtotime($report->submitted_at)) ?></div>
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
                                    <!-- Single Approve Button -->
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
                                <a href="<?= base_url('daily-verification/detail/' . $report->id); ?>" 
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
        
        <!-- CRITICAL: Remove action attribute, add ID for jQuery handler -->
        <form id="approveForm" class="space-y-6">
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
                <!-- CRITICAL: type="submit" will trigger jQuery form handler -->
                <button type="submit" 
                        class="btn-success px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-check mr-2"></i> Approve
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- REJECT MODAL - FIXED VERSION -->
<!-- ============================================ -->
<div id="rejectModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">Reject Report</h2>
            <button onclick="closeRejectModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <p class="text-gray-400 mb-6">Report: <span id="rejectReportNumber" class="font-mono text-blue-400"></span></p>
        
        <!-- CRITICAL: Remove action attribute, add ID for jQuery handler -->
        <form id="rejectForm" class="space-y-6">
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
                <!-- CRITICAL: type="submit" will trigger jQuery form handler -->
                <button type="submit" 
                        class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-times mr-2"></i> Reject
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- BULK APPROVE MODAL -->
<!-- ============================================ -->
<div id="bulkApproveModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">
                <i class="fas fa-check-double mr-2"></i>
                Bulk Approve Reports
            </h2>
            <button onclick="closeBulkApproveModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Selected Reports Preview -->
        <div class="bg-blue-500 bg-opacity-10 border border-blue-500 rounded-lg p-4 mb-6">
            <div class="flex items-center gap-3 mb-3">
                <i class="fas fa-info-circle text-blue-400"></i>
                <span class="text-blue-300 font-semibold">You are about to approve <span id="bulkApproveCount">0</span> report(s)</span>
            </div>
            <div id="bulkApprovePreview" class="text-sm text-gray-300 max-h-40 overflow-y-auto">
                <!-- Preview will be populated by JavaScript -->
            </div>
        </div>
        
        <form id="bulkApproveForm" method="POST" action="<?= base_url('daily-verification/bulk_approve'); ?>" class="space-y-6">
            <input type="hidden" id="bulkApproveReportIds" name="report_ids">
            
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">
                    <i class="fas fa-sticky-note mr-2"></i>
                    Notes (Optional)
                </label>
                <textarea name="notes" rows="3" 
                          class="form-input-enhanced"
                          placeholder="Add verification notes that will apply to all selected reports..."></textarea>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-lightbulb mr-1"></i>
                    This note will be added to all approved reports
                </p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeBulkApproveModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="button" onclick="submitBulkApprove()" 
                        class="btn-success px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-check-circle mr-2"></i> Approve All
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- BULK REJECT MODAL - NEW -->
<!-- ============================================ -->
<div id="bulkRejectModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">
                <i class="fas fa-times-double mr-2 text-red-400"></i>
                Bulk Reject Reports
            </h2>
            <button onclick="closeBulkRejectModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Selected Reports Preview -->
        <div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4 mb-6">
            <div class="flex items-center gap-3 mb-3">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
                <span class="text-red-300 font-semibold">You are about to reject <span id="bulkRejectCount">0</span> report(s)</span>
            </div>
            <div id="bulkRejectPreview" class="text-sm text-gray-300 max-h-40 overflow-y-auto">
                <!-- Preview will be populated by JavaScript -->
            </div>
        </div>
        
        <!-- Warning Alert -->
        <div class="bg-yellow-500 bg-opacity-10 border border-yellow-500 rounded-lg p-4 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-yellow-400 mt-1"></i>
                <div class="text-yellow-300 text-sm">
                    <p class="font-semibold mb-2">Important Notice:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        <li>Rejection notes are <strong>REQUIRED</strong> and will be visible to admins</li>
                        <li>Admins will need to resubmit reports after seeing your notes</li>
                        <li>This action cannot be undone</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <form id="bulkRejectForm" class="space-y-6">
            <input type="hidden" id="bulkRejectReportIds" name="report_ids">
            
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">
                    <i class="fas fa-sticky-note mr-2 text-red-400"></i>
                    Rejection Reason <span class="text-red-400">*</span>
                </label>
                <textarea name="notes" 
                          id="bulkRejectNotes"
                          rows="4" 
                          required
                          class="form-input-enhanced"
                          placeholder="Please provide a clear reason for rejecting these reports. This will be visible to the admins..."></textarea>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-lightbulb mr-1"></i>
                    Be specific about what needs to be corrected. This note will be added to all rejected reports.
                </p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeBulkRejectModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="button" onclick="submitBulkReject()" 
                        class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-times-circle mr-2"></i> Reject All
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- PREVIEW MODAL -->
<!-- ============================================ -->
<div id="previewModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient">
                <i class="fas fa-eye mr-2"></i>
                Preview Selected Reports
            </h2>
            <button onclick="closePreviewModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div id="previewContent" class="space-y-3 max-h-96 overflow-y-auto">
            <!-- Preview content will be populated by JavaScript -->
        </div>
        
        <div class="flex justify-end space-x-3 pt-6 mt-6 border-t border-gray-700">
            <button type="button" onclick="closePreviewModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                <i class="fas fa-times mr-2"></i> Close
            </button>
            <button type="button" onclick="closePreviewModal(); openBulkApproveModal();" 
                    class="btn-success px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-check-circle mr-2"></i> Proceed to Approve
            </button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ============================================
// GLOBAL VARIABLES
// ============================================
let selectedReports = [];

// ============================================
// FIXED APPROVE/REJECT HANDLERS
// ============================================

// ============================================
// APPROVE REPORT HANDLER
// ============================================
function approveReport(reportId, reportNumber) {
    document.getElementById('approveReportId').value = reportId;
    document.getElementById('approveReportNumber').textContent = reportNumber;
    document.getElementById('approveModal').classList.add('active');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.remove('active');
    // Reset form
    document.getElementById('approveForm').reset();
}

// ============================================
// SUBMIT APPROVE - AJAX VERSION (FIXED)
// ============================================
$(document).ready(function() {
    // Prevent default form submission
    $('#approveForm').on('submit', function(e) {
        e.preventDefault(); // CRITICAL: Stop default form submit
        
        const reportId = $('#approveReportId').val();
        const reportNumber = $('#approveReportNumber').text();
        const notes = $(this).find('textarea[name="notes"]').val();
        
        // Show confirmation
        Swal.fire({
            title: 'Approve Report?',
            html: `Are you sure you want to approve report <strong>${reportNumber}</strong>?<br><br>This action cannot be undone.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Approve',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Approving report, please wait...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // AJAX Submit
                $.ajax({
                    url: '<?= base_url('daily-verification/approve') ?>',
                    type: 'POST',
                    data: {
                        report_id: reportId,
                        notes: notes
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                closeApproveModal();
                                location.reload(); // Reload page to update status
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Approve error:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to approve report. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
            }
        });
    });
});

// ============================================
// REJECT REPORT HANDLER
// ============================================
function rejectReport(reportId, reportNumber) {
    document.getElementById('rejectReportId').value = reportId;
    document.getElementById('rejectReportNumber').textContent = reportNumber;
    document.getElementById('rejectModal').classList.add('active');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('active');
    // Reset form
    document.getElementById('rejectForm').reset();
}

// ============================================
// SUBMIT REJECT - AJAX VERSION (FIXED)
// ============================================
$(document).ready(function() {
    // Prevent default form submission
    $('#rejectForm').on('submit', function(e) {
        e.preventDefault(); // CRITICAL: Stop default form submit
        
        const reportId = $('#rejectReportId').val();
        const reportNumber = $('#rejectReportNumber').text();
        const notes = $(this).find('textarea[name="notes"]').val();
        
        // Validation: Notes required
        if (!notes || notes.trim() === '') {
            Swal.fire({
                title: 'Rejection Reason Required',
                text: 'Please provide a reason for rejecting this report.',
                icon: 'warning',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }
        
        // Show confirmation
        Swal.fire({
            title: 'Reject Report?',
            html: `Are you sure you want to reject report <strong>${reportNumber}</strong>?<br><br>This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Rejecting report, please wait...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // AJAX Submit
                $.ajax({
                    url: '<?= base_url('daily-verification/reject') ?>',
                    type: 'POST',
                    data: {
                        report_id: reportId,
                        notes: notes
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Rejected!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                closeRejectModal();
                                location.reload(); // Reload page to update status
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Reject error:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to reject report. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
            }
        });
    });
});

// ============================================
// BULK APPROVE FUNCTIONS
// ============================================

// SELECT ALL / DESELECT ALL
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.report-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateSelectedCount();
}

// UPDATE SELECTED COUNT
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.report-checkbox:checked');
    const count = checkboxes.length;
    
    document.getElementById('selectedCount').textContent = count;
    
    // Show/hide toolbar
    const toolbar = document.getElementById('bulkActionToolbar');
    if (count > 0) {
        toolbar.classList.remove('hidden');
    } else {
        toolbar.classList.add('hidden');
    }
    
    // Update select all checkbox
    const selectAllCheckbox = document.getElementById('selectAll');
    const allCheckboxes = document.querySelectorAll('.report-checkbox');
    selectAllCheckbox.checked = count > 0 && count === allCheckboxes.length;
}

// CLEAR SELECTION
function clearSelection() {
    const checkboxes = document.querySelectorAll('.report-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = false;
    });
    document.getElementById('selectAll').checked = false;
    updateSelectedCount();
}

// GET SELECTED REPORT IDS
function getSelectedReportIds() {
    const checkboxes = document.querySelectorAll('.report-checkbox:checked');
    return Array.from(checkboxes).map(cb => cb.value);
}

// PREVIEW BULK APPROVE
function previewBulkApprove() {
    const reportIds = getSelectedReportIds();
    
    if (reportIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Reports Selected',
            text: 'Please select at least one report to preview.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Show loading
    Swal.fire({
        title: 'Loading Preview...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // AJAX get preview
    $.ajax({
        url: '<?= base_url('daily-verification/get_bulk_approve_preview') ?>',
        type: 'POST',
        data: {
            report_ids: reportIds.join(',')
        },
        success: function(response) {
            Swal.close();
            
            if (response.success && response.reports) {
                // Build preview HTML
                let previewHtml = '';
                response.reports.forEach((report, index) => {
                    previewHtml += `
                        <div class="glass-card p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center">
                                        <span class="text-blue-400 font-bold">${index + 1}</span>
                                    </div>
                                    <div>
                                        <div class="font-mono text-sm text-blue-400">${report.report_number}</div>
                                        <div class="text-xs text-gray-400">${report.period_label}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-300">${report.admin_name}</div>
                                    <div class="text-xs text-gray-500">Submitted: ${new Date(report.submitted_at).toLocaleDateString()}</div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                // Show preview modal
                document.getElementById('previewContent').innerHTML = previewHtml;
                document.getElementById('previewModal').classList.add('active');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to load preview',
                    confirmButtonColor: '#ef4444'
                });
            }
        },
        error: function() {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load preview. Please try again.',
                confirmButtonColor: '#ef4444'
            });
        }
    });
}

// CLOSE PREVIEW MODAL
function closePreviewModal() {
    document.getElementById('previewModal').classList.remove('active');
}

// OPEN BULK APPROVE MODAL
function openBulkApproveModal() {
    const reportIds = getSelectedReportIds();
    
    if (reportIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Reports Selected',
            text: 'Please select at least one report to approve.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Set count and IDs
    document.getElementById('bulkApproveCount').textContent = reportIds.length;
    document.getElementById('bulkApproveReportIds').value = reportIds.join(',');
    
    // Build simple preview
    let previewHtml = '<ul class="list-disc list-inside text-sm">';
    const checkboxes = document.querySelectorAll('.report-checkbox:checked');
    checkboxes.forEach(cb => {
        const row = cb.closest('tr');
        const reportNumber = row.querySelector('.font-mono').textContent;
        previewHtml += `<li>${reportNumber}</li>`;
    });
    previewHtml += '</ul>';
    
    document.getElementById('bulkApprovePreview').innerHTML = previewHtml;
    
    // Show modal
    document.getElementById('bulkApproveModal').classList.add('active');
}

// CLOSE BULK APPROVE MODAL
function closeBulkApproveModal() {
    document.getElementById('bulkApproveModal').classList.remove('active');
}

// SUBMIT BULK APPROVE
function submitBulkApprove() {
    const reportIds = document.getElementById('bulkApproveReportIds').value;
    const notes = document.querySelector('#bulkApproveForm textarea[name="notes"]').value;
    
    if (!reportIds) {
        Swal.fire({
            icon: 'warning',
            title: 'No Reports Selected',
            text: 'Please select reports to approve.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Confirmation
    const count = reportIds.split(',').length;
    Swal.fire({
        title: 'Confirm Bulk Approve',
        html: `Are you sure you want to approve <strong>${count}</strong> report(s)?<br><br>This action cannot be undone.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Approve All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                text: 'Approving reports, please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // AJAX submit
            $.ajax({
                url: '<?= base_url('daily-verification/bulk_approve') ?>',
                type: 'POST',
                data: {
                    report_ids: reportIds,
                    notes: notes
                },
                success: function(response) {
                    if (response.success) {
                        let message = response.message;
                        
                        // Add warning if some failed
                        if (response.failed_count > 0) {
                            message += `<br><br><small class="text-yellow-400">Note: ${response.failed_count} report(s) could not be approved.</small>`;
                        }
                        
                        Swal.fire({
                            title: 'Success!',
                            html: message,
                            icon: 'success',
                            confirmButtonColor: '#10b981'
                        }).then(() => {
                            closeBulkApproveModal();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to approve reports. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

// ============================================
// BULK REJECT FUNCTIONS - NEW
// ============================================

// OPEN BULK REJECT MODAL
function openBulkRejectModal() {
    const reportIds = getSelectedReportIds();
    
    if (reportIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Reports Selected',
            text: 'Please select at least one report to reject.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Set count and IDs
    document.getElementById('bulkRejectCount').textContent = reportIds.length;
    document.getElementById('bulkRejectReportIds').value = reportIds.join(',');
    
    // Build simple preview
    let previewHtml = '<ul class="list-disc list-inside text-sm">';
    const checkboxes = document.querySelectorAll('.report-checkbox:checked');
    checkboxes.forEach(cb => {
        const row = cb.closest('tr');
        const reportNumber = row.querySelector('.font-mono').textContent;
        const adminName = row.querySelectorAll('td')[2].querySelector('.font-medium').textContent;
        previewHtml += `<li>${reportNumber} - <span class="text-gray-400">${adminName}</span></li>`;
    });
    previewHtml += '</ul>';
    
    document.getElementById('bulkRejectPreview').innerHTML = previewHtml;
    
    // Clear previous notes
    document.getElementById('bulkRejectNotes').value = '';
    
    // Show modal
    document.getElementById('bulkRejectModal').classList.add('active');
}

// CLOSE BULK REJECT MODAL
function closeBulkRejectModal() {
    document.getElementById('bulkRejectModal').classList.remove('active');
    // Reset form
    document.getElementById('bulkRejectForm').reset();
}

// SUBMIT BULK REJECT
function submitBulkReject() {
    const reportIds = document.getElementById('bulkRejectReportIds').value;
    const notes = document.getElementById('bulkRejectNotes').value.trim();
    
    if (!reportIds) {
        Swal.fire({
            icon: 'warning',
            title: 'No Reports Selected',
            text: 'Please select reports to reject.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // CRITICAL: Validate notes - WAJIB untuk reject
    if (!notes || notes === '') {
        Swal.fire({
            icon: 'warning',
            title: 'Rejection Reason Required',
            html: 'Please provide a <strong>clear reason</strong> for rejecting these reports.<br><br>This will help admins understand what needs to be corrected.',
            confirmButtonColor: '#f59e0b'
        });
        
        // Focus on textarea
        document.getElementById('bulkRejectNotes').focus();
        return;
    }
    
    // Validate minimum length (optional but recommended)
    if (notes.length < 10) {
        Swal.fire({
            icon: 'warning',
            title: 'Please Be More Specific',
            text: 'The rejection reason should be at least 10 characters long to be helpful.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Confirmation
    const count = reportIds.split(',').length;
    Swal.fire({
        title: 'Confirm Bulk Reject',
        html: `
            <div class="text-left">
                <p class="mb-3">Are you sure you want to reject <strong class="text-red-400">${count}</strong> report(s)?</p>
                <div class="bg-red-500 bg-opacity-10 border border-red-500 rounded p-3 mb-3">
                    <p class="text-sm text-red-300 font-semibold mb-2">Your rejection reason:</p>
                    <p class="text-sm text-gray-300 italic">"${notes}"</p>
                </div>
                <p class="text-xs text-gray-400">This action cannot be undone. Admins will need to resubmit these reports.</p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Reject All',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'text-left'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                html: `Rejecting ${count} report(s), please wait...`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // AJAX submit
            $.ajax({
                url: '<?= base_url('daily-verification/bulk_reject') ?>',
                type: 'POST',
                data: {
                    report_ids: reportIds,
                    notes: notes
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let message = response.message;
                        
                        // Add warning if some failed
                        if (response.failed_count > 0) {
                            message += `<br><br><small class="text-yellow-400">Note: ${response.failed_count} report(s) could not be rejected.</small>`;
                        }
                        
                        Swal.fire({
                            title: 'Reports Rejected!',
                            html: message,
                            icon: 'success',
                            confirmButtonColor: '#10b981'
                        }).then(() => {
                            closeBulkRejectModal();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Bulk reject error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to reject reports. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

// ============================================
// CLOSE MODALS ON ESCAPE KEY
// ============================================
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeApproveModal();
        closeRejectModal();
        closeBulkApproveModal();
        closeBulkRejectModal(); // NEW
        closePreviewModal();
    }
});

// ============================================
// CLOSE MODALS ON OUTSIDE CLICK
// ============================================
window.onclick = function(event) {
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    const bulkApproveModal = document.getElementById('bulkApproveModal');
    const bulkRejectModal = document.getElementById('bulkRejectModal'); // NEW
    const previewModal = document.getElementById('previewModal');
    
    if (event.target == approveModal) {
        closeApproveModal();
    }
    if (event.target == rejectModal) {
        closeRejectModal();
    }
    if (event.target == bulkApproveModal) {
        closeBulkApproveModal();
    }
    if (event.target == bulkRejectModal) { // NEW
        closeBulkRejectModal();
    }
    if (event.target == previewModal) {
        closePreviewModal();
    }
}

// ============================================
// INITIALIZE ON PAGE LOAD
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize selected count
    updateSelectedCount();
    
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