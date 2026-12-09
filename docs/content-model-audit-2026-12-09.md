# Content model audit (9 Dec 2026)

Read-only audit of how content is typed and grouped, on prod and staging. Covers post types, the kits_content_type
terms, the tags and categories that act as types, page templates and the hub pages. Demand comes from Search
Console (12 months to 6 Dec 2026). Kits Core and system-layer taxonomies are **deferred** (owner, 9 Dec): kits_place,
kits_animal, kits_content_type, kits_source, kits_campaign_link, kits_media_group. Nothing here changes code, data
or URLs.

## 1. Inventory: how content is typed and grouped today

Counts are prod unless stated. Staging differs only where noted.

| Content type (post type) | Items (prod) | Public URL | Hub page | Kind term (kits_content_type) | Tags that act as types | Category links | Template |
|---|---|---|---|---|---|---|---|
| `aw_news` News | 2,382 published | `/news/{slug}/` | `/news/` (page) | News 2,181 (redundant) | none | 2,517 | none (single.html; styled by `.single-aw_news`) |
| `aw_legal` Library | 187 | `/library/{slug}/` | `/library/` (page) | Legal 52, Official release 49, Circular 23, Rule 17, Judgment 8, Template 6, Act 6, Advisory 4, Notification 3, Order 1 | Official Release 58, Circular 23, Rule 17, Judgment 8, Advisory 10, Template 6, Act 6, Notification 4 | 205 | none |
| `aw_press` Press | 69 | **none** (public=0) | `/press-coverage/` (Media & PR, page) | Press 74 (redundant) | none | 0 | none |
| `aw_opportunity` Opportunity | 16 | `/opportunities/{slug}/` | `/opportunities/` (page) | Job 17, Volunteer 3, Event 2, Internship 1, Opportunity 1 | Job 17, Volunteer 3, Internship 1 | 7 | none |
| `aw_campaign` Campaign | 6 | `/campaigns/{slug}/` | `/campaigns/` (page) | none | none | 5 | campaign-page (Type 1); campaign-type-2 (staging, not deployed) |
| `post` Article / Guide / Research | 222 | `/{slug}/` (root) | none (blog) | Research 163, Guide 64, Profile 1, FAQ 1 | Research 166, Guide 65 | 232 | single.html |
| `aw_listing` Listing | 7,565 | `/directory/org/{slug}/` | `/directory/` (place pages from LGD codes) | none | none | 1 | single-aw_listing |
| `page` | 25 | `/{slug}/` | the hubs: about, library, news, opportunities, press-coverage, resources, help, directory, campaigns | none | none | none | page, page-wide, page-hub, page-volunteer (staging also blank, no-title) |
| Internal (not public) | aw_social 32, aw_message 20, aw_volunteer, aw_claim, planweb_entry 115, user_request, wp_block 44 | none | none | none | none | none | none |

Staging differences: `aw_listing` is `directoryweb_listing` (DirectoryWeb 1.7.0, not in the repo); kits_content_type
on staging has Guidance 2, Opportunity 4 and four test terms (Form, Page, Survey, Timeline).

**Navigation:** the `wp_navigation` item is only `<!-- wp:page-list /-->`, so the menu lists every published page
automatically. Nothing is curated, and the hubs (Resources, Library, News, Media & PR, Opportunities, Get help,
Directory) sit at the same level as About, Terms and Sitemap.

## 2. Overlaps: the same meaning in several places

| Meaning | Where it lives today | Why it matters |
|---|---|---|
| **Research** | post type `post` (163 posts) **+** kits term Research (163) **+** tag Research (166) | Three representations of one thing. Its URL (`/{slug}/`) carries no type |
| **Guide** | `post` (64) **+** kits term Guide (64) **+** tag Guide (65) | Same as Research |
| **News** | post type `aw_news` (2,382) **+** kits term News (2,181) **+** category links (2,517) | The term repeats the post type |
| **Press** | post type `aw_press` (69) **+** kits term Press (74). The type is private, so the term does not add a URL | Redundant. The "Official Release" tag is also used for legal items |
| **Legal kinds** (Act, Rule, Circular, Judgment, Notification, Advisory, Template, Official release) | kits term **and** a tag of the same name, both on `aw_legal` (for example Official Release 49 term / 58 tags) | Two lists for one thing. Demand is on the item, not on the term |
| **Job, Volunteer, Internship** | kits term **and** tag, on `aw_opportunity` (Job 17 / 17) | Same duplication |
| **Judgments and rules as topics** | category "Courts and Judgments" and "Laws and Rules" **and** the legal kinds Judgment and Rule | A topic and a kind with the same meaning |
| **Wildlife and Birds** | category **and** kits_animal (kits_animal is deferred) | Deferred |

## 3. Demand per content type (Search Console, 12 months)

| Type | URL | Demand | Completeness |
|---|---|---|---|
| Campaigns | `/campaigns/` | at least **3,020 clicks** (6 URLs) | complete for the 6 pages |
| Library (aw_legal) | `/library/` | at least **853 clicks** (top five URLs: 706, 64, 42, 26, 15) | lower bound: the full library total was not summed |
| Listings | `/directory/org/` | at least **2,393 clicks** | lower bound (1,000-row cap) |
| Place pages | `/directory/{state}/{district}/` | at least **5,415 clicks** | lower bound (1,000-row cap) |
| News | `/news/` | at least **1,107 clicks** (top 1,000 URLs; the top item 57 clicks) | lower bound |
| Opportunities | `/opportunities/` | **10 clicks** in total across 8 URLs (8 URLs, complete) | complete |
| Press | none (private type); `/press-coverage/` page | **0 clicks**, 86 impressions on the page itself | complete |
| Research and Guide | `/{slug}/` (root, shared with all blog posts) | not separable: the URL does not show the kind | not measurable by type |

