# Settings → Content types: design for covering every content type (updated 1 Dec 2026, not built)

Status: design for the owner's yes. Nothing here is built. Today (`plugins/kits-core/includes/presets.php`, option `kits_presets_enabled`) the screen lists only the presets; each is On or Off, and an Off preset registers nothing. Decided by the owner on 1 Dec: a card is a block type, not a content type, so the Cards preset is gone (it is out of the preset list in this PR; nothing was deleted, and staging holds 0 `kits_card` items).

## Layout: one table, staging only
Groups, top to bottom: **Core** (Pages, Resources; always on), **Site types** (News, Library `aw_legal`, Campaign Hub, Opportunities, Press, Directory listing, Social posts, Calendar entries) and **Presets** (portfolio, infographics, case studies, events, people, testimonials). Media is not a content type; claims, volunteers and reports are system data and stay off the page.

| Column | Meaning | Editable |
|---|---|---|
| On/Off | switch; Off hides the type and keeps its items | yes, except Core |
| Label, type key | name and key | label where SCF owns the type; key never |
| URL base, archive address | the single and archive addresses | where SCF owns it; read-only where code owns it (shows "set in code") |
| Taxonomies | attached taxonomies | link to the SCF type |
| Field groups | its metadata | link |
| SEO defaults | title pattern, description pattern, schema type | yes |
| Single template, archive template, card block, page pattern | the mapping to the theme library | yes, from the theme's registered templates, patterns and card blocks (a picker, no free text) |

## Where each choice is kept
- **Single, archive, card, pattern and URL are managed on the page and stored in `kits_page_defaults`** (owner, 1 Dec; not read-only). The keys already exist: `kits_page_defaults.single-{type}.*` and `archive-{type}.*` (`docs/admin-ui-spec.md` rows 274 to 284: template, sidebar, title, breadcrumbs, header, footer, share networks). This adds three keys per context: `card` (a card block name), `pattern` (a pattern slug) and, for types SCF owns, `url` (the rewrite slug; written to the SCF post type's JSON through SCF's save, with one rewrite flush). No second store is created.
- **On/Off:** one option, `kits_content_types_enabled` (type key => 1/0), replacing `kits_presets_enabled`. The old option is read once and migrated, so the presets keep their state.
- The preset field groups stay in Kits Core (`acf-json/kits-*/`), loaded only for a type that is On.

## How an SCF-defined type follows the switch
SCF registers every active definition at `init` 5 and has no skip hook (`ACF_Post_Type::register_post_types()` registers each `active` post; the only filter, `acf/post_type/registration_args`, changes arguments, not whether it registers). So the switch acts around SCF:
1. **Off:** at `init` 6 call WordPress's own `unregister_post_type()` for a type that is Off; the code registrations check the same switch before registering (the guard already in place becomes `post_type_exists() || switched off`). Nothing registers: no address, no menu.
2. **On:** SCF's definition registers at 5; the code registration is skipped by its guard.
3. The JSON `active` flag is the "defined or not" flag; the switch is a second, runtime layer. Both must be true. The six presets are `active: false`, so they are Off in both.
4. **Tested before any type moves, one SCF-defined type on staging:** On registers once; Off has no rewrite rules (flush once), no menu item, no REST route; On again restores them with one flush. `aw_social` (32 live posts) is not part of this test until it is made active.

## Staging shows the presets On: what I found
On staging today `kits_presets_enabled` is an empty list, no `kits_*` post type is registered and the Kits Core plugin is inactive, so the screen that shows them On is not loaded from this site's code: it comes from the Kits test build. I did not switch anything. Not confirmed: whether the Kits build reads a different option. Needs a look at the screen on staging as an administrator.

## Taxonomy menu group: design note (owner: yes, 1 Dec; nothing built)
- **Finding:** SCF's taxonomy Visibility tab only offers `show_in_menu` On/Off, and WordPress itself takes only a boolean for taxonomies: a taxonomy cannot name a parent menu. "Set it in each taxonomy's Visibility tab with a parent" is not possible from the JSON alone.
- **Proposal:** one small function in Kits Core registers a top-level menu "Taxonomy" (slug `kits-taxonomy`, position just under Media, dashicon `dashicons-tag`, capability `manage_categories`) and, for each taxonomy that should show, one submenu linking to `edit-tags.php?taxonomy={key}`. Those taxonomies get `show_in_menu: false` in their JSON (so they leave the Posts, News and Library menus), keep `show_ui: true`, and the screens, columns and capabilities are unchanged. Members: Content types, Sources, Animals, Places, Linked campaigns, Media usage, Categories, Tags. Hidden: the three PlanWeb taxonomies and Media types.
- **Reference only:** test.wugweb.com's build (one sidebar group called Taxonomy).
- **Risks to test on staging first:** highlighting of the active item (WordPress needs `parent_file` and `submenu_file` filters for `edit-tags.php`), term edit screens under a custom parent, and the menu for editors who lack `manage_categories`.

## What a visible type loads
Dropped by the owner: the standard behaviour stays (the theme loads a type's patterns, blocks and templates when the type exists). No per-type loading map is built.
