<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title; ?> - Tonella</title>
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
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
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

.export-btn {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
    transition: all 0.3s ease;
}

.export-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
}

.badge-verified {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}

.badge-rejected {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}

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

.form-group-enhanced {
    margin-bottom: 1.25rem;
}

.text-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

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

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-container {
        overflow-x: auto;
    }
}
</style>
</head>
<body class="text-gray-100 min-h-screen flex">

<!-- Include Sidebar Menu -->
<?php $this->load->view('partials/menu'); ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <div class="p-6 flex-grow overflow-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                    <i class="fas fa-history text-purple-400 mr-3"></i>
                    <?= $title; ?>
                </h1>
                <p class="text-gray-400 mt-2">Log history verifikasi monthly report</p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3">
                <?php if ($this->session->userdata('role') === 'super_admin' || substr($this->session->userdata('username'), -3) === '.IT'): ?>
                <a href="<?= base_url('monthly-verification'); ?>" class="btn-primary">
                    <i class="fas fa-check-circle mr-2"></i>Verification
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card rounded-xl p-5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Total Records</p>
                        <h3 class="text-2xl font-bold mt-1"><?= count($logs) ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-list text-blue-400 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Verified</p>
                        <h3 class="text-2xl font-bold mt-1">
                            <?php 
                            $verified_count = 0;
                            if(!empty($logs)) {
                                foreach($logs as $log) {
                                    if($log->status === 'verified') $verified_count++;
                                }
                            }
                            echo $verified_count;
                            ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Rejected</p>
                        <h3 class="text-2xl font-bold mt-1">
                            <?php 
                            $rejected_count = 0;
                            if(!empty($logs)) {
                                foreach($logs as $log) {
                                    if($log->status === 'rejected') $rejected_count++;
                                }
                            }
                            echo $rejected_count;
                            ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-400 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Filtered</p>
                        <h3 class="text-2xl font-bold mt-1"><?= count($logs) ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <i class="fas fa-filter text-purple-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-xl p-6 mb-8">
            <form method="GET" action="<?= base_url('monthly-verification/history'); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">
                        <i class="fas fa-calendar-alt mr-2"></i>From Date
                    </label>
                    <input type="date" name="from_date" value="<?= $from_date; ?>" 
                           class="form-input-enhanced">
                </div>
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">
                        <i class="fas fa-calendar-alt mr-2"></i>To Date
                    </label>
                    <input type="date" name="to_date" value="<?= $to_date; ?>" 
                           class="form-input-enhanced">
                </div>
                <div class="form-group-enhanced">
                    <label class="form-label-enhanced">
                        <i class="fas fa-filter mr-2"></i>Status
                    </label>
                    <select name="status" class="form-input-enhanced">
                        <option value="">All Status</option>
                        <option value="verified" <?= $status === 'verified' ? 'selected' : ''; ?>>Verified</option>
                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="form-group-enhanced flex items-end">
                    <button type="submit" class="btn-primary w-full">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- History Table -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-hashtag mr-2"></i>Report #
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-user mr-2"></i>Admin
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-calendar mr-2"></i>Period
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-user-check mr-2"></i>Verified By
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-clock mr-2"></i>Verified At
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-info-circle mr-2"></i>Status
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">
                            <i class="fas fa-sticky-note mr-2"></i>Notes
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700" id="historyTableBody">
                    <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            <i class="fas fa-inbox text-6xl mb-4 opacity-50"></i>
                            <p class="text-xl font-semibold mb-2">No verification logs found</p>
                            <p class="text-sm">Try adjusting your filters or check back later</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                    <tr class="table-row stagger-item fade-in">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-purple-400">
                                <?= $log->report_number; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                    <span class="text-white text-xs font-bold">
                                        <?= strtoupper(substr($log->admin_name, 0, 2)); ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium"><?= $log->admin_name; ?></div>
                                    <div class="text-xs text-gray-400">Admin User</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                <div class="font-medium">
                                    <?= date('d M Y', strtotime($log->from_date)); ?>
                                </div>
                                <div class="text-gray-400">
                                    to <?= date('d M Y', strtotime($log->to_date)); ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mr-3">
                                    <span class="text-white text-xs font-bold">
                                        <?= strtoupper(substr($log->verified_by_name, 0, 2)); ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium"><?= $log->verified_by_name; ?></div>
                                    <div class="text-xs text-gray-400">Superadmin</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                <div class="font-medium">
                                    <?= date('d M Y', strtotime($log->verified_at)); ?>
                                </div>
                                <div class="text-gray-400">
                                    <?= date('H:i', strtotime($log->verified_at)); ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($log->status === 'verified'): ?>
                                <span class="badge-verified">
                                    <i class="fas fa-check mr-1"></i>Verified
                                </span>
                            <?php else: ?>
                                <span class="badge-rejected">
                                    <i class="fas fa-times mr-1"></i>Rejected
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm max-w-xs">
                                <?php if (!empty($log->verification_notes)): ?>
                                    <div class="truncate" title="<?= htmlspecialchars($log->verification_notes); ?>">
                                        <?= htmlspecialchars($log->verification_notes); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-500 italic">No notes</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Table Footer with Record Count -->
            <?php if (!empty($logs)): ?>
            <div class="bg-gray-700 bg-opacity-50 px-6 py-3 border-t border-gray-600">
                <div class="flex justify-between items-center text-sm text-gray-400">
                    <div>
                        <i class="fas fa-list mr-2"></i>
                        Showing <span class="font-semibold text-white"><?= count($logs); ?></span> record(s)
                    </div>
                    <div>
                        <?php if ($from_date || $to_date || $status): ?>
                            <a href="<?= base_url('monthly-verification/history'); ?>" class="text-blue-400 hover:text-blue-300">
                                <i class="fas fa-times mr-1"></i>Clear Filters
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate stagger items
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animationDelay = item.style.animationDelay;
        item.classList.add('fade-in');
    });
});

function exportToCSV() {
    // Get table
    const table = document.querySelector('table');
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        // Remove icons from header text
        let headerText = th.textContent.trim();
        headerText = headerText.replace(/[\u{1F300}-\u{1F9FF}]/gu, ''); // Remove emojis
        headers.push(headerText);
    });
    csv.push(headers.join(','));
    
    // Get rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        if (tr.querySelector('td[colspan]')) return; // Skip "no data" row
        
        const row = [];
        tr.querySelectorAll('td').forEach((td, index) => {
            let text = td.textContent.trim();
            // Remove extra whitespace and newlines
            text = text.replace(/\s+/g, ' ');
            // Escape commas and quotes
            text = text.replace(/"/g, '""');
            if (text.includes(',')) {
                text = '"' + text + '"';
            }
            row.push(text);
        });
        csv.push(row.join(','));
    });
    
    // Download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'monthly_verification_history_' + new Date().toISOString().split('T')[0] + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}
</script>

</body>
</html>