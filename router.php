<?php
/**
 * LOCAL TESTING ONLY — mimics the .htaccess rules for PHP's built-in server:
 *   php -S localhost:8000 router.php
 * (Not needed on Apache hosting such as InfinityFree / cPanel.)
 */
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$root = __DIR__;
if (preg_match('#^/(storage|includes)(/|$)#', $path) || preg_match('#(config\.php|\.sql|\.sqlite|\.lock|\.md)$#', $path)) { http_response_code(403); exit('Forbidden'); }
if ($path === '/sitemap.xml') { require $root . '/sitemap.php'; return true; }
if ($path === '/robots.txt') { require $root . '/robots.php'; return true; }
if (preg_match('#^/services/([a-z0-9-]+)/?$#', $path, $m)) { $_GET['slug'] = $m[1]; require $root . '/service.php'; return true; }
if ($path !== '/' && is_file($root . $path)) {
    if (substr($path, -4) === '.php') { chdir(dirname($root . $path)); require $root . $path; return true; }
    return false; // static file
}
if ($path === '/' ) { require $root . '/index.php'; return true; }
if (preg_match('#^/([a-z0-9-]+)$#', $path, $m) && is_file($root . '/' . $m[1] . '.php')) { require $root . '/' . $m[1] . '.php'; return true; }
if (is_dir($root . $path) && is_file($root . rtrim($path, '/') . '/index.php')) { require $root . rtrim($path, '/') . '/index.php'; return true; }
require $root . '/404.php';
return true;
