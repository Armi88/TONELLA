<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toner Management</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo printer.png'); ?>" />
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <?php $this->load->view('partials/menu'); ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-x-hidden">
        <div class="p-6 flex-grow">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Toner Management</h1>
                    <p class="text-sm text-gray-400 mt-1">Manage your toner inventory</p>
                </div>
                <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-white shadow-lg transition-all flex items-center space-x-2">
                    <i data-feather="plus" class="w-4 h-4"></i>
                    <span>Add Toner</span>
                </button>
            </div>

            <!-- Flash Messages -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="mb-4 p-4 rounded-lg bg-green-900/50 border border-green-500 text-green-200 text-sm flex items-start">
                    <i data-feather="check-circle" class="w-5 h-5 mr-2 flex-shrink-0"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                </div>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <div class="mb-4 p-4 rounded-lg bg-red-900/50 border border-red-500 text-red-200 text-sm flex items-start">
                    <i data-feather="alert-circle" class="w-5 h-5 mr-2 flex-shrink-0"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <!-- Toner Table -->
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Color</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php if(!empty($inks)): ?>
                                <?php foreach($inks as $ink): ?>
                                    <tr class="hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                            <?= htmlspecialchars($ink->name) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            <?= htmlspecialchars($ink->type) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            <?= htmlspecialchars($ink->color) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <?php if($ink->stock <= $ink->min_stock): ?>
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-900/50 text-red-300 border border-red-500">
                                                    <?= $ink->stock ?> (Low!)
                                                </span>
                                            <?php else: ?>
                                                <span class="text-green-400"><?= $ink->stock ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            Rp <?= number_format($ink->price, 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="flex justify-center space-x-2">
                                                <button onclick="openEditModal(<?= htmlspecialchars(json_encode($ink)) ?>)" 
                                                        class="text-blue-400 hover:text-blue-300 transition-colors" title="Edit">
                                                    <i data-feather="edit-2" class="w-4 h-4"></i>
                                                </button>
                                                <button onclick="confirmDelete(<?= $ink->id ?>, '<?= htmlspecialchars($ink->name) ?>')" 
                                                        class="text-red-400 hover:text-red-300 transition-colors" title="Delete">
                                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                        <i data-feather="inbox" class="w-12 h-12 mx-auto mb-2 text-gray-600"></i>
                                        <p>No toner data found</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Component -->
                <?php $this->load->view('partials/pagination'); ?>

            </div>

        </div>
    </div>

    <!-- Add Modal (simpan di sini untuk contoh) -->
    <!-- Edit Modal (simpan di sini untuk contoh) -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        feather.replace();

        function openAddModal() {
            // Implementasi modal add
        }

        function openEditModal(ink) {
            // Implementasi modal edit
        }

        function confirmDelete(id, name) {
            if(confirm(`Are you sure you want to delete "${name}"?`)) {
                window.location.href = '<?= site_url('ink/delete/'); ?>' + id;
            }
        }
    </script>
</body>
</html>