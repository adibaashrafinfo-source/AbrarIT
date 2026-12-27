<?php
declare(strict_types=1);

const BLOG_SITE = 'https://abrarit.com';
const BLOG_BASE = '/blog/';

function blog_data_dir(string $sub): string {
    $dir = dirname(__DIR__) . '/_data/' . $sub;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $guard = dirname(__DIR__) . '/_data/.htaccess';
    if (!file_exists($guard)) {
        @file_put_contents($guard, "Require all denied\n");
    }
    return $dir;
}

function h(?string $s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function blog_slug(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    $s = trim($s, '-');
    return substr($s, 0, 120);
}

function blog_is_slug(string $s): bool {
    return (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $s) && strlen($s) <= 120;
}

/** All published posts, newest first. */
function blog_posts(): array {
    $posts = [];
    foreach (glob(blog_data_dir('posts') . '/*.json') ?: [] as $file) {
        $p = json_decode((string) file_get_contents($file), true);
        if (is_array($p) && !empty($p['slug']) && !empty($p['title'])) {
            $posts[] = $p;
        }
    }
    usort($posts, fn($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    return $posts;
}

function blog_post(string $slug): ?array {
    if (!blog_is_slug($slug)) return null;
    $file = blog_data_dir('posts') . '/' . $slug . '.json';
    if (!is_file($file)) return null;
    $p = json_decode((string) file_get_contents($file), true);
    return is_array($p) ? $p : null;
}

function blog_url(string $slug): string {
    return BLOG_SITE . BLOG_BASE . $slug . '/';
}

function blog_safe_url(?string $u, bool $httpsOnly = false): string {
    $u = trim((string) $u);
    if ($u === '') return '';
    if ($u[0] === '#' || ($u[0] === '/' && substr($u, 0, 2) !== '//')) return $httpsOnly ? '' : $u;
    $scheme = strtolower((string) parse_url($u, PHP_URL_SCHEME));
    if ($scheme === 'https') return $u;
    if (!$httpsOnly && in_array($scheme, ['http', 'mailto', 'tel'], true)) return $u;
    return '';
}

/** Keep only safe article HTML. */
function blog_clean_html(string $html): string {
    $allowed = [
        'p' => [], 'br' => [], 'hr' => [], 'h2' => ['id'], 'h3' => ['id'], 'h4' => ['id'],
        'ul' => [], 'ol' => [], 'li' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [],
        'blockquote' => [], 'code' => [], 'pre' => [], 'span' => [], 'div' => [],
        'a' => ['href', 'title'], 'img' => ['src', 'alt', 'width', 'height'],
        'figure' => [], 'figcaption' => [], 'table' => [], 'thead' => [], 'tbody' => [],
        'tr' => [], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
    ];
    $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'noscript', 'template', 'svg', 'math', 'link', 'meta', 'base', 'head', 'title'];

    if (!class_exists('DOMDocument')) {
        $html = preg_replace('#<(' . implode('|', $dropWithContent) . ')\b.*?</\1\s*>#is', '', $html) ?? '';
        $html = strip_tags($html, '<' . implode('><', array_keys($allowed)) . '>');
        $html = preg_replace('/\s(on\w+|style|class)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
        return preg_replace('/(href|src)\s*=\s*(["\']?)\s*(javascript|data|vbscript):[^"\'\s>]*\2/i', '$1="#"', $html) ?? '';
    }

    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $root = $doc->getElementById('__root');
    if (!$root) return '';

    $walk = function (DOMNode $node) use (&$walk, $allowed, $dropWithContent, $doc) {
        for ($child = $node->firstChild; $child; $child = $next) {
            $next = $child->nextSibling;
            if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                $node->removeChild($child);
                continue;
            }
            if (!($child instanceof DOMElement)) continue;
            $tag = strtolower($child->tagName);
            if (in_array($tag, $dropWithContent, true)) {
                $node->removeChild($child);
                continue;
            }
            if (!isset($allowed[$tag])) {
                // unwrap: keep the text and allowed children
                $walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            foreach (iterator_to_array($child->attributes ?? []) as $attr) {
                $name = strtolower($attr->name);
                if (!in_array($name, $allowed[$tag], true)) {
                    $child->removeAttribute($attr->name);
                }
            }
            if ($tag === 'a') {
                $href = blog_safe_url($child->getAttribute('href'));
                if ($href === '') {
                    $child->removeAttribute('href');
                } else {
                    $child->setAttribute('href', $href);
                    $host = strtolower((string) parse_url($href, PHP_URL_HOST));
                    if ($host !== '' && $host !== 'abrarit.com' && $host !== 'www.abrarit.com') {
                        $child->setAttribute('rel', 'noopener');
                        $child->setAttribute('target', '_blank');
                    }
                }
            }
            if ($tag === 'img') {
                $src = blog_safe_url($child->getAttribute('src'), true);
                if ($src === '') {
                    $node->removeChild($child);
                    continue;
                }
                $child->setAttribute('src', $src);
                $child->setAttribute('loading', 'lazy');
            }
            $walk($child);
        }
    };
    $walk($root);

    $out = '';
    foreach ($root->childNodes as $c) {
        $out .= $doc->saveHTML($c);
    }
    return $out;
}

function blog_date(string $iso): string {
    $t = strtotime($iso);
    return $t ? date('M j, Y', $t) : '';
}

function blog_read_minutes(string $html): int {
    $words = str_word_count(strip_tags($html));
    return max(1, (int) round($words / 220));
}

function blog_header(): string {
    return <<<HTML
<header class="site-header">
  <div class="container header-inner">
    <a href="/index.html" class="brand">
      <img src="/assets/img/logo.png" alt="Abrar IT — Your Journey To Digital Excellence" class="brand-logo" width="157" height="44">
    </a>
    <nav class="main-nav">
      <ul>
        <li class="nav-item"><a href="/index.html" class="nav-link">Home</a></li>
        <li class="nav-item has-dropdown">
          <a href="/services.html" class="nav-link">Services
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
          </a>
          <div class="dropdown">
            <a href="/graphic-design-agency-bangladesh.html">Graphic Design</a>
            <a href="/digital-marketing-agency-bangladesh.html">Digital Marketing</a>
            <a href="/web-design-bangladesh.html">Website Design &amp; Development</a>
            <a href="/software-development-company-bangladesh.html">Software Solutions</a>
            <a href="/motion-graphics-bangladesh.html">Motion Graphics</a>
            <a href="/video-editing-services-bangladesh.html">Video Editing</a>
            <a href="/content-writing-services-bangladesh.html">Content Writing</a>
            <a href="/email-sms-marketing-bangladesh.html">Email &amp; SMS Marketing</a>
          </div>
        </li>
        <li class="nav-item"><a href="/about.html" class="nav-link">About Us</a></li>
        <li class="nav-item"><a href="/portfolio.html" class="nav-link">Portfolio</a></li>
        <li class="nav-item"><a href="/blog.html" class="nav-link active">Blog</a></li>
        <li class="nav-item"><a href="/careers.html" class="nav-link">Careers</a></li>
        <li class="nav-item"><a href="/contact.html" class="nav-link">Contact</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <a href="/contact.html" class="btn btn-primary btn-sm">Get a Quote</a>
      <button class="nav-toggle" aria-label="Toggle menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
HTML;
}

function blog_head(string $title, string $description, string $canonical, string $image, bool $index, string $ogType, string $jsonLd = ''): string {
    $t = h($title);
    $d = h($description);
    $c = h($canonical);
    $i = h($image !== '' ? $image : BLOG_SITE . '/assets/img/og-banner.jpg');
    $robots = $index ? '' : "\n<meta name=\"robots\" content=\"noindex, follow\">";
    $ld = $jsonLd !== '' ? "\n<script type=\"application/ld+json\">\n" . $jsonLd . "\n</script>" : '';
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$t}</title>
<meta name="description" content="{$d}">{$robots}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="canonical" href="{$c}">
<link rel="icon" href="/favicon.ico?v=2" sizes="48x48">
<link rel="icon" href="/assets/img/favicon-48.png?v=2" sizes="48x48" type="image/png">
<link rel="icon" href="/assets/img/favicon-32.png?v=2" sizes="32x32" type="image/png">
<link rel="icon" href="/assets/img/favicon-16.png?v=2" sizes="16x16" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png?v=2">
<link rel="manifest" href="/assets/site.webmanifest">
<meta name="theme-color" content="#1A1715">
<link rel="stylesheet" href="/assets/css/style.css?v=20261227b">
<link rel="stylesheet" href="/assets/css/dark.css?v=20261224">
<script src="/assets/js/theme.js?v=20261224"></script>
<meta property="og:type" content="{$ogType}">
<meta property="og:site_name" content="Abrar IT">
<meta property="og:title" content="{$t}">
<meta property="og:description" content="{$d}">
<meta property="og:url" content="{$c}">
<meta property="og:image" content="{$i}">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{$t}">
<meta name="twitter:description" content="{$d}">
<meta name="twitter:image" content="{$i}">{$ld}
</head>
<body>

<div class="scroll-progress"></div>

HTML;
}

function blog_foot(): string {
    return <<<HTML

<footer class="site-footer" id="footer-placeholder"></footer>

<script src="/assets/js/main.js"></script>
<script src="/assets/js/footer.js?v=20261227b"></script>
</body>
</html>
HTML;
}

function blog_json(int $code, array $body): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}
