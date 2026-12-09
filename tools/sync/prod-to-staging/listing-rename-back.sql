-- Listing storage: DirectoryWeb 1.7.0 names on staging -> the production names (aw_listing).
-- DO NOT RUN YET. Blocked until the plugin code can use aw_listing (see listing-rename-audit-2026-12-09.md).
-- Run on STAGING only, in one session, after a backup (section 0). Each block stops on a failed check.
-- Expected row counts are from the 9 Dec 2026 read: 9,415 listing posts (7 auto-draft, 1,669 draft, 147 pending, 7,565 publish, 27 trash).

-- 0. Backup (run in the shell first, not in this file):
--    mysqldump --single-transaction --no-create-info --skip-extended-insert --replace DB wp_posts --where="post_type IN ('directoryweb_listing','directoryweb_claim')" > listing-rename-backup-DATE.sql
--    mysqldump --single-transaction --no-create-info --skip-extended-insert --replace DB wp_postmeta --where="post_id IN (SELECT ID FROM wp_posts WHERE post_type IN ('directoryweb_listing','directoryweb_claim'))" >> listing-rename-backup-DATE.sql
--    mysqldump --single-transaction --no-create-info --skip-extended-insert --replace DB wp_term_relationships --where="object_id IN (SELECT ID FROM wp_posts WHERE post_type IN ('directoryweb_listing','directoryweb_claim'))" >> listing-rename-backup-DATE.sql

START TRANSACTION;

-- 1. Key map (the 44 renamed field names, from the 9 Dec read of both sites).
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

-- 2. Stop if any listing already has both names for the same field (a rename would collide).
SELECT 'collisions', COUNT(*) AS n FROM wp_postmeta a
  JOIN wp_postmeta b ON b.post_id = a.post_id
  JOIN aw_listing_keymap k ON a.meta_key = k.from_key AND b.meta_key = k.to_key
  JOIN wp_posts p ON p.ID = a.post_id AND p.post_type = 'directoryweb_listing';
-- expect n = 0. If not: ROLLBACK; and decide per field.

-- 3. Field keys on listings (expect 47,806 rows with a directoryweb_ key before the update).
SELECT 'field rows before', COUNT(*) AS n FROM wp_postmeta m JOIN wp_posts p ON p.ID = m.post_id
  JOIN aw_listing_keymap k ON m.meta_key = k.from_key WHERE p.post_type = 'directoryweb_listing';

-- 4. Rename the field keys.
UPDATE wp_postmeta m JOIN wp_posts p ON p.ID = m.post_id JOIN aw_listing_keymap k ON m.meta_key = k.from_key
   SET m.meta_key = k.to_key
 WHERE p.post_type = 'directoryweb_listing';
-- expect the number from step 3 to be affected.

-- 5. Listing and claim post types. Expect 9,415 listing rows and 0 claim rows.
UPDATE wp_posts SET post_type = 'aw_listing' WHERE post_type = 'directoryweb_listing';
UPDATE wp_posts SET post_type = 'aw_claim'   WHERE post_type = 'directoryweb_claim';
SELECT 'listings now', COUNT(*) AS n FROM wp_posts WHERE post_type = 'aw_listing';
-- expect 9,415 (and the old name 0).

-- 6. OPTIONAL, owner decision: staging-only place relations created by 1.7.0 (prod has none on listings).
--    Not run by default. If the owner says yes:
-- DELETE tr FROM wp_term_relationships tr JOIN wp_term_taxonomy tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
--   JOIN wp_posts p ON p.ID = tr.object_id
--  WHERE tt.taxonomy = 'kits_place' AND p.post_type = 'aw_listing';   -- expect 9,305

-- 7. Stop-check: no directoryweb_ names left on listings.
SELECT 'left on listings', COUNT(*) AS n FROM wp_postmeta m JOIN wp_posts p ON p.ID = m.post_id
  WHERE p.post_type = 'aw_listing' AND m.meta_key IN (SELECT from_key FROM aw_listing_keymap);
-- expect 0.

COMMIT;
-- Then, in WP-CLI on staging (NOT before the code is ready): wp rewrite flush; wp cache flush.
