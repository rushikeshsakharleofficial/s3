# WordPress tasks: https://sysupdate.in/bash-echo-command-best-practices/

Source: SEO audit of 2026-12-06 (see FULL-AUDIT-REPORT.md and ACTION-PLAN.md in this folder).

## Rules
- Edit ONLY this one post. Do not touch other posts, the theme, plugins, URLs, redirects or site settings.
- Do not change the slug, title, canonical or meta description.
- Keep the post status as it is now (published). Record the post's current content/revision before editing so it can be reverted.
- Do not invent facts. If a command's output isn't verified, don't add it.
- After each task, report: done / skipped / blocked, plus what you changed.

## Task 1: Fix the truncated Article schema description (High)
- The SEO plugin is SureRank. The Article JSON-LD `description` currently ends mid-sentence: "...contains backslashes, or needs an".
- Set the schema/article description to this exact text (it is the page's meta description):
  `Learn five Bash echo best practices: quote variables, avoid escape surprises, use printf for data, and keep errors out of stdout.`
- If SureRank has no separate field, set it where the Article description comes from (post excerpt or SEO description field), but leave the meta description unchanged.
- Verify: view-source on the live URL, find `"@type":"Article"`, and confirm `description` is that full sentence. Also check it in Google's Rich Results Test.

## Task 2: Add 2-3 contextual internal links in the body (High)
- Currently the body has 1 contextual internal link (to the journalctl guide). Add 2-3 more, inline in existing sentences, with descriptive anchor text. Do not add a new section.
- Candidates, using these existing URLs:
  - https://sysupdate.in/how-to-troubleshoot-a-failed-linux-service-with-journalctl/ (already linked once; don't duplicate it)
  - https://sysupdate.in/docker-compose-up-but-app-not-reachable-four-checks-before-you-rebuild/ (link only if a sentence about script or container output naturally fits)
  - https://sysupdate.in/category/linux/ (Linux category, as a last option)
- Put each link only where the surrounding sentence is relevant. If fewer than 3 fit naturally, add fewer and say so.
- Verify: the links return 200 and open in the same tab.

## Task 3: Add an echo vs printf comparison table (Medium)
Add after section 5 and before "Which one should I use?", as a WordPress Table block that scrolls on mobile (wrap or use the block's horizontal-scroll option). Use only these verified statements:

| | echo | printf |
|---|---|---|
| Best for | Fixed, simple messages | Variable data and exact formatting |
| Argument that looks like `-n` | May be treated as an option | Safe when passed as an argument to `%s` |
| Backslash handling | Implementation-defined (POSIX) | Defined by the format string |
| Typical use | `echo 'Backup started'` | `printf '%s\n' "$value"` |

Verify at 360 px width that the page itself does not scroll sideways.

## Task 4: Check the footer credit link (Low, report only)
- The footer has a link to https://www.milesweb.in/ ("Website security powered by MilesWeb"). Report whether it is a paid or sponsored link. Do not change it unless the owner says so.

## Task 5: Images (Low)
- The comment avatar image has `alt=""`. Leave as is if it is decorative. No other image changes.

## Final checks
1. The page still returns HTTP 200, canonical is `https://sysupdate.in/bash-echo-command-best-practices/`, and robots is `index, follow`.
2. Title and meta description are unchanged.
3. Clear the LiteSpeed cache for this URL only, then re-check the live page.
4. Send a summary of the changes with the before/after of the schema description.

## Needs the site owner (not for Codex)
- Search Console: "Request indexing" for this URL.
- Run PageSpeed/CrUX; any video embed.
