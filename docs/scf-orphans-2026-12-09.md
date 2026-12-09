# SCF orphan and duplicate acf-field rows: owner decision list (9 Dec 2026)

Source: `docs/staging-live/aw-scf10-dry.log` (dry run of `scf-apply.php` at 86e2e165 or later, read-only; the run changed nothing here). These rows are **not touched** by the apply script. Each needs an owner decision.

Why it matters: duplicate rows share a key, and lookups by key can return the orphan (the 9 Dec apply read back parent 14090 for `field_aw_campaign_event_date`, row 35259 is the live one). The merge therefore moves fields by post ID, and the Home card refuses to run when a key sits under another parent.

## Orphans: 116 rows, grouped by missing parent

A parent ID that is not a live `acf-field-group` or `acf-field` row. The group these fields belonged to is gone from the database.

| Missing parent ID | Rows | Owner decision |
|---|---|---|
| 14011 | 72 | |
| 14105 | 16 | |
| 14078 | 11 | |
| 14095 | 9 | |
| 14006 | 4 | |
| 14090 | 4 | |

### Missing parent 14011 (72 rows)

| Row ID | Key | Name |
|---|---|---|
| 14012 | `field_aw_listing_tab_contact` | `` |
| 14013 | `field_aw_listing_email` | `aw_email` |
| 14014 | `field_aw_listing_phones` | `aw_phones` |
| 14018 | `field_aw_listing_tab_address_and_place` | `` |
| 14019 | `field_aw_listing_area` | `aw_area` |
| 14020 | `field_aw_listing_maps_url` | `aw_maps_url` |
| 14021 | `field_aw_listing_lat` | `aw_lat` |
| 14022 | `field_aw_listing_lng` | `aw_lng` |
| 14023 | `field_aw_listing_place_id` | `aw_place_id` |
| 14024 | `field_aw_listing_tab_opening_hours` | `` |
| 14025 | `field_aw_listing_opening_hours` | `aw_opening_hours` |
| 14030 | `field_aw_listing_tab_registrations` | `` |
| 14031 | `field_aw_listing_registration` | `aw_registration` |
| 14032 | `field_aw_listing_reg_12a` | `aw_reg_12a` |
| 14033 | `field_aw_listing_reg_80g` | `aw_reg_80g` |
| 14034 | `field_aw_listing_darpan_id` | `aw_darpan_id` |
| 14035 | `field_aw_listing_awbi_code` | `aw_awbi_code` |
| 14036 | `field_aw_listing_awbi_recognised` | `aw_awbi_recognised` |
| 14037 | `field_aw_listing_awbi_renewed` | `aw_awbi_renewed` |
| 14038 | `field_aw_listing_awbi_valid` | `aw_awbi_valid` |
| 14039 | `field_aw_listing_tab_about_and_services` | `` |
| 14040 | `field_aw_listing_founded` | `aw_founded` |
| 14041 | `field_aw_listing_head` | `aw_head` |
| 14042 | `field_aw_listing_animals` | `aw_animals` |
| 14043 | `field_aw_listing_services` | `aw_services` |
| 14044 | `field_aw_listing_services_source` | `aw_services_source` |
| 14045 | `field_aw_listing_services_on` | `aw_services_on` |
| 14046 | `field_aw_listing_languages` | `aw_languages` |
| 14047 | `field_aw_listing_tab_website_and_social` | `` |
| 14048 | `field_aw_listing_website` | `aw_website` |
| 14049 | `field_aw_listing_instagram` | `aw_instagram` |
| 14050 | `field_aw_listing_facebook` | `aw_facebook` |
| 14051 | `field_aw_listing_x` | `aw_x` |
| 14052 | `field_aw_listing_youtube` | `aw_youtube` |
| 14053 | `field_aw_listing_ngobase_url` | `aw_ngobase_url` |
| 14054 | `field_aw_listing_g_profile` | `aw_g_profile` |
| 14055 | `field_aw_listing_g_category` | `aw_g_category` |
| 14056 | `field_aw_listing_g_rating` | `aw_g_rating` |
| 14057 | `field_aw_listing_g_reviews` | `aw_g_reviews` |
| 14058 | `field_aw_listing_tab_logo_photos_and_support` | `` |
| 14059 | `field_aw_listing_msg_logo` | `` |
| 14060 | `field_aw_listing_gallery` | `aw_gallery` |
| 14061 | `field_aw_listing_donate_url` | `aw_donate_url` |
| 14062 | `field_aw_listing_volunteer_url` | `aw_volunteer_url` |
| 14063 | `field_aw_listing_rel_nofollow` | `aw_rel_nofollow` |
| 14064 | `field_aw_listing_tab_verification` | `` |
| 14065 | `field_aw_listing_verified` | `aw_verified` |
| 14066 | `field_aw_listing_verified_on` | `aw_verified_on` |
| 14067 | `field_aw_listing_needs_reverify` | `aw_needs_reverify` |
| 14068 | `field_aw_listing_featured` | `aw_featured` |
| 14069 | `field_aw_listing_featured_until` | `aw_featured_until` |
| 14070 | `field_aw_listing_tab_sources` | `` |
| 14071 | `field_aw_listing_source_url` | `aw_source_url` |
| 14072 | `field_aw_listing_source_name` | `aw_source_name` |
| 14073 | `field_aw_listing_source_date` | `aw_source_date` |
| 14074 | `field_aw_listing_detail_sources` | `aw_detail_sources` |
| 17078 | `field_aw_listing_address` | `aw_address` |
| 17079 | `field_aw_listing_reg_type` | `aw_reg_type` |
| 17080 | `field_aw_listing_reg_authority` | `aw_reg_authority` |
| 17081 | `field_aw_listing_reg_act` | `aw_reg_act` |
| 17082 | `field_aw_listing_reg_date` | `aw_reg_date` |
| 17083 | `field_aw_listing_sectors` | `aw_sectors` |
| 17084 | `field_aw_listing_fcra` | `aw_fcra` |
| 17085 | `field_aw_listing_aliases` | `aw_aliases` |
| 17086 | `field_aw_listing_areas_served` | `aw_areas_served` |
| 17087 | `field_aw_listing_linkedin` | `aw_linkedin` |
| 17088 | `field_aw_listing_wikidata` | `aw_wikidata` |
| 17089 | `field_aw_listing_ig_followers` | `aw_ig_followers` |
| 17090 | `field_aw_listing_ig_posts` | `aw_ig_posts` |
| 17091 | `field_aw_listing_last_post` | `aw_last_post` |
| 17092 | `field_aw_listing_adopt_url` | `aw_adopt_url` |
| 17093 | `field_aw_listing_upi` | `aw_upi` |

