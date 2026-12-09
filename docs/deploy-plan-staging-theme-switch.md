# Deploy plan: switching staging's theme folder to the repo layout

Status: **plan only, not deployed.** Written 9 Dec 2026 by the campaign-blocks session on `claude/campaign-blocks-a64382` (head f7d8fc41 before this doc). Read-only inspection of staging: a tar of `wp-content/themes/kits-by-wugweb` was copied to the scratchpad and read locally. Nothing on staging was written.

## 1. Blockers (stop before any swap)

1. **The candidate merge is not done.** `claude/campaign-templates-8f3b23` is based on 29 Nov, ten days behind `origin/wordpress-dev` (8 Dec). It changes 111 files, 55 of which also changed live since that base, and a test merge into this branch **conflicts in `assets/site/site.php`**. Under the owner's rule (CLAUDE.md, rule 1) it is not merged without the owner's yes. The plan assumes the merge is done, then re-checked.
2. **The repo theme calls functions that nothing defines on staging.** Checked over the whole theme (`themes/kits-by-wugweb`, all PHP, on the branch head):
   - 511 distinct `kits_*` / `aw_*` calls. 398 are defined in the theme.
   - **58** are defined only in `plugins/kits-core/`. Kits Core is not active on staging (not in `wp-content/plugins`), so these would be fatal on staging.
   - Of the 58, **23** are defined in staging's theme `inc/core/` (carry over, see 4a).
   - **41** are defined nowhere (not in the repo, not in staging, not in any active plugin). Examples: `aw_campaign_links`, `aw_set_campaign_links`, `aw_campaign_band`, `aw_campaign_link`, `kits_is_ingested`, `kits_field`, `kits_post_field_output`, `kits_site_screens`. Each needs code, a guard, or removal from the call site. A `function_exists` guard alone would hide, not fix, the missing behaviour on Home, Lab and the campaign pages.
   - Full lists are reproducible with `undef.py` in the scratchpad (not in the repo).
3. **The repo's `functions.php` does not load staging's `inc/core.php`.** Staging's `functions.php` loads `inc/core.php` (Kits Core's theme-side code, moved into the theme on 29 Nov), `inc/store.php`, `inc/theme-info.php`. The repo's `functions.php` loads `inc/store.php` but not `inc/core.php` or `inc/theme-info.php`. Adding those requires is a code change on the ship branch, not a copy.
4. **Staging-side edits would be overwritten** unless merged first (see 3).

## 2. What is on staging, what is in the repo

Layout: staging is flat (`site.php`, `css/`, `campaign/`, `content/`, `includes/`, `patterns/`, `templates/`, `parts/`, `theme.json` at the theme root). The repo keeps the site layer under `assets/site/` (`inc/site-layer.php` loads it from there). The new folder uses the repo layout. Staging-root paths map to `assets/site/...` for site-layer files; `functions.php`, `inc/`, `blocks/`, `parts/`, `tokens/`, `kits-registry.json` stay at the theme root.

Counts (staging theme: 544 files): 111 identical to the repo (after mapping), 126 differ, 307 have no repo equivalent at the mapped path.

## 3. Files that are newer on staging (edited there directly)

Direction is judged from the repo's last commit date for each file against staging's file mtime (server clock, shown in local time). mtimes show when a file changed on staging, not which copy is better.

