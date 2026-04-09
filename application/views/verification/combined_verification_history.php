<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Favicon -->
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 100vh;
}

.glass-card {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.glass-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.badge {
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.badge-daily {
    background: rgba(6, 182, 212, 0.2);
    border: 1px solid rgba(6, 182, 212, 0.5);
    color: #06b6d4;
}

.badge-monthly {
    background: rgba(99, 102, 241, 0.2);
    border: 1px solid rgba(99, 102, 241, 0.5);
    color: #6366f1;
}

.badge-verified {
    background: rgba(16, 185, 129, 0.2);
    border: 1px solid rgba(16, 185, 129, 0.5);
    color: #10b981;
}

.badge-rejected {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
}

/* Table Container with Horizontal Scroll */
.table-container {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
}

.table-wrapper {
    overflow-x: auto;
    position: relative;
    scroll-behavior: smooth;
}

.table-wrapper::-webkit-scrollbar {
    height: 8px;
}

.table-wrapper::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 4px;
}

.table-wrapper::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.5);
    border-radius: 4px;
}

.table-wrapper::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.7);
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
    min-width: 1000px; /* Minimum width for table */
}

thead tr {
    background: rgba(30, 41, 59, 0.8);
}

thead th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    color: #cbd5e1;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    white-space: nowrap;
}

tbody tr {
    background: rgba(30, 41, 59, 0.4);
    transition: all 0.3s ease;
}

tbody tr:hover {
    background: rgba(30, 41, 59, 0.7);
    transform: translateX(5px);
}

tbody td {
    padding: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    white-space: nowrap;
}

tbody tr td:first-child {
    border-left: 1px solid rgba(255, 255, 255, 0.05);
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
}

tbody tr td:last-child {
    border-right: 1px solid rgba(255, 255, 255, 0.05);
    border-top-right-radius: 8px;
    border-bottom-right-radius: 8px;
}

/* Action Buttons */
.action-btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    border: 1px solid transparent;
}

.action-btn-pdf {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.5);
    color: #ef4444;
}

.action-btn-pdf:hover {
    background: rgba(239, 68, 68, 0.3);
    border-color: rgba(239, 68, 68, 0.7);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
}

.action-btn-pdf-page2 {
    background: rgba(249, 115, 22, 0.2);
    border-color: rgba(249, 115, 22, 0.5);
    color: #f97316;
}

.action-btn-pdf-page2:hover {
    background: rgba(249, 115, 22, 0.3);
    border-color: rgba(249, 115, 22, 0.7);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(249, 115, 22, 0.3);
}

.action-btn-preview {
    background: rgba(99, 102, 241, 0.2);
    border-color: rgba(99, 102, 241, 0.5);
    color: #6366f1;
}

.action-btn-preview:hover {
    background: rgba(99, 102, 241, 0.3);
    border-color: rgba(99, 102, 241, 0.7);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
}

.action-btn-preview-alt {
    background: rgba(139, 92, 246, 0.2);
    border-color: rgba(139, 92, 246, 0.5);
    color: #8b5cf6;
}

.action-btn-preview-alt:hover {
    background: rgba(139, 92, 246, 0.3);
    border-color: rgba(139, 92, 246, 0.7);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
}

.action-btn-disabled {
    background: rgba(100, 116, 139, 0.2);
    border-color: rgba(100, 116, 139, 0.5);
    color: #64748b;
    cursor: not-allowed;
    opacity: 0.5;
}

.action-btn-disabled:hover {
    transform: none;
    box-shadow: none;
}

/* Pagination Controls */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1rem;
    padding: 1rem;
    background: rgba(30, 41, 59, 0.6);
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.pagination-info {
    font-size: 0.875rem;
    color: #94a3b8;
}

.pagination-buttons {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.pagination-btn {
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
    font-size: 0.875rem;
}

.pagination-btn:hover:not(:disabled) {
    background: rgba(99, 102, 241, 0.2);
    color: white;
    border-color: rgba(99, 102, 241, 0.5);
    transform: translateY(-1px);
}

.pagination-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

.pagination-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
}

.page-numbers {
    display: flex;
    gap: 0.25rem;
    margin: 0 0.5rem;
}

.page-number {
    min-width: 2.5rem;
    height: 2.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.page-number:hover:not(.active) {
    background: rgba(99, 102, 241, 0.1);
    border-color: rgba(99, 102, 241, 0.3);
}

.page-number.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
}

.page-number.ellipsis {
    background: transparent;
    border: none;
    cursor: default;
}

.page-number.ellipsis:hover {
    background: transparent;
}

