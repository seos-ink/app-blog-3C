<?php
require_once '../../conn/conect.php';
require_once '../blogs/auth.php';

requirePermission('excluir', 'index.php?error=unauthorized');

// if (!isset($_SESSION['id_level_users']) || $_SESSION['id_level_users'] != 4) {
//     header('Location: index.php?error=unauthorized');
//     exit();
// }

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = :id");
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        header("Location: index.php?deleted=true");
    } else {
        header("Location: index.php?error=true");
    }
} else {
    header("Location: index.php");
}
exit;