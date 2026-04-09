<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly Report - Page 2</title>
    <style>
        /* OPTIMIZED untuk halaman 2 (portrait) - LEBIH COMPACT */
        @page { 
            margin: 10mm 8mm 10mm 8mm;
            size: A4 portrait;
        }
        body { 
            font-family: Tahoma, Arial, Helvetica, sans-serif;
            font-size: 8px;
            line-height: 1.1;
            color: #000; 
            margin: 0;
            padding: 0;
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
        <?php endif; ?>
        .pdf-container {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }
        h2, h3 { 
            margin: 2px 0;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
            text-align: center;
            font-size: 9px;
            font-weight: bold;
        }
        p { 
            margin: 1px 0;
            text-align: center;
            font-size: 8px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 4px;
            font-size: 7px;
            table-layout: fixed;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
        }
        th, td { 
            border: 0.7px solid #000; 
            padding: 1px 2px;
            vertical-align: middle;
            word-wrap: break-word;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
        }
        th { 
            background: #C2E2FA; 
            font-weight: 700; 
            text-align: center;
            font-size: 7px;
            line-height: 1.1;
        }
        td {
            font-size: 7px;
            line-height: 1.1;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        .left { text-align: left; }
        .header-section { 
            text-align: center; 
            margin-bottom: 4px;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
        }
        .section-title {
            background: #e0e0e0;
            padding: 2px;
            font-weight: bold;
            margin-top: 3px;
            margin-bottom: 2px;
            font-size: 8px;
            text-align: left;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
        }
        .total-row {
            background: #f0f0f0;
            font-weight: bold;
        }
        .bold {
            font-weight: bold;
        }
        .section-header {
            background: #e8e8e8;
            font-style: italic;
            font-weight: normal;
            font-size: 7px;
        }
        /* Kolom width untuk tabel - DIKOREKSI AGAR LEBIH COMPACT */
        .col-no { width: 3%; }
        .col-type { width: 15%; }
        .col-desc { width: 22%; }
        .col-qty { width: 6%; }
        .col-unit { width: 7%; }
        .col-price { width: 10%; }
        .col-total { width: 12%; }
        
        .rincian-text {
            text-align: left;
            font-size: 9px;
            margin-bottom: 4px;
            font-weight: bold;
            padding: 0 3px;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
        }

        .compact-row {
            height: 10px;
        }

        /* OPTIMASI PRINT - DITAMBAHKAN */
        <?php if (isset($is_preview) && $is_preview): ?>
        /* Print prevention for preview mode */
        @media print {
            body {
                display: none !important;
            }
        }
        <?php else: ?>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .pdf-container {
                padding: 0;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            .section-header {
                page-break-before: avoid;
            }
        }
        <?php endif; ?>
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
<div class="pdf-container">

<?php if (isset($is_preview) && $is_preview): ?>
<!-- Watermark overlay for preview mode -->
<div class="watermark">PREVIEW</div>
<?php endif; ?>

<!-- Header -->
<div class="header-section">
    <h2 style="margin-bottom: 2px; font-size: 10px;">RINCIAN PEMBAYARAN TAHAP XI MANAGED PRINT SERVICE</h2>
    <p style="font-weight: bold; margin-bottom: 1px; font-size: 8px;">KANTOR CABANG BANDARA INTERNASIONAL SOEKARNO-HATTA</p>
    <p style="font-weight: bold; font-size: 8px;">PERIODE TAGIHAN: <?= strtoupper(date('d F Y', strtotime($from_date))) ?> s/d <?= strtoupper(date('d F Y', strtotime($to_date))) ?></p>
</div>

<!-- Teks rincian pembayaran -->
<p class="rincian-text">
    Adapun rincian pembayaran Tahap XI (sebelas) sebagai berikut:
</p>

<?php 
// Gunakan cost_summary dari controller jika ada untuk perhitungan yang konsisten
if (isset($cost_summary)) {
    $printer_total = $cost_summary['printer_cost'] ?? 0;
    $personnel_total = $cost_summary['personnel_cost'] ?? 0;
    $vehicle_total = $cost_summary['vehicle_cost'] ?? 0;
    $ink_total = $cost_summary['ink_cost'] ?? 0;
    $process_personnel_total = $cost_summary['process_personnel_cost'] ?? 0;
    
    $total_keseluruhan = $printer_total + $personnel_total + $vehicle_total + $ink_total + $process_personnel_total;
} else {
    // Fallback calculation
    $total_keseluruhan = 0;
    
    // Group toner summary untuk digunakan nanti
    $toner_summary = [];
    if(!empty($ink_usage)):
        foreach($ink_usage as $u): 
            // Pastikan ink_name ada dan tidak kosong
            $ink_name = !empty($u->ink_name) ? trim($u->ink_name) : 'Toner/Ink';
            
            // Pastikan harga yang digunakan adalah ink_price, bukan price
            $ink_price = !empty($u->ink_price) ? floatval($u->ink_price) : 0;
            if ($ink_price == 0 && !empty($u->price)) {
                $ink_price = floatval($u->price);
            }
            
            // Buat key yang unik berdasarkan nama toner
            $key = $ink_name . '_' . $ink_price;
            
            if(!isset($toner_summary[$key])) {
                $toner_summary[$key] = [
                    'name' => $ink_name,
                    'qty' => 0,
                    'price' => $ink_price,
                    'personnel_cost' => 0
                ];
            }
            
            $toner_summary[$key]['qty'] += !empty($u->qty) ? intval($u->qty) : 1;
            $toner_summary[$key]['personnel_cost'] += !empty($u->harga_personel) ? floatval($u->harga_personel) : 0;
        endforeach;
    endif;
}
?>

<!-- TABEL RINCIAN LENGKAP -->
<table>
    <thead>
        <tr>
            <th class="col-no">NO</th>
            <th class="col-type">TIPE</th>
            <th class="col-desc">DESKRIPSI</th>
            <th class="col-qty">QTY</th>
            <th class="col-unit">SATUAN</th>
            <th class="col-price">HARGA SATUAN</th>
            <th class="col-total">TOTAL</th>
        </tr>
    </thead>
    <tbody>
        <!-- HEADER SECTION: Data Printer, Personel, dan Kendaraan -->
        <tr class="section-header">
            <td colspan="7" class="left"><em>Data Printer, Personel, dan Kendaraan</em></td>
        </tr>
        
        <!-- Data Sewa Printer -->
        <?php 
        $no = 1;
        $printer_total = 0;

        // CHECK: Apakah ini verified export atau regular export?
        $use_verified_data = !empty($is_verified_export) && !empty($rental_data['printer_types']);
        
        // PENTING: Pilih data source yang tepat
        if ($use_verified_data) {
            // VERIFIED EXPORT: Gunakan data yang sudah diedit admin
            $printer_data_source = $rental_data['printer_types'];
        } else {
            // REGULAR EXPORT: Gunakan master data dari database
            $printer_data_source = $printer_types;
        }
        
        if (!empty($printer_data_source)) {
            foreach($printer_data_source as $printer_item): 
                // HANDLE 2 FORMAT: verified data (array) dan master data (object)
                if (is_array($printer_item)) {
                    // ========================================
                    // FORMAT: Verified data (array)
                    // ========================================
                    $printer_price = !empty($printer_item['harga_printer']) ? floatval($printer_item['harga_printer']) : 0;
                    $printer_count = !empty($printer_item['printer_count']) ? intval($printer_item['printer_count']) : 0;
                    $printer_name = $printer_item['printer_type'] ?? '-';
                    $printer_desc = $printer_item['printer_type'] ?? '-';
                } else {
                    // ========================================
                    // FORMAT: Master data (object)
                    // ========================================
                    $printer_price = !empty($printer_item->price) ? floatval($printer_item->price) : 0;
                    $printer_count = !empty($printer_item->printer_count) ? intval($printer_item->printer_count) : 1;
                    $printer_name = $printer_item->type ?? $printer_item->deskripsi ?? $printer_item->printer_type ?? '-';
                    $printer_desc = $printer_item->deskripsi ?? $printer_item->type ?? $printer_item->printer_type ?? '-';
                }
                
                // Skip jika qty = 0 (untuk verified export)
                if ($printer_count == 0) {
                    continue;
                }
                
                $total = $printer_price * $printer_count;
                $printer_total += $total;
            ?>
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left text-ellipsis" title="<?= htmlspecialchars($printer_name) ?>">
                    <?= htmlspecialchars($printer_name) ?>
                </td>
                <td class="left text-ellipsis" title="<?= htmlspecialchars($printer_desc) ?>">
                    <?= htmlspecialchars($printer_desc) ?>
                </td>
                <td class="center"><?= $printer_count ?></td>
                <td class="center">UNIT</td>
                <td class="right"><?= number_format($printer_price, 0, ',', '.') ?></td>
                <td class="right"><?= number_format($total, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach;
        } else { ?>
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left empty-data" colspan="6">Tidak ada data printer</td>
            </tr>
        <?php } ?>

        <!-- Data Personel - DIPERBAIKI -->
        <?php 
        $personnel_total_calc = 0;
        if(!empty($personnel)): 
            $personnel_count = count($personnel);
            $total_personnel_price = 0;
            foreach($personnel as $p) {
                $total_personnel_price += !empty($p->price) ? floatval($p->price) : 0;
            }
            $avg_personnel_price = $personnel_count > 0 ? ($total_personnel_price / $personnel_count) : 0;
            $personnel_total_calc = $total_personnel_price;
        ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">Personel</td>
            <td class="left">Teknisi Printer</td>
            <td class="center"><?= $personnel_count ?></td>
            <td class="center">Orang</td>
            <td class="right">Rp<?= number_format($avg_personnel_price, 0, ',', '.') ?></td>
            <td class="right">Rp<?= number_format($personnel_total_calc, 0, ',', '.') ?></td>
        </tr>
        <?php endif; ?>

        <!-- Data Kendaraan - DIPERBAIKI -->
        <?php 
        $vehicle_total_calc = 0;
        if(!empty($vehicle)):
            $vehicle_count = count($vehicle);
            $total_vehicle_price = 0;
            foreach($vehicle as $v) {
                $total_vehicle_price += !empty($v->price) ? floatval($v->price) : 0;
            }
            $avg_vehicle_price = $vehicle_count > 0 ? ($total_vehicle_price / $vehicle_count) : 0;
            $vehicle_total_calc = $total_vehicle_price;
        ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">Kendaraan</td>
            <td class="left">Mobil Avanza B 1070 VZI</td>
            <td class="center"><?= $vehicle_count ?></td>
            <td class="center">UNIT</td>
            <td class="right">Rp<?= number_format($avg_vehicle_price, 0, ',', '.') ?></td>
            <td class="right">Rp<?= number_format($vehicle_total_calc, 0, ',', '.') ?></td>
        </tr>
        <?php endif; ?>

        <!-- HEADER SECTION: Data Pemakaian Toner -->
        <tr class="section-header">
            <td colspan="7" class="left"><em>Data Pemakaian Toner</em></td>
        </tr>

        <!-- Data Toner dengan nama lengkap - DIPERBAIKI -->
        <?php 
        $toner_total_calc = 0;
        if(!empty($ink_usage)): 
            // Group by ink_name untuk summary yang lebih rapi
            $toner_groups = [];
            foreach($ink_usage as $u) {
                $ink_name = !empty($u->ink_name) ? trim($u->ink_name) : 'Toner/Ink';
                $ink_price = !empty($u->ink_price) ? floatval($u->ink_price) : 0;
                $ink_qty = !empty($u->qty) ? intval($u->qty) : 1;
                $personnel_price = !empty($u->harga_personel) ? floatval($u->harga_personel) : 0;
                
                if (!isset($toner_groups[$ink_name])) {
                    $toner_groups[$ink_name] = [
                        'name' => $ink_name,
                        'qty' => 0,
                        'price' => $ink_price,
                        'personnel_cost' => 0
                    ];
                }
                
                $toner_groups[$ink_name]['qty'] += $ink_qty;
                $toner_groups[$ink_name]['personnel_cost'] += $personnel_price;
            }
            
            foreach($toner_groups as $toner_data): 
                // Hitung total termasuk biaya personel
                $harga_total = ($toner_data['price'] * $toner_data['qty']) + $toner_data['personnel_cost'];
                $toner_total_calc += $harga_total;
            ?>
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left" colspan="2"><?= htmlspecialchars($toner_data['name']) ?></td>
                <td class="center"><?= $toner_data['qty'] ?></td>
                <td class="center">Pcs</td>
                <td class="right">Rp<?= number_format($toner_data['price'], 0, ',', '.') ?></td>
                <td class="right">Rp<?= number_format($harga_total, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach;
        else: ?>
            <!-- Jika tidak ada data toner, tampilkan pesan -->
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left" colspan="2">Tidak ada data toner</td>
                <td class="center">0</td>
                <td class="center">Pcs</td>
                <td class="right">Rp0</td>
                <td class="right">Rp0</td>
            </tr>
        <?php endif; ?>

        <!-- TOTAL SUMMARY - DIPERBAIKI -->
        <?php
        // Gunakan calculation dari controller jika ada, jika tidak gunakan perhitungan lokal
        if (!isset($cost_summary)) {
            $total_keseluruhan = $printer_total + $personnel_total_calc + $vehicle_total_calc + $toner_total_calc;
        }
        
        $dpp_lain_page2 = ($total_keseluruhan * 11) / 12; // DPP Nilai Lain = 11/12 x Total
        $ppn_page2 = $dpp_lain_page2 * 0.12; // PPN 12% dari DPP Nilai Lain
        $grand_total_page2 = $total_keseluruhan + $ppn_page2; // Grand Total = Total + PPN
        ?>
        
        <tr class="compact-row">
            <td colspan="6" class="right bold">Jumlah Sebelum Pajak</td>
            <td class="right bold">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></td>
        </tr>
        <tr class="compact-row">
            <td colspan="6" class="right bold">DPP Nilai Lain</td>
            <td class="right bold">Rp <?= number_format($dpp_lain_page2, 0, ',', '.') ?></td>
        </tr>
        <tr class="compact-row">
            <td colspan="6" class="right bold">PPn 12%</td>
            <td class="right bold">Rp <?= number_format($ppn_page2, 0, ',', '.') ?></td>
        </tr>
        <tr class="total-row compact-row">
            <td colspan="6" class="right bold">Total Setelah Pajak</td>
            <td class="right bold">Rp <?= number_format($grand_total_page2, 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>

</div>
</body>
</html>