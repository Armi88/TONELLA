<?php
require __DIR__ . '/../config.php';
$id = (int)$_GET['id'];

$mysqli->query("DELETE FROM daily_report WHERE report_id=$id");
$mysqli->query("DELETE FROM replacement WHERE report_id=$id");

header("Location: daily.php?msg=deleted");
exit;
