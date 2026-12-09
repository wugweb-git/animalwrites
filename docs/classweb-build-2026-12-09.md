# Classweb build: shared taxonomies, press public, tag redirects (9 Dec 2026)

Staging target only. Nothing has been run on the server. The owner applies with `tools/staging/classweb-deploy.sh`.

## What is in the commit

| File | What | Why |
|---|---|---|
| `plugins/classweb/classweb.php` | plugin header, loads the four includes | the plugin |
| `plugins/classweb/includes/taxonomies.php` | `kits_place`, `kits_animal`, `kits_source`, `kits_content_type` (loop), `kits_campaign_link`, `kits_media_group` at `init` priority 4; seeds Profile and Page on the same option as the theme | same slugs and arguments as staging today; labels without "Kits" |
| `plugins/classweb/includes/post-types.php` | `aw_press` at `init` priority 4: `public`, `publicly_queryable`, rewrite `press`, `has_archive` false | owner's press plan |
| `plugins/classweb/includes/menu.php` | the Classifications menu: one item, one submenu per shared taxonomy, `kits_campaign_link` included | owner's menu rule |
| `plugins/classweb/includes/robots.php` | `noindex, follow` on tag archives beyond page 1, and when `?sort=` is set | owner item 3 |
| `themes/kits-by-wugweb/templates/single-aw_press.html` | press item template, from staging's `single.html`, without the Apply button | owner item 2 |
| `themes/kits-by-wugweb/assets/site/content/hubs.php` | press cards link to their item (`isLink` true) | owner item 2 |
| `themes/kits-by-wugweb/assets/site/includes/press.php` | skips the theme's `aw_press` registration when classweb has it | no double registration |
| `tools/staging/classweb-deploy.sh` | POSIX sh: patches the staging-only files, activates, adds redirects, checks, rollback | the files below are not in git |

The staging-only files (not tracked in git, so the script patches them): `wp-content/themes/kits-by-wugweb/inc/core/taxonomies.php`
(Classifications guard), `inc/core/media-groups.php` (registration guard), and the mu-plugin `campaign-links.php` (registration guard).

## Taxonomies: same as staging today

| Taxonomy | Object types (default) | Public | UI | REST | Rewrite | Menu |
|---|---|---|---|---|---|---|
| kits_place | post, page (+ others added by content code) | no | yes | yes | off | Classifications |
| kits_animal | post, page | no | yes | yes | off | Classifications |
| kits_source | post, page | no | yes | yes | off | Classifications |
| kits_content_type | post, page | no | yes | yes | off | Classifications |
| kits_campaign_link | aw_news, aw_legal, post, aw_press, aw_opportunity, aw_campaign | no | yes | yes | off | Classifications |
| kits_media_group | attachment | no | yes | yes (rest base `media-groups`) | off | own menu (as today) |

Labels: Places, Animals, Sources, Content types, Linked campaigns, and "Media usage" (the label staging shows; it comes from
the theme's ACF JSON `acf-json/taxonomy_kits_media_group.json`, which the check below confirms).

## Press (`aw_press`)

- Public at `/press/{slug}/`. No archive: `/press-coverage/` (the page) stays the list.
- Rank Math: `wp option patch update rank-math-options-sitemap pt_aw_press_sitemap on` (applied by the script).
- Slug check on staging: `press` and `media-pr` were free; `press-coverage` is a page, so it cannot be the post-type base.
- The 69 published items go public at once. Review them before the apply (owner).

## Tag redirects (301s, no tag deleted)

Targets are the v2 targets, checked on staging: the category slugs exist (`laws-rules` 516, `courts-judgments` 412, `policy-government` 730),
and `/opportunities/` is a page (8941).

| From | To | Tag count on staging |
|---|---|---|
| `/tag/rule/` | `/category/laws-rules/` | 17 |
| `/tag/judgment/` | `/category/courts-judgments/` | 8 |
| `/tag/circular/` | `/category/policy-government/` | 23 |
| `/tag/notification/` | `/category/policy-government/` | 3 |
| `/tag/job/` | `/opportunities/` | 12 |
| `/tag/internship/` | `/opportunities/` | 1 |
| `/tag/volunteer/` | `/opportunities/` | 3 |
| `/tag/fellowship/` | `/opportunities/` | 0 |

Not redirected (no agreed target yet, left as they are): advisory (4), act (6), template (6), official-release (47), order (1), faq (1), event (2).
Research and guide stay as kinds (owner), so their tags stay.

Rank Math rows are written to `rank_math_redirections` (`comparison` exact, `header_code` 301, `status` active). The script records the new
ids so rollback removes exactly those rows.

## Checks

The script's `check` mode prints: whether the taxonomy snapshot before and after is identical; the plugin status; the Classifications list;
one press permalink and that it resolves; the redirect rows; and the HTTP result for `/tag/rule/` and `/press/`.

Expectations:
- `snapshot-before.json` and `snapshot-after.json` identical for the six taxonomies (types, terms, objects). `aw_press` changes: `public` false → true.
- The Classifications list is `kits_place, kits_animal, kits_source, kits_content_type, kits_campaign_link`.

**Caveat:** staging is login-gated (the staging guard redirects anonymous visitors to `wp-login.php`). An anonymous `curl` of `/press/…/` or
`/tag/rule/` returns 302 to login, not 200 or 301. The HTTP check needs a signed-in cookie file: `AW_COOKIE=/path/to/cookies.txt sh classweb-deploy.sh check <wp-root>`.
The owner may prefer to check in a browser while signed in.

## Rollback

`sh classweb-deploy.sh rollback <wp-root>`: deactivates classweb, removes the redirect rows it added, sets the Rank Math option back to off,
restores all five backed-up files, and removes the plugin copy (restoring any previous copy). The marker file is removed, so a second apply is allowed.

## Apply order (staging)

1. `sh classweb-deploy.sh apply <wp-root> <folder-that-contains-classweb>` (default: `plugins/` of this checkout, relative to the script).
2. `sh classweb-deploy.sh check <wp-root>` (add `AW_COOKIE` for the HTTP lines).
3. Review the 69 press items, then the press page in a browser while signed in.

## Caveats found while building

- **Line number:** the owner's note says `hubs.php:433`. The expression is at line **393** in both the repo and staging. The script anchors on the text, not the line.
- **press.php drift:** the repo copy and staging copy differ (the repo has an extra `aw_press_group` helper that staging lacks). The guard anchors on `register_post_type(`, which occurs once in each, so it applies to both.
- **Repo `single.html` is older than staging's:** the press template is based on staging's file, as the owner said staging is the reference.
- **PHPCS:** `plugins/classweb` passes the WordPress standard (phpcs exit 0, after phpcbf fixed three array-layout errors). `press.php` and `hubs.php` already had 213 errors before this change; the new lines were checked by hand and not reformatted.
- **Robots:** Rank Math may set its own robots for tags. The `check` output shows whether the noindex took effect; it has not been tested.
- **ACF:** the theme's `acf-json/taxonomy_kits_media_group.json` could re-register the media taxonomy. The label check in `check` will show whether it does.
- **Not run:** nothing has been applied on either site. PHP lint and PHPCS were run locally only.
