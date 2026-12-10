# Abrar IT — Keyword Research & Page Map

Date: 2026-11-27

**A note on methodology:** I don't have access to a paid keyword-volume tool (Ahrefs/SEMrush/Google Keyword Planner) from inside this session — that needs a Google Ads account, which only you can set up. The keywords below are chosen using standard SEO judgment: real search *patterns* people use for this type of business (service + location, service + "company"/"agency"/"cost", problem-based searches), matched to what Abrar IT actually offers. **Once you have Google Search Console running for a few weeks (Phase 1 of SEO.md), the "Performance" report will show your *actual* query data** — I'd then revisit this map and double down on whatever is already getting impressions.

## Keyword tiers

- **Primary** — the main keyword each page is built to rank for (used in title, H1, meta description)
- **Secondary** — supporting phrases used naturally in body copy and headings
- **Intent** — what the searcher wants (helps judge if a page is the right match)

## Page map

| Page | Primary keyword | Secondary keywords | Intent |
|---|---|---|---|
| `index.html` | digital agency in Dhaka | digital agency in Bangladesh, IT agency Dhaka, premium digital agency | Brand/navigational + local commercial |
| `about.html` | Abrar IT digital agency Dhaka | digital agency story Bangladesh, Md. Ashraful Islam Abrar IT | Trust/research — evaluating the company |
| `services.html` | digital services Bangladesh | web design marketing software Bangladesh, IT services Dhaka | Commercial — comparing full offering |
| `web-design-bangladesh.html` | website design company in Bangladesh | web design Dhaka, website design cost Bangladesh, business website design | Commercial — ready to hire |
| `digital-marketing-agency-bangladesh.html` | digital marketing agency in Bangladesh | Facebook ads agency Dhaka, SEO agency Bangladesh, social media marketing Bangladesh | Commercial — ready to hire |
| `graphic-design-agency-bangladesh.html` | graphic design agency in Bangladesh | logo design Bangladesh, branding agency Dhaka, brand identity design | Commercial — ready to hire |
| `software-development-company-bangladesh.html` | software development company in Bangladesh | custom software Dhaka, web application development Bangladesh, e-commerce development | Commercial — ready to hire |
| `motion-graphics-bangladesh.html` | motion graphics services in Bangladesh | animated video Dhaka, logo animation Bangladesh, explainer video agency | Commercial, niche |
| `video-editing-services-bangladesh.html` | video editing services in Bangladesh | reels editing Dhaka, ad video editing Bangladesh | Commercial, niche |
| `content-writing-services-bangladesh.html` | content writing services in Bangladesh | SEO content writer Dhaka, website copywriting Bangladesh | Commercial, niche |
| `email-sms-marketing-bangladesh.html` | email and SMS marketing Bangladesh | email automation agency Dhaka, e-commerce email marketing | Commercial, niche |
| `portfolio.html` | web design portfolio Bangladesh | digital agency work examples, Abrar IT clients | Research/validation before hiring |
| `blog.html` + posts | *(each post targets its own long-tail keyword — see below)* | — | Informational — top of funnel |
| `careers.html` | digital agency jobs in Bangladesh | IT jobs Dhaka, work at Abrar IT | Recruitment |
| `contact.html` | contact digital agency Dhaka | Abrar IT phone number, Abrar IT email | Navigational — ready to reach out |

## Blog post keyword targets (already live)

| Post | Long-tail keyword targeted |
|---|---|
| `blog-rebrand-signs.html` | signs it's time to rebrand / when to rebrand a business |
| `blog-website-speed-conversions.html` | website speed and conversions / why is my website slow |
| `blog-facebook-ads-2026.html` | facebook ads strategy 2026 / what works on facebook ads now |
| `blog-custom-software-vs-off-the-shelf.html` | custom software vs off the shelf / should I build custom software |
| `blog-website-copywriting-tips.html` | how to write website copy that converts |
| `blog-email-flows-ecommerce.html` | email flows for ecommerce / automated email sequences |

## Why "Bangladesh" / "Dhaka" everywhere

Abrar IT is a local service business, not a global SaaS product — the overwhelming majority of realistic buyers are searching with a location qualifier ("website design **company in Bangladesh**", not just "website design"). Competing for the bare keyword against global agencies with years of domain authority is a losing fight; competing for the localized version is winnable and matches exactly who you actually serve. This is also precisely what the `areaServed` and `PostalAddress` schema markup reinforces for Google and AI systems.

## Gaps / backlog (not done — needs real data or your input)

