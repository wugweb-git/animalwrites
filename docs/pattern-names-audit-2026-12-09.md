# Theme pattern names and groups (audit, 9 Dec 2026)

Read-only audit of staging's registered block patterns (`WP_Block_Patterns_Registry`, 108 in all: 97 theme-owned from `patterns/*.php`, 11 core). Staging is the source of truth: its live `patterns/` headers match the registry. **The repo copies are out of date for some files** (for example `aw-content.php` and `festive.php` titles differ), so the patch must run on staging, and the repo copies need syncing before the next release.

## What is in the proposal

1. **Titles (plain English, no "Kits", no colon-prefixed jargon where avoidable).** 46 of 97 titles change. Slugs do not change, so inserted content is not affected. Applied by `tools/patterns/rename-titles-staging.sh` from `docs/pattern-names-2026-12-09.tsv`.
2. **Categories.** Keep the six Animal Writes slugs Boy 1 registered (`site.php:241`), and relabel them in plain English. Relabelling is a code change in `site.php` (and in Kits Core for the `kits-*` labels), so it is **not** in the patch. Proposed labels are in the table below.
3. **Duplicates.** Listed for review, not merged. Merges change which patterns the owner sees, so the owner decides.
4. **Inserter.** Hidden patterns (`Inserter: no`) stay hidden; they are page-level lists and parts.

## Category set

| Slug | Current label | Proposed label | Notes |
|---|---|---|---|
| `aw-campaign` | Animal Writes — Campaign | Campaign | site.php:241 |
| `aw-home` | Animal Writes — Home | Home | site.php:241 |
| `aw-cards` | Animal Writes — Cards | Cards | site.php:241 |
| `aw-hubs` | Animal Writes — Hubs (lists) | Lists | hub-* are hidden |
| `system` | System | System | Kits Core and site.php |
| `animal-writes` | Animal Writes | Animal Writes | catch-all; unused on staging |
| `kits-components` | Kits: Components | Sections | Kits Core label: code change there |
| `kits-lists` | Kits: Lists | Lists | same label as aw-hubs; both shown as Lists |
| `kits-pages` | Kits: Pages | Starter pages | Kits Core label |

Core categories (Header, Footer, Call to action, Featured, Posts, Team, Testimonials, Portfolio, Banners, Buttons, Columns, Text, Gallery, Media, Videos, Audio, Navigation, Contact, About, Services, Query) stay as they are.

## Theme patterns (97)

Usage: "templates/parts" lists theme files that reference the pattern (flattened staging paths). "Posts" counts published or draft content that embeds it, excluding revisions. Hidden = `Inserter: no`.

