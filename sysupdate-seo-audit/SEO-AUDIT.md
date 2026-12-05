# sysupdate.in SEO audit (2026-12-05)

Scope: homepage, one post (`/harden-ssh-linux-server/`), robots.txt, sitemaps, redirects, 404 behaviour. Stack: WordPress + LiteSpeed + SureRank + Site Kit + SureCookie. The repo at `/home/user/s3` is an unrelated S3 uploader plugin, so none of this can be applied from here. Every fix below is for wp-admin or the server config.

## What is already good
- HTTPS with HSTS, security headers, `www` 301s to the apex, LiteSpeed cache hits.
- Sitemap index lists 5 posts, 7 pages and 2 categories. robots.txt declares it.
- Homepage title (68 chars) and description (143 chars) are well-formed.
- Post pages have a unique title and description, `og:image`, a self-referencing canonical, a BreadcrumbList and Article schema with dates.
- All 12 homepage images have alt text and width/height attributes.

## Findings

| # | Priority | Finding | Evidence |
|---|---|---|---|
| 1 | **Critical** | `http://sysupdate.in/` returns 200 with no redirect to HTTPS. This splits signals across two protocols and allows duplicate indexing. | `curl -I http://sysupdate.in/` returns `200 OK`. The `www` host does redirect, but only over HTTPS. |
| 2 | **High** | Pages are about 450–470 KB of HTML, mostly inline CSS. This hurts LCP and crawl efficiency. | Homepage is 459 KB with 387 KB of inline `<style>` across 12 blocks. The post is 469 KB and takes 2.3 s. |
| 3 | **High** | Soft-404 weight and cache: unknown URLs return a real 404 but with a 449 KB body, and `cache-control: no-store`. Every bot hit on a dead URL costs a full render. | `/nope-xyz/` returns 404 with 449,489 bytes. |
| 4 | **High** | Homepage has no `og:image` or `twitter:image`. Shared links get no preview card, although `twitter:card` is set to `summary_large_image`. | Absent from the homepage `<meta>` list. Post pages have it. |
| 5 | **High** | Homepage schema is wrong. The `WebPage` node is named "Linux Disk Full? How to Find and Free Up Space" (the first post), not the site. The Organization `url` is `"https://sysupdate.in/ "` with a trailing space, `logo` is a bare string instead of an `ImageObject`, and there is no `sameAs`. | Homepage JSON-LD. |
| 6 | **Medium** | Homepage canonical and `og:url` are `https://sysupdate.in` with no trailing slash, while the sitemap, schema and posts use the slash form. | `<link rel="canonical" href="https://sysupdate.in">`. |
| 7 | **Medium** | Sitemap URL is inconsistent: robots.txt points to `/sitemap_index.xml`. `/sitemap.xml` 301s to `/wp-sitemap.xml`, which is a SureRank index. Pick one canonical sitemap URL and make all three agree. | Redirect chain observed. |
| 8 | **Medium** | The homepage has a single H1 ("Linux, explained like a runbook.") that carries no keyword. The H2 "Linux Disk Full? …" is a post title promoted to a section heading, and the post cards are H3s. | Heading outline. |
| 9 | **Medium** | Thin site depth: 5 posts and 2 categories. Pages in the sitemap (privacy, terms, cookie, disclaimer) dilute it. | Sitemap contents. |
| 10 | **Medium** | Six homepage images lack native `loading="lazy"`. They use a JS lazy-load plugin, which delays the LCP image if the hero image is lazy-loaded. | `data-lazyloaded` placeholders on the logo and the first post card. |
| 11 | **Low** | `llms.txt` is missing. It is optional and Google ignores it. Add it only if you want AI-agent discovery. | `/llms.txt` returns 404. |
| 12 | **Low** | The `robots.txt` Sitemap line uses a different URL than the one that actually serves (see #7). No AI-crawler policy is stated. | robots.txt contents. |

## Ready-to-paste fixes

**1. Force HTTPS** (`.htaccess`, above the WordPress block; LiteSpeed reads it):
```apache
RewriteEngine On
RewriteCond %{HTTPS} !=on
RewriteCond %{HTTP:X-Forwarded-Proto} !https
RewriteRule ^(.*)$ https://sysupdate.in/$1 [R=301,L]
```
Also set WordPress Address and Site Address to `https://sysupdate.in` under Settings → General. Verify with `curl -I http://sysupdate.in/`.

**2. Cut HTML weight.** In LiteSpeed Cache → Page Optimization, enable CSS Minify, Combine, and Generate Critical CSS (with CSS Async Load), then check which plugin or theme prints 387 KB of inline CSS. It is probably the block-theme global styles or a page-builder dump. Target: under 100 KB of HTML.

**3. Lighter 404.** Add a minimal `404.php` that does not load the full homepage template. Cache 404s with LiteSpeed's "Cache 404" option (TTL 3600).

**4. Homepage `og:image`.** In SureRank → Social, set a default share image (1200×630), or set one on the front page. Example: use the site logo composed on a 1200×630 card.

**5. Homepage schema.** In SureRank → Schema, edit the front page node:
```json
{"@type":"WebPage","@id":"https://sysupdate.in/#webpage","url":"https://sysupdate.in/","name":"SysUpdate - Linux and Sysadmin Guides, Tutorials and Security Tips","isPartOf":{"@id":"https://sysupdate.in/#website"}}
```
Fix the Organization to `"url":"https://sysupdate.in/"`, `"logo":{"@type":"ImageObject","url":"https://sysupdate.in/wp-content/uploads/2026/11/sysupdate-favicon.png"}`, and add `"sameAs":[…your GitHub/LinkedIn/X profiles…]`. I did not invent profile URLs; add the real ones.

**6. Canonical.** Set the homepage canonical to `https://sysupdate.in/` in SureRank (Settings → General, or the page's SEO panel).

**7. Sitemap.** Disable the core WordPress sitemap (`add_filter('wp_sitemaps_enabled','__return_false');`) so only SureRank serves one. Update robots.txt to the URL that returns 200 directly, and submit it in Google Search Console and Bing Webmaster Tools.

**8. Homepage copy.** Change the H1 to something like "Linux and sysadmin guides explained like a runbook" and rename the "Latest guides" H2 so post titles don't act as section headings.

**9. Content plan.** Aim for 15–20 posts across 3–4 categories before pushing links. Candidate topics from your existing cluster: `fail2ban` setup, `ufw` vs `iptables`, `journalctl` log triage, `systemd` unit debugging, `rsync` backups, Docker Compose basics. Validate demand with Search Console data before writing.

**10. Hero image.** Exclude the first post-card image and the logo from JS lazy-load (LiteSpeed → Media → Lazy Load Image Exclusions), add `fetchpriority="high"` to the LCP image, and preload it.

## Not measured
Core Web Vitals field data, indexation counts and backlinks need Search Console, CrUX or Moz credentials, which are not configured in this session. Run `/seo google` after you set up credentials. I also did not crawl every post, so check posts 2–5 for the same issues found on the one I sampled.

## Suggested order
1. HTTPS redirect (10 minutes).
2. Homepage canonical, `og:image` and schema (30 minutes).
3. Sitemap consolidation, then submit to GSC and Bing.
4. Inline CSS and caching work (largest performance win).
5. Content expansion.
