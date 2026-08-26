<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../config.php");

if (empty($_POST['email']) || empty($_POST['password'])) {
    echo json_encode(["status"=>"error","message"=>"Email y contraseña requeridos"]);
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

try {
    $stmt = $pdo->prepare("SELECT id, email, password, rol FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"]   = $user["email"];
        $_SESSION["rol"]     = $user["rol"];

        echo json_encode(["status"=>"success","message"=>"Login correcto"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Credenciales inválidas"]);
    }
} catch (Exception $e) {
    echo json_encode(["status"=>"error","message"=>"Error DB: ".$e->getMessage()]);
}
?>
