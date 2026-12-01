# On/Off as SCF's flag, field group clean-up, SCF settings audit: report (1 Dec 2026, staging only)

Branches: `scf-onoff-fieldgroups` (items 2 to 4: JSON, docs) and `content-types-tool` (item 1: PR 187, retargeted to `wordpress-dev`). Nothing on live.

## Item 0: plan copy
The attached `scf-schema-plan-1-dec.md` did not reach this session: the only copy on disk is the untracked one in the main checkout (25 KB, sections 1 to 7, no section 8). That file is added as it is, with section 8 below written from the prompt (SCF options, Tools). Nothing of the older text was dropped because nothing replaced it. Send the attached file to swap it in.

## Item 1: On/Off is SCF's `active` flag (PR 187)
`kits_content_type_set_active()` flips SCF's flag with SCF's own functions: a JSON-only definition is imported first (what SCF's Sync does), then `acf_update_internal_post_type_active_status()`. SCF writes the database copy and the JSON file together. The page's own option, migration and unregister step are gone; presets follow SCF's flag; code-only types are read only; Off keeps every item.
Tested on a local WordPress (not a copy of live), staging not touched:
| Check | Result |
|---|---|
| `aw_news` Off | not registered, no REST route (404), rewrite rules for its address 17 to 0, no menu item (4 matches to 0), JSON `active` false, SCF list inactive |
| `aw_news` On | registered, REST 200, 17 rewrite rules, menu back, JSON `active` true |
| Preset `kits_event` On, then Off | registers with its menu, then unregisters; JSON agrees both ways |
| JSON folder read-only | page reports "sync needed" (database changed, file not); nothing pretended |
| Page and a Resource with `kits_content_type` unregistered | both 200 and byte-identical to the normal output |
SCF adds `import_source`, `enable_acf_abilities`, `ai_description` and a machine path `local_file` to a JSON file it rewrites; the page removes `local_file` after SCF writes. Cost to know: a flip leaves a database copy of that type, so later edits to its JSON in git show in SCF as "Sync available" until synced (the "DB vs JSON" lock in `docs/pending.md`); the owner chose this on 1 Dec.
Not done: `kits_card` JSON: no `post_type_kits_card.json` exists in git; the staging entry is a SCF database record and is removed in SCF (or by a staging step the owner approves). `aw_social` joins the table (inactive); activate only after the site-layer test.

## Item 2: field groups
Done (JSON only, no meta key changed): titles Campaign details, Library source, News source, Library document, Campaign document, Social search terms, Photos and links; label placement top on all 28 groups. `kits_profile_org`, `kits_profile_campaign` and `evidence.item` are Post object fields (return ID, same stored value; the evidence item takes News and Press). `aw_ig_followers`, `aw_ig_posts`, `aw_g_reviews`, `aw_g_rating` are Number fields: live has 8 to 9 rows of each, every non-empty value numeric (0 not numeric).
New, inactive until the owner agrees (an active press group would show a second editor next to the existing "Coverage" box): `group_aw_press` (link, publisher, date as text `YYYY-MM-DD` because SCF's date picker stores `YYYYMMDD`, format, platform, `kits_press_about`, notes); `group_kits_campaign` (`kits_campaign` relationship, on news, Library, Resources, press, opportunity, social posts; no reader uses it before stages a to e); `kits_social_about` (Animal Writes, Campaign, Someone else) on `group_aw_social`.
`aw_press` meta keys on live (74 items): `aw_press_format` 74, `aw_press_group` 74, `aw_press_publisher` 74, `aw_press_url` 74, `aw_press_date` 73, `aw_press_fetch` 73, `aw_press_thumb_src` 70, `aw_press_platform` 67, `aw_press_query` 50, `aw_relevance` 44, `aw_press_notes` 34, `aw_press_logo` 29, `aw_review` 7, `aw_press_account` 5, `aw_press_video` 3, `aw_rel_org_auto` 2. `aw_press_group` is written by code from the format; the rest by the Coverage box and the fetch.
The five message-only campaign groups (`_dates`, `_document`, `_orgs`, `_outcome`, `_share`) hold one message field each; the box markup is printed by `aw_camp_*_box()` and saved by `save_post_aw_campaign` handlers (`includes/campaign-tools.php` 817 to 851, `campaign-record.php`). One "Campaign" group with five tabs is possible; nothing deleted. Without SCF the same boxes are plain meta boxes titled "Document" etc.
Staging only: `group_aw_listing_registrations_in` and `_removed_in` are not in git (git has the eight `group_aw_listing*` in `plugins/directoryweb/acf-json/`); not exported. "Awaiting save" on `group_directoryweb_listing_photos`: not investigated this round (needs the staging screen).

## Item 3: settings
- REST bases: plain bases would break `themes/kits-by-wugweb/assets/site/js/aw.js:446` (`/wp/v2/aw_listing`) and `tools/content/diwali-folds.js`; saved Query Loops and the workers not checked. No change.
- `aw_press`: not public, `show_in_rest` false: no block editor, which fits its "Coverage" box and title plus featured image. Intended as it stands.
- Tag-style taxonomies (Animals, Sources, Media usage, Linked campaigns): labels set to their own noun. `kits_content_type` description says pages, forms, surveys (JSON and code fallback).
- `kits_place` (820, hierarchical): checkbox tree in a scroll box; `kits_source` (537): tag box with type-ahead. Both work; no other box needed.
- Media type: still no terms; the term list waits for the owner.

## Item 4
No options page built. Trashed `uy` (id 29834 on live) is deleted only on the owner's yes. Plan section 8 records Export, Generate PHP and Import.

## Live (not an item here)
Live is at `4f43d8b` (deployed). Re-tag dry run on live: 24379, 144, 145: 1318 to 1313 (Legal); 168: 1332 to 1327 (Opportunity); 167: 1329,1332 to 1329; 169: 1333,1332 to 1333. Not applied: the owner asked to see the list first.

## Update after the owner's yes (1 Dec, late)
- **Live re-tag applied** (live at `4f43d8b`): 24379, 144, 145 now Legal; 168 Opportunity; 167 Internship only; 169 Event only; terms 1318 and 1332 removed (checked: both gone, the six items carry the expected terms).
- **Options page "uy" (id 29834) deleted** on live.
- **Press and Campaign groups activated** in this branch. Press: the Coverage box keeps only the preview refresh; the fields (including logo, account, thumbnail source and video, which the first draft left out) are SCF's, and the article-preview fetch now runs on `acf/save_post` so a link typed in the same save is used. Not tested on a WordPress with SCF this round; test on staging before merge. The plan copy in `docs/` is now the owner's merged plan (`Claude outputs/scf-schema-plan-1-dec.md`) plus one "done" line.

## State at the end of 1 Dec 2026 (checked on the server)
**Live** (`animalwrites.in`): back on `94f8b90`, the release before #185 and #186 (Rollback workflow, `release-20261129-0250-94f8b900`; `aw_deploy` checked out on the server; pages 200, no PHP errors). The live re-tag was undone with the script's `undo` mode: 24379, 144, 145 carry Notification again; 167 Internship + Volunteer; 168 Volunteer; 169 Event + Volunteer. Notification and Volunteer came back as new terms 2708 and 2709 (same slugs and parents). Options page "uy" (29834) stays deleted (owner). Custom Post Type UI (installed 04:18, no types) and Advanced Ads 2.0.34 (inactive) were not changed.
**`wordpress-dev`** still holds #185 and #186 (`4f43d8b`) while live is on `94f8b90`: a push or merge into `wordpress-dev` deploys through the Deploy check, so nothing is merged or shipped until the owner says so. #187 and #188 are open and green.
**Staging** runs its own Kits build (real folders and the `mu-plugins/animalwrites-*` site layers; Kits Core inactive; `aw_deploy` at `415e4ad`, not loaded). The changes were copied into that build over SSH, not through git:
- Field groups (`themes/kits-by-wugweb/acf-json/`, `plugins/directoryweb/acf-json/`): #188's titles and top labels; Profile org, campaign and evidence item as Post object (listings point at `directoryweb_listing`); Online followers, posts and reviews as Number (step 1), rating Number (step 0.1, max 5); "Photos and links"; `kits_social_about`; new active groups `group_aw_press` and `group_kits_campaign`. The two staging-only Registrations groups are left as they are (owner).
- `themes/kits-by-wugweb/includes/press.php`: #188's SCF mode (fields in SCF, preview fetch on `acf/save_post`).
- Settings → Content types: #187's table in `themes/kits-by-wugweb/inc/core/content-types.php` (loaded from `inc/core.php`, shown on the existing `kits-content-types` screen); On/Off is SCF's Activate/Deactivate.
- Cards removed: SCF record, field group and the preset entry in `inc/core/presets.php`. Media type removed (no terms). "Photos and support" JSON written (was "Awaiting save"). Places and Animals attached to `page`. Tag-style taxonomy labels and the Content type description as in #188.
- SCF on staging: 9 taxonomies, 14 post types, 26 field groups, nothing waiting to sync. PlanWeb taxonomies stay `planweb_*` (the PlanWeb session's work).
These edits are not in the Kits source; a rebuild of staging from it, or `tools/staging/refresh.sh`, would drop them.
