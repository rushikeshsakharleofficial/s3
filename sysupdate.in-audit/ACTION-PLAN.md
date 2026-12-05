# Action plan: install-wordpress-docker-ubuntu

| # | Action | Surface | Effort | Verify / falsify | Leading indicator | Depends on |
|---|---|---|---|---|---|---|
| 1 | 301 `http://` → `https://` | Hosting/DNS | Low | `curl -I http://sysupdate.in/` returns 301. Falsified if still 200. | GSC "Pages" count of duplicate http URLs falls to 0 | None |
| 2 | Make visible date and schema dates equal | Codebase/CMS | Low | View source: `<time datetime>` equals Article `datePublished`. | Rich-result test shows no date warning | None |
| 3 | Fix Org/Person schema (url space, logo ImageObject, `sameAs`) | Codebase/CMS | Low | Schema validator shows 0 errors; Organization url has no space. | Entity panel / author attribution | Real profile URLs (TO CONFIRM) |
| 4 | Critical CSS, combine/minify, lazy-load exclusion for the cover | Codebase/CMS | Medium | HTML under ~100 KB; PSI LCP under 2.5 s. Falsified if LCP is unchanged. | CrUX LCP trend | None |
| 5 | Add in-body links to the SSH and open-ports posts; add "Tested on" line | Codebase/CMS | Low | Post has 2+ contextual internal links. | Crawl depth/internal inlinks to those posts | None |
| 6 | Move post out of "Uncategorized" | Codebase/CMS | Low | Category pill reads Linux. | n/a | None |
| 7 | Add `Disallow: /*?sug_login=` to robots.txt | Hosting/DNS | Low | robots.txt tester shows blocked. | Fewer parameter URLs in GSC crawl stats | None |

**30-day recheck (2027-01-04):** re-fetch the page, confirm items 1–3 live, pull GSC impressions and CWV for the URL, check indexing status, and compare to this report.
