# YouTube Shorts package (draft, not uploaded)

Video: `exports/sysupdate_php-fpm-old-code_9x16_DRAFT.mp4` (44.6 s, 1080x1920, English). Channel: @sysupdate (English). Upload, scheduling and pinning need your explicit approval; nothing has been done.

**Tooling note:** there is no YouTube-specific SEO skill installed (the `claude-seo` skills are website audits), so this is written directly from `CLAUDE.md` section 4 and first-party YouTube Help. No keyword volumes, trend ranks or audience data are claimed: Google Trends and YouTube Studio were not available to me.

## Search intent
Primary: **troubleshooting**, "PHP-FPM still running old version after update". Secondary: concept ("does php -v prove my site is patched?"). One intent per Short; the title carries the problem.

## Title (limit 100 characters, YouTube Help "Get started creating YouTube Shorts")
Recommended (54 chars):
```
PHP-FPM Still Running Old Version After Update? Fix It
```
Alternates:
- `PHP Patched but Your Site Still Runs the Old Code?` (50)
- `php -v Says Patched. Your Website May Not Be.` (45)

No `#Shorts` needed (not required by the official pages I found).

## Description (short, source and payoff first)
```
PHP says patched, but is your website still running the old code? Two common causes: the old PHP-FPM workers never reloaded, or nginx still points at an older PHP-FPM socket. Fix: reload the right service or correct fastcgi_pass, then verify with a real request to the site, not just php -v.

Lab: isolated Ubuntu 24.04 with nginx and PHP-FPM 8.3 (not production). On distro packages, compare your package build with the vendor advisory. The upstream version alone can hide backported fixes. A patch doesn't remove a web shell that's already there.

Sources: php-fpm8.3(8) man page and php8.3-fpm systemd unit (ExecReload=/bin/kill -USR2 $MAINPID) from the Ubuntu package; PHP manual: https://www.php.net/manual/en/install.fpm.php

#PHP #Linux #sysadmin
```
- Hashtags: YouTube shows up to three above the title and ignores a video with more than 60 ([YouTube Help: hashtags](https://support.google.com/youtube/answer/6390658)). Three kept.
- The php.net URL is the standard FPM manual page; I could not open it from this container, so check it loads before upload. Do not rely on a link being clickable in Shorts (CLAUDE.md); the description names the sources in text too.
- Voice is an AI narration (ElevenLabs). Check the Studio "altered or synthetic content" question at upload and answer it per current YouTube policy; I have not verified how that policy treats synthetic narration.

## Tags (optional; YouTube gives them little weight, [Help: tags](https://support.google.com/youtube/answer/146402))
`php-fpm, php-fpm reload, php patched old version, nginx fastcgi_pass, php security update, linux sysadmin`

## First frame and cover
- **Problem found:** frame 0 of the draft is blank cream (only a faint caption). The headline appears about 0.2 s later. For a Shorts feed that autoplays from frame 0, fix before upload: start the headline and cards visible at t=0 (about a one-minute re-render and re-mux). Not done yet; say so and I will.
- Cover: use a frame from about 2.6 s (headline plus both cards, one amber tag, green stamp); `exports/cover_1080x1920.png` is the same composition. Check whether your Studio view lets you pick or upload a Shorts cover before relying on it.

## Captions
Upload `captions.srt` as English captions (32 cues, timed from the narration's word timestamps) in addition to the burned-in text, for accessibility and indexing.

## Settings
Language: English. Audience: not made for kids. Category: Science & Technology. Playlist: a "Linux sysadmin Shorts" playlist if one exists (not checked).

## Optional pinned comment (draft; posting needs approval)
```
Checklist: 1) Reload PHP-FPM after the update (systemctl reload php8.3-fpm sends SIGUSR2). 2) Check fastcgi_pass or SetHandler points at the new socket. 3) Test a real request to the site, not just php -v. 4) On distro packages, compare your build with the vendor advisory. Lab only, not production.
```

## Related video
None to link: the site's recent guides (Linux Disk Full?, Ubuntu upgrade, Docker Compose, journalctl) don't cover PHP-FPM, and no existing PHP-FPM post was found. A short PHP-FPM guide on sysupdate.in would be the natural follow-up; not drafted.

## Measure (same-format baselines only)
Check at 24 h and 7 d in YouTube Studio: engaged views, stayed-to-watch, average viewed, subscribers gained. Do not infer private metrics from public counts. Change one variable next time (for example the title phrasing).

## Not verified
Existing channel titles/duplicates, current Shorts length rules (an official page says up to 3 minutes, a community post says 60 s; this Short is under both), and the synthetic-content disclosure wording.
