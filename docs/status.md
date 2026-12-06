# Animal Writes: status

**Current status as of 24 Nov 2026.** *(6 Dec 2026 note: this file is a kept snapshot; live status is in `pending.md`, the per-plugin `PENDING.md` files and Notion "8. Status & Pending". Cowork News/keyword-brain session closed 6 Dec — shipped `9cfc8185`, SourceWeb push min set to 60 on 4 Dec; residual = auto-approve-by-score 80 must drop below the push min.)* Authoritative open and finished work is tracked in [pending.md](pending.md), [animalwrites-operations-and-content-pending.md](animalwrites-operations-and-content-pending.md), and animalwrites-monorepo-migration-inventory.md (file deleted 4 Dec 2026, recoverable from git).

### Current System & Stack (24 Nov 2026)
- **Live Production:** `https://animalwrites.in` (release tag `release-20261124-1418-f503e578`, commit `8ece22e2` / `3459a705`).
- **Stack:** WordPress 7.1.5 + PHP 8.3 / MySQL on Hostinger.
- **Theme:** `themes/kits-by-wugweb` (universal FSE theme) with Animal Writes site layer overrides (`assets/site/`) and brand style variation (`styles/animal-writes.json`).
- **Plugins:** Universal Kits Suite companion plugins:
  - `kits-core`: Core primitives, brand tokens, onboarding wizard, scripts manager, ops & cache purge.
  - `directoryweb`: Faceted directory engine, search, filters, and 7,738 listing records.
  - `rankweb`: SEO titles, breadcrumbs, JSON-LD schema, dynamic sitemaps, focus keywords.
  - `mailweb`: Transactional mail router, Hostinger Mail API SDK, SMTP/IMAP/POP3, DKIM/SPF telemetry.
  - `sourceweb`: Ingestion engine, RSS syndication, external content scrapers.
  - `insightweb`: Analytics dashboard, telemetry, search insights.
  - `planweb`: Content and editorial calendar.
  - Companion plugins: Fluent Forms + FluentCRM (volunteer contacts & newsletter), LiteSpeed Cache, Site Kit.
  - **Retired:** `animal-writes-core` was permanently deleted on 19 Nov 2026; zero custom tenant plugins remain.
- **UI & Design System Contract (Live):**
  - **Card Spacing:** Zero container padding (`padding: 0 !important; margin: 0 !important;`); independent content padding: desktop `12px 16px !important;`, mobile `8px 10px !important;`; images/logos flush against left, top, bottom edges.
  - **Single-Row Meta:** `.kit-card-metarow`, `.kit-card-meta`, `.kit-card-chips`, `.kit-meta-row`, `.aw-more-meta` strictly enforced to never wrap into two rows.
  - **Section Spacing Normalization:** Adjacent identical-background `.is-style-kits-section` blocks collapse top padding (`padding-top: 0 !important;`), eliminating 192px desktop / 96px mobile dead space. Symmetric vertical padding on cover story bands (`.aw-ed-story`).
  - **Cross-Navigation:** Responsive stacked cards (`kit-card--stacked-md`) on single pages and stacked profile cards (`.aw-more-card--org`) for directory related NGOs.
- **Content & Guides (Live):**
  - 12 core evergreen rescue and statutory guides confirmed live on `https://animalwrites.in` (all return HTTP 200 OK): 1962 Veterinary Helpline, Who to Call Emergency Hub, Cruelty Law (PCA §11 & BNS §325), How to Report Cruelty, Community Dog Feeding & ABC Rule 20, Injured Animal Protocols, Avian Helplines by City, ABC Rules Explained, AWBI Guide, Dog Bite Rabies PEP Vaccine, NGO Darpan Registration, and World Animal Day.
- **Directory Operations:**
  - 7,738 total entries (6,872 published, 866 pending/draft, 3,677 verified).
  - Listing 18308 merged into Post 43 (Nawabi Tails Darpan ID `UP/2026/1159491` added, 301 redirect live).
  - Duplicate queue: 33 duplicate website pairs and 61 duplicate email groups logged for future merge.
  - **Claim Listing Flow (B5 & B6):** Placed on **HOLD** pending upstream Kits platform maturation (owner decision, 24 Nov 2026).
