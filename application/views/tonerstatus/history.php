<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toner Status History</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    }

    .text-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Table Styles */
    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .history-table thead {
        position: sticky;
        top: 0;
        z-index: 10;
        background: rgba(30, 41, 59, 0.98);
        backdrop-filter: blur(10px);
    }

    .history-table th {
        background: rgba(30, 41, 59, 0.98);
        color: #cbd5e1;
        padding: 16px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid rgba(102, 126, 234, 0.3);
        white-space: nowrap;
    }

    .history-table td {
        padding: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
    }

    .history-table tbody tr {
        transition: all 0.3s ease;
    }

    .history-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateX(2px);
    }

    .history-table tbody tr:nth-child(even) {
        background: rgba(30, 41, 59, 0.3);
    }

    /* Search Box */
    .search-box {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .search-box:focus-within {
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    /* Buttons */
    .btn-primary {
        background: var(--primary-gradient);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
    }

    /* Badge Styles */
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .badge-blue {
        background: rgba(59, 130, 246, 0.2);
        color: #60a5fa;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .badge-green {
        background: rgba(34, 197, 94, 0.2);
        color: #4ade80;
        border: 1px solid rgba(34, 197, 94, 0.3);
    }

    .badge-yellow {
        background: rgba(251, 191, 36, 0.2);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.3);
    }

    .badge-purple {
        background: rgba(168, 85, 247, 0.2);
        color: #a855f7;
        border: 1px solid rgba(168, 85, 247, 0.3);
    }

    /* Stats Cards */
    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fade-in {
        animation: fadeIn 0.5s ease forwards;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state i {
        font-size: 5rem;
        color: #475569;
        margin-bottom: 1.5rem;
    }

    /* Filter Section */
    .filter-section {
        background: rgba(30, 41, 59, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Date Picker */
    .date-input {
        background: rgba(15, 23, 42, 0.9);
        border: 2px solid rgba(148, 163, 184, 0.3);
        color: #f8fafc;
        border-radius: 8px;
        padding: 10px 12px;
        transition: all 0.3s ease;
    }

    .date-input:focus {
        background: rgba(15, 23, 42, 0.95);
        border-color: #94a3b8;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.1);
        outline: none;
    }

    .date-input::-webkit-calendar-picker-indicator {
        filter: invert(0.8);
        cursor: pointer;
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
                <div class="flex items-center mb-2">
                    <a href="<?= site_url('tonerstatus') ?>" class="text-gray-400 hover:text-white transition-colors mr-3">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="text-3xl font-bold text-gradient">Toner Status History</h1>
                </div>
                <p class="text-gray-400 mt-2">Complete history of all toner status records</p>
            </div>
            
            <!-- Stats -->
            <div class="flex flex-wrap gap-3">
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-database text-blue-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Total Records</p>
                        <p class="font-semibold"><?= count($history) ?></p>
                    </div>
                </div>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-clock text-purple-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Current Time</p>
                        <p class="font-semibold text-sm realtime-clock" id="realtimeClock">--:--:--</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="glass-card rounded-xl p-4 stat-card fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Total Records</p>
                        <p class="text-2xl font-bold"><?= count($history) ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-file-alt text-blue-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-xl p-4 stat-card fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Total Users</p>
                        <p class="text-2xl font-bold">
                            <?php
                            $unique_users = [];
                            foreach($history as $record) {
                                if(!empty($record['username']) && !in_array($record['username'], $unique_users)) {
                                    $unique_users[] = $record['username'];
                                }
                            }
                            echo count($unique_users);
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-users text-green-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-xl p-4 stat-card fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">This Month</p>
                        <p class="text-2xl font-bold">
                            <?php
                            $current_month = date('Y-m');
                            $month_count = 0;
                            foreach($history as $record) {
                                if(date('Y-m', strtotime($record['created_at'])) === $current_month) {
                                    $month_count++;
                                }
                            }
                            echo $month_count;
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-yellow-500/20 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-yellow-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-xl p-4 stat-card fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Today</p>
                        <p class="text-2xl font-bold">
                            <?php
                            $today = date('Y-m-d');
                            $today_count = 0;
                            foreach($history as $record) {
                                if(date('Y-m-d', strtotime($record['created_at'])) === $today) {
                                    $today_count++;
                                }
                            }
                            echo $today_count;
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <i class="fas fa-calendar-day text-purple-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter and Search Section -->
        <div class="filter-section rounded-xl p-6 mb-6 fade-in">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Search Box -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        <i class="fas fa-search mr-2"></i>Search Records
                    </label>
                    <div class="search-box rounded-lg px-4 py-2 flex items-center">
                        <i class="fas fa-search text-gray-400"></i>
                        <input type="text" 
                               id="historySearch" 
                               placeholder="Search by username, date, or printers..." 
                               class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400 ml-3">
                    </div>
                </div>

                <!-- Date Filter -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        <i class="fas fa-calendar mr-2"></i>Filter by Date
                    </label>
                    <div class="flex gap-2">
                        <input type="date" 
                               id="filterDate" 
                               class="date-input flex-1"
                               placeholder="Select date">
                        <button onclick="clearDateFilter()" 
                                class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Filters -->
            <div class="mt-4 flex flex-wrap gap-2">
                <button onclick="filterByPeriod('today')" class="px-3 py-1.5 bg-blue-600/20 hover:bg-blue-600/40 text-blue-300 rounded-lg text-xs font-medium transition-all">
                    <i class="fas fa-calendar-day mr-1"></i> Today
                </button>
                <button onclick="filterByPeriod('yesterday')" class="px-3 py-1.5 bg-purple-600/20 hover:bg-purple-600/40 text-purple-300 rounded-lg text-xs font-medium transition-all">
                    <i class="fas fa-calendar-minus mr-1"></i> Yesterday
                </button>
                <button onclick="filterByPeriod('week')" class="px-3 py-1.5 bg-green-600/20 hover:bg-green-600/40 text-green-300 rounded-lg text-xs font-medium transition-all">
                    <i class="fas fa-calendar-week mr-1"></i> This Week
                </button>
                <button onclick="filterByPeriod('month')" class="px-3 py-1.5 bg-yellow-600/20 hover:bg-yellow-600/40 text-yellow-300 rounded-lg text-xs font-medium transition-all">
                    <i class="fas fa-calendar-alt mr-1"></i> This Month
                </button>
                <button onclick="clearAllFilters()" class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600/40 text-red-300 rounded-lg text-xs font-medium transition-all">
                    <i class="fas fa-undo mr-1"></i> Clear Filters
                </button>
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

        <!-- History Table -->
        <div class="glass-card rounded-2xl overflow-hidden fade-in">
            <div class="overflow-x-auto">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th class="w-16">
                                <i class="fas fa-hashtag text-blue-400"></i>
                            </th>
                            <th>
                                <i class="fas fa-calendar mr-2 text-blue-400"></i>
                                Date & Time
                            </th>
                            <th>
                                <i class="fas fa-user mr-2 text-green-400"></i>
                                Saved By
                            </th>
                            <th>
                                <i class="fas fa-print mr-2 text-yellow-400"></i>
                                Printers
                            </th>
                            <th>
                                <i class="fas fa-info-circle mr-2 text-purple-400"></i>
                                Summary
                            </th>
                            <th class="text-center">
                                <i class="fas fa-cog mr-2 text-orange-400"></i>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        <?php if(!empty($history)): 
                            $no = 1;
                            foreach($history as $record): 
                                $toner_data = json_decode($record['toner_data'], true);
                                $printer_count = is_array($toner_data) ? count($toner_data) : 0;
                                
                                // Count toners with data
                                $toner_filled = 0;
                                if(is_array($toner_data)) {
                                    foreach($toner_data as $printer) {
                                        if(!empty($printer['black_toner']) || !empty($printer['magenta_toner']) || 
                                           !empty($printer['yellow_toner']) || !empty($printer['cyan_toner'])) {
                                            $toner_filled++;
                                        }
                                    }
                                }
                        ?>
                        <tr class="history-row" data-date="<?= $record['created_at'] ?>" data-username="<?= htmlspecialchars($record['username']) ?>" data-printers="<?= $printer_count ?>">
                            <td class="text-center">
                                <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center mx-auto">
                                    <span class="text-blue-300 text-sm font-bold"><?= $no++ ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center mr-3">
                                        <i class="fas fa-calendar-alt text-blue-400"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium"><?= date('d M Y', strtotime($record['created_at'])) ?></div>
                                        <div class="text-xs text-gray-400"><?= date('H:i:s', strtotime($record['created_at'])) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-green-400"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium"><?= htmlspecialchars($record['username'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="text-xs text-gray-400">User ID: <?= $record['user_id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="badge badge-yellow">
                                        <i class="fas fa-print"></i>
                                        <?= $printer_count ?> Printers
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <?php if($toner_filled > 0): ?>
                                    <span class="badge badge-green">
                                        <i class="fas fa-check-circle"></i>
                                        <?= $toner_filled ?> with data
                                    </span>
                                    <?php endif; ?>
                                    <?php if($printer_count - $toner_filled > 0): ?>
                                    <span class="badge badge-blue">
                                        <i class="fas fa-minus-circle"></i>
                                        <?= $printer_count - $toner_filled ?> empty
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap justify-center gap-2">
                                    <button onclick="showLoadDataConfirmation(<?= $record['id'] ?>)" 
                                            class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                            title="Load this data">
                                        <i class="fas fa-download mr-1"></i> Load
                                    </button>
                                    <button onclick="viewHistoryDetails(<?= $record['id'] ?>)" 
                                            class="bg-gray-600 hover:bg-gray-500 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                            title="View details">
                                        <i class="fas fa-eye mr-1"></i> View
                                    </button>
                                    <button onclick="showDeleteHistoryConfirmation(<?= $record['id'] ?>)" 
                                            class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                            title="Delete this record">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                    <button onclick="exportToPDF(<?= $record['id'] ?>)" 
                                            class="bg-purple-600 hover:bg-purple-500 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                            title="Export to PDF">
                                        <i class="fas fa-file-pdf mr-1"></i> PDF
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h3 class="text-xl font-semibold text-gray-300 mb-2">No History Records Found</h3>
                                    <p class="text-gray-400 mb-4">There are no toner status records saved yet.</p>
                                    <a href="<?= site_url('tonerstatus') ?>" 
                                       class="btn-primary text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center">
                                        <i class="fas fa-plus mr-2"></i>
                                        Create New Record
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- No Results Message -->
        <div id="noResultsMessage" class="hidden mt-6 text-center p-8">
            <i class="fas fa-search text-5xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-300 mb-2">No Results Found</h3>
            <p class="text-gray-400">Try adjusting your search or filter criteria</p>
        </div>

        <!-- Back Button -->
        <div class="mt-6 text-center">
            <a href="<?= site_url('tonerstatus') ?>" 
               class="inline-flex items-center px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Toner Status
            </a>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Load Data Confirmation Modal -->
<div id="loadDataModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50" style="backdrop-filter: blur(10px);">
    <div class="glass-card rounded-2xl p-8 max-w-md w-11/12">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center mr-4">
                <i class="fas fa-download text-blue-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Confirm Load Data</h2>
                <p class="text-sm text-gray-400">Current data will be replaced</p>
            </div>
        </div>
        
        <p class="mb-6 text-gray-300">
            Are you sure you want to load this data? All current unsaved toner status data will be lost and replaced with the selected record.
        </p>
        
        <div class="flex justify-end space-x-3">
            <button onclick="closeLoadDataModal()" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <button id="confirmLoadDataBtn" onclick="proceedLoadData()" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-download mr-2"></i> Load Data
            </button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteHistoryModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50" style="backdrop-filter: blur(10px);">
    <div class="glass-card rounded-2xl p-8 max-w-md w-11/12">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mr-4">
                <i class="fas fa-trash text-red-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Confirm Delete Record</h2>
                <p class="text-sm text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        
        <p class="mb-6 text-gray-300">
            Are you sure you want to delete this history record? This action cannot be reversed and the data will be permanently lost.
        </p>
        
        <div class="flex justify-end space-x-3">
            <button onclick="closeDeleteHistoryModal()" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <button id="confirmDeleteHistoryBtn" onclick="proceedDeleteHistory()" class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Record
            </button>
        </div>
    </div>
</div>

<!-- History Details Modal -->
<div id="historyDetailsModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50" style="backdrop-filter: blur(10px);">
    <div class="glass-card rounded-2xl p-6 max-w-4xl w-11/12 max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-history text-purple-400"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">History Details</h2>
                    <p class="text-sm text-gray-400" id="historyDetailsTitle">Record details</p>
                </div>
            </div>
            <button onclick="closeHistoryDetailsModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto">
            <div id="historyDetailsContent" class="space-y-4">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-3 pt-4 border-t border-gray-700">
            <button onclick="closeHistoryDetailsModal()" class="px-6 py-2 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Close
            </button>
            <button id="loadHistoryBtn" onclick="loadSelectedHistory()" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 rounded-xl text-white font-semibold transition-colors flex items-center">
                <i class="fas fa-download mr-2"></i> Load This Data
            </button>
        </div>
    </div>
</div>

<script>
let selectedLoadRecordId = null;
let selectedDeleteRecordId = null;
let selectedHistoryId = null;

// Realtime Clock
function updateRealtimeClock() {
    const clockElement = document.getElementById('realtimeClock');
    if (clockElement) {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        clockElement.textContent = `${hours}:${minutes}:${seconds}`;
    }
}

// Search functionality
document.getElementById('historySearch')?.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    filterTable();
});

// Date filter
document.getElementById('filterDate')?.addEventListener('change', function() {
    filterTable();
});

// Filter table based on search and date
function filterTable() {
    const searchTerm = document.getElementById('historySearch').value.toLowerCase();
    const filterDate = document.getElementById('filterDate').value;
    const rows = document.querySelectorAll('.history-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const date = row.getAttribute('data-date');
        const username = row.getAttribute('data-username').toLowerCase();
        const printers = row.getAttribute('data-printers');
        const rowText = row.textContent.toLowerCase();
        
        let matchesSearch = !searchTerm || rowText.includes(searchTerm);
        let matchesDate = !filterDate || date.includes(filterDate);
        
        if (matchesSearch && matchesDate) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Show/hide no results message
    const noResultsMsg = document.getElementById('noResultsMessage');
    if (visibleCount === 0 && rows.length > 0) {
        noResultsMsg.classList.remove('hidden');
    } else {
        noResultsMsg.classList.add('hidden');
    }
}

// Quick filter by period
function filterByPeriod(period) {
    const today = new Date();
    let targetDate;
    
    switch(period) {
        case 'today':
            targetDate = today;
            break;
        case 'yesterday':
            targetDate = new Date(today);
            targetDate.setDate(targetDate.getDate() - 1);
            break;
        case 'week':
            // No specific date, use custom logic
            const weekAgo = new Date(today);
            weekAgo.setDate(weekAgo.getDate() - 7);
            filterByDateRange(weekAgo, today);
            return;
        case 'month':
            const monthAgo = new Date(today);
            monthAgo.setMonth(monthAgo.getMonth() - 1);
            filterByDateRange(monthAgo, today);
            return;
    }
    
    if (targetDate) {
        const formattedDate = targetDate.toISOString().split('T')[0];
        document.getElementById('filterDate').value = formattedDate;
        filterTable();
    }
}

// Filter by date range
function filterByDateRange(startDate, endDate) {
    const rows = document.querySelectorAll('.history-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const dateStr = row.getAttribute('data-date');
        const rowDate = new Date(dateStr);
        
        if (rowDate >= startDate && rowDate <= endDate) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const noResultsMsg = document.getElementById('noResultsMessage');
    if (visibleCount === 0 && rows.length > 0) {
        noResultsMsg.classList.remove('hidden');
    } else {
        noResultsMsg.classList.add('hidden');
    }
}

// Clear date filter
function clearDateFilter() {
    document.getElementById('filterDate').value = '';
    filterTable();
}

// Clear all filters
function clearAllFilters() {
    document.getElementById('historySearch').value = '';
    document.getElementById('filterDate').value = '';
    filterTable();
}

// Export to PDF
function exportToPDF(historyId) {
    window.location.href = `<?= site_url('tonerstatus/load_data/') ?>${historyId}?export=1`;
}

// Show load data confirmation
function showLoadDataConfirmation(historyId) {
    selectedLoadRecordId = historyId;
    document.getElementById('loadDataModal').classList.remove('hidden');
    document.getElementById('loadDataModal').classList.add('flex');
}

// Close load data modal
function closeLoadDataModal() {
    document.getElementById('loadDataModal').classList.add('hidden');
    document.getElementById('loadDataModal').classList.remove('flex');
    selectedLoadRecordId = null;
}

// Proceed with loading data
function proceedLoadData() {
    if (selectedLoadRecordId) {
        window.location.href = `<?= site_url('tonerstatus/load_data/') ?>${selectedLoadRecordId}`;
    }
}

// Show delete confirmation
function showDeleteHistoryConfirmation(historyId) {
    selectedDeleteRecordId = historyId;
    document.getElementById('deleteHistoryModal').classList.remove('hidden');
    document.getElementById('deleteHistoryModal').classList.add('flex');
}

// Close delete modal
function closeDeleteHistoryModal() {
    document.getElementById('deleteHistoryModal').classList.add('hidden');
    document.getElementById('deleteHistoryModal').classList.remove('flex');
    selectedDeleteRecordId = null;
}

// Proceed with deleting history
function proceedDeleteHistory() {
    if (selectedDeleteRecordId) {
        window.location.href = `<?= site_url('tonerstatus/delete_history/') ?>${selectedDeleteRecordId}`;
    }
}

// View history details
function viewHistoryDetails(historyId) {
    selectedHistoryId = historyId;
    
    document.getElementById('historyDetailsContent').innerHTML = `
        <div class="flex justify-center items-center py-12">
            <i class="fas fa-spinner fa-spin text-3xl text-blue-400 mr-3"></i>
            <span class="text-gray-400">Loading details...</span>
        </div>
    `;
    
    fetch(`<?= site_url('tonerstatus/get_detail/') ?>${historyId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayHistoryDetails(data);
            } else {
                document.getElementById('historyDetailsContent').innerHTML = `
                    <div class="text-center py-8 text-red-400">
                        <i class="fas fa-exclamation-triangle text-3xl mb-3"></i>
                        <p>Failed to load history details</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('historyDetailsContent').innerHTML = `
                <div class="text-center py-8 text-red-400">
                    <i class="fas fa-exclamation-triangle text-3xl mb-3"></i>
                    <p>Error loading details</p>
                </div>
            `;
        });
    
    document.getElementById('historyDetailsModal').classList.remove('hidden');
    document.getElementById('historyDetailsModal').classList.add('flex');
}

// Display history details
function displayHistoryDetails(data) {
    const tonerData = JSON.parse(data.toner_data);
    let content = '';
    
    content += `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="glass-card rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-calendar text-blue-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Created</p>
                        <p class="font-semibold">${data.created_at}</p>
                    </div>
                </div>
            </div>
            <div class="glass-card rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-user text-green-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Created By</p>
                        <p class="font-semibold">${data.username}</p>
                    </div>
                </div>
            </div>
            <div class="glass-card rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-print text-yellow-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Total Printers</p>
                        <p class="font-semibold">${Object.keys(tonerData).length} printers</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    content += `<div class="space-y-3">`;
    content += `<h3 class="font-semibold text-lg mb-3">Printer Data:</h3>`;
    
    Object.keys(tonerData).forEach(rowId => {
        const printer = tonerData[rowId];
        if (printer.printer_name) {
            content += `
                <div class="glass-card rounded-lg p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h4 class="font-semibold text-blue-300">${printer.printer_name}</h4>
                            <p class="text-sm text-gray-400">${printer.printer_type} • ${printer.printer_location}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-2 text-xs">
                        ${printer.black_toner ? `<div><span class="text-gray-400">Black:</span> <span class="font-semibold">${printer.black_toner}%</span></div>` : ''}
                        ${printer.magenta_toner ? `<div><span class="text-gray-400">Magenta:</span> <span class="font-semibold">${printer.magenta_toner}%</span></div>` : ''}
                        ${printer.yellow_toner ? `<div><span class="text-gray-400">Yellow:</span> <span class="font-semibold">${printer.yellow_toner}%</span></div>` : ''}
                        ${printer.cyan_toner ? `<div><span class="text-gray-400">Cyan:</span> <span class="font-semibold">${printer.cyan_toner}%</span></div>` : ''}
                    </div>
                </div>
            `;
        }
    });
    
    content += `</div>`;
    
    document.getElementById('historyDetailsContent').innerHTML = content;
    document.getElementById('historyDetailsTitle').textContent = `Record from ${data.created_at}`;
}

// Load selected history
function loadSelectedHistory() {
    if (selectedHistoryId) {
        showLoadDataConfirmation(selectedHistoryId);
    }
}

// Close history details modal
function closeHistoryDetailsModal() {
    document.getElementById('historyDetailsModal').classList.add('hidden');
    document.getElementById('historyDetailsModal').classList.remove('flex');
    selectedHistoryId = null;
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLoadDataModal();
        closeDeleteHistoryModal();
        closeHistoryDetailsModal();
    }
});

// Close modal when clicking outside
window.onclick = function(event) {
    const loadDataModal = document.getElementById('loadDataModal');
    const deleteHistoryModal = document.getElementById('deleteHistoryModal');
    const historyModal = document.getElementById('historyDetailsModal');
    
    if (event.target == loadDataModal) {
        closeLoadDataModal();
    }
    if (event.target == deleteHistoryModal) {
        closeDeleteHistoryModal();
    }
    if (event.target == historyModal) {
        closeHistoryDetailsModal();
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Update clock immediately
    updateRealtimeClock();
    
    // Update clock every second
    setInterval(updateRealtimeClock, 1000);
    
    // Check if there's export parameter after load
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('export') === '1') {
        setTimeout(function() {
            window.location.href = '<?= site_url('tonerstatus/export_pdf') ?>';
        }, 500);
    }
});
</script>

</body>
</html>