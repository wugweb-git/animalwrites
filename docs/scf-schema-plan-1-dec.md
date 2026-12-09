# SCF as the single schema source: inventory and plan (1 Dec 2026)
Status: list and plan only. Nothing has been changed on live or staging. Checked: live REST and wp-admin (1 Dec), the repo at `origin/wordpress`, staging's SCF screens.

## 1. Taxonomies (13 on live; 9 are ours)
| Taxonomy | Hier. | Attached to | Registered in | Notes |
|---|---|---|---|---|
| `category` (core) | yes | post, aw_listing, aw_news, aw_legal, aw_campaign, aw_opportunity | WordPress; attached by theme `content-types.php` | the owner's shared category (15 Oct) |
| `post_tag` (core) | no | post, aw_press, aw_news, aw_legal, aw_campaign, aw_opportunity, aw_listing | WordPress | Resource types (Guide, How-to, FAQ, Research) are tags (theme `tags.php`) |
| `kits_content_type` | yes | aw_news, aw_legal, aw_opportunity, aw_press, post | Kits Core `content-taxonomies.php` | REST on |
| `kits_source` | no | same five | Kits Core `content-taxonomies.php` | REST on |
| `kits_animal` | no | aw_listing, aw_news, aw_legal, aw_opportunity, aw_press, post | Kits Core `content-taxonomies.php` | listings filled from `aw_animals` text |
| `kits_campaign_link` | no | aw_news, aw_legal, post, aw_press, aw_opportunity, aw_campaign, aw_social | Kits Core `campaign-links.php` | campaign query lists filter by it |
| `kits_place` | yes | aw_news, aw_legal, aw_opportunity, aw_press, post | DirectoryWeb `content-places.php` | states and districts from the LGD file |
| `kits_media_group` | no | attachment | Kits Core `media-groups.php` | rest_base `media-groups` |
| `planweb_type`, `planweb_channel`, `planweb_owner` | no | planweb_entry | PlanWeb `store.php` | private, no UI |
Not ours: `nav_menu`, `wp_pattern_category`.