| file | staging mtime | repo last commit | vs repo (lines) | one-line summary |
|---|---|---|---|---|
| `acf-json/group_aw_campaign.json` | 1 Dec 14:58 | 26 Nov | +8 / -4 | field title "Event" and field config changed |
| `acf-json/group_aw_campaign_document.json` | 1 Dec 14:58 | (same batch) | +5 / -2 | title "Document" |
| `acf-json/group_aw_campaign_social.json` | 1 Dec 14:58 | (same batch) | +5 / -2 | title "Social posts" |
| `acf-json/group_aw_legal.json` | 1 Dec 14:58 | (same batch) | +9 / -5 | title "Source" |
| `acf-json/group_aw_news.json` | 1 Dec 14:58 | (same batch) | +9 / -5 | title "Source" |
| `acf-json/group_aw_profile.json` | 1 Dec 14:58 | 27 Nov | +114 / -35 | large change to the profile field group (needs a field-by-field diff) |
| `content/meta.php` | 1 Dec 12:04 | 28 Nov | +3 / -12 | drops the `aw_meta_schema` guard block; content differs in both directions |
| `includes/campaign-tools.php` | 1 Dec 12:04 | 28 Nov | +21 / -132 | repo has 132 lines staging lacks; staging has 21 the repo lacks |
| `includes/press.php` | 1 Dec 14:59 | 28 Nov | +36 / -31 | `aw_press_group` guard region changed; content differs in both directions |
| `css/aw-home.css` (+ `.min.css`) | 9 Dec 11:51 | 28 Nov | +3 / -0 | bento margin rule (`7dc9135f` on Task 2's branch) |
| `site.php` | 9 Dec 11:51 | 9 Dec (f7d8fc41) | +28 / -64 | staging: `campaign-short` on no-kits path, `campaign/templates.php` require, `aw-names.php` require |
| `theme.json` | 9 Dec 11:51 | 29 Nov | +328 / -159 | `"Campaign · Type 1"` title and a large block of other changes |

Points to confirm with the owner:
- **Four files (`css/aw-home.css`, `site.php`, `theme.json`, `aw-home.min.css`) carry the same 11:51 mtime today, the same minute as commit f7d8fc41.** Confirm whether these were edited on staging or copied from a worktree; the answer decides whether the repo or staging is the reference.
- `includes/campaign-tools.php`, `content/meta.php`, `includes/press.php` changed on staging after the repo's last commit, but the content differs both ways. Do not auto-carry; decide per file.
- `acf-json/group_aw_profile.json` (+114/-35) needs a field-level diff before any choice.

## 4. Staging-only items (no repo equivalent at the mapped path)

### 4a. Must be carried over (loss = fatal or broken page)

- **`inc/core.php`, `inc/core/*.php` (incl. `inc/core/presets/*.php`), `inc/theme-info.php`, `content/scf-bridge.php`.** 23 functions the repo theme calls are defined only here: `kits_body_font_file`, `kits_chip`, `kits_count`, `kits_date`, `kits_datecard`, `kits_dd_open`, `kits_dd_render`, `kits_filter_bar`, `kits_filter_dropdown`, `kits_inter_hooks_on`, `kits_milestone_state`, `kits_option`, `kits_page_option`, `kits_post_share_html`, `kits_scf_active`, `kits_scf_groups`, `kits_scf_json_folder`, `kits_share_html`, `kits_share_payload`, `kits_simple_table`, `kits_term_url`, `kits_timeline`, `kits_timeline_today`. Needs the new `functions.php` requires (blocker 3). Not known to be safe to load alongside the repo's `kits-core`-free code; check for duplicate names before loading (`function_exists`).
- **`acf-json/` files with no repo equivalent**, about 33, e.g. `group_aw_press.json`, `group_kits_campaign.json`, `post_type_aw_campaign.json`, `post_type_aw_news.json`, `post_type_kits_card.json`, `taxonomy_kits_place.json`, `taxonomy_kits_source.json`, and the `kits-*` subfolder groups. The repo holds the matching `group_aw_*` and `post_type_aw_*` in `assets/site/acf-json/` in part. Carry the staging set into `assets/site/acf-json/` (the repo's SCF path), then confirm SCF reads it with `wp eval 'print_r( apply_filters( "acf/settings/load_json", array() ) );'`. Dependency: `secure-custom-fields` is active on staging.
- **Brand images and tiles:** `img/campaigns/*` (6 files: Lab rules and Supreme Court images), `img/tiles/*` (2), `img/google-maps.png`, `screenshot.png`, `site-icon.png`, `wordmark-light.svg`, `wordmark-dark.svg`. The repo has none at these paths; the campaign pages reference the `img/campaigns` files, so they must travel with the swap.
- **`css/kits-bento.css`, `styles/dark.json`**, `data/edit-screen-map.json` (repo has the same name under `assets/site/data/`; differs, see below).

### 4b. Legacy, probably retired. Owner decides; default is not to carry

- `blocks/` (about 100 dirs, e.g. `site-listing-*`, `card-*`, `footer`, `help`, `news-row`): no repo equivalent. Three PHP files on staging reference `blocks/`.
- `patterns/` (about 60, e.g. `footer-*`, `pricing-*`, `faq-*`, `hero-centered`, `page-home`): no repo equivalent. Five PHP files on staging reference them.
- `templates/blank.html`, `no-title.html`, `single-profile.html`, `single-directoryweb_listing.html`; `single-aw_listing.html` at root (repo has it under `assets/site/templates/`).
- `inc/core` admin screens only (`content-types.php`, `class-kits-simple-table.php`, `presets-scf.php`): needed only if the admin screens are kept.
- Before any of 4b is dropped, check whether live content or the DB uses the slugs: `wp db query` for `wp_posts.post_content` block names and `wp_options` template slugs on staging (read-only `SELECT`).

### 4c. Equivalent exists in the repo, different path

- `config.php`, `ops.php`, `staging.php`, `admin.php` (staging root) map to `assets/site/` in the repo. Differences exist (all four are older on staging; repo is the reference). Not lost.
- `kits-registry.json`, `readme.txt`, `style.css`, `languages/kits-by-wugweb.pot`, `tokens/*.json`: repo has them at the same path; repo is newer (commits 25 Nov to 29 Nov). Staging's `kits-registry.json` (116 KB) is larger than the repo's (64 KB): check before shipping whether staging's extra content is used.

## 5. Other surprises

- `theme-parts-screen.php` at root (staging) calls `kits_admin_head`, `kits_simple_table`, `kits_inter_hooks_on`. Admin-only; probably dead on the front end.
- Staging's `inc/blocks.php` calls `kits_option` (defined only in staging `inc/core`). The repo's `inc/blocks.php` is a different, smaller file. Confirm which one is loaded after the swap.
- Two `function_exists` guards are at odds: staging `includes/press.php` defines `aw_press_group` behind a guard; the repo's copy does too. If both files load, the first definition wins. Check the load order after the swap.

## 6. Exact steps (run by the orchestrator; nothing here has been run)

Preconditions: blockers 1-4 resolved on the ship branch; the ship branch built from `origin/wordpress-dev`; `git fetch origin && git checkout --detach origin/wordpress-dev` then `bash tools/kits-ship.sh` is the **production** path and does not apply here (staging is a direct copy, as the orchestrator set it up).

```bash
# 0. Backup the current staging theme (outside the theme folder; nothing deleted)
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 \
  'cd ~/domains/staging.animalwrites.in/public_html/wp-content/themes && tar -czf ~/aw-backups/kits-by-wugweb-pre-switch-$(date +%Y%m%d-%H%M).tar.gz kits-by-wugweb'

# 1. Build the new folder beside the old one from the ship branch (git archive, no deletes)
git archive <ship-sha> themes/kits-by-wugweb | tar -x -C /tmp/aw-next-build
rsync -a /tmp/aw-next-build/themes/kits-by-wugweb/ u544169507@46.28.45.135:~/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb-next/

# 2. Carry over the 4a items into kits-by-wugweb-next (copy, never move):
#    inc/core.php, inc/core/, inc/theme-info.php, content/scf-bridge.php,
#    acf-json extras (into assets/site/acf-json/), img/campaigns/, img/tiles/, brand images,
#    css/kits-bento.css, styles/dark.json. Owner decides the 4b items and the section 3 files.
#    Add the matching require lines to functions.php in kits-by-wugweb-next (code change, on the branch).

# 3. Checks BEFORE the swap (on kits-by-wugweb-next, read-only where possible)
ssh ... 'cd ~/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb-next && find . -name "*.php" -exec php -l {} \; | grep -v "No syntax errors" ; echo done'

# 4. Swap (two mv calls on the same disk; the old folder is kept)
ssh ... 'cd ~/domains/staging.animalwrites.in/public_html/wp-content/themes && mv kits-by-wugweb kits-by-wugweb-old && mv kits-by-wugweb-next kits-by-wugweb'

# 5. Checks after the swap (below) and the render comparison
```

Rollback (swap back; keeps the new folder as `kits-by-wugweb-failed` for diagnosis):

```bash
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 \
  'cd ~/domains/staging.animalwrites.in/public_html/wp-content/themes && mv kits-by-wugweb kits-by-wugweb-failed && mv kits-by-wugweb-old kits-by-wugweb && cd ~/domains/staging.animalwrites.in/public_html && wp cache flush'
```

## 7. Checks after the swap (read-only `wp eval` / `wp post get`)

**Block registry.** Expected: read-meta, badges, item-faq (RankWeb 2.7.0 via `rankweb_hub_blocks`), all 16 campaign blocks (13 original + story, home-hero, case-card; `animal-writes/campaign-*`), `animal-writes/error-centre`.

```bash
wp eval 'foreach ( array( "animal-writes/item-faq", "animal-writes/error-centre" ) as $n ) echo $n, " ", WP_Block_Type_Registry::get_instance()->is_registered( $n ) ? "yes" : "NO", "\n";'
wp eval 'echo count( array_filter( array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() ), fn( $n ) => str_starts_with( $n, "animal-writes/campaign-" ) ) ), " campaign blocks (expect 16)\n";'
wp eval 'echo function_exists( "aw_block_read_meta" ) ? "read-meta ok\n" : "read-meta MISSING\n"; echo function_exists( "aw_block_badges" ) ? "badges ok\n" : "badges MISSING\n";'
```

**Renders** (same method as the before-hashes: `apply_filters( 'the_content', $post->post_content )` via `wp eval`, so hashes are comparable). Pages: Home (57), Help (28162), Lab (13848), Animal rights (38079), Rabies (31896), one news single. Compare the sha256 prefix to the before hash.

| page | id | before sha256 (16) |
|---|---|---|
| Home | 57 | `74342163c46796f7` |
| news card (first kit-card on Home) | — | `b6efea75a6e21930` |
| Lab | 13848 | `8a88099a1e82cff8` |
| Animal rights | 38079 | `b6562380906fda80` |
| Help | 28162 | `d4310561639e5b6a` |
| Rabies | 31896 | `5b6356ee94eb7fc8` |
| news single | 30513 | **no before hash**: post content is empty and the public page redirects to login. Use a logged-in capture or pick a news post with content. |

Expected differences: the Home news card and the campaign blocks change (the switch changes the campaign and bento markup). Any change on Help or Rabies that is not in the ship diff is a regression. A fatal error in any render is a failure: rollback.

Also: `wp cache flush` and `wp rewrite flush` after the swap. The `wp eval` renders must be run once without cache and once after cache flush.

## 8. Known gaps

- No runtime in this session: the "after" renders and any visual check are for the orchestrator on staging.
- The 41 undefined functions (blocker 2) are not resolved here; the render checks will not catch a call that is only on an unlinked page. Grep the ship branch for them before the swap.
- The campaign-templates branch is not merged; its content is not in the ship candidate until the owner says yes.