Timing: news, directory and opportunities URLs first earn in October 2026. Campaigns and library are older.

## 4. Proposed model (one content model)

**Principle.** A content type is a **post type** when its items have their own URL pattern, template or
workflow. A difference **inside** a type is a **kind term** (or a pattern variation), not a new post type.
Topic, place and campaign are groupings, not types. Keep URLs stable.

| Content type | Post type | Kind (term, inside the type) | URL and hub | Grouping | Template |
|---|---|---|---|---|---|
| News | `aw_news` | none (the type is the kind; drop the News term) | `/news/` | category (topic) | single-aw_news |
| Library item (legal and government) | `aw_legal` | the existing legal kinds, **one list only** (drop the duplicate tags) | `/library/` | category (topic) | single-aw_legal; kinds as a pattern variation |
| Opportunity | `aw_opportunity` | Job, Volunteer, Internship, Event (one list only) | `/opportunities/` | category (topic) | single-aw_opportunity; kinds as a pattern |
| Campaign | `aw_campaign` | none | `/campaigns/` | campaign (kits_campaign_link, deferred) | campaign-page (Type 1); campaign-type-2 |
| Article, Guide, Research | `post` | Guide, Research, FAQ, Profile (one list only) | `/{slug}/` (no change) | category (topic) | single (post); kinds as a pattern |
| Listing | `aw_listing` (keep the name; see Q4) | none (animals as meta) | `/directory/org/` | place (LGD codes, meta) | single-aw_listing |
| Press (editorial record) | `aw_press` | none | none (private); hub `/press-coverage/` | none | none (private) |
| Hub and utility pages | `page` | none | the hubs | nav (curated, Q5) | page, page-wide, page-hub |
| Internal types | aw_social, aw_message, aw_volunteer, aw_claim, planweb_entry, user_request | none | none | none | none |

**Merges (current → proposed):**
- Drop the kits term News (on aw_news, redundant); drop Press (on aw_press, redundant); drop Legal on aw_legal
  (redundant with the type). **Deferred:** the kits_content_type term changes belong to Kits Core.
- Tags that act as types → retire, with 301s to the matching category or hub: Official Release, Circular, Rule,
  Judgment, Advisory, Notification, Template, Act (on aw_legal); Job, Volunteer, Internship (on aw_opportunity);
  Research and Guide (on post). The tag removals do not depend on kits-core; the kind assignment does.
- Keep one kind list per type, not two. Where the kind list lives (kits term or meta) is for the kits-core decision.
- Topic categories stay as they are. The overlapping categories (Courts and Judgments, Laws and Rules) stay as
  topics and are not used as kinds.

**Templates:** one per post type (single-aw_news, single-aw_legal, single-aw_opportunity, single-aw_listing,
campaign-page; single for post). Kinds inside a type are **pattern variations** (for example a Judgment layout
inside single-aw_legal), not separate templates. Research and Guide need no template of their own.

**URL stability:** no post, listing, campaign, news or library URL changes in this model. The only URLs that change
are the retired tag archives (`/tag/{slug}/`), each needing a 301 (v2 #5). Tag archives earn little: the 11 type
tags earned 10 clicks in 12 months.

**Groupings:** topic = category (across news, library, posts); place = LGD codes (listings and place pages);
campaign = campaign post and kits_campaign_link (kept); kind = kits term within a type (deferred to kits-core).

## 5. Questions for the owner

1. **Press:** keep `aw_press` private (no URL today, Media & PR page has no demand), or publish `/press-coverage/{slug}/`?
2. **Research and Guide:** keep them as kinds on `post` (proposed), or make them post types? A new type would change
   about 230 URLs and needs a 301 list.
3. **Legal and opportunity tags:** approve retiring the duplicate tags with 301s to the matching category or hub?
4. **Listing name:** keep `aw_listing` (prod and repo) and align staging?
5. **Navigation:** keep the auto page-list, or curate the menu into the hubs (News, Library, Opportunities, Campaigns, Directory, Media & PR, Help)?
6. **Opportunities:** 10 clicks in 12 months across 8 URLs. Keep as a type, or fold into a page?
7. **kits-core:** when Kits Core is decided, should the kind lists move to meta or stay as terms?

## 6. Sources

- Database counts and term-to-type mapping: prod and staging, read-only `wp eval` (`get_post_type_object`, term
  relationships). Commands and output are in the session scratchpad.
- Search Console: connector property `sc-domain:animalwrites.in`, 12 months to 6 Dec 2026.
- Code: `themes/kits-by-wugweb/assets/site/content/content-types.php` (post type slugs and rewrite rules),
  `plugins/kits-core/includes/content-taxonomies.php` (kits terms), `plugins/directoryweb/includes/bootstrap.php`
  (aw_listing registration).
- Guidance used in v2: WordPress template hierarchy (selection by post type and slug, not term),
  https://developer.wordpress.org/themes/templates/template-hierarchy/ ; VIP on meta versus taxonomy,
  https://docs.wpvip.com/databases/optimize-queries/querying-on-meta_value/ .
