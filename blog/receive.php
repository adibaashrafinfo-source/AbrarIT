<?php
// Distribb "API webhook" receiver for abrarit.com.
// Distribb POSTs each article as JSON with the access token in
// Authorization: Bearer, X-API-Key and x-make-apikey. Drafts (including
// Distribb's "connection-test" article) are stored privately and never shown;
// everything else becomes a page at /blog/{slug}/.
declare(strict_types=1);
require __DIR__ . '/inc/common.php';
require __DIR__ . '/inc/key-hash.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'HEAD') {
    blog_json(200, ['ok' => true, 'service' => 'abrarit-blog-webhook']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    blog_json(405, ['success' => false, 'error' => 'method_not_allowed']);
}

// ---- auth ----
$token = '';
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
if ($auth === '' && function_exists('getallheaders')) {
    foreach (getallheaders() as $k => $v) {
        if (strtolower($k) === 'authorization') $auth = $v;
    }
}
if (preg_match('/^\s*Bearer\s+(\S+)\s*$/i', $auth, $m)) $token = $m[1];
if ($token === '') $token = trim($_SERVER['HTTP_X_API_KEY'] ?? '');
if ($token === '') $token = trim($_SERVER['HTTP_X_MAKE_APIKEY'] ?? '');

if (!defined('DISTRIBB_KEY_SHA256') || strlen(DISTRIBB_KEY_SHA256) !== 64
    || $token === '' || !hash_equals(DISTRIBB_KEY_SHA256, hash('sha256', $token))) {
    blog_json(401, ['success' => false, 'error' => 'unauthorized']);
}

// ---- body ----
$raw = file_get_contents('php://input', false, null, 0, 3 * 1024 * 1024 + 1);
if ($raw === false || $raw === '' || strlen($raw) > 3 * 1024 * 1024) {
    blog_json(400, ['success' => false, 'error' => 'empty_or_too_large']);
}
$in = json_decode($raw, true);
if (!is_array($in)) {
    blog_json(400, ['success' => false, 'error' => 'invalid_json']);
}
foreach (['article', 'data', 'post'] as $wrap) {
    if (isset($in[$wrap]) && is_array($in[$wrap])) $in = $in[$wrap] + $in;
}
$lower = [];
foreach ($in as $k => $v) $lower[strtolower((string) $k)] = $v;
$pick = function (array $keys) use ($lower): string {
    foreach ($keys as $k) {
        if (isset($lower[$k]) && is_scalar($lower[$k]) && trim((string) $lower[$k]) !== '') {
            return trim((string) $lower[$k]);
        }
    }
    return '';
};

$title   = trim(strip_tags($pick(['title', 'name', 'headline'])));
$content = $pick(['content', 'content_html', 'html', 'body', 'article_html', 'articlecontent']);
$slug    = blog_slug($pick(['slug', 'url_slug', 'permalink']) ?: $title);
$desc    = trim(strip_tags($pick(['metadescription', 'meta_description', 'description', 'excerpt', 'summary'])));
$image   = blog_safe_url($pick(['featureimage', 'feature_image', 'featured_image', 'image', 'image_url', 'cover_image']), true);
$alt     = $pick(['alttext', 'alt_text', 'image_alt']);
$keyword = $pick(['mainkeyword', 'main_keyword', 'keyword']);
$status  = strtolower($pick(['status', 'publish_status', 'state']));
$category = $pick(['category', 'assignedcategory']);

if ($title === '' || $slug === '' || !blog_is_slug($slug)) {
    blog_json(422, ['success' => false, 'error' => 'missing_title_or_slug']);
}

$clean = blog_clean_html($content);
if ($desc === '') {
    $desc = trim(mb_substr(preg_replace('/\s+/', ' ', strip_tags($clean)) ?? '', 0, 155));
}

$isDraft = $slug === 'connection-test' || str_contains($status, 'draft');
$dir = blog_data_dir($isDraft ? 'drafts' : 'posts');
$file = $dir . '/' . $slug . '.json';

$now = gmdate('c');
$existing = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
$post = [
    'slug' => $slug,
    'title' => mb_substr($title, 0, 200),
    'description' => mb_substr($desc, 0, 300),
    'content' => $clean,
    'image' => $image,
    'image_alt' => mb_substr($alt, 0, 200),
    'keyword' => mb_substr($keyword, 0, 200),
    'category' => mb_substr($category, 0, 60),
    'source' => 'distribb',
    'published_at' => is_array($existing) && !empty($existing['published_at']) ? $existing['published_at'] : $now,
    'updated_at' => $now,
];

$tmp = $file . '.tmp';
if (file_put_contents($tmp, json_encode($post, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX) === false || !rename($tmp, $file)) {
    blog_json(500, ['success' => false, 'error' => 'storage_failed']);
}

if ($isDraft) {
    blog_json(200, ['success' => true, 'status' => 'draft', 'id' => $slug, 'url' => null]);
}
$url = blog_url($slug);
blog_json(200, ['success' => true, 'status' => 'published', 'id' => $slug, 'url' => $url, 'link' => $url]);
