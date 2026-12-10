# DB-only content vs git: proposal (11 Dec 2026)

Status: **PROPOSAL ONLY.** Nothing was changed on production or staging, and nothing was pushed. Every server check was a read (SELECT queries, `wp post get`, `wc`, `md5`, and reading git objects). The owner decides; the orchestrator takes this to them.

Measured against: git `origin/wordpress-dev` at `4a6b18b7`; production `animalwrites.in` and staging `staging.animalwrites.in` over read-only SSH on 11 Dec 2026.

## 1. What lives only in the database

| Item | Production | Staging | In git? |
|---|---|---|---|
| Footer template part, post 37336 (`footer`, theme `kits-by-wugweb`) | `publish`, 5,572 bytes, modified 29 Nov | no row; the file is served | Yes: `themes/kits-by-wugweb/assets/site/parts/footer.html` (5,592 bytes) |
| Navigation, `wp_navigation` | 37329 `publish` "Navigation"; 4 trashed "Main menu" | 35150 `publish`; 4 trashed | No |
| Global styles, `wp_global_styles` | 4 rows | 4 rows | No (theme.json is the git side; not inspected) |
| Reusable blocks, `wp_block` | 49 rows | 55 rows | Only some (see §3) |

Facts that change the picture:

- **The footer DB row overrides the file on production.** The site serves post 37336, not `assets/site/parts/footer.html`. Staging has no such row, so staging serves the file.
- **Production footer vs git footer.** Ignoring whitespace, the live row matches the git file except for one attribute: the footer group lacks `data-menu="footer"`. Kits Core's `analytics.js` reads `data-menu` to name the click area, so clicks inside the live footer lose the "footer" area name. The `&` in the live block comment is just JSON escaping, not a content change.
- **The base parent footer** (`parts/footer.html`, 6,915 bytes in git; 6,963 on staging's disk) is neither what production serves nor what the site layer serves. It should not be used as a source.
- **Standalone blocks are referenced differently.** Published pages reference blocks by `ref`; the home page's AW content block is loaded by slug from code; some are referenced by nothing.

### Published pages that reference a `wp_block` (production)

| Page | Block ID | Block title |
|---|---|---|
| home (57) | 12750 | Need help now |
| contact (61) | 12749 | Volunteer banner |
| press-coverage (8811) | 8946 | Press list |
| news (8935) | 8934 | News list |
| resources (8937) | 8936 | Resources list |
| library (8939) | 8938 | Library list |
| **opportunities (8941)** | **12749** | Volunteer banner (not its own list, 8940) |
| **campaigns (8943)** | **12749** | Volunteer banner (not its own list, 8942) |
| directory (8945) | 8944 | Directory list |

Blocks 8940 (Opportunities list) and 8942 (Campaigns list) are not referenced by any page. The two bold rows are a fact for the owner to see. **This proposal makes no change to them**, because the owner has answered NO to the hub list swap.

Staging's help page (28162) also references 12750.

### Blocks with no page reference

- **39396 AW home content:** not referenced by a page. It is loaded by slug through `aw_block_template( 'aw-home-content' )` in `themes/kits-by-wugweb/assets/site/includes/home.php:378`. It must stay a block.
- **39397 AW side default card:** no page reference and no code reference found in git. Owner decision.
- **39095 Announcement strip ("lab rules comments open again"):** no page or code reference found. It is live content. Owner decision.
- **33 imported blocks, IDs 38093 to 38125** (all `publish`; 15,150 bytes at most each), plus **37358 "test"** (`publish`, 16,151 bytes). None is referenced by a page, template, part or other block. **Listed only. This proposal does not propose deleting them; the owner decides.** Titles are in the appendix.

## 2. The drift already visible

`tools/blocks-import/manifest.json` (PR 197, merged 9 Dec) records a production md5 for each block. Compared with live today:

- **Stale for the five shipped lists.** `news-list`, `resources-list`, `library-list`, `campaigns-list` and `directory-list` no longer match their recorded md5 (live: 9b01e8e9…, b4b3134d…, 03be2480…, cbee5425…, 9a2cbbda…). Production has changed since the manifest was written, so the manifest cannot serve as a drift baseline until it is regenerated.
- **`need-help-now` (12750):** the manifest says production holds a 54-byte pattern reference and that shipping would change Help and Home. Live it is 6,908 bytes. The owner's hold still stands, but the recorded state is wrong.
- **`aw-home-content` and `aw-side-default-card`:** the README says they are "not on prod today". They are on production now (39396 and 39397). Either the import was run on production at some point, or the rows were made by hand. This cannot be settled from read-only data; the owner should say which.
- **The four held items match the manifest** (opportunities 5362f2df, press 5475a9d0, volunteer d3f3a91f, event-date strip 34f0c37b).
- **IDs differ across sites.** The same content has different IDs and titles on staging (for example staging 35175 to 35222 against production 38093 to 38125). **The slug (`post_name`) is the only stable key.** Any drift check or import must key on slug.

## 3. Proposal

### (a) One rule for the footer

**Rule: git is the source of truth for the footer; the database holds no footer override.**

Steps, each to be approved by the owner before anything runs:

1. Make the git file the target. It already has the `data-menu="footer"` attribute, so no content change is needed in git.
2. On production, **do not delete post 37336**. Move it out of service: set it to `draft` after checking on staging that the site then serves the file. This is unverified; it must be tested on staging first. If the owner would rather keep the customisation, the alternative is to copy the git footer into the row and keep the DB as the source. That is the opposite rule, and it is not recommended, because it keeps the footer in the database.
3. Expected visible change on production when the file is served: `data-menu="footer"` returns to the footer group, so footer clicks are tagged again. Nothing else should differ; the whitespace-insensitive comparison showed no other difference.

The reverse rule (database wins; copy the row into git) is possible but not recommended: it would make the footer the one place where the database is authoritative, which the rest of the proposal avoids.

### (b) Reusable blocks: which stay blocks, and how they reach git

**Stay as blocks (`wp_block`), because pages reference them or code loads them by slug:**
- 8934, 8936, 8938, 8944, 8946 (the five lists plus Press list), 12749 (Volunteer banner), 12750 (Need help now), and 39396 (AW home content, by slug).
- 8940 and 8942 (Opportunities list, Campaigns list) stay as they are until the owner decides; they are unreferenced, not removed.

**Get into git through the existing bridge, not by hand:**
- Regenerate `tools/blocks-import/manifest.json` from live content (new md5s for every row, marked as read at the time). Only then should the shipped entries be trusted.
- Decide, one by one, whether `need-help-now`, `volunteer-banner`, `press-list`, `opportunities-list` and `campaign-event-date-strip` get `"ship": true`. The owner holds need-help-now; the others are currently false.
- Decide 39397 (aw-side-default-card) and 39095 (strip). Keep or retire is the owner's call; retiring means unpublishing to draft, not deleting.

**Not proposed:** replacing the page references with theme patterns (the hub list swap). The owner answered NO. Git's hub patterns (`assets/site/patterns/hub-*.php`, `volunteer-banner.php`, `help-now.php`) stay as they are.

### (c) Safe drift check

What it compares:
1. For each template part that the database overrides (currently: footer), the normalized content (whitespace removed) against the git file the site layer serves.
2. For each block in the manifest, the live md5 of the normalized content against the manifest's recorded value.
3. Each `wp_navigation` and `wp_global_styles` row's presence and count (no content comparison in the first version).
4. Each block referenced by a published page or by code, to confirm it exists and is `publish`.

Where and how it runs:
- It runs on demand from a checkout of this repository, not on a server. It reads the server with the same method used for this audit: a SELECT-only script piped to `bash -s` over SSH (`ssh … "SITE=… bash -s" < script.sh`), so nothing is written to the server. The earlier attempt to copy a probe file to production was refused and did not run.
- It writes its report only to the local worktree (for example `docs/drift-report-<date>.md`, not committed by default).
- It keys every block by slug and never by ID.

What it reports and what it does not do:
- It reports overrides, md5 differences, missing or unpublished referenced blocks, and rows with no reference. It exits non-zero on a difference so that a person sees it, but it does not block a deploy in the first version.
- It does not fix anything. Any change goes through the owner's approval and the normal route (PR for code, orchestrator push for server writes).
- Optional, owner's call: a read-only database user for this check, so that the check cannot write even by mistake. This is a server change and is not proposed without a yes.

Pre-requisites:
- Regenerate the manifest first (step b), or the first run will report every shipped list as drifted.

## 4. Decisions for the owner

1. **Footer:** approve the git-as-source rule, and the staging test before production is changed (a(2)).
2. **Manifest:** approve regeneration from live (a git change only).
3. **need-help-now (12750):** ship it to git, or keep the hold.
4. **aw-home-content and aw-side-default-card:** confirm how the two rows came to be on production.
5. **Blocks 8940 and 8942, and the Volunteer banner on the Opportunities and Campaigns pages:** the owner sees the mismatch; no change is proposed here.
6. **39397 and 39095:** keep or retire.
7. **The 33 imported rows (38093 to 38125) and "test" (37358):** list only. Owner decides; nothing is proposed for deletion.

## Appendix: imported and scratch rows (production)

Imported, `publish`, IDs 38093 to 38125 (33 rows): 38093 Help center with search and support cards; 38094 Waitlist call to action on a plum gradient; 38095 How we work section with colored principle cards; 38096 FAQ section with help card; 38097 Portfolio bento with photo tiles and colored tags; 38098 Heading, Features and Image Pattern; 38099 3 img; 38100 another block; 38101 banner op; 38102 block design; 38103 joinour team; 38104 3 column; 38105 author; 38106 event date banner; 38107 content grid; 38108 banner; 38109 banner op2; 38110 bento grid; 38111 bento 2; 38112 section; 38113 section again; 38114 secxxjlkh; 38115 event date strip; 38116 banner; 38117 copntct + sopcial; 38118 cta; 38119 dvcx; 38120 cddcdcd; 38121 ccdcdcdc; 38122 ccdcdc; 38123 social; 38124 banner; 38125 banner.

Also `publish`: 37358 "test" (16,151 bytes).

Note: the earlier summary said 36 rows in this range. The count from the database is 33.

Trashed, not touched: 12751 Helplines strip, 12752 Newsletter box, 12753 Claim your listing.
