<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PDF Report</title>
<style>
    @page { 
        margin: 20px; 
        size: A4 Portrait;
    }
    body { 
        font-size: 11px; 
        font-family: Arial, sans-serif; 
        line-height: 1.4; 
        color: #000; 
        margin: 0;
        padding: 15px;
        position: relative;
    }
    <?php if (isset($is_preview) && $is_preview): ?>
    /* Watermark for preview mode */
    .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 120px;
        font-weight: bold;
        color: rgba(200, 200, 200, 0.15);
        z-index: 9999;
        pointer-events: none;
        font-family: Arial, sans-serif;
        letter-spacing: 15px;
        white-space: nowrap;
    }
    
    /* Print prevention for preview mode */
    @media print {
        body {
            display: none !important;
        }
    }
    <?php endif; ?>
    
    .header-section { 
        text-align: center; 
        margin-bottom: 20px; 
    }
    .header-section h1 {
        font-size: 16px;
        font-weight: bold;
        margin: 5px 0;
        letter-spacing: 1px;
    }
    .header-section h2 {
        font-size: 14px;
        font-weight: bold;
        margin: 5px 0;
    }
    .date-line {
        text-align: left;
        margin: 20px 0;
        font-size: 11px;
    }
    table { 
        border-collapse: collapse; 
        width: 100%; 
        margin-bottom: 20px; 
    }
    th, td { 
        border: 1px solid #000; 
        padding: 6px 8px; 
        text-align: left;
    }
    th { 
        background: #C2E2FA; 
        font-weight: 700; 
        text-align: center;
    }
    .center { text-align: center; }

    /* --- tanda tangan --- */
    .signature-section { 
        margin-top: 40px;
        page-break-inside: avoid;
        text-align: center;
    }
    .signature-table {
        width: 100%;
        border: none;
        border-collapse: collapse;
        margin-top: 15px;
    }
    .signature-table td {
        width: 50%;
        border: none;
        vertical-align: top;
        text-align: center;
        padding: 0 10px;
    }
    .signature-title {
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .signature-space {
        height: 65px; /* ruang untuk tanda tangan */
    }
    .signature-name {
        font-weight: normal;
        text-decoration: underline;
        margin-top: 5px;
    }
    .signature-position {
        font-size: 10px;
    }
    .section-title { 
        text-align: center;
        font-weight: bold;
        margin-top: 25px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }
</style>
<?php if (isset($is_preview) && $is_preview): ?>
<script>
// Print prevention for preview mode
window.print = function() {
    alert('Printing is disabled for preview mode. Please export the final PDF to print.');
    return false;
};

// Prevent Ctrl+P / Cmd+P
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        alert('Printing is disabled for preview mode.');
        return false;
    }
});
</script>
<?php endif; ?>
</head>
<body>

<?php if (isset($is_preview) && $is_preview): ?>
<!-- Watermark overlay for preview mode -->
<div class="watermark">PREVIEW</div>
<?php endif; ?>

<!-- Header -->
<div class="header-section">
    <h1>FORM PENGGANTIAN RIBBON/TONER CARTRIDGE PRINTER MPS</h1>
    <h2>KC - BANDARA INT'L SOEKARNO-HATTA</h2>
</div>

<?php
// ============================================
// PARSE TANGGAL
// ============================================
// Validate and parse date
$process_date = isset($report->process_date) ? $report->process_date : (isset($report->date) ? $report->date : date('Y-m-d'));
$date = strtotime($process_date);

$days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$day_name = $days[date('w', $date)];
$day_num = date('d', $date);
$month_name = $months[(int)date('m', $date)];
$year = date('Y', $date);
?>

<!-- Date Line -->
<div class="date-line">
    Pada hari ini <b><?= $day_name ?></b> tanggal <b><?= $day_num ?></b> bulan <b><?= $month_name ?></b> tahun <b><?= $year ?></b>, telah dilakukan penggantian ribbon/toner Printer MPS dengan data sebagai berikut:
</div>

