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
   - `og-banner.jpg` (1200×630) — the social share preview card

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


## Round 6 — Content writing search snippet refinement (2026-12-10)

- Reviewed the live Google Search Console Performance report for the 3-month view (last update shown: 3 hours ago; chart currently displays data through 2026-12-07).
- Search query evidence: “content writing services” recorded 3 impressions, 0 clicks, average position 6.3; “content writing services bangladesh” recorded 1 impression, 0 clicks, average position 59; “best content writer in bangladesh” recorded 1 impression, 0 clicks, average position 42; “article writing provider company in bangladesh” recorded 1 impression, 0 clicks, average position 66; “content writing expert in bangladesh” recorded 1 impression, 0 clicks, average position 86.
- These are very small impression counts, so they are directional signals only, not stable ranking or demand estimates. The property totals shown in the same report were 7 clicks, 128 impressions, 5.5% CTR and average position 14.5.
- Refined the content-writing landing page meta description and matching Open Graph, Twitter and Service schema descriptions to clearly state the existing service types (website copy, SEO blog posts and product descriptions), Bangla/English availability, Bangladesh relevance and the already-published starting price of ৳300.
- Left the page title, canonical, visible page copy, pricing, offer markup and page structure unchanged. No new service claims or pricing were introduced.
- Recheck Search Console after Google recrawls the page; compare impressions and CTR over a sufficiently larger period before making further changes.

This change is on a dedicated draft PR branch only. It has not been merged or deployed to production.


## Conflict-resolved SEO batch — 2026-12-10

Applied to the current `main` baseline after reviewing the original draft changes:

- Accessibility follow-up: improved secondary-text contrast token, adjusted gold text/icon token, and set small buttons, primary navigation links and dropdown links to a 44px minimum height. The prior owner-provided Lighthouse snapshot was Performance 99, Accessibility 87, Best Practices 100 and SEO 100; a fresh Lighthouse run is still required to verify the effect.
- Search Console indexing review: the two recently crawled blog URLs were requested for indexing by the owner and subsequently showed “URL is on Google” / “Page is indexed” in URL Inspection. The Pages report may lag. HTTP homepage variants remain intentional redirects to the HTTPS non-www canonical.
- Digital Marketing snippet: updated meta, Open Graph and Twitter descriptions to describe the page's existing Facebook/Instagram ads, Google Ads, SEO and campaign optimization services. Title and visible content remain unchanged.
- Email & SMS cluster: refined service/blog descriptions across meta, Open Graph, Twitter and relevant JSON-LD; added a contextual two-way service-guide connection.
- Internal links: blog articles now link directly to relevant dedicated landing pages for software development, digital marketing, email/SMS marketing and web design. The Content Writing and Graphic Design dropdown entries on their own service pages now point to their dedicated landing pages.
- No client outcomes, reviews, search volumes, new prices or ranking guarantees were invented.

Validation boundary: source-level link and metadata checks are required before merge; after deployment, re-run mobile and desktop PageSpeed and monitor Search Console after Google recrawls the affected URLs. Search Console samples are low-volume and directional only.


## Weekly run — 2026-12-27

- Search Console and Business Profile checks were not possible this run (no browser access in the scheduled cloud session).
- Added `web-design-company-dhaka.html` (Dhaka web design page; only facts already on the site: ৳20,000 / ৳30,000 packages, 5-7 day timeline, existing portfolio clients).
- Internal links added from `web-design-bangladesh.html`, `it-agency-dhaka.html` and the shared footer; sitemap and lastmod updated.
- Request indexing (owner/browser step): `/web-design-company-dhaka.html`, `/web-design-bangladesh.html`, `/it-agency-dhaka.html`.


## Weekly run — 2026-12-28

