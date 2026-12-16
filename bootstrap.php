<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . APP_URL . '/' . ltrim($path, '/')); exit; }
function require_login(): void { if (empty($_SESSION['user_id'])) redirect('login.php'); }
function require_admin(): void {
    require_login();
    $q = db()->prepare('SELECT role FROM users WHERE id=?');
    $q->execute([$_SESSION['user_id']]);
    if ($q->fetchColumn() !== 'admin') { http_response_code(403); exit('Forbidden'); }
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid or expired form token. Go back and retry.');
    }
}
function current_user(): array {
    $q = db()->prepare('SELECT id,name,email,role,referral_code FROM users WHERE id=?');
    $q->execute([$_SESSION['user_id']]);
    return $q->fetch() ?: [];
}
function money_usdt(string|float|int $n): string { return number_format((float)$n, 2) . ' USDT'; }
function flash(string $msg): void { $_SESSION['flash'] = $msg; }
function show_flash(): void { if (!empty($_SESSION['flash'])) { echo '<div class="flash">'.e($_SESSION['flash']).'</div>'; unset($_SESSION['flash']); } }
function ledger(int $userId, string $type, float $amount, string $direction, string $ref, string $note): void {
    $q = db()->prepare('INSERT INTO ledger(user_id,entry_type,amount,direction,reference,note) VALUES(?,?,?,?,?,?)');
    $q->execute([$userId,$type,$amount,$direction,$ref,$note]);
}
