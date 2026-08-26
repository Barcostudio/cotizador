<?php
require_once("../config.php");

$stmt = $conn->query("SELECT * FROM configuracion LIMIT 1");
$config = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($config);
?>