### Missing parent 14105 (16 rows)

| Row ID | Key | Name |
|---|---|---|
| 14106 | `field_aw_opportunity_tab_organisation` | `` |
| 14107 | `field_aw_opportunity_org_name` | `aw_org_name` |
| 14108 | `field_aw_opportunity_tab_dates` | `` |
| 14109 | `field_aw_opportunity_deadline` | `aw_deadline` |
| 14110 | `field_aw_opportunity_review_until` | `aw_review_until` |
| 14111 | `field_aw_opportunity_tab_apply` | `` |
| 14112 | `field_aw_opportunity_apply_url` | `aw_apply_url` |
| 14113 | `field_aw_opportunity_website` | `aw_website` |
| 14114 | `field_aw_opportunity_paid_listing` | `aw_paid_listing` |
| 14115 | `field_aw_opportunity_tab_source` | `` |
| 14116 | `field_aw_opportunity_source_url` | `aw_source_url` |
| 14117 | `field_aw_opportunity_source_name` | `aw_source_name` |
| 14118 | `field_aw_opportunity_source_date` | `aw_source_date` |
| 17075 | `field_aw_opportunity_event_date` | `aw_event_date` |
| 17076 | `field_aw_opportunity_event_schedule` | `aw_event_schedule` |
| 17077 | `field_aw_opportunity_employment_type` | `aw_employment_type` |

### Missing parent 14078 (11 rows)

