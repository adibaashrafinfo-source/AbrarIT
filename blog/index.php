<?php
declare(strict_types=1);
require __DIR__ . '/inc/common.php';

$posts = blog_posts();
$url = BLOG_SITE . '/blog/';
header('Content-Type: text/html; charset=utf-8');
echo blog_head('Latest Articles | Abrar IT Blog', 'Practical articles on websites, software, branding and digital marketing from Abrar IT, a digital agency in Dhaka, Bangladesh.', $url, '', count($posts) > 0, 'website');
echo blog_header();
?>

<section class="article-hero">
  <div class="container">
    <div class="eyebrow">Blog</div>
    <h1>Latest Articles</h1>
    <div class="breadcrumb"><a href="/index.html">Home</a><span class="sep">/</span><span>Blog</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
<?php if (!$posts): ?>
    <p style="text-align:center;">New articles are on the way. Meanwhile, read our <a href="/blog.html">earlier articles</a>.</p>
<?php else: ?>
    <div class="grid blog-grid">
<?php foreach ($posts as $p): $link = '/blog/' . rawurlencode($p['slug']) . '/'; ?>
      <article class="blog-card">
        <div class="blog-thumb"><?php if ($p['image'] !== ''): ?><img src="<?= h($p['image']) ?>" alt="<?= h($p['image_alt'] ?: $p['title']) ?>" loading="lazy"><?php endif; ?><span><?= h($p['category'] !== '' ? $p['category'] : 'Blog') ?></span></div>
        <div class="blog-body">
          <div class="blog-meta"><span><?= h(blog_date($p['published_at'])) ?></span><span><?= blog_read_minutes($p['content']) ?> min read</span></div>
          <h3><?= h($p['title']) ?></h3>
          <p><?= h($p['description']) ?></p>
          <a href="<?= h($link) ?>" class="blog-link">Read Article <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
        </div>
      </article>
<?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:40px;"><a href="/blog.html">See our earlier articles</a></p>
<?php endif; ?>
  </div>
</section>
<?php echo blog_foot();
