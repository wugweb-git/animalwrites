# SCF plan: duplicates of plugin-owned data, retired from the SCF end state (9 Dec 2026)

Owner rule (staging audit): where an SCF field duplicates data a plugin already stores, the plugin's version wins and the SCF field is removed from the end state. The meta rows are never deleted: copy the value into the plugin's key first, where that key is empty, then retire the SCF field definition.

## Rank Math and RankWeb

No SCF field in the dump duplicates a Rank Math key (`rank_math_title`, `rank_math_description`, `rank_math_focus_keyword`, `rank_math_robots`, `rank_math_canonical_url` and the rest). **Nothing to remove for Rank Math.** RankWeb writes its SEO data through Rank Math's keys, and its `aw_source_*` and `aw_faq*` keys are shared with SCF definitions; see the notes below.

## DirectoryWeb: SCF `directoryweb_*` twins of `aw_*` listing fields

The dump has 46 pairs. Each `directoryweb_X` SCF field stores a second copy of the `aw_X` data the DirectoryWeb plugin reads. The plugin reads `aw_X` for 44 of them. Two (`upi`, `wikidata`) have no plugin reader, so those are the owner's decision, not the plugin's.

Plan for the 44 plugin-owned pairs (after the owner's yes):
1. Copy: where `directoryweb_X` has a value and `aw_X` is empty, copy the value into `aw_X`. Never delete a meta row.
2. Conflicts: where both are set and differ, report them (count in `tools/acf-sync/duplicates-report.php`); the plugin's `aw_X` stays, the owner reviews the differing values.
3. Retire: remove the `directoryweb_X` SCF field definition from its group. The `directoryweb_X` meta rows stay in the database.

The counts per pair come from `wp eval-file tools/acf-sync/duplicates-report.php` on staging (read-only).

| SCF group | Field | SCF key | SCF name | Plugin key | Plugin owner |
|---|---|---|---|---|---|
| Address and place | Full address | `field_directoryweb_listing_address` | `directoryweb_address` | `aw_address` | DirectoryWeb |
| Photos and links | Adopt link | `field_directoryweb_listing_adopt_url` | `directoryweb_adopt_url` | `aw_adopt_url` | DirectoryWeb |
| About and services | Also known as | `field_directoryweb_listing_aliases` | `directoryweb_aliases` | `aw_aliases` | DirectoryWeb |
| About and services | Who is helped | `field_directoryweb_listing_animals` | `directoryweb_animals` | `aw_animals` | DirectoryWeb |
| Address and place | Area or landmark | `field_directoryweb_listing_area` | `directoryweb_area` | `aw_area` | DirectoryWeb |
| About and services | Areas served | `field_directoryweb_listing_areas_served` | `directoryweb_areas_served` | `aw_areas_served` | DirectoryWeb |
| Claimed and sources | Where each detail comes from | `field_directoryweb_listing_detail_sources` | `directoryweb_detail_sources` | `aw_detail_sources` | DirectoryWeb |
| Contact | Email | `field_directoryweb_listing_email` | `directoryweb_email` | `aw_email` | DirectoryWeb |
| Online | Facebook | `field_directoryweb_listing_facebook` | `directoryweb_facebook` | `aw_facebook` | DirectoryWeb |
| About and services | Year established | `field_directoryweb_listing_founded` | `directoryweb_founded` | `aw_founded` | DirectoryWeb |
| Online | Google category | `field_directoryweb_listing_g_category` | `directoryweb_g_category` | `aw_g_category` | DirectoryWeb |
| Online | Google Business Profile link | `field_directoryweb_listing_g_profile` | `directoryweb_g_profile` | `aw_g_profile` | DirectoryWeb |
| Online | Google rating | `field_directoryweb_listing_g_rating` | `directoryweb_g_rating` | `aw_g_rating` | DirectoryWeb |
| Online | Google reviews | `field_directoryweb_listing_g_reviews` | `directoryweb_g_reviews` | `aw_g_reviews` | DirectoryWeb |
| Photos and links | Photos | `field_directoryweb_listing_gallery` | `directoryweb_gallery` | `aw_gallery` | DirectoryWeb |
| About and services | Head of the organisation | `field_directoryweb_listing_head` | `directoryweb_head` | `aw_head` | DirectoryWeb |
| Online | Instagram followers | `field_directoryweb_listing_ig_followers` | `directoryweb_ig_followers` | `aw_ig_followers` | DirectoryWeb |
| Online | Instagram posts | `field_directoryweb_listing_ig_posts` | `directoryweb_ig_posts` | `aw_ig_posts` | DirectoryWeb |
| Online | Instagram | `field_directoryweb_listing_instagram` | `directoryweb_instagram` | `aw_instagram` | DirectoryWeb |
| About and services | Languages | `field_directoryweb_listing_languages` | `directoryweb_languages` | `aw_languages` | DirectoryWeb |
| Online | Latest social post | `field_directoryweb_listing_last_post` | `directoryweb_last_post` | `aw_last_post` | DirectoryWeb |
| Address and place | Latitude | `field_directoryweb_listing_lat` | `directoryweb_lat` | `aw_lat` | DirectoryWeb |
| Online | LinkedIn | `field_directoryweb_listing_linkedin` | `directoryweb_linkedin` | `aw_linkedin` | DirectoryWeb |
| Address and place | Longitude | `field_directoryweb_listing_lng` | `directoryweb_lng` | `aw_lng` | DirectoryWeb |
| Address and place | Google Maps link | `field_directoryweb_listing_maps_url` | `directoryweb_maps_url` | `aw_maps_url` | DirectoryWeb |
| Claimed and sources | Needs re-check | `field_directoryweb_listing_needs_reverify` | `directoryweb_needs_reverify` | `aw_needs_reverify` | DirectoryWeb |
| Online | Profile on another directory | `field_directoryweb_listing_ngobase_url` | `directoryweb_ngobase_url` | `aw_ngobase_url` | DirectoryWeb |
| Opening hours | Opening hours by day | `field_directoryweb_listing_opening_hours` | `directoryweb_opening_hours` | `aw_opening_hours` | DirectoryWeb |
| Contact | Phone numbers | `field_directoryweb_listing_phones` | `directoryweb_phones` | `aw_phones` | DirectoryWeb |
| Address and place | Google place ID | `field_directoryweb_listing_place_id` | `directoryweb_place_id` | `aw_place_id` | DirectoryWeb |
| Registrations | Registration date | `field_directoryweb_listing_reg_date` | `directoryweb_reg_date` | `aw_reg_date` | DirectoryWeb |
| Registrations | Registered as | `field_directoryweb_listing_reg_type` | `directoryweb_reg_type` | `aw_reg_type` | DirectoryWeb |
| Photos and links | Links nofollow | `field_directoryweb_listing_rel_nofollow` | `directoryweb_rel_nofollow` | `aw_rel_nofollow` | DirectoryWeb |
| About and services | Services (as stated) | `field_directoryweb_listing_services` | `directoryweb_services` | `aw_services` | DirectoryWeb |
| About and services | Stated on | `field_directoryweb_listing_services_on` | `directoryweb_services_on` | `aw_services_on` | DirectoryWeb |
| About and services | Stated by | `field_directoryweb_listing_services_source` | `directoryweb_services_source` | `aw_services_source` | DirectoryWeb |
| Claimed and sources | Source date | `field_directoryweb_listing_source_date` | `directoryweb_source_date` | `aw_source_date` | DirectoryWeb also used by RankWeb and the News group |
| Claimed and sources | Source name | `field_directoryweb_listing_source_name` | `directoryweb_source_name` | `aw_source_name` | DirectoryWeb also used by RankWeb and the News group |
| Claimed and sources | Source URL | `field_directoryweb_listing_source_url` | `directoryweb_source_url` | `aw_source_url` | DirectoryWeb also used by RankWeb and the News group |
| Photos and links | Payment ID | `field_directoryweb_listing_upi` | `directoryweb_upi` | `aw_upi` | **no plugin reader: owner decides** |
| Claimed and sources | Claimed | `field_directoryweb_listing_verified` | `directoryweb_verified` | `aw_verified` | DirectoryWeb |
| Claimed and sources | Claimed on | `field_directoryweb_listing_verified_on` | `directoryweb_verified_on` | `aw_verified_on` | DirectoryWeb |
| Online | Website | `field_directoryweb_listing_website` | `directoryweb_website` | `aw_website` | DirectoryWeb |
| Online | Wikidata ID | `field_directoryweb_listing_wikidata` | `directoryweb_wikidata` | `aw_wikidata` | **no plugin reader: owner decides** |
| Online | X (Twitter) | `field_directoryweb_listing_x` | `directoryweb_x` | `aw_x` | DirectoryWeb |
| Online | YouTube | `field_directoryweb_listing_youtube` | `directoryweb_youtube` | `aw_youtube` | DirectoryWeb |

## Notes and open decisions

- **`aw_source_url`, `aw_source_date`, `aw_source_name`** are read by DirectoryWeb, RankWeb and the News group. Retiring `directoryweb_source_*` is safe, but the `aw_source_*` SCF definitions in the News group must stay, because they are the editor for news too. Owner to confirm.
- **`directoryweb_upi`, `directoryweb_wikidata`**: no plugin reader for `aw_upi` or `aw_wikidata`. The owner decides which name the field keeps.
- **Field names are kept.** The plugin's `aw_*` keys are unchanged, so no meta is renamed and existing values stay attached.
- **Removals are definitions only.** The import tool (`tools/acf-sync/acf-sync.php`) never deletes, so retiring a field needs a separate, owner-approved step. It is not in the import.