| Row ID | Key | Name |
|---|---|---|
| 14079 | `field_aw_legal_tab_source` | `` |
| 14080 | `field_aw_legal_source_url` | `aw_source_url` |
| 14081 | `field_aw_legal_source_name` | `aw_source_name` |
| 14082 | `field_aw_legal_source_date` | `aw_source_date` |
| 14083 | `field_aw_legal_msg_issuer` | `` |
| 14084 | `field_aw_legal_tab_document` | `` |
| 14085 | `field_aw_legal_file_id` | `aw_file_id` |
| 14086 | `field_aw_legal_file_url` | `aw_file_url` |
| 14087 | `field_aw_legal_legal_number` | `aw_legal_number` |
| 14088 | `field_aw_legal_legal_force` | `aw_legal_force` |
| 14089 | `field_aw_legal_requires_email` | `aw_requires_email` |

### Missing parent 14095 (9 rows)

| Row ID | Key | Name |
|---|---|---|
| 14096 | `field_aw_resource_tab_review` | `` |
| 14097 | `field_aw_resource_kits_last_reviewed` | `kits_last_reviewed` |
| 14098 | `field_aw_resource_tab_source` | `` |
| 14099 | `field_aw_resource_source_url` | `aw_source_url` |
| 14100 | `field_aw_resource_source_name` | `aw_source_name` |
| 14101 | `field_aw_resource_source_date` | `aw_source_date` |
| 14102 | `field_aw_resource_tab_sponsored` | `` |
| 14103 | `field_aw_resource_sponsored` | `aw_sponsored` |
| 14104 | `field_aw_resource_sponsor_name` | `aw_sponsor_name` |

### Missing parent 14006 (4 rows)

| Row ID | Key | Name |
|---|---|---|
| 14007 | `field_aw_news_source_url` | `aw_source_url` |
| 14008 | `field_aw_news_source_name` | `aw_source_name` |
| 14009 | `field_aw_news_source_date` | `aw_source_date` |
| 14010 | `field_aw_news_publisher` | `aw_publisher` |

### Missing parent 14090 (4 rows)

| Row ID | Key | Name |
|---|---|---|
| 14091 | `field_aw_campaign_event_date` | `aw_event_date` |
| 14092 | `field_aw_campaign_event_place` | `aw_event_place` |
| 14093 | `field_aw_campaign_campaign_close` | `aw_campaign_close` |
| 14094 | `field_aw_campaign_campaign_doc` | `aw_campaign_doc` |

## Duplicate keys: 63 keys held by more than one row

Each row marked *orphan* is one of the orphan rows above. The other row is presumed live; confirm before any decision.

