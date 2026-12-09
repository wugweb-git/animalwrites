# Findability map and fix for staging (9 Dec 2026)

Read-only. Front end is login-gated on staging (the staging guard redirects anonymous visitors to wp-login.php), so the map
is from the database: the blocks of each hub page are rendered on the server with `do_blocks()` and their internal links
counted. Mobile (375 px) and the Android app were **not** checked: no signed-in browser access was used. Dead ends and orphans
are based on rendered links, not on a visitor's path.

## 1. Entry points per content type (staging, rendered internal links)

| Hub | Internal links by destination (first path segment) | Reads as |
|---|---|---|
| Home | campaigns 4, claim 2, directory 4, library 9, news 5, resources 5, volunteer 1. **No link to /opportunities/ or /press-coverage/** | Home reaches library, news, campaigns, directory, resources, volunteer |
| News (`/news/`) | news 17, pagination 3 | Items only; no link to Library or Opportunities |
| Library (`/library/`) | library 46, pagination 3 | Items and pagination only; no link to News or Resources |
| Opportunities (`/opportunities/`) | opportunities 21, volunteer 1 | Items; one link to volunteer; no link to directory or home sections |
| Campaigns (`/campaigns/`) | campaigns 10, contact 1, volunteer 1 | Campaigns and volunteer |
| Media & PR (`/press-coverage/`) | press-coverage 4, contact 1 | **Links only to itself and contact** |
| Directory (`/directory/`) | directory 24, pagination 3 | Place and listing pages |
| Resources (`/resources/`) | resources 17, directory 1, library 1, need-help anchor 1, pagination 3 | Resources index; some links to library |
| Help (`/help/`) | directory 4, resources 5, claim 1 | Help hub: directory and resources |
| About (`/about/`) | 15 internal, spread over campaigns, directory, library, news, resources, contact, corrections, editorial policy | The best cross-linking page |
| Adoption, Volunteer | 3 and 1 | Thin |

Nav: the menu is `wp:page-list`, so every published page is listed (Opportunities and Media & PR included). It is not curated.

**Breadcrumbs:** the theme has no breadcrumb part (no file in `parts/`, `templates/` or `patterns/` mentions it).
**Related content:** no related-content block exists in the theme (no match for "related" in parts, templates or patterns).
So single items (news, library, opportunities, press) have **no way back to their hub and no related items** except the
category archive links in the content.

## 2. Findings

1. **Orphans:** Press (`/press-coverage/`) is not linked from the home page or from any rendered hub other than itself (the About page's rendered links do not include it).
   Its item type (aw_press) is private (public=0), so the press items have no URLs at all. The hub is reachable, the items are not.
2. **Dead ends:** Press hub links only to itself and contact. Opportunities hub has no link to directory, news, or home.
   Library has no link to News or Resources.
3. **Missing from home:** Opportunities and Media & PR are not linked from the home page, though both are in the menu.
4. **Single items have no breadcrumbs and no related items.** Every type is affected: news, library, opportunities, campaigns.
5. **Duplicate paths:** `/location/` old URLs 301 to `/directory/`; the directory is reachable by two paths (old and new) on
   the live site only. Staging has no `/location/` entries to check.
6. **Mobile:** not verified (no signed-in browser). Do this with the owner's login before the fix is applied.

## 3. The fix (exact steps)

Script: `tools/staging/findability-fix.sh`. **It does not apply the change by default.**

1. Dry run (backs up the three pages and the database on the server; prints the plan; changes nothing):
   ```bash
   bash tools/staging/findability-fix.sh
   ```
2. Check the backup directory it prints, then make the three changes in the staging block editor, using existing
   blocks only (core/buttons or the existing link group pattern; no new styles, no theme.json or Global Styles changes):
   - **Home:** add one link group to `/opportunities/` and `/press-coverage/` after the Library section.
   - **Media & PR (`/press-coverage/`):** add links to `/library/` and `/news/`.
   - **Opportunities (`/opportunities/`):** add links to `/volunteer/` and `/directory/`.
3. Verify on staging (signed in): each hub links to the four destinations above; the menu is unchanged.
4. **Rollback:** restore the three pages from the backup directory:
   ```bash
   ROLLBACK=findability-YYYYMMDD-HHMMSS bash tools/staging/findability-fix.sh
   ```
   and the database file in the same directory for a full restore.

**Not included (need a design decision, not a script):** breadcrumbs and related-content blocks for single items. The theme
has no pattern for either, and adding one would be a new block (outside "existing blocks and patterns"). Owner question below.

## 4. Questions for the owner

1. Approve the three link changes on staging (home, press, opportunities), placed by hand in the editor?
2. Breadcrumbs and related items for single pages: is a new pattern wanted (it needs a design decision), or leave single pages as they are?
3. Can you check the mobile view (375 px) and the Android app while signed in? The map here could not do it.
4. Home page: does the owner want Opportunities and Media & PR linked from the home page, or only from the menu?
