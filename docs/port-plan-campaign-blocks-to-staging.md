# Port plan: campaign blocks, error centre, pattern groups and item-FAQ into staging's flattened theme

Status: **plan and script only. Not deployed.** Written 9 Dec 2026 by the campaign-blocks session. Replaces the theme-switch approach in `docs/deploy-plan-staging-theme-switch.md` (kept for reference). The port touches staging's live theme in place, one file at a time, each with an anchor check.

The script is `docs/port-campaign-blocks-to-staging.sh`. It was run on a local copy of staging's theme (scratchpad, not the server): all steps passed, `php -l` clean, no function name clashes (checked for every new file against every staging definition), 38 entries changed (5 new, 33 patched).

## 0. Scope decisions

- **No merge of `claude/campaign-templates-8f3b23` is needed for this port.** Task 2's changes are already on staging (orchestrator's hand port: bento margin in `css/aw-home.css`, `campaign/templates.php`, `campaign/templates/type-2.html`, the Type 1 title in `theme.json`, `campaign-short` on the no-kits path). The merge stays held until the owner decides on the reconciliation (section 7).
- **The 2d680103 changes are not in this port.** Commit `2d680103` (Cowork, 6 Dec: FAQ accordion, bento tiles, two-column campaign news, Sources block on campaigns) is in this branch's history. It is on the local `wordpress-dev`, not on `origin/wordpress-dev` or the live branch. Staging has none of its content (for example `aw-single.css` has no Sources-arrow rule). It touches `assets/css/kit.css`, `kit.js`, `kit.min.css`, `campaign/css/campaign.css`, `aw-single.css` (+min), and `includes/item-head.php`. It is not part of the list you gave, so it is left out. Decide separately.
- **Pattern gallery (`8833620f`):** the category registration and the `Categories:` headers only. Nothing else in those pattern files is changed.

## 1. Files: new on staging (copied from the repo, none exist on staging)

| repo path | staging path | note |
|---|---|---|
| `themes/kits-by-wugweb/blocks/campaign/` (16 `block.json`, `render.php`, `campaign-edit.js`) | `blocks/campaign/` | 16 block types: `animal-writes/campaign-*` |
| `blocks/error-centre/block.json`, `render.php` | `blocks/error-centre/` | `animal-writes/error-centre` |
| `inc/campaign-blocks.php` | `inc/campaign-blocks.php` | registers the 16 blocks and the Campaign inserter category |
| `inc/error-page-block.php` | `inc/error-page-block.php` | registers the error-centre block |
| `assets/site/patterns/campaign-lab-rules-2026.php` | `patterns/campaign-lab-rules-2026.php` | copy of Lab page 13848 as a pattern (`aw-campaign`) |

Blocks and inc are at the theme root in both layouts, so no path mapping applies to them.

## 2. Files: exist on staging, minimal patch (not an overwrite)

| staging file | change | why |
|---|---|---|
| `functions.php` | two `require_once` lines added after line 21 (`inc/blocks.php`): `campaign-blocks.php`, `error-page-block.php` | loads the new block files |
| `site.php` | line 241 (the one `animal-writes` category) replaced by the six categories: `aw-campaign`, `aw-home`, `aw-cards`, `aw-hubs`, `animal-writes`, `system` | the Appearance → Patterns groups (`8833620f`) |
| `content/hub-blocks.php` | line 23: the list is kept in `$kits_hub_blocks`; after line 66, the list passes through `rankweb_hub_blocks` | RankWeb 2.7.0 adds `animal-writes/item-faq` through that filter; without it the FAQ block never registers (confirmed: `has_filter` yes, `item-faq` absent on staging) |
| `templates/404.html` | the `<main>` group (lines 3–27) replaced by the repo's group with `<!-- wp:animal-writes/error-centre {"code":"404"} /-->` (repo lines 3–5). Lines 1–2 and 28 onward unchanged. Result is byte-identical to the repo's 404 | error centre on the 404 page |
| `patterns/campaign.php` | `Categories: featured` → `Categories: aw-campaign`; the hero group wrapped in `<!-- wp:animal-writes/campaign-hero {"tone":"none"} -->` (depth-counted, closes after the group) | campaign hero block; the rest of the file is staging's own |
| 29 pattern files (`patterns/*.php`: animal-law, aw-content, aw-default-card, aw-lab, aw-pair, aw-sc, aw1-story, campaign, festive, find-help, guide-cta, help-now, hero, home-share, hub-campaigns, hub-directory, hub-library, hub-news, hub-opportunities, hub-press, hub-resources, learn, people-about, people-row, rabies-card, take-part-cards, take-part, volunteer-banner, whats-happening) | only the `Categories:` line set to the repo's value | the gallery groups. The rest of each file differs on staging for some files (help-now 168 lines, people-row 72, hub-directory 18); those differences are left alone |

