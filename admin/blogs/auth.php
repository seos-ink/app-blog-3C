<?php
// Garante que a sessão foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mapa de permissões baseado no id_level_users
const PERMISSIONS = [
    4 => ['editar', 'excluir'], // Admin
    3 => ['editar'],            // Editor
];

/**
 * Verifica se o usuário logado tem permissão para uma ação
 */
function canUser(string $action): bool {
    if (!isset($_SESSION['id_level_users'])) {
        return false;
    }

    $level = (int) $_SESSION['id_level_users'];
    $userPermissions = PERMISSIONS[$level] ?? [];

    return in_array($action, $userPermissions, true);
}

/**
 * Bloqueia a página e redireciona se não tiver permissão
 */
function requirePermission(string $action, string $redirectUrl = 'index.php?error=unauthorized'): void {
    if (!canUser($action)) {
        header("Location: $redirectUrl");
        exit; // Essencial para parar a execução do script!
    }
}