### 1a. Tags, pages and taxonomy grouping (owner, 1 Dec 2026)
- **`post_tag` (core) is now "Tag" and is used on every type of content**, not only Resources. It stays WordPress core (not moved to SCF, not renamed in code); in SCF the attachment is confirmed to cover all types. `category` is the same.
- **Page is a content type.** `page` is a content type too even though it is the default WordPress page. Animal Writes today: `kits_content_type` has no Page term (tree: News, Press, Legal and 8 children, Guidance and 4, Opportunity and 5, Event; 23 terms), and the default for pages is not set in `kits_content_type_defaults()`. The taxonomies are attached to news, legal, opportunity, press, resources (and listing for animals), not to `page`. To add: a Page term and `page` in each taxonomy's attached types, in the SCF JSON on staging. SourceWeb's section rules skip `page` and `attachment` on purpose; that stays.
- **Grouping (Animal Writes):** `kits_content_type` was last changed in code on 28 Nov 2026, 19:35 (PR 183, shipped with `kits_source`, `kits_animal` and `kits_place`). On 1 Dec only SCF's JSON and the guard were added (commits `b84201eb`, `93fbd002`), with no change to terms. I found no Animal Writes commit that groups the taxonomies into one admin menu group; today each shows its own menu (`show_in_menu` true). The one-sidebar-group "Taxonomy" record in Notion belongs to test.wugweb.com, not to this site, so it is only a reference. Grouping for Animal Writes is still to be defined: one "Taxonomy" menu group, set per taxonomy in SCF's Visibility tab.
- **Done on staging, 1 Dec 2026 (staging only, nothing on live):** `page` attached to `kits_content_type` in SCF (Content types, post 35495); the Page term exists (id 2709, 0 items). Old kind tags checked against the terms across news, legal, opportunity and Resources: every kind tag already matched its term except `notification` (3 legal items) and `volunteer` (3 opportunity items), whose terms were missing on staging. Created Notification (under Legal) and Volunteer (under Opportunity), assigned the 6 items, and moved Template under Guidance (it was top level). Staging now has 25 terms (the code's 23 plus Page and Profile). Resources: 17 have no content type (no tag, no default, by design). `aw_press` has no REST route on staging, so its items were not scanned (they got the Press default). No tag was removed. Kits Core is inactive on staging, so Tools → Content taxonomies returns 403 there; the sync was done through the REST API.
- **For CC:** mirror in git: `page` in `taxonomy_kits_content_type.json` object types; Page and Profile are not in `kits_content_type_tree()` yet (add them, or confirm they stay staging-only); live has no Page term and has a Profile term (id 2706).
- **Content type additions (owner, 1 Dec, done on staging):** a Content type is any published item with its own identity; the layout of an item is a setting on it, not a type. Added top-level terms Form (2715), Survey (2716), Timeline (2717), and attached `attachment` (media files). Page and the Resource post types carry Gallery, Form, Survey and Timeline. Survey and Timeline stay empty until their blocks exist. Fluent Forms forms and their entries are plugin data, not content, and get no term; the page that carries the form block gets Form. Notification and Volunteer are not content types (system-triggered; a volunteer is a type of person). No media-type term: the file format is the MIME type WordPress already stores. Media group stays as the use label (13 terms: Campaign photo, Document, Email banner, Favicon, Guide image, Library document, Listing photo, Logo, News image, Other, Press image, Source icon, Stock photo); it is not a gallery. A Gallery is a collection of media files with its own page; its layout (mosaic, grid, masonry, ajax library) is a "Gallery layout" field, to be built in SCF. Not yet done: assigning Media file to the 7,076 existing files (a Fill step in code), the Gallery layout field.
- **Also 1 Dec:** 11 placeholder and empty Resources trashed on staging; every remaining Resource has a content type; `kits_` key kept for all taxonomies, PlanWeb ones renamed in the CC prompt.
- **Definition of a content type (owner, 1 Dec):** a published item with its own page, a card block and a page pattern (a blog card and a blog page are the model). It may also take input or interaction: forms, surveys and other actionables that gather content from visitors. Not content types: modal, popup, drawer, banner and the like. They are blocks (a "block taxonomy" is not something we do). Layouts (mosaic, grid, masonry, ajax library) are settings on an item, not types. A term is added only when its card and page pattern exist; Survey and Timeline stay empty until then.
- **Media (owner, 1 Dec, being settled):** media type = the file format by extension (jpg, png, gif, avif, webp, svg, ico, mp4, pdf and so on), for systems and admin, not shown by the theme. Media group = what a file is used for (13 terms). Open: a media file has no page of its own, so by the definition above "Media file" fails as a content type; proposal is to detach `attachment` from Content type, drop the Media file term, and add a separate admin-only Media type taxonomy on attachments, filled from the extension. Gallery stays as the content type for a published collection.
- **Settled 1 Dec (staging done):** Media file term removed and `attachment` detached from Content type. Gallery term removed (owner, 1 Dec: a gallery is a pattern, not a page-level content type), with its draft sample. No "Gallery layout" SCF field and no layout taxonomy: Library layouts are patterns in code. List for now (not built): mosaic (exists as home and campaign blocks), masonry (wanted; one layout of the layout block, reading order kept), grid (no block found), ajax library (no block found). Library is the post type `aw_legal` (label "Library"); its Content type parent term is still named Legal; renaming it is deferred to a later reorganisation that also takes reporting and document types. Media type (admin-only, from the file extension, includes ico and svg) is agreed in principle but not created yet. Media group stays as the use label (13 terms).
- **Owner, 1 Dec (later):** one admin menu group "Taxonomy": yes. Legal term stays Legal (let it exist). Field groups: the seven draft preset groups and the duplicate Photos group are in the trash on staging (24 active, 8 trashed); leave them there. Settings → Content types page to be extended to every content type with metadata, URLs and the theme-library mapping (single, archive, card, pattern); see the CC prompt, step 4.5.
- **Owner, 1 Dec (later still):** Cards are not a content type (a card is a block type): the Cards preset (`kits_card`, `/cards/`) comes off Settings → Content types; six presets remain (portfolio, infographics, case studies, events, people, testimonials). `aw_` to `kits_`: taxonomies done; still `aw_` are the 7 post types, about 3,000 field and meta names across 390 files, the `aw/v1` REST namespace, options, `aw-` CSS classes and `animal-writes/*` block names. CC writes a rename plan only (CC prompt, step 7). This file is updated again when the staging changes are done.
- **Owner, 1 Dec (latest):** SCF is the plugin that handles definitions, including menus. Checked on staging (SCF 6.9.10): a post type has `admin_menu_parent`, a taxonomy has only `show_in_menu` and no parent, so SCF cannot group taxonomies under one "Taxonomy" menu; the custom menu function is dropped and each taxonomy shows under its post types' menus. Settings → Content types only turns content types On or Off in the theme (On loads the type's patterns, blocks and templates from the theme library, so the user can sync in more); it does not edit URLs or metadata (those live in SCF, shown read-only). Visibility is the sync between SCF's `active` flag and that tool, one switch and not two.
- **Fallback scope (owner, 1 Dec):** the Kits Core and SCF fallback is built and proven in this work (SCF off: Kits Core's definitions register from code behind the guards). Fallback for the other plugins (DirectoryWeb, PlanWeb, SourceWeb, InsightWeb, MailWeb, RankWeb) and Fluent Forms sits in their own plugin sessions, not here; if one is removed, items map to post or page, or an SQL dump. No theme stub, no per-plugin test matrix, no form fallback message in this work.
- **Owner, 1 Dec (campaigns, media usage, sync):** Linked campaigns (`kits_campaign_link`) is removed as a taxonomy: it is only a mapping of a campaign to its content (staging: 5 terms, 418 assignments; 17 code files read it, including the workers' topic rules), so it becomes an SCF relationship field "Campaign" with the old taxonomy kept hidden until every reader is moved and checked. Media usage (`kits_media_group`) moves out of Kits Core into the theme's site layer; Media type stays in Kits Core. The Content types tool syncs with what WordPress and SCF already register: it compares by key, uses what exists, creates only what is missing, and never changes or deletes. Taxonomies after this: Content types, Sources, Animals, Places, Media usage, Media type (plus core Categories and Tags, and PlanWeb's three).
- **Correction (CC report, 1 Dec):** "Profile details" is 20 fields in git, on staging and on live; the 28 quoted earlier in this plan was wrong. The two extra active groups on staging (24 versus live 22) are `group_aw_listing_registrations_in` and `group_aw_listing_removed_in`, which exist only on staging. Presets: `kits_presets_enabled` is an empty list on staging and live and the code treats empty as Off; the "On" I read on the Settings page was the checkbox label, not the state.
- **Media & PR, News, Social (owner, 1 Dec, corrected):** Media & PR is a curated collection of everything that mentions or talks about us, whatever its kind: social posts, news, events, citations, press. It is curation, not a content type. News is a page of news only. A social post (`aw_social`) is any item from a social platform, shown in the social block, no page of its own, never public; it can be about us, a campaign, or someone else, so it gets an About field (Animal Writes, Campaign, Someone else). `aw_press` is already a curated collection of outside mentions (one link each, format list); the proposal to evaluate is to keep it as the container and widen its formats with News, Event and Citation, against a "Mentions us" flag on every type. CC reports counts and recommends one; nothing is migrated, and the social formats stay in `aw_press` for now. Names kept: term "Press" (slug `press`), page "Media & PR" (`/media/`), no "media" slug in taxonomies.
- **Owner, 1 Dec (final on taxonomy menus):** no "Taxonomy" menu group and no taxonomy section on Settings → Content types; taxonomies are not content types. SCF's Taxonomies screen is the list, and each taxonomy shows under its post types' menus.
- **Scope of Settings → Content types (owner, 1 Dec):** it is not part of the SCF schema work. SCF holds every definition (taxonomies, post types, field groups, labels, URLs, attached types). The page is a theme function, synced from SCF and mapped to the theme library: it lists the types SCF has and turns the theme's loading of each On or Off. It stores and edits no definitions.
- **Page and fallback (owner, 1 Dec):** `page` is a content type held in SCF (attached to `kits_content_type`, Page term). If a taxonomy is missing, a page falls back to the native WordPress page and template; terms stay in the database. SCF holds all taxonomies and post types.
- Open: whether `page` carries `aw_*` taxonomies that no page uses today (place, animal). Owner to say; default is attach all, so editors can tag any page.

## 2. Content types mapped to taxonomies
| Post type | Label | URL | Public | REST | Taxonomies | Registered in |
|---|---|---|---|---|---|---|
| `post` | Resources | `/resources/{slug}/` | yes | yes | category, post_tag, kits_content_type, kits_source, kits_animal, kits_campaign_link, kits_place | WordPress core, relabelled by theme `aw_resources_post_args()` |
| `aw_listing` | Directory | `/directory/org/{slug}/`, archive `/directory/` | yes | yes | category, post_tag, kits_animal | DirectoryWeb `bootstrap.php` |
| `aw_news` | News | `/news/` | yes | yes | category, post_tag, content_type, source, animal, campaign_link, place | theme `content-types.php` |
| `aw_legal` | Library | `/library/` | yes | yes | same as aw_news | theme `content-types.php` |
| `aw_campaign` | Campaigns | `/campaigns/` | yes | yes | category, post_tag, kits_campaign_link | theme `content-types.php` |
| `aw_opportunity` | Opportunities | `/opportunities/` | yes | yes | same as aw_news | theme `content-types.php` |
| `aw_press` | Press | none | no | no | post_tag, content_type, source, animal, campaign_link, place | theme `press.php` (own menu) |
| `aw_social` | Social posts | none | no | no | kits_campaign_link | theme `social-posts.php` (under News) |
| `planweb_entry` | Calendar entries | none | no | yes (`planweb-entries`) | planweb_type, planweb_channel, planweb_owner | PlanWeb `store.php` |
| claims, volunteers, reports (slugs to confirm) | admin only | none | no | no | none | DirectoryWeb `claims.php`, Kits Core `volunteers.php`, `reports.php` (reports retired) |
| `kits_portfolio` | Portfolio | `/portfolio/` | switch | switch | none | Kits Core `presets.php`; fields: Portfolio (4): client, year, role, link |
| `kits_card` | Cards | `/cards/` (no list page, not in search) | switch | switch | none | Kits Core `presets.php`; fields: Cards (3): picture, one line, link |
| `kits_infographic` | Infographics | `/infographics/` | switch | switch | none | Kits Core `presets.php`; fields: Infographics (4): long text description, source, data link |
| `kits_case_study` | Case studies | `/case-studies/` | switch | switch | none | Kits Core `presets.php`; fields: Case studies (4): problem, approach, outcome, figures |
| `kits_event` | Events | `/events/` | switch | switch | none | Kits Core `presets.php`; fields: Events (4): start, end, place, online address |
| `kits_person` (People) | People | MAPPED to the existing profile pages (owner, 1 Dec): a Resource (`post`) tagged `profile`, live at `/about/{slug}/`, e.g. `/about/dr-vishakha-shukla/` (post 32022 on staging; also 200 on live; the `profile` tag has 1 post on live). No separate `/people/` type. Address is a code rewrite (theme `includes/profile.php`), see 3e. | n/a | n/a | category, post_tag (`profile`) and the Resource taxonomies | fields: Profile details (28 fields, `kits_profile_*`: prefix, name, role, place, organisation, campaign, photo credit, Instagram, LinkedIn, Facebook, YouTube, X); page schema is ProfilePage and Person. The `/about/` address comes from the theme's `includes/profile.php` (traced by CC, 1 Dec); staging shows 20 top-level fields against 28 in the JSON, to reconcile |
| `kits_testimonial` | Testimonials | `/testimonials/` | switch | switch | none | Kits Core `presets.php`; fields: Testimonials (5); shown only after the consent date is filled in |
(For these 7, "switch" means the value follows Settings → Content types; on staging all 7 are On, on live none are registered.)
Not ours: `fcrm-dummy` (FluentCRM), `rm_content_editor` (Rank Math), core `page`, `attachment` and `wp_*` types.

### 2a. The Content types switch (visibility layer), owner's correction 1 Dec
Settings → Content types (`kits-content-types`) is the theme-core tool that decides which content types are visible, and a type that is visible loads the theme's functions, patterns, blocks, templates and theme files that go with it. The owner's intent is that it covers ALL content types (News, Library, Resources, Campaigns, Opportunities, Directory, Press, Social posts and the 7 above), not only the 7. Today the staging page lists only the 7 (option `kits_presets_enabled`, `presets.php`), so covering all types is an extension still to be designed.
Consequence for SCF: SCF registers a type whenever it is active and cannot follow this switch by itself. Whether SCF can honour the switch (a hook that skips a type, or the tool setting the type active or inactive) is untested and must be tested on staging before any type moves. Until then, a switched type stays inactive in SCF and registers from code. All 7 presets are in scope for SCF as custom post types, with the switch kept.
Still to map: what each type loads when visible (functions, patterns, blocks, templates, theme files). Not yet read.

## 3. Field groups (22 on live: "Sync available 22"; 7 more in Kits Core presets; staging shows 24)
- DirectoryWeb → `aw_listing` (8 groups, 75 fields): Contact 5, About and services 9, Address and place 7, Claimed and sources 12, Opening hours 5, Online 15, Photos and support 8, Registrations 14.
- Theme → `aw_campaign` (7 groups, 10 fields): Event 4, Dates and state 1, Document 1, Organisations 1, Outcome 1, Letters and share 1, Social posts 1.
- Theme → `aw_legal` (2 groups, 10 fields): Source 3, Document 7.
- Theme → `aw_news` Source 4; `aw_opportunity` Opportunity details 15; `aw_social` Social post 11.
- Theme → `post` (Resources): Resource details 6; Profile details 28 (only on posts tagged `profile`).
- Kits Core presets (not on live): Cards 3, Case studies 4, Events 4, Infographics 4, People 3, Portfolio 4, Testimonials 5.
These are Local JSON files in `acf-json/` folders (DirectoryWeb, Kits Core, the theme's `assets/site/acf-json`). Fields are also registered with `register_post_meta()`; that duplicate is what the migration removes.

### 3a. What a field group is for (purpose, defined before any decision)
A field group describes the extra data one content type stores: the fields, their types and rules. It does three jobs here: (1) it is the edit screen editors fill in; (2) it is the schema that makes the data available to the REST API, blocks and bindings; (3) it documents what each type holds.
| Group family | Purpose | Written by |
|---|---|---|
| Listing: Contact, About and services, Address, Opening hours, Registrations, Photos and support | public facts about an organisation | people and the claim flow |
| Listing: Claimed and sources | trust: verified, where each detail came from, when checked | mostly code and reviewers |
| Listing: Online (Google rating and reviews, Instagram followers and posts) and Address (lat, lng, place id) | data cached from other sites and map data | import code only |
| Campaigns (7 groups) | event date and place, close date, document, organisations, outcome, share letters, linked social posts | editors |
| Library: Source, Document | where a legal item came from, its file, number, whether in force | editors |
| News: Source | source link, name, date, publisher | editors and import |
| Opportunities | organisation, deadline, apply link, employment type, source | editors |
| Resources: Resource details | last reviewed, source | editors |
| Resources: Profile details (only posts tagged `profile`) | person, role, place, organisation, links | editors |
| Social post | URL, platform, person, handle, text, date | editors and tools |

### 3b. Findings from the purpose pass
- Several fields are labelled "Not used on the site" (Photos and support, Registrations, Library document).
- Five campaign groups have no named fields (Dates and state, Document, Organisations, Outcome, Letters and share). Not verified what they do.
- Many fields are only written by code (ratings, follower counts, verified dates, lat and lng) and editors should not type into them.

### 3c. Decision rule (proposed, not yet agreed)
- Keep and show in the edit screen: fields a person edits and the site displays.
- Keep in the schema but read-only or hidden: fields only code writes.
- Drop: fields labelled "Not used on the site", once their data is checked.
- Investigate before deciding: the five empty campaign groups.

### 3d. The 7 draft field groups (staging only)
Live's Field Groups screen shows All (0) with 22 waiting to sync. Staging shows All (32), Active (25), Drafts (7): `group_aw_legal_document`, `group_aw_profile`, `group_directoryweb_listing_about` (twice), `group_directoryweb_listing_address`, `group_directoryweb_listing_online` (twice). They show their key, not a title, and use `group_directoryweb_listing_*` keys that differ from the repo's `group_aw_listing_*`. Drafts are inactive and register nothing; the JSON groups load as active. Cause not established (likely the Kits test build `d073f5e` saving groups after the 28 Nov copy). Leave them; they should go when staging is brought level with live. If they remain, trash them on staging.

### 2b. If SCF is removed (owner, 1 Dec): fallback rule
- Taxonomies and post types that exist today (`kits_campaign_link`, `aw_campaign`, the other eight taxonomies, all current types): the code `register_*` call stays behind the `! taxonomy_exists()` / `! post_type_exists()` guard, so with SCF off the site registers them from code exactly as now. Nothing to convert.
- Case study and portfolio: disabled on Animal Writes (Content types switch off), so no content exists and nothing to fall back. They are SCF-only and simply do not register. If one is switched on later and SCF is then removed, its entries are converted to default WordPress Pages (title, content, image kept; schema fields dropped) rather than left unreachable. Conversion is a separate step, not built now.
- Test: SCF deactivated on a live-equivalent staging; every current URL returns 200.

### 3e. People (mapped, 1 Dec 2026; facts from CC's read of the code, merged here)
People is not a separate post type. A person's page is a Resource (WordPress `post`) tagged `profile`, shown at `/about/{slug}/`. The address comes from code, not SCF: the theme's `includes/profile.php` has a post-link filter and the rewrite rule `^about/([^/]+)/?$` (query var `kits_about_slug`); a real page under About with the same slug keeps its address. Example: `/about/dr-vishakha-shukla/` (post 32022 on staging; 200 on live; `profile` tag has 1 post).
- Type: `post`, which stays in code. Not `kits_person`, not `/people/`. The `kits_person` preset is a different, unused schema and is not registered unless the owner asks.
- Field group: `group_aw_profile`, "Profile details": Person (prefix, name, role, place, organisation, campaign, photo credit, social links), Approval (`kits_profile_approval`, `kits_profile_approved_on`) and Evidence (a repeater stored as `kits_profile_evidence` = row count, then `kits_profile_evidence_{n}_{claim, source, highlight, label, url, archive_url, date, item}`). Local JSON in the theme's `acf-json/`; shown only on posts tagged `profile`.
- Open: staging shows 20 top-level fields in Profile details against the 28 counted from the JSON file. Not reconciled; part of the field group stage.

## 4. Per-type settings to carry into SCF (its tabs)
- **General:** key, plural and singular names, description, menu icon, attached taxonomies (from section 2), supports (title, editor, excerpt, thumbnail, custom-fields, revisions), hierarchical (all no).
- **Labels:** the full label set from `aw_content_type_labels()` and the Resources override (e.g. "No resources found.").
- **Visibility:** public, show_ui, show_in_menu (aw_social under News; reports hidden), show_in_nav_menus, exclude_from_search, publicly_queryable.
- **URLs:** rewrite slug (`news`, `library`, `campaigns`, `opportunities`, `resources`, `directory/org`), with_front false, has_archive slug, query_var.
- **Permissions:** capability_type and map_meta_cap. Custom caps on claims (`aw_claim_caps()`), volunteers and planweb entries; create_posts disabled on volunteers and reports.
- **REST API:** show_in_rest and rest_base (`planweb-entries`; off for press, social, claims, volunteers, reports).
- **Schema:** I do not know what this tab holds on this SCF version. I will read it on staging first and add it to this plan before anything is built.

## 5. Plan
**Stage 0, staging level with live.** Staging runs a newer Kits test build and omits the theme's site layer because `aw_post_types()` is declared twice (docs/staging.md). Fix or restore that first, so the baseline is a true copy of live. No live change.
**Stage 1, taxonomies (first, as agreed).** On staging, create the 9 taxonomies in SCF's Taxonomies screen with the settings in section 1 and save to Local JSON (`taxonomy_*.json`) in the owning plugin's `acf-json/`: Kits Core 5, DirectoryWeb 1 (`kits_place`), PlanWeb 3. SCF owns the definition (labels, hierarchy, REST, URLs, attached types). Kits Core and the theme keep the term fill tools and the LGD sync. Code registration stays until the check passes, behind a guard so the same taxonomy is never registered twice.
**Stage 2, post types.** Same method, with the switch test first (section 2a). Order: private types (planweb_entry, aw_social, aw_press, claims, volunteers), then aw_campaign, aw_opportunity, aw_legal, aw_news, then aw_listing. the 7 Kits presets join after the switch test passes; `post` (Resources) stays in code: it is WordPress's core type and the relabel is a filter, not a registration.
**Stage 3, field groups.** Sync the 22 groups into SCF on staging, then remove the duplicate `register_post_meta()` calls family by family, checking the `kits/post-field` binding still resolves.
**The check at every step.** A WP-CLI dump of every type and taxonomy (`get_post_type_object`, `get_taxonomy`), the field group list with each group's status, and the REST schema, before and after. The diff must be empty except SCF's own bookkeeping keys. Also: a sample of page URLs (200s), the sitemap counts, rewrite rules flushed once, and no 404 on `/resources/`, `/directory/org/...`, `/news/`.
**Rollback.** Each family switches on its own constant. Setting it off re-enables the code registration. Nothing is deleted from code until live has run a week clean.
**Live.** Only after staging passes, through `wordpress-dev` → Deploy check → `wordpress`, one family per PR. SCF becomes a required plugin, with an admin notice if it is off.

## 6. SCF settings asked about
- **"Save fields through the block editor's REST API":** as I understand it, this saves field values with the post through the block editor's own request instead of the separate classic meta-box request. Test on staging with Resources and Listings, then decide. Types with `show_in_rest` off (press, social, claims, volunteers) use classic screens and would not use it.
- **"Display field values with the [acf] shortcode": keep it OFF.** It is off by default for security: it lets any editor print any field value, including private ones. Our fields are shown through blocks, bindings and code, so nothing needs it.


## 7. Owner decisions, 1 Dec
- No staging rollback: the owner has backups, and nothing goes to prod. Results from this work describe staging (the Kits build) only, not live.
- Case studies: take the schema from test.wugweb.com (`case_study`, group `group_wugweb_case_study`, 9 fields, `/work/{slug}/`, 9 taxonomies). Fields not yet read; need the JSON or permission to import it there.
- Cards: the content for all content cards and blocks. The other presets keep the global standard schema.
- The per-type "what loads when visible" mapping is dropped; keep the standard.

## 8. SCF audit (Owner asked, 1 Dec; checked on staging and the 1 Dec dump)

**Switch.** The Content types page On/Off is SCF's own `active` flag (Activate or Deactivate), flipped through SCF so the database copy and the Local JSON agree; the theme loads patterns, blocks and templates from the same flag. No second switch.

**Options pages (SCF).** One admin screen that holds site-wide values (helpline, donation link, default share image). None exist; one trashed test page ("uy") is to be deleted. Not used: Kits has its own settings and a second store would drift.

**Tools.** Export = backup or handoff only. Generate PHP and Import are not used; Local JSON in git is the source.

**Field groups (24 active on staging).** Renames: Event to Campaign details; the two Source groups to Library source and News source; the two Document groups to Library document and Campaign document; Campaign "Social posts" to Social search terms; Photos and support to Photos and links; one label placement (top). Five Campaign groups hold only a message field: report, then merge into one group with tabs. Press has no field group. Profile holds three ID numbers typed as plain numbers (organisation, campaign, evidence item): make them Post object fields (same stored ID). Four text fields hold numbers (Instagram followers and posts, Google rating and reviews): convert only where every stored value is numeric. New: Campaign field, social About select, Press group. New fields use `kits_`.

**Post types and taxonomies.** `aw_*` types use their key as the REST base; plain bases proposed, not applied. `aw_press` is not in the block editor. Four non-hierarchical taxonomies still use tag wording. Places (820) and Sources (537) edit boxes to be checked. Six presets and `aw_social` are Inactive in SCF on staging. Media type exists with no terms.

**Not tied to SCF: ingestion alert on staging admin** ("No News has been published for 69 hours"; last run 28 Nov) is the GitHub Actions schedule, outside this work; owner to check.

**Done 1 Dec (late):** the trashed options page "uy" (id 29834) was deleted on live with the owner's yes; the live re-tag was applied (24379, 144, 145 to Legal; 168 to Opportunity; Volunteer off 167 and 169; terms 1318 and 1332 removed).
