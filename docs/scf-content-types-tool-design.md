# Settings → Content types: design for covering every content type (1 Dec 2026, not built)

Status: design only, for the owner's decision. Nothing here is built. Today (`plugins/kits-core/includes/presets.php`, option `kits_presets_enabled`) the screen lists only the seven presets; each is On or Off, and an Off preset registers nothing.

## What the screen lists
One list, grouped: **Site types** (News, Library, Resources, Campaigns, Opportunities, Directory, Press, Social posts, Calendar entries) and **Presets** (portfolio, cards, infographics, case studies, events, people, testimonials). Each row: name, address (single and archive), On/Off, where its definition lives (Code, SCF, or Code with SCF), and the number of items. Types that cannot be switched (Resources = WordPress `post`, `page`, claims) are shown as "always on".

## Where each choice is kept
- On/Off: one option, `kits_content_types_enabled` (a map: type key => 1/0), replacing `kits_presets_enabled`. The old option is read once and migrated, so the seven presets keep their state.
- Single address, archive address, card: not stored in the option. They stay where they are (the type's rewrite in its SCF definition or its code, the card block and pattern in the theme); the screen only shows them, with a link to the SCF type for editing.
- The preset field groups stay in Kits Core (`acf-json/kits-*/`), loaded only for a type that is On.

## How an SCF-defined type follows the switch
SCF registers every active definition at `init` 5 and has no skip hook (read on staging: `ACF_Post_Type::register_post_types()` registers each `active` post; the only filter, `acf/post_type/registration_args`, changes arguments, not whether it registers). So the switch must act around SCF, not inside it:
1. **Off:** at `init` 6 call WordPress's own `unregister_post_type()` for a type that is Off, and the code registrations check the same switch before registering (the guard already in place becomes `post_type_exists() || switched off`). Nothing registers, no address, no menu.
2. **On:** SCF's definition registers at 5; the code registration is skipped by its guard.
3. The definition's `active` flag in the JSON stays the owner's "published or not" flag; the switch is a second, runtime layer. Both must be true for a type to exist. The seven presets are `active: false` today, so they are Off in both.
4. **Test first, on staging, before any type moves:** a type that is On registers once; a type that is Off after `unregister_post_type()` has no rewrite rules (flush once), no menu item, and no REST route; switching back On restores them without a second flush loop. `aw_social` (32 live posts) is not part of this test until it is made active.

## What a visible type loads
Dropped by the owner: the standard behaviour stays (the theme loads a type's patterns, blocks and templates when the type exists). No per-type loading map is built.

## Not decided
Where the screen lives in the admin (stay under Kits → Settings), and whether "Taxonomy" gets one menu group (no Animal Writes record; only test.wugweb.com has one).