## 3. Files: not ported, and why

| repo file | status on staging | decision |
|---|---|---|
| `assets/site/includes/card-helpers.php` | staging already defines `kits_icon`, `kits_badge` (inc/core/primitives.php) and the `aw_*` wrappers (includes/aw-names.php) | not ported. The repo copy is guarded; staging's copies win anyway |
| `inc/site-shims.php` | staging has its own (2,689 bytes) | not ported. The repo copy is a different version; leave staging's |
| `site.php` (campaign-short, else branch, card-helpers require) | staging already loads `campaign-short` in the no-kits module list and has its own content layer loading | not ported except the category line (section 2) |
| `theme.json`, `css/aw-home.css` (+min), `campaign/templates.php`, `campaign/templates/type-2.html`, `site.php` require of `campaign/templates.php` | already on staging (orchestrator's hand port, 9 Dec 11:51) | nothing to do |
| `2d680103` files (section 0) | not on staging | left out; separate decision |

## 4. Helpers: does anything the port calls go missing on staging?

- The new files call no function that staging lacks. Checked: `inc/campaign-blocks.php` and `inc/error-page-block.php` call only their own functions; the block `render.php` files call no `kits_*`/`aw_*` function.
- `blocks/campaign/render.php` relies on the `render_block` filter in `includes/campaign-tools.php`. Staging's `campaign-tools.php` has the same classes (`aw-camp-open`, `aw-camp-closed`, `aw-camp-pre`, `aw-camp-if-*`, `render_block`, four uses each in both versions).
- `item-faq` needs `aw_block_item_faq` from RankWeb's FAQ module, which is loaded on staging (RankWeb 2.7.0, active).
- `read-meta` and `badges` (`aw_block_read_meta`, `aw_block_badges`) are defined in staging's `content/hub-blocks.php`; they register through `aw_hub_blocks` and are already present there.

## 5. Answers to your questions

- **400 and 500 pages:** there are no `400.html` or `500.html` templates in the repo or on staging. Commit `f109ff99` changed only `templates/404.html` (plus the block files). The 400/500 pages exist only as `animal-writes/error-centre` (code attribute). Nothing to port for them; if you want them served, a template per code is a separate change.
- **Staging's 404 vs what I changed:** staging's 404 is the older hand-written version (heading, paragraph, search, buttons in one group). The port replaces that group with the error-centre block. Outside the group the files were already identical.

## 6. Steps (run by the orchestrator; nothing here has been run on the server)

### 6.1 Kit

On the workstation, after this plan is committed (use that commit's hash for `<kit-sha>`):

```bash
cd "/Users/abcom/Documents/GitHub/Animal Writes/.claude/worktrees/campaign-blocks-a64382"
git archive <kit-sha> themes/kits-by-wugweb docs/port-campaign-blocks-to-staging.sh | gzip > /tmp/aw-port-kit.tgz
scp -P 65002 -i ~/.ssh/hostinger_aw /tmp/aw-port-kit.tgz u544169507@46.28.45.135:~/aw-port-kit.tgz
```

Note: `git archive` writes the kit under the repo's paths: `themes/kits-by-wugweb/...` and `docs/port-campaign-blocks-to-staging.sh`.

### 6.2 Backup and port (on staging, one command)

The script writes its own backup of every file it changes, and refuses to run if the backup folder exists. It deletes nothing.

```bash
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 '
  mkdir -p ~/aw-port && tar -xzf ~/aw-port-kit.tgz -C ~/aw-port &&
  STG=~/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb &&
  tar -czf ~/aw-backups/kits-by-wugweb-pre-port-$(date +%Y%m%d-%H%M).tar.gz -C ~/domains/staging.animalwrites.in/public_html/wp-content/themes kits-by-wugweb &&
  sh ~/aw-port/docs/port-campaign-blocks-to-staging.sh "$STG" ~/aw-port/themes/kits-by-wugweb ~/aw-backups/port-files-$(date +%Y%m%d-%H%M)'
```

The full-theme tarball is the first backup; the script's own copies are the per-file backups. Both are kept.

### 6.3 Cache and checks

```bash
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'cd ~/domains/staging.animalwrites.in/public_html && wp cache flush'
```

Checks (read-only `wp eval`):

```bash
wp eval 'foreach ( array( "animal-writes/item-faq", "animal-writes/error-centre", "animal-writes/campaign-hero", "animal-writes/read-meta", "animal-writes/badges" ) as $n ) echo $n, " ", WP_Block_Type_Registry::get_instance()->is_registered( $n ) ? "yes" : "NO", "\n";'
wp eval 'echo count( array_filter( array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() ), fn( $n ) => str_starts_with( $n, "animal-writes/campaign-" ) ) ), " campaign blocks (expect 16)\n";'
wp eval 'echo implode( ", ", array_column( WP_Block_Pattern_Categories_Registry::get_instance()->get_all_registered(), "name" ) ), "\n";'
```

Renders. Same method as the before-hashes (`apply_filters( 'the_content', ... )` through `wp eval`, sha256 prefix). Expected results are in section 6.4.

```bash
wp eval 'foreach ( array( 57, 28162, 13848, 38079, 31896 ) as $id ) { global $post; $post = get_post( $id ); setup_postdata( $post ); $h = apply_filters( "the_content", $post->post_content ); echo "$id ", strlen( $h ), " ", substr( hash( "sha256", $h ), 0, 16 ), "\n"; wp_reset_postdata(); }'
wp eval '$h = do_blocks( file_get_contents( get_template_directory() . "/templates/404.html" ) ); echo "404 ", strlen( $h ), " ", substr( hash( "sha256", $h ), 0, 16 ), "\n";'
```

Also check the page does not fatal (look at the output of each command: no "Fatal" line).

### 6.4 Expected results

| page | before sha256 (16) | expected after |
|---|---|---|
| Home 57 | `74342163c46796f7` | no change (pattern `Categories:` lines are not rendered; the hub list change only adds a block that Home does not place) |
| Help 28162 | `d4310561639e5b6a` | no change |
| Lab 13848 | `8a88099a1e82cff8` | no change (page holds its own markup; the pattern copy is a separate pattern) |
| Animal rights 38079 | `b6562380906fda80` | **changes**: the Item FAQ block now registers and renders its FAQ |
| Rabies 31896 | `5b6356ee94eb7fc8` | no change expected; if it changes, check it uses `animal-writes/item-faq` |
| 404 template | `3515dd027f16d37c` | **changes**: error-centre block replaces the old main group |

Any change on Help, Lab or Home that is not explained by the list above is a regression: roll back (section 6.5).

The pattern category names and the block count are not in `the_content` output, so the registry checks above are their evidence. Expected pattern categories: aw-campaign, aw-home, aw-cards, aw-hubs, animal-writes, system (order may differ).

### 6.5 Rollback

The script's backup folder holds every file it changed, with its original path under the backup root. The new files are not in it (they did not exist before), so the rollback moves them aside rather than deleting them.

```bash
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 '
  STG=~/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb
  B=$(ls -dt ~/aw-backups/port-files-* | head -1)
  cp -p "$B/functions.php" "$B/site.php" "$STG/" &&
  cp -p "$B/content/hub-blocks.php" "$STG/content/" &&
  cp -p "$B/templates/404.html" "$STG/templates/" &&
  cp -p "$B/patterns/"*.php "$STG/patterns/" &&
  mkdir -p ~/aw-backups/port-new-files-rollback &&
  mv "$STG/blocks/campaign" "$STG/blocks/error-centre" "$STG/inc/campaign-blocks.php" "$STG/inc/error-page-block.php" "$STG/patterns/campaign-lab-rules-2026.php" ~/aw-backups/port-new-files-rollback/ &&
  cd ~/domains/staging.animalwrites.in/public_html && wp cache flush'
```

Then re-run the section 6.3 `wp eval` before-hashes and confirm they match the before column. The full-theme tarball from 6.2 is the last resort.

## 7. Repo ↔ staging reconciliation (separate project, not started here)

Not part of this port; recorded in `docs/pending.md`. Staging-newer files that the repo does not have (or has differently) include: `acf-json/group_aw_*` (1 Dec), `content/meta.php`, `includes/campaign-tools.php`, `includes/press.php`, `inc/core.php` and `inc/core/*` (Kits Core's theme-side code), and about 160 legacy `blocks/` and `patterns/` files. Each needs its own decision.

## 8. Known gaps

- No runtime here. The "after" renders and the visual check are for the orchestrator on staging.
- Staging's `campaign-tools.php` and the repo's differ by 132 lines (repo newer in some places, staging newer in others). The port relies on the block-class logic being the same in both, which the grep check confirms, not on a full diff.
- The 2d680103 content is not on staging (section 0).
