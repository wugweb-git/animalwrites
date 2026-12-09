# Taxonomy audit and simplification proposal (9 Dec 2026)

Read-only audit of every registered taxonomy on staging and prod, plus the leftovers still in the database.
No code, database or site changes were made. Decisions are the owner's; each row lists what would change.

Owner rule applied: **template types and post meta before new taxonomies**. A taxonomy stays only if it is a
real list people browse, filter or sitemap, and it has a reader.

Method: `get_taxonomies()` and per-term counts through `wp eval` over SSH (read-only) on
`staging.animalwrites.in` and `animalwrites.in`; `term_relationships` counts from SQL; registration sites by
grep over `plugins/` and `themes/`; Rank Math sitemap options read from the database.

---

## 1. Inventory (prod; staging differences in section 4)

Registered taxonomies. "Objects" = posts that carry at least one term. Rewrite = public term URLs.

| Taxonomy | Label | Object types | Hier. | Public / rewrite | REST | Terms | Objects | Registered in |
|---|---|---|---|---|---|---|---|---|
| `category` | Categories | post, aw_campaign, aw_listing, aw_legal, aw_news, aw_opportunity | yes | public, `/category/` | yes | 20 | 2,967 | core |
| `post_tag` | Tags | post, aw_campaign, aw_listing, aw_legal, aw_news, aw_opportunity, aw_press | no | public, `/tag/` | yes | 53 | 10,018 | core |
| `kits_content_type` | Content types | page, post, aw_news, aw_legal, aw_opportunity, aw_press | yes | private, no rewrite | yes | 24 | 2,676 | `kits-core/includes/content-taxonomies.php` |
| `kits_source` | Sources | post, aw_news, aw_legal, aw_opportunity, aw_press | no | private | yes | 537 | 2,526 | `kits-core/includes/content-taxonomies.php` |
| `kits_animal` | Animals | post, page, aw_listing, aw_news, aw_legal, aw_opportunity, aw_press, directoryweb_listing | no | private | yes | 14 | 1,884 | `kits-core/includes/content-taxonomies.php` |
| `kits_place` | Places | post, page, aw_news, aw_legal, aw_opportunity, aw_press | yes | private | yes | 820 | 0 | `directoryweb/includes/content-places.php` |
| `kits_campaign_link` | Linked campaigns | post, aw_news, aw_legal, aw_press, aw_opportunity, aw_campaign, aw_social | no | private | yes | 6 | 438 | `kits-core/includes/campaign-links.php` |
| `kits_media_group` | Media usage | attachment | no | private | yes | 13 | 7,922 | `kits-core/includes/media-groups.php` |
| `kits_media_type` | Media type | attachment | no | private | no | 2 | 84 | **prod only**; no registration in the repo (see problem 6) |
| `planweb_type` | Types | planweb_entry | no | private | yes | 5 | 115 | `planweb/includes/store.php` |
| `planweb_channel` | Channels | planweb_entry | no | private, no UI | yes | 11 | 81 | `planweb/includes/store.php` |
| `planweb_owner` | Owners | planweb_entry | no | private, no UI | yes | 5 | 87 | `planweb/includes/store.php` |
| `wp_pattern_category` | Pattern categories | wp_block | no | private | yes | 3 | 14 | core |
| `wp_theme`, `wp_template_part_area` | (core FSE) | template, parts | no | private | no | 4 / 1 | 5 / 1 | core |
| `nav_menu`, `link_category`, `post_format` | (core) | — | — | — | — | 0 each | 0 | core, unused |
| `web_story_media_source` | (Web Stories) | attachment | — | — | — | 8 | 0 | web-stories plugin |

**Registered on staging only:** `advanced_ads_groups` (advanced-ads, 0 terms).

**In the database but not registered (orphans):** `aw_city` (820 terms, 4,820 objects), `aw_source_type` (12
terms, 19 objects), `aw_court` (3 terms, 6 objects), `aw_language` (2 terms, 8 objects), `aw_service` (1 term,
0 objects), `wpbdp_category` (1 term, 0 objects; Business Directory plugin not active), `wpcode_tags`,
`wpcode_type`, `wpcode_location` (4 + 2 + 2 terms, 2 objects; WPCode not active).

---

## 2. Usage: where each taxonomy is read

