<?php
session_start();

if (empty($_POST)) {
    header('Location: index.php');
    exit();
}

require_once '../conn/conect.php';

$email = trim(strtolower($_POST['email'] ?? ''));
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    header('Location: index.php?error=empty_fields');
    exit();
}

try {
    $sth = $pdo->prepare('SELECT * FROM users WHERE email = :email AND status = 1 LIMIT 1');
    $sth->bindParam(':email', $email);
    $sth->execute();

    if ($sth->rowCount() > 0) {
        $user = $sth->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            $_SESSION['usuario'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'image' => $user['image']
            ];

            header('Location: my_comments.php');
            exit();
        }
    }

    unset($_SESSION['usuario']);
    header('Location: index.php?error=invalid_credentials');
    exit();
} catch (PDOException $e) {
    header('Location: index.php?error=true');
    exit();
}

