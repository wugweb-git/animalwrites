# Field groups: staging 24 against live 22 (read only, 1 Dec 2026)

Counted with `acf_get_field_groups()` on each site.

- **The two extra active groups on staging:** `group_aw_listing_registrations_in` ("Registrations (India)", 12 fields) and `group_aw_listing_removed_in` ("Registration number and support links", 3 fields). They exist only on staging (Kits-build leftovers of the India registrations work); live has no such group.
- **The listing groups have a different key prefix:** staging holds the eight listing groups as `group_directoryweb_listing*` (Kits build names); live holds them as `group_aw_listing*`. Differences in size: Registrations 2 on staging, 14 on live; Photos and support 6 on staging (a database copy, not JSON), 8 on live. Do not copy staging's versions to live.
- **Profile details (`group_aw_profile`):** 20 fields on staging, 20 on live, and **20 in the JSON in git**. The "28" in the earlier note is not what git or live hold: 20 is right (4 tabs, 16 fields).
- The trash (8 groups) was left alone.
