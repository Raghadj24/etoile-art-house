<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($amount): string { return '$' . number_format((float)$amount, 2); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!$sent || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419); exit('Your session expired. Please go back and try again.');
        }
    }
}
function cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!is_admin()) { header('Location: login.php'); exit; }
}
function image_url(?string $image): string {
    if (!$image) return 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=900&q=85';
    if (preg_match('~^https?://~i', $image)) return $image;
    return 'uploads/' . rawurlencode(basename($image));
}
function setting_flash(string $message): void { $_SESSION['flash'] = $message; }
function get_flash(): ?string {
    if (empty($_SESSION['flash'])) return null;
    $message = $_SESSION['flash']; unset($_SESSION['flash']); return $message;
}
