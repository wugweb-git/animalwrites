# `aw_social`: test procedure before it goes active in SCF (1 Dec 2026, not run)

`aw_social` is live with 32 posts, REST off, placed under the News menu (`show_in_menu` = `edit.php?post_type=aw_news`), 11-field group `group_aw_social`. Its SCF definition is `"active": false` so nothing changes.

Run only on a staging that has the site layer and the Social posts module On (the Kits test build does not):
1. Dump before: `wp eval-file tools/scf/dump-schema.php > aw-social-before.json` (the type, its rewrite, REST, menu, capabilities, attached taxonomies, term counts).
2. In SCF, set `aw_social` active (or ship the JSON with `"active": true`). Flush rewrite rules once.
3. Dump after, diff: must be empty except SCF bookkeeping keys (`_edit_lock` style, `import_date`, `modified`).
4. Check: 32 posts still listed under News → Social posts; the 11 fields show on an item; `kits_campaign_link` still attaches; REST off (`/wp/v2/aw_social` is 404); the front end of three posts is unchanged (HTML diff).
5. Switch the module Off: the type unregisters through the module's own guard; switch On: it returns. No loss of the 32 posts either way.
6. Only then: keep the theme's `register_post_type` for `aw_social` (rule: not removed) and ship `"active": true`.
Pass = every line above. Fail = leave `"active": false` and report.
