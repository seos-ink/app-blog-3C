<?php
session_start();
require_once '../conn/conect.php';

$login_error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : "";
if (isset($_GET['error'])) {
$login_error = "E-mail ou senha incorretos, ou conta inativa.";
}
unset($_SESSION['login_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$pass = md5($_POST['password']); 

$stmt = $pdo->prepare("
SELECT u.*, l.name AS level_name, l.level AS level_value
FROM users u
INNER JOIN level_users l ON u.id_level_users = l.id
WHERE u.email = ? AND u.password = ? AND u.status = 1
");
$stmt->execute([$email, $pass]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
$_SESSION['id'] = $user['id'];
// $_SESSION['usuario_id']= $user['id']; 
$_SESSION['name'] = $user['name']; 
// // $_SESSION['user_name']= $user['name'];
// $_SESSION['role_name']= $user['level_name']; 
$_SESSION['email']= $user['email'];

$_SESSION['user_level']= $user['id_level_users'];

$_SESSION['permissoes'] = ['cadastrar' => 1, 'editar' => 1, 'visualizar' => 1, 'excluir' => 1];

$nivel_usuario = strtolower($user['level_name']);

if ($nivel_usuario === 'admin' || $nivel_usuario === 'super-admin' || $nivel_usuario === 'editor') {
header('Location: ./home.php');
exit;
} else {
header('Location: ./home.php');
exit;
}
} else {
$_SESSION['login_error'] = "E-mail ou senha incorretos, ou conta inativa.";
header('Location: index.php?error=true');
exit;
}
}
?>