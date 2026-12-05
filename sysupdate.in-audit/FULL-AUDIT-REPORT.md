# SEO audit: install-wordpress-docker-ubuntu (sysupdate.in)

Audited 2026-12-05: `https://sysupdate.in/install-wordpress-docker-ubuntu/` plus the site-level signals from `../sysupdate-seo-audit/SEO-AUDIT.md`. Raw fetch is in `raw/`.

## Verdict
The page is a sound, well-structured tutorial (1,046 words in `<main>`, 7 code blocks, 4 numbered H2 steps plus troubleshooting, descriptive alt text, a unique title and description, a self-canonical and Article schema). Its ranking ceiling is capped by site-level problems (no HTTP→HTTPS redirect, ~480 KB HTML), a date contradiction between the visible byline and the schema, and a very small site (5 posts). **Estimated health score: 68/100** (estimate only; no field data, so the Performance score rests on HTML weight alone).

## Coverage and limits
| Not run | Why |
|---|---|
| Core Web Vitals field data, GSC indexation, backlinks | No Google, Moz or Bing credentials in this session |
| Keyword volumes, SERP competitor snapshot | No paid keyword data; I did not invent numbers |
| Visual / mobile screenshots | Not captured |
| Full-site crawl | Not run; the 5 posts and 7 pages come from the sitemap |
| Subagents | Run inline instead of spawning the 10+ specialists |

## Score breakdown (estimated)
| Category | Weight | Score | Contribution |
|---|---|---|---|
| Technical SEO | 22 | 60 | 13.2 |
| Content quality | 23 | 78 | 17.9 |
| On-page SEO | 20 | 80 | 16.0 |
| Schema | 10 | 65 | 6.5 |
| Performance | 10 | 40 | 4.0 |
| AI search readiness | 10 | 60 | 6.0 |
| Images | 5 | 85 | 4.3 |
| **Total** | | | **67.9 → 68** |

## Findings

### Critical
- **No HTTPS redirect.** `http://sysupdate.in/` returns 200 (verified earlier). The page can be indexed under two protocols. Fix: `.htaccess` rule in `SEO-AUDIT.md` item 1.

### High
- **Date contradiction.** Visible byline and `<time datetime>` say **2026-11-30**; the Article and WebPage schema say `datePublished` **2026-12-05T03:52** and `dateModified` 2026-12-05T04:10. Google can flag the mismatch and may pick the wrong date for the snippet. Fix: make them the same value. If the post was first published on Nov 30, set the schema from the post's real publish date (Post → Publish date in WordPress), and show "Updated" with the modified date.
- **Page weight.** 482 KB HTML, of which about 396 KB is inline `<style>`; 2.2 s total and 1.1 s TTFB on a cache hit. Fix: LiteSpeed critical CSS and combine/minify; find which plugin or theme emits the 12 inline style blocks.
- **Schema gaps.** Organization `url` is `"https://sysupdate.in/ "` (trailing space), no `sameAs`, `logo` is a string. The Article has `wordCount: 823` against 1,046 words in `<main>`, which is a minor mismatch. The Person author node has a Gravatar image only; there is no `sameAs` or `jobTitle`, which weakens author E-E-A-T.

### Medium
- **Author and trust signals.** A tutorial on server setup benefits from visible experience evidence: tested-on versions (Ubuntu 24.04.x, Docker Engine, Compose v2, WordPress and MariaDB tags), a last-tested date, and a link to the author page. Add a short "Tested on" line.
- **Internal linking is thin.** The body links only to Docker and Docker Hub docs; related-post cards sit in "Keep reading". Add 2–3 contextual links in the text to `/harden-ssh-linux-server/` (the page uses an SSH tunnel) and `/check-open-ports-linux-ss-nmap/` (verifying that no public ports are open).
- **"Uncategorized" category** is linked from the post pill and is a thin, low-value archive. Assign a real category (Linux) and remove the empty one from the front end.
- **Title and H1 are identical** (`Install WordPress on Ubuntu 24.04 with Docker Compose`, 51 chars). Fine, but there is room for a differentiator: "…: Private Setup with SSH Tunnel" would match the page's actual angle and long-tail queries. Optional.
- **Parameterised login URL** `/?sug_login=google&sug_r=…` is `nofollow` but appears in markup on every post. Add `Disallow: /*?sug_login=` to robots.txt to avoid crawl waste.
- **Lazy-load plugin** uses `data:` GIF placeholders on all 7 images, including the 1200×675 cover. If that cover is the LCP element, it is delayed until the JS runs. Exclude it from lazy-load.

### Low
- Footer credit "Website security powered by MilesWeb" is a sitewide external followed link to the hosting provider. Mark it `rel="nofollow noopener"` unless you want to pass equity.
- Decorative 64×64 image has `alt=""`, which is correct.
- No `llms.txt` (optional).

## What works
Unique, accurate meta description (150 chars); the answer-first Article `description` ("To install WordPress on Ubuntu 24.04 with Docker Compose, run…") is good for AI summaries; code blocks and a diagram with alt text; BreadcrumbList present; `og:image`/`twitter:image` set; canonical self-references with the slash.

## Top fixes
1. HTTP→HTTPS 301 (server).
2. Align the visible date and the schema dates (CMS).
3. Fix Organization/Person schema in SureRank, with real `sameAs` URLs (not invented).
4. Critical CSS and lazy-load exclusion for the cover image.
5. Add 2–3 in-body internal links and a "Tested on" line.

No `fixes/` kit generated: nothing needed JSON-LD that I could verify; the real author profile URLs and the true publish date are needed first (`TO CONFIRM`).
