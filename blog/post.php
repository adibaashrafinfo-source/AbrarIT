<?php
declare(strict_types=1);
require __DIR__ . '/inc/common.php';

$slug = (string) ($_GET['slug'] ?? '');
$post = blog_post($slug);
if (!$post) {
    http_response_code(404);
    $nf = dirname(__DIR__) . '/404.html';
    if (is_file($nf)) readfile($nf);
    exit;
}

$url = blog_url($post['slug']);
$ld = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            '@id' => $url . '#article',
            'headline' => $post['title'],
            'description' => $post['description'],
            'image' => $post['image'] ?: BLOG_SITE . '/assets/img/og-banner.jpg',
            'datePublished' => $post['published_at'],
            'dateModified' => $post['updated_at'],
            'mainEntityOfPage' => $url,
            'author' => ['@type' => 'Organization', 'name' => 'Abrar IT', 'url' => BLOG_SITE . '/'],
            'publisher' => ['@id' => BLOG_SITE . '/#organization', '@type' => 'Organization', 'name' => 'Abrar IT', 'logo' => ['@type' => 'ImageObject', 'url' => BLOG_SITE . '/assets/img/logo.png']],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => BLOG_SITE . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => BLOG_SITE . '/blog/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $url],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);

header('Content-Type: text/html; charset=utf-8');
echo blog_head($post['title'] . ' | Abrar IT', $post['description'], $url, $post['image'], true, 'article', (string) $ld);
echo blog_header();
$cat = $post['category'] !== '' ? $post['category'] : 'Blog';
$mins = blog_read_minutes($post['content']);
?>

<section class="article-hero">
  <div class="container">
    <div class="eyebrow"><?= h($cat) ?></div>
    <h1><?= h($post['title']) ?></h1>
    <div class="article-byline"><span>Abrar IT Team</span><span class="dot"></span><span><?= h(blog_date($post['published_at'])) ?></span><span class="dot"></span><span><?= $mins ?> min read</span></div>
    <div class="breadcrumb"><a href="/index.html">Home</a><span class="sep">/</span><a href="/blog/">Blog</a><span class="sep">/</span><span><?= h($post['title']) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="article-wrap">
      <a href="/blog/" class="back-to-blog"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Back to Blog</a>
<?php if ($post['image'] !== ''): ?>
      <figure class="article-cover" style="margin:0 0 32px;"><img src="<?= h($post['image']) ?>" alt="<?= h($post['image_alt'] ?: $post['title']) ?>" style="width:100%;height:auto;border-radius:16px;display:block;"></figure>
<?php endif; ?>

      <div class="article-content">
<?= $post['content'] ?>

      </div>

      <div class="author-box">
        <div class="avatar">A</div>
        <div><b><a href="/about.html">Abrar IT Team</a></b><span><a href="/index.html">Digital Agency, Dhaka, Bangladesh</a></span></div>
      </div>
    </div>
  </div>
</section>
<?php echo blog_foot();
