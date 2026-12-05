# Storyboard (9:16, 1080x1920, 30 fps, 44.6 s)

Theme ("SysUpdate Production Incident Runbook"): warm cream paper `#f3e8cf`, deep navy ink `#14213f`, cards `#fffaf0` on an offset under-sheet with soft shadow, **amber `#f0a21b` for OLD RUNTIME**, **green `#2f9e6e` only for the PHP PATCHED stamp you specified and for VERIFIED states**. No gradients, neon, glossy effects or stock footage. Terminal panels are dark navy with a cream edge and appear only where they prove a point. Logo: the live site mark (`sysupdate-logo-transparent`) top-left, clear of the top 180 px overlay band.

Safe zones checked: nothing important above y=180 or below y=1500; captions at y 1415-1500; right 116 px clear of the lower rail except the terminal edge.

| In-Out | Viewer sees | Learns | On-screen text | Evidence shown | Tool / why | Fallback |
|---|---|---|---|---|---|---|
| 0.0-6.2 s | CLI card; green **PHP PATCHED** stamp lands on it (0.9 s). Website card gets an amber **OLD RUNTIME** tag (1.7 s). | Terminal says patched, site may not agree | "PHP PATCHED. SITE STILL OLD?" / "A patched package is not proof the site runs it." | Illustration (labelled) | Lemo page contract + renderer, flat paper layers; no terminal, concept is clearer as objects | native cards |
| 6.2-15.6 s | Website -> PHP-FPM handler connection stays fixed. At "Reload the service" the two old worker cards (pid 9100, 9101, amber OLD) slide out and two new ones (10584, 10585) slide in. | Same connection, new workers | "Same connection. New workers." | **LAB terminal** (9.4 s): `ls -l /proc/9099/exe` -> `... php-fpm8.3 (deleted)`; `systemctl reload php8.3-fpm # sends SIGUSR2`; `ps -o pid= --ppid 10583` -> `10584 10585` | Lemo; terminal because the `(deleted)` binary is the proof | Illustration if lab unavailable |
| 15.6-26.5 s | Website still connected (amber) to the **old** service card. "RESTARTED" chip on the new service; connection does not move ("connection did not move"). At 25.7 s the connection slides to the new service. | Restarting the wrong service changes nothing; fix the handler | "Fix the handler, not the service." | **LAB terminal**: `fastcgi_pass ... lab-old.sock`; `kill -USR2 ...` then request still `pool=legacy pid=9105`; diff `- lab-old.sock / + lab-new.sock`; `nginx -t` ok; `nginx -s reload` | Lemo; connection path animated in SVG | Illustration |
| 26.5-31.2 s | A packet travels Website -> new service. **Only now** the website card turns green: VERIFIED. | Verify with a real request, not `php -v` | "Prove it with a real request" | **LAB**: `curl -s 127.0.0.1:8081/who.php` -> `pool=new pid=10601 php=8.3.6 VERIFIED`; struck `php -v` = CLI binary only. Probe prints 3 facts, loopback only, **no phpinfo()** | Lemo | none |
| 31.2-38.9 s | YOUR BUILD card = VENDOR ADVISORY card | Compare the package build with the advisory; backports hide behind the upstream number | "Same version. Different build." | **LAB (Ubuntu 24.04)**: `dpkg-query` -> `8.3.6-0ubuntu0.24.04.14`; changelog head shows `noble-security` and "SECURITY UPDATE". No CVE ids shown. | Lemo | Illustration |
| 38.9-44.6 s | Patched-server card; navy "web shell" tag already attached. Final text card. | Patching does not remove a shell | "Patch ≠ clean" ... **"Verify the website, not just the CLI."** (41.5 s, held to end) | Illustration (labelled "not lab output") | Lemo | none |

Sound: narration only. No typing sounds, no music, no effects. Stamp and slides are silent.

Tool decision (CLAUDE.md rule): Lemo's page contract (`render(t)`, still/video renderers) is used as the compositor with a SysUpdate-specific page. Lemo's library styles each carry fixed palettes (reference style: Red Paper-cut) that fail the cream/navy/amber theme, so none was adopted. Blender not used (not installed; two flat lanes read clearly without depth). Manim, Video ShotCraft, pixelfx, librosa, Rapier: no teaching fit.

Notes:
- "Older service" in beat 3 is a second PHP-FPM master running the **same** 8.3 binary on another socket (Ubuntu 24.04 ships only PHP 8.3), so the lab proves the routing mechanism, not an actual version difference. Footnote on screen says "same binary, two pools (illustrative)".
- Trimmed terminal output is marked "output trimmed".
