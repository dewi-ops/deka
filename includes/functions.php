<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
function require_login(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki hak akses untuk halaman ini.');
    }
}
function is_admin(): bool {
    return current_user() && current_user()['role'] === 'admin_hr';
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function redirect(string $page = 'dashboard'): void {
    header('Location: index.php?page=' . urlencode($page));
    exit;
}
function active_page(string $page): string {
    return (($_GET['page'] ?? 'dashboard') === $page) ? 'active' : '';
}
function can_view_employee_data(): bool {
    return current_user() && in_array(current_user()['role'], ['admin_hr', 'manajer'], true);
}
function role_label(string $role): string {
    return ['admin_hr'=>'Admin HR', 'manajer'=>'Manajer', 'direktur'=>'Direktur'][$role] ?? $role;
}
