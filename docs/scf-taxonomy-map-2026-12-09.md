# SCF, taxonomy and schema map: prod vs staging (9 Dec 2026)

Sources: `.claude/staging-snapshot-20261209/aw-map-prod.json` and `aw-map-staging.json` (read-only extracts), the prod branch `origin/wordpress` (what prod deploys from), and the dev branch `origin/wordpress-dev` plus this PR's changes. Prod has no ACF rows in the database; every prod definition loads from JSON in git.

## Blockers (read first)

1. **Saved value with no owning group: `field_aw_listing_sectors`.** It has 1 saved value and 1 revision on `aw_listing` (prod). No JSON file in prod's git or in this PR defines it. DirectoryWeb is out of this PR's scope, so this needs an owner decision: find the owning group, or accept the value as orphaned. Until then this is a blocker.
2. **The ship carries more than this PR.** `origin/wordpress-dev` is 12 commits ahead of prod (`origin/wordpress`). Those commits are not part of this PR and go to prod with it: 12 non-JSON files, including `plugins/kits-core/includes/content-types.php` (+475 lines), `themes/.../includes/press.php` (+38/-), `themes/.../content/content-types.php`, `plugins/kits-core/kits-core.php`, and `.github/workflows/deploy-check.yml`. Also 25 acf-json files differ, including DirectoryWeb `group_aw_listing_*` (out of scope here). Owner: scope the ship or accept the full dev-to-prod diff.
3. **No saved-value reference on prod for campaign, legal or press fields.** Prod's map lists 51 saved field keys, all for listing, profile and plugin fields; staging lists 98, including legal fields. The map may not record `_name` reference keys for those types. Before shipping, check on prod that `_aw_event_date`, `_aw_legal_number` and the press fields have no stored values (or know their values are not referenced by key).

## What this PR changes

| File (theme `assets/site/acf-json/`) | Change |
|---|---|
| `group_aw_campaign.json` | Replaced by staging's merged group: 9 named fields in one Campaign box (the Home card's 4 optional fields added; all 7 campaign parts merged). Same field keys. |
| `group_aw_legal.json` | Replaced by staging's merged group: 7 named fields (the legal document part merged). Same field keys. |
| `group_aw_campaign_dates.json`, `_document.json`, `_orgs.json`, `_outcome.json`, `_share.json`, `_social.json`, `group_aw_legal_document.json` | Removed. Their fields now belong to `group_aw_campaign` or `group_aw_legal`. Their message (box) fields are not carried over: no saved values, UI only. |
| `group_aw_press.json`, `group_kits_campaign.json` | No change in this PR: already in `wordpress-dev` and identical to staging's export by field key, type and name. They reach prod with the ship (prod does not have them yet). |
| `taxonomy_kits_media_type.json` (Kits Core) | No change: the file in git already matches prod's loaded definition (prod export, compared field by field; differences are only the export metadata `_valid`, `ai_description`, `enable_acf_abilities`). |
| `tools/staging/kits-media-type-terms.json` (new) | The staging kit's terms: prod's two terms, `icon` (Icon) and `image` (Image), and nothing else. Term descriptions are empty: the prod map did not capture them. |

Not in this PR, on purpose: DirectoryWeb groups, types and taxonomies; PlanWeb groups, types and taxonomies; Kits Core's own taxonomy and post-type definitions (plugins own their schema). No registry. Kits Core is not removed.

## Post types: prod vs staging

