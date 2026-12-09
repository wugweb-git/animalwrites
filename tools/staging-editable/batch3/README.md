# Staging batch 3: PHP-printed copy, one item at a time

Inventory: `../php-copy-inventory.md` (140 candidate lines in 12 files, from a script scan of staging's current files). The scan is noisy: check each line in the file before moving it.

## Item 1: Supreme Court card (`includes/home.php`, `aw_block_home_sc`, lines ~233–266)

**What prints today (staging, campaign 23225):**
- Case number, hard-coded: `SMWP (C) 5/2025` (`home.php:256`).
- Heading, two versions, hard-coded: open → `Supreme Court stray dogs case: first reports due 17 Nov 2026`; past close → `Supreme Court stray dogs case: where it stands` (`home.php:257`).
- Line, hard-coded: `Every High Court must tell the Supreme Court what its state has done about stray dogs.` (`home.php:258`).
- Button, hard-coded: `Check your state` (`home.php:263`), hidden in the pre state.
- Dynamic and already correct: the countdown (`[aw_countdown]`, label "Compliance reports due") and the states pre / active / past, all from campaign 23225.

**Why not block markup on page 57:** the card switches on the campaign state and the close date (pre: no countdown and no button; past: no countdown and a different heading). Static markup can't do that without a new dynamic block, so it would be a rewrite, not a move.

**Problem:** `17 Nov 2026` is typed in code, but campaign 23225 already stores it as `aw_campaign_close` = `2026-11-17`. Change the close date and the heading goes stale.

**Proposal (recommended):** keep the card dynamic and move the four strings into campaign meta, using the existing pattern in `content/meta.php` (`aw_campaign_card_title` is a precedent):

| New meta key (campaign 23225) | Default if empty | Read in |
|---|---|---|
| `aw_campaign_sc_case` | `SMWP (C) 5/2025` | `home.php:256` |
| `aw_campaign_sc_heading_open` | `Supreme Court stray dogs case: first reports due {date}` (`{date}` = close date, formatted) | `home.php:257` |
| `aw_campaign_sc_heading_past` | `Supreme Court stray dogs case: where it stands` | `home.php:257` |
| `aw_campaign_sc_line` | `Every High Court must tell the Supreme Court what its state has done about stray dogs.` | `home.php:258` |

Result: the same text on the page today, with one source. Editors change it in the campaign editor. The date in the heading follows `aw_campaign_close`.

**Open decision for the owner:** does "reports due" mean the same date as the objection close (`aw_campaign_close`)? The countdown already labels that date "Compliance reports due", so this proposal assumes yes. If not, add a separate `aw_campaign_sc_reports_due` field.

**Route:** this changes a PHP function and registers meta keys. Per CLAUDE.md that is bigger technical work: a branch, a PR, and the review gate (code-review, PHPCS on changed files, Deploy check), not a direct commit. The kit below therefore does not write PHP. It only checks the current state.

## Kit for item 1
`check-sc-card.sh` (read-only, server side): confirms campaign 23225's close date, state, and that the four keys are not yet set, and prints the strings the card prints today so the defaults can be compared. Run it with the same SSH variables as batch 2:

    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash batch3/check-sc-card.sh

## Next items
Work through `../php-copy-inventory.md` in this order: `includes/home.php` (rest), `includes/campaign-tools.php`, `includes/profile.php`, `includes/item-head.php`, `includes/social-posts.php`, `includes/library-documents.php`, `includes/press.php`, `includes/campaigns.php`, `includes/campaign-record.php`, `includes/sponsored-blocks.php`, `includes/mobile-shell.php`, `site.php`. Each gets its own entry here.
