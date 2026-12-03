<?php
session_start();
if (!isset($_SESSION['id']) || (isset($_SESSION['id_level_users']) && $_SESSION['id_level_users'] == 2)) {
    header('Location: ../home.php?erro=negado');
    exit;
}

require_once '../../conn/conect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    if ($id === 2) {
        header("Location: index.php?error=invalido");
        exit;
    }

    // $stmtSelect = $pdo->prepare("SELECT image FROM blogs WHERE id = :id");
    $stmtSelect->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtSelect->execute();
    $blog = $stmtSelect->fetch(PDO::FETCH_ASSOC);

    if ($blog) {
        // if (!empty($blog['image'])) {
        //     $imagePath = "../../uploads/" . $blog['image'];
        //     if (file_exists($imagePath)) {
        //         unlink($imagePath);
        //     }
        // }

        $stmtDelete = $pdo->prepare("DELETE FROM blogs WHERE id = :id");
        $stmtDelete->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmtDelete->execute()) {
            header("Location: index.php?deleted=true");
        } else {
            header("Location: index.php?error=true");
        }
    } else {
        header("Location: index.php");
    }
} else {
    header("Location: index.php");
}
exit;