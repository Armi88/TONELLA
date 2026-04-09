<!-- Pagination Component -->
<!-- Usage: <?php $this->load->view('partials/pagination', ['total_pages' => 10, 'current_page' => 1, 'base_url' => 'ink/index']); ?> -->

<?php
$total_pages = isset($total_pages) ? $total_pages : 1;
$current_page = isset($current_page) ? $current_page : 1;
$base_url = isset($base_url) ? $base_url : '';
$max_links = 5; // Jumlah maksimal nomor halaman yang ditampilkan

// Hitung start dan end page
$start_page = max(1, $current_page - floor($max_links / 2));
$end_page = min($total_pages, $start_page + $max_links - 1);

// Adjust start_page jika end_page sudah maksimal
if ($end_page - $start_page < $max_links - 1) {
    $start_page = max(1, $end_page - $max_links + 1);
}
?>

<?php if($total_pages > 1): ?>
<div class="flex items-center justify-between px-6 py-4 bg-gray-800 border-t border-gray-700">
    
    <!-- Info -->
    <div class="text-sm text-gray-400">
        <span>Page <span class="font-semibold text-white"><?= $current_page ?></span> of <span class="font-semibold text-white"><?= $total_pages ?></span></span>
    </div>

    <!-- Pagination -->
    <div class="flex items-center space-x-1">
        
        <!-- Previous Button -->
        <?php if($current_page > 1): ?>
            <a href="<?= site_url($base_url . '/' . ($current_page - 1)) ?>" 
               class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-700 hover:bg-gray-600 rounded-md transition-colors flex items-center">
                <i data-feather="chevron-left" class="w-4 h-4"></i>
            </a>
        <?php else: ?>
            <span class="px-3 py-2 text-sm font-medium text-gray-600 bg-gray-800 rounded-md cursor-not-allowed flex items-center">
                <i data-feather="chevron-left" class="w-4 h-4"></i>
            </span>
        <?php endif; ?>

        <!-- Page Numbers -->
        <?php for($i = $start_page; $i <= $end_page; $i++): ?>
            <?php if($i == $current_page): ?>
                <span class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md">
                    <?= $i ?>
                </span>
            <?php else: ?>
                <a href="<?= site_url($base_url . '/' . $i) ?>" 
                   class="px-4 py-2 text-sm font-medium text-gray-300 bg-gray-700 hover:bg-gray-600 rounded-md transition-colors">
                    <?= $i ?>
                </a>
            <?php endif; ?>
        <?php endfor; ?>

        <!-- Next Button -->
        <?php if($current_page < $total_pages): ?>
            <a href="<?= site_url($base_url . '/' . ($current_page + 1)) ?>" 
               class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-700 hover:bg-gray-600 rounded-md transition-colors flex items-center">
                <i data-feather="chevron-right" class="w-4 h-4"></i>
            </a>
        <?php else: ?>
            <span class="px-3 py-2 text-sm font-medium text-gray-600 bg-gray-800 rounded-md cursor-not-allowed flex items-center">
                <i data-feather="chevron-right" class="w-4 h-4"></i>
            </span>
        <?php endif; ?>

        <!-- Next Page Symbol (») -->
        <?php if($end_page < $total_pages): ?>
            <a href="<?= site_url($base_url . '/' . $total_pages) ?>" 
               class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-700 hover:bg-gray-600 rounded-md transition-colors">
                »
            </a>
        <?php endif; ?>

    </div>
</div>

<script>
    // Initialize feather icons for pagination
    if(typeof feather !== 'undefined') {
        feather.replace();
    }
</script>
<?php endif; ?>