# Plan: make Home editable without changing its look (staging, plan only, not applied)

Written 9 Dec 2026. Read-only findings from staging; nothing changed. Scope: the front page of staging.animalwrites.in.

## 1. What visitors see today (verified read-only)

- `page_on_front` = 57 (Home), `show_on_front` = page.
- The front page is rendered by **`templates/front-page.html`**, not by page 57's content. The template has no `wp:post-content` block, so **page 57's content never renders**.
- Its body is: `animal-writes/home-hero` (PHP block, `includes/home.php`, `aw_block_home_hero`), then nine hard-coded patterns (help-now, find-help, people-row, aw-pair, whats-happening, learn, animal-law, take-part, aw1-story), a FAQ group using `kits-by-wugweb/faq-schema`, and `animal-writes/home-share`.
- Page 57's own content (79 blocks: a hero cover "Not strays. Ours.", story covers, ad blocks) is an older or different design. It is not on the live page.

### Consequences for work already done

- **The findability kit's Home step is void.** `docs/staging-findability/` adds Opportunities and Media & PR links to page 57's content. Visitors never see them. Re-target this step to the front-page structure (section 4). The findability apply script has not been run; its Home part must change before it is.
- **The earlier "Home 57" render hashes** (port plan section 6.4, `74342163c46796f7`) measured page 57's content, not the front page. They do not show what visitors see. Use the front-page render below for any later check.

## 2. Sections: dynamic or static

| section | what it is | keep as | why |
|---|---|---|---|
| home-hero | `animal-writes/home-hero` (PHP) | **dynamic block**, keep | PHP render (`aw_block_home_hero`) |
| find-help | `directoryweb/find-help` (plugin block) | **dynamic block**, keep | plugin data |
| people-row | query + post template + static heading | **static wrapper around a query** | the query is dynamic; heading and intro are hard-coded |
| whats-happening | query + post template + static heading and buttons | **static wrapper around a query** | as above |
| learn | query + post template + static heading and buttons | **static wrapper around a query** | as above |
| animal-law | query + post template + static heading and buttons | **static wrapper around a query** | as above |
| home-share | `animal-writes/share` | **dynamic block**, keep | share links from the site layer |
| help-now | 90 blocks: heading, copy, buttons (no query) | **static content** | hard-coded copy |
| aw-pair | wrapper around 3 nested patterns (aw-sc, rabies-card, aw-default-card) | **static content** | hard-coded copy; nested cards are the same kind |
| take-part | wrapper around take-part-cards | **static content** | hard-coded copy |
| aw1-story | 74 blocks: cover, image, copy, buttons | **static content** | hard-coded copy and media |
| FAQ | `kits-by-wugweb/faq-schema` | **keep as dynamic** (its questions feed the FAQ schema) | the answers need to stay in one place with the schema |

Rule: **queries and plugin/PHP blocks stay dynamic; headings, copy, buttons and media become editable content.** Query blocks inside an editable section stay query blocks.

## 3. Two ways to make it editable (choose one)

**A. Page 57 holds the sections (content-driven front page).**
- `front-page.html` becomes: header, `wp:post-content`, newsletter, footer.
- Page 57's content is replaced with the nine sections, serialized from the current patterns, so the output is identical.
- Pro: the Home page is one editable page, like others. Con: page 57's current content (79 blocks, the older design) is lost unless backed up; the front page then depends on a single DB post, so a bad edit changes the live Home.

**B. Synced patterns (recommended).**
- Keep `front-page.html` as the template. Each static section becomes a synced pattern (a `wp_block` post with the same markup), referenced by `wp:block {"ref": N}` in the template.
- Editors change a section in the block editor; the template keeps the layout and the dynamic blocks.
- Pro: the template structure (order, dynamic blocks, FAQ schema) stays in code; sections are editable one by one; the look is unchanged if the synced markup matches. Con: `wp_block` posts are DB content, so they can drift from the theme's pattern files. Decide the source of truth per section (recommend: the DB, after the first copy; delete the theme copy only then).
- The Home link group from the findability kit goes in as its own synced pattern, placed after the hero.

Recommendation: **B.** It keeps the template and its dynamic blocks in code, and each section can be edited on its own.

## 4. Steps for B (not run)