| Taxonomy | Read by | Notes |
|---|---|---|
| `category` | `patterns/*` (card, lead-list), `blocks/hero`, `inc/blocks.php`, query blocks, term pages, Rank Math sitemap | Public archives, indexed (`tax_category_sitemap` = on) |
| `post_tag` | `templates/single.html`, `assets/site/patterns/campaign.php`, `learn.php`, `library-documents.php`, `aw-analytics.js`, 2 query blocks (`taxQuery` by ID), Rank Math sitemap | Public archives, indexed (`tax_post_tag_sitemap` = on) |
| `kits_content_type` | Registration only (kits-core). No template, pattern, shortcode or query reads it. | 2,676 objects are written but never shown |
| `kits_source` | `sourceweb` (ingest, attribution, sourcing-policy, source-sites), `assets/site/config.php` | Real reader; the normalised publisher list |
| `kits_animal` | Registration only (kits-core). No reader outside its own file. | Kits-core says listings are filled from `aw_animals` text, so this is a copy of a meta field |
| `kits_place` | `directoryweb/content-places.php` only (Tools page, counts) | No public URLs. Directory pages use place **codes** from the LGD file (`places.php`), not this taxonomy |
| `kits_campaign_link` | `social-posts.php`, `edit-screen-map.json`, kits-core `campaign-links.php`, `taxonomy-rename.php` | Each term is one campaign's name |
| `kits_media_group` | `rankweb/media-columns.php`, `edit-screen-map.json`, kits-core | Real reader (media columns) |
| `kits_media_type` | Nothing in the repo | Prod only |
| `planweb_*` | planweb REST, admin, dashboard, import, store | Internal plugin data, not on the front end |
| `aw_city` (orphan) | Nothing; `directoryweb/places.php` says the list was copied into codes and the URLs kept, with 301s from the old term URLs | Backup file named in `places.php` (`uploads/aw-private/locations-backup-2026-10-08.json`) |
| `aw_source_type`, `aw_court` (orphans) | Nothing; comments in `sourceweb/issuers.php` and `content/model.php` say they were copied into meta and merged | — |

SEO and URL cost:
- `category` and `post_tag` have public archives, and Rank Math indexes both. Any tag removal needs a 301.
- All `kits_*` and `planweb_*` taxonomies have no rewrite, so they create no public term URLs. Changing them has no URL cost.
- `aw_city` term URLs were kept by `places.php`, which has 301s from the old term paths. Check that those redirects exist on staging before anything else changes.

Not verified in this pass: REST consumers outside the repo, navigation-menu blocks, shortcodes that take a taxonomy
attribute, and the `term-page.php` taxonomy whitelist (its code takes the taxonomy from the request).

---

## 3. Problems

1. **Two place systems.** Directory listings store place codes as post meta (`aw_state_code`, `aw_district_code`,
   read from the LGD file). Content stores places as `kits_place` terms built from the same file. The same meaning
   lives in two systems, and they differ in each place. On prod, `kits_place` has 820 terms and **0** tagged objects.
   On staging, the same 820 terms have 4,820 tagged objects. The orphan `aw_city` has 820 terms and 4,820 objects,
   which is the same count. **This is the largest overlap and the cheapest moment to fix it, because prod has no
   content tagged yet.**
2. **Tags that are content types.** About 11 tags carry the names of `kits_content_type` terms: Research (160),
   Guide (61), Official Release (47), Circular (23), Rule (17), Job (12), Judgment (8), Template (6), Act (6),
   Advisory (4), Notification (4). The kits-core comment says these were "loose tags in the same list as the
   Directory types" and were moved. The tags still exist and are still indexed.
3. **`kits_content_type` and `kits_animal` are write-only.** Both have objects (2,676 and 1,884) and no code reads
   them. Their values are a copy of the `aw_animals` text and of the news/legal kinds.
4. **Animals overlap categories.** `category` and `kits_animal` both have "Wildlife" and "Birds" (category 968 / 131;
   animals 156 / 149). `category` also has "Courts and Judgments" and "Laws and Rules", which overlap the content
   types Judgment and Rule. Topic (category), kind (content type) and animal are three different questions. Only
   the name overlap is the problem.