<!-- Tabel Data Printer -->
<table style="width: 60%; margin-bottom: 25px;">
    <thead>
        <tr><th colspan="2">DATA PRINTER</th></tr>
    </thead>
    <tbody>
        <tr>
            <td style="width: 35%; font-weight: bold;">Printer ID</td>
            <td><?= isset($report->printer_id) ? htmlspecialchars($report->printer_id) : 'N/A' ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Tipe Printer</td>
            <td><?= isset($report->printer_type) ? htmlspecialchars($report->printer_type) : 'N/A' ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Lokasi</td>
            <td><?= isset($report->location) ? htmlspecialchars($report->location) : 'N/A' ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Serial Number</td>
            <td><?= isset($report->serial_number) ? htmlspecialchars($report->serial_number) : 'N/A' ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold;">IP Address</td>
            <td><?= isset($report->ip_address) ? htmlspecialchars($report->ip_address) : 'N/A' ?></td>
        </tr>
    </tbody>
</table>

<!-- Tabel Penggantian Toner/Ribbon -->
<table style="width: 50%;">
    <thead>
        <tr><th colspan="3">PENGGANTIAN TONER/RIBBON</th></tr>
        <tr>
            <th>Warna</th>
            <th>JUMLAH</th>
            <th>SATUAN</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // ============================================
        // PROCESS INKS DATA
        // ============================================
        // Inisialisasi array warna
        $colors = [
            'Black' => 0,
            'Cyan' => 0,
            'Yellow' => 0,
            'Magenta' => 0,
            'Ribbon Catridge' => 0
        ];
        
        // Jika ada multiple inks (dari group hari yang sama)
        if (!empty($report->inks) && is_array($report->inks)) {
            foreach ($report->inks as $ink) {
                // Validate ink object
                if (!isset($ink->ink_name)) continue;
                
                $ink_name_lower = strtolower($ink->ink_name);
                $qty = isset($ink->qty) ? (int)$ink->qty : 0;
                
                // Deteksi warna dari nama ink dan akumulasi qty
                if (strpos($ink_name_lower, 'black') !== false || strpos($ink_name_lower, 'hitam') !== false) {
                    $colors['Black'] += $qty;
                } elseif (strpos($ink_name_lower, 'cyan') !== false) {
                    $colors['Cyan'] += $qty;
                } elseif (strpos($ink_name_lower, 'yellow') !== false || strpos($ink_name_lower, 'kuning') !== false) {
                    $colors['Yellow'] += $qty;
                } elseif (strpos($ink_name_lower, 'magenta') !== false) {
                    $colors['Magenta'] += $qty;
                } elseif (strpos($ink_name_lower, 'ribbon') !== false) {
                    $colors['Ribbon Catridge'] += $qty;
                } else {
                    // Jika tidak terdeteksi, masukkan ke Black sebagai default
                    $colors['Black'] += $qty;
                }
            }
        }
        
        // Tampilkan semua warna
        foreach($colors as $color => $qty):
        ?>
        <tr>
            <td><?= $color ?></td>
            <td class="center"><?= $qty ?></td>
            <td class="center">Unit</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- ============================================ -->
