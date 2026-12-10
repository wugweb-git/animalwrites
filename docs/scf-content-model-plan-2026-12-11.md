
## 7. Dependency pass (run 11 Dec, before any move)

Grep of each file that would move (`content/content-types.php`, `content/meta.php`, `content/tags.php`, `content/hubs.php`, `content/pages.php`, `includes/press.php`, `includes/social-posts.php`). A function is listed when it is called in that file and defined in another file.

- **Kits Core** (`plugins/kits-core/...`), not loaded on staging: `kits_content_type_is_off` (content-types.php, press.php), `kits_scf_active` (pages.php), `kits_term_url`, `kits_icon`, `kits_chip`, `kits_badge`, `kits_count`, `kits_dd_render`, `kits_date`, `kits_category_image_id` (`primitives.php`, `category-images.php`), `aw_set_campaign_links`, `aw_campaign_links` (`campaign-links.php`), `aw_ff_form`, `aw_report_url`, `aw_report_get_item` (`forms/compat.php`), `aw_core_simple_table`, `aw_use_component_style`, `aw_open_opportunities_meta_query` (`ops/compat.php`), `kits_preview_only_ids` (`preview.php`), the `kits_site_screen*` and `kits_modules_*` admin helpers (`admin-layer/`).
- **DirectoryWeb** (`plugins/directoryweb/...`): `directoryweb_meta_schema` and the `directoryweb_listing_*` / `directoryweb_sanitize_meta` helpers (`listing-meta.php`), `aw_directory_query_vars` (`directory.php`). Loaded on prod and staging, but meta.php already guards them with `function_exists`.
- **SourceWeb** (`plugins/sourceweb/...`): `aw_sources_config` (tags.php), `aw_find_by_source` (ingest.php), `aw_find_by_title`, `aw_relevance_store` (relevance.php).
- **Theme, other files** (these move with the code or stay as is): `aw_active_sort`, `aw_filter_clauses`, `aw_active_filters`, `aw_text` (`content/systems.php`), `aw_type_icon`, `aw_news_meta_row`, `aw_legal_kind_tag` (`content/hub-blocks.php`), `aw_hub_url`, `aw_tag_section`, `aw_category_help_types` (`hubs.php`, `tags.php`, `model.php`), `aw_item_here`, `aw_item_editor_preview` (`includes/item-head.php`), `aw_campaign_short_clean` (`campaign-short.php`).

**Consequence.** A must-use plugin that calls any Kits Core or SourceWeb function unguarded would fatal on staging, where Kits Core is off. Each of those calls needs a `function_exists` guard, a copy inside the new plugin, or a decision that the feature is switched off without the plugin. That is a per-function owner decision. **Not verified:** whether guards keep the output identical on prod (needs a before/after run).

## 8. Baselines (read-only, saved)

- `docs/scf-baselines/prod-2026-12-11.txt`: post types, taxonomies and rewrite rules on `animalwrites.in`.
- `docs/scf-baselines/staging-2026-12-11.txt`: the same on `staging.animalwrites.in`.

Differences seen in the baselines:
- Post type `aw_listing` on prod; `directoryweb_listing` on staging (the same DirectoryWeb type under two names). Not moved by this plan, but the key list in section 3 must say which one each site uses.
- `aw_social` and `aw_message` are registered on prod, not on staging.
- `aw_report`, `aw_volunteer`, `aw_claim` are registered on prod, not on staging.
- Staging has `advanced_ads` and `advanced_ads_plcmnt`, which prod does not have.

## 9. Blockers before any code moves

1. **No must-use deploy path.** `tools/kits-ship.sh` symlinks only `aw_deploy/plugins/*` into `wp-content/plugins`. Nothing in the repo copies a must-use plugin to `wp-content/mu-plugins`, so a must-use plugin is not shipped to prod today. `tools/staging/refresh.sh` copies only the staging guard. A ship change is needed, which is shipping tooling, not a content change. **Owner decision.**
2. **Kits Core dependency** (section 7): every moved call to a Kits Core, SourceWeb or theme helper needs a guard or a copy. Output must stay identical; not verified.
3. **Registry.** `tools/ci/registry_check.py` requires every `animal-writes/*` block to have an entry in `kits-registry.json`. Moving the blocks out of the theme's registry scope may fail the check. The owner's rule says "No Registry". Decide whether the check changes or the blocks keep their entries.
4. **Theme copies check.** `tools/ci/theme_copies.py` requires the theme's site files listed in its `REQUIRED` tuple. Moving the content code does not touch that list, but it has to be confirmed against the actual commit (not verified until the change is built).
5. **Staging host.** The staging host is the same SSH host as production (`46.28.45.135`), path `~/domains/staging.animalwrites.in/public_html`, as the peer said. Reads done; no writes.

