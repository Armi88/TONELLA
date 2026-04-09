<?php
require __DIR__ . '/../config.php';
$id = (int)$_GET['id'];
$report = $mysqli->query("SELECT * FROM daily_report WHERE report_id=$id")->fetch_object();
$replacements = $mysqli->query("SELECT * FROM replacement WHERE report_id=$id")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Detail Report <?= $id ?></title>
<link href="../tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-gray-100 p-6">

<h1 class="text-2xl font-bold mb-4">Detail Report #<?= $id ?></h1>

<p>Vehicle: <?= $report->vehicle_name ?? '-' ?></p>
<p>Date: <?= $report->tanggal ?></p>

<h2 class="font-bold mt-4 mb-2">Replacements</h2>
<table class="w-full bg-gray-800 text-sm rounded mb-4">
    <thead class="bg-gray-700">
        <tr>
            <th>ID</th>
            <th>Toner</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Personnel</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($replacements as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['ink_name'] ?></td>
            <td><?= $r['qty'] ?></td>
            <td><?= number_format($r['harga'],0,',','.') ?></td>
            <td><?= $r['personnel_names'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="daily.php" class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded">Back</a>

</body>
</html>