| Post type | Prod (label, counts) | Staging (label, counts) | Note |
|---|---|---|---|
| `acf-field` | Fields, {"publish": "126"} | Fields, {"publish": "313", "trash": "60"} | differs |
| `acf-field-group` | Field Groups, [] | Field Groups, {"publish": "19", "trash": "15"} | differs |
| `acf-post-type` | Post Types, [] | Post Types, {"acf-disabled": "7", "auto-draft": "1", "publish": "7"} | differs |
| `acf-taxonomy` | Taxonomies, [] | Taxonomies, {"acf-disabled": "3", "auto-draft": "3", "publish": "6"} | differs |
| `acf-ui-options-page` | Options Pages, [] | Options Pages, {"trash": "1"} | differs |
| `adstxt` | - | Ads.txt, {"publish": "1"} | staging only |
| `advanced_ads` | - | Ads, {"publish": "4"} | staging only |
| `advanced_ads_plcmnt` | - | Ad Placements, {"publish": "16"} | staging only |
| `app-adstxt` | - | App-ads.txt, {"publish": "1"} | staging only |
| `attachment` | Media, {"inherit": "7952", "trash": "218"} | Media, {"inherit": "7412", "trash": "218"} | differs |
| `aw_campaign` | Campaigns, {"publish": "6"} | Campaign Hub, {"auto-draft": "3", "publish": "6"} | differs |
| `aw_claim` | Listing claims, [] | - | prod only |
| `aw_legal` | Library, {"draft": "2", "private": "1", "publish": "187", "trash": "15"} | Library, {"auto-draft": "2", "draft": "2", "private": "1", "publish": "187", "trash": "15"} | differs |
| `aw_listing` | Directory, {"draft": "1669", "pending": "147", "publish": "7565", "trash": "27"} | - | DirectoryWeb (out of scope): prefix differs (prod aw_listing, staging directoryweb_listing) |
| `aw_message` | Contact messages, {"private": "20", "trash": "1"} | - | prod only |
| `aw_news` | News, {"draft": "34", "pending": "17", "private": "46", "publish": "2384", "trash": "51"} | News, {"auto-draft": "11", "draft": "34", "pending": "22", "private": "46", "publish": "2377", "trash": "51"} | differs |
| `aw_opportunity` | Opportunities, {"draft": "5", "private": "1", "publish": "16"} | Opportunities, {"auto-draft": "7", "draft": "5", "private": "1", "publish": "16"} | differs |
| `aw_press` | Press coverage, {"draft": "3", "pending": "2", "publish": "69"} | Press coverage, {"auto-draft": "5", "draft": "3", "pending": "2", "publish": "69"} | differs |
| `aw_report` | Reports, [] | - | prod only |
| `aw_social` | Social posts, {"publish": "32"} | - | prod only |
| `aw_volunteer` | Volunteers, [] | - | prod only |
| `directoryweb_claim` | - | Listing claims, [] | staging only |
| `directoryweb_listing` | - | Listings, {"auto-draft": "7", "draft": "1669", "pending": "147", "publish": "7565", "trash": "27"} | DirectoryWeb (out of scope): prefix differs (prod aw_listing, staging directoryweb_listing) |
| `fcrm-dummy` | Email-Body, {"draft": "1"} | Email-Body, {"draft": "1"} | same |
| `googlesitekit_email` | Posts, {"email_sent": "4"} | Posts, {"email_sent": "2"} | differs |
| `jb_store_css` | Posts, {"publish": "1"} | - | prod only |
| `jp_act_log_event` | Activity Log Events, [] | - | prod only |
| `od_url_metrics` | URL Metrics, {"publish": "3662"} | URL Metrics, {"publish": "2844"} | differs |
| `page` | Pages, {"publish": "25", "trash": "7"} | Pages, {"auto-draft": "9", "publish": "26", "trash": "8"} | differs |
| `planweb_entry` | Calendar entries, {"publish": "115", "trash": "10"} | Calendar entries, {"publish": "115", "trash": "10"} | differs |
| `post` | Resources, {"auto-draft": "1", "draft": "14", "pending": "2", "publish": "222", "trash": "5"} | Resources, {"auto-draft": "21", "draft": "14", "pending": "2", "publish": "222", "trash": "11"} | differs |
| `rm_content_editor` | RM Content Editor, {"draft": "1"} | RM Content Editor, {"draft": "1"} | same |

## Taxonomies: prod vs staging