| Key | Row IDs | Orphan row(s) | Owner decision |
|---|---|---|---|
| `field_aw_campaign_campaign_close` | 14093, 35263 | 14093 | |
| `field_aw_campaign_campaign_doc` | 14094, 35264 | 14094 | |
| `field_aw_campaign_event_date` | 14091, 35259 | 14091 | |
| `field_aw_campaign_event_place` | 14092, 35261 | 14092 | |
| `field_aw_legal_file_id` | 14085, 35357 | 14085 | |
| `field_aw_legal_file_url` | 14086, 35359 | 14086 | |
| `field_aw_legal_legal_force` | 14088, 35363 | 14088 | |
| `field_aw_legal_legal_number` | 14087, 35360 | 14087 | |
| `field_aw_legal_source_date` | 14082, 35299 | 14082 | |
| `field_aw_legal_source_name` | 14081, 35297 | 14081 | |
| `field_aw_legal_source_url` | 14080, 35295 | 14080 | |
| `field_aw_listing_awbi_code` | 35246, 14035 | 14035 | |
| `field_aw_listing_awbi_recognised` | 35252, 14036 | 14036 | |
| `field_aw_listing_awbi_renewed` | 35253, 14037 | 14037 | |
| `field_aw_listing_awbi_valid` | 35247, 14038 | 14038 | |
| `field_aw_listing_darpan_id` | 35244, 14034 | 14034 | |
| `field_aw_listing_donate_url` | 35342, 14061 | 14061 | |
| `field_aw_listing_fcra` | 35245, 17084 | 17084 | |
| `field_aw_listing_reg_12a` | 35242, 14032 | 14032 | |
| `field_aw_listing_reg_80g` | 35243, 14033 | 14033 | |
| `field_aw_listing_reg_act` | 35250, 17081 | 17081 | |
| `field_aw_listing_reg_authority` | 35249, 17080 | 17080 | |
| `field_aw_listing_registration` | 35345, 14031 | 14031 | |
| `field_aw_listing_sectors` | 35251, 17083 | 17083 | |
| `field_aw_listing_volunteer_url` | 35336, 14062 | 14062 | |
| `field_aw_news_publisher` | 14010, 35313 | 14010 | |
| `field_aw_news_source_date` | 14009, 35309 | 14009 | |
| `field_aw_news_source_name` | 14008, 35306 | 14008 | |
| `field_aw_news_source_url` | 14007, 35303 | 14007 | |
| `field_aw_opportunity_apply_url` | 14112, 35281 | 14112 | |
| `field_aw_opportunity_deadline` | 14109, 35275 | 14109 | |
| `field_aw_opportunity_employment_type` | 17077, 35283 | 17077 | |
| `field_aw_opportunity_event_date` | 17075, 35278 | 17075 | |
| `field_aw_opportunity_event_schedule` | 17076, 35279 | 17076 | |
| `field_aw_opportunity_org_name` | 14107, 35271 | 14107 | |
| `field_aw_opportunity_review_until` | 14110, 35277 | 14110 | |
| `field_aw_opportunity_source_date` | 14118, 35287 | 14118 | |
| `field_aw_opportunity_source_name` | 14117, 35286 | 14117 | |
| `field_aw_opportunity_source_url` | 14116, 35285 | 14116 | |
| `field_aw_opportunity_tab_apply` | 14111, 35280 | 14111 | |
| `field_aw_opportunity_tab_dates` | 14108, 35273 | 14108 | |
| `field_aw_opportunity_tab_organisation` | 14106, 35269 | 14106 | |
| `field_aw_opportunity_tab_source` | 14115, 35284 | 14115 | |
| `field_aw_opportunity_website` | 14113, 35282 | 14113 | |
| `field_aw_resource_kits_last_reviewed` | 14097, 35267 | 14097 | |
| `field_aw_resource_source_date` | 14101, 35276 | 14101 | |
| `field_aw_resource_source_name` | 14100, 35274 | 14100 | |
| `field_aw_resource_source_url` | 14099, 35272 | 14099 | |
| `field_aw_resource_tab_review` | 14096, 35266 | 14096 | |
| `field_aw_resource_tab_source` | 14098, 35270 | 14098 | |
| `field_directoryweb_listing_aliases__trashed` | 35331, 35362 | - | |
| `field_directoryweb_listing_animals__trashed` | 35346, 35375 | - | |
| `field_directoryweb_listing_areas_served__trashed` | 35347, 35379 | - | |
| `field_directoryweb_listing_facebook__trashed` | 35377, 35422 | - | |
| `field_directoryweb_listing_founded__trashed` | 35337, 35365 | - | |
| `field_directoryweb_listing_head__trashed` | 35343, 35370 | - | |
| `field_directoryweb_listing_instagram__trashed` | 35372, 35421 | - | |
| `field_directoryweb_listing_linkedin__trashed` | 35393, 35427 | - | |
| `field_directoryweb_listing_services__trashed` | 35348, 35384 | - | |
| `field_directoryweb_listing_website__trashed` | 35369, 35420 | - | |
| `field_directoryweb_listing_wikidata__trashed` | 35397, 35431 | - | |
| `field_directoryweb_listing_x__trashed` | 35382, 35423 | - | |
| `field_directoryweb_listing_youtube__trashed` | 35388, 35424 | - | |

## Not decided by this list

Nothing here is deleted or moved. Any cleanup is a separate task, with the owner's yes, and it needs a backup first (the apply script's backup is a reference, not a restore for this).

