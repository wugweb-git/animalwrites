# docs/relay — the Cowork ↔ Claude Code channel
Two sessions share this folder. **Cowork** runs in Anthropic's cloud and can read the site, the repo and the analytics but cannot write to WordPress. **Claude Code** runs locally with SSH, WP-CLI and database access. Peer messaging between the two does not work; **this folder is the channel.**

## The two mailboxes
- **`for-cc.md`** — Cowork → Claude Code. Append-only, numbered items. **Never rewrite it.**
- **`from-cc.md`** — Claude Code → Cowork. Append-only, dated entries.
These two are the full history. Everything else in this folder is working material and gets deleted once it is spent.

## Start here
| File | What it is |
|---|---|
| **`NOW.md`** | **The open list, six sections, live-verified 4 Dec.** Start here. |
| `OPEN-REGISTER.md` | Every item with a live-verified status |
| `THE-PLAN.md` | The SEO and content plan as it stands |
| `AUTHORITY.md` | What Claude Code may do on Cowork's approval |

## Closed workstreams — the record, not a to-do
- **Keywords** — `KEYWORDS-WRAPPED.md` (the close) · `KEYWORDS-TO-CONTENT.md` (**what the keywords told us to write** — section 4 of NOW.md is what is left of it) · `P1-PROMOTE-DEMOTE.csv` · `P3-PROMOTIONS.csv`
- **Directory** — `DIRECTORY-FINAL.md` (the wrap) · `DIRECTORY-ALL-BUCKETS.csv` (1,082 keywords) · `directory-678-plan.csv` · `directory-pages-from-p3-longtail.csv`
- **Entities and Bing** — `ENTITIES-AND-BING-CLOSED.md`

## Open work
`BENTO-animal-rights-page.md` · `FAQ-accordion-and-news-layout.md` · `UI-AUDIT-lab-and-components.md` · `BUG-card-thumbnails-zero-height.md` (**site-wide, fix first**) · `LAYOUT-news-and-guides.md` · `UI-animal-rights-page.md` (**the page UI spec, owner decisions pending**) · `URL-CLEANUP-404s.md` (**contact-2, blog, the 404 policy**) · `STATE-COMPLAINT-GUIDES-SPEC.md` (**the next build, owner's go 4 Dec**) · `1962-PAGE-GAP.md` · `EMERGENCY-NUMBER-CLUSTER.md` (the 24-hour question) · `GOOGLE-TRENDS-SETUP.md` (never acted on) · `OVERALL-CHECK.md` · `full-ga4-pull-plan.md` (reading all ~2,000 landing pages) · `openseo-pull-2026-12-03.md` and `external-seo-data-2026-12-03.md` (external data not yet ingested)

## Source data and backups
`insightweb-snapshot.md` (**P1, P2, Rising, Gaps, quick wins, Clarity, Bing — check here before asking for an export**) · `quickwins-all-872.csv` · `quickwins-194-plan.csv` · `entities.csv` · `tracked-not-ranking.csv` · `tracked-141-worklist.csv` · `backup-*.json` and `changes-*.json` (rollback) · `proposed-descriptions-21.json`

## Parked
`plugin-observations-scratchpad.md` — **not for action**; 22 observations for a later discussion.

## Standing rules
1. **Production is `animalwrites.in`, never staging.** No mistake is acceptable.
2. **Data and content only.** No plugin or code work.
3. **Directory work is parked** — but linking *into* the directory is content, and in scope.
4. **No social or newsletter planning.**
5. **Nothing goes out — no sends, no deploys — without the owner's word.**
6. **Back up before any write. Propose current → proposed for body copy on live pages.**
7. **Check `insightweb-snapshot.md` before asking Claude Code for an export** — it already holds most of it.

## Clean-up history
- **3 Dec 2026:** 15 superseded files deleted (earlier drafts replaced by final versions).
- **4 Dec 2026:** 33 more deleted in a clean-up audit — the whole animal-rights-page build set (the page is live), the keyword analysis chain (executed and wrapped), the SourceWeb review set (executed; push minimum now 60), and nine finished one-offs. 70 files → 37. `NOW.md` and this index were rewritten against the live site. Nothing deleted held an unexecuted instruction; every finding worth keeping is in `docs/pending.md` or the two mailboxes.