- **Platform vs Tenant Repository Partitioning:**
  - **Kits Monorepo (`wugweb-git/kits@kits-suite`):** Master repository for universal theme `kits-by-wugweb` and the 7 companion plugins. Upstream tasks (e.g. form engine polish B1–B3, day/night anti-FOUC, `kits/collection-filter` block) are forwarded and tracked there.
  - **Animal Writes (`wugweb-git/animalwrites@wordpress-dev`):** Tenant repository owning site operations, advocacy campaigns (`/lab/`, `/sc/`, `/diwali/`, `/community-dogs/`), content, and directory data.
- **Deploys:** Strict gating via GitHub Actions Deploy check runner on `origin/wordpress-dev`. Hostinger deploys via `tools/kits-ship.sh` with automated LiteSpeed cache purge. Single deploy session at a time.

## 1. Decisions taken

| Area | Decision |
|---|---|
| Brand | The orange is replaced. The design system and CSS are done (see section 8). |
| Indexing | Open to all crawlers. |
| AWBI directory data | Published as unverified listings with the source shown. |
| 2.5 lakh letters claim | Left as is. |
| Government and court documents | Hosted on the site, with the original source linked on every document. Reasons: links break, our pages rank in search, and Copyright Act s.52(1)(q) allows reproducing Acts and judgments. |
| Theme | Master/child. Generic parts live in Kits (master) and Kits Core; the child holds the brand and Animal Writes templates; features live in plugins. |
| News attribution | Google News pattern: favicon + source on cards (plain text); the source is linked on the detail page. |
| Ingestion | Metadata + our 2–3 line summary only, never full articles. Government PDFs are the exception and are hosted. Items are reviewed by a person before publishing. |
| Databases | One MySQL database. Volunteers live in FluentCRM (contacts tagged Volunteer) since 24 Oct 2026; the old `aw_volunteers` table is a read-only backup. |
| Email list | Our own database (self-hosted), not Brevo. Sent through the site's own mailbox (`noreply@animalwrites.in`, WP Admin → Settings → Mail). |
| CAPTCHA | ALTCHA: self-hosted proof-of-work, no keys, on every form. |
| Featured listings | Dropped (owner, 24 Oct 2026): no featured ordering, badge or claim option. |
| Listing verification | The claim form plus the admin's Approve. |
| Previous-site receipts | Personal data and photos dropped; the total count (16,754) is kept. |
| Retention | **Archive, never delete** (section 5). |
| Tags | Site Kit is the only tag source. |
| FTP password | Closed (7 Oct). |

## 2. Pillars: plan (PDF) vs now

| Pillar | Live | Gaps |
|---|---|---|
| News & Updates | 18 | NGO announcements, rescue stories and research highlights have no source yet |
| Legal Watch | 11 | no actual order or judgment documents in the stream (Acts and Rules are in Research) |
| Research Library | 10 (PCA Act 1960; ABC Rules 2023; Pet Shop 2018; Dog Breeding 2017; Performing Animals 2001; Slaughter House 2001; Transport on Foot 2001; Transport of Animals 1978; SC judgment of 22 Aug 2025; WHO rabies fact sheet) | policy papers, reports, RTIs |
| Knowledge Centre | 9 guides (injured animal, reporting cruelty, ABC explained, community dogs, the laws in plain words, adoption, feeding, living alongside animals, FAQs) | more topics as needed |
| Campaign Hub | 1 (1.0 case study + campaign kit) | awareness, adoption, sterilisation drives, fundraisers |
| Opportunities | 18 (4 by hand; WWF-India and Wildlife SOS sourced automatically, AWBI notices watched) | grants and CSR calls (NGOBox, DevNetJobs after terms check) |
| Resources | 8 (1.0 letter templates; police complaint and RTI templates) | adoption agreements, toolkits, printables |
| Directory | 4,819 | see section 3 |

**Added beyond the PDF:**
- helplines (112, 1962, AWBI, state boards);
- an honest visitor counter;
- an accessibility pass;
- legal pages;
- the claim/update and "Report an error" forms.

