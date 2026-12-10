# Abrar IT — SEO Audit & Technical SEO Implementation

Date: 2026-11-27

## Audit findings (before this change)

| Check | Status |
|---|---|
| Unique `<title>` + meta description per page | ✅ Already good on all 7 pages |
| Single `<h1>` per page | ✅ Already correct |
| `lang="en"` set | ✅ Already correct |
| Image `alt` text | ✅ Already correct (only real `<img>` is the logo; rest are inline SVG icons) |
| `robots.txt` | ❌ Missing |
| `sitemap.xml` | ❌ Missing |
| Canonical URLs | ❌ Missing |
| Open Graph / Twitter Card tags | ❌ Missing (link previews on WhatsApp/Facebook/X showed nothing) |
| Favicon sizes / `apple-touch-icon` / manifest | ❌ Missing (only one generic icon link) |
| Structured data (JSON-LD) | ❌ None |
| Custom 404 page | ❌ Missing (host default error page) |
| CMS admin pages indexable | ⚠️ No protection — `/cms/*` could have been crawled and indexed |

## What was implemented

**1. `robots.txt`** — explicitly allows Googlebot, Bingbot, and the major AI-answer crawlers (GPTBot, ChatGPT-User, PerplexityBot, ClaudeBot, anthropic-ai, Google-Extended) so Abrar IT can be crawled *and cited* in AI search results, not just traditional search. Blocks `/cms/` (the admin panel) and `CCBot` (training-only scraper, blocking it doesn't affect citation in any assistant). References `sitemap.xml`.

**2. `sitemap.xml`** — all 7 public pages with priority and change frequency.

**3. Canonical tags** — every page now declares its own canonical URL, preventing duplicate-content ambiguity.

**4. Open Graph + Twitter Card tags** — every page now has `og:title`, `og:description`, `og:image`, `og:url`, `og:type`, `og:site_name`, and matching `twitter:*` tags, so links shared on WhatsApp, Facebook, LinkedIn or X show a proper branded preview card instead of nothing.

**5. New brand icon set** (`assets/img/`) generated from your logo's orange so every surface has a proper icon:
   - `favicon-16.png`, `favicon-32.png` — browser tab icon
   - `apple-touch-icon.png` (180×180) — iOS home-screen icon
   - `icon-192.png`, `icon-512.png` — Android / PWA manifest icons
   - `og-image.png` (1200×630) — the social share preview card

**6. `assets/site.webmanifest`** — makes the site installable as a lightweight app on mobile home screens, using the new icons.

**7. Structured data (JSON-LD)** on every page:
   - `Organization` + `WebSite` schema (name, logo, description, email, phone, Dhaka address) — helps AI systems and Google understand who Abrar IT is as an entity.
   - `BreadcrumbList` on every inner page, matching the visible breadcrumb UI exactly.
   - `FAQPage` schema on **Services** and **Contact** — the exact same questions/answers already visible in the FAQ accordions, so Google/AI can surface them directly as rich results.
   - **Deliberately not added**: review/rating schema (`AggregateRating`/`Review`). The testimonials on the homepage are illustrative sample content, not verified customer reviews with consent — marking them up as schema would be misleading structured data. Add this once you have real, attributable client reviews.

**8. Custom branded `404.html`** — replaces the host's generic error page with one that matches the site and links back to Home/Contact. Both Vercel and GitHub Pages serve this automatically for unmatched URLs by convention — no extra config needed.

**9. CMS admin panel hardened against indexing** — `/cms/*` is disallowed in `robots.txt`, and every admin page (including the public login/setup screens) now also sends `<meta name="robots" content="noindex, nofollow">` as defense-in-depth.

## Decisions made on your behalf (reasonable defaults, flag if you'd rather change them)

- **Canonical domain used**: `https://abrarit.com` (your current live Vercel URL). All canonical tags, OG tags, and the sitemap point here. **When you buy a custom domain, these all need a find-and-replace** — ask me to do it and I will, in one pass.
- **URLs kept as `.html`** (e.g. `/about.html`, not `/about`). The site is deployed to both Vercel *and* GitHub Pages from the same files; GitHub Pages can't do server-side URL rewriting, so clean extensionless URLs would work on one host and break on the other. Keeping `.html` keeps both deployments identical and avoids duplicate-content risk between two different URL shapes.
- **No fabricated social profile links** (`sameAs` in the Organization schema was left out) — the footer's social icons are still placeholder `#` links. Once you have real Facebook/Instagram/LinkedIn/YouTube URLs, add them to the footer and I'll add matching `sameAs` entries to the schema.

## Round 2 — additional technical fixes (2026-11-27)

- **Title/description keyword tuning**: every page's `<title>` and meta description now mention Dhaka/Bangladesh naturally (e.g. "Digital Agency in Bangladesh", "Abrar IT Digital Agency, Dhaka Bangladesh") — this is the single highest-leverage on-page change for ranking in local searches like "digital agency Dhaka" or "web design company Bangladesh". Fixed one description (Services) that was running long enough to get truncated with "..." in Google's results, and kept every title/description inside Google's display limits.
- **Explicit `width`/`height` on every logo `<img>`** (site-wide, including the dynamically-injected footer logo) so the browser reserves the correct space before the image loads — prevents layout shift, which is a Core Web Vitals ranking factor.
- **`areaServed: "Bangladesh"` added to the Organization schema** on every page, reinforcing the local/national service-area signal for Google and AI systems.
- Re-validated all JSON-LD (still parses cleanly) and re-checked HTML tag balance across all 8 pages after these edits.

## Next steps to actually rank on Google — what I can't do for you

Everything above is "technical SEO": making the site itself correct, fast and
machine-readable. That's necessary but it is **not** what makes a brand-new
site start ranking. Ranking is driven mostly by things outside the code,
which need your Google account, your phone number, or real third parties —
I can't create these for you, but here they are in priority order:

1. **Google Search Console (do this first, today)**
   - Go to [search.google.com/search-console](https://search.google.com/search-console), add your site (the Vercel URL, or your custom domain once you have one).
   - Verify ownership (Google gives you an HTML tag or DNS record — if it's an HTML meta tag, send it to me and I'll add it in one line).
   - Submit `sitemap.xml` from the Sitemaps section. This is what gets your pages into Google's index in days instead of weeks.

2. **Google Business Profile (critical for a Dhaka-based agency)**
   - Create a free listing at [business.google.com](https://business.google.com) with your exact business name, Dhaka address, phone, and website.
   - This is what makes you show up in Google Maps and the local 3-pack for searches like "digital agency near me" or "web design Dhaka" — it often matters more than on-site SEO for local service businesses.
   - Requires phone or postcard verification only you can complete.

3. **Backlinks** — the strongest ranking factor overall. Realistic sources for a Bangladeshi agency:
   - Get listed in Bangladeshi business/startup directories and local chambers of commerce.
   - Ask your 9 portfolio clients (Ramani Collection, NextGen Properties, etc.) to add a small "Designed by Abrar IT" credit link in their site footer — this is a very natural, legitimate first batch of backlinks since the relationship is real.
   - Guest posts or interviews on Bangladeshi tech/business blogs.
   - List on Clutch, GoodFirms, DesignRush (B2B agency directories — commonly checked by AI answer engines too).

4. **Real content, published regularly** — the Blog page currently has sample/placeholder posts. Publishing genuine articles (via the CMS once it's deployed) on topics your clients actually search — "website design cost in Bangladesh", "how to choose a digital marketing agency" — is what AI Overviews and ChatGPT actually cite, and what ranks long-term. Thin or fake-looking content doesn't help either.

5. **Reviews** — ask happy clients for real Google reviews on your Business Profile. Review count/rating is a direct local-ranking factor, and (once real) I can then add genuine `AggregateRating` schema, which I deliberately skipped in round 1.

6. **Custom domain** — a `.com` or `.com.bd` you own outright signals more trust than a `vercel.app` subdomain, both to users and to search engines. Tell me once you have one and I'll repoint every canonical/OG/sitemap URL.

None of this is code I can write — items 1, 2, 3 and 5 specifically need your own Google account, phone number, and real relationships, which is exactly why they're the next step rather than something already done.


## Round 3 — December 2026 crawl and on-page audit (2026-12-10)

- Re-checked the current public-page source set and confirmed the sitemap contains the public HTML pages; the intentionally excluded `404.html` and CMS/template pages remain outside the sitemap.
- Confirmed `robots.txt` allows general crawling, blocks `/cms/`, and advertises the sitemap.
- Checked all eight dedicated service landing pages: each has a unique title, meta description, canonical URL, one H1, and JSON-LD blocks that parse as valid JSON. The service images have alt text and explicit dimensions.
- Reviewed key site navigation, service, and blog cross-links; checked fragment links on the reviewed pages and found no missing target IDs.
- Reviewed deployment workflows: both cPanel FTP and GitHub Pages deploy only from `main`; the SEO work remains isolated on `seo/audit-implementation-dec-2026` and is not deployed by these workflows.
- Updated homepage/about sitemap `lastmod` values to 2026-12-10 to reflect the changes in this branch.
- Homepage title/description/H1 are now aligned to the local-intent phrase “digital agency in Dhaka”; keyword map updated to match.

### Outstanding items requiring account data or owner verification

- Search Console overview currently shows 5 not-found (404) URLs, 2 redirect URLs, 9 alternate pages with canonical, and 2 crawled-not-indexed URLs. The overview does not expose the affected URL list; do not create redirects or remove URLs based only on these counts. Export the detailed 404 and crawled-not-indexed URL rows from the relevant Search Console reports before changing URL behavior.
- Core Web Vitals currently has no field data in Search Console. A Lighthouse/PageSpeed run against the deployed site is still needed before making performance changes.
- Confirm every listed starting price and any offer markup against current commercial pricing before editing price-related copy or structured data.
- Google Business Profile verification, genuine customer reviews, and third-party citations/backlinks require owner-controlled accounts and real customer/business information; no reviews, locations, links, or credentials are fabricated here.

### Current implementation boundary

All source changes are on the dedicated SEO branch and reviewed through draft PR #3. No merge or production deployment has been performed. Search ranking is not guaranteed; monitor Search Console after the owner-approved deployment and use the query/page data to prioritize the next content iteration.


## Round 4 — owner-provided PageSpeed report and service-area clarification (2026-12-10)

- Reviewed the mobile PageSpeed Insights screenshot supplied by the owner for https://abrarit.com/ (report timestamp shown: 2026-12-10, 1:59:51 PM).
- Recorded Lighthouse scores: Performance 99, Accessibility 87, Best Practices 100, SEO 100.
- Recorded lab metrics: FCP 1.5 s, LCP 1.5 s, TBT 0 ms, CLS 0.044, Speed Index 2.2 s.
- The report displays “No Data” for field data. These are Lighthouse lab results, not a real-user Core Web Vitals field assessment. No desktop report was supplied.
- Accessibility is the main category to investigate next. The Accessibility section flags insufficient background/foreground contrast. Separately, Best Practices flags undersized/poorly spaced touch targets and a missing main landmark. Added a semantic `<main id="main-content">` wrapper to the homepage on this branch to address the landmark finding; it remains un-deployed and must be re-tested. Exact contrast pairs and touch-target elements still need expanded audit details. Avoid speculative global color changes.
- Owner clarified that Abrar IT primarily visits clients and also serves customers online. The local SEO plan now treats a Google Business Profile as a possible service-area business only where genuine in-person customer visits occur; the office address should be hidden if customers are not received there. Service areas must be limited to locations actually served in person.
- Owner asked to postpone customer reviews. Review solicitation, review schema, and rating claims remain out of scope until requested and backed by genuine client feedback.
- Updated LOCAL-SEO-EXECUTION.md with the owner-provided PSI data, service-area approach, and review deferral.

### Remaining evidence needed

- Search Console export containing the exact 5 not-found (404) URLs; no redirects should be guessed.
- Expanded PSI Accessibility audit details or a shareable report URL to identify exact failing elements.
- Confirmation of the actual cities/areas where Abrar IT physically visits clients, before entering service areas in GBP.
- Owner-controlled GBP account access and verification; no profile has been created or edited.

No merge or production deployment has been performed. The SEO changes remain on the dedicated branch and draft PR.


## Round 5 — Search Console 404 remediation (2026-12-10)

Owner supplied the Search Console “Not found (404)” Examples screenshot. It lists exactly five URLs:

1. `http://www.abrarit.com/index.htm`
2. `http://www.abrarit.com/index.jsp`
3. `https://www.abrarit.com/services`
4. `https://www.abrarit.com/services/software-solution`
5. `https://www.abrarit.com/careers`

Repository review found the corresponding canonical content pages:
- `/` (homepage)
- `services.html`
- `software-development-company-bangladesh.html`
- `careers.html`

Implemented on the SEO branch:
- Added permanent redirects for the five legacy paths in `.htaccess`.
- Added matching permanent redirects in `vercel.json` to keep supported deployment configurations aligned.
- Added a canonical-host redirect from `www.abrarit.com` to `https://abrarit.com` in `.htaccess`, consistent with the site's non-www canonical URLs.
- Redirect destinations are direct, relevant equivalents; no redirects point to unrelated pages.
- No sitemap entries were added for legacy URLs.

Validation and deployment notes:
- Confirmed all four destination resources exist in the repository tree.
- Confirmed the five exact path rules and destination mappings are present in both deployment configurations.
- Live HTTP response/redirect-chain testing could not be performed from this environment. After deploying this branch, test each original URL and confirm it returns a single 301 to the intended canonical destination, then use Search Console “Validate fix”.
- The current Search Console report is dated 2026-12-07. Google may take time to recrawl and update the issue count.
- No merge or production deployment has been performed; all changes remain on `seo/audit-implementation-dec-2026`.


## Round 7 — Search Console indexing review (owner screenshots, 2026-12-10)

### Crawled — currently not indexed (2 URLs)
1. `https://abrarit.com/blog-ecommerce-website-cost-bangladesh.html` — last crawled 2026-12-09.
2. `https://abrarit.com/blog-website-design-cost-bangladesh.html` — last crawled 2026-12-09.

Repository review on `main` confirms:
- Both HTML files exist.
- Each page has a unique, self-referencing HTTPS canonical URL.
- Each page has a distinct title, meta description, and one matching H1.
- Both URLs are already included in `sitemap.xml` (lastmod 2026-12-08).
- Approximate extracted body lengths are 977 words and 703 words respectively.
- Both pages include links to relevant service pages, related blog posts, and contact page.

Assessment:
- These pages were only crawled one day before the supplied Search Console screenshot and were added to the sitemap two days before that crawl. The current evidence does not show a technical indexing defect. Do not change canonical tags or create redirects for these URLs.
- Recommended next step: use URL Inspection for each exact canonical URL and click “Request indexing” once per URL. Then allow Google time to process. Recheck after recrawl; if still excluded, inspect rendered content, duplication, and internal link discovery before changing content.

### Page with redirect (2 URLs)
1. `http://www.abrarit.com/` — last crawled 2026-11-30.
2. `http://abrarit.com/` — last crawled 2026-11-26.

Assessment:
- These are HTTP homepage variants. The intended canonical is `https://abrarit.com/`.
- The live cPanel redirect test for the five 404 URLs was owner-confirmed successful; the site's .htaccess contains www-to-non-www and HTTP-to-HTTPS rules.
- These two Search Console entries are expected alternate HTTP URLs, not errors requiring redirect-to-content changes. Keep them out of the sitemap and retain the HTTPS homepage as the canonical URL.
- No additional redirect rules are required based on these two examples.

Owner screenshots show the Search Console report last updated 2026-12-07. No further validation action is required for the two intentional HTTP variants.
