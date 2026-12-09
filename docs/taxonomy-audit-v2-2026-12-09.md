# Taxonomy audit v2: evidence and decision table (9 Dec 2026)

Re-audit of the v1 proposal (`docs/taxonomy-audit-2026-12-09.md`) with Search Console data, WordPress and Google
guidance, and comparable sites. Read-only. No code, database, site or Search Console changes. Decisions belong
to the owner. Items marked **unverified** could not be confirmed from a primary source.

## 0. Data limits

- **Search Console:** property `sc-domain:animalwrites.in`, 12 months to 6 Dec 2026, through the OpenSEO connector.
  Totals marked "at least" are lower bounds: the connector returned 1,000 rows and reported more.
- **Ahrefs:** not used. The OpenRush search tool returned "insufficient credits" (402); no retry was made.
- **InsightWeb:** not checked as a separate data source; the Search Console connector covers the same property.
- **Comparable sites:** WebFetch returns rendered text, so robots meta, canonical and JSON-LD could **not** be
  verified for any site. "Schema" findings below are therefore unverified. PETA India returned 403; the
  animalequality.org.in domain does not resolve.

## 1. Search Console: which archives earn traffic

| URL pattern (old or current) | 12-month result | What it means |
|---|---|---|
| `/tag/` (56 URLs in the report) | **63 clicks** in total. Top: mobile-veterinary-unit 14, abc-centre 13, veterinary-dispensary 8, gaushala 5, rescue-group 5 | Non-type tags earn; the rest is near zero |
| Content-type tags (job, circular, template, fellowship, internship, volunteer) | **10 clicks** in total (job 4, circular 2, one each for the others) | Small. Merge candidates |
| Content-type tags with impressions but no clicks | rule 141 impressions, notification 32, job 68 (4 clicks), template 68 (1 click) | Demand exists, but the tag archive does not capture it |
| `/tag/` pagination and sort URLs (`/page/515/`, `/page/517/`, `?sort=az`, `?sort=za`) | a few impressions each; position 51.9 on one page | Crawl noise. Google's faceted-navigation guidance applies |
| `/category/` (19 URLs) | **7 clicks** in total. Wildlife 0 clicks / 34 impressions (position 2.5); pets-breeding 0 / 141 | Category archives earn little. Keep the topics that rank |
| `/library/` (aw_legal; the slug is `library`) | top five URLs: **706 + 64 + 42 + 26 + 15 = 853 clicks** (the draft laboratory-animals rules alone: 706 clicks, 8,257 impressions) | **Strongest content type** |
| `/campaigns/` (6 campaign pages) | at least **3,020 clicks** | Strongest per-URL pattern |
| `/directory/{state}/{district}/` (place pages) | at least **5,415 clicks** (top 1,000 URLs). Top: /bihar/patna/ 94, /uttar-pradesh/meerut/ 75 | Place pages are the largest demand driver, built from LGD place codes |
| `/directory/org/` (listings; rewrite slug `directory/org`) | at least **2,393 clicks** (top 1,000 URLs). Top: wings-for-paws 33 | Listing pages earn; the type name does not appear in the URL |
| `/location/` (old aw_city term URLs, 50 URLs) | **about 106 clicks** in total; rows complete | Old term URLs still get clicks. **Verify they 301 live (section 4, #1)** |
| `/news/` | started Oct 2026; no archive pattern beyond article URLs | New content |
| `/legal/`, `/press-release` | **0 rows** | No URLs under those paths. Legal lives at `/library/`; the press slug was not found in the code |

Timing: directory and news URLs first earn in **October 2026**. On 6 Dec 2026, directory pages took 222 of the
site's 290 daily clicks; on 25 Nov, 249 of 315. Most recent demand comes from place pages, not from taxonomy archives.

## 2. Guidance

**WordPress (fetched unless marked):**
- Taxonomies group and classify content; they are hierarchical or flat and hold terms. Plugin Handbook,
  <https://developer.wordpress.org/plugins/taxonomies/> (fetched, updated 14 Dec 2023). It does not give a
  taxonomy-versus-post-type rule.
- Custom post types are for "specific content types" such as products. Registering Custom Post Types,
  <https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/> (fetched, updated 17 Nov 2022).
- Block theme template selection is by post type and post slug (`single-{post_type}-{post_name}`,
  `single-{post_type}`, `single`). Taxonomy terms apply only to term archives (`taxonomy-{taxonomy}-{term}`).
  Template Hierarchy, <https://developer.wordpress.org/themes/templates/template-hierarchy/> (fetched, updated 24 Jul 2024).
  **Confirms the constraint in v1 section 7.**
- VIP: the default `postmeta` index is on `meta_key`, not `meta_value`. Avoid querying `meta_value` alone. If a
  value is really a category, use a taxonomy with one term per value. Querying on meta_value,
  <https://docs.wpvip.com/databases/optimize-queries/querying-on-meta_value/> (fetched, updated 29 Dec 2025).
  **Supports meta for per-item attributes and taxonomy for queried groupings.**
- `WP_Meta_Query` reference fetched, but its text gave no performance notes; the page's date looked odd.
- **Unverified:** an official core or VIP page comparing taxonomy, meta and post types was not found. Claims that
  `tax_query` is faster than `meta_query` come from Trac and blogs, not primary sources.

**Google (fetched unless marked):**
- Merging or moving pages: use a server-side 301 or 308. Keep redirects at least a year, avoid chains (about three
  hops at most), and avoid redirecting many old URLs to one unrelated page (it can become a soft 404). Retired
  pages with no destination should return 404 or 410. Site move with URL changes,
  <https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes>.
- Canonical signals: redirects are strongest, then `rel=canonical`, then sitemaps. Google says noindex is not a
  canonical signal. Consolidate duplicate URLs,
  <https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls>.
- Faceted and filtered URLs: block crawling with robots.txt where indexing is not needed; use `&` separators; return
  404 for empty or nonsensical combinations. Managing crawling of faceted navigation URLs,
  <https://developers.google.com/crawling/docs/faceted-navigation>. Sort parameters are not covered explicitly.
- Structured data: JobPosting markup belongs only on pages with one job posting,
  <https://developers.google.com/search/docs/appearance/structured-data/job-posting>. Dataset markup applies to
  landing pages, <https://developers.google.com/search/docs/appearance/structured-data/dataset>. **No Google
  markup type exists for a legal or government document; do not assume one.**
- **Unverified:** Google's own guidance on tag and category archives. Search snippets say Google treats some tag
  pages like categories and does not recommend blanket blocking. No primary Google page was found. Do not use
  practitioner thresholds (such as "noindex categories under five posts") as official rules.

## 3. Comparable sites (WebFetch text only; schema **unverified**)

| Site | Topics | Places | Content types | Sitemaps and notes |
|---|---|---|---|---|
| FIAPO, <https://fiapo.org> | Flat slugs: /welfare, /rights, /vegan-advocacy | None | Pages, events | One sitemap, 25 URLs; `/category/` URLs with no lastmod; one template-looking entry |
| Humane World for Animals India (old HSI India; redirect target <https://www.humaneworld.org/india>) | /en/issue/{slug} | Not in the path | /news/, press releases, PDF reports | Sections stay separate |
| LiveLaw, <https://www.livelaw.in> | Section paths (top-stories, supreme-court, high-court, constitutional-law, and about 20 more) | /high-court/{court}/ | Sections act as types (sc-judgments, articles, job-updates) | robots.txt names three sitemaps and disallows /search/, /*?s=, /*?page=, /*?sort=, /*?filter=. sitemap_index.xml returns 404 |
| Indian Kanoon, <https://indiankanoon.org> | Browse pages | Not visible | Judgments at /doc/{id}/, laws at /browselaws/ | sitemap.xml 404; robots.txt truncated |
| Animal Equality (global), <https://www.animalequality.org> | /issues/{meat,fish,eggs,dairy}/ | None seen | Dated news /news/YYYY/MM/DD/{slug}/, /blog/, /campaign/{slug} | "Resources" menu item is a # placeholder |

**Patterns worth copying:** dated news URLs with clear sections (Animal Equality); a place as a real path segment
(LiveLaw's /high-court/{court}/); separate news and general sitemaps (LiveLaw); robots.txt rules that keep search
and parameter URLs out of the crawl (LiveLaw); a few flat pillar pages for core issues (FIAPO).

**Patterns to avoid:** category archives in the sitemap with no lastmod (FIAPO); placeholder sitemap entries
(FIAPO); a navigation item with no page behind it (Animal Equality); sitemap URLs that do not resolve (LiveLaw's
index); about 20 overlapping sections plus a More menu (LiveLaw).

Note: our own place URLs (`/directory/{state}/{district}/`) match the "place as a path segment" pattern, and we
already do it. The comparable sites show no better place model.

## 4. Decisions

Columns: recommendation; evidence; SEO impact; effort; risk; what changes if we are wrong. Owner decides.

| # | Item | Recommendation | Evidence | SEO impact (12 months) | Effort | Risk | If wrong |
|---|---|---|---|---|---|---|---|
| 1 | **Orphan taxonomies** (aw_city, aw_source_type, aw_court, aw_language, aw_service, wpbdp, wpcode) | **Keep the data. No deletion.** Old `/location/` URLs verified 9 Dec (orchestrator): `/location/patna/` → 301 → `/directory/bihar/patna/`; bare `/location/` → 404. They are redirects, not live duplicates | `places.php` says URLs were kept and 301s written. Search Console still shows about 106 clicks on 50 `/location/` URLs; if these were live 301s, Google would normally report the destination | About 106 clicks/yr on old URLs. Deleting without redirects loses them | Low | Low if verified; high if redirects are missing | If `/location/` returns 200, the pages are live duplicates of directory pages, not redirects, and need a decision |
| 2 | **kits_media_type** (prod only) | **Retire** (unregister on prod); keep the 84 attachments | No URLs (rewrite off); no code reader in the repo; duplicates the MIME type | None | Low | Low | Attachment-type labels disappear; terms stay in the DB |
| 3 | **kits_place** → place-code meta | **System layer (Kits Core): DEFERRED with kits-core (owner, 9 Dec). No change.** Registered in the theme's `inc/core/taxonomies.php` (moved in 29 Nov); public=0, rewrite off, no URLs. Same status for `kits_animal` and `kits_content_type` (both public=0, rewrite off) | Taxonomy has no public URLs (rewrite off). Place URLs come from LGD codes (places.php). Place pages earn at least 5,415 clicks/yr | None if the URL source stays the LGD codes | Medium (clear 4,820 staging tags; rebuild district queries) | Medium | District content pages lose their list until the meta query is in place |
| 5 | **Tag merge** (11 content-type tags) | **301 each tag that has clicks to its closest live page** (rule → laws-rules; judgment → courts-judgments; circular and notification → policy-government). Job, internship, fellowship and volunteer → the closest opportunities page, if one exists. Then unregister. Noindex pagination and `?sort=` tag URLs | These tags earned 10 clicks total; rule has 141 impressions and 0 clicks; the category archives earn 7 clicks total. Google: 301 for moves; avoid redirecting to an unrelated page | At most about 10 clicks/yr at risk. Removing pagination and sort noise improves crawl focus | Medium | Low SEO risk if targets match; soft 404 if they do not | If targets are unrelated, Google may treat the redirects as soft 404s and drop the pages |
| 6 | **kits_animal** → `aw_animals` meta | **DEFERRED with kits-core (owner, 9 Dec). No change.** public=0, rewrite off | No reader outside kits-core; the kits-core file says listings are filled from `aw_animals` text. Category Wildlife: 0 clicks, 34 impressions | None (private taxonomy) | Low–medium | Medium | A listing filter by animal would break. Check the listing template first |
| 7 | **Empty content types** (Fellowship, Grant, Opportunity, Guidance; also Event, Order, Internship, Profile, FAQ at 1–2) | **Keep the planned set until the owner confirms.** Delete only the zero-object terms, after an owner yes | No URLs; no traffic | None | Low | Low | Planned filters lose terms; rebuilding is cheap |
| 8 | **Staging test terms** (Form, Page, Survey, Timeline; five extra media groups) | **Remove on staging only**, after the owner says yes. Prod is not affected | Staging-only data. Prod lacks some of these terms and has Notification and Volunteer, which staging lacks | None | Low | Low | Lost staging test data |
| A | **Guide and Research as post types** | **No new post type now.** Keep them as content-type terms. Revisit when `/research/`-style URLs can be measured | No demand data for these kinds as URLs; tags `guide` 0 clicks / 3 impressions and `research` 0 / 14. kits_content_type Research 159 objects, Guide 60 | Changing type creates new URLs for about 220 items and needs 301s (Google site-move guidance) | High | High | If they earn a lot as types, we delay a template that would help |
| B | **Listing type name:** `aw_listing` (prod, repo) vs `directoryweb_listing` (staging) | **Keep `aw_listing`.** Bring staging back to the repo's DirectoryWeb build, or confirm 1.7.0 is the target and update the repo | Prod: DirectoryWeb 1.2.0 with `aw_listing`, matching the repo (314 references). Staging: 1.7.0 with `directoryweb_listing`, a build not in the repo. Listing URLs use the rewrite slug `directory/org`, so the name does not appear in URLs. Listings earn at least 2,393 clicks | None if URLs are kept; a rename touches 7,565 published listings and code | Medium (staging) | High if renamed | Staging keeps testing a build prod does not run, so staging results do not predict prod |
| C | **Legal vs press first** | **Legal first.** Press later, if at all | `/library/` (aw_legal) top five URLs: 853 clicks. `/press-release` paths: 0 rows; press slug not found in code | Legal is where measured demand is | Medium | Low | If press demand is hidden in another path, we have not measured it. Check the press slug before building |

**Notes on the evidence:** the GSC lower bounds (1,000-row cap) affect the directory and listing totals only.
Tag, category and legal figures come from complete results.

## 5. Questions for the owner

1. **Orphans (#1):** may we verify the `/location/` redirects on live before any cleanup? (A read-only check.)
2. **kits_place (#3):** replace with place-code meta now, while prod has no tagged content?
3. **Tags (#5):** approve the 301 targets above, and noindex for pagination and `?sort=` tag URLs?
4. **animal (#6):** keep `aw_animals` as the only source?
5. **Empty and test terms (#7, #8):** approve removing the zero-object terms on prod, and the test terms on staging?
6. **Guide and Research (A):** keep as terms for now?
7. **Listing name (B):** keep `aw_listing`, and align staging to the repo?
8. **Order (C):** legal first, as the data supports?

## 6. Sources

- WordPress: https://developer.wordpress.org/plugins/taxonomies/ ;
  https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/ ;
  https://developer.wordpress.org/reference/classes/wp_meta_query/ ;
  https://developer.wordpress.org/themes/templates/template-hierarchy/ ;
  https://docs.wpvip.com/databases/optimize-queries/querying-on-meta_value/
- Google: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls ;
  https://developers.google.com/crawling/docs/faceted-navigation ;
  https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes ;
  https://developers.google.com/search/docs/appearance/structured-data/job-posting ;
  https://developers.google.com/search/docs/appearance/structured-data/dataset
- Comparable sites: https://fiapo.org ; https://www.humaneworld.org/india ; https://www.livelaw.in ;
  https://indiankanoon.org ; https://www.animalequality.org
- Search Console: connector property `sc-domain:animalwrites.in`, 12 months to 6 Dec 2026 (read through OpenSEO).
- Code: `plugins/directoryweb/includes/places.php`, `plugins/directoryweb/includes/content-places.php`,
  `themes/kits-by-wugweb/assets/site/content/content-types.php`, `plugins/kits-core/includes/content-taxonomies.php`.
