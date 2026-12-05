# Instagram package (instagram-agent `ig-caption`, Job A: the Reel carries the hook)

Status: **draft, not published**. Nothing posted or scheduled.

## Caption v2 (SEO, recommended; also saved as `caption_final.txt`)
```
PHP-FPM running old version after update? Your terminal says patched, but the site can still be running the old code.

Two causes I reproduced in an isolated lab:

1. The package updated. The old PHP-FPM workers kept running. Reload PHP-FPM after update, then check that the worker PIDs changed.
2. The site still pointed at an older PHP-FPM socket. Restarting the new service didn't move anything. I had to fix fastcgi_pass, run nginx -t and reload nginx.

To verify the PHP patch, send a real request to the site. The command php -v isn't a site check. It only tests the CLI.

On Ubuntu and Debian, an upstream 8.3.6 can still carry backported fixes. Compare your package build with the vendor advisory.

A patch won't remove a web shell that's already there.

Save this for your next patch window.

#PHP #Linux #sysadmin #nginx
```

Receipt:
```
CAPTION READY
job:        A - the reel carries the hook
visible:    117 of 125 characters before the cut (first line lands whole)
ask:        one, "Save this for your next patch window."
hashtags:   4 (#PHP #Linux #sysadmin #nginx)
search:     "PHP-FPM running old version after update" (line 1); "Reload PHP-FPM after update" and "verify the PHP patch" (body)
linter:     READY (caption.py, 830 / 2200 characters)
humanizer:  0 artefacts; local heuristic 55.3 (REVIEW; weakest: sentence-length variation). Not a claim about any external detector.
```

## Caption v1 (shorter alternative)
```
PHP-FPM running old version after update? Your terminal can say patched while the site still runs old code.

I reproduced both causes in an isolated lab: php8.3-fpm workers still running from a replaced binary (shown as "(deleted)"), and nginx still pointing at the wrong socket. Reload the right service, fix the handler, then test a real request to the site. php -v only checks the CLI.

On distro packages, compare your package build with the vendor advisory. An upstream 8.3.6 can hide backported fixes.

Patching doesn't remove a web shell that's already there.

Save this for your next patch window.

#PHP #Linux #sysadmin
```

Receipt:
```
CAPTION READY
job:        A - the reel carries the hook
visible:    107 of 125 characters before the cut (first line lands whole)
ask:        one, "Save this for your next patch window."
hashtags:   3
search:     "PHP-FPM running old version after update" in line 1; "php -v" and "web shell" in body
linter:     READY (caption.py, 628 / 2200 characters)
humanizer:  0 artefacts; heuristic score 44.1 -> 62.3 (REVIEW). Local heuristic only; not a claim about any external detector.
```

## Cover
- Text: **PHP PATCHED. SITE STILL OLD?** on cream, one amber tag (OLD RUNTIME), logo top-left. Files: `exports/cover_1080x1920.png`; checked in the 3:4 grid crop (`lab/cover_grid_3x4_crop.png`).
- Alternate (navy cut): `exports/cover_navy-alt.png`.
- **Canva cover (editable, cream theme):** `exports/cover_canva_1080x1920.png`. Edit: https://www.canva.com/d/ZgJZa8d4cM440cG (9:16 copy, design `DAHc5x3eYdY`). The first generation (`DAHc5p-LZYU`, https://canva.link/ijzxn7fo0rs2rxt) came out 1080x1512 with the headline on two lines. Known polish items on the 9:16 copy: "OLD?" wraps to a third line, and the logo sits at y 60-160, inside the top overlay band (move it to about y 200).

## Alt text
Cream paper-cut cards. A CLI card with a green "PHP PATCHED" stamp sits next to a website card tagged "OLD RUNTIME". Headline: "PHP patched. Site still old?"

Reel alt text: Animated cream paper-cut runbook. A website connects to a PHP-FPM handler; old workers slide out and new ones slide in after a reload; a connection moves from an old socket to the new service; the website card turns green "VERIFIED" after a real request. Terminal panels labelled "LAB" show the commands.

## Notes
- Captions are burned in (`captions.srt` also provided). Add the SRT upload on platforms that accept it.
- If you post a link, put it in the first comment or bio, not the caption.
- Landing page: no existing PHP-FPM guide was found in the saved audit files; a short guide could be a follow-up. Not drafted.
