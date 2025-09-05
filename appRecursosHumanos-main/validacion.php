<?php
// incluir la conexión (intenta /conf/conf.php y, si no, conf.php en raíz)
$confA = __DIR__ . '/conf/conf.php';
$confB = __DIR__ . '/conf.php';
if (file_exists($confA)) {
    require_once $confA;
} elseif (file_exists($confB)) {
    require_once $confB;
} else {
    die('No se encontró conf.php');
}

// normalizar: permitir $con o $conn indistintamente
if (!isset($conn) && isset($con)) { $conn = $con; }
if (!($conn instanceof mysqli)) { die('Conexión a BD no disponible'); }

session_start();

// 1) leer inputs
$correo = isset($_POST['email']) ? trim($_POST['email']) : '';
$pwd    = isset($_POST['pwd'])   ? $_POST['pwd']         : '';

// 2) validar vacíos
if ($correo === '' || $pwd === '') {
    header('Location: index.php?error=empty'); exit;
}

// 3) hash md5 (porque así está en tu tabla)
$pwdHash = md5($pwd);

// 4) consulta segura
$stmt = $conn->prepare("SELECT usuario, email FROM usuario WHERE email = ? AND pwd = ?");
if (!$stmt) { die('Error de preparación: ' . $conn->error); }
$stmt->bind_param('ss', $correo, $pwdHash);
$stmt->execute();
$res = $stmt->get_result();

// 5) resultado
if ($res && $res->num_rows === 1) {
    $user = $res->fetch_assoc();
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['email']   = $user['email'];

    header('Location: home.php'); exit;
} else {
    // limpiar por si acaso
    $_SESSION['usuario'] = null;
    header('Location: index.php?error=credenciales'); exit;
}
