# SysUpdate YouTube SEO research report

Date: 2026-12-05 (Asia/Kolkata) · Channel: https://www.youtube.com/@sysupdate · Mode: Draft (nothing published or changed)

## 1. Data status (read this first)

| Item | Status |
|---|---|
| Live channel pages (about, videos, shorts, playlists) | **Unavailable.** Fetch was blocked by the session proxy; `www.youtube.com` was added to the environment allowlist, but the retry was denied by the permission classifier. Not fetched. |
| YouTube Data API / yt-dlp | Not available (no `YOUTUBE_API_KEY`, `yt-dlp` not installed) |
| Studio exports (CTR, APV, retention, traffic sources) | Not provided |
| Project reference notes (CLAUDE.md, checked 5 Dec 2026) | Used below |
| Methodology (youtube-seo skills, pinned `779b0f1`, MIT) | Used below |

No view counts, subscriber numbers, upload cadence, or competitor figures appear in this report because none were collected. Retention and CTR are **unknown**, not estimated. Health score: **not computed**.

## 2. What is known about the channel (from project notes)

- English-language channel for sysadmins and Linux learners; Shorts-first format (vertical 1080x1920).
- Shorts grid last noted as leading with "5 Linux Commands for a Slow Server", then "5 Linux Server Monitoring Best Practices". The Part 2 cover uses a navy textured canvas, mint chapter chips, cream type, a dark terminal card with a visible "illustrative output" label.
- Topic cluster visible so far: Linux monitoring and troubleshooting. Narrow and consistent, which is good for topical classification, but this is from two titles, not a measured sample.
- Website landing candidate: sysupdate.in "Linux Disk Full?" guide, which already covers inode exhaustion.

## 3. Ranking model that applies to this channel

Source: the youtube-seo skill's model. These are the skill's heuristics, not YouTube-published thresholds; verify against Studio data before acting.

Shorts-relevant signals, in priority order:
1. First 0.5-1 s hook (swipe-away rate). Lead with the failing write or the shelf visual, no intro.
2. Loop and watch-through: end where the opening frame starts if it can be done naturally.
3. Captions burned in (many Shorts are watched muted); readable commands at phone size.
4. Title: problem stated plainly, front-loaded, about 40 characters or fewer.
5. Description: source, one-line payoff, one next step. A pasted link in a Shorts comment is not a reliable clickable CTA.
6. Channel topical focus and playlist chains (series such as "Linux Monitoring Part 1/2/3").

## 4. Recommendations (all draft, nothing applied)

**Primary intent per video:** troubleshooting ("why can't Linux save a file when disk isn't full"), not concept or news.

**Pilot metadata draft (inode video), private until approved**

Title options (pick one):
- `Disk 45% full, yet Linux can't save a file` (43 chars)
- `Free space but "No space left"? Check df -i` (43 chars)

Recommended: the first. It states the symptom, matching the brief's hook.

Description (draft):
```
Disk shows free space but new files fail? Inode exhaustion is one possible cause.
Check it: run `df -i` on the path that failed.
Illustrative output on a fixed-inode filesystem such as ext4. Not production data.
Guide: https://sysupdate.in/ (Linux Disk Full? guide, confirm exact URL before use)
#Shorts #Linux #SysAdmin
```
Caveat: do not imply inodes are the only cause; do not recommend deleting data.

**Structure**
- Keep the Part N series naming and one Shorts playlist per series so viewers chain from one video to the next.
- Add a related-video link from each Short to its series sibling where available and authorized.
- Upload captions as a file rather than relying on auto-captions.
- Keep cover design consistent with the Part 2 reference; change one variable per episode (hook or opening frame), then compare.

## 5. What to measure after publishing

From YouTube Studio, at 24 h and 7 d: engaged views, stayed-to-watch percentage, average percentage viewed, loop behavior, traffic source split (Shorts feed / search / suggested), subscribers gained per 1,000 views. Compare against the channel's own median, not the skill's niche table. Record metric definitions and timestamps.

## 6. What I need to complete a real audit

1. Permission to read the public channel pages, or a paste of: About text, last 25 video and Short titles with views, durations, upload dates, playlists.
2. Studio CSV exports (Content, Traffic source, Audience, retention for top videos). Without these, the 25% retention weight stays unscored.
3. Optionally a `YOUTUBE_API_KEY` for tags and topic details, and approval to install `yt-dlp` in a project-local virtualenv.

## 7. Blocked work and fallbacks

| Blocked | Fallback used |
|---|---|
| Live channel crawl | Project reference notes only |
| Competitor and keyword volume research | Not done; no keyword volumes or trend ranks are invented |
| Thumbnail CV analysis (needs OpenCV/CLIP) | Not run |
