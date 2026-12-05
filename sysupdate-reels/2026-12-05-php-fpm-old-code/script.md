# Script: "You patched PHP. Is your website still running the old code?"

Format: one English narrator, 102 spoken words, 44.1 s of narration (video 44.6 s). Dates and schedules: Asia/Kolkata.

## Google AI Studio format (Charon, sparse cues)

Paste as one block. Cues are optional; remove any the chosen voice reads aloud.

```
<serious> Your terminal says PHP is patched. Your website might still be running the old code.
<pause> Cause one: the package is patched, but the old PHP-FPM workers are still running. Reload the service, and check they restarted.
Cause two: the site still points at an older PHP-FPM socket. Restarting the new service changes nothing. Fix the handler, test, reload.
<curious> Then prove it with a real request to the site, not just php -v.
On distro packages, check the build against your vendor's advisory. The upstream version can hide backported fixes.
<pause> Patching closes the vulnerability. It doesn't remove a web shell that's already there.
```

## What was actually rendered (ElevenLabs, per your voice request)

Voice: **Vikrant - Deep and Friendly** (`HyhAfYGa3UDZpjb4Ci4k`, Indian-accent English), model `eleven_v4`, one take (624 credits, about US$0.06).
Same words as above, cues stripped (ElevenLabs does not read `<expression>` cues the Gemini way). "php -v" was sent as "php dash v" so it is spoken correctly; on screen and in captions it reads `php -v`.

Word-level timestamps from the take drive the captions (`src/words.json`, `captions.srt`). Audio pauses measured with ffmpeg `silencedetect` match those timestamps to about 0.1 s.

## Hooks

- **A (chosen, your line):** "Your terminal says PHP is patched. Your website might still be running the old code." It gives the symptom and the stakes in one breath and is the first spoken and on-screen beat.
- B (not used): "php -v says patched. Your site may disagree."

## Wording choices to keep

- No CVE is named anywhere and nothing says a specific CVE caused an incident.
- "Check they restarted" rather than "restart": the lab shows `reload` (SIGUSR2) re-executes the master and replaces workers, and the Ubuntu unit's `ExecReload` is exactly that signal.
- Distro line is about comparing the package build with the vendor advisory. The upstream version string alone is not evidence either way.
- Close is defensive only: no exploit steps, no web shell technique.
