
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