.btn {
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: var(--primary-gradient);
    color: white;
}

.filter-btn {
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.filter-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
}

.filter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #475569;
    margin-bottom: 20px;
}

.stat-card {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .pagination-container {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .pagination-buttons {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .pagination-info {
        text-align: center;
    }
    
    .page-numbers {
        order: -1;
        justify-content: center;
        margin: 0.5rem 0;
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
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">
                        Verification History
                    </h1>
                    <p class="text-gray-400 mt-2">Riwayat verifikasi daily dan monthly reports</p>
                </div>
                
                <!-- Back Buttons - Only for Superadmin -->
                <?php if ($is_superadmin): ?>
                <div class="flex gap-2">
                    <a href="<?= base_url('monthly-verification') ?>" 
                       class="btn bg-indigo-600 hover:bg-indigo-700 text-white">
                        <i class="fas fa-calendar"></i>
                        Monthly
                    </a>
                    <a href="<?= base_url('daily-verification') ?>" 
                       class="btn bg-cyan-600 hover:bg-cyan-700 text-white">
                        <i class="fas fa-calendar-day"></i>
                        Daily
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <?php
            // Calculate stats
            $total = count($logs);
            $daily_count = 0;
            $monthly_count = 0;
            $verified_count = 0;
            $rejected_count = 0;
            
            foreach ($logs as $log) {
                if ($log->report_type == 'daily') $daily_count++;
                if ($log->report_type == 'monthly') $monthly_count++;
                if ($log->status == 'verified') $verified_count++;
                if ($log->status == 'rejected') $rejected_count++;
            }
            ?>
            
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-400">Total</div>
                        <div class="text-2xl font-bold"><?= $total ?></div>
                    </div>
                    <i class="fas fa-list text-3xl text-blue-400"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-400">Daily Reports</div>
                        <div class="text-2xl font-bold text-cyan-400"><?= $daily_count ?></div>
                    </div>
                    <i class="fas fa-calendar-day text-3xl text-cyan-400"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-400">Monthly Reports</div>
                        <div class="text-2xl font-bold text-indigo-400"><?= $monthly_count ?></div>
                    </div>
                    <i class="fas fa-calendar text-3xl text-indigo-400"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-400">Verified</div>
                        <div class="text-2xl font-bold text-green-400"><?= $verified_count ?></div>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-400"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-400">Rejected</div>
                        <div class="text-2xl font-bold text-red-400"><?= $rejected_count ?></div>
                    </div>
                    <i class="fas fa-times-circle text-3xl text-red-400"></i>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Report Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-filter mr-2"></i>Report Type
                    </label>
                    <div class="flex gap-2 flex-wrap">
                        <a href="<?= base_url('verification/history') ?>" 
                           class="filter-btn <?= !isset($_GET['report_type']) || $_GET['report_type'] == 'all' ? 'active' : '' ?>">
                            <i class="fas fa-list mr-2"></i>All
                        </a>
                        <a href="<?= base_url('verification/history?report_type=daily') ?>" 
                           class="filter-btn <?= isset($_GET['report_type']) && $_GET['report_type'] == 'daily' ? 'active' : '' ?>">
                            <i class="fas fa-calendar-day mr-2"></i>Daily
                        </a>
                        <a href="<?= base_url('verification/history?report_type=monthly') ?>" 
                           class="filter-btn <?= isset($_GET['report_type']) && $_GET['report_type'] == 'monthly' ? 'active' : '' ?>">
                            <i class="fas fa-calendar mr-2"></i>Monthly
                        </a>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-check-circle mr-2"></i>Status
                    </label>
                    <div class="flex gap-2 flex-wrap">
                        <?php
                        $report_type_param = isset($_GET['report_type']) ? '&report_type=' . $_GET['report_type'] : '';
                        $date_from_param = isset($_GET['date_from']) ? '&date_from=' . $_GET['date_from'] : '';
                        $date_to_param = isset($_GET['date_to']) ? '&date_to=' . $_GET['date_to'] : '';
                        ?>
                        <a href="<?= base_url('verification/history?' . ltrim($report_type_param . $date_from_param . $date_to_param, '&')) ?>" 
                           class="filter-btn <?= !isset($_GET['status']) ? 'active' : '' ?>">
                            All Status
                        </a>
                        <a href="<?= base_url('verification/history?status=verified' . $report_type_param . $date_from_param . $date_to_param) ?>" 
                           class="filter-btn <?= isset($_GET['status']) && $_GET['status'] == 'verified' ? 'active' : '' ?>">
                            <i class="fas fa-check-circle mr-2"></i>Verified
                        </a>
                        <a href="<?= base_url('verification/history?status=rejected' . $report_type_param . $date_from_param . $date_to_param) ?>" 
                           class="filter-btn <?= isset($_GET['status']) && $_GET['status'] == 'rejected' ? 'active' : '' ?>">
                            <i class="fas fa-times-circle mr-2"></i>Rejected
                        </a>
                    </div>
                </div>

                <!-- Date Range Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-calendar mr-2"></i>Date Range
                    </label>
                    <form method="GET" class="flex gap-2">
                        <?php if (isset($_GET['report_type'])): ?>
                        <input type="hidden" name="report_type" value="<?= $_GET['report_type'] ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['status'])): ?>
                        <input type="hidden" name="status" value="<?= $_GET['status'] ?>">
                        <?php endif; ?>
                        <input type="date" 
                               name="date_from" 
                               value="<?= isset($_GET['date_from']) ? $_GET['date_from'] : '' ?>"
                               class="flex-1 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white text-sm">
                        <input type="date" 
                               name="date_to" 
                               value="<?= isset($_GET['date_to']) ? $_GET['date_to'] : '' ?>"
                               class="flex-1 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white text-sm">
                        <button type="submit" class="btn btn-primary text-sm">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if (isset($_GET['date_from']) || isset($_GET['date_to'])): ?>
                        <a href="<?= base_url('verification/history?' . (isset($_GET['report_type']) ? 'report_type=' . $_GET['report_type'] : '') . (isset($_GET['status']) ? '&status=' . $_GET['status'] : '')) ?>" 
                           class="btn bg-gray-600 hover:bg-gray-700 text-white text-sm">
                            <i class="fas fa-times"></i>
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- History Table with Pagination -->
        <div class="glass-card rounded-lg overflow-hidden">
            <?php if (!empty($logs)): ?>
            <div class="table-container">
                <div class="table-wrapper" id="tableWrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Report Number</th>
                                <th>Admin</th>
                                <th>Report Period</th>
                                <th>Verified By</th>
                                <th>Verified At</th>
                                <th>Status</th>
                                <?php if ($is_admin || $is_superadmin): ?>
                                <th>Actions</th>
                                <?php endif; ?>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Controls -->
                <div class="pagination-container">
                    <div class="pagination-info" id="paginationInfo">
                        Showing 0 of 0 records
                    </div>
                    <div class="pagination-buttons">
                        <button id="firstPage" class="pagination-btn">
                            <i class="fas fa-angle-double-left"></i>
                            First
                        </button>
                        <button id="prevPage" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i>
                            Previous
                        </button>
                        
                        <div class="page-numbers" id="pageNumbers">
                            <!-- Page numbers will be generated here -->
                        </div>
                        
                        <button id="nextPage" class="pagination-btn">
                            Next
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        <button id="lastPage" class="pagination-btn">
                            Last
                            <i class="fas fa-angle-double-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Empty State -->
            <div class="empty-state">
                <i class="fas fa-history"></i>
                <h3 class="text-xl font-bold text-gray-400 mb-2">No Verification History</h3>
                <p class="text-gray-500">
                    Belum ada riwayat verifikasi untuk filter yang dipilih
                </p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace();
    
    // Pagination Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.getElementById('tableBody');
        const paginationInfo = document.getElementById('paginationInfo');
        const pageNumbers = document.getElementById('pageNumbers');
        const firstPageBtn = document.getElementById('firstPage');
        const prevPageBtn = document.getElementById('prevPage');
        const nextPageBtn = document.getElementById('nextPage');
        const lastPageBtn = document.getElementById('lastPage');
        
        // Data dari PHP
        const allLogs = <?= json_encode($logs) ?>;
        const isAdmin = <?= $is_admin ? 'true' : 'false' ?>;
        const isSuperadmin = <?= $is_superadmin ? 'true' : 'false' ?>;
        let baseUrl = '<?= base_url() ?>';
        
        // Normalize baseUrl - ensure it ends with /
        if (!baseUrl.endsWith('/')) {
            baseUrl += '/';
        }
        
        console.log('Base URL normalized:', baseUrl);
        
        // Configuration
        const ITEMS_PER_PAGE = 50;
        let currentPage = 1;
        let totalPages = Math.ceil(allLogs.length / ITEMS_PER_PAGE);
        
        // Initialize pagination
        function initPagination() {
            if (allLogs.length <= ITEMS_PER_PAGE) {
                document.querySelector('.pagination-container').style.display = 'none';
                renderTable(allLogs);
                updatePaginationInfo(1, allLogs.length, allLogs.length);
            } else {
                document.querySelector('.pagination-container').style.display = 'flex';
                updatePagination();
            }
        }
        
        // Update pagination state
        function updatePagination() {
            const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIndex = Math.min(startIndex + ITEMS_PER_PAGE, allLogs.length);
            const currentItems = allLogs.slice(startIndex, endIndex);
            
            renderTable(currentItems);
            updatePaginationInfo(startIndex + 1, endIndex, allLogs.length);
            updatePaginationButtons();
            renderPageNumbers();
        }
        
        // Render table rows
        function renderTable(items) {
            if (!tableBody) return;
            
            tableBody.innerHTML = '';
            
            items.forEach(log => {
                const row = document.createElement('tr');
                
                // Format date function
                const formatDate = (dateString) => {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
                };
                
                // Format datetime function
                const formatDateTime = (dateString) => {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                };
                
                // Build actions column for admin and superadmin
                let actionsHtml = '';
                if ((isAdmin || isSuperadmin) && log.status === 'verified') {
                    if (log.report_type === 'daily') {
                        // Daily report - single PDF export
                        const buttonClass = isSuperadmin ? 'action-btn-preview' : 'action-btn-pdf';
                        const buttonIcon = isSuperadmin ? 'fa-eye' : 'fa-file-pdf';
                        const buttonText = isSuperadmin ? 'Preview PDF' : 'Export PDF';
                        
                        // Add preview parameter for superadmin
                        const previewParam = isSuperadmin ? '&preview=1' : '';
                        
                        actionsHtml = `
                            <td>
                                <a href="${baseUrl}setreport/print_by_date?date=${log.report_date}${previewParam}" 
                                   target="_blank"
                                   class="action-btn ${buttonClass}"
                                   title="${buttonText}">
                                    <i class="fas ${buttonIcon}"></i>
                                    ${buttonText}
                                </a>
                            </td>
                        `;
                    } else if (log.report_type === 'monthly') {
                        // Monthly report - two PDF exports
                        const buttonClass1 = isSuperadmin ? 'action-btn-preview' : 'action-btn-pdf';
                        const buttonClass2 = isSuperadmin ? 'action-btn-preview-alt' : 'action-btn-pdf-page2';
                        const buttonIcon = isSuperadmin ? 'fa-eye' : 'fa-file-pdf';
                        const buttonText = isSuperadmin ? 'Preview' : '';
                        
                        // Add preview parameter for superadmin
                        const previewParam = isSuperadmin ? '&preview=1' : '';
                        
                        // Build URLs - ensure no double slashes
                        const url1 = `${baseUrl}monthly/export_verified_pdf?from_date=${log.from_date}&to_date=${log.to_date}${previewParam}`;
                        const url2 = `${baseUrl}monthly/export_verified_pdf_page2?from_date=${log.from_date}&to_date=${log.to_date}${previewParam}`;
                        
                        // Debug logging
                        console.log('Monthly PDF URLs:', {
                            page1: url1,
                            page2: url2,
                            from_date: log.from_date,
                            to_date: log.to_date
                        });
                        
                        actionsHtml = `
                            <td>
                                <div class="flex gap-2">
                                    <a href="${url1}" 
                                       target="_blank"
                                       class="action-btn ${buttonClass1}"
                                       title="${isSuperadmin ? 'Preview PDF Page 1' : 'Export Monthly Report PDF - Page 1'}">
                                        <i class="fas ${buttonIcon}"></i>
                                        ${buttonText} Page 1
                                    </a>
                                    <a href="${url2}" 
                                       target="_blank"
                                       class="action-btn ${buttonClass2}"
                                       title="${isSuperadmin ? 'Preview PDF Page 2' : 'Export Monthly Report PDF - Page 2'}">
                                        <i class="fas ${buttonIcon}"></i>
                                        ${buttonText} Page 2
                                    </a>
                                </div>
                            </td>
                        `;
                    }
                } else if (isAdmin || isSuperadmin) {
                    // Not verified - disabled button
                    actionsHtml = `
                        <td>
                            <span class="action-btn action-btn-disabled" title="Report belum diverifikasi">
                                <i class="fas fa-lock"></i>
                                Not Available
                            </span>
                        </td>
                    `;
                }
                
                row.innerHTML = `
                    <td>
                        ${log.report_type === 'daily' ? 
                            '<span class="badge badge-daily"><i class="fas fa-calendar-day"></i>Daily</span>' : 
                            '<span class="badge badge-monthly"><i class="fas fa-calendar"></i>Monthly</span>'
                        }
                    </td>
                    <td>
                        <div class="font-mono font-semibold text-blue-400 text-sm">
                            ${log.report_number}
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                                ${log.admin_name ? log.admin_name.charAt(0).toUpperCase() : 'A'}
                            </div>
                            <span class="text-sm">${log.admin_name || 'N/A'}</span>
                        </div>
                    </td>
                    <td>
                        ${log.report_type === 'daily' ? 
                            `<div class="text-sm">
                                <i class="fas fa-calendar-day text-cyan-400 mr-1"></i>
                                ${formatDate(log.report_date)}
                            </div>` : 
                            `<div class="text-sm">
                                <i class="fas fa-calendar text-indigo-400 mr-1"></i>
                                ${formatDate(log.from_date)} - ${formatDate(log.to_date)}
                            </div>`
                        }
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold text-sm">
                                ${log.verified_by_name ? log.verified_by_name.charAt(0).toUpperCase() : 'N'}
                            </div>
                            <span class="text-sm">${log.verified_by_name || 'N/A'}</span>
                        </div>
                    </td>
                    <td>
                        <div class="text-sm text-gray-400">
                            <i class="fas fa-clock mr-1"></i>
                            ${formatDateTime(log.verified_at)}
                        </div>
                    </td>
                    <td>
                        ${log.status === 'verified' ? 
                            '<span class="badge badge-verified"><i class="fas fa-check-circle"></i>Verified</span>' : 
                            '<span class="badge badge-rejected"><i class="fas fa-times-circle"></i>Rejected</span>'
                        }
                    </td>
                    ${actionsHtml}
                    <td>
                        ${log.verification_notes ? 
                            `<div class="max-w-xs truncate text-sm text-gray-400" title="${log.verification_notes.replace(/"/g, '&quot;')}">
                                ${log.verification_notes}
                            </div>` : 
                            '<span class="text-gray-500 text-sm">-</span>'
                        }
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Update pagination info text
        function updatePaginationInfo(start, end, total) {
            if (paginationInfo) {
                paginationInfo.textContent = `Showing ${start} to ${end} of ${total} records`;
            }
        }
        
        // Update pagination button states
        function updatePaginationButtons() {
            firstPageBtn.disabled = currentPage === 1;
            prevPageBtn.disabled = currentPage === 1;
            nextPageBtn.disabled = currentPage === totalPages;
            lastPageBtn.disabled = currentPage === totalPages;
        }
        
        // Render page number buttons
        function renderPageNumbers() {
            if (!pageNumbers) return;
            
            pageNumbers.innerHTML = '';
            
            addPageNumber(1);
            
            if (currentPage > 3) {
                addEllipsis();
            }
            
            const startPage = Math.max(2, currentPage - 1);
            const endPage = Math.min(totalPages - 1, currentPage + 1);
            
            for (let i = startPage; i <= endPage; i++) {
                if (i !== 1 && i !== totalPages) {
                    addPageNumber(i);
                }
            }
            
            if (currentPage < totalPages - 2) {
                addEllipsis();
            }
            
            if (totalPages > 1) {
                addPageNumber(totalPages);
            }
            
            function addPageNumber(page) {
                const pageElement = document.createElement('div');
                pageElement.className = `page-number ${page === currentPage ? 'active' : ''}`;
                pageElement.textContent = page;
                pageElement.addEventListener('click', () => goToPage(page));
                pageNumbers.appendChild(pageElement);
            }
            
            function addEllipsis() {
                const ellipsis = document.createElement('div');
                ellipsis.className = 'page-number ellipsis';
                ellipsis.textContent = '...';
                pageNumbers.appendChild(ellipsis);
            }
        }
        
        // Navigation functions
        function goToPage(page) {
            if (page < 1 || page > totalPages || page === currentPage) return;
            currentPage = page;
            updatePagination();
        }
        
        function goToFirstPage() { goToPage(1); }
        function goToPrevPage() { goToPage(currentPage - 1); }
        function goToNextPage() { goToPage(currentPage + 1); }
        function goToLastPage() { goToPage(totalPages); }
        
        // Event listeners
        firstPageBtn.addEventListener('click', goToFirstPage);
        prevPageBtn.addEventListener('click', goToPrevPage);
        nextPageBtn.addEventListener('click', goToNextPage);
        lastPageBtn.addEventListener('click', goToLastPage);
        
        // Initialize
        initPagination();
    });
</script>

</body>
</html>