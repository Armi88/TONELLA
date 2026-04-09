<?php
// Fungsi helper untuk membersihkan kata "Sewa" dari deskripsi printer
function clean_printer_description($description) {
    // Hapus kata "Sewa" (case insensitive) dari awal deskripsi
    $cleaned = preg_replace("/^sewa\s+/i", "", trim($description));
    return $cleaned;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly Report PDF</title>
    <style>
        /* OPTIMIZED untuk 1 halaman landscape - UKURAN FONT DIPERBESAR */
        @page { 
            margin: 10mm 10mm 10mm 10mm;
            size: A4 landscape;
        }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 7px; 
            line-height: 1.1; 
            color: #000; 
            margin: 0;
            padding: 0;
            width: 100%;
            position: relative;
        }
        
        <?php if (isset($is_preview) && $is_preview): ?>
        /* Watermark for preview mode */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 150px;
            font-weight: bold;
            color: rgba(200, 200, 200, 0.15);
            z-index: 9999;
            pointer-events: none;
            font-family: Arial, sans-serif;
            letter-spacing: 20px;
            white-space: nowrap;
        }
        
        /* Print prevention for preview mode */
        @media print {
            body {
                display: none !important;
            }
        }
        <?php endif; ?>
        
        .pdf-container {
            width: 100%;
            padding: 3px;
            box-sizing: border-box;
        }
        h2, h3 { 
            margin: 1px 0; 
            font-family: Arial, Helvetica, sans-serif; 
            text-align: center;
            font-size: 9px;
            font-weight: bold;
        }
        p { 
            margin: 1px 0; 
            text-align: center;
            font-size: 7px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 2px; 
            font-size: 6px; 
            table-layout: fixed;
        }
        th, td { 
            border: 0.5px solid #000; 
            padding: 1px; 
            vertical-align: middle;
            word-wrap: break-word;
            overflow: hidden;
        }
        th { 
            background: #C2E2FA; 
            font-weight: 700; 
            text-align: center;
            font-size: 6px;
            line-height: 1.0;
            padding: 1px 1px;
        }
        td {
            font-size: 6px;
            line-height: 1.0;
            padding: 1px 1px;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        .left { text-align: left; }
        .header-section { 
            text-align: center; 
            margin-bottom: 2px; 
            border-bottom: 1px solid #000;
            padding-bottom: 1px;
        }
        .section-title {
            background: #e0e0e0;
            padding: 1px 0px;
            font-weight: bold;
            margin-top: 1px;
            margin-bottom: 0px;
            font-size: 7px;
            text-align: left;
            padding-left: 2px;
        }
        .summary-table { 
            width: 35%; 
            margin-left: auto; 
            margin-top: 2px;
            margin-bottom: 2px;
        }
        .summary-table td { 
            border: 0.5px solid #000; 
            padding: 1px 2px; 
            font-size: 6px;
        }
        .signature-section { 
            margin-top: 15px; /* DIPERBESAR dari 10px ke 15px */
            width: 100%;
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            border: none;
        }
        .signature-table td { 
            border: none; 
            text-align: center; 
            vertical-align: top; 
            padding: 5px 10px; /* DIPERBESAR dari 1px ke 5px 10px */
            font-size: 7px; /* DIPERBESAR dari 6px ke 7px */
        }
        .sig-space { 
            height: 40px; /* DIPERBESAR dari 15px ke 40px */
        }
        .total-row {
            background: #f0f0f0;
            font-weight: bold;
        }
        .bold {
            font-weight: bold;
        }
        /* Kolom width untuk tabel printer - PENYESUAIAN ALIGNMENT */
        .col-no { width: 3%; }
        .col-type { width: 25%; } /* DIKECILKAN agar sejajar dengan PRINTER ID */
        .col-qty { width: 10%; } /* DIPERBESAR agar sejajar dengan PENGGANTIAN TONER */
        .col-unit { width: 8%; } /* DIPERBESAR agar sejajar dengan SERIAL NUMBER */
        .col-price { width: 12%; } /* DIKECILKAN agar sejajar dengan IP ADDRESS */
        .col-total { width: 12%; } /* DIKECILKAN agar sejajar dengan HARGA SATUAN */
        
        /* Kolom width untuk tabel toner - PENYESUAIAN ALIGNMENT */
        .col-no-toner { width: 3%; }
        .col-date { width: 12%; text-align: left; }
        .col-printer-id { width: 10%; text-align: center; } /* DIPERBESAR agar sejajar dengan TIPE */
        .col-location { width: 12%; }
        .col-toner { width: 18%; } /* DIKECILKAN agar sejajar dengan JUMLAH */
        .col-serial { width: 10%; } /* DIPERBESAR agar sejajar dengan UNIT */
        .col-ip-address { width: 10%; } /* DIPERBESAR agar sejajar dengan HARGA */
        .col-price-toner { width: 10%; } /* DIKECILKAN agar sejajar dengan TOTAL */

        .compact-row {
            height: 8px;
        }
        .no-margin {
            margin: 0;
        }
        .no-padding {
            padding: 0;
        }
        .text-small {
            font-size: 6px; /* DIPERBESAR dari 5px ke 6px */
        }
        .text-ellipsis {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .date-cell {
            line-height: 1.0;
            padding: 1px;
            white-space: nowrap;
            text-align: left;
        }
        .spacing-after-summary {
            margin-bottom: 5px;
        }

        /* STYLE UNTUK DATA KOSONG */
        .empty-data {
            color: #666;
            font-style: italic;
        }

        /* STYLE BARU UNTUK SIGNATURE - UKURAN FONT DIPERBESAR */
        .signature-company {
            font-size: 8px; /* DIPERBESAR dari default */
            font-weight: bold;
            margin-bottom: 8px; /* DITAMBAHKAN SPACING */
        }
        .signature-name {
            font-size: 8px; /* DIPERBESAR dari default */
            font-weight: bold;
            margin-top: 5px; /* DITAMBAHKAN SPACING */
        }
        .signature-position {
            font-size: 7px; /* DIPERBESAR dari default */
            margin-top: 3px; /* DITAMBAHKAN SPACING */
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .pdf-container {
                padding: 0;
            }
            /* Force single page */
            .pdf-container {
                page-break-after: avoid;
                page-break-before: avoid;
            }
            table {
                page-break-inside: avoid;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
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
<div class="pdf-container">

<?php if (isset($is_preview) && $is_preview): ?>
<!-- Watermark overlay for preview mode -->
<div class="watermark">PREVIEW</div>
<?php endif; ?>

<!-- HALAMAN UTAMA (LANDSCAPE) -->
<!-- Header -->
<div class="header-section no-margin">
    <h2 style="margin-bottom: 1px; font-size: 10px;">DATA PERANGKAT, PERSONEL, KENDARAAN, DAN TONER/RIBBON MPS [MANAGED PRINT SERVICE]</h2>
    <p style="font-weight: bold; margin-bottom: 1px; font-size: 7px;">KANTOR CABANG BANDARA INTERNASIONAL SOEKARNO-HATTA</p>
    <p style="font-weight: bold; font-size: 7px;">PERIODE TAGIHAN: <?= strtoupper(date('d F Y', strtotime($from_date))) ?> s/d <?= strtoupper(date('d F Y', strtotime($to_date))) ?></p>
</div>

<?php 
$total_section_1 = 0;
$total_section_2 = 0;

// Gunakan cost_summary dari controller jika ada
if (isset($cost_summary)) {
    $total_section_1 = ($cost_summary['printer_cost'] ?? 0) + ($cost_summary['personnel_cost'] ?? 0) + ($cost_summary['vehicle_cost'] ?? 0);
    $total_section_2 = ($cost_summary['ink_cost'] ?? 0) + ($cost_summary['process_personnel_cost'] ?? 0);
} else {
    // Fallback calculation
    $toner_summary = [];
    if(!empty($ink_usage)):
        foreach($ink_usage as $u): 
            $ink_name = $u->ink_name;
            if(!isset($toner_summary[$ink_name])) {
                $toner_summary[$ink_name] = [
                    'name' => $ink_name,
                    'qty' => 0,
                    'price' => !empty($u->ink_price) ? floatval($u->ink_price) : 0,
                    'personnel_cost' => 0
                ];
            }
            $toner_summary[$ink_name]['qty'] += !empty($u->qty) ? intval($u->qty) : 1;
            $toner_summary[$ink_name]['personnel_cost'] += !empty($u->harga_personel) ? floatval($u->harga_personel) : 0;
        endforeach;
    endif;
}
?>

<!-- BAGIAN I: DATA PRINTER, PERSONEL, DAN KENDARAAN -->
<div class="section-title">I. DATA PRINTER, PERSONEL, DAN KENDARAAN</div>
<table>
    <thead>
        <tr>
            <th class="col-no">NO</th>
            <th class="col-type">TIPE</th>
            <th class="col-qty">JUMLAH</th>
            <th class="col-unit">SATUAN</th>
            <th class="col-price">HARGA (Rp)</th>
            <th class="col-total">TOTAL (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <!-- Data Sewa Printer -->
        <?php 
        $no = 1;
        $printer_total = 0;

        // Data printer sudah berasal dari printer_types dengan filter is_active = 1
        if (!empty($printer_types)) {
            foreach($printer_types as $printer_type): 
                $printer_price = !empty($printer_type->price) ? floatval($printer_type->price) : 0;
                $printer_count = !empty($printer_type->printer_count) ? intval($printer_type->printer_count) : 1;
                
                // Prioritize description column
                $printer_name_raw = $printer_type->type ?? $printer_type->printer_type ?? "-";
                $printer_name = clean_printer_description($printer_name_raw);
                
                // Gunakan deskripsi yang sudah dimap dari description column
                $printer_desc_raw = $printer_type->deskripsi ?? 
                                    ('Sewa Printer ' . ($printer_type->type ?? $printer_type->printer_type ?? '-'));
                $printer_desc = clean_printer_description($printer_desc_raw);
                
                $total = $printer_price * $printer_count;
                $printer_total += $total;
            ?>
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left text-ellipsis" title="<?= htmlspecialchars($printer_name) ?>">
                    <?= htmlspecialchars($printer_name) ?>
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
                <td class="left empty-data" colspan="5">Tidak ada data printer</td>
            </tr>
        <?php } ?>

        <!-- Data Personel -->
        <?php 
        $personnel_total = 0;
        if(!empty($personnel)): 
            $personnel_count = count($personnel);
            $total_personnel_price = 0;
            foreach($personnel as $p) {
                $total_personnel_price += !empty($p->price) ? floatval($p->price) : 0;
            }
            $avg_personnel_price = $personnel_count > 0 ? ($total_personnel_price / $personnel_count) : 0;
            $personnel_total = $total_personnel_price;
        ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">PERSONEL</td>
            <td class="center"><?= $personnel_count ?></td>
            <td class="center">ORANG</td>
            <td class="right"><?= number_format($avg_personnel_price, 0, ',', '.') ?></td>
            <td class="right"><?= number_format($personnel_total, 0, ',', '.') ?></td>
        </tr>
        <?php else: ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">PERSONEL</td>
            <td class="left empty-data" colspan="4">Tidak ada data personel</td>
        </tr>
        <?php endif; ?>

        <!-- Data Kendaraan -->
        <?php 
        $vehicle_total = 0;
        if(!empty($vehicle)):
            $vehicle_count = count($vehicle);
            $total_vehicle_price = 0;
            foreach($vehicle as $v) {
                $total_vehicle_price += !empty($v->price) ? floatval($v->price) : 0;
            }
            $avg_vehicle_price = $vehicle_count > 0 ? ($total_vehicle_price / $vehicle_count) : 0;
            $vehicle_total = $total_vehicle_price;
        ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">KENDARAAN</td>
            <td class="center"><?= $vehicle_count ?></td>
            <td class="center">UNIT</td>
            <td class="right"><?= number_format($avg_vehicle_price, 0, ',', '.') ?></td>
            <td class="right"><?= number_format($vehicle_total, 0, ',', '.') ?></td>
        </tr>
        <?php else: ?>
        <tr class="compact-row">
            <td class="center"><?= $no++ ?></td>
            <td class="left">KENDARAAN</td>
            <td class="left empty-data" colspan="4">Tidak ada data kendaraan</td>
        </tr>
        <?php endif; ?>

        <!-- Total Bagian I -->
        <?php 
        $total_section_1 = $printer_total + $personnel_total + $vehicle_total;
        ?>
        <tr class="total-row">
            <td colspan="5" class="right bold">TOTAL I</td>
            <td class="right bold"><?= number_format($total_section_1, 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>

<!-- BAGIAN II: DATA PEMAKAIAN TONER/RIBBON -->
<div class="section-title">II. DATA PEMAKAIAN TONER/RIBBON</div>
<table>
    <thead>
        <tr>
            <th class="col-no-toner">NO</th>
            <th class="col-date">TANGGAL</th>
            <th class="col-printer-id">PRINTER ID</th>
            <th class="col-location">LOKASI</th>
            <th class="col-toner">PENGGANTIAN TONER</th>
            <th class="col-serial">SERIAL NUMBER</th>
            <th class="col-ip-address">IP ADDRESS</th>
            <th class="col-price-toner">HARGA SATUAN (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        // Fungsi untuk mendapatkan nama hari dalam bahasa Indonesia
        function get_hari_indonesia($date) {
            $hari = date('w', strtotime($date));
            $nama_hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            return $nama_hari[$hari];
        }
        
        // Array untuk terjemahan bulan - TIDAK DISINGKAT
        $bulan_indo = [
            'January' => 'JANUARI', 
            'February' => 'FEBRUARI', 
            'March' => 'MARET',
            'April' => 'APRIL', 
            'May' => 'MEI', 
            'June' => 'JUNI',
            'July' => 'JULI', 
            'August' => 'AGUSTUS', 
            'September' => 'SEPTEMBER',
            'October' => 'OKTOBER', 
            'November' => 'NOVEMBER', 
            'December' => 'DESEMBER'
        ];
        
        $no = 1;
        $total_section_2 = 0;
        if(!empty($ink_usage)):
            foreach($ink_usage as $u): 
                // Hitung harga total: (price * qty) + harga_personel
                $ink_price = !empty($u->ink_price) ? floatval($u->ink_price) : 0;
                $ink_qty = !empty($u->qty) ? intval($u->qty) : 1;
                $personnel_price = !empty($u->harga_personel) ? floatval($u->harga_personel) : 0;
                $harga_total = ($ink_price * $ink_qty) + $personnel_price;
                $total_section_2 += $harga_total;
                
                // Format tanggal lengkap - TIDAK DISINGKAT
                $hari = get_hari_indonesia($u->date);
                $tanggal = date('d', strtotime($u->date));
                $bulan = date('F', strtotime($u->date));
                $tahun = date('Y', strtotime($u->date));
                $bulan_nama = $bulan_indo[$bulan] ?? $bulan;
            ?>
            <tr class="compact-row">
                <td class="center"><?= $no++ ?></td>
                <td class="left date-cell">
                    <?= strtoupper($hari) ?>, <?= $tanggal ?> <?= $bulan_nama ?> <?= $tahun ?>
                </td>
                <td class="center text-ellipsis" title="<?= htmlspecialchars($u->printer_code ?? '-') ?>">
                    <?= htmlspecialchars($u->printer_code ?? '-') ?>
                </td>
                <td class="left text-ellipsis" title="<?= htmlspecialchars($u->location ?? '-') ?>">
                    <?= htmlspecialchars($u->location ?? '-') ?>
                </td>
                <td class="center text-ellipsis" title="<?= htmlspecialchars(($u->type ?? '-') . ' - ' . ($u->ink_name ?? 'Tidak ada data toner')) ?>">
                    <?= htmlspecialchars(($u->type ?? '-') . ' - ' . ($u->ink_name ?? 'Tidak ada data toner')) ?>
                </td>
                <td class="center text-ellipsis" title="<?= htmlspecialchars($u->serial_number ?? '-') ?>">
                    <?= htmlspecialchars($u->serial_number ?? '-') ?>
                </td>
                <td class="center text-ellipsis" title="<?= htmlspecialchars($u->ip_address ?? '-') ?>">
                    <?= htmlspecialchars($u->ip_address ?? '-') ?>
                </td>
                <td class="right"><?= number_format($harga_total, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach;
        else: ?>
            <tr class="compact-row">
                <td colspan="8" class="center empty-data" style="padding: 3px;">
                    Tidak ada data pemakaian toner/ribbon untuk periode <?= date('d/m/Y', strtotime($from_date)) ?> - <?= date('d/m/Y', strtotime($to_date)) ?>
                </td>
            </tr>
        <?php endif; ?>

        <!-- Total Bagian II -->
        <tr class="total-row">
            <td colspan="7" class="right bold">TOTAL II</td>
            <td class="right bold"><?= number_format($total_section_2, 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>

<!-- SUMMARY -->
<?php
$total_harga = $total_section_1 + $total_section_2;
$dpp_lain = ($total_harga * 11) / 12; // DPP Nilai Lain = 11/12 x Total Harga
$ppn = $dpp_lain * 0.12; // PPN 12% = 12% x DPP Nilai Lain
$grand_total = $total_harga + $ppn; // Grand Total = Total Harga + PPN
?>

<table class="summary-table spacing-after-summary">
    <tr>
        <td class="right bold" style="width: 65%;">TOTAL HARGA I + II</td>
        <td class="right bold" style="width: 35%;"><?= number_format($total_harga, 0, ',', '.') ?></td>
    </tr>
    <tr>
        <td class="right bold">DPP NILAI LAIN</td>
        <td class="right bold"><?= number_format($dpp_lain, 0, ',', '.') ?></td>
    </tr>
    <tr>
        <td class="right bold">PPN 12%</td>
        <td class="right bold"><?= number_format($ppn, 0, ',', '.') ?></td>
    </tr>
    <tr class="total-row">
        <td class="right bold">GRAND TOTAL</td>
        <td class="right bold"><?= number_format($grand_total, 0, ',', '.') ?></td>
    </tr>
</table>

<!-- SIGNATURE SECTION - PERBAIKAN SPACING DAN UKURAN FONT -->
<div class="signature-section">
    <table class="signature-table">
        <tr>
            <?php 
            // Pastikan selalu ada 3 kolom dengan data kosong jika tidak ada
            $display_signers = $signers;
            while (count($display_signers) < 3) {
                $display_signers[] = (object)[
                    'company' => '',
                    'name' => 'Masukkan Data',
                    'position' => ''
                ];
            }
            
            // Batasi maksimal 3 signers
            $display_signers = array_slice($display_signers, 0, 3);
            ?>
            
            <?php foreach ($display_signers as $signer): ?>
            <td style="width: 33.33%;">
                <?php if (!empty($signer->company)): ?>
                    <div class="signature-company"><?= strtoupper(htmlspecialchars($signer->company)) ?></div>
                <?php else: ?>
                    <div class="signature-company empty-data">[Perusahaan]</div>
                <?php endif; ?>
            </td>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach ($display_signers as $signer): ?>
            <td><div class="sig-space"></div></td>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach ($display_signers as $signer): ?>
            <td>
                <?php if (!empty($signer->name) && $signer->name !== 'Masukkan Data'): ?>
                    <div class="signature-name"><u><?= strtoupper(htmlspecialchars($signer->name)) ?></u></div>
                    <div class="signature-position"><?= strtoupper(htmlspecialchars($signer->position)) ?></div>
                <?php else: ?>
                    <div class="signature-name"><u class="empty-data">MASUKKAN DATA</u></div>
                    <div class="signature-position empty-data">[Jabatan]</div>
                <?php endif; ?>
            </td>
            <?php endforeach; ?>
        </tr>
    </table>
</div>

</div>
</body>
</html>