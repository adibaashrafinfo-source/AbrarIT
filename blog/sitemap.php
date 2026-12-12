<?php
// Served as /blog/sitemap.xml: every Distribb article published on the site.
declare(strict_types=1);
require __DIR__ . '/inc/common.php';

header('Content-Type: application/xml; charset=utf-8');
$posts = blog_posts();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
if ($posts) {
    echo '  <url><loc>' . h(BLOG_SITE . '/blog/') . '</loc><lastmod>' . h(substr($posts[0]['updated_at'], 0, 10)) . '</lastmod></url>' . "\n";
}
foreach ($posts as $p) {
    echo '  <url><loc>' . h(blog_url($p['slug'])) . '</loc><lastmod>' . h(substr($p['updated_at'], 0, 10)) . '</lastmod></url>' . "\n";
}
echo '</urlset>' . "\n";