## 10. Test list (for staging, to run after each commit)

1. Save the front-end URL list (every hub, every type's single and archive, `/category/…`, `/tag/…`, the sitemap) and the body md5 of each page, before the change.
2. After the change, run the same list. Same status codes and same body md5 for static pages. Dynamic pages (search, counts, dates) are compared by eye and marked "not compared".
3. `wp post-type list`, `wp taxonomy list`, `wp rewrite list` must equal the baselines in section 8, except for the planned moves.
4. `wp eval` on SCF's field groups: the count must not drop.

## Not verified (this run)

- Guards for Kits Core and SourceWeb calls: not written, so output is unverified.
- The must-use plugin: nothing built, so PHPCS and PHPStan were not run.
- Blocks plugin: not built; registry check outcome unknown.
- SCF JSON arguments vs the theme fallbacks: not compared.
- Exact rewrite slugs on prod and staging: the baseline lists them, but they have not been compared with the code (section 3).
- Front-end output: nothing rendered before or after.

## 11. Decisions from the staging audit (11 Dec, after section 9)

1. **One plugin, not two.** `plugins/animal-writes-site/` holds the moved code and the site blocks. It replaces the mu-plugin and `animal-writes-blocks` from sections 2 and 9. `plugins/*` is linked on production by `kits-ship.sh`, so no ship-tooling change is needed. Patterns come into this plugin later (Boy 4); no `patterns/` folder is created in it, and the theme's `patterns/` is untouched.
2. **SCF JSON lives in the plugin, not in `site-content/`.** `site-content/` at the repo root would not reach production, because only `plugins/*` is linked. So the JSON is in `plugins/animal-writes-site/acf-json/`. `includes/scf-json.php` loads it through `acf/settings/load_json` and saves 22 keys back to it (the keys the theme's Kits Core bridge saved before).
3. **Guard rule.** Every call that needs Kits Core, SourceWeb or DirectoryWeb is guarded with `function_exists` (or the plugin's own constant) and made at hook time (init or later), never at file load. No copies of Kits Core code.
4. **Registry.** No change to `tools/ci/registry_check.py`. The blocks keep their entries in `kits-registry.json`. No new registry work.

### 11a. Commit 1 (`c6f2eb05`, branch `claude/scf-site-plugin`)

- Moved 15 files: the theme's `assets/site/acf-json/` to `plugins/animal-writes-site/acf-json/` (`git mv`, contents unchanged, all parse).
- Added `plugins/animal-writes-site/animal-writes-site.php` (header, `AW_SITE_DIR`) and `includes/scf-json.php` (load path, 22 save filters, `aw_site_scf_keys()`).
- Theme `content/scf.php`: removed the `kits_scf_json_folder()` call for the theme folder. The theme has no `acf-json/` now.
- Checks: `php -l` on the three changed PHP files; `tools/ci/theme_copies.py` passes; `tools/ci/registry_check.py` passes (its unused-class warnings were already there); a stubbed-WordPress harness showed the load path and the group save path resolve to the plugin folder.

**Guarded calls, commit 1.** Only one: `kits_scf_json_folder()` (Kits Core). It is removed, not guarded, because the folder it served no longer exists. Other calls move in later commits and are listed in 11b.

### 11b. Findings that change the plan (commit 1)

- **Deploy order.** If the theme's folder is gone but the plugin is not active, SCF has no field groups and no post types. The plugin must be activated in the same step that ships this commit. Production activation is a yes from the owner.
- **Staging behaviour changes.** The theme's content layer loads only when `KITS_CORE_LOADED` is defined (`site.php`, the `content/` loop). Today, staging without Kits Core runs none of this code. Once the plugin is active there, SCF registers the 6 post types and the field groups on staging, with Kits Core off. This is a change in what staging shows and must be approved before activation.
- **Seven group keys have no file in git.** The bridge list (`AW_SCF_GROUPS`) names `group_aw_legal_document`, `group_aw_campaign_dates`, `group_aw_campaign_document`, `group_aw_campaign_orgs`, `group_aw_campaign_outcome`, `group_aw_campaign_share` and `group_aw_campaign_social`, but the theme folder never held them. `data/edit-screen-map.json` says they were in `animal-writes-core/acf-json/`. **Not verified** where they live now. They are kept in `aw_site_scf_keys()` so saves still go to the plugin folder.
- **Doc strings still name the old folder.** `includes/social-posts.php:1255-1256`, `includes/campaign-tools.php:869`, `content/faq-data.php:42`, `data/edit-screen-map.json` and the `scf.php` header comment say `acf-json/`. They are comments and admin-help text, not code paths. Left as is; to be updated with the blocks commit.
- **Not run:** PHPCS (not installed locally; the Deploy check's PHPCS step runs it on the PR), SCF's own load on a live WordPress (no staging write allowed), and the URL and md5 comparison (needs a staging activation first).

### 11c. Still to do

- Commit 2: code move from the theme into the plugin, with a guard on each Kits Core, SourceWeb and DirectoryWeb call. The table of guarded calls (prod behaviour, staging behaviour) goes here.
- Commit 3: site blocks into the plugin.

### 11d. Commit 2: content types, tags and meta (`8dab26c7`)

Moved to `plugins/animal-writes-site/content/`: `content-types.php`, `tags.php`, `meta.php`. Loaded on `plugins_loaded` (`includes/content-model.php`) behind `aw_site_content_model_enabled()`, which returns `defined( 'KITS_CORE_LOADED' )`, the gate the theme used.

**Gate and fallbacks (staging owner decision pending).**
- `aw_site_content_model_enabled()` is the one gate. Staging keeps it off, so staging is unchanged. Turning staging on later is a one-line change in that function.
- **Temporary fallbacks**, to remove once the plugin is active on both sites: `content/scf.php` loads the plugin's `acf-json/` while `AW_SITE_DIR` is undefined (load only, never save); `site.php` loads the three moved content files from the plugin folder while it is undefined. Both run under the theme's own gate, so staging stays unchanged.

**Guarded calls leaving the moved code.** "Prod" means Kits Core loaded and the theme active (today). "Staging" means the gate is off.

| Call (file:line) | Defined in | Guard | Prod | Staging |
|---|---|---|---|---|
| `kits_content_type_is_off` (content-types.php:120) | Kits Core `includes/content-types.php` | `function_exists` in the same `if` | unchanged | not reached |
| `directoryweb_meta_schema` (meta.php:108, 129, 172) | DirectoryWeb `includes/listing-meta.php` | `function_exists` ternary / `if` | unchanged | not reached |
| `directoryweb_sanitize_meta` (meta.php:130) | DirectoryWeb | **added** `function_exists` on this call (was covered only by the schema check) | unchanged | not reached |
| `directoryweb_phone_never_publish`, `_listing_phones`, `_listing_hours`, `_listing_put_phone`, `_listing_first_phone`, `_hours_rows_spec` (meta.php:216-266) | DirectoryWeb | `function_exists` on the call or enclosing `if` | unchanged | not reached |
| `directoryweb_set_listing_list` (meta.php:238) | DirectoryWeb | `function_exists` on the call | unchanged | not reached |
| `aw_camp_short_clean` (meta.php:143) | theme `includes/campaign-short.php` | `function_exists`; fallback `sanitize_title()` | unchanged | not reached |
| `aw_active_sort` (tags.php:78) | theme `content/systems.php` | `function_exists` → early return (no sort) | unchanged | not reached |
| `aw_sources_config` (tags.php:92) | SourceWeb `includes/sources-config.php` | `function_exists` → empty array | unchanged | not reached |
| `aw_type_icon` (tags.php:211, 213) | theme `content/hub-blocks.php` | `function_exists` at tags.php:207 → `''` | unchanged | not reached |
| `kits_term_url` (tags.php:241) | Kits Core `includes/primitives.php` | **added** `function_exists` → no note (was unguarded) | unchanged | not reached |

**Load-time calls.** The moved files make no Kits Core or theme call at load. Their top-level code is hook registration and constants only, checked by reading the files. The stub-WordPress harness showed `aw_post_types`, `aw_meta_schema` and `aw_sanitize_meta` are defined when the gate is on and absent when it is off.

**Not verified:** the theme files that call these helpers (`hubs.php`, `pages.php`, `hub-blocks.php`) still load only on prod. On a theme swap they must be guarded or moved in a later commit. The `category-moves.php` file hooks only `parse_request`, so it does not depend on the order of the moved files.

### 11e. The seven "missing" group keys: merged, not missing

The bridge list named seven keys with no file in the repo. Evidence (`plugins/animal-writes-site/acf-json/`):

- **Merged into `group_aw_campaign.json` as tabs:** `field_tab_group_aw_campaign_dates`, `_document`, `_orgs`, `_outcome`, `_share`, `_social`. Six tabs, with their fields in the same file (`field_aw_campaign_event_date`, `_campaign_doc`, `_sc_*`, `_social_terms`, and others).
- **Merged into `group_aw_legal.json` as a tab:** `field_tab_group_aw_legal_document`, then `field_aw_legal_file_id`, `_file_url`, `_legal_number`, `_legal_force`.

So none of the seven is absent. They stay in `aw_site_scf_keys()` so a save of any of them still lands in the plugin folder. The old exports in `docs/staging-live/acf-export-*/` (`group_group_aw_campaign_dates.json`, `group_group_aw_legal_document.json`) are the separate groups from before the merge; they are not in git and are not loaded. **Not verified:** whether any site still has those old groups in its database.

### 11f. Commit 3: sponsored blocks (`dc87121e`); hub blocks not moved

**Moved:** `includes/sponsored-blocks.php` to `plugins/animal-writes-site/blocks/sponsored-blocks.php`, loaded by `includes/blocks.php` on `plugins_loaded` under the same gate. It registers `animal-writes/sponsored-item` and `animal-writes/sponsored-banner`.

| Call (sponsored-blocks.php) | Defined in | Guard | Prod | Staging |
|---|---|---|---|---|
| `kits_badge` (label, in `aw_sponsored_label`, called from the banner only) | Kits Core `includes/primitives.php` | render returns `''` when missing (both blocks) | unchanged | block not registered |
| `aw_is_sponsored` | plugin `blocks/sponsored-blocks.php` (moved from theme `content/pages.php`, Codex finding on #203) | item render returns `''` when missing | unchanged | not reached |
| `aw_use_component_style` (×3) | Kits Core `includes/ops/compat.php` | `function_exists` on each call | unchanged | not reached |
| `aw_text` | theme `content/systems.php` | already `function_exists` (fallback `get_the_excerpt`) | unchanged | not reached |

The sponsored blocks need Kits Core for the badge (`kits_badge`): without it the item and the banner render nothing. The theme's own callers of `aw_is_sponsored` (the card badge and the `the_content` filter in `pages.php`) use the plugin's copy, which the theme's fallback loads while the plugin is inactive.

`content/block-states.php` (the theme's block preview) already checks `function_exists('aw_block_sponsored_item')` and `_banner` before calling them. Those functions exist only while the gate is on.

**Not moved, with reasons.**
- **`hub-blocks.php`** (906 lines, about 95 call sites in a grep scan of 11 Dec) calls into Kits Core, SourceWeb, DirectoryWeb and the theme. Many have no guard: `kits_icon`, `kits_date`, `aw_use_component_style`, `aw_hub_total`, `aw_hub_url`, `aw_source_*`, `aw_listing_*` and others. It needs its own pass with a guard decision per call. Until then it stays in the theme's content layer, and the theme keeps loading it. The plugin does not depend on it.
- **`kits/hero`** (`inc/blocks.php`, `blocks/hero/block.json`) is the distributed Kits theme's own block, not the site's. Moving it would remove it from every Kits theme. Left in the theme. Section 1 still lists it under the blocks; this note overrides that row.

**Not verified:** the hub blocks' editor script (`kits_site_uri('js/hub-blocks.js')`) still resolves to the theme. Moving that asset is a separate decision.

### 11g. Scope of this PR, and the runtime proof (staging audit, 11 Dec)

**This PR covers, and only covers:** the SCF Local JSON (15 files, 11a); the content types, tags and meta (`content-types.php`, `tags.php`, `meta.php`, 11d); and the sponsored blocks (11f). Everything else stays in the theme, including `hub-blocks.php`, `kits/hero`, the theme's patterns and the other content files.

**Staging gate:** unchanged (`aw_site_content_model_enabled()` returns `defined('KITS_CORE_LOADED')`) until the owner answers. Staging therefore runs none of the moved code.

**Runtime proof, in the Deploy check.** Staging cannot show this (its gate is off), so `tools/ci/smoke.sh` does it on the throwaway WordPress that the Deploy check boots, with Kits Core active (the gate on):
- SCF 6.9.11 (the production version) is installed from wordpress.org, as on the live site.
- `animal-writes-site` is activated before the items are created.
- `tools/ci/aw-site-snapshot.php` prints the post types, taxonomies with their object types and rewrite slugs, the rewrite rules (flushed, hashed), the two sponsored block registrations, the meta key counts of four content types, and the SCF field group keys.
- The snapshot runs with the plugin active, then with it inactive (the theme's fallback path, which production runs until the plugin is active), and the two outputs must be identical. The check also requires the four content types, `category` and `post_tag`, both sponsored blocks, and at least one SCF field group.

**Not covered by the proof:** the comparison is active against inactive, not against the pre-move commit. Hub blocks, patterns and every other theme file are outside it. Front-end output is checked only by the existing page-load checks.

### 11h. Phase 2 (stacked on claude/scf-site-plugin; owner: "do it")

| Item | Commit | What moved | Left in the theme, and why |
|---|---|---|---|
| 1 content types | 5c98614c | `register_post_type` blocks for aw_press, aw_social (still gated by `aw_social_on()`, so off as before) and aw_message → `content/module-types.php` | Each module's other code (screens, fields, helpers) stays in the theme. |
| 3 has_archive filter | 38bf3937 | `register_post_type_args` filter → `content/type-args.php`; reads the theme's `AW_HUBS` at hook time, guarded with `defined()` (no copy of the list) | `AW_HUBS` itself stays in the theme (site config). |
| 2 shortcodes | (this commit) | Registrations stay in `content/shortcodes.php`. The 19 callbacks that move unchanged there are closures, so their bodies were already in the plugin. The 30 helpers they call are cut from the theme into `content/shortcodes/{campaign-record,campaign-tools,helpers-public,hub-blocks,hubs,model,pages,sections,systems}.php` (one definition each; the theme's fallback and the plugin load them). `aw_contact_form` (named callback) moved too. | **Stop-list (not moved; they register only when their theme function exists):** `aw_related` (closure needs 11 of the 12 functions in `related.php` plus card helpers `aw_card_item`, `aw_hub_item`); `aw_rule_chip` (needs the whole `aw_camp_*` campaign chain plus `aw_home_campaigns`, `aw_home_open_campaign`, and theme path helpers `kits_site_path`, `kits_site_uri` in `inc/site-layer.php`); `aw_section_head` (named callback `aw_section_head_archive` needs 7 of 9 functions in `sections.php` plus the filter and sort chain in `systems.php`). External Kits Core, SourceWeb, DirectoryWeb and MailWeb calls stay as they were, guarded at hook time. Render check: 66 `do_shortcode` outputs byte-identical, plugin active and inactive; only 22 of 66 are non-empty on the test site, so identity is proven for 6 of the 19 moved tags. |
| snapshot | 3ef3d945 | `aw-site-snapshot.php` also prints shortcode tags and registered block names | — |
| 4 hub-blocks.php | not started | — | 906 lines; 178 distinct callees and about 95 external call sites. Needs a per-call-site guard-or-move table, which can't be runtime-tested without a working local harness. Next step, with the Deploy check's result. |

Fallback: `site.php` loads `module-types`, `type-args` and `shortcodes` from the plugin while `AW_SITE_DIR` is undefined. The gate is unchanged (`aw_site_content_model_enabled()`).
