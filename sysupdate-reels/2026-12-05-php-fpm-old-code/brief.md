# Brief: PHP patched, site still old (English Reel)

Mode: Draft + Produce. **Publishing state: not published.** No live server or account touched.

| Item | State |
|---|---|
| Topic / hook | "Your terminal says PHP is patched. Your website might still be running the old code." |
| Video | `exports/sysupdate_php-fpm-old-code_9x16_DRAFT.mp4`, 1080x1920, 30 fps, 44.6 s, H.264 + AAC, -14.1 LUFS, 0 black frames. **Cream runbook theme (current).** |
| Alternate | `exports/sysupdate_php-fpm-old-code_9x16_navy-alt.mp4` (earlier navy cut, kept for comparison) |
| Voice | ElevenLabs Vikrant - Deep and Friendly, one take |
| Captions | burned in + `captions.srt` (32 cues) |
| Script / storyboard | `script.md`, `storyboard.md` |
| Instagram package | `metadata.md` (caption linted READY) |
| Sources and gaps | `sources.md` |
| Lab | `lab/` (reproducible: `run_lab.sh`, real output in `lab-output.txt`); verified |

## Checks run
- Mobile crop / safe zones: frames overlaid with top/bottom/right overlay bands (`lab/qa_safezone.jpg`): clear. 3:4 grid crop of the cover: clear.
- Subtitle timing: from ElevenLabs word timestamps; audio pauses via `silencedetect` agree to about 0.1 s.
- Technical accuracy: FPM signal semantics, `ExecReload`, `(deleted)` binary, wrong-socket routing and backport evidence checked in a real lab/package (see `sources.md`). Not checked: php.net manual and vendor advisory pages (blocked / no match).

## Blockers and caveats
1. Vendor advisory (USN/DSA/RHSA) not matched; the video tells viewers to compare, it does not assert a verdict.
2. Recent @sysupdate Reels not viewable; typography/logo placement inferred (see `sources.md`).
3. Beat 3's "older service" is the same PHP 8.3 binary on a second socket; labelled illustrative.
4. Color rule: green appears on the PHP PATCHED stamp (as in your storyboard) and on VERIFIED only.
5. Lemo's `mux.sh` needs ffmpeg 7; audio mastered with ffmpeg 6 loudnorm instead.
6. Nothing is committed to git.

## Rebuild
```bash
LIB=<lemo-opuscar clone at 439b98a>   # core deps installed: sh plugin/skills/lemo-opuscar/scripts/setup.sh deps
cd "$LIB" && node core/render/video.mjs <project>/src --fps 30 --workers 3 --size 1080x1920 --out /tmp/silent.mp4
```
Then mux `src/narration_vikrant.wav` with loudnorm (see `sources.md`). Cover: `still.mjs <project>/src 2.6 --size 1080x1920 --q 'cover=1'`.