- Search Console and Business Profile checks were not possible again (no browser access in the scheduled cloud session). No new metrics recorded.
- Added `facebook-ads-agency-dhaka.html` (Facebook & Instagram ads, Dhaka). Only facts already on the site: packages from ৳2,000/month, 1-2 week initial data, in-house creative, cost-per-lead and ROAS reporting. No new prices or ranking promises.
- Internal links added from `digital-marketing-agency-bangladesh.html` and `it-agency-dhaka.html`; sitemap and lastmod updated. All JSON-LD blocks parse, sections/divs balance, no broken internal links. Live and in sitemap confirmed.
- Request indexing (owner/browser step): `/facebook-ads-agency-dhaka.html`, `/digital-marketing-agency-bangladesh.html`, `/it-agency-dhaka.html`, plus last week's `/web-design-company-dhaka.html`, `/web-design-bangladesh.html`.


## Owner session — 2026-12-28

- `web-design-company-dhaka.html` is permanently redirected to `web-design-bangladesh.html` by `.htaccess` (merge decided 2026-12-19). The 2026-12-27 weekly run re-created it, so it was unreachable. Removed the file, its footer/sitemap entries and links; `web-design-bangladesh.html` keeps the "Web Design Company in Dhaka" title. **Do not create a separate Dhaka web design page again.**
- Master plan (keyword map per service + weekly work list) is section 9 of the SEO plan Doc. Bangla service pages so far: website-design-dhaka-bangla, motion-graphics-bangla, video-editing-bangla. Next on the list: Bangla graphic design and e-commerce pages; blog "মোশন গ্রাফিক্স ভিডিও বানাতে কত টাকা লাগে".
- 2026-12-28: Google results showed the old Nov 27 gradient "A" icon (not the real logo). Favicon set rebuilt from the real orange swoosh A (logo.png), tighter crop, 16/32/48/96/144/192/512 + favicon.ico, ?v=3 on every page, manifest and Organization logo. Keep the swoosh A as the only favicon.


## Daily run — 2026-12-29

- Search Console, Business Profile and the Doc checkbox step were not possible (no browser in the scheduled cloud session; Doc read only). No new metrics recorded.
- This week's Claude list (Bangla motion graphics + video editing pages) was already done. Strengthened internal linking: the Bangla pages `/website-design-dhaka-bangla.html`, `/motion-graphics-bangla.html`, `/video-editing-bangla.html` had almost no inbound links, so the shared footer Services list on 37 pages now links to each (Bangla anchor text, next to its English sibling).
- All JSON-LD parses, ul/li/div/section balanced, link targets exist. Next on list (Jan 4-10): Bangla graphic design + e-commerce pages; blog on motion graphics cost.
- Request indexing (owner/browser step): `/video-editing-bangla.html`, `/motion-graphics-bangla.html`, `/website-design-dhaka-bangla.html`, `/` (footer changed).


## Daily run — 2026-12-30

- Search Console, Business Profile checks were not possible (no browser in the scheduled cloud session). No new metrics recorded.
- Week Dec 28 – Jan 3 Claude items were already done, so did the weekly new blog early (also the Jan 4-10 list item): `blog-motion-graphics-video-koto-taka.html` ("মোশন গ্রাফিক্স ভিডিও বানাতে কত টাকা লাগে?"). Only prices already on the site (Basic ৳2,000 from, Premium ৳5,000, Business ৳10,000; 2-4 days delivery). Added BlogPosting + FAQPage + Breadcrumb JSON-LD, blog.html card, sitemap, llms.txt, inbound links from `motion-graphics-bangla.html` and `motion-graphics-bangladesh.html`; the blog links to the logo cost blog, video-editing-bangla and the motion pages.
- All JSON-LD parses, tags balanced, link targets exist.
- Request indexing (owner/browser step): `/blog-motion-graphics-video-koto-taka.html`, `/motion-graphics-bangla.html`, `/motion-graphics-bangladesh.html`, `/blog.html`.
- 2026-12-30: Bangla pages graphic-design-bangla.html (৳500 / logo ৳1,000) and ecommerce-website-bangla.html (৳20,000 / ৳30,000), facts only from the English pages; footer links on 40 pages, links from the English pages, logo page, Bangla e-commerce blog and Bangla web design page; sitemap 71 URLs.
- 2026-12-30: keyword research extended (SEO plan Doc section 10). New Bangla page digital-marketing-bangla.html (digital marketing + Facebook ads, ৳2,000/month from English pages); footer links on 41 pages, linked from both English marketing pages and the Bangla Facebook blog; sitemap 72.