<!-- SIGNATURE SECTION -->
<!-- ============================================ -->
<div class="signature-section">
    <?php if (!empty($signers) && is_array($signers)): ?>
        
        <?php 
        // ============================================
        // SEPARATE SIGNERS BY TYPE
        // ============================================
        $teknisi = null;
        $vendor = null;
        $organik_signers = [];
        
        foreach ($signers as $signer) {
            // Validate signer object
            if (!isset($signer->type)) continue;
            
            if ($signer->type == 'teknisi' && !$teknisi) {
                $teknisi = $signer;
            } elseif ($signer->type == 'vendor' && !$vendor) {
                $vendor = $signer;
            } elseif ($signer->type == 'organik1' || $signer->type == 'organik2') {
                $organik_signers[] = $signer;
            }
        }
        ?>
        
        <!-- ============================================ -->
        <!-- SECTION 1: MENGETAHUI (Teknisi & Vendor) -->
        <!-- ============================================ -->
        <?php if ($teknisi || $vendor): ?>
        <div class="section-title">Mengetahui</div>
        <table class="signature-table">
            <tr>
                <?php if ($teknisi): ?>
                <td>
                    <div class="signature-title">
                        <?= strtoupper(htmlspecialchars(isset($teknisi->company) ? $teknisi->company : 'PT SAMUDERA INTEGRASI GEMILANG')) ?>
                    </div>
                    <div class="signature-space"></div>
                    <div class="signature-name">
                        <?= strtoupper(htmlspecialchars(isset($teknisi->name) ? $teknisi->name : 'TEKNISI')) ?>
                    </div>
                    <div class="signature-position">
                        <?= strtoupper(htmlspecialchars(isset($teknisi->position) ? $teknisi->position : 'TEKNISI MPS')) ?>
                    </div>
                </td>
                <?php else: ?>
                <td style="width: 50%;"><!-- Empty cell for spacing --></td>
                <?php endif; ?>
                
                <?php if ($vendor): ?>
                <td>
                    <div class="signature-title">
                        <?= strtoupper(htmlspecialchars(isset($vendor->company) ? $vendor->company : 'PT SAMUDERA INTEGRASI GEMILANG')) ?>
                    </div>
                    <div class="signature-space"></div>
                    <div class="signature-name">
                        <?= strtoupper(htmlspecialchars(isset($vendor->name) ? $vendor->name : 'VENDOR')) ?>
                    </div>
                    <div class="signature-position">
                        <?= strtoupper(htmlspecialchars(isset($vendor->position) ? $vendor->position : 'ADMIN PROJECT')) ?>
                    </div>
                </td>
                <?php else: ?>
                <td style="width: 50%;"><!-- Empty cell for spacing --></td>
                <?php endif; ?>
            </tr>
        </table>
        <?php endif; ?>

        <!-- ============================================ -->
        <!-- SECTION 2: MENYETUJUI (Organik Signers) -->
        <!-- ============================================ -->
        <?php if (!empty($organik_signers)): ?>
        <div class="section-title">Menyetujui</div>
        <table class="signature-table">
            <tr>
                <?php 
                $displayed = 0;
                foreach (array_slice($organik_signers, 0, 2) as $organik): 
                    $displayed++;
                ?>
                <td>
                    <div class="signature-title">
                        <?= strtoupper(htmlspecialchars(isset($organik->company) ? $organik->company : 'PT ANGKASA PURA INDONESIA')) ?>
                    </div>
                    <div class="signature-space"></div>
                    <div class="signature-name">
                        <?= strtoupper(htmlspecialchars(isset($organik->name) ? $organik->name : 'ORGANIK')) ?>
                    </div>
                    <div class="signature-position">
                        <?= strtoupper(htmlspecialchars(isset($organik->position) ? $organik->position : 'SUPERVISOR')) ?>
                    </div>
                </td>
                <?php endforeach; ?>
                
                <?php 
                // Add empty cell if only 1 organik signer
                if ($displayed < 2): 
                ?>
                <td style="width: 50%;"><!-- Empty cell for spacing --></td>
                <?php endif; ?>
            </tr>
        </table>
        <?php endif; ?>

    <?php else: ?>
        <!-- ============================================ -->
        <!-- FALLBACK: HARDCODED SIGNERS -->
        <!-- ============================================ -->
        <div class="section-title">Mengetahui</div>
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-title">PT SAMUDERA INTEGRASI GEMILANG</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">
                        <?= strtoupper(htmlspecialchars(isset($report->personel) && !empty($report->personel) ? $report->personel : 'ADITYA PRAYOGA')) ?>
                    </div>
                    <div class="signature-position">TEKNISI PRINTER MPS</div>
                </td>
                <td>
                    <div class="signature-title">PT SAMUDERA INTEGRASI GEMILANG</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">LULU'UL SUNI FALAHIYAHI</div>
                    <div class="signature-position">ADMIN PROJECT</div>
                </td>
            </tr>
        </table>

        <div class="section-title">Menyetujui</div>
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-title">PT ANGKASA PURA INDONESIA</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">ALEXANDER FEBRIANO</div>
                    <div class="signature-position">IT NON-PUBLIC SERVICES SUPERVISOR</div>
                </td>
                <td>
                    <div class="signature-title">PT ANGKASA PURA INDONESIA</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">YONNI ARIS</div>
                    <div class="signature-position">IT NON-PUBLIC SERVICES SUPERVISOR</div>
                </td>
            </tr>
        </table>
    <?php endif; ?>
</div>

</body>
</html>