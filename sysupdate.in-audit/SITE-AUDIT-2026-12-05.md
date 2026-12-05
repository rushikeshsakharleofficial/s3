# Full-site SEO audit: sysupdate.in (re-audit, 2026-12-05)

Scope: all 18 URLs in the sitemaps (7 posts, 7 pages, 3 category archives, plus the homepage), fetched live. This supersedes the earlier sampled audits for anything marked "fixed" below. **Estimated health score: 76/100** (up from about 68; Core Web Vitals, GSC and backlinks were not measured).

## Fixed since the first audit (verified live today)
| Earlier finding | Now |
|---|---|
| `http://` returned 200 | 301 to HTTPS |
| Pages about 460–480 KB with about 390 KB inline CSS | 58–79 KB per page; homepage inline CSS 0 |
| 404 body 449 KB | 60 KB |
| Homepage had no `og:image` | present |
| Homepage canonical had no trailing slash | `https://sysupdate.in/` |
| Organization URL trailing space, no logo or `sameAs` | url fixed, logo set, Instagram and YouTube `sameAs` |
| Homepage WebPage named after a post | now "SysUpdate" |

## Still open

### High
1. **Date contradiction on posts.** Visible `<time datetime="2026-11-30">` on all 7 posts, but schema `datePublished` is 2026-12-05 (for example 03:52 for the WordPress post, 07:47 for the two newest). Make both the same real publish date. I can't tell which is correct, so this is `TO CONFIRM`.
2. **Sitemap URL inconsistency.** robots.txt names `/sitemap_index.xml` (200). `/sitemap.xml` still redirects to `/wp-sitemap.xml`, the core WordPress sitemap. Disable the core one or point everything to a single URL, then submit it in Search Console and Bing.
3. **All 7 posts sit in "Uncategorized".** The two category archives you meant to use (`/category/linux/`, `/category/security/`) hold 2 or fewer posts and only 39–79 words of text. `/category/uncategorized/` is indexable, has no meta description and a 25-character title. Re-categorise the posts, and set `noindex` on Uncategorized (or delete it).

### Medium
4. **Two titles are too long for SERPs.** Docker Compose post: 83 characters ("Docker Compose Up but App Not Reachable? Four Checks Before You Rebuild - SysUpdate"); journalctl post: 70. Aim for 60 or fewer, for example "Docker Compose App Not Reachable? 4 Checks Before Rebuild".
5. **Thin hub and trust pages.** `/services/` 150 words, `/about/` 199, `/contact/` 168, categories 39–180. `/about/` and `/services/` are your main E-E-A-T pages: add real author experience, what you do, and a clear contact path. Legal pages (about 470, 250, 170, 200 words) are fine to keep but give them descriptive titles (they are 22–28 characters now, e.g. "Disclaimer").
6. **Short post length.** Posts range 457–1,046 words. Xbox CLI (457) and the open-ports guide (577) are thinnest. Not a problem per se; compare them to what ranks for their queries before expanding.
7. **Internal linking.** The WordPress post links to only one sibling post in its body. Cross-link the series (SSH hardening, open ports, journalctl, Docker Compose troubleshooting) with descriptive anchors.
8. **Off-topic fit.** "Xbox CLI Explained" sits outside the Linux/sysadmin focus the homepage promises. Keep it, but don't let it set the pattern.

### Low
9. No `llms.txt` (optional; Google ignores it).
10. No visible author byline on posts (the byline selector returned only the label "Name"); the Person schema exists. Confirm that a name and link are visible.

## Verified good
Single H1 on every page; unique titles and descriptions (except Uncategorized); self-canonical on all 18 URLs; `robots` is `index, follow`; no images missing alt; Article, Breadcrumb, Organization and Person schema present; all pages return 200 in 1.2–1.8 s uncached on first fetch.

## Score (estimate)
Technical 82, Content 70, On-page 78, Schema 80, Performance 75, AI readiness 60, Images 90 → weighted **75.7 ≈ 76**.

## Not measured
Core Web Vitals field data, indexation, rankings and backlinks (no Google, Moz or Bing credentials); keyword demand and competitor SERPs; mobile screenshots.

## Next steps (priority order)
1. Align the post dates (item 1), then re-run the Rich Results Test on one post.
2. Re-categorise posts, `noindex` Uncategorized, and give the Linux/Security categories intro text of about 100–150 words.
3. Single sitemap URL, submit to Search Console and Bing.
4. Shorten the two long titles.
5. Expand `/about/` and `/services/`, and add contextual internal links.
6. Connect Search Console, then re-run `/seo google` for real CWV and indexing data. Recheck on 2027-01-04.
