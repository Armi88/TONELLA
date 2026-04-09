<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toner Status Report</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --black: #1f2937;
        --magenta: #ec4899;
        --yellow: #fbbf24;
        --cyan: #06b6d4;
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

    .toner-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .toner-table th {
        background: rgba(30, 41, 59, 0.9);
        color: #fff;
        padding: 12px 8px;
        text-align: center;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.1);
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .toner-table td {
        padding: 10px 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
        background: rgba(30, 41, 59, 0.5);
        transition: all 0.2s ease;
    }

    .toner-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Color headers - URUTAN BARU: BLACK, MAGENTA, YELLOW, CYAN */
    .header-black {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%) !important;
        color: #fff !important;
    }

    .header-magenta {
        background: linear-gradient(135deg, #ec4899 0%, #db2777 100%) !important;
        color: #fff !important;
    }

    .header-yellow {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
        color: #1f2937 !important;
    }

    .header-cyan {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
        color: #fff !important;
    }

    /* Color indicators for toner levels */
    .toner-level-low {
        background: rgba(239, 68, 68, 0.2);
        border-left: 3px solid #ef4444;
    }
    
    .toner-level-medium {
        background: rgba(245, 158, 11, 0.2);
        border-left: 3px solid #f59e0b;
    }
    
    .toner-level-high {
        background: rgba(34, 197, 94, 0.2);
        border-left: 3px solid #22c55e;
    }

    /* Dropdown Printer */
    .printer-select {
        width: 100%;
        min-width: 180px;
        padding: 8px 12px;
        background: rgba(15, 23, 42, 0.9);
        border: 2px solid rgba(59, 130, 246, 0.3);
        color: #f8fafc;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .printer-select:focus {
        background: rgba(15, 23, 42, 0.95);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        outline: none;
    }

    .printer-select option {
        background: rgba(30, 41, 59, 0.95);
        color: #f8fafc;
        padding: 8px;
    }

    /* Input fields */
    .toner-input {
        width: 70px;
        padding: 6px 8px;
        background: rgba(15, 23, 42, 0.9);
        border: 2px solid rgba(59, 130, 246, 0.3);
        color: #f8fafc;
        border-radius: 6px;
        text-align: center;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .toner-input:focus {
        background: rgba(15, 23, 42, 0.95);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        outline: none;
    }

    .yield-input {
        width: 80px;
    }

    /* PERBAIKAN: Warna kalender tidak hitam */
    .date-input {
        width: 110px;
        padding: 6px 8px;
        background: rgba(15, 23, 42, 0.9);
        border: 2px solid rgba(148, 163, 184, 0.3);
        color: #f8fafc;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .date-input:focus {
        background: rgba(15, 23, 42, 0.95);
        border-color: #94a3b8;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.1);
        outline: none;
    }


    .date-input:hover {
        background: rgba(71, 85, 105, 0.95) !important;
        border-color: rgba(148, 163, 184, 0.7);
    }

    /* Untuk browser WebKit (Chrome, Safari, Edge) */
    .date-input::-webkit-calendar-picker-indicator {
        filter: invert(0.8); /* Membuat ikon kalender lebih terang */
        cursor: pointer;
    }

    .date-input::-webkit-datetime-edit {
        color: #ffffff;
    }

    .date-input::-webkit-datetime-edit-fields-wrapper {
        color: #ffffff;
    }

    .date-input::-webkit-datetime-edit-text {
        color: #cbd5e1;
    }

    .date-input::-webkit-datetime-edit-month-field {
        color: #ffffff;
    }

    .date-input::-webkit-datetime-edit-day-field {
        color: #ffffff;
    }

    .date-input::-webkit-datetime-edit-year-field {
        color: #ffffff;
    }

    /* Location input - auto-filled, readonly */
    .location-display {
        width: 150px;
        padding: 6px 8px;
        background: rgba(15, 23, 42, 0.5) !important;
        border: 1px solid rgba(100, 116, 139, 0.3);
        color: #cbd5e1;
        border-radius: 6px;
        text-align: center;
        font-weight: 500;
        font-size: 0.85rem;
    }

    /* Action buttons */
    .btn-add-row {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-delete-row {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-delete-row:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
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
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        transition: all 0.3s ease;
    }

    .floating-actions {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        z-index: 100;
    }

    .floating-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .floating-btn:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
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

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fade-in {
        animation: fadeIn 0.5s ease forwards;
    }

    .row-number {
        font-weight: bold;
        color: #3b82f6;
        font-size: 1rem;
    }

    /* History table styles */
    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th {
        background: rgba(30, 41, 59, 0.8);
        color: #cbd5e1;
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .history-table td {
        padding: 12px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
    }

    .history-table tr:hover {
        background: rgba(255, 255, 255, 0.05);
    }

    /* Load History Modal Styles */
    .history-item {
        transition: all 0.3s ease;
    }

    .history-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .check-icon {
        transition: all 0.3s ease;
    }

    /* Delete button styles */
    .btn-delete-history {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 0.75rem;
    }

    .btn-delete-history:hover {
        transform: scale(1.05);
        box-shadow: 0 3px 10px rgba(239, 68, 68, 0.3);
    }
    /* Custom radio button styles */
    input[type="radio"] {
        background-color: rgba(15, 23, 42, 0.9);
        border: 2px solid rgba(59, 130, 246, 0.5);
    }

    input[type="radio"]:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }

    input[type="radio"]:focus {
        ring: 2px;
        ring-color: #3b82f6;
    }

    /* Selection styles */
    .history-item.selected {
        background: rgba(59, 130, 246, 0.2) !important;
        border-color: #3b82f6 !important;
    }

    /* Table improvements */
    .table-container {
        overflow-x: auto;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .toner-table tbody tr:nth-child(even) {
        background: rgba(30, 41, 59, 0.3);
    }

    .toner-table tbody tr:nth-child(odd) {
        background: rgba(30, 41, 59, 0.5);
    }

    .toner-table tbody tr:hover {
        background: rgba(59, 130, 246, 0.1);
    }

    /* Column grouping */
    .color-group {
        position: relative;
    }

    .color-group::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 1px;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Responsive improvements */
    @media (max-width: 1200px) {
        .toner-table {
            font-size: 0.8rem;
        }
        
        .toner-input {
            width: 60px;
        }
        
        .yield-input {
            width: 70px;
        }
        
        .date-input {
            width: 100px;
        }
        
        .location-display {
            width: 120px;
        }
    }

    @media (max-width: 768px) {
        .table-container {
            font-size: 0.75rem;
        }
        
        .printer-select {
            min-width: 150px;
        }
    }

    /* Highlight important cells */
    .highlight-cell {
        font-weight: bold;
        background: rgba(59, 130, 246, 0.2);
    }

    /* Empty cell styling */
    .empty-cell {
        color: #6b7280;
        font-style: italic;
    }
    /* Scroll bar untuk Recent History Table */
    .history-section {
        position: relative;
    }

    .history-table-wrapper {
        max-height: 450px;
        overflow-y: auto;
        overflow-x: hidden;
        position: relative;
        border-radius: 12px;
        background: rgba(30, 41, 59, 0.3);
    }

    /* Custom scrollbar untuk history table */
    .history-table-wrapper::-webkit-scrollbar {
        width: 10px;
    }

    .history-table-wrapper::-webkit-scrollbar-track {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 10px;
        margin: 8px 0;
    }

    .history-table-wrapper::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        border: 2px solid rgba(30, 41, 59, 0.5);
    }

    .history-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    /* Firefox scrollbar */
    .history-table-wrapper {
        scrollbar-width: thin;
        scrollbar-color: rgba(102, 126, 234, 0.7) rgba(30, 41, 59, 0.5);
    }

    /* Sticky header untuk history table */
    .history-table thead {
        position: sticky;
        top: 0;
        z-index: 10;
        background: rgba(30, 41, 59, 0.98);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .history-table th {
        background: rgba(30, 41, 59, 0.98);
        color: #cbd5e1;
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid rgba(102, 126, 234, 0.3);
    }

    .history-table td {
        padding: 12px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        background: transparent;
    }

    .history-table tbody tr {
        transition: all 0.3s ease;
    }

    .history-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateX(2px);
    }

    /* Scroll indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 40px;
        background: linear-gradient(to top, rgba(30, 41, 59, 0.8), transparent);
        pointer-events: none;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 8px;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .scroll-indicator.hidden {
        opacity: 0;
    }

    .scroll-indicator i {
        color: #60a5fa;
        font-size: 1.2rem;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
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
                <h1 class="text-3xl font-bold text-gradient">Toner Status Report</h1>
                <p class="text-gray-400 mt-2">Monitoring toner levels with Location - BMYK Order</p>
            </div>
            
            <!-- Info Cards -->
            <div class="flex gap-3">
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-print text-blue-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Available Printers</p>
                        <p class="font-semibold"><?= count($printers) ?></p>
                    </div>
                </div>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-calendar text-purple-400 mr-2"></i>
                    <div>
                        <p class="text-xs text-gray-400">Date</p>
                        <p class="font-semibold text-sm"><?= date('d M Y') ?></p>
                    </div>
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

        <!-- Add Printer Button -->
        <div class="mb-4">
            <button type="button" onclick="addPrinterRow()" class="btn-add-row">
                <i class="fas fa-plus"></i>
                Add Printer Row
            </button>
            <span class="ml-4 text-sm text-gray-400">
                <i class="fas fa-info-circle mr-1"></i>
                Select printer from dropdown and fill in toner data
            </span>
        </div>

        <!-- Form Input -->
        <form action="<?= site_url('tonerstatus/save_toner_data') ?>" method="post" id="tonerStatusForm">
            <div class="glass-card rounded-2xl p-6">
                <div class="table-container">
                    <table class="toner-table" id="tonerTable">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 50px;">NO</th>
                                <th rowspan="2" style="min-width: 200px;">NAMA PRINTER</th>
                                <th rowspan="2" style="min-width: 120px;">TYPE</th>
                                <th rowspan="2" style="min-width: 150px;">LOCATION</th>

                                <!-- BLACK -->
                                <th colspan="4" class="header-black color-group">BLACK</th>
                                
                                <!-- MAGENTA -->
                                <th colspan="4" class="header-magenta color-group">MAGENTA</th>
                                
                                <!-- YELLOW -->
                                <th colspan="4" class="header-yellow color-group">YELLOW</th>
                                
                                <!-- CYAN -->
                                <th colspan="4" class="header-cyan">CYAN</th>
                                
                                <th rowspan="2" style="width: 80px;">ACTION</th>
                            </tr>
                            <tr>
                                <!-- Black sub-headers -->
                                <th class="header-black">TONER<br>[%]</th>
                                <th class="header-black">YIELD<br>[Lbr]</th>
                                <th class="header-black">PLAN</th>
                                <th class="header-black">REALISASI</th>

                                <!-- Magenta sub-headers -->
                                <th class="header-magenta">TONER<br>[%]</th>
                                <th class="header-magenta">YIELD<br>[Lbr]</th>
                                <th class="header-magenta">PLAN</th>
                                <th class="header-magenta">REALISASI</th>
                                
                                <!-- Yellow sub-headers -->
                                <th class="header-yellow">TONER<br>[%]</th>
                                <th class="header-yellow">YIELD<br>[Lbr]</th>
                                <th class="header-yellow">PLAN</th>
                                <th class="header-yellow">REALISASI</th>
                                
                                <!-- Cyan sub-headers -->
                                <th class="header-cyan">TONER<br>[%]</th>
                                <th class="header-cyan">YIELD<br>[Lbr]</th>
                                <th class="header-cyan">PLAN</th>
                                <th class="header-cyan">REALISASI</th>
                            </tr>
                        </thead>
                        <tbody id="tonerTableBody">
                            <!-- Rows akan ditambahkan via JavaScript -->
                            <?php 
                            // Load saved data if exists
                            $saved_data = $this->session->userdata('toner_status_data');
                            if (!empty($saved_data)):
                                $row_num = 1;
                                foreach($saved_data as $row_id => $row_data):
                            ?>
                            <tr data-row-id="<?= $row_id ?>">
                                <td class="row-number"><?= $row_num++ ?></td>
                                <td>
                                    <select name="data[<?= $row_id ?>][printer_id]" class="printer-select" onchange="updatePrinterInfo(this)" required>
                                        <option value="">-- Select Printer --</option>
                                        <?php foreach($printers as $printer): ?>
                                            <option value="<?= $printer->id ?>" 
                                                    data-type="<?= htmlspecialchars($printer->type, ENT_QUOTES) ?>"
                                                    data-location="<?= htmlspecialchars($printer->location, ENT_QUOTES) ?>"
                                                    <?= (isset($row_data['printer_id']) && $row_data['printer_id'] == $printer->id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($printer->printer_id, ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="data[<?= $row_id ?>][printer_type]" class="printer-type-display location-display" 
                                           value="<?= isset($row_data['printer_type']) ? htmlspecialchars($row_data['printer_type'], ENT_QUOTES) : '' ?>" 
                                           readonly>
                                </td>
                                <td>
                                    <input type="text" name="data[<?= $row_id ?>][printer_location]" class="printer-location-display location-display" 
                                           value="<?= isset($row_data['printer_location']) ? htmlspecialchars($row_data['printer_location'], ENT_QUOTES) : '' ?>" 
                                           readonly>
                                </td>
                                
                                <!-- BLACK -->
                                <td><input type="number" name="data[<?= $row_id ?>][black_toner]" class="toner-input" min="0" max="100" value="<?= $row_data['black_toner'] ?? '' ?>" placeholder="%" onchange="updateTonerLevel(this)"></td>
                                <td><input type="number" name="data[<?= $row_id ?>][black_yield]" class="toner-input yield-input" min="0" value="<?= $row_data['black_yield'] ?? '' ?>" placeholder="Lbr"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][black_plan]" class="date-input" value="<?= $row_data['black_plan'] ?? '' ?>"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][black_realisasi]" class="date-input" value="<?= $row_data['black_realisasi'] ?? '' ?>"></td>
                                
                                <!-- MAGENTA -->
                                <td><input type="number" name="data[<?= $row_id ?>][magenta_toner]" class="toner-input" min="0" max="100" value="<?= $row_data['magenta_toner'] ?? '' ?>" placeholder="%" onchange="updateTonerLevel(this)"></td>
                                <td><input type="number" name="data[<?= $row_id ?>][magenta_yield]" class="toner-input yield-input" min="0" value="<?= $row_data['magenta_yield'] ?? '' ?>" placeholder="Lbr"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][magenta_plan]" class="date-input" value="<?= $row_data['magenta_plan'] ?? '' ?>"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][magenta_realisasi]" class="date-input" value="<?= $row_data['magenta_realisasi'] ?? '' ?>"></td>
                                
                                <!-- YELLOW -->
                                <td><input type="number" name="data[<?= $row_id ?>][yellow_toner]" class="toner-input" min="0" max="100" value="<?= $row_data['yellow_toner'] ?? '' ?>" placeholder="%" onchange="updateTonerLevel(this)"></td>
                                <td><input type="number" name="data[<?= $row_id ?>][yellow_yield]" class="toner-input yield-input" min="0" value="<?= $row_data['yellow_yield'] ?? '' ?>" placeholder="Lbr"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][yellow_plan]" class="date-input" value="<?= $row_data['yellow_plan'] ?? '' ?>"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][yellow_realisasi]" class="date-input" value="<?= $row_data['yellow_realisasi'] ?? '' ?>"></td>
                                
                                <!-- CYAN -->
                                <td><input type="number" name="data[<?= $row_id ?>][cyan_toner]" class="toner-input" min="0" max="100" value="<?= $row_data['cyan_toner'] ?? '' ?>" placeholder="%" onchange="updateTonerLevel(this)"></td>
                                <td><input type="number" name="data[<?= $row_id ?>][cyan_yield]" class="toner-input yield-input" min="0" value="<?= $row_data['cyan_yield'] ?? '' ?>" placeholder="Lbr"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][cyan_plan]" class="date-input" value="<?= $row_data['cyan_plan'] ?? '' ?>"></td>
                                <td><input type="date" name="data[<?= $row_id ?>][cyan_realisasi]" class="date-input" value="<?= $row_data['cyan_realisasi'] ?? '' ?>"></td>
                                
                                <td>
                                    <button type="button" onclick="deletePrinterRow(this)" class="btn-delete-row">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php 
                                endforeach;
                            endif; 
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Empty State -->
                <div id="emptyState" class="text-center py-12 <?= !empty($saved_data) ? 'hidden' : '' ?>">
                    <i class="fas fa-table text-6xl text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-300 mb-2">No Printer Data Yet</h3>
                    <p class="text-gray-400 mb-4">Click "Add Printer Row" button to start adding toner data</p>
                    <button type="button" onclick="addPrinterRow()" class="btn-add-row">
                        <i class="fas fa-plus"></i>
                        Add First Printer
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-wrap gap-4 justify-center" id="actionButtons" style="<?= empty($saved_data) ? 'display: none;' : '' ?>">
                <button type="submit" class="btn-success text-white px-8 py-4 rounded-xl font-semibold text-lg flex items-center shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-save mr-3 text-xl"></i>
                    Save Toner Status
                </button>
                
                <button type="button" onclick="window.location.href='<?= site_url('tonerstatus/export_pdf') ?>'" class="btn-danger text-white px-8 py-4 rounded-xl font-semibold text-lg flex items-center shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-file-pdf mr-3 text-xl"></i>
                    Export to PDF
                </button>
                
                <button type="button" onclick="confirmClearData()" class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-4 rounded-xl font-semibold text-lg flex items-center shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-trash-alt mr-3 text-xl"></i>
                    Clear All Data
                </button>
            </div>
        </form>

       <!-- Current Status Info -->
        <?php if($this->session->userdata('toner_status_data')): ?>
        <?php $status = $this->session->userdata('toner_status_info'); ?>
        <div class="mt-8 glass-card rounded-2xl p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                Current Status Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="flex items-center">
                    <i class="fas fa-calendar-check text-green-400 mr-2"></i>
                    <span class="text-gray-400">Last Updated:</span>
                    <span class="ml-2 font-semibold"><?= isset($status['updated_at']) ? date('d M Y', strtotime($status['updated_at'])) : date('d M Y') ?></span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-clock text-yellow-400 mr-2"></i>
                    <span class="text-gray-400">Current Time:</span>
                    <span class="ml-2 font-semibold realtime-clock" id="realtimeClock">--:--:--</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user text-purple-400 mr-2"></i>
                    <span class="text-gray-400">Updated By:</span>
                    <span class="ml-2 font-semibold"><?= isset($status['updated_by']) ? htmlspecialchars($status['updated_by'], ENT_QUOTES, 'UTF-8') : $this->session->userdata('username') ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- History Section with Scroll Bar -->
        <div class="mt-8 glass-card rounded-2xl p-6 history-section">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold flex items-center">
                    <i class="fas fa-history text-purple-400 mr-2"></i>
                    Recent Toner Status Records
                    <span class="ml-3 px-3 py-1 bg-purple-500/20 text-purple-300 text-xs rounded-full">
                        Scroll to view more
                    </span>
                </h3>
                <?php if(!empty($recent_history)): ?>
                <span class="text-sm text-gray-400">
                    <i class="fas fa-database mr-1"></i>
                    Showing <?= count($recent_history) ?> records
                </span>
                <?php endif; ?>
            </div>
            
            <?php if(empty($recent_history)): ?>
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-4xl text-gray-600 mb-4"></i>
                    <p class="text-gray-400">No history records found</p>
                    <p class="text-sm text-gray-500 mt-2">Saved records will appear here</p>
                </div>
            <?php else: ?>
                <!-- Table Wrapper with Scroll -->
                <div class="history-table-wrapper" id="historyTableWrapper">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th class="text-left py-3 px-4">
                                    <i class="fas fa-calendar mr-2 text-blue-400"></i>
                                    Date & Time
                                </th>
                                <th class="text-left py-3 px-4">
                                    <i class="fas fa-user mr-2 text-green-400"></i>
                                    Saved By
                                </th>
                                <th class="text-left py-3 px-4">
                                    <i class="fas fa-print mr-2 text-yellow-400"></i>
                                    Printers
                                </th>
                                <th class="text-left py-3 px-4">
                                    <i class="fas fa-cog mr-2 text-purple-400"></i>
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_history as $record): ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar text-blue-400 mr-2 text-xs"></i>
                                        <span class="font-medium"><?= htmlspecialchars($record['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center mr-2">
                                            <i class="fas fa-user text-green-400 text-xs"></i>
                                        </div>
                                        <span class="font-medium"><?= htmlspecialchars($record['username'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center mr-2">
                                            <i class="fas fa-print text-yellow-400 text-xs"></i>
                                        </div>
                                        <span class="font-medium"><?= $record['total_printers'] ?> printers</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex flex-wrap gap-2">
                                        <button onclick="showLoadDataConfirmation(<?= $record['id'] ?>)" 
                                                class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                                title="Load this data">
                                            <i class="fas fa-download mr-1"></i> Load
                                        </button>
                                        <button onclick="viewHistoryDetails(<?= $record['id'] ?>)" 
                                                class="bg-gray-600 hover:bg-gray-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                                title="View details">
                                            <i class="fas fa-eye mr-1"></i> View
                                        </button>
                                        <button onclick="showDeleteHistoryConfirmation(<?= $record['id'] ?>)" 
                                                class="bg-red-600 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                                title="Delete this record">
                                            <i class="fas fa-trash mr-1"></i> Delete
                                        </button>
                                        <button onclick="exportToPDF(<?= $record['id'] ?>)" 
                                                class="bg-purple-600 hover:bg-purple-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center shadow-lg hover:shadow-xl hover:scale-105"
                                                title="Export to PDF">
                                            <i class="fas fa-file-pdf mr-1"></i> PDF
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Scroll Indicator -->
                <div class="scroll-indicator" id="scrollIndicator">
                    <i class="fas fa-chevron-down"></i>
                </div>
                
                <!-- View More Button -->
                <div class="mt-4 text-center">
                    <a href="<?= site_url('tonerstatus/history') ?>" 
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl hover:scale-105">
                        <i class="fas fa-list mr-2"></i> View Full History
                    </a>
                </div>
            <?php endif; ?>
        </div>
               
    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Floating Action Buttons -->
<div class="floating-actions">
    <button type="button" onclick="document.getElementById('tonerStatusForm').submit()" class="floating-btn btn-success" title="Quick Save">
        <i class="fas fa-save"></i>
    </button>
    <button type="button" onclick="addPrinterRow()" class="floating-btn btn-primary" title="Add Printer">
        <i class="fas fa-plus"></i>
    </button>
    <!-- Tombol Load History telah dihapus -->
</div>

<!-- Clear Data Confirmation Modal -->
<div id="clearDataModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50" style="backdrop-filter: blur(10px);">
    <div class="glass-card rounded-2xl p-8 max-w-md w-11/12">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mr-4">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Confirm Clear Data</h2>
                <p class="text-sm text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        
        <p class="mb-6 text-gray-300">
            Are you sure you want to clear all toner status data? All saved information will be permanently removed.
        </p>
        
        <div class="flex justify-end space-x-3">
            <button onclick="closeClearDataModal()" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                Cancel
            </button>
            <a href="<?= site_url('tonerstatus/clear_data') ?>" class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash-alt mr-2"></i> Clear All Data
            </a>
        </div>
    </div>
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

<!-- Delete History Confirmation Modal -->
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

<!-- Template for printer row -->
<template id="printerRowTemplate">
    <tr data-row-id="">
        <td class="row-number"></td>
        <td>
            <select name="" class="printer-select" onchange="updatePrinterInfo(this)" required>
                <option value="">-- Select Printer --</option>
                <?php foreach($printers as $printer): ?>
                    <option value="<?= $printer->id ?>" 
                            data-type="<?= htmlspecialchars($printer->type, ENT_QUOTES) ?>"
                            data-location="<?= htmlspecialchars($printer->location, ENT_QUOTES) ?>">
                        <?= htmlspecialchars($printer->printer_id, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <input type="text" name="" class="printer-type-display location-display" readonly>
        </td>
        <td>
            <input type="text" name="" class="printer-location-display location-display" readonly>
        </td>
        
        <!-- BLACK -->
        <td><input type="number" name="" class="toner-input" min="0" max="100" placeholder="%" onchange="updateTonerLevel(this)"></td>
        <td><input type="number" name="" class="toner-input yield-input" min="0" placeholder="Lbr"></td>
        <td><input type="date" name="" class="date-input"></td>
        <td><input type="date" name="" class="date-input"></td>
        
        <!-- MAGENTA -->
        <td><input type="number" name="" class="toner-input" min="0" max="100" placeholder="%" onchange="updateTonerLevel(this)"></td>
        <td><input type="number" name="" class="toner-input yield-input" min="0" placeholder="Lbr"></td>
        <td><input type="date" name="" class="date-input"></td>
        <td><input type="date" name="" class="date-input"></td>
        
        <!-- YELLOW -->
        <td><input type="number" name="" class="toner-input" min="0" max="100" placeholder="%" onchange="updateTonerLevel(this)"></td>
        <td><input type="number" name="" class="toner-input yield-input" min="0" placeholder="Lbr"></td>
        <td><input type="date" name="" class="date-input"></td>
        <td><input type="date" name="" class="date-input"></td>
        
        <!-- CYAN -->
        <td><input type="number" name="" class="toner-input" min="0" max="100" placeholder="%" onchange="updateTonerLevel(this)"></td>
        <td><input type="number" name="" class="toner-input yield-input" min="0" placeholder="Lbr"></td>
        <td><input type="date" name="" class="date-input"></td>
        <td><input type="date" name="" class="date-input"></td>
        
        <td>
            <button type="button" onclick="deletePrinterRow(this)" class="btn-delete-row">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<script>
let rowCounter = <?= !empty($saved_data) ? count($saved_data) : 0 ?>;
let selectedHistoryId = null;
let selectedLoadHistoryId = null;
let selectedLoadRecordId = null;
let selectedDeleteRecordId = null;

// Add new printer row
function addPrinterRow() {
    rowCounter++;
    const template = document.getElementById('printerRowTemplate');
    const clone = template.content.cloneNode(true);
    const tr = clone.querySelector('tr');
    
    // Set row ID
    const rowId = 'row_' + Date.now();
    tr.setAttribute('data-row-id', rowId);
    
    // Update row number
    tr.querySelector('.row-number').textContent = rowCounter;
    
    // Update all input names with unique row ID
    const printerSelect = tr.querySelector('.printer-select');
    printerSelect.name = `data[${rowId}][printer_id]`;
    
    const typeInput = tr.querySelector('.printer-type-display');
    typeInput.name = `data[${rowId}][printer_type]`;
    
    const locationInput = tr.querySelector('.printer-location-display');
    locationInput.name = `data[${rowId}][printer_location]`;
    
    // Update toner inputs
    const tonerInputs = tr.querySelectorAll('.toner-input');
    const colors = ['black', 'magenta', 'yellow', 'cyan'];
    let colorIndex = 0;
    let isYield = false;
    
    tonerInputs.forEach((input, index) => {
        const fieldType = input.classList.contains('yield-input') ? 'yield' : 'toner';
        input.name = `data[${rowId}][${colors[colorIndex]}_${fieldType}]`;
        
        if (fieldType === 'yield') {
            colorIndex++;
        }
    });
    
    // Update date inputs
    const dateInputs = tr.querySelectorAll('.date-input');
    colorIndex = 0;
    let planRealisasi = 'plan';
    
    dateInputs.forEach((input, index) => {
        input.name = `data[${rowId}][${colors[colorIndex]}_${planRealisasi}]`;
        
        if (planRealisasi === 'plan') {
            planRealisasi = 'realisasi';
        } else {
            planRealisasi = 'plan';
            colorIndex++;
        }
    });
    
    // Append to table body
    document.getElementById('tonerTableBody').appendChild(tr);
    
    // Hide empty state and show action buttons
    document.getElementById('emptyState').classList.add('hidden');
    document.getElementById('actionButtons').style.display = 'flex';
    
    // Focus on printer select
    tr.querySelector('.printer-select').focus();
}

// Delete printer row
function deletePrinterRow(button) {
    if (confirm('Are you sure you want to delete this row?')) {
        const row = button.closest('tr');
        row.remove();
        
        // Update row numbers
        updateRowNumbers();
        
        // Check if table is empty
        const tbody = document.getElementById('tonerTableBody');
        if (tbody.children.length === 0) {
            document.getElementById('emptyState').classList.remove('hidden');
            document.getElementById('actionButtons').style.display = 'none';
            rowCounter = 0;
        }
    }
}

// Update printer type AND location when printer selected
function updatePrinterInfo(select) {
    const selectedOption = select.options[select.selectedIndex];
    const printerType = selectedOption.getAttribute('data-type') || '';
    const printerLocation = selectedOption.getAttribute('data-location') || '';
    const row = select.closest('tr');
    
    const typeInput = row.querySelector('.printer-type-display');
    typeInput.value = printerType;
    
    const locationInput = row.querySelector('.printer-location-display');
    locationInput.value = printerLocation;
}

// Update toner level color indicator
function updateTonerLevel(input) {
    const value = parseInt(input.value);
    const parentTd = input.parentElement;
    
    // Remove existing classes
    parentTd.classList.remove('toner-level-low', 'toner-level-medium', 'toner-level-high');
    
    if (isNaN(value)) return;
    
    // Add appropriate class based on value
    if (value <= 20) {
        parentTd.classList.add('toner-level-low');
    } else if (value <= 50) {
        parentTd.classList.add('toner-level-medium');
    } else {
        parentTd.classList.add('toner-level-high');
    }
}

// Update row numbers
function updateRowNumbers() {
    const rows = document.querySelectorAll('#tonerTableBody tr');
    rows.forEach((row, index) => {
        row.querySelector('.row-number').textContent = index + 1;
    });
    rowCounter = rows.length;
}

// Show load data confirmation modal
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

// Show delete history confirmation modal
function showDeleteHistoryConfirmation(historyId) {
    selectedDeleteRecordId = historyId;
    document.getElementById('deleteHistoryModal').classList.remove('hidden');
    document.getElementById('deleteHistoryModal').classList.add('flex');
}

// Close delete history modal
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
    
    // Show loading
    document.getElementById('historyDetailsContent').innerHTML = `
        <div class="flex justify-center items-center py-12">
            <i class="fas fa-spinner fa-spin text-3xl text-blue-400 mr-3"></i>
            <span class="text-gray-400">Loading details...</span>
        </div>
    `;
    
    // Fetch data via AJAX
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
    
    // Show modal
    document.getElementById('historyDetailsModal').classList.remove('hidden');
    document.getElementById('historyDetailsModal').classList.add('flex');
    
    // Update load button
    document.getElementById('loadHistoryBtn').setAttribute('onclick', `loadSelectedHistory()`);
}

// Display history details
function displayHistoryDetails(data) {
    const tonerData = JSON.parse(data.toner_data);
    let content = '';
    
    // Header info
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
    
    // Printer data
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

// Load history data to form
function loadHistoryData(historyId) {
    showLoadDataConfirmation(historyId);
}

// Load selected history
function loadSelectedHistory() {
    if (selectedHistoryId) {
        showLoadDataConfirmation(selectedHistoryId);
    }
}

// Modal functions
function confirmClearData() {
    document.getElementById('clearDataModal').classList.remove('hidden');
    document.getElementById('clearDataModal').classList.add('flex');
}

function closeClearDataModal() {
    document.getElementById('clearDataModal').classList.add('hidden');
    document.getElementById('clearDataModal').classList.remove('flex');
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
        closeClearDataModal();
        closeHistoryDetailsModal();
        closeLoadDataModal();
        closeDeleteHistoryModal();
    }
});

// Close modal when clicking outside
window.onclick = function(event) {
    const clearModal = document.getElementById('clearDataModal');
    const historyModal = document.getElementById('historyDetailsModal');
    const loadDataModal = document.getElementById('loadDataModal');
    const deleteHistoryModal = document.getElementById('deleteHistoryModal');
    
    if (event.target == clearModal) {
        closeClearDataModal();
    }
    if (event.target == historyModal) {
        closeHistoryDetailsModal();
    }
    if (event.target == loadDataModal) {
        closeLoadDataModal();
    }
    if (event.target == deleteHistoryModal) {
        closeDeleteHistoryModal();
    }
}

// Form validation
document.getElementById('tonerStatusForm').addEventListener('submit', function(e) {
    const tbody = document.getElementById('tonerTableBody');
    if (tbody.children.length === 0) {
        e.preventDefault();
        alert('Please add at least one printer row before saving.');
        return false;
    }
    
    // Check if at least one printer is selected
    let hasSelectedPrinter = false;
    const selects = tbody.querySelectorAll('.printer-select');
    selects.forEach(select => {
        if (select.value) {
            hasSelectedPrinter = true;
        }
    });
    
    if (!hasSelectedPrinter) {
        e.preventDefault();
        alert('Please select at least one printer.');
        return false;
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // If no saved data, show empty state
    const tbody = document.getElementById('tonerTableBody');
    if (tbody.children.length === 0) {
        document.getElementById('emptyState').classList.remove('hidden');
        document.getElementById('actionButtons').style.display = 'none';
    }
    
    // Initialize toner level indicators for existing data
    const tonerInputs = document.querySelectorAll('.toner-input');
    tonerInputs.forEach(input => {
        if (!input.classList.contains('yield-input')) {
            updateTonerLevel(input);
        }
    });
});
// Realtime Clock Function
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

// Export to PDF function
function exportToPDF(historyId) {
    // Load data terlebih dahulu
    window.location.href = `<?= site_url('tonerstatus/load_data/') ?>${historyId}?export=1`;
}

// Initialize realtime clock
document.addEventListener('DOMContentLoaded', function() {
    // Update clock immediately
    updateRealtimeClock();
    
    // Update clock every second
    setInterval(updateRealtimeClock, 1000);
    
    // Check if there's export parameter after load
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('export') === '1') {
        // Wait a bit for data to be loaded, then export
        setTimeout(function() {
            window.location.href = '<?= site_url('tonerstatus/export_pdf') ?>';
        }, 500);
    }
});
// Scroll indicator handler
document.addEventListener('DOMContentLoaded', function() {
    const historyWrapper = document.getElementById('historyTableWrapper');
    const scrollIndicator = document.getElementById('scrollIndicator');
    
    if (historyWrapper && scrollIndicator) {
        // Check if scrollable
        function checkScrollable() {
            if (historyWrapper.scrollHeight > historyWrapper.clientHeight) {
                scrollIndicator.style.display = 'flex';
            } else {
                scrollIndicator.style.display = 'none';
            }
        }
        
        // Hide indicator when scrolled to bottom
        historyWrapper.addEventListener('scroll', function() {
            const isScrolledToBottom = historyWrapper.scrollHeight - historyWrapper.scrollTop <= historyWrapper.clientHeight + 10;
            
            if (isScrolledToBottom) {
                scrollIndicator.classList.add('hidden');
            } else {
                scrollIndicator.classList.remove('hidden');
            }
        });
        
        // Initial check
        checkScrollable();
        
        // Recheck on window resize
        window.addEventListener('resize', checkScrollable);
    }
});
</script>

</body>
</html>