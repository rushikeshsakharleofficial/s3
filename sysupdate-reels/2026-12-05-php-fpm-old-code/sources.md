# Sources, evidence and gaps

## Evidence table
| Claim | Source | Version / platform / date | Lab or illustrative | Uncertainty |
|---|---|---|---|---|
| FPM master: "SIGUSR2,SIGHUP graceful reload of all workers + reload of fpm conf/binary" | `php-fpm8.3(8)` man page from the Ubuntu package (php.net manual not reachable from this container, proxy 403) | php8.3-fpm 8.3.6-0ubuntu0.24.04.14, Ubuntu 24.04, 2026-12-05 | verified (vendor package doc) | php.net page itself not read; re-check before publishing |
| `systemctl reload` sends USR2 | `php8.3-fpm.service`: `ExecReload=/bin/kill -USR2 $MAINPID` | same package | verified | Ubuntu unit only; other distros differ |
| After a package file replacement the running master shows `(deleted)` | Lab run (`lab/lab-output.txt`): `/proc/9099/exe -> /usr/sbin/php-fpm8.3 (deleted)` | Ubuntu 24.04 container | lab (reinstall of same version with `policy-rc.d` denying restart) | Same-version reinstall reproduces the state, not a version change |
| Reload re-executes master, new workers | Lab: master 9099 -> 10583, workers 9100/9101 -> 10584/10585 | same | lab | Observed on no-systemd lab with `kill -USR2`; behaviour matches the man page |
| Wrong socket: reloading the new pool leaves requests on the old one; fixing `fastcgi_pass` + `nginx -t` + reload moves them | Lab: `pool=legacy pid=9105` before, `pool=new pid=10601` after | nginx 1.24.0 | lab, two pools on one binary | Older **version** difference is illustrative only |
| Distro packages carry fixes under an unchanged upstream version | Package changelog (`/usr/share/doc/php8.3-fpm/changelog.Debian.gz`): `8.3.6-0ubuntu0.24.04.14 noble-security`, "SECURITY UPDATE" entries; CVE ids deliberately not shown | same | lab (real package data) | **Vendor advisory not matched.** Ubuntu notices JSON returned no php8.3 result; Debian tracker, Red Hat and php.net blocked by network policy. Viewer is told to compare, not given a verdict |
| Patching does not remove an existing web shell | General defensive principle | n/a | illustrative | No primary source fetched; add CISA/vendor guidance link before publishing if desired |

## Excluded (unverified)
Web-search snippets about November 2026 PHP releases (version numbers, CVE counts, "PHP2Shell") were inconsistent between sources and were **not** used.

## Third-party assets and tools
- **Logo:** `https://sysupdate.in/wp-content/uploads/2026/11/sysupdate-logo-transparent-768x235.png` (SysUpdate's own live header mark). Saved as `src/sysupdate-logo.png`.
- **Fonts:** Fredoka (OFL) via Lemo `core/fonts`; DejaVu Sans Mono (system).
- **Lemo-Opuscar:** https://github.com/lemomo-ai/lemo-opuscar, commit `439b98af08b04400f8fd8a8dd19cd773c0c96532`, code MIT; films you make are yours, no credit needed. Used: page contract, `core/render/still.mjs`, `video.mjs`, `sheet.py`. `mux.sh` refused (needs ffmpeg 7+, container has 6.1.1), so audio was mastered with ffmpeg loudnorm: -14.1 LUFS, peak -1.3 dBFS. Cloned and installed in the session scratchpad only (npm/venv packages, no global config).
- **Voice:** ElevenLabs "Vikrant - Deep and Friendly", flow https://elevenlabs.io/app/flows/o7DEFjs2Fn088500CCQP , 624 credits.
- **Instagram tools:** `instagram-agent` `ig-human` (humanize.py, detect.py) and `ig-caption` (caption.py) run locally.

## Not verified / not done
- **Recent English @sysupdate Reels** could not be viewed (Instagram needs login). Typography, subtitle style and logo placement follow the CLAUDE.md reference snapshot (5 Dec 2026) and the live site mark; logo is top-left, which is an assumption. Tell me if recent Reels place it elsewhere.
- **Duplicate check:** only the repo's saved audit files were searched (no PHP-FPM post found there). Live posts were not checked.
- **SysUpdate Editor skill:** not installed; the evidence table above stands in for it.
- **Canva cover:** not created; the cover is a render of the same page.

## Changes made to the environment (for your records)
- Added `elevenlabsusercontent.com` to this environment's network allowlist (you approved) to download the narration.
- Lab only, in this disposable container: installed `nginx-light`, `php8.3-fpm`, `php8.3-cli`; created `/usr/sbin/policy-rc.d` (denies service restarts). Nothing touched sysupdate.in or any live server.