1. Back up: `front-page.html`, the nine pattern files, and `wp_block` posts (none yet) into a backup dir; back up page 57's content (`wp post get 57 --field=post_content`).
2. For each static section (help-now, aw-pair, take-part, aw1-story, FAQ copy if static), create a `wp_block` post with the pattern's exact markup (`wp post create --post_type=wp_block`), publish, record the ID.
3. Replace each static `wp:pattern` line in `front-page.html` with `wp:block {"ref": ID}`. Keep the dynamic ones as they are.
4. Render check: the front page through `do_blocks` of the template, before and after, must hash equal. Required for the look to be unchanged. (The check script to write: `checks-home.sh`.)
5. Only then: add the Home link group as a synced pattern after the hero, and render-check the links appear.
6. Rollback: restore the template from the backup; the `wp_block` posts can be trashed (not deleted) and the template restored.

## 5. Boy 3's prod copy of page 57

- Not read. Production is not touched from this session (owner rule: staging only for reads here).
- Needed from Boy 3 (read-only on prod): (a) `wp option get page_on_front` and `show_on_front`; (b) whether prod's `front-page.html` matches staging's (checksum); (c) `wp post get 57 --field=post_content` on prod, to see whether prod's page 57 differs from staging's.
- If prod's page 57 is the editable source the owner wants, option A would be the one to match prod; then staging's page 57 must be brought in line with prod first. Either way, prod and staging must match before anything is applied to prod.

## 6. Decisions for the owner

1. A or B (recommend B).
2. Whether the older page 57 content should be kept (as a draft page, not the front page) or discarded.
3. Which copy is the source of truth for each section once copied (DB vs theme file).
4. Boy 3's prod facts above before any prod step.

## 7. Not in this plan

- The breadcrumb fix (applied on staging; its checks now pass).
- RankWeb's icon and hub bugs (upstream).

## 8. Review against the loaded skills (wordpress-router, wp-block-themes, wp-patterns, wp-block-development, frontend-design, web-quality-accessibility, ui-ux-pro-max)

- **Heading structure survives the move.** Each section that becomes a synced pattern keeps its heading level; the front page must have one h1 and no skipped levels (web-quality-accessibility 2.4.6; ui-ux-pro-max `heading-hierarchy`). Add to `checks-home.sh`: heading levels of the rendered front page.
- **Focus and skip link.** The moved sections must not change the skip link target (`#main`) or the focus order (`ui-ux-pro-max` `focus-states`, `keyboard-nav`). Check with the signed-in browser, not the server render.
- **Block-only markup for the synced patterns (wp-patterns guardrail 1).** The existing sections use theme classes (`kit-*`, `aw-*`) and inline style attributes. Keep them as they are for this change (the look must not change), and record in the plan that moving to preset-only markup is a separate, later step.
- **Dynamic blocks (wp-block-development).** The `render.php`/PHP blocks (`animal-writes/home-hero`, `directoryweb/find-help`, `animal-writes/share`) stay as blocks; their attributes are not copied into `wp_block` content.
- **Source of truth.** wp-block-themes prefers theme-owned patterns in `patterns/`. Option B puts copies in the database. The plan's recommendation stands, but once a section is copied, the database copy is the source and the theme file must be removed or marked as a fallback, or the two drift.
- **Visual design (frontend-design, ui-ux-pro-max `primary-action`).** Option B does not change the visual design, so no redesign is part of this plan.

## 9. Breadcrumb review against the same skills

- The Home word is added by CSS (`content: "Home"`) on the link whose `aria-label` is already "Home". The SVG is `aria-hidden`. Screen readers get the label from `aria-label`, so the words are not duplicated. Accepted as a stop-gap: the markup comes from RankWeb and cannot be changed from the theme. The root fix is upstream.
- The trail is a `nav` with `aria-label="Breadcrumb"` and `aria-current="page"` on the last item, which matches web-quality-accessibility 4.1.2 and ui-ux-pro-max `breadcrumb-web` (three levels).

## 10. Prod facts (read by the staging audit session, read-only; recorded here)

- Prod: `show_on_front` = page, `page_on_front` = 57, front-page template from the theme, no post content in the template, no DB template copy.
- Prod has **7** patterns in the front page; staging has **9**. Which two differ is not yet known. Before any build, compare the two lists by name and checksum.
- Prod page 57 is 15,586 bytes; staging page 57 is 16,381 bytes. Prod page 57 also never renders.
- Status: **on hold.** The owner is deciding option A or B. Nothing is built until they answer.