- **Actual search volume and difficulty** per keyword — only available once Search Console has data, or via a paid tool (Ahrefs/SEMrush/Ubersuggest) you'd need to subscribe to.
- **Competitor keyword gap analysis** — would need either a paid tool or you naming 2-3 specific competitor websites for me to manually review.
- **City-specific variants** (e.g. "website design Chattogram", "digital marketing Sylhet") — only worth building once you know which cities your actual leads come from.

---

## Update 2026-12-08: first data-backed review

**Sources:** Search Console queries (28 days to 2026-12-06) and a manual look at live Google results. No paid volume tool was available, so search volumes are still unknown and the ranking below is by realistic winnability, not volume.

### What Search Console shows so far (very small sample)

| Query | Impressions | Note |
|---|---|---|
| abrar it | 5 | Brand search, only click source besides motion graphics |
| digital marketing agency | 5 | Broad and highly competitive |
| ecommerce email flows | 3 | Blog post exists, average position about 30 |
| e-commerce email flows | 2 | Same topic, spelling variant |
| content writing services | 2 | Service page exists |
| it agency in dhaka | 2 | Local intent, no dedicated page |
| motion graphics service | 1 (1 click) | Service page exists |
| graphic agency | 1 | |

### Competitive read of the target SERPs

- **web design company in Dhaka / Bangladesh:** results are dominated by directory listings (Clutch category pages). A single agency page is unlikely to reach page 1 soon. Realistic route: Google Business Profile (local pack) plus reviews, and long-tail pages.
- **ecommerce website price in Bangladesh:** results mix marketplace listings (BDStall) with agency blog posts (e.g. thezoomit, serverbd). Agency blogs do rank here, so a good guide is winnable. **Blog published 2026-12-08:** `blog-ecommerce-website-cost-bangladesh.html`.

### Priority list (most winnable first)

1. ecommerce website price / cost in Bangladesh: done (blog), then support with internal links from web design and portfolio pages.
2. website design cost / price in Bangladesh: covered by the web design FAQ; give it its own guide next.
3. Long-tail local service pages: "website design price in Dhaka", "logo design price in Bangladesh", "Facebook ads agency in Dhaka".
4. Email marketing long-tail: improve `blog-email-flows-ecommerce.html` (position about 30) with a clearer title, FAQ and internal links.
5. "it agency in Dhaka" / "digital agency in Dhaka": needs GBP verified plus a Dhaka-focused page.
6. Brand terms ("Abrar IT"): will grow with GBP, reviews and external profiles.

### Not claimed
No volume, difficulty or ranking promises. Re-check this list against Search Console each week.


## Round 8 — Service landing page content and conversion audit (2026-12-10)

Reviewed the current live-branch source for:
- `digital-marketing-agency-bangladesh.html`
- `content-writing-services-bangladesh.html`
- `graphic-design-agency-bangladesh.html`

### Findings grounded in current page copy
- All three pages have unique title, meta description, canonical URL, and one H1.
- Digital marketing page: approximately 594 extracted main-content words. Communicates Facebook/Instagram, Google Ads and SEO; outlines strategy, creative/campaign setup, optimization and reporting. CTA and portfolio links present.
- Content writing page: approximately 551 words. Communicates website copy, SEO blogs, product descriptions and Bangla/English capability. CTA and portfolio links present.
- Graphic design page: approximately 920 words. Covers logos, brand identity, social creatives, print/packaging and remote workflow for Dhaka and Bangladesh. CTA and portfolio links present.
- All three pages currently use navigation links to the generic `services.html#...` anchors for their own service category. The page-specific navigation item should point to its dedicated landing page, while the generic Services overview remains available as a separate menu item.

### Change prepared
- Updated the current service's own navigation link on each of the three pages to point to its dedicated landing page rather than the generic services anchor.
- No prices, client outcomes, reviews, service promises, or project metrics were invented or changed.
- No new city landing pages or repetitive keyword paragraphs added.

### Further recommendations (not implemented pending real evidence)
- Add real campaign/creative/content examples to each page with client permission and clear attribution.
- Replace generic claims such as “measurable sales” or “rank on Google” with specific deliverables and reporting details only after Abrar IT confirms its actual operating process.
- Add a concise, accurate service scope / starting-price explanation only after confirming the current offer and exclusions.
- Measure CTA clicks and WhatsApp leads before judging conversion improvements; Search Console alone does not report lead conversions.

### Search Console data context
- The supplied last-28-day export is a low-volume sample. Digital marketing has 5 impressions, content writing queries include a 3-impression phrase at average position 6.33, and graphic design phrase has 1 impression. These are directional signals only, not stable ranking or demand estimates.