| Taxonomy | Prod (label, objects, terms, relationships) | Staging | Owner | This PR |
|---|---|---|---|---|
| `advanced_ads_groups` | - | Ad Groups & Rotations; objects 1; terms 0; rel: none | site (not a plugin) | not in this PR |
| `category` | Categories; objects 6; terms 20; rel: aw_campaign 11, aw_legal 571, aw_listing 2, aw_news 6308, aw_opportunity 13, post 358 | Categories; objects 6; terms 20; rel: aw_campaign 11, aw_legal 571, aw_news 6302, aw_opportunity 13, directoryweb_listing 2, post 358 | WordPress core / other plugin | not in this PR |
| `kits_animal` | Animals; objects 7; terms 14; rel: aw_listing 3624 | Animals; objects 8; terms 14; rel: directoryweb_listing 3624 | Kits Core | not pushed (plugin-owned) |
| `kits_campaign_link` | Linked campaigns; objects 7; terms 6; rel: aw_campaign 6, aw_legal 38, aw_news 265, aw_press 68, aw_social 32, post 64 | Linked campaigns; objects 7; terms 6; rel: aw_campaign 6, aw_legal 35, aw_news 265, aw_press 68, aw_social 32, post 54 | Kits Core | not pushed (plugin-owned) |
| `kits_content_type` | Content types; objects 6; terms 24; rel: aw_legal 169, aw_news 2182, aw_opportunity 24, aw_press 74, post 229 | Content types; objects 6; terms 26; rel: aw_legal 169, aw_news 2182, aw_opportunity 24, aw_press 74, post 235 | Kits Core | not pushed (plugin-owned) |
| `kits_media_group` | Media usage; objects 1; terms 13; rel: attachment 8142 | Media usage; objects 1; terms 17; rel: attachment 7602 | Kits Core | not pushed (plugin-owned) |
| `kits_media_type` | Media types; objects 1; terms 2; rel: attachment 86 | - | Kits Core | no change in git; staging kit added (prod terms only) |
| `kits_place` | Places; objects 5; terms 820; rel: none | Places; objects 6; terms 820; rel: aw_opportunity 22, directoryweb_listing 9305 | DirectoryWeb | not pushed (plugin-owned) |
| `kits_source` | Sources; objects 5; terms 537; rel: aw_legal 163, aw_news 2182, aw_opportunity 17, post 164 | Sources; objects 5; terms 537; rel: aw_legal 163, aw_news 2182, aw_opportunity 17, post 164 | Kits Core | not pushed (plugin-owned) |
| `planweb_channel` | Tags; objects 1; terms 11; rel: planweb_entry 151 | Channels; objects 1; terms 11; rel: planweb_entry 151 | PlanWeb | not pushed (plugin-owned) |
| `planweb_owner` | Tags; objects 1; terms 5; rel: planweb_entry 90 | Owners; objects 1; terms 5; rel: planweb_entry 90 | PlanWeb | not pushed (plugin-owned) |
| `planweb_type` | Tags; objects 1; terms 5; rel: planweb_entry 125 | Types; objects 1; terms 5; rel: planweb_entry 125 | PlanWeb | not pushed (plugin-owned) |
| `post_tag` | Tags; objects 7; terms 53; rel: aw_legal 134, aw_listing 15660, aw_news 441, aw_opportunity 24, post 233 | Tags; objects 7; terms 53; rel: aw_legal 134, aw_news 441, aw_opportunity 24, directoryweb_listing 15632, post 232 | WordPress core / other plugin | not in this PR |

Prod's Kits Core taxonomies and PlanWeb taxonomies load from `plugins/*/acf-json/`; the `kits_plan_*` definitions in prod's git (PlanWeb folder) are the old prefix: prod's map shows `planweb_*` as registered. This is PlanWeb's, out of scope here.

## Field groups: prod vs staging

