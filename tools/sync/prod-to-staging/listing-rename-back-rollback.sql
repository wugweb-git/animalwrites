-- ROLLBACK for listing-rename-back.sql. Run on STAGING in one session.
-- Preferred: restore the backup written in step 0 (DELETE the listing and claim rows, then load the dump):
--   mysql DB < listing-rename-backup-DATE.sql     (after: DELETE FROM wp_posts WHERE post_type IN ('aw_listing','aw_claim'); the dump re-creates the rows)
-- Or reverse the renames in place:

START TRANSACTION;
CREATE TEMPORARY TABLE aw_listing_keymap (from_key VARCHAR(191) NOT NULL PRIMARY KEY, to_key VARCHAR(191) NOT NULL);
INSERT INTO aw_listing_keymap (from_key, to_key) VALUES
  ('directoryweb_animals', 'aw_animals'),
  ('directoryweb_area', 'aw_area'),
  ('directoryweb_awbi_code', 'aw_awbi_code'),
  ('directoryweb_awbi_dropped', 'aw_awbi_dropped'),
  ('directoryweb_awbi_list_on', 'aw_awbi_list_on'),
  ('directoryweb_awbi_recognised', 'aw_awbi_recognised'),
  ('directoryweb_awbi_renewed', 'aw_awbi_renewed'),
  ('directoryweb_awbi_valid', 'aw_awbi_valid'),
  ('directoryweb_darpan_blacklisted_by', 'aw_darpan_blacklisted_by'),
  ('directoryweb_darpan_blacklisted_on', 'aw_darpan_blacklisted_on'),
  ('directoryweb_darpan_id', 'aw_darpan_id'),
  ('directoryweb_email', 'aw_email'),
  ('directoryweb_facebook', 'aw_facebook'),
  ('directoryweb_founded', 'aw_founded'),
  ('directoryweb_g_category', 'aw_g_category'),
  ('directoryweb_g_profile', 'aw_g_profile'),
  ('directoryweb_g_rating', 'aw_g_rating'),
  ('directoryweb_g_reviews', 'aw_g_reviews'),
  ('directoryweb_gallery', 'aw_gallery'),
  ('directoryweb_gov_verified_by', 'aw_gov_verified_by'),
  ('directoryweb_gov_verified_on', 'aw_gov_verified_on'),
  ('directoryweb_head', 'aw_head'),
  ('directoryweb_instagram', 'aw_instagram'),
  ('directoryweb_languages', 'aw_languages'),
  ('directoryweb_lat', 'aw_lat'),
  ('directoryweb_lng', 'aw_lng'),
  ('directoryweb_maps_url', 'aw_maps_url'),
  ('directoryweb_needs_reverify', 'aw_needs_reverify'),
  ('directoryweb_ngobase_url', 'aw_ngobase_url'),
  ('directoryweb_place_id', 'aw_place_id'),
  ('directoryweb_reg_12a', 'aw_reg_12a'),
  ('directoryweb_reg_80g', 'aw_reg_80g'),
  ('directoryweb_reg_act', 'aw_reg_act'),
  ('directoryweb_reg_authority', 'aw_reg_authority'),
  ('directoryweb_reg_date', 'aw_reg_date'),
  ('directoryweb_sectors', 'aw_sectors'),
  ('directoryweb_services', 'aw_services'),
  ('directoryweb_services_on', 'aw_services_on'),
  ('directoryweb_services_source', 'aw_services_source'),
  ('directoryweb_verified', 'aw_verified'),
  ('directoryweb_verified_on', 'aw_verified_on'),
  ('directoryweb_website', 'aw_website'),
  ('directoryweb_x', 'aw_x'),
  ('directoryweb_youtube', 'aw_youtube');
UPDATE wp_posts SET post_type = 'directoryweb_listing' WHERE post_type = 'aw_listing';
UPDATE wp_posts SET post_type = 'directoryweb_claim'   WHERE post_type = 'aw_claim';
UPDATE wp_postmeta m JOIN wp_posts p ON p.ID = m.post_id JOIN aw_listing_keymap k ON m.meta_key = k.to_key
   SET m.meta_key = k.from_key
 WHERE p.post_type = 'directoryweb_listing';
SELECT 'listings back', COUNT(*) AS n FROM wp_posts WHERE post_type = 'directoryweb_listing';   -- expect 9,415
COMMIT;
-- Then: wp rewrite flush; wp cache flush.
-- If step 6 (kits_place) was run in the migration, restore those rows from the step 0 dump (wp_term_relationships).
