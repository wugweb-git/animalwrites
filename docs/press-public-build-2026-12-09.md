# Press public, tag noindex and tag 301s, without classweb (9 Dec 2026)

Staging only. Nothing has been run on the server; the owner applies with `tools/staging/press-public-deploy.sh`.

## Correction: where registration lives

The earlier notes (content-model-v2 sections 2 and 10, and the classweb build note) said the shared taxonomies and `aw_press`
are registered by the theme. **That was incomplete.** On staging they are SCF definitions in the database, and SCF registers
them before the theme does:

| Object | SCF definition (staging) | Status |
|---|---|---|
| `kits_place` | acf-taxonomy post 35498 | active (publish) |
| `kits_animal` | acf-taxonomy post 35497 | active |
| `kits_source` | acf-taxonomy post 35496 | active |
| `kits_content_type` | acf-taxonomy post 35495 | active |
| `kits_campaign_link` | acf-taxonomy post 35494 | active |
| `kits_media_group` | acf-taxonomy post 35493 | active |
| `planweb_channel`, `planweb_owner`, `planweb_type` | acf-taxonomy posts 35499–35501 | active |
| `aw_press` | acf-post-type post 35502 | active (`public=false` today) |
| `directoryweb_listing`, `planweb_entry`, `aw_news`, `aw_legal`, `aw_opportunity`, `aw_campaign` | acf-post-type posts | active |

The theme's loops (`inc/core/taxonomies.php`, `media-groups.php`, `press.php`) are therefore fallbacks that skip what
SCF has already registered. Registration is database-based and does not depend on the theme, so it survives a theme switch.
The `classweb` plugin is **withdrawn**: it would have been skipped by its own `taxonomy_exists()` guards. Its files are removed
in this commit.

**Labels (step 4):** I read the SCF definitions. No label contains "Kits" (labels are Places, Animals, Sources, Content types,
Linked campaigns, Media usage). The word "Kits" appears only in the slugs (`kits_…`) and in post-type keys of inactive SCF
definitions, which the owner keeps. No label change is needed.

## What changes, and where

| # | Change | How | Where |
|---|---|---|---|
| 1 | `aw_press` public at `/press/`, no archive | SCF API (`acf_get_internal_post_type`, `acf_update_internal_post_type`) on post 35502: `public`, `publicly_queryable` true, `has_archive` false, rewrite `custom_permalink` slug `press`; flush | DB (SCF); the theme's `acf-json` file is updated by Local JSON on save |
| 2 | Press item template | `templates/single-aw_press.html` (from staging's `single.html`, without the Apply button) | theme `templates/` |
| 3 | Press cards link to their items | `content/hubs.php`: `isLink` `false` → `true` (the expression is at line 393; anchored on the text) | theme `content/hubs.php` |
| 4 | Sitemap includes press | `wp option patch insert rank-math-options-sitemap pt_aw_press_sitemap on` (the key does not exist on staging, so insert, not update) | Rank Math option |
| 5 | Tag 301s, no tag deleted | Rank Math redirections: source `^tag/<slug>/?$` (no leading slash, regex), `header_code` 301 | `rank_math_redirections` |
| 6 | Noindex for tag pagination and `?sort=` | `robots-tags.php` (a `wp_robots` filter) required from `site.php` | theme site layer |

Tag 301 targets (checked on staging): `/tag/rule/` → `/category/laws-rules/`; `/tag/judgment/` → `/category/courts-judgments/`;
`/tag/circular/` and `/tag/notification/` → `/category/policy-government/`; `/tag/job/`, `/tag/internship/`, `/tag/volunteer/`,
`/tag/fellowship/` → `/opportunities/`. Advisory, act, template, official-release, order, faq and event are not redirected (no agreed target).

## Safety

- Staging-only check (the site address must be staging); refuses a second apply (marker `$HOME/aw-press-public-applied`).
- Every anchor must occur exactly once; every PHP file is linted; the SCF post must be the `aw_press` definition or the change stops.
- Backups go to `$HOME/aw-press-public-<stamp>/` and are checked to be outside `public_html`. They include the SCF post content
  (`scf-post-35502.serialized.txt`), the theme files, a before-snapshot and the redirect ids.
- No temporary `.php` is written to the web root. The scripts that run through `wp eval-file` are in the backup folder.
- The only file added to the theme is `robots-tags.php`, which the site layer requires. It is a theme file, not a temporary script.

## Rollback

`sh press-public-deploy.sh rollback <wp-root>`: restores the SCF post content (`wp post update 35502 <backup>`), restores the
theme files, removes the files this change added, deletes the redirect rows it added, sets the sitemap option back to off, flushes
rewrites, and removes the marker.

## Check

`sh press-public-deploy.sh check <wp-root>` prints the aw_press snapshot before and after, one press permalink and that it resolves,
the sitemap option, and the tag redirect rows. With `AW_COOKIE` set (a signed-in cookie file) it also requests `/press/`,
`/tag/rule/` and `/tag/rule/?sort=az`. Staging is login-gated, so anonymous requests redirect to login; without a cookie, check in a
browser while signed in.

## Not verified

- Nothing was run on either site. PHP lint and `sh -n`/`dash -n` were run locally only.
- `acf_update_internal_post_type` was not called. The API names are the ones SCF 6.9.10 exposes on staging (checked with `function_exists`); the change is unproven until it runs.
- Rank Math may set its own robots for tags; the noindex result is not tested.
- The 69 press items go public at once. Review them first.

## Review fixes (after the owner applied on staging)

- Template: the stray `/div>` text is gone. The press item page binds outlet, date and format, a Read button to the external URL (`press_url`), and the campaign link (`kits_campaign_link`). The new post-field keys are in `content/bindings.php`. The old source block was removed because it reads `aw_source_*` meta that press items do not have. Applied with `tools/staging/press-template-fix.sh` (backup outside the web root, refuses if a site-editor copy exists).
- Deploy script: paths now under `assets/site/`; Rank Math uses `option patch insert`; redirects use the regex format above.
