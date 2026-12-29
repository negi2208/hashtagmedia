<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
$GLOBALS['CONFIG'] = require APP_ROOT . '/config.php';

error_reporting(E_ALL);
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_name('hm_sess');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');

/* ---------- Config & paths ---------- */
function config(string $key, $default = null) {
    $v = $GLOBALS['CONFIG'];
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}

function base_path(): string {
    static $base = null;
    if ($base !== null) return $base;
    $doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $doc = rtrim(str_replace('\\', '/', $doc), '/');
    $app = str_replace('\\', '/', realpath(APP_ROOT) ?: APP_ROOT);
    $base = ($doc !== '' && strpos($app, $doc) === 0) ? substr($app, strlen($doc)) : '';
    return $base = rtrim($base, '/');
}

function site_origin(): string {
    $u = rtrim((string) config('site_url', ''), '/');
    if ($u !== '') return $u;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . base_path();
}

function url(string $path = ''): string { return base_path() . '/' . ltrim($path, '/'); }
function asset(string $path): string {
    $file = APP_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . ltrim($path, '/')) . $v;
}
function page_url(string $page = ''): string {
    if ($page === '' || $page === 'index') return url('');
    return config('pretty_urls') ? url($page) : url($page . '.php');
}
function service_url(string $slug): string {
    return config('pretty_urls') ? url('services/' . $slug) : url('service.php?slug=' . rawurlencode($slug));
}
function abs_url(string $path): string { return preg_match('#^https?://#', $path) ? $path : rtrim(site_origin(), '/') . substr($path, strlen(base_path())); }

/* ---------- Output helpers ---------- */
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">'; }
function csrf_check(): bool { return isset($_POST['_token']) && hash_equals($_SESSION['csrf'] ?? '', (string) $_POST['_token']); }

function flash(string $key, $value = null) {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}
function old(string $key, string $default = ''): string { return (string) ($_SESSION['old'][$key] ?? $default); }
function redirect(string $to): void { header('Location: ' . $to, true, 303); exit; }

function safe_return(string $fallback): string {
    $r = (string) ($_POST['_return'] ?? '');
    // only allow same-site relative paths
    if ($r !== '' && $r[0] === '/' && strpos($r, '//') !== 0 && !preg_match('/[\r\n]/', $r)) return $r;
    return $fallback;
}

/* ---------- Site data ---------- */
function site_data(): array {
    static $d = null;
    return $d ??= require APP_ROOT . '/includes/services-data.php';
}
function services(?string $team = null): array {
    $all = site_data()['services'];
    if ($team === null) return $all;
    return array_filter($all, fn($s) => $s['team'] === $team);
}
function service(string $slug): ?array { return site_data()['services'][$slug] ?? null; }
/** Photo for a service / section key (assets/img/photos/{key}.webp). Replace those files with your own photos any time. */
function img3d(string $name): string { return photo($name); }
function photo(string $name): string {
    $f = 'img/photos/' . $name . '.webp';
    return asset(is_file(APP_ROOT . '/assets/' . $f) ? $f : 'img/photos/hero.webp');
}
function img(string $path): string { return asset('img/' . ltrim($path, '/')); }

function whatsapp_link(string $text = ''): string {
    $n = preg_replace('/\D+/', '', (string) config('whatsapp'));
    return $n ? 'https://wa.me/' . $n . ($text ? '?text=' . rawurlencode($text) : '') : '';
}
function tel_link(): string { return 'tel:' . preg_replace('/[^\d+]/', '', (string) config('phone')); }

/* ---------- Database + page blocks ---------- */
require_once APP_ROOT . '/includes/db.php';
require_once APP_ROOT . '/includes/partials.php';

/* ---------- Icons (inline SVG, stroke style) ---------- */
function icon(string $name, string $class = 'ic'): string {
    static $p = null;
    $p ??= require APP_ROOT . '/includes/icons.php';
    $d = $p[$name] ?? $p['sparkles'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

/* ---------- Mail (optional) ---------- */
function notify(string $subject, string $body): void {
    if (!config('send_mail') || !config('notify_email') || !function_exists('mail')) return;
    $from = config('email') ?: 'no-reply@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    @mail((string) config('notify_email'), $subject, $body, "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8");
}
