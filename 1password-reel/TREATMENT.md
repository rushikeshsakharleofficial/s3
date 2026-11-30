# TREATMENT: "One Account" (1Password breach reel)

Style: Visual Investigation. Vertical 1080x1920, 30 fps, about 40 s. English voice (Kokoro), burned-in subtitles.

## Facts used (public reporting, Nov 2026)
- Investigation began Nov 19 after signs of a hijacked employee corporate GitHub account.
- Attacker copied private source code, reached the CI/CD build and release system, pushed malicious code to backend services, which downloaded customer records.
- Exposed: names, emails, public keys, SRP parameters; invitation and recovery tokens for a small number of users.
- Not exposed: vault contents, account recovery keys, keys protecting vaults. No sign the tokens were used.
- Fixes: account disabled, token revoked, credentials rotated, controls tightened, codes lengthened from 6 digits to 10 characters.
- Unknown: how the GitHub account was compromised. Root-cause analysis promised.

## Three structures
1. Rewind cold open: freeze on the stolen records, rewind to the first login. Strong, but the real facts have no footage to rewind.
2. Attack chain as a sync board: one account, then a chain of boxes lighting up left to right under a stopwatch-style date readout.
3. Known / unresolved verdict: open on a claim card, end on two columns.

**Chosen: 2, closed by 3.** The attack is a chain, so a chain board is the honest picture; the known/unresolved column is the style's own ending and keeps the "how it got in is still unknown" gap visible.

## Logline
One employee account was enough to reach the build system. Vaults stayed sealed; the open question is how the account fell.

## Benchmark
Learn: newsroom verification units, one finding per layout, red only as a pointer. Not taking: any outlet's branding, fonts or shots. No product logo: the product is named in text only.

## Beat sheet (seconds)
- 0-4 Hook. Big readout `NOV 19` in red, text "1Password" and "one GitHub account". Voice: "One hijacked GitHub account. That's how 1Password got breached."
- 4-12 Chain board: ACCOUNT > SOURCE CODE > CI/CD > BACKEND > RECORDS, boxes cut in with white flash, red link draws along. Voice walks through them.
- 12-20 Data split: two columns TAKEN (names, emails, public keys, SRP parameters, a few tokens) vs NOT TAKEN (vaults, recovery keys, vault keys) with ticks and strike-throughs.
- 20-24 Near-silence. Dot matrix: tokens not seen used. Single line "No sign of takeover."
- 24-32 Response: five tick cards (disabled, revoked, rotated, tightened, codes 6 to 10).
- 32-40 Verdict: KNOWN vs UNRESOLVED columns, unresolved reads "How the account was hijacked". Last line: phishing warning, "Don't click. Go direct."

## Shots / camera
Hard cuts on a 0.5 s grid, white flash on each cut-in, slow push at most 1.06 on panels, circle draw on the key box, leader lines drawn progressively. No dissolves.

## Cue map and sound
D minor bed (contrabass drone, filtered room tone), pendulum tick every 0.5 s in chain section, typewriter keystrokes on telegram cards, one deep thump at the "records" box, two silences (before the data split and at 20-24 s), pizzicato ostinato in the response section, sustained chord on the verdict.

## Subtitles
Archivo 700, 46 px, centred, black shadow, one line, above Instagram UI safe zone (y about 1500). Voice calm, Kokoro `am_michael`.
