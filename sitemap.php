<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [page_url(), page_url('about'), page_url('services'), page_url('digital-marketing'), page_url('event-management'), page_url('careers'), page_url('contact')];
foreach (array_keys(site_data()['services']) as $slug) $urls[] = service_url($slug);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>' . e(abs_url($u)) . '</loc><changefreq>monthly</changefreq></url>' . "\n";
echo '</urlset>';