**Monetisation:**
- **Built:** ad slots with AdSense units (section 6), and Featured logic (none sold).
- **Not built:** sponsored articles or campaigns, CSR packages, paid listings, affiliates.

## 3. Directory

| # | Planned | Now |
|---|---|---|
| 1 | Coverage: NGOs, shelters, rescue, vets, ambulances, wildlife, feeders | **4,819 listings**: AWBI organisations 3,630 (Gaushala 1,692); ABC centres 64; 1962 Mobile Veterinary Units 28; **government district veterinary offices 191** (UP 75, Maharashtra 34, Telangana 33, Karnataka 30, West Bengal 19); **Kerala government veterinary hospitals 191 and dispensaries 737**; 13 1.0 supporter NGOs. Shelters, rescue groups, wildlife rescue: 0 |
| 2 | Find by city, state, category, services | ✅ state/district pages, filters, search, homepage state finder. ❌ services field empty |
| 3 | City × type SEO pages | ✅ every place × type page with listings is in the sitemap (grows with each import) |
| 4 | Contact details | ⚠️ **324 with a phone** (official numbers only: 1962 units, district offices, Malappuram institutions), **1,092 with an official email**. The AWBI and ABC lists contain no contacts. Officers' names and personal mobiles are never stored |
| 5 | Verification status + date | ✅ built; every listing shows "Not yet confirmed" plus its source and list date. 0 verified |
| 6 | Claim/update workflow | ✅ on every listing, admin-approved. 0 claims |
| 7 | Contact verification process | ✅ claim form + admin Approve (owner's decision) |
| 8 | Periodic re-verification | ✅ daily job flags listings verified more than 180 days ago |
| 9 | Report an error | ✅ on every listing. 0 reports |
| 10 | Featured profiles | ✅ free for now: "Also feature this listing" box on the claim form, 90 days on approval. 0 featured |
| 11 | Structured data | ✅ NGO or VeterinaryCare on listings, ItemList on directory pages |
| 12 | Logos and photos | ⚠️ 13 supporter logos only |
| 13 | Map / near me | ❌ no coordinates |
| 14 | Seeding from public sources | AWBI list, AWBI ABC list, DAHD 1962, five states' district vet offices, Kerala institutions. **Not used:** Haryana (2,900 names, no phones, PDF too irregular to parse reliably); Punjab (2020, personal mobiles); Tamil Nadu (needs a data.gov.in API key); Bihar, MP, Rajasthan, Gujarat, AP (nothing usable published); NGO Darpan (captcha, unclear terms) |
| 15 | previous-site supporters' locations | waiting for the next NGO data (they are ordinary NGOs, not partners) |

**How the imports work:** `tools/directory/README.md` (idempotent, never deletes, unverified, source shown). The sources are also listed in `animal-writes-workers/SOURCES.md`.

## 4. Sourcing map

| Module | What comes in | Source | How often | Who |
|---|---|---|---|---|
| News | title, source, date, link, image URL, our summary | Google News keyword feeds, The Hindu RSS | every 6 h | workers, then **automatic review** (below) |
| Legal Watch | same, plus PDFs for government notices | AWBI pages, PIB (via Google News), LiveLaw, Bar & Bench, SC Observer | every 6 h | workers, then **automatic review** |
| Opportunities | title, organisation, place, deadline, link (factual line, no AI wording) | WWF-India careers, AWBI notifications (workers); Wildlife SOS careers (fetched by the site daily) | every 6 h / daily | published directly |
| Research | full PDFs | AWBI, SC, WHO | one-off | by hand |
| Directory | name, code, area, type, phone where published | AWBI lists, DAHD | one-off per list | import scripts (`tools/directory`) |
| Directory updates | changes | the organisations | on request | claim form + admin |
| States/districts | 36 + 820 | LGD | one-off | import script |
| Helplines, guides, campaigns, opportunities, resources | content | government sources, 1.0, by hand | one-off | by hand |

**Automatic review (owner's decision, 7 Oct 2026):** a news or legal item goes live when it passes every check: relevance (owner's keyword lists), not a web story/video/gallery, not the same story as one published in the last 7 days, legal items from a legal or government source, a sane summary. Anything else waits in Pending with the reason in the "Review" column; the owner reviews only those.

**Sourcing controls:**
- **Where:** WP Admin → News → Sourcing.
- **Publisher allow and block lists.** Blocked: bollyspice.com, storyboard18.com.
- **Relevance keywords**, edited in the same screen.
- **The workers read this policy before every run.**
- **The "allowed publishers only" switch is off** by owner's choice: Apple News would otherwise be cut too.

## 5. Retention: archive, never delete

| Content | Rule |
|---|---|
| News | indexed for 6 months; after that noindex; after 12 months off the news list and sitemap, page still reachable |
| Opportunities | closed after the deadline: off the list and sitemap, page still reachable |
| Legal Watch, Research, Guides, Resources, Campaigns, Directory | permanent |

## 6. SEO, analytics, ads, performance

| Item | Status |
|---|---|
| Sitemap | `/wp-sitemap.xml`: content, topics, places pointing to directory pages, 823 directory place × type pages; no users or sample-post lists |
| Search Console | connected through Site Kit (`sc-domain:animalwrites.in`). **Owner: submit `wp-sitemap.xml`** |
| Structured data | WebSite + Organization (homepage); NewsArticle (news, Legal Watch); Legislation/Article (research); Article (guides); breadcrumbs; listing schema |
| hreflang | not applicable: English-only site with no Hindi page versions |
| Analytics | GA4 through Site Kit's Google tag (GT-TXZHFR39). Old GTM-W9D28GKV removed, which ended double counting |
| GTM | container GTM-TB3FCFQB created; content and attaching it are deferred |
| AdSense | code loaded by Site Kit; 3 slots (homepage, after article, section lists); none on /helplines/; empty slots take no space. Site in review; ads.txt correct (`/ads.txt` returns 200) |
| Cache and images | LiteSpeed Cache + Hostinger CDN, WebP. News and Legal Watch show our own topic photos (11 of 18 topics have one) |
| Background jobs | run on page visits, with the GitHub workflow as backup; 0 overdue |

## 7. Data

| Data | Where | Status |
|---|---|---|
| Live site | Hostinger MySQL | live |
| Volunteers | FluentCRM, tag Volunteer (`aw_volunteers` kept read-only as the backup: view and export only) | **88** volunteers from the previous site recovered (from the session log and campaign screenshots); the form writes to FluentCRM only (24 Oct 2026) |
| old Supabase export (18,222 rows: volunteers + receipts) | — | **lost.** Exported and checksum-verified on 5 Oct, then the project was deleted and every local copy was gone by 7 Oct. Two whole-disk scans found nothing; Supabase can't restore it |
| Consent | volunteer and newsletter forms | consent tick box on both (DPDP). volunteers from the previous site must opt in before any newsletter: the invitation in WP Admin → Newsletter carries a confirm link |
| Newsletter subscribers | `aw_subscribers` (WP Admin → Newsletter: counts, CSV export, send) | sign-up on Get involved with email confirmation; 0 so far |

## 8. Theme and design system
- **Kits master:**
  - token engine with neutral defaults;
  - all generic components, states, motion and print rules;
  - header and footer parts, and placeholder patterns.
- **Kits Core plugin:** forms, share, SEO, ads, visit counter, source attribution and sourcing controls (Kits step 4, 7 Oct; Animal Writes sets its news and legal types through `kits_sourced_post_types`).
- **Animal Writes child:** brand token values and domain styles only.
- **Docs:** `docs/design-system.md` (scales, states, component specs) and `docs/accessibility-audit.md`.
- **Accessibility:** 0 WCAG 2.1 AA automated failures (20 pages × desktop and phone, 7 Oct). Visual QA found no sideways scrolling, no broken images and no text overflow.

## 9. Old site → new site

| Old site | New site |
|---|---|
| Story sections, impact stats, FAQ, press, gallery | the Animal Writes case study in the Campaign Hub |
| Letter templates | Resources (6) |
| Supporters | Directory (13) |
| Logo, colours, font | theme |
| Volunteers | 88 recovered (rest lost, see section 7) |
| Receipts | count only (16,754) |
| Visitor counter, countdown, confetti, admin pages, testimonials | dropped |
| Exposed 1.0 endpoints | function deleted |

## 9b. Restructure (7 Oct 2026, phases 1–9 done)

| Phase | Result |
|---|---|
| 1 Classification (read-only) | 4,819 listings: 81 possible duplicate groups (199 listings, same name + district), 1 shared phone, 430 name-suggested retypes (Gaushala 355), 0 with more than 3 types, 1,139 with a contact / 3,680 without |
| 2 Model | legal type, court, primary topic (+2), topic → listing types, relations shown on both sides in WP Admin, private internal "Animal Writes" organisation |
| 3 Reclassify | 6 Legal Watch → News, 203 merged into 202, 9 Research → Legal Watch; 16 one-hop 301s; PIB links of 146 and 7509 fixed (workers bug fixed) |
| 4 URLs + indexing | /directory/{state}/{district}/{type}/; 1,535 old URLs 301 in one hop; /location/ → directory; noindex for type/issuer/opportunity-type archives, district × type under 3 listings, search; filtered lists canonical to the list; sitemap 1,026 URLs, all 200 and indexable |
| 5 Breadcrumbs + schema | visible trail + BreadcrumbList; Organization and WebSite on every page; Legislation, FAQPage, JobPosting |
| 6 Pages | /emergency/, /topics/, /corrections/, /search/ (noindex), /for-organisations/, /legal-watch/acts-and-rules/; contact form (?about=); Get involved = volunteering; newsletter in the footer |
| 7 Navigation | header Search + Emergency; Get help, Explore, Take action, Topics, About; For organisations; footer Newsletter, About, Policies, Topics; menu_click event to GA4 |
| 8 Organisation profile | campaigns organised and joined, open opportunities, news mentions, claim link |
| 9 Empty terms | filters show only types with listings, one Veterinary choice; Helpline type removed |

**Still gated (owner):** applying the Phase 1 retypes and merges. Thin profiles stay indexed (owner's decision). News indexing unchanged (6 months indexed).
**Copy needed:** the new pages carry "Copy needed" markers that only logged-in editors see.

## 10. Notion
- **🐾 Animal Writes:** build status and a **Pending** section (merged from the ⏳ Pending page, which now points there), updated 7 Oct.
- **Topic write-ups and photos** table: the owner fills it in; it is copied to WP Admin → Topics.

## 11. Pending

**Owner, open:**
1. Mail: the `noreply@animalwrites.in` password in WP Admin → Settings → Mail.
2. The earlier invitation text, sent from WP Admin → Newsletter.
3. Submit `wp-sitemap.xml` in Search Console.
4. Topic write-ups and photos (Notion table).
5. Optional: data.gov.in API key (Tamil Nadu); Anthropic console monthly limit.

**Waiting, no action needed:** AdSense review, and ads.txt switching to "Authorized".

**Later (after the architecture work):**
- Kits by Wugweb reusable, store-ready master theme (WordPress.org + marketplaces) — **DONE on `wordpress-dev` (not shipped), 17 Nov 2026:** tenant CSS/JS/name decoupled, `theme.json`-driven style variations (Slate/Forest), translatable + escaped, GPL-only assets with licences, `tools/build-dist.py` zips (neutral default accent in the zip only), comment support, working Theme URI; audited clean (wp.org Required checklist, block-theme conformance, Theme Unit Test coverage). Owner-side only: a real front-page screenshot, Theme Check on staging, the logged-in directory upload. Detail: `docs/theme-marketplace-plan.md` (deleted 4 Dec 2026) and the `docs/pending.md` entry.
- Accessibility re-audit of phases 6–10 (footer, volunteer block, tags row, search).
- Directory audit: 32 likely-duplicate groups and 75 name-based retype suggestions.
- Kerala import script: keep cut-off names from coming back.
- Notion and this status doc: update to the Phase 10 structure.
- Legal and policy pages: corrections policy, privacy, terms, disclaimer, editorial policy text (owner).
- Owner admin: delete Rank Math (inactive); switch the Search Console sitemap to `wp-sitemap.xml`.
- Optional: data.gov.in key (Tamil Nadu vet list); Anthropic console spending limit; Google Rich Results Test run.

**Later:** more directory states; GTM container content; a second photo search after the owner's pictures.
