# Batch 3, item 1: Supreme Court card reads its text from campaign meta, date removed

Staging only, over SSH. Dry run by default (`apply.sh`). Backup outside the web root, `php -l` before the swap, render check after (automatic restore on failure), rollback. No PR, per the staging audit session's note of the owner's rule; CLAUDE.md's PR rule for restructured functions is not reconciled here, see the note at the end.

## What changes
- `includes/home.php`, `aw_block_home_sc()`: the four strings are read from campaign 23225 meta, with the owner's text as the fallback.
  - `aw_campaign_sc_case` (fallback `SMWP (C) 5/2025`)
  - `aw_campaign_sc_heading_open` (fallback `First reports are due`, owner's wording, 9 Dec 2026)
  - `aw_campaign_sc_heading_past` (fallback `Supreme Court stray dogs case: where it stands`)
  - `aw_campaign_sc_line` (fallback `Every High Court must tell the Supreme Court what its state has done about stray dogs.`)
- The date `17 Nov 2026` is removed from the heading text. The countdown and the pre / active / past logic (from `aw_campaign_close`) are unchanged.
- Escaping: the strings go through `esc_html()`; the text is unchanged apart from the date.
- The meta fields must be added to the campaign edit screen. Boy 2 is adding them to the Campaign SCF group; this kit does not register them.

## Before / after, per state (campaign 23225)

| State | Before: heading | After: heading | Countdown | Button |
|---|---|---|---|---|
| pre (before open) | Supreme Court stray dogs case: first reports due 17 Nov 2026 | First reports are due | none | none |
| active (open, before close) | Supreme Court stray dogs case: first reports due 17 Nov 2026 | First reports are due | shown (unchanged) | Check your state (unchanged) |
| past (after close) | Supreme Court stray dogs case: where it stands | Supreme Court stray dogs case: where it stands | none | Check your state (unchanged) |

Case number and line are the same in all three states: `SMWP (C) 5/2025` and `Every High Court must tell the Supreme Court what its state has done about stray dogs.` (the line never had a date).

**Wording (owner, 9 Dec 2026):** the open heading reads "First reports are due". That drops the case name from the open heading (the past heading keeps it); the editor can set `aw_campaign_sc_heading_open` to change it.

**Current staging state:** campaign 23225 is past its close (17 Nov 2026, today 9 Dec 2026), so the card shows the past heading now. The open heading is only visible while the campaign is open.

## Reviewed hashes
- `payload/home.php` sha256: `767de1dde9fff28864db1934f576adaa522a783da155baebcb37353537c89a91` (in `payload/payload-sha256.txt`; `apply.sh` refuses any other payload)
- Staging `includes/home.php` expected before apply: `02cc3fede1c2d04e2bf72b5e51ef2005b44621d361182afd7a86a6e875f77f38`

## Kit
    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash apply.sh               # dry run
    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash apply.sh --apply       # change staging
    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash apply.sh --rollback ~/aw-backups/batch3-item1-<ts>

`--apply` aborts unless the current `home.php` matches the reviewed hash (`payload/expected-before.sha256`), lints the new file, swaps it, and renders the card. If the render has no `aw-sc-t` heading or still contains `17 Nov`, it restores the backup itself.

## Open point (not resolved here)
CLAUDE.md rule 3 sends restructuring a function through a PR, and this change touches `aw_block_home_sc()`. The staging audit session relayed the owner's standing rule as "NO PR, only SSH". I have not verified that rule, so this kit is built and checked but **not applied**. The owner should confirm the route before `--apply`.
