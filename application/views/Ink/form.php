<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($ink) ? 'Edit' : 'Add' ?> Ink</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<div class="flex flex-1">
    <?php $this->load->view('partials/menu'); ?>
    
    <div class="flex-1 p-6 flex justify-center">
        <div class="w-full max-w-md">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold"><?= isset($ink) ? 'Edit' : 'Add' ?> Ink</h1>
                <a href="<?= base_url('ink') ?>" class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded transition">
                    <i data-feather="arrow-left" class="w-4 h-4 inline mr-2"></i>Back
                </a>
            </div>

            <!-- Flash Messages -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="bg-green-600 text-white px-4 py-3 rounded shadow-lg mb-4">
                    <i data-feather="check-circle" class="w-4 h-4 inline mr-2"></i>
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if($this->session->flashdata('error')): ?>
                <div class="bg-red-600 text-white px-4 py-3 rounded shadow-lg mb-4">
                    <i data-feather="alert-circle" class="w-4 h-4 inline mr-2"></i>
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                <form action="<?= isset($ink) ? base_url('ink/edit/'.$ink->id) : base_url('ink/add') ?>" method="POST">
                    <div class="space-y-4">
                        <!-- Ink Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Toner Name *</label>
                            <input type="text" 
                                   name="name" 
                                   value="<?= isset($ink) ? htmlspecialchars($ink->name) : '' ?>"
                                   class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   placeholder="Enter ink name"
                                   required>
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Stock *</label>
                            <input type="number" 
                                   name="stock" 
                                   value="<?= isset($ink) ? $ink->stock : '' ?>"
                                   class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   placeholder="Enter stock quantity"
                                   min="0"
                                   required>
                        </div>

                        <!-- Minimum Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Minimum Stock *</label>
                            <input type="number" 
                                   name="min_stock" 
                                   value="<?= isset($ink) ? $ink->min_stock : '' ?>"
                                   class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   placeholder="Enter minimum stock"
                                   min="0"
                                   required>
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Price (Rp) *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-400">Rp</span>
                                <input type="number" 
                                       name="price" 
                                       value="<?= isset($ink) && isset($ink->price) ? number_format($ink->price, 0, '', '') : '' ?>"
                                       class="w-full bg-gray-700 border border-gray-600 rounded-lg pl-12 pr-4 py-3 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                       placeholder="Enter price"
                                       min="0"
                                       step="1000"
                                       required>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Harga satuan untuk toner/Toner ini</p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition flex items-center justify-center">
                            <i data-feather="save" class="w-4 h-4 mr-2"></i>
                            <?= isset($ink) ? 'Update' : 'Save' ?> Toner
                        </button>
                        
                        <a href="<?= base_url('ink') ?>" 
                           class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-4 rounded-lg transition flex items-center justify-center text-center">
                            <i data-feather="x" class="w-4 h-4 mr-2"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Additional Info -->
            <?php if(isset($ink)): ?>
                <div class="mt-6 bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Information</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">ID:</span>
                            <span class="text-white"><?= $ink->id ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Current Stock:</span>
                            <span class="text-white"><?= $ink->stock ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Min Stock:</span>
                            <span class="text-white"><?= $ink->min_stock ?></span>
                        </div>
                        <?php if(isset($ink->price)): ?>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Current Price:</span>
                            <span class="text-white">Rp <?= number_format($ink->price, 0, ',', '.') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://unpkg.com/feather-icons"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    feather.replace();

    // Auto hide flash messages
    setTimeout(() => {
        const flashMessages = document.querySelectorAll('.bg-green-600, .bg-red-600');
        flashMessages.forEach(msg => {
            if(msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 300);
            }
        });
    }, 3000);

    // Format price input
    const priceInput = document.querySelector('input[name="price"]');
    if(priceInput) {
        priceInput.addEventListener('input', function() {
            // Remove any non-digit characters
            let value = this.value.replace(/[^\d]/g, '');
            this.value = value;
        });
    }

    // Form validation
    const form = document.querySelector('form');
    if(form) {
        form.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            const stock = parseInt(this.querySelector('input[name="stock"]').value);
            const minStock = parseInt(this.querySelector('input[name="min_stock"]').value);
            const price = parseFloat(this.querySelector('input[name="price"]').value);

            if(!name) {
                alert('Please enter Toner name');
                e.preventDefault();
                return;
            }

            if(stock < 0 || minStock < 0 || price < 0) {
                alert('Stock, minimum stock, and price must be 0 or greater');
                e.preventDefault();
                return;
            }
        });
    }
});
</script>
</body>
</html>