## Daily run — 2026-12-31

- Search Console, Business Profile checks and the Doc checkbox step were not possible (no browser in the scheduled cloud session; Doc read only). No new metrics recorded.
- Weeks Dec 28 – Jan 10 Claude items were already done, so did the Jan 11-17 blog early: `blog-video-editing-koto-taka.html` ("ভিডিও এডিটিং করাতে কত টাকা লাগে?"). Only facts already on the site (from ৳1,000 per video, 2-3 days for small videos, colour/sound/captions included, monthly packages). BlogPosting + FAQPage + Breadcrumb JSON-LD, blog.html card, sitemap (73 URLs), llms.txt, inbound links from `video-editing-bangla.html` and `video-editing-services-bangladesh.html`; it links to the motion graphics cost blog and motion-graphics-bangla.
- Request indexing (owner/browser step): `/blog-video-editing-koto-taka.html`, `/video-editing-bangla.html`, `/video-editing-services-bangladesh.html`, `/blog.html`, plus the 2026-12-30 pages not yet requested: `/graphic-design-bangla.html`, `/ecommerce-website-bangla.html`, `/digital-marketing-bangla.html`.
- Push to main succeeded; live fetch could not be confirmed this run (site blocked for the cloud session network and web fetch permission not granted). Check the page after deploy.


## Daily run — 2027-01-01

- Search Console, Business Profile checks were not possible (no browser in the scheduled cloud session; Doc read only, checkbox not ticked). No new metrics recorded.
- Weeks up to Jan 10 were already done, so did another Jan 11-17 item early: blog `blog-facebook-post-design-keno-dorkar.html` ("ফেসবুক পোস্ট ডিজাইন কেন দরকার?"). Only facts already on the site (graphic design from ৳500, logo ৳1,000). BlogPosting + FAQPage + Breadcrumb JSON-LD, blog.html card, sitemap (75 URLs), llms.txt, inbound links from `graphic-design-bangla.html` and `graphic-design-agency-bangladesh.html`; links to the logo blog, video-editing blog, portfolio and digital-marketing-bangla.
- All JSON-LD parses, tags balanced, link targets exist.
- Request indexing (owner/browser step): `/blog-facebook-post-design-keno-dorkar.html`, `/blog.html`, `/graphic-design-bangla.html`, `/graphic-design-agency-bangladesh.html`.
- Still open for next runs: Jan 11-17 internal-link + page-speed audit; Jan 18-24 portfolio keyword pages, YouTube/Facebook title text, blog on Facebook page boost cost.
- 2027-01-01: owner decision: the footer Services list shows only the main English services. The six Bangla (বাংলা) links were removed from every footer. Do not add Bangla pages to the footer again; link them from related service pages and blog articles instead. The Bangla pages stay live and in the sitemap.


## Daily run — 2027-01-02

- Search Console, Business Profile and the Doc checkbox step were not possible (no browser in the scheduled cloud session; Doc read only). No new metrics recorded.
- Jan 11-17 internal-link / page-speed audit (done early): 76 pages, all JSON-LD parses, no missing alt or image width/height. Found and fixed one corrupted link in `project-woodelle.html` (nav "Dwoodellepment" text and a href to a non-existent `software-dwoodellepment-company-bangladesh.html`; now `software-development-company-bangladesh.html`). Added Woodelle to the project list on `ecommerce-website-development-bangladesh.html` (it had only 2 inbound links).
- Page speed note: 18 portfolio `-full`/`-full-m` .webp images are 300-550 KB (rising-sun-power-full 551 KB, evelo-full 499 KB, eshop-bd-full 473 KB). They sit on project pages; recompressing them is the next speed win. `blog-post.html` is a noindex CMS template (0 inbound, correct).
- Request indexing (owner/browser step): `/project-woodelle.html`, `/ecommerce-website-development-bangladesh.html`.
