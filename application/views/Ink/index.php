<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Toner</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
<style>
:root {
  --primary: #3b82f6;
  --primary-dark: #1d4ed8;
  --success: #10b981;
  --warning: #f59e0b;
  --danger: #ef4444;
  --dark-bg: #111827;
  --card-bg: #1f2937;
  --border-color: #374151;
  --text-primary: #f9fafb;
  --text-secondary: #d1d5db;
}

* {
  box-sizing: border-box;
}

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
  background-color: var(--dark-bg);
  color: var(--text-primary);
  line-height: 1.6;
}

.modal-backdrop {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  justify-content: center;
  align-items: center;
  z-index: 1000;
  backdrop-filter: blur(4px);
  padding: 1rem;
  scrollbar-width: thin;
  scrollbar-color: #4B5563 transparent;
}

.modal-backdrop.active {
  display: flex;
}

.modal-content {
  background: var(--card-bg);
  padding: 2rem;
  border-radius: 12px;
  max-width: 900px;
  width: 100%;
  color: var(--text-primary);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
  animation: slideIn 0.3s ease-out;
  max-height: 90vh;
  overflow-y: auto;
  border: 1px solid var(--border-color);
}

@keyframes slideIn {
  from {
    transform: translateY(-20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.item-row {
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.25rem;
  margin-bottom: 1rem;
  background: rgba(30, 41, 59, 0.5);
  transition: all 0.2s ease;
}

.item-row:hover {
  border-color: #4b5563;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
}

.remove-item {
  background: var(--danger);
  color: white;
  border: none;
  border-radius: 6px;
  padding: 0.5rem 0.75rem;
  cursor: pointer;
  transition: background 0.3s;
  font-size: 0.875rem;
  font-weight: 500;
}

.remove-item:hover {
  background: #dc2626;
}

.toner-info-box {
  background: var(--border-color);
  border-radius: 6px;
  padding: 0.75rem;
  margin-top: 0.5rem;
  display: none;
  border-left: 3px solid var(--primary);
}

.toner-info-box.active {
  display: block;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.toner-card {
  background: var(--card-bg);
  border-radius: 12px;
  padding: 1.5rem;
  transition: all 0.3s ease;
  border: 1px solid var(--border-color);
  height: 100%;
  display: flex;
  flex-direction: column;
  position: relative;
  overflow: hidden;
}

/* GARIS ATAS PADA CARD TELAH DIHAPUS */
/* .toner-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: linear-gradient(90deg, var(--primary), var(--primary-dark));
}

.toner-card.low-stock::before {
  background: linear-gradient(90deg, var(--danger), #b91c1c);
} */

.toner-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
}

.stock-indicator {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: auto;
  padding-top: 1rem;
}

.stock-value {
  font-size: 1.75rem;
  font-weight: 700;
}

.printer-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
  background: rgba(59, 130, 246, 0.2);
  color: #60a5fa;
  margin-top: 0.5rem;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.625rem 1.25rem;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.2s ease;
  cursor: pointer;
  border: none;
  text-decoration: none;
  font-size: 0.875rem;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-primary:hover {
  background: var(--primary-dark);
}

.btn-success {
  background: var(--success);
  color: white;
}

.btn-success:hover {
  background: #059669;
}

.btn-danger {
  background: var(--danger);
  color: white;
}

.btn-danger:hover {
  background: #dc2626;
}

.alert {
  padding: 0.75rem 1rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    transform: translateY(-10px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.alert-success {
  background: rgba(16, 185, 129, 0.2);
  border: 1px solid rgba(16, 185, 129, 0.3);
  color: #34d399;
}

.alert-error {
  background: rgba(239, 68, 68, 0.2);
  border: 1px solid rgba(239, 68, 68, 0.3);
  color: #f87171;
}

.form-group {
  margin-bottom: 1.25rem;
}

.form-label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: var(--text-primary);
}

.form-input, .form-select {
  width: 100%;
  padding: 0.75rem;
  border-radius: 8px;
  background: #374151;
  border: 1px solid #4b5563;
  color: var(--text-primary);
  transition: all 0.2s;
}

.form-input:focus, .form-select:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

.empty-state {
  text-align: center;
  padding: 3rem 1rem;
  color: #9ca3af;
}

.empty-state svg {
  margin: 0 auto 1rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
  gap: 1rem;
}

.page-title {
  font-size: 1.875rem;
  font-weight: 700;
  background: linear-gradient(90deg, var(--primary), #8b5cf6);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin: 0;
}

.action-buttons {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.grid-cards {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 1.5rem;
}

@media (max-width: 768px) {
  .grid-cards {
    grid-template-columns: 1fr;
  }
  
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .action-buttons {
    width: 100%;
  }
  
  .modal-content {
    padding: 1.5rem;
  }
  
  .item-row .grid {
    grid-template-columns: 1fr;
  }
}

.badge {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
}

.badge-success {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
}

.badge-warning {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
}

.badge-danger {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
}

.progress-bar {
  height: 8px;
  background: #374151;
  border-radius: 4px;
  overflow: hidden;
  margin-top: 0.5rem;
}

.progress-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.5s ease;
}

.progress-fill.high {
  background: var(--success);
}

.progress-fill.medium {
  background: var(--warning);
}

.progress-fill.low {
  background: var(--danger);
}

.toner-meta {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 1rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid var(--border-color);
}

.toner-meta-row {
  display: flex;
  align-items: center;
  font-size: 0.875rem;
}

.toner-meta-row svg {
  width: 1rem;
  height: 1rem;
  margin-right: 0.5rem;
  color: #60a5fa;
  flex-shrink: 0;
}

.toner-meta-row span {
  color: #9ca3af;
}

.toner-meta-row strong {
  color: #e5e7eb;
  margin-left: 0.25rem;
}
</style>
</head>
<body class="min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        <div class="page-header">
            <h1 class="page-title">Stock Toner Management</h1>
            <div class="action-buttons">
                <a href="<?= base_url('ink/po_history') ?>" class="btn btn-success">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Riwayat PO
                </a>
                <button onclick="openPOModal()" class="btn btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Update by PO
                </button>
            </div>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="grid-cards">
            <?php if(!empty($inks)): foreach($inks as $ink): 
                $stockPercentage = min(100, ($ink->stock / max($ink->min_stock * 2, 1)) * 100);
                $isLowStock = $ink->stock < $ink->min_stock;
                $progressClass = $stockPercentage > 70 ? 'high' : ($stockPercentage > 30 ? 'medium' : 'low');
            ?>
                <div class="toner-card <?= $isLowStock ? 'low-stock' : '' ?>">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-white mb-1"><?= htmlspecialchars($ink->name, ENT_QUOTES, 'UTF-8') ?></h3>
                            <?php if(!empty($ink->printer_type)): ?>
                                <div class="printer-badge">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    <?= htmlspecialchars($ink->printer_type, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="<?= $isLowStock ? 'badge-danger' : 'badge-success' ?>">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Informasi Printer -->
                    <div class="toner-meta">
                        <?php if(!empty($ink->printer_type)): ?>
                        <div class="toner-meta-row">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            <span>Tipe Printer: <strong><?= htmlspecialchars($ink->printer_type, ENT_QUOTES, 'UTF-8') ?></strong></span>
                        </div>
                        <?php endif; ?>
                        <div class="toner-meta-row">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            <span>Min. Stock: <strong><?= htmlspecialchars($ink->min_stock) ?></strong></span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-400">Stock Saat Ini:</span>
                            <span class="stock-value <?= $isLowStock ? 'text-red-400' : 'text-green-400' ?>">
                                <?= htmlspecialchars($ink->stock) ?>
                            </span>
                        </div>
                        
                        <div class="progress-bar">
                            <div class="progress-fill <?= $progressClass ?>" style="width: <?= $stockPercentage ?>%"></div>
                        </div>
                        
                        <?php if($isLowStock): ?>
                            <div class="mt-3 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-sm text-red-400 flex items-start">
                                <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>Stock rendah! Perlu penambahan segera.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="empty-state col-span-full">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <p class="text-gray-400 text-lg mb-2">Belum ada data toner</p>
                    <p class="text-gray-500">Gunakan "Update by PO" untuk menambahkan stock toner</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Modal Update by PO -->
<div id="poModal" class="modal-backdrop">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Update Stock by Purchase Order</h2>
            <button type="button" onclick="closePOModal()" class="text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form action="<?= site_url('ink/update_by_po'); ?>" method="post" id="poForm">
            <!-- PO Header Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="form-group">
                    <label class="form-label">Tanggal Masuk Stok *</label>
                    <input type="date" name="date_received" class="form-input" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor PO *</label>
                    <input type="text" name="po_number" class="form-input" required placeholder="PO-2025-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Surat Jalan *</label>
                    <input type="text" name="surat_jalan" class="form-input" required placeholder="SJ-2025-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor PO CUST *</label>
                    <input type="text" name="po_cust" class="form-input" required placeholder="CUST-PO-001">
                </div>
                <div class="form-group md:col-span-2">
                    <label class="form-label">Nomor SO *</label>
                    <input type="text" name="so_number" class="form-input" required placeholder="SO-2025-001">
                </div>
            </div>

            <!-- Items Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Items</h3>
                    <button type="button" onclick="addItem()" class="btn btn-success text-sm">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Item
                    </button>
                </div>
                
                <div id="itemsContainer">
                    <!-- Item rows will be added here -->
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="closePOModal()" class="btn bg-gray-700 hover:bg-gray-600">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan PO</button>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = 0;

// Data toner dari PHP (dikonversi ke JavaScript)
const allToners = <?= json_encode($all_toners); ?>;

function openPOModal() {
    document.getElementById('poModal').classList.add('active');
    if(itemCount === 0) {
        addItem();
    }
}

function closePOModal() {
    document.getElementById('poModal').classList.remove('active');
    document.getElementById('poForm').reset();
    document.getElementById('itemsContainer').innerHTML = '';
    itemCount = 0;
}

function addItem() {
    itemCount++;
    const itemsContainer = document.getElementById('itemsContainer');
    
    const itemRow = document.createElement('div');
    itemRow.className = 'item-row';
    itemRow.id = `item-${itemCount}`;
    
    // Generate options untuk toner dengan informasi printer
    let tonerOptions = '<option value="">Pilih Toner</option>';
    allToners.forEach(toner => {
        const printerInfo = toner.printer_type ? ` - ${toner.printer_type}` : '';
        const stockInfo = ` | Stock: ${toner.stock}`;
        tonerOptions += `<option value="${toner.id}" data-stock="${toner.stock}" data-printer="${toner.printer_type || ''}">${toner.name}${printerInfo}${stockInfo}</option>`;
    });
    
    itemRow.innerHTML = `
        <div class="flex justify-between items-start mb-3">
            <h4 class="font-semibold text-white">Item ${itemCount}</h4>
            ${itemCount > 1 ? '<button type="button" onclick="removeItem(' + itemCount + ')" class="remove-item">Hapus</button>' : ''}
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group">
                <label class="form-label">Toner *</label>
                <select name="items[${itemCount}][ink_id]" 
                        id="toner-select-${itemCount}" 
                        class="form-select" 
                        onchange="showTonerInfo(this, ${itemCount})" 
                        required>
                    ${tonerOptions}
                </select>
                
                <!-- Info Box untuk menampilkan detail toner -->
                <div id="toner-info-${itemCount}" class="toner-info-box">
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-gray-400">Tipe Printer:</span>
                            <p class="text-blue-400 font-medium" 
                               id="info-printer-${itemCount}">-</p>
                        </div>
                        <div>
                            <span class="text-gray-400">Stock Tersedia:</span>
                            <p class="text-green-400 font-bold" 
                               id="info-stock-${itemCount}">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Quantity *</label>
                <input type="number" 
                       name="items[${itemCount}][quantity]" 
                       id="quantity-${itemCount}"
                       min="1" 
                       class="form-input" 
                       placeholder="Masukkan jumlah"
                       required>
                <p class="text-xs text-gray-400 mt-1">Jumlah toner yang akan ditambahkan</p>
            </div>
        </div>
    `;
    
    itemsContainer.appendChild(itemRow);
}

function removeItem(itemId) {
    const itemElement = document.getElementById(`item-${itemId}`);
    if(itemElement) {
        itemElement.remove();
        renumberItems();
    }
}

function renumberItems() {
    const items = document.querySelectorAll('.item-row');
    itemCount = items.length;
    
    items.forEach((item, index) => {
        const newIndex = index + 1;
        
        const header = item.querySelector('h4');
        if(header) header.textContent = `Item ${newIndex}`;
        
        const removeBtn = item.querySelector('button');
        if(removeBtn) {
            removeBtn.setAttribute('onclick', `removeItem(${newIndex})`);
        }
        
        // Update select name dan id
        const tonerSelect = item.querySelector('select[name^="items"]');
        const quantityInput = item.querySelector('input[name^="items"]');
        const infoBox = item.querySelector('.toner-info-box');
        
        if(tonerSelect) {
            tonerSelect.name = `items[${newIndex}][ink_id]`;
            tonerSelect.id = `toner-select-${newIndex}`;
            tonerSelect.setAttribute('onchange', `showTonerInfo(this, ${newIndex})`);
        }
        
        if(quantityInput) {
            quantityInput.name = `items[${newIndex}][quantity]`;
            quantityInput.id = `quantity-${newIndex}`;
        }
        
        if(infoBox) {
            infoBox.id = `toner-info-${newIndex}`;
            
            const infoPrinter = infoBox.querySelector('[id^="info-printer-"]');
            const infoStock = infoBox.querySelector('[id^="info-stock-"]');
            
            if(infoPrinter) infoPrinter.id = `info-printer-${newIndex}`;
            if(infoStock) infoStock.id = `info-stock-${newIndex}`;
        }
        
        item.id = `item-${newIndex}`;
    });
}

function showTonerInfo(selectElement, itemId) {
    const tonerId = selectElement.value;
    const infoBox = document.getElementById(`toner-info-${itemId}`);
    const infoPrinter = document.getElementById(`info-printer-${itemId}`);
    const infoStock = document.getElementById(`info-stock-${itemId}`);
    
    if(tonerId) {
        // Ambil data dari option yang dipilih
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const stock = selectedOption.getAttribute('data-stock');
        const printer = selectedOption.getAttribute('data-printer');
        
        // Tampilkan info
        if(infoPrinter) infoPrinter.textContent = printer || 'Tidak ada info';
        if(infoStock) infoStock.textContent = stock || '0';
        
        // Tampilkan info box
        if(infoBox) infoBox.classList.add('active');
    } else {
        // Sembunyikan info box
        if(infoBox) infoBox.classList.remove('active');
    }
}

// Form validation sebelum submit
document.addEventListener('DOMContentLoaded', function() {
    const poForm = document.getElementById('poForm');
    
    if(poForm) {
        poForm.addEventListener('submit', function(e) {
            // Validasi minimal 1 item
            const items = document.querySelectorAll('.item-row');
            if(items.length === 0) {
                e.preventDefault();
                alert('Minimal harus ada 1 item toner!');
                return false;
            }
            
            // Validasi setiap item
            let isValid = true;
            items.forEach((item, index) => {
                const tonerSelect = item.querySelector('select[name^="items"]');
                const quantityInput = item.querySelector('input[name^="items"]');
                
                if(!tonerSelect || !tonerSelect.value) {
                    isValid = false;
                    alert(`Item ${index + 1}: Pilih toner terlebih dahulu!`);
                    return false;
                }
                
                if(!quantityInput || !quantityInput.value || quantityInput.value < 1) {
                    isValid = false;
                    alert(`Item ${index + 1}: Quantity harus diisi dan minimal 1!`);
                    return false;
                }
            });
            
            if(!isValid) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal-backdrop')) {
            closePOModal();
        }
    }
    
    // Auto-hide flash messages
    setTimeout(() => {
        const flashMessages = document.querySelectorAll('.alert');
        flashMessages.forEach(msg => {
            if(msg) {
                msg.style.opacity = '0';
                msg.style.transition = 'opacity 0.3s';
                setTimeout(() => msg.remove(), 300);
            }
        });
    }, 5000);
});
</script>

</body>
</html>