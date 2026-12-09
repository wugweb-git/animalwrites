# Content model v2: taxonomy inventory, registration and proposal (9 Dec 2026)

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
| `kits_place` | **Keep** in this round (system layer); **later move to meta** (`aw_state_code`, `aw_district_code`) | The place URL comes from LGD codes; the taxonomy has no URL. Meta is the fit for a fixed code | Place pages earn at least 5,415 clicks (v2) |
| `kits_animal` | **Move to meta** (`aw_animals`) when Kits Core is decided; keep until then | Public=0, no URL; the listing already keeps animals as text | 14 terms, 3,624 objects |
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
