# FAQ holdout comparison, 1 Dec 2026 (report)

Scheduled task `aw-faq-holdout-compare`. Result: **the 6-week comparison cannot be run as specified.** The holdout was ended on 31 Oct 2026, so there is no holdout group for 20 Oct – 30 Nov. No Search Console or GA4 numbers were pulled, because there is no comparison to make.

## What was checked

| Check | Result |
|---|---|
| `docs/faq.md` ("No holdout", owner, 31 Oct 2026) | The 20 Oct experiment is removed: option `aw_faq_experiment`, the holdout code and `wp aw-faq holdout` are gone; every eligible page shows its FAQ. |
| Git: removal commits on `origin/wordpress-dev` | `627465f4` (AW SEO Plus: FAQ box on every public type, "no holdout"), `aa43cd28` (docs), `5b788d1d` (removes the "FAQ holdout ends" date). |
| Git: removal on live branch | `627465f4` is an ancestor of `origin/wordpress`, so it is live. |
| Live server, read only | `wp option get aw_faq_experiment` → "Could not get 'aw_faq_experiment' option. Does it exist?" `wp help aw-faq` lists `report`, `check`, `import`, `convert-guides`, `undo-guide`. There is no `holdout` subcommand. |

Conclusion: the experiment ran from 20 Oct to 31 Oct 2026 only (about 11 days). The scheduled task's premise (six weeks, 20 Oct – 30 Nov, a live 10% holdout) is out of date.

## What the 20–31 Oct window could support

- GA4 custom dimension "Has FAQ" (`faq_group`) was sent from GTM version 8 (20 Oct). For 20–31 Oct it can be split into faq and holdout. After 31 Oct every page with the box is `faq` or `none` (no holdout).
- Recovering which pages were holdout would mean recomputing the crc32 assignment (salt `aw-faq-2026-10`, 10%) from the holdout code in commit `1a49f3f8`. That code is not on live, so this needs the eligible-page list rebuilt by hand. Not attempted.
- Eleven days on about 10% of pages is a small base. Expect little or nothing that separates the groups; do not read a verdict into it.

## Not done (and why)

- Search Console pull (20 Oct – 30 Nov, and the 6 weeks before): not run. No holdout group after 31 Oct; the 20–31 Oct comparison would need the holdout list above.
- GA4 pull (property 513619811, read only): not run, same reason.
- Shipping: `~/Documents/GitHub/aw-ship.sh` does not exist. The repo's ship path is `tools/kits-ship.sh` (CLAUDE.md rule 3). This report is a docs-only change, so I committed it on a local branch and did not push or deploy. It needs the owner's word before it goes live.

## Recommendation (for the owner)

1. Close the scheduled task. There is no 6-week comparison to run.
2. If the owner wants the 20–31 Oct read anyway, reopen it as a one-off: rebuild the holdout list from `1a49f3f8`, pull GSC and GA4 for 20–31 Oct only, and state the sample size (holdout pages with any impressions) before any verdict.
3. Going forward, measure the FAQ effect with a before/after comparison on the same pages (for example, 6 weeks before and after 31 Oct for pages that have FAQs), not a holdout. Name the page set and the dates before pulling data.

## Notes

- The task file names `~/Documents/GitHub/aw-ship.sh` and an experiment option that no longer exists. Those references should be updated in the task.
- No GA4 or GTM change was made. No test events were sent. No data was deleted.