5. **Campaign as a taxonomy.** `kits_campaign_link` has 6 terms, each one a campaign name (for example "Rabies
   Awareness India", 140 objects). Each term is a campaign post (`aw_campaign`) in another form. The owner rule
   favours a single post-ID meta field.
6. **Media type duplicates core.** `kits_media_type` (Image 83, Icon 1) repeats the attachment MIME type, and
   "Icon" repeats `kits_media_group` (Logo, Favicon, Source icon). It exists only on prod, with no registration in
   the repo.
7. **Orphans still in the database.** `aw_city`, `aw_source_type`, `aw_court`, `aw_language`, `aw_service`,
   `wpbdp_category`, and the `wpcode_*` set. All are unregistered. `aw_city` is the largest. The data is backed up
   for `aw_city` only. The others need a check before any cleanup.
8. **Near-empty terms.** `kits_content_type` has Fellowship 0, Grant 0, Opportunity 0, Guidance 0, Event 2, Order 1,
   Internship 1, Profile 1, FAQ 1. `kits_media_group` has Document 0 and Email banner 2. Five `post_tag` terms have
   0 objects.
9. **Drift between staging and prod.** See section 4.

---

## 4. Staging vs prod drift

| Item | Prod | Staging | Why it matters |
|---|---|---|---|
| `kits_place` objects | 0 | 4,820 | Staging tagged content; prod has not. Decide before any prod tagging. |
| `kits_media_type` | registered, 84 objects | not registered | Prod-only leftover (problem 6). |
| `kits-core` plugin | active | not active (mu-plugin `animalwrites-kits-core` on staging) | Same taxonomies, two registration sources. Must match before deploy. |
| `kits_content_type` terms | Notification, Volunteer | Form, Page, Survey, Timeline | Staging has test-looking terms. Prod lacks Notification and Volunteer. |
| `kits_media_group` terms | Document | Opportunity image, Page image, Profile photo, Resource image, Share image | Each side has terms the other lacks. |
| `wp_pattern_category` | campaign, System, test | System, test | `campaign` exists on prod only. |
| `advanced_ads_groups` | not registered | registered (0 terms) | Staging-only plugin. |
| `category` objects | 2,967 | 2,644 | Content drift, not a taxonomy change. |

---

## 5. Proposal

Keys: **Keep** = no change. **Keep, trim** = remove unused terms or merge duplicates. **Replace** = meta or template
type instead of a taxonomy. **Retire** = unregister and keep the data. Nothing here deletes terms, posts or links.

| Taxonomy | Decision | Why | Migration steps | Risk | Depends on |
|---|---|---|---|---|---|
| `category` | **Keep** | Topic archives, indexed, used by patterns | none | low | — |
| `post_tag` | **Keep, trim** | Indexed tags; 11 duplicate content types; 5 empty | 1) Move each duplicate tag's objects to `kits_content_type` term. 2) 301 each `/tag/{slug}/` to the matching category or search page (the content-type taxonomy has no public archive). 3) Delete tag only after owner yes and after no 404s. | **medium-high** (indexed URLs, 301s needed) | Rank Math redirects |
| `kits_content_type` | **Keep, trim** | Owner's kind taxonomy (28 Nov). Empty terms should go or merge | Merge Judgment→Judgment, Rule→Rule etc. when tags are moved. Keep Fellowship, Grant, Opportunity, Guidance until owner confirms the planned set. Reconcile the staging/prod term lists. | low-medium | tags move (above) |
| `kits_source` | **Keep** | Real reader (sourceweb). Normalised publisher list | none | low | sourceweb |
| `kits_animal` | **Replace** (meta first) or **Retire** | Copy of `aw_animals` text. No reader. 1,884 objects | Owner choice. (a) Keep `aw_animals` as the source and unregister `kits_animal`, data stays. (b) Keep it as a derived index only if a page needs it. Resolve the Wildlife/Birds overlap with category first. | medium (a listing filter might use it) | listing-template, sourceweb |
| `kits_place` | **Replace** with meta | Second place system. Directory already uses place codes in meta. Prod has no objects yet | Store `aw_state_code` and `aw_district_code` on content items (same as listings). Build district pages from the meta query. Remove 4,820 staging tags (owner yes). Unregister taxonomy after. | **medium**; cheapest now | content-places.php, places.php, district pages |
| `kits_campaign_link` | **Replace** with post-ID meta | Each term is a campaign post. 438 objects | One meta field `aw_campaign_id` on each item. Map the 6 names to campaign post IDs. Update social-posts.php. Keep the term until done. | medium | social-posts.php, campaign templates (`campaign-blocks` branch: coordinate first) |
| `kits_media_group` | **Keep, trim** | Real reader (rankweb media columns); 7,922 attachments | Merge "Document" (0) and "Email banner" (2) when owner agrees. Reconcile staging's extra terms. | low | rankweb |
| `kits_media_type` | **Retire** (prod) | Duplicates attachment MIME type. 84 objects, no code reader | Unregister on prod once kits-core registration is confirmed as not needed. Terms stay in the DB. | low | kits-core version check |
| `aw_city` (orphan) | **Keep data**, check redirects | Unregistered. Replaced by place codes. Backup exists | Verify the 301s for old `aw_city` term URLs on staging and prod. Then decide on a DB cleanup (owner). | medium (old URLs) | places.php, redirects |
| `aw_source_type`, `aw_court`, `aw_language`, `aw_service` (orphans) | **Keep data** | Unregistered; copied into meta and merged | Check that no code still expects the term; the comments say none does. Owner decides on cleanup. | low | issuers.php, model.php |
| `wpbdp_category`, `wpcode_*` (orphans) | **Retire** (data) | Plugins not active. WPCode has 2 objects (snippets) | Check the 2 WPCode objects before anything. Owner decides on cleanup. | low | — |
| `planweb_type`, `planweb_channel`, `planweb_owner` | **Keep** | Internal to planweb, no front end | Later candidate: meta on `planweb_entry`. Low priority. | low | planweb |
| `wp_pattern_category`, `wp_theme`, `wp_template_part_area`, `nav_menu`, `link_category`, `post_format`, `web_story_media_source` | **Keep** | Core or plugin-owned | none | — | — |

