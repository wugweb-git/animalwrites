# Field groups: staging 24 against live 22 (read only, 1 Dec 2026)

Counted with `acf_get_field_groups()` on each site.

- **The two extra active groups on staging:** `group_aw_listing_registrations_in` ("Registrations (India)", 12 fields) and `group_aw_listing_removed_in` ("Registration number and support links", 3 fields). They exist only on staging (Kits-build leftovers of the India registrations work); live has no such group.
- **The listing groups have a different key prefix:** staging holds the eight listing groups as `group_directoryweb_listing*` (Kits build names); live holds them as `group_aw_listing*`. Differences in size: Registrations 2 on staging, 14 on live; Photos and support 6 on staging (a database copy, not JSON), 8 on live. Do not copy staging's versions to live.
- **Profile details (`group_aw_profile`):** 20 fields on staging, 20 on live, and **20 in the JSON in git**. The "28" in the earlier note is not what git or live hold: 20 is right (4 tabs, 16 fields).
- The trash (8 groups) was left alone.

# Staging `/claim/` 500 (read only, 1 Dec 2026)
Cause: staging's copy of `plugins/directoryweb/includes/claims/claim-page.php` (dated 30 Nov) defines `function directoryweb_head_band()` whose body is `if ( function_exists( 'directoryweb_head_band' ) ) { return directoryweb_head_band( $a ); }`: it calls itself, so PHP runs out of stack (reproduced with `wp eval-file`). **The repo has no such function**: `origin/wordpress-dev` has `aw_head_band()` in `themes/kits-by-wugweb/assets/site/content/sections.php:75` and `claim-page.php` calls it. So it is a staging-copy problem (a bulk rename that also renamed the wrapper's inner call), not repo code. Live `/claim/` returns 200. Fix on staging when staging is rolled back to live's code.
