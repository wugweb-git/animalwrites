# Theme dependencies on Kits Core (10 Dec 2026)

Owner rule: Kits Core stays off on staging. This page lists what the theme still takes from Kits Core, so each item can be moved into the theme, moved into the right plugin, or dropped.

How this was checked: the repo theme (`origin/wordpress-dev`, `510f508e`) was scanned for every function, class and constant that a plugin in `plugins/` defines. Each name was then checked on staging with `function_exists` / `defined`. Staging pages were rendered in-process with WP-CLI. Nothing was changed on staging.

## 1. Where staging already stands

- The full Kits Core plugin is not loaded on staging. Its site layer, the must-use plugin `animalwrites-kits-core`, is installed but does nothing: it waits for `KITS_CORE_VERSION` 1.4.0 or later and returns.
- Staging's theme carries its own copy of Core's general features in `inc/core/` (22 files, loaded by `inc/core.php`): admin table, primitives, share, frontend scripts, image context, media groups, slugs, performance, joined CSS, page options, theme options, header and footer scripts, button hover, site parts, fonts, taxonomies, presets, content types, presets-scf. **The repo theme has no `inc/core/`.** This copy exists only on staging and is the main thing to bring into git.
- Of 138 names the theme uses from the plugins, 103 exist on staging: 33 Kits Core names come from the theme copy, and the rest come from the theme or the other plugins. 35 are missing.
- Pages render without a fatal error on staging: Home, News, Library, Campaigns, Directory, Help, Resources, Opportunities, Contact.

## 2. Breaks visible on staging now

| Where | What the visitor sees | Cause |
|---|---|---|
| Contact page (ID 61) | the raw text `[aw_elsewhere]` | the shortcode is registered in `content/pages.php`, which staging's theme does not load. That file needs Core's admin helpers: `kits_site_menu_parent`, `kits_site_menu_priority`, `kits_site_screen_cap`, `kits_site_screen_nav`, `aw_core_simple_table`, and `aw_ff_form` for `[aw_contact_form]`. |

The Contact form itself works: the page uses Fluent Forms directly.

## 3. Features off on staging because they live in Core's site layer

These come back only if Kits Core 1.4.0 or later is loaded, or if they are moved out of `mu-plugins/animalwrites-kits-core/includes/`:

- Forms: form kit, forms, ALTCHA, private uploads folder, Fluent Forms bridge, form pages, the report form, the volunteer form, the campaign form (`forms/*.php`).
- Campaign letters (`campaign-letters.php`) and campaign links (`campaign-links.php`, `aw_set_campaign_links`, `aw_campaign_links`). The `kits_campaign_link` taxonomy itself still registers on staging from SCF's copy (owner, 9 Dec).
- Opportunity retention (`ops/retention.php`, `aw_retention_state`).
- Category and card pictures, thumbnails, the media reuse tool, the taxonomy rename tool.
- Library "Dated" and campaign "Metrics" edit fields (`edit-fields.php`, `kits_edit_fields_metrics_box`).
- The older `aw_*` function names (`aw-names.php`).
- Social posts (`includes/social-posts.php`): staging's theme does not load it, and 32 published social posts exist. It needs `kits_frame_screen`, `kits_modules_sections`, `kits_modules_reset_forms`, Core's admin menu helpers and the `KITS_CORE_LOADED` constant (line 1159, unguarded).

## 4. Missing names, and whether the theme guards them

Names missing on staging. "Guarded" means every call checks `function_exists` / `defined` first, so the feature simply switches off.

| Name | From | Guarded? | Effect without it |
|---|---|---|---|
| `aw_ff_form` | Kits Core | no (`content/pages.php:96`) | `[aw_contact_form]` would fatal if pages.php loaded |
| `aw_core_simple_table` | Kits Core | no (`content/pages.php:432`) | Contact links screen would fatal |
| `kits_site_menu_parent`, `kits_site_menu_priority`, `kits_site_screen_cap`, `kits_site_screen_nav` | Kits Core | no (`content/pages.php`, `includes/social-posts.php`) | every admin page would fatal if pages.php loaded |
| `kits_frame_screen`, `kits_modules_reset_forms` | Kits Core | no (`includes/social-posts.php`) | Modules screen; behind a `kits_modules_sections` check at menu time |
| `KITS_CORE_LOADED` | Kits Core | 10 of 11 uses (`includes/social-posts.php:1159` is not) | social embed script would fatal |
| `kits_scf_active`, `kits_scf_groups`, `kits_scf_json_folder` | Kits Core | defined in `content/scf-bridge.php`, which staging does not load | theme `acf-json` folder registration is off; SCF reads from the database |
| `aw_set_campaign_links`, `aw_campaign_links` | Kits Core site layer | yes | press and social items get no campaign link |
| `kits_edit_fields_metrics_box` | Kits Core site layer | yes | no Metrics box on campaigns |
| `kits_admin_head`, `kits_group_html` | Kits Core | yes | plain screen heading; list bands without the group wrapper |
| `aw_cf_id`, `aw_report_get_item`, `aw_retention_state`, `aw_thanks_head`, `kits_altcha_widget`, `kits_category_card_id`, `kits_category_image_id`, `kits_consent_timezones`, `kits_is_ingested`, `kits_placard_html`, `kits_preview_only_ids`, `kits_site_status`, `KITS_CORE_DIR` | Kits Core | yes | feature off |
| `aw_item_issuer`, `aw_src_icon_url` | SourceWeb | yes | no issuer line or source icon |
| `aw_listing_place` | DirectoryWeb | yes | no place line |
| `aw_team_dates_moved` | PlanWeb | yes | none visible |

## 5. The repo theme against Kits Core off

The repo theme (what live runs, with Kits Core on) calls 38 Kits Core names without a guard. 23 of them exist on staging (theme copy or theme code); 15 do not: `KITS_CORE_DIR`, `KITS_CORE_LOADED`, `aw_core_simple_table`, `aw_ff_form`, `kits_frame_screen`, `kits_is_ingested`, `kits_modules_reset_forms`, `kits_modules_sections`, the three `kits_scf_*` names and the four `kits_site_*` admin helpers. Before Kits Core can be switched off on live:

1. Bring staging's `inc/core/` into the repo theme. This is the theme's own copy of Core's general features.
2. Decide where Core's site layer goes (section 3): into the theme, into a site plugin, or dropped per feature.
3. `content/pages.php` and `includes/social-posts.php`: replace the Core admin helpers with WordPress's own `add_submenu_page` / `current_user_can`, or guard them.
4. `includes/social-posts.php:1159`: use the theme version instead of `KITS_CORE_LOADED`.
5. PR #200 adds stand-ins that load only when Kits Core is not installed. It overlaps with steps 1 and 3. Settle those first, then trim #200 to what is still missing.

## 6. Other plugin dependencies (not Kits Core)

The theme also calls, without a guard: DirectoryWeb 19 names (places, directory URLs, filters, listing counts), SourceWeb 4 (`aw_host`, `aw_issuer_short`, `aw_publishers`, `sourceweb_source_download`), MailWeb 1 (`aw_crm_tag_ids`). These plugins are loaded on staging as must-use plugins, so nothing breaks there. They are plugin-owned, so they are listed only.
