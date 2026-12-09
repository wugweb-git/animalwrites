# Findability port for staging (built 9 Dec 2026, not run on the server)

Staging only. Built from staging's current theme (`wp-content/themes/kits-by-wugweb`), read-only. Nothing here has been applied.

## What it changes

| file / content | change |
|---|---|
| `parts/header.html` | Primary menu: Directory, Campaigns, News, Library, Media & PR, Opportunities, Get help. "More" submenu: Resources, About, Volunteer, Contact, Search. Adoption, Privacy, Terms, Disclaimer and the phone-only Contact link come out of the menu. The header's Search button and Contact us button stay. |
| `theme.json` | `customTemplates` only: `page-landing` (full width, no title), `page-info` (760 px reading width, with title). Nothing in settings or styles. |
| `templates/page-landing.html`, `templates/page-info.html` | New. Built from the existing header, template-part and post-content blocks. No CSS. Not assigned to any page. |
| Home (57) | Link group after the hero: Opportunities, Media & PR. |
| Media & PR (8811) | Link group at the end: Library, News. |
| Opportunities (8941) | Link group at the end: Volunteer, Directory. |

`apply-findability.sh` checks every target against the checksums in this kit before it touches anything. If the server has changed since the kit was built, it stops. The nav post 35150 is backed up for the record, but it is not changed: the header does not use it (see below).

## Decisions and findings

- **The menu is not a `wp_navigation` reference.** The header part has an inline `wp:navigation` block, and nothing on staging references nav post 35150 (`wp:page-list`). The change is made in the header part. The orchestrator's "update the wp_navigation post" becomes "update the header part"; the nav post is left as it is.
- **Press items cannot be linked yet.** `aw_press` is not public (`public=0`), so press items have no URLs. The Media & PR hub therefore links to Library and News (the findability doc's step b), not to press items. Making press items public is a data-model decision for the owner.
- **Home has no Library section.** The only link to `/library/` is the hero's "Understand the law" button, so the new link group goes straight after the hero.
- **Breadcrumbs are already present** on `single.html` (`rankweb/breadcrumbs`) and on the hub headers. The findability doc's "missing breadcrumbs" is out of date.
- **Related items: the slot exists, but it renders empty.** `single.html` already has `animal-writes/item-more`, a passthrough to the RankWeb site layer. It renders 0 bytes on the posts tested (a news post, 38553, and two other posts). I did not build a `core/query` "more like this": core blocks cannot filter by the current post's categories, so it would show the newest posts, not related ones. The empty output is a RankWeb or site-layer data condition. Needs a look there.
- **Footer.** It already links Privacy, Terms, Corrections and Editorial policy. **Disclaimer is not linked from the footer.** The footer is the `kits/footer` block, which is code, so I did not change it.
- **Mobile.** Seven primary items at 375 px are not verified. The server cannot render a viewport. The checks script lists the URLs to check by hand, signed in.
- **`wp post update` and kses.** WP-CLI runs without a user, so kses filters apply to the saved content. The checks script confirms each new `href` survived. If one did not, roll back.

## Run order (orchestrator)

```bash
bash docs/staging-findability/apply-findability.sh                 # dry run: preflight only
APPLY=1 bash docs/staging-findability/apply-findability.sh         # apply; backup dir printed
bash docs/staging-findability/checks.sh                            # read-only checks, then the 375/1280 list
ROLLBACK=findability-YYYYMMDD-HHMMSS bash docs/staging-findability/apply-findability.sh   # undo
```

The rollback restores the header, `theme.json` and the three post contents from the backup directory. The two new template files are moved into a backup folder, not deleted.

## Not in this kit

- The Press items link (blocked, see above).
- Disclaimer in the footer (footer code).
- Related items content (RankWeb data).
- The 2d680103 changes (unchanged from the port plan).