| Slug | Current title | Proposed title | Categories (proposed) | Hidden | Used in templates/parts | Posts | Note |
|---|---|---|---|---|---|---|---|
| `animal-writes/animal-law` | From the Library | Animal law: from the Library | Home |  | front-page.html | 0 |  |
| `animal-writes/aw-content` | Community dogs letter drive card | Card: community dogs letter drive | Cards |  | — | 0 |  |
| `animal-writes/aw-default-card` | Animal Writes card | Card: standard | Cards |  | patterns/aw-pair.php | 0 |  |
| `animal-writes/aw-lab` | Lab rules campaign card | Card: lab rules campaign | Campaign |  | — | 0 |  |
| `animal-writes/aw-pair` | Campaign cards row | Campaign cards: row of two | Campaign |  | front-page.html | 0 |  |
| `animal-writes/aw-sc` | Supreme Court campaign card | Card: Supreme Court campaign | Campaign |  | patterns/aw-pair.php | 0 |  |
| `animal-writes/aw1-story` | India Writes for Its Community Dogs | Story: India writes for its community dogs | Home |  | front-page.html | 0 |  |
| `animal-writes/campaign` | Campaign page (letters, countdown, live count, upload) | Campaign page: letters, countdown, count, upload | Campaign |  | — | 0 | Keep; the lab copy is a duplicate |
| `animal-writes/campaign-lab-rules-2026` | Lab rules campaign page (copy of campaign 13848) | Lab rules campaign page (copy) | Campaign |  | — | 0 | Copy of campaign page 13848 (stale): merge or delete candidate; owner decides |
| `animal-writes/festive` | Diwali campaign card | Card: Diwali campaign | Campaign |  | — | 0 |  |
| `animal-writes/find-help` | Find help | (keep) | Home |  | front-page.html | 0 | Overlaps Need help now: merge candidate |
| `animal-writes/guide-cta` | Guide call to action (campaign) | Call to action: campaign guide | Campaign |  | — | 0 | Campaign CTA; overlaps Rabies card: candidate |
| `animal-writes/help-now` | Need help now | (keep) | Home, System |  | front-page.html | 1 | Overlaps Find help: merge candidate |
| `animal-writes/hero` | Hero | (keep) | Campaign, Home |  | — | 0 | Hero family: keep (campaign + home) |
| `animal-writes/home-share` | Home share | (keep) | Home | yes | front-page.html | 0 |  |
| `animal-writes/hub-campaigns` | Campaigns list | List: campaigns | Lists | yes | — | 0 |  |
| `animal-writes/hub-directory` | Directory list | List: directory | Lists | yes | — | 0 |  |
| `animal-writes/hub-library` | Library list | List: library | Lists | yes | — | 0 |  |
| `animal-writes/hub-news` | News list | List: news | Lists | yes | — | 0 |  |
| `animal-writes/hub-opportunities` | Opportunities list | List: opportunities | Lists | yes | — | 0 |  |
| `animal-writes/hub-press` | Press list | List: press | Lists | yes | — | 0 |  |
| `animal-writes/hub-resources` | Resources list | List: resources | Lists | yes | — | 0 |  |
| `animal-writes/learn` | Guides | (keep) | Home |  | front-page.html | 0 |  |
| `animal-writes/people-about` | People (About) | (keep) | Home | yes | — | 1 | Hidden; used on About page 58 |
| `animal-writes/people-row` | People and the law row | People: law row | Home | yes | front-page.html | 0 | Hidden; keep unless merged with People (About) |
| `animal-writes/rabies-card` | Rabies card | Card: rabies | Campaign |  | patterns/aw-pair.php | 0 | Campaign card; overlaps Guide call to action: candidate |
| `animal-writes/take-part` | Take part | (keep) | Home |  | front-page.html | 0 | Overlaps Take part cards (hidden): keep the visible one |
| `animal-writes/take-part-cards` | Take part cards | (keep) | Home | yes | part:sidebar.html, patterns/take-part.php | 0 | Hidden; used in parts/sidebar.html: keep |
| `animal-writes/volunteer-banner` | Volunteer banner | (keep) | Home, System |  | — | 1 |  |
| `animal-writes/whats-happening` | What's happening | (keep) | Home |  | front-page.html | 0 |  |
| `kits-by-wugweb/404` | 404 content | Page not found (404) | Sections | yes | — | 0 |  |
| `kits-by-wugweb/author-box` | Author box | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/banner` | Banner | (keep) | Sections |  | — | 6 |  |
| `kits-by-wugweb/bento-help` | Bento: help tiles | Help tiles (grid) | Sections |  | — | 0 |  |
| `kits-by-wugweb/boxes-three` | Boxes: three | Three boxes | Featured, Sections |  | patterns/page-home.php | 0 |  |
| `kits-by-wugweb/boxes-two` | Boxes: two | Two boxes | Featured, Sections |  | — | 0 |  |
| `kits-by-wugweb/breadcrumbs` | Breadcrumbs | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/campaign-timeline` | Campaign timeline | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/card-block-lg` | Card: block (large) | Card list: large | Lists |  | — | 0 |  |
| `kits-by-wugweb/card-block-md` | Card: block (medium) | Card list: medium | Lists |  | — | 0 |  |
| `kits-by-wugweb/card-block-sm` | Card: block (small) | Card list: small | Lists |  | — | 0 |  |
| `kits-by-wugweb/card-grid` | Card grid — latest | Card grid: latest posts | Lists |  | — | 0 |  |
| `kits-by-wugweb/card-slider-latest` | Card slider: latest posts | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/card-stacked-lg` | Card: stacked (large) | Stacked cards: large | Lists |  | — | 0 | Variant of card list (small/medium/large): keep, different layout |
| `kits-by-wugweb/card-stacked-md` | Card: stacked (medium) | Stacked cards: medium | Lists |  | — | 0 |  |
| `kits-by-wugweb/card-stacked-sm` | Card: stacked (small) | Stacked cards: small | Lists |  | — | 0 |  |
| `kits-by-wugweb/category-hub` | Category hub — category list | Category list | Lists |  | — | 0 |  |
| `kits-by-wugweb/comments` | Comments | (keep) | Sections | yes | — | 0 |  |
| `kits-by-wugweb/cta` | Call to action | (keep) | Sections |  | patterns/page-home.php | 0 | CTA family: keep |
| `kits-by-wugweb/cta-inline` | Call to action: inline | (keep) | Call to action, Sections |  | patterns/page-about.php, patterns/page-pricing.php | 0 | CTA family: keep |
| `kits-by-wugweb/data-table` | Data table | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/empty-state` | Empty state | Empty state: no results | Sections |  | patterns/card-grid.php, archive.html, home.html, index.html, search.html, tag.html | 0 |  |
| `kits-by-wugweb/faq` | FAQ | (keep) | Sections |  | patterns/page-pricing.php | 0 | FAQ family (5 variants): keep, consider merging schema into accordion |
| `kits-by-wugweb/faq-accordion` | FAQ: accordion | (keep) | Sections |  | — | 0 | FAQ family variant |
| `kits-by-wugweb/faq-by-topic` | FAQ: by topic | (keep) | Sections |  | — | 0 | FAQ family variant |
| `kits-by-wugweb/faq-schema` | FAQ: with search data | FAQ: with search | Sections |  | front-page.html | 0 | FAQ family variant (search data) |
| `kits-by-wugweb/faq-two-column` | FAQ: heading beside questions | (keep) | Sections |  | — | 0 | FAQ family variant |
| `kits-by-wugweb/footer-blocks` | Footer: Animal Writes (blocks) | Footer: Animal Writes | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/footer-columns` | Footer: four columns | (keep) | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/footer-default` | Footer: default | (keep) | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/footer-minimal` | Footer: minimal | (keep) | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/footer-social` | Footer: links and social | (keep) | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/footer-stacked` | Footer: stacked | (keep) | Footer |  | — | 0 | Footer family (6): keep |
| `kits-by-wugweb/form-contact` | Form: contact | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/header-default` | Header: default | (keep) | Header |  | — | 0 |  |
| `kits-by-wugweb/hero-centered` | Hero: centred | (keep) | Sections |  | patterns/page-about.php, patterns/page-home.php, patterns/page-pricing.php | 0 | Hero family: keep |
| `kits-by-wugweb/hero-split` | Hero — split | Hero: split | Sections |  | — | 0 | Hero family: keep |
| `kits-by-wugweb/industry-card-slider` | Card slider: industries (dark) | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/lead-list` | Lead + list | Lead text with list | Lists |  | — | 0 |  |
| `kits-by-wugweb/news-panel` | News panel: rows (Source, Date, headline, summary, picture) | News: rows | Sections |  | — | 0 | Merge candidate with News: latest stories (same content, static rows vs Query Loop) |
| `kits-by-wugweb/news-panel-latest` | News panel: latest stories (Query Loop) | News: latest stories | Sections |  | — | 0 | Merge candidate with News: rows (Query Loop version) |
| `kits-by-wugweb/newsletter` | Newsletter signup | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/page-about` | Page: about starter | Starter page: about | Starter pages |  | — | 0 | Starter page: keep |
| `kits-by-wugweb/page-home` | Page: home starter | Starter page: home | Starter pages |  | — | 0 | Starter page: keep |
| `kits-by-wugweb/page-link` | Page: links starter | Starter page: links | Starter pages |  | — | 0 | Starter page: keep |
| `kits-by-wugweb/page-pricing` | Page: pricing starter | Starter page: pricing | Starter pages |  | — | 0 | Starter page: keep |
| `kits-by-wugweb/portfolio` | Portfolio | (keep) | Portfolio, Sections |  | — | 0 |  |
| `kits-by-wugweb/posts` | Posts: single column | (keep) | Posts, Lists |  | — | 0 | Merge candidate with Posts: ruled rows (same query, different style) |
| `kits-by-wugweb/posts-list` | Posts: ruled rows | (keep) | Posts, Lists |  | — | 0 | Merge candidate with Posts: single column |
| `kits-by-wugweb/pricing-four` | Pricing: four plans | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/pricing-three` | Pricing: three plans | (keep) | Sections |  | patterns/page-pricing.php | 0 |  |
| `kits-by-wugweb/pricing-two` | Pricing: two plans | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/product-box` | Product box | (keep) | Call to action, Sections |  | patterns/page-about.php | 0 | Different purpose (product): keep |
| `kits-by-wugweb/progress-bars` | Progress bars | (keep) | Featured, Sections |  | patterns/page-about.php | 0 |  |
| `kits-by-wugweb/section` | Section | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/social-follow` | Social: follow us | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/social-icons` | Social media: icons | Social icons | Sections |  | — | 0 |  |
| `kits-by-wugweb/sources` | Sources | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/sponsored-label` | Sponsored label | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/story-card` | Story card | (keep) | Sections |  | — | 0 | Merge candidate with Story cards: latest posts (static vs Query Loop) |
| `kits-by-wugweb/story-card-latest` | Story cards: latest posts (Query Loop) | Story cards: latest posts | Sections |  | — | 0 | Merge candidate with Story card (Query Loop version) |
| `kits-by-wugweb/team` | Team: four people | (keep) | Team, Sections |  | patterns/page-about.php | 0 |  |
| `kits-by-wugweb/testimonials` | Testimonials: three cards | (keep) | Testimonials, Sections |  | patterns/page-home.php | 0 |  |
| `kits-by-wugweb/theme-toggle` | Theme Toggle | Theme toggle | Sections |  | — | 0 |  |
| `kits-by-wugweb/three-big-actions` | Three big actions | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/topic-card` | Topic card | (keep) | Sections |  | — | 0 |  |
| `kits-by-wugweb/topic-cards-row` | Topic cards: three in a row | (keep) | Sections |  | — | 0 |  |

## Core patterns (11)

| Slug | Title | Categories | Note |
|---|---|---|---|
| `core/query-standard-posts` | Standard | query | core: not changed |
| `core/query-medium-posts` | Image at left | query | core: not changed |
| `core/query-small-posts` | Small image and title | query | core: not changed |
| `core/query-grid-posts` | Grid | query | core: not changed |
| `core/query-large-title-posts` | Large title | query | core: not changed |
| `core/query-offset-posts` | Offset | query | core: not changed |
| `core/navigation-overlay` | Navigation Overlay | navigation | core: not changed |
| `core/navigation-overlay-black-bg` | Overlay with black background | navigation | core: not changed |
| `core/navigation-overlay-accent-bg` | Overlay with orange background | navigation | core: not changed |
| `core/navigation-overlay-centered` | Overlay with centered navigation | navigation | core: not changed |
| `core/navigation-overlay-centered-with-extras` | Overlay with site info and CTA | navigation | core: not changed |

## Not patched (code)

- Category labels (site.php:241 and Kits Core): code change, not in the patch.
- `animal-writes/take-action` is referenced in old revisions only and is not registered: no live break; leave it.
- Repo copies of `aw-content.php` and `festive.php` do not match staging: sync before any release.