Template types instead of taxonomies: there are **no** new taxonomies proposed. The "campaign" and "place"
candidates are meta fields, not taxonomies, and campaign pages keep their template-type approach.

---

## 6. Summary for the owner

**Top simplifications (in order of value, lowest risk first)**
1. Retire the orphan and plugin leftovers from the database (wpbdp, wpcode, aw_source_type, aw_court, aw_language,
   aw_service, aw_city) once the backups and redirects are checked. Data is kept; the registrations are already gone.
2. Retire `kits_media_type` on prod (duplicate of MIME type, 84 objects, no reader).
3. Replace `kits_place` with the place-code meta on content, now, while prod has no tagged content. This removes the
   second place system.
4. Replace `kits_campaign_link` with a single `aw_campaign_id` meta field.
5. Merge the 11 content-type tags into `kits_content_type`, with 301s for the indexed tag URLs.

**Risky**
- Tag removal (indexed URLs, needs 301s; no content-type archive exists to redirect to).
- `kits_place` migration on staging (4,820 tagged objects must be cleared or re-tagged).
- `kits_animal` replacement (a listing filter could depend on it; not verified).
- `aw_city` cleanup (old URLs; backup is for terms, not for redirects).

**Questions for the owner**
1. `kits_place`: replace with place-code meta on content (recommended), or keep the taxonomy?
2. `kits_animal`: keep `aw_animals` as the only source and unregister the taxonomy, or keep a derived index?
3. Tags: merge the 11 type-named tags into `kits_content_type` with 301s, yes or no?
4. Empty content types (Fellowship, Grant, Opportunity, Guidance): keep for the planned set, or trim now?
5. Staging test terms (`kits_content_type`: Form, Page, Survey, Timeline; `kits_media_group`: five extra names):
   remove on staging before the next deploy?
6. Campaign link: switch `kits_campaign_link` to a post-ID meta field? (Coordinate with the campaign-blocks session.)
7. Approve the orphan cleanup (section 5) after the backup and redirect checks.

No deletions proposed without a merge and a redirect. Nothing in `docs/pending.md` was changed.

---

## 7. Templates per post type, after simplification (proposal only, nothing built)

Owner rule: more templates come only after the taxonomies above are re-audited and simplified. This section
says what each post type has now, what it should have once the simplified taxonomies are in place, and the build
order. No template is built here.

**A constraint to design around.** WordPress block templates are chosen by post type (`single-{post_type}`) or by
one post's slug (`single-{post_type}-{slug}`). They are never chosen by a taxonomy term. So a distinction that is
held in a term (kits_content_type, the tags) can become a template only when it is also a post type. Otherwise it
stays a meta field or a pattern inside the one template.

