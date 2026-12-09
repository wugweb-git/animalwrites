# Content model v2: taxonomy inventory, registration and proposal (9 Dec 2026)

> **Correction (9 Dec, after the owner's check):** the shared taxonomies and `aw_press` are registered by **SCF definitions in the database** (acf-taxonomy posts 35493–35501; acf-post-type posts 35502 and others), before the theme. The theme's loops are fallbacks that skip them. Sections 2 (drift item 1), 3, 10 and the classweb plan assumed theme registration and are superseded: the `classweb` plugin is withdrawn. See docs/press-public-build-2026-12-09.md.

Owner rule (9 Dec): **confirm taxonomies on staging first; taxonomies must not be theme based** (they vanish on a theme switch).
Staging is the reference. Read-only: no site, database or URL changes were made.
Kits Core and system-layer taxonomies stay as they are until Kits Core is decided (deferred, owner 9 Dec). The
animalwrites-* mu-plugins are being retired; no registry.

## 1. Staging inventory (every taxonomy)

Counts from staging (`wp eval`, read-only). Prod counts in the last column for drift. "Menu" = admin menu location.

| Taxonomy | Label | Registered where (staging) | Object types | Terms | Objects | public / UI / REST / rewrite | Menu | Prod (terms / objects) |
|---|---|---|---|---|---|---|---|---|
| `category` | Categories | WordPress core | post, aw_campaign, aw_legal, directoryweb_listing, aw_news, aw_opportunity | 20 | 6,249 | 1 / 1 / 1 / category | Posts | 20 / 7,257 |
| `post_tag` | Tags | WordPress core | post, aw_campaign, aw_legal, directoryweb_listing, aw_news, aw_opportunity, aw_press | 53 | 16,458 | 1 / 1 / 1 / tag | Posts | 53 / 16,492 |
| `kits_place` | Places | theme `inc/core/taxonomies.php:47` (loop) | post, page, aw_news, aw_legal, aw_opportunity, aw_press | 820 | 9,336 | 0 / 1 / 1 / off | Classifications | 820 / **0** |
| `kits_animal` | Animals | theme `inc/core/taxonomies.php:47` (loop) | aw_listing, directoryweb_listing, aw_news, aw_legal, aw_opportunity, aw_press, post, page | 14 | 3,624 | 0 / 1 / 1 / off | Classifications | 14 / 3,624 |
| `kits_source` | Sources | theme `inc/core/taxonomies.php:47` (loop) | post, page, aw_news, aw_legal, aw_opportunity, aw_press | 537 | 2,525 | 0 / 1 / 1 / off | Classifications | 537 / 2,526 |
| `kits_content_type` | Content types | theme `inc/core/taxonomies.php:47` (loop) | page, post, aw_news, aw_legal, aw_opportunity, aw_press | 26 | 2,681 | 0 / 1 / 1 / off | Classifications | 24 / 2,678 (no Guidance, Opportunity, Profile differences checked) |
| `kits_media_group` | Media usage | theme `inc/core/media-groups.php:29` | attachment | 17 | 7,266 | 0 / 1 / 1 / off | own menu (show_in_menu) | 13 / 8,140 |
| `kits_campaign_link` | Linked campaigns | mu-plugin `animalwrites-kits-core/includes/campaign-links.php:28` | aw_news, aw_legal, post, aw_press, aw_opportunity, aw_campaign, aw_social | 6 | 429 | 0 / 1 / 1 / off | own menu (`show_in_menu` true, line 46) | 6 / 473 (prod: not in menu) |
| `kits_media_type` | Media types | **prod only** (no code on staging) | attachment | — | — | — | — | 2 / 84 |
| `wp_pattern_category` | Pattern Categories | WordPress core | wp_block | 2 | 13 | 0 / 1 / 1 / off | Patterns | — |
| `advanced_ads_groups` | Ad Groups | Advanced Ads plugin | advanced_ads | 0 | 0 | 0 / 1 / 1 / off | Ads | — |
| `planweb_channel` | Channels | plugin `planweb/includes/store.php:55` (internal) | planweb_entry | 11 | 151 | 0 / 0 / 1 / off | none | 11 / 151 |
| `planweb_owner` | Owners | plugin `planweb/includes/store.php:55` (internal) | planweb_entry | 5 | 90 | 0 / 0 / 1 / off | none | 5 / 90 (label "Tags" on prod) |
| `planweb_type` | Types | plugin `planweb/includes/store.php:55` (internal) | planweb_entry | 5 | 125 | 0 / 0 / 1 / off | none | 5 / 125 (label "Tags" on prod) |
| core others | Formats, Themes, Template parts, Link categories, Navigation menus | WordPress core | — | — | — | — | — | — |

**Classifications menu.** The menu is built by the theme (`inc/core/taxonomies.php`, `admin_menu` priority 20). It lists
the four theme taxonomies in one menu item with one submenu per taxonomy: Places, Animals, Sources, Content types.
`kits_media_group` and `kits_campaign_link` add their own menus instead of appearing there.

**Where each is read (code):** `kits_place` is read by the DirectoryWeb place pages and LGD code lookup;
`kits_content_type` by the content-type presets and the legal library; `kits_source` by SourceWeb attribution;
`kits_animal` by the listing filters; `kits_media_group` by the media library columns (rankweb); `kits_campaign_link` by the
campaign pages (mu-plugin). Searches run on the code in `plugins/` and `themes/`; the list is complete for the repo and the
theme on staging.

## 2. Drift and findings

1. **The theme's `inc/core/` folder is not in git.** `themes/kits-by-wugweb/inc/core/` has zero files on
   `origin/wordpress` and `origin/wordpress-dev`, yet staging runs `taxonomies.php`, `media-groups.php` and `content-types.php`
   from it. The repo worktree has no `inc/core` folder either. Staging therefore runs theme code that git does not record.
   Any change here cannot be reviewed or deployed through the repo until the folder is tracked.
2. **kits_place has 820 terms on both sites but 9,336 objects on staging and 0 on prod.** Prod has no place tags on content.
   Staging is ahead on data; the taxonomy itself is the same.
3. **kits_media_type exists on prod only** (84 attachments, 2 terms, no code on staging). Staging does not have it.
4. **kits_content_type differs:** 26 terms on staging against 24 on prod (staging adds Guidance and Opportunity-type
   terms and test terms such as Form, Page, Survey, Timeline).
5. **Labels differ:** the planweb taxonomies are labelled "Tags" on prod and "Channels/Owners/Types" on staging.
6. **kits_campaign_link menu:** shown in a menu on staging, not on prod. The same code is in two places.
7. **Registration is spread across three places:** theme (4 taxonomies, one loop, plus media groups), mu-plugin (1), plugin
   (planweb, DirectoryWeb places on prod). That is the cause of the owner's concern: a theme switch removes four taxonomies
   and their admin menu.

## 3. Where registration should live (options for the owner)

> **Superseded by section 10** (owner, 9 Dec: the taxonomies must survive a theme switch; the recommendation is one plugin, `classweb`, with exact files and functions).

The rule: taxonomies must not be theme based. The data (terms and relationships) is kept in the database either way; the
risk is only the registration and admin menu.

| Option | What it is | For | Against |
|---|---|---|---|
| **(a) Small dedicated content-model plugin** in `plugins/` (e.g. `plugins/animal-writes-content-model/`) | One plugin that registers every shared taxonomy and the content-type terms, plus one Classifications menu. Taxonomy slugs unchanged | Survives a theme switch. Tracked in git and reviewed by the normal PR gate. Small and single-purpose. Fits the "no registry" rule | A new plugin to maintain and deploy. Must be active on every site |
| **(b) Move into the plugin that owns the data** (DirectoryWeb for places and listing animals; SourceWeb for sources; keep content-type in the same content plugin) | Each owning plugin registers its own taxonomies | Places sit with the code that fills them (LGD codes). No new plugin | Shared taxonomies (content type, animal, source) cross plugins; a plugin switch would hide them. Two owners for one menu |
| **(c) Keep the theme** but move the file into git (`inc/core/` tracked) and register on a plugin-safe hook | Stop the drift, keep the theme as host | Least change | Breaks the owner's rule: a theme switch still removes the taxonomies |

**Recommendation: (a)**, one small plugin. Option (b) is the fallback if the owner wants places to stay with
DirectoryWeb. Option (c) does not meet the owner's rule.

### Migration steps (same slugs, so terms and relationships are untouched)

1. Track `inc/core/` in git on a branch (no behaviour change). Record the current registration in the repo.
2. Create the plugin with the same slugs and the same arguments (labels, hierarchical, show_in_rest, show_admin_column,
   rewrite off, public off). Do not change `object_type`.
3. On **staging only**: activate the plugin, then deactivate the theme loop by removing the four `register_taxonomy`
   calls from `inc/core/taxonomies.php` (the theme's `taxonomy_exists()` guard already skips a taxonomy that is registered
   first; check the order). Verify counts (table in section 1) are unchanged, and that the Classifications menu still lists the
   same items.
4. Verify on staging: term counts, object counts, the place pages, listing filters, the media group column. Test a theme switch
   to a stock theme on a copy, and confirm the taxonomies remain.
5. Only after the owner's yes: the same on prod, with a backup of `wp_terms`, `wp_term_taxonomy` and `wp_term_relationships` first.
6. Retire the mu-plugin copy (`campaign-links.php`) once the plugin owns it; keep the slug `kits_campaign_link`.

**Risk:** a double registration if both run (the theme guard skips duplicates; the plugin must register first or the
theme loop must be removed). **Medium** for `kits_place` (820 terms, 9,336 objects on staging; prod has none on content
yet). **Low** for the rest. Rollback: deactivate the plugin and re-enable the theme loop; the terms are not changed.

## 4. Per taxonomy: keep, merge, move to meta or retire

Each row: decision, reason, evidence. Sources in section 5.

| Taxonomy | Decision | Reason | Evidence |
|---|---|---|---|
| `category` | **Keep** | Core topic grouping; WordPress-native | 20 terms, 6,249 objects (staging) |
| `post_tag` | **Keep** for topics; **retire the type-tags** (Official Release, Circular, Rule, Judgment, Advisory, Notification, Template, Act, Job, Volunteer, Internship, Research, Guide) | Tags that act as types duplicate the kind terms | Tag archives earned 10 clicks in 12 months (v2 #5) |
| `kits_content_type` | **Keep as the one kind list**; drop News and Press terms (redundant with post types) | One list per type. Schema.org uses the type, not a tag | Research 163 posts; Guide 64; News 2,181 |
| `kits_place` | **Keep as a taxonomy** (corrects the earlier "move to meta") | It is hierarchical (state, then district) and shared by 6 post types. Meta cannot give a parent-child filter across types. The place URLs come from LGD codes in DirectoryWeb, a separate source; the taxonomy is the editor's tag | 820 terms, 9,336 objects (staging); place pages earn at least 5,415 clicks |
| `kits_animal` | **Keep as a taxonomy** (corrects the earlier "move to meta") | Animals are shared by 8 post types (listings, news, library, opportunities, press, posts, pages), so one term list filters across all of them. Meta would need a query per type. The listing text field is a copy, not the source | 14 terms, 3,624 objects, 8 object types |
| `kits_source` | **Keep** | Attribution of where an item came from; many values (537) | 2,525 objects |
| `kits_media_group` | **Keep** (attachments only) | Usage groups for media; no URLs | 17 terms, 7,266 objects |
| `kits_campaign_link` | **Keep** (owner decision 9 Dec: kept as it is) | Campaign relations across types | 6 terms, 429 objects |
| `kits_media_type` (prod only) | **Retire** on prod after a check of the 84 attachments | Duplicates media groups; no code reads it | 2 terms, 84 objects, prod only |
| `planweb_*` | **Keep** (internal to PlanWeb, no UI) | Not content; no public meaning | 151 / 90 / 125 objects |
| `advanced_ads_groups` | **Keep** (owned by Advanced Ads) | Not ours to change | 0 terms |

**Merges:** `kits_content_type` News and Press terms (redundant with post types). Type-tags into the kind list (section 4
above). Campaign topics stay as `kits_campaign_link`.

## 5. External sources

WordPress (developer docs, fetched 9 Dec 2026):
- Plugin Handbook, taxonomies: <https://developer.wordpress.org/plugins/taxonomies/> (updated 14 Dec 2023).
- Working with custom taxonomies: <https://developer.wordpress.org/plugins/taxonomies/working-with-custom-taxonomies/> ("it can be included in a theme or as part of an existing plugin if desired").
  **The handbook does not say that taxonomies must live in a plugin to survive a theme switch.** That is common practice, not
  a quoted rule. Unverified against an official source.
- Theme Handbook: <https://developer.wordpress.org/themes/> (no guidance on registering types in themes; linked sections not checked).
- `register_taxonomy()` reference: <https://developer.wordpress.org/reference/functions/register_taxonomy/>
  defaults: public true; publicly_queryable follows public; show_in_rest **false**; show_admin_column **false**; rewrite **true**.
  Our taxonomies set show_in_rest, show_admin_column and rewrite explicitly, so the defaults do not apply to them.

Schema.org (fetched 9 Dec 2026):
- NewsArticle <https://schema.org/NewsArticle>: "an article whose content reports news." Use for news items.
- Legislation <https://schema.org/Legislation>: "A legal document such as an act, decree, bill, etc." Use for Act, Rule, Circular.
- LegislationObject <https://schema.org/LegislationObject>: "A specific object or file containing a Legislation." Use for the file of a legal item.
- Judgment: **no matching schema.org type** found. Use Article or CreativeWork (unverified as the best choice).
- JobPosting <https://schema.org/JobPosting>: "A listing that describes a job opening in a certain organization." Use for jobs; volunteer roles are a stretch.
- Event <https://schema.org/Event>: "An event happening at a certain time and location." Use for webinars, rallies.
- Campaign: **no native type**; Event or CreativeWork is the fallback (unverified).
- Report <https://schema.org/Report>: "A Report generated by governmental or non-governmental organization." Use for research reports.
- Organization <https://schema.org/Organization>, Place <https://schema.org/Place>, DefinedTerm <https://schema.org/DefinedTerm>: for publisher, places and glossary.

Google structured data (fetched 9 Dec 2026; dates not shown on the pages):
- Article / NewsArticle <https://developers.google.com/search/docs/appearance/structured-data/article>: no required properties; recommended author, datePublished, dateModified, headline, image.
- JobPosting <https://developers.google.com/search/docs/appearance/structured-data/job-posting>: required datePosted, description, hiringOrganization, jobLocation, title.
- Event <https://developers.google.com/search/docs/appearance/structured-data/event>: required name, startDate, location.

Information architecture (NN/g):
- Taxonomy 101 <https://www.nngroup.com/articles/taxonomy-101/>: a taxonomy is "a map of concepts we use to describe our content", kept separate from content types and navigation.
- Filters vs facets <https://www.nngroup.com/articles/filters-vs-facets/>: every facet needs metadata on all current and future content, which makes it costly to maintain.
- Not fetched (search snippets only): polyhierarchy and top-10 IA mistakes pages.

Comparable sites: see v2 section 3 (text-only fetches; schema on those sites unverified).

## 6. Questions for the owner

1. **Registration:** option (a) one content-model plugin (recommended), (b) into DirectoryWeb and SourceWeb, or (c) keep the theme with `inc/core/` in git?
2. **inc/core in git:** may we track the theme's `inc/core/` folder on a branch first? Staging runs it, git does not record it.
3. **kits_media_type on prod:** retire after checking the 84 attachments?
4. **kits_place:** keep the taxonomy for now, and move to meta later (with Kits Core)?
5. **Type-tags:** approve retiring the type-tags with 301s to the matching category or hub?
6. **Campaign link menu:** keep it on its own menu on staging, or in the Classifications menu like the others?

## 7. Argued decisions, per type and taxonomy (owner: "keep-as-is needs a reason")

Each row: a change, a merge, a retirement, or a keep with the reason. Owner-pending items (tag retirements #3, listing
name #4, opportunities fold-in #6) are argued here but **not** acted on.

| Item | Decision | Argument | Where the current setup is wrong |
|---|---|---|---|
| `aw_news` (News) | **Keep the type; drop the News term** | News is the largest type (2,382 items; `/news/` earns at least 1,107 clicks in 12 months). A post type with its own URL, template and workflow is the right unit. The News term repeats it on all 2,181 items and adds nothing to the URL | The kind term duplicates the type |
| `aw_legal` (Library, `/library/`) | **Keep the type; merge the kinds into one list; retire the duplicate tags (pending #3)** | Demand is on the item: the top five library URLs earn 853 clicks. Ten kinds exist as both a term and a tag (Official Release has 49 terms and 58 tags), so one fact is kept twice | Two lists for one kind; a kind is a term in one place and a tag in another |
| `aw_press` (Press) | **Keep the type; make it public (section 8)** | Owner: "our PR and coverage", public. The type already has 69 published items, and the Media & PR hub reads them. Public=0 means the hub is a list of pages that cannot be opened | Private type with a public hub: items are listed but cannot be visited. Its registration is in the theme (`press.php:118`) |
| `aw_opportunity` (Opportunities) | **Keep the type for now; the fold-in into a page is pending (#6)** | 16 items, 10 clicks in 12 months across 8 URLs. A type with 16 items and no traffic is thin, and the case for folding it into a page is real. It is not decided, so it is not acted on. Argument for keeping: the hub has its own list and a volunteer link | Kinds (Job, Volunteer, Internship, Event) appear as both term and tag |
| `aw_campaign` (Campaigns) | **Keep** | 6 campaign pages earn at least 3,020 clicks, the best per-URL pattern on the site. Campaign pages need a template and a fixed URL | None found |
| `aw_listing` (Listings; `directoryweb_listing` on staging) | **Keep; the name is pending (#4)** | 7,565 published listings earn at least 2,393 clicks. The name is what decides the template slug (section 9). Changing it is a migration, so not acted on | Staging and prod use different names for the same post type |
| `post` (Articles, Guides, Research) | **Keep the post type; Research and Guide stay kinds (owner, confirmed)** | 222 posts at the root URL. Research (163) and Guide (64) do not get their own URL. A new type would move about 230 URLs for no measured gain | Kinds exist as a term and a tag (Research 163 / 166; Guide 64 / 65). Keep the term, retire the tag (pending #3) |
| `page` | **Keep; add page templates (section 9)** | 25 published pages are the hubs and the information pages. They already use page templates (41 default, 7 page-hub, 6 campaign-page) | Pages are not split by kind: about, corrections and terms share one layout |
| `kits_content_type` | **Keep as the one kind list for all types; drop News and Press terms** | Kinds (Act, Rule, Circular, Judgment, Research) are the only thing the type does not say. One list is easier to keep right than a list per type | The same kind is in the term list and as a tag. The News and Press terms repeat their types |
| `category` | **Keep** | The topic grouping used by news, library and posts (2,517, 205, 232 links). Courts and Judgments, Laws and Rules are topics, not kinds | Two topics (Courts, Laws) mean the same as two kinds (Judgment, Rule). Keep topics, do not use them as kinds |
| `post_tag` | **Retire the type-tags (pending #3); keep topic tags** | Tag archives earned 10 clicks in 12 months. Type-tags duplicate kinds | 11 type-tags on 16,458 objects are a second list of kinds |
| `kits_place` | **Keep as a taxonomy** | Hierarchical (state, then district) and shared by 6 post types. Place pages come from LGD codes (DirectoryWeb), not from the term | Registered in the theme; must move (section 10) |
| `kits_animal` | **Keep as a taxonomy** | 14 terms shared by 8 post types. One term list filters across all of them | Registered in the theme; must move (section 10) |
| `kits_source` | **Keep** | 537 terms and 2,525 objects: attribution of where an item came from. Too many values for meta to filter well | Registered in the theme; must move (section 10) |
| `kits_media_group` | **Keep** | Usage groups for attachments (17 terms, 7,266 objects). Used by the media library columns | Registered in the theme; the label on staging ("Media usage") is not the one the registration sets ("Media groups"): something else overrides it |
| `kits_campaign_link` | **Keep (owner, 9 Dec)** | Campaign relations across types (6 terms, 429 objects) | Registered in the mu-plugin that is being retired; must move (section 10) |
| `kits_media_type` (prod only) | **Retire on prod, after a check of the 84 attachments** | 2 terms, no code reads it on staging, and the media groups already classify attachments | Exists only on prod: the two sites differ |
| `planweb_channel`, `planweb_owner`, `planweb_type` | **Keep** | Internal to PlanWeb, no UI, no public meaning | Prod labels them "Tags"; staging uses the right names |

## 8. Press: public plan (plan only; the owner applies it)

**Where it is registered today:** `themes/kits-by-wugweb/assets/site/includes/press.php:118` (register_post_type 'aw_press',
`public => false`). It is in the theme, so it must move with the taxonomies (section 10): the owner's rule covers post types too.

**Changes to make (in the plugin, not the theme):**
- `public => true`, `publicly_queryable => true` (today: false, false).
- `show_in_rest` stays as it is (today: 0). Keep it off unless an API user needs the items; the intake endpoint uses the REST route, not the type's REST field.
- **Rewrite slug: `press`**, so items live at `/press/{slug}/`. Collision check on staging: no page or post named `press`
  (free); `media-pr` is free too; `press-coverage` is a **page** (#8811), so it cannot be a post type base (WordPress would
  reject the clash). The hub keeps `/press-coverage/`, and the old `/media/` 301 (hubs.php:31) is unchanged.
- **Archive: no** (`has_archive => false`). The hub at `/press-coverage/` is the archive: it already lists the items through the
  query in `hubs.php` (line 241). A second archive would duplicate it.
- **Rank Math:** the sitemap option for aw_press is unset on staging (aw_news is "on"). Set it to on once the type is public,
  and check that the item appears in the sitemap. The schema mapping already exists (`plugins/rankweb/includes/schema.php`,
  and `directoryweb/includes/featured.php:431` maps aw_press to NewsArticle).
- **Single template:** a new `single-aw_press` block template (no file today; items use the generic single template).
- **Hub links:** `hubs.php:433` sets `isLink` to **false** for aw_press cards, so press cards cannot be clicked. When the
  type is public, set it to true, and the card links to `/press/{slug}/`.
- **Items:** 69 published items become public at once. Two are drafts. Owner review of the 69 before the switch
  (they carry external URLs, logos and dates). The intake endpoint (`press.php:412`) creates items as pending, so new items
  stay private until someone publishes them.

**Steps (staging first):** move the registration (section 10); set public and the slug; check the hub cards and links; set Rank
Math; check the sitemap; review the 69 items; then prod on a yes.

**Risk:** medium. Public items can be indexed as news (NewsArticle schema) with no archive page of their own; the hub is the
only list. Rollback: set public false again; the URLs stop resolving, so redirect first if any item is linked from outside.

## 9. Templates: listings and pages

**Listings are a post type.** The block template is chosen by the post type's slug (WordPress template hierarchy): a single
listing uses `single-{post_type}`, and a list of listings would use `archive-{post_type}`. The name of the post type decides
the file name, so the name question (#4) decides the template slug:
- `aw_listing` (prod, repo): `single-aw_listing.html`.
- `directoryweb_listing` (staging): `single-directoryweb_listing.html`. The file must match the name the site uses.

Listings have **no archive** (`has_archive` is false on prod), so no `archive-{type}` template is needed. The directory list is
the `/directory/` page with place pages below it. Today: no `single-*` or `archive-*` template exists in the repo or in the
staging database. Items use the generic single template.

**Pages use custom page templates** (theme.json `customTemplates` with `postTypes: ["page"]`). The theme's `theme.json` already
defines three (page-wide, page-hub, campaign-page); the staging database uses page-hub (7 pages) and campaign-page (6), and 41
pages use the default.

**Proposed page templates (variants):**
| Template | Use | On staging today |
|---|---|---|
| page-wide | full-width content, e.g. long information pages | defined in theme.json; in use |
| page-hub | hub pages with a list (News, Library, Opportunities, Media & PR, Directory) | defined; used by 7 pages |
| campaign-page | campaign pages | defined; used by 6 |
| **page-landing** (new, proposed) | the home page and a few landing pages with a cover and a call to action | not defined; home uses the default |
| **page-info** (new, proposed) | legal and information pages (About, Corrections, Editorial policy, Privacy, Terms, Disclaimer) | not defined; these use the default |
| **single-listing** (block template, section above) | one listing | not defined |
| **directory hub** (page-hub, with place list) | the `/directory/` page | uses page-hub today |

**Single-items for each post type** (proposed block templates, the same names as the post types): `single-aw_news`,
`single-aw_legal`, `single-aw_press`, `single-aw_opportunity`, `single-aw_campaign`, `single-aw_listing`. None exists today.
Each should show the hub link (a breadcrumb back to the hub) and a related-items block; both are missing (findability doc).

## 10. Registration: one plugin, independent of the theme (plan; owner applies)

**Recommendation: one plugin, `classweb` (`plugins/classweb/`).** Reasons: the repo names its data plugins `-web` (directoryweb,
planweb, sourceweb, rankweb, insightweb, mailweb), so `classweb` (classifications) fits; it is one place for every shared
taxonomy and post type; it has no dependency on the theme or on kits-core, which is not coming back soon. The owner's label
rule applies: no "Kits" in any label.

**Files and functions to move (exact):**

| From (staging) | Function or block | To (classweb) |
|---|---|---|
| `themes/kits-by-wugweb/inc/core/taxonomies.php:14` | `kits_theme_taxonomies()` (the four definitions) | `includes/taxonomies.php` (same name, e.g. `classweb_taxonomies()`) |
| same file, `init` priority 5 (closure) | register loop with `taxonomy_exists()` guard | same, at `init` priority 4 |
| same file, `init` priority 20 (closure) | `kits_content_type_seed_terms()` and seeding | `includes/seed-terms.php` |
| same file, `admin_menu` priority 20 (closure) | Classifications menu and submenus | `includes/menu.php` |
| `themes/kits-by-wugweb/inc/core/media-groups.php:29` | `kits_media_group_register()` (init, default priority) | `includes/media-group.php`; keep the classifier function (`kits_media_group_classify`) in the theme: it is media logic, not registration |
| `mu-plugins/animalwrites-kits-core/includes/campaign-links.php:28` | `init` closure, priority 5, `kits_campaign_link` | `includes/campaign-link.php`; the rest of that file (matching and the campaign helpers) moves in a second step |
| `themes/kits-by-wugweb/assets/site/includes/press.php:118` | `register_post_type( 'aw_press' )` | `includes/post-types.php` (with section 8 changes) |
| `kits_taxonomy_current()` (`mu-plugins/animalwrites-kits-core/includes/taxonomy-rename.php:58`) | rename helper, used by media-groups | **Not moved.** It is in the retiring mu-plugin; media-groups already falls back to the plain name when it is missing (`function_exists` guard). Staging has no kits-core plugin, so the fallback is the one in use |

**Double registration while the theme copy still exists:**
1. **Taxonomies:** the theme already has `if ( taxonomy_exists( $name ) ) continue;` (taxonomies.php, init 5). The plugin
   registers at `init` priority **4**, which runs before the theme's priority 5. The theme then skips all four. Nothing else changes in the theme.
2. **Media group and campaign link:** neither has the guard. Add `if ( taxonomy_exists( $name ) ) return;` in front of the
   register call (theme media-groups.php:29 and the mu-plugin), or the plugin's priority 4 wins and the theme's call is a
   second registration on the same name (WordPress overwrites it; no error, but the arguments of the last call apply).
3. **Post type:** `register_post_type` has no guard. Add `if ( post_type_exists( 'aw_press' ) ) return;` in press.php:118.
4. **Admin menu:** the theme's Classifications menu (admin_menu 20) would duplicate the plugin's. Add an early return in
   the theme menu closure when the plugin is active, using a function the plugin defines (e.g. `if ( function_exists( 'classweb_taxonomies' ) ) return;`).
5. **Rollback:** deactivate the plugin: the theme copy registers the four taxonomies again (the guard then skips nothing,
   because the plugin is off). Terms and relationships never change, because the slugs are the same.

**How the Classifications menu is rebuilt in the plugin:** one `admin_menu` closure at priority 20 creates the top item
"Classifications" (`add_menu_page`, capability `manage_terms`, slug `edit-tags.php?taxonomy=kits_place`, as today) and one
submenu per taxonomy (Places, Animals, Sources, Content types, Media groups, Linked campaigns). The list is the same as today, so
the owner sees the same menu. The items stay on the same term screens (core's `edit-tags.php`).

**Labels:** the registration already uses labels without "Kits" (Places, Animals, Sources, Content types, Linked campaigns).
Two to correct: kits_media_group is set as "Media groups" in the file but shows "Media usage" on staging (something
overrides it: find and remove, or align); the slugs keep `kits_` (the owner accepted that: only the slugs carry it).

**Migration steps (staging first):**
1. Create `plugins/classweb/` with the files above. No behaviour change yet.
2. Activate on staging. Verify: the four taxonomies, media groups and linked campaigns exist with the same term and object
   counts (section 1 table), and the Classifications menu lists the same items.
3. Add the three guards in the theme and the mu-plugin (section 10 items 1 to 4). Remove nothing yet.
4. Test a theme switch on a staging copy to a stock theme: the taxonomies must remain.
5. Remove the theme and mu-plugin copies once the plugin has run for a week on staging.
6. Prod: only on the owner's yes, after a backup of `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships` and `wp_posts`.

**Risk:** low for the taxonomies (same slugs, guard and priority). Medium for `aw_press` (public, and the rewrite slug
must not collide). The mu-plugin is retiring, so its code needs a second step (campaign helpers). Prod has no `kits_place`
content yet, so the place move is the safest on prod.

## 11. Owner questions (short)

1. Approve `classweb` as the one plugin for the taxonomies and the press type? (Name, or another?)
2. Press: public with `/press/{slug}/`, no archive, the hub at `/press-coverage/`? Review the 69 items first?
3. Listing name (#4): `aw_listing` or `directoryweb_listing`? It decides the template name.
4. Page templates: add page-landing and page-info?
5. Pending as before: tag retirements (#3), opportunities fold-in (#6).