| Group | Prod (fields, location, file) | Staging (fields, location) | This PR |
|---|---|---|---|
| `group_aw_campaign` | 4, ['post_type==aw_campaign'], group_aw_campaign.json | 9, ['post_type==aw_campaign'] | replaced by merged group (9 / 7 fields) |
| `group_aw_campaign_dates` | 0, ['post_type==aw_campaign'], group_aw_campaign_dates.json | - | removed (merged into the target) |
| `group_aw_campaign_document` | 0, ['post_type==aw_campaign'], group_aw_campaign_document.json | - | removed (merged into the target) |
| `group_aw_campaign_orgs` | 0, ['post_type==aw_campaign'], group_aw_campaign_orgs.json | - | removed (merged into the target) |
| `group_aw_campaign_outcome` | 0, ['post_type==aw_campaign'], group_aw_campaign_outcome.json | - | removed (merged into the target) |
| `group_aw_campaign_share` | 0, ['post_type==aw_campaign'], group_aw_campaign_share.json | - | removed (merged into the target) |
| `group_aw_campaign_social` | 1, ['post_type==aw_campaign'], group_aw_campaign_social.json | - | removed (merged into the target) |
| `group_aw_legal` | 3, ['post_type==aw_legal'], group_aw_legal.json | 7, ['post_type==aw_legal'] | replaced by merged group (9 / 7 fields) |
| `group_aw_legal_document` | 4, ['post_type==aw_legal'], group_aw_legal_document.json | - | removed (merged into the target) |
| `group_aw_listing` | 5, ['post_type==aw_listing'], group_aw_listing.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_about` | 9, ['post_type==aw_listing'], group_aw_listing_about.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_address` | 6, ['post_type==aw_listing'], group_aw_listing_address.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_claimed` | 10, ['post_type==aw_listing'], group_aw_listing_claimed.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_hours` | 5, ['post_type==aw_listing'], group_aw_listing_hours.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_online` | 15, ['post_type==aw_listing'], group_aw_listing_online.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_photos` | 6, ['post_type==aw_listing'], group_aw_listing_photos.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_registrations` | 13, ['post_type==aw_listing'], group_aw_listing_registrations.json | - | not touched (DirectoryWeb) |
| `group_aw_listing_registrations_in` | - | 11, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_aw_listing_removed_in` | - | 3, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_aw_news` | 4, ['post_type==aw_news'], group_aw_news.json | 4, ['post_type==aw_news'] | no change |
| `group_aw_opportunity` | 11, ['post_type==aw_opportunity'], group_aw_opportunity.json | 11, ['post_type==aw_opportunity'] | no change |
| `group_aw_press` | - | 11, ['post_type==aw_press'] | already in dev; reaches prod with the ship |
| `group_aw_profile` | 24, ['post_type==post', 'post_taxonomy==post_tag:profile'], group_aw_profile.json | 24, ['post_type==post', 'post_taxonomy==post_tag:profile'] | no change |
| `group_aw_resource` | 4, ['post_type==post'], group_aw_resource.json | 4, ['post_type==post'] | no change |
| `group_aw_social` | 11, ['post_type==aw_social'], group_aw_social.json | 12, ['post_type==aw_social'] | no change |
| `group_directoryweb_listing` | - | 5, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_about` | - | 9, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_address` | - | 6, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_claimed` | - | 10, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_hours` | - | 5, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_online` | - | 15, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_photos` | - | 4, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_directoryweb_listing_registrations` | - | 2, ['post_type==directoryweb_listing'] | not touched (DirectoryWeb) |
| `group_kits_campaign` | - | 1, ['post_type==aw_news', 'post_type==aw_legal', 'post_type==post', 'post_type==aw_press', 'post_type==aw_opportunity', 'post_type==aw_social'] | already in dev; reaches prod with the ship |

Staging's 15 trashed groups and its `group_aw_listing_registrations_in` / `_removed_in` groups are not in prod's map; they are staging's own state and are not pushed.

## Saved values on prod: owning group after this PR

Each of the 51 field keys with saved values on prod, with the group that owns it on prod today and after this PR. Only `field_aw_listing_sectors` has no owner (blocker 1).