Post counts on prod (publish unless stated): aw_listing 7,565 (+147 pending, 1,669 draft); aw_news 2,382 (+17 pending,
46 private, 34 draft); post 222; aw_legal 187; planweb_entry 115 (internal); aw_press 69; page 25; aw_social 32;
aw_opportunity 16; aw_campaign 6; aw_message 20 (private, internal).

| Post type | Templates today | Should have (after simplification) | Where a template replaces a taxonomy distinction | Build order |
|---|---|---|---|---|
| `aw_listing` (prod) / `directoryweb_listing` (staging) | `single-aw_listing` (prod). Staging has `single-directoryweb_listing`. | One listing single template, on whichever name survives. Place codes and animals stay as meta. | Replaces the `kits_animal` taxonomy (meta is the source). | **Step 0**: reconcile the name first (prod and staging differ). |
| `aw_news` | None. Falls back to `single.html`. Styled through `.single-aw_news` in `site.css`. | `single-aw_news`: date, source (`kits_source`), related items, share. | News is the post type itself, so no term needed. `kits_content_type` "News" (2,090 objects) is redundant with the type. | **1st** (largest volume, already styled). |
| `aw_press` | None (`single.html`). | `single-aw_press`: press-release layout. | Press as a post type replaces the `kits_content_type` "Press" term (69 objects). | **3rd** |
| `aw_legal` | None (`single.html`). | `single-aw_legal`: citation, date, issuing authority, document link. | Replaces the legal kinds in `kits_content_type` (Act, Rule, Judgment, Circular, Order, Notification, Official release). Kinds become a meta field shown in the layout. | **2nd** (187 publish, clearly structured). |
| `aw_opportunity` | None (`single.html`). | `single-aw_opportunity`: deadline, apply link, eligibility. | Replaces the opportunity kinds in `kits_content_type` (Job, Internship, Fellowship, Grant, Volunteer, Opportunity). Deadline and apply link are meta. | **4th** (16 publish; build after the kinds are settled). |
| `post` (blog) | `single.html`, plus the archive, category, tag and search templates. | `single` (unchanged). Guide and Research stay a term or a pattern, not a template, unless the owner makes them a post type. | Only if the owner makes "Guide" and "Research" post types; otherwise no template. | none new |
| `page` | `page`, `page-wide`, `page-hub`, `page-volunteer`, `blank` and `no-title` (staging only). Drift: prod lacks `blank` and `no-title`. | Three: `page`, `page-wide`, `page-hub`. `page-volunteer` goes if the volunteer page can be a block pattern inside `page-wide`. `blank` and `no-title` are options, not templates. | None. | Cleanup, after the templates above. |
| `aw_campaign` | `campaign-page` (Type 1, theme); `campaign-type-2` (plugin; staging only, not yet deployed). | Same two, no more. Each campaign's colour is set at creation, per the owner's rule. | `kits_campaign_link` (6 terms) is replaced by a post-ID meta field on items, not by a template. | Done (Type 1 and 2). Deploy Type 2 with the site layer. |
| `aw_social` | None. | None; internal to the social posting flow. | none | none |
| `aw_volunteer`, `aw_claim`, `aw_report`, `aw_message`, `user_request`, `planweb_entry` | None; internal. | None. Keep them out of public templates. | none | none |
| `attachment` | None. | None. | `kits_media_type` (retire) and `kits_media_group` stay as meta or taxonomy. No template. | none |
| `wp_block` (patterns), `wp_navigation`, `wp_template_part` | Core. | Unchanged. | none | none |

**Build order (summary)**
0. Reconcile the listing post type name (prod `aw_listing`, staging `directoryweb_listing`).
1. Finish the taxonomy simplification that the templates depend on: `kits_place` to meta, `kits_campaign_link` to
   meta, the tag merge. Templates should not be built on taxonomies that are about to change.
2. `single-aw_news`.
3. `single-aw_legal`.
4. `single-aw_press`.
5. `single-aw_opportunity`.
6. Page cleanup (`page-volunteer`, `blank`, `no-title`).
7. Deploy `campaign-type-2` with the site layer (already built; no new campaign templates).

**Questions for the owner**
- Should Guide and Research become post types? That is the only way they can get their own template. The default is no.
- Is the listing name `aw_listing` (prod) or `directoryweb_listing` (staging)? Step 0 depends on it.
- Build order: legal before press, or the reverse?
