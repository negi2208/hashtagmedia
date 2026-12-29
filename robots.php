<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nDisallow: " . url('admin/') . "\nDisallow: " . url('handlers/') . "\nDisallow: " . url('storage/') . "\n\nSitemap: " . abs_url(url('sitemap.xml')) . "\n";