| Field key | Saved on (prod) | Owner on prod (today) | Owner after this PR |
|---|---|---|---|
| `field_aw_listing_phones` | {"aw_listing": 4153, "revision": 12} | group_aw_listing.json | group_aw_listing.json |
| `field_aw_listing_phones_label` | {"aw_listing": 4877, "revision": 15} | group_aw_listing.json | group_aw_listing.json |
| `field_aw_listing_phones_number` | {"aw_listing": 4877, "revision": 15} | group_aw_listing.json | group_aw_listing.json |
| `field_aw_listing_phones_whatsapp` | {"aw_listing": 4877, "revision": 15} | group_aw_listing.json | group_aw_listing.json |
| `field_aw_listing_aliases` | {"aw_listing": 161, "revision": 1} | group_aw_listing_about.json | group_aw_listing_about.json |
| `field_aw_listing_areas_served` | {"aw_listing": 1, "revision": 1} | group_aw_listing_about.json | group_aw_listing_about.json |
| `field_aw_listing_services` | {"aw_listing": 1, "revision": 1} | group_aw_listing_about.json | group_aw_listing_about.json |
| `field_aw_listing_address` | {"aw_listing": 1, "revision": 1} | group_aw_listing_address.json | group_aw_listing_address.json |
| `field_aw_listing_detail_sources` | {"aw_listing": 9, "revision": 12} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_detail_sources_checked` | {"aw_listing": 3, "revision": 3} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_detail_sources_detail` | {"aw_listing": 3, "revision": 3} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_detail_sources_url` | {"aw_listing": 3, "revision": 3} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_source_date` | {"aw_listing": 1} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_source_name` | {"aw_listing": 2, "revision": 1} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_source_url` | {"aw_listing": 1, "revision": 1} | group_aw_listing_claimed.json | group_aw_listing_claimed.json |
| `field_aw_listing_opening_hours` | {"aw_listing": 1609, "revision": 12} | group_aw_listing_hours.json | group_aw_listing_hours.json |
| `field_aw_listing_opening_hours_close` | {"aw_listing": 12629, "revision": 12} | group_aw_listing_hours.json | group_aw_listing_hours.json |
| `field_aw_listing_opening_hours_closed` | {"aw_listing": 12629, "revision": 12} | group_aw_listing_hours.json | group_aw_listing_hours.json |
| `field_aw_listing_opening_hours_day` | {"aw_listing": 12629, "revision": 12} | group_aw_listing_hours.json | group_aw_listing_hours.json |
| `field_aw_listing_opening_hours_open` | {"aw_listing": 12629, "revision": 12} | group_aw_listing_hours.json | group_aw_listing_hours.json |
| `field_aw_listing_ig_followers` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_ig_posts` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_last_post` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_linkedin` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_ngobase_url` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_wikidata` | {"aw_listing": 1, "revision": 1} | group_aw_listing_online.json | group_aw_listing_online.json |
| `field_aw_listing_adopt_url` | {"aw_listing": 1, "revision": 1} | group_aw_listing_photos.json | group_aw_listing_photos.json |
| `field_aw_listing_gallery` | {"aw_listing": 1, "revision": 1} | group_aw_listing_photos.json | group_aw_listing_photos.json |
| `field_aw_listing_upi` | {"aw_listing": 1, "revision": 1} | group_aw_listing_photos.json | group_aw_listing_photos.json |
| `field_aw_listing_awbi_code` | {"aw_listing": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_awbi_recognised` | {"aw_listing": 2, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_awbi_renewed` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_awbi_valid` | {"aw_listing": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_darpan_id` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_fcra` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_12a` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_80g` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_act` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_authority` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_date` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_listing_reg_type` | {"aw_listing": 1, "revision": 1} | group_aw_listing_registrations.json | group_aw_listing_registrations.json |
| `field_aw_profile_evidence` | {"post": 1, "revision": 4} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_archive` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_claim` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_date` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_highlight` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_label` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_news` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_source` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_profile_evidence_url` | {"post": 7, "revision": 28} | group_aw_profile.json | group_aw_profile.json |
| `field_aw_listing_sectors` | {"aw_listing": 1, "revision": 1} | **none (blocker)** | **none (blocker)** |

## Schema (rank_math_schema counts, prod vs staging)

| Post type | Prod | Staging | Note |
|---|---|---|---|
| `aw_campaign` | 6 | 6 | same |
| `aw_legal` | 189 | 189 | same |
| `aw_listing` | 7595 | - | DirectoryWeb (out of scope): prefix differs |
| `aw_news` | 2391 | 2384 | differs (data drift, not pushed) |
| `directoryweb_listing` | - | 7595 | DirectoryWeb (out of scope): prefix differs |
| `page` | 26 | 28 | differs (data drift, not pushed) |
| `post` | 233 | 233 | same |

## Left out of this PR (owner decisions)

- The orphan and duplicate acf-field rows on staging: `docs/scf-orphans-2026-12-09.md`.
- PlanWeb and DirectoryWeb definitions and data, including the `kits_plan_*` prefix on prod.
- Staging-only taxonomy and post-type JSON copies (`taxonomy_*.json`, `post_type_*.json` in the staging theme): plugin-owned, so SCF must not define them (plugin rule).

