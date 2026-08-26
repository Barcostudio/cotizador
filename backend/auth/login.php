<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../config.php");

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

try {
    // Traemos también el nombre del rol con un JOIN
    $stmt = $pdo->prepare("
        SELECT u.id, u.email, u.password, r.nombre AS rol
        FROM usuarios u
        JOIN roles r ON u.rol_id = r.id
        WHERE u.email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"]   = $user["email"];
        $_SESSION["rol"]     = $user["rol"]; // ahora es 'admin' o 'vendedor'

        echo json_encode(["status"=>"success","message"=>"Login correcto"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Credenciales inválidas"]);
    }
} catch (Exception $e) {
    echo json_encode(["status"=>"error","message"=>"Error en servidor: ".$e->getMessage()]);
}
?>
