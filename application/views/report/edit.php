<?php
require __DIR__ . '/../config.php';
if(!isset($_GET['id']) && !isset($_POST['report_id'])){ die('Report ID not specified'); }

$report_id = $_GET['id'] ?? $_POST['report_id'];

// ===================== HANDLE FORM SUBMIT =====================
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $vehicle_id = $_POST['vehicle_id'] ?? null;
    $replacements = $_POST['replacements'] ?? [];

    if(!$vehicle_id || empty($replacements)){
        $error = "Vehicle and replacements are required";
    } else {

        $mysqli->begin_transaction();

        try {
            // Update daily_report
            $stmt = $mysqli->prepare("UPDATE daily_report SET vehicle_id=? WHERE report_id=?");
            $stmt->bind_param("is",$vehicle_id,$report_id);
            $stmt->execute();

            // Hapus semua replacement lama terkait report
            $del_stmt = $mysqli->prepare("DELETE FROM replacement WHERE report_id=?");
            $del_stmt->bind_param("s",$report_id);
            $del_stmt->execute();

            // Insert replacement baru
            $insert_stmt = $mysqli->prepare("INSERT INTO replacement (report_id, ink_name, qty, harga, personnel_ids) VALUES (?,?,?,?,?)");
            foreach($replacements as $rid => $r){
                $personnel_ids = !empty($r['personnel']) ? implode(',',$r['personnel']) : '';
                $ink_name = $r['ink_name'] ?? '';
                $qty = $r['qty'] ?? 0;
                $harga = $r['harga'] ?? 0;
                $insert_stmt->bind_param("ssiis",$report_id,$ink_name,$qty,$harga,$personnel_ids);
                $insert_stmt->execute();
            }

            $mysqli->commit();
            $success = "Report updated successfully";

        } catch(Exception $e){
            $mysqli->rollback();
            $error = "Failed to update report: ".$e->getMessage();
        }
    }
}

// ===================== FETCH DATA REPORT =====================
$stmt = $mysqli->prepare("SELECT * FROM daily_report WHERE report_id=?");
$stmt->bind_param("s", $report_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_object();
if(!$report){ die('Report not found'); }

// Ambil replacement terkait report ini
$rep_stmt = $mysqli->prepare("SELECT * FROM replacement WHERE report_id=?");
$rep_stmt->bind_param("s", $report_id);
$rep_stmt->execute();
$replacements = $rep_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Ambil semua personnel
$personnels = $mysqli->query("SELECT * FROM personnel")->fetch_all(MYSQLI_ASSOC);

// Ambil semua vehicle
$vehicles = $mysqli->query("SELECT * FROM vehicle")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Report <?= htmlspecialchars($report_id) ?></title>
<link href="../tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-gray-100 p-6">

<h1 class="text-2xl font-bold mb-4">Edit Daily Report #<?= htmlspecialchars($report_id) ?></h1>

<?php if(!empty($error)): ?>
    <div class="mb-2 p-2 bg-red-700 text-white"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if(!empty($success)): ?>
    <div class="mb-2 p-2 bg-green-700 text-white"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form action="" method="post">
    <input type="hidden" name="report_id" value="<?= htmlspecialchars($report_id) ?>">

    <!-- Vehicle -->
    <label class="font-semibold">Vehicle:</label>
    <select name="vehicle_id" required class="bg-gray-700 p-2 rounded w-full mb-4">
        <?php foreach($vehicles as $v): ?>
            <option value="<?= $v['id'] ?>" <?= ($v['id']==$report->vehicle_id)?'selected':'' ?>>
                <?= htmlspecialchars($v['name'].' - '.$v['plate_number']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Replacement Table -->
    <h2 class="font-bold mb-2">Replacements</h2>
    <div class="overflow-x-auto">
    <table class="w-full text-sm bg-gray-800 rounded mb-4">
        <thead>
            <tr class="bg-gray-700">
                <th class="px-2 py-1">Select</th>
                <th class="px-2 py-1">ID</th>
                <th class="px-2 py-1">Toner</th>
                <th class="px-2 py-1">Qty</th>
                <th class="px-2 py-1">Price</th>
                <th class="px-2 py-1">Personnel</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($replacements as $r): 
            $selected_personnels = !empty($r['personnel_ids']) ? explode(',', $r['personnel_ids']) : [];
        ?>
            <tr class="border-b border-gray-700">
                <td class="px-2 py-1 text-center">
                    <input type="checkbox" name="replacements[<?= $r['id'] ?>][id]" value="<?= $r['id'] ?>" checked>
                </td>
                <td class="px-2 py-1"><?= htmlspecialchars($r['id']) ?></td>
                <td class="px-2 py-1">
                    <input type="text" name="replacements[<?= $r['id'] ?>][ink_name]" value="<?= htmlspecialchars($r['ink_name']) ?>" class="bg-gray-700 p-1 rounded w-full">
                </td>
                <td class="px-2 py-1">
                    <input type="number" name="replacements[<?= $r['id'] ?>][qty]" value="<?= htmlspecialchars($r['qty']) ?>" class="bg-gray-700 p-1 rounded w-full">
                </td>
                <td class="px-2 py-1">
                    <input type="number" name="replacements[<?= $r['id'] ?>][harga]" value="<?= htmlspecialchars($r['harga']) ?>" class="bg-gray-700 p-1 rounded w-full">
                </td>
                <td class="px-2 py-1">
                    <select name="replacements[<?= $r['id'] ?>][personnel][]" multiple class="bg-gray-700 p-1 rounded w-full">
                        <?php foreach($personnels as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= in_array($p['id'],$selected_personnels)?'selected':'' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-gray-400 text-xs">Hold Ctrl to select multiple</small>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <div class="flex space-x-2">
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded">Update Report</button>
        <a href="daily.php" class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded">Cancel</a>
    </div>
</form>

</body>
</html>
