# Theme pattern names and groups (audit, 9 Dec 2026)

Read-only audit of the staging-live theme copy (`docs/staging-live/themes/kits-by-wugweb`, 97 pattern files) and of staging's registry (108 patterns: 97 theme, 11 core). The live copy and the registry titles agree. The repo copies differ for some files (for example `aw-content.php`, `festive.php`), so sync them before any release.

## What the patch does

- **Titles:** 46 of 97 change. Slugs never change, so inserted content keeps working.
- **Categories:** the patch can change the Categories line too (optional TSV columns). None are proposed yet: moving a pattern to another category changes where the owner finds it, so that is the owner's call. Category *labels* are code (site.php:241 and Kits Core), not in the patch.
- **Inserter:** unchanged. Hidden patterns stay hidden.

## Category labels (proposed)

| Slug | Current label | Proposed label | Where |
|---|---|---|---|
| `aw-campaign` | Animal Writes — Campaign | Campaign | site.php:241 |
| `aw-home` | Animal Writes — Home | Home | site.php:241 |
| `aw-cards` | Animal Writes — Cards | Cards | site.php:241 |
| `aw-hubs` | Animal Writes — Hubs (lists) | Lists | site.php:241 |
| `system` | System | System | site.php:241 |
| `animal-writes` | Animal Writes | Animal Writes (catch-all, unused on staging) | site.php:241 |
| `kits-components` | Kits: Components | Sections | Kits Core label |
| `kits-lists` | Kits: Lists | Lists | Kits Core label |
| `kits-pages` | Kits: Pages | Starter pages | Kits Core label |

Core categories stay.

## Theme patterns (97)

"Used in" = theme templates/parts that embed the pattern (staging paths). "Posts" = non-revision content embedding it, from the staging database today.

| Slug | Title now | Title proposed | Categories now (slugs) | Categories proposed | Inserter | Used in | Posts | Duplicates / notes |
|---|---|---|---|---|---|---|---|---|
| `animal-writes/animal-law` | From the Library | Animal law: from the Library | `aw-home` | Home | yes | front-page.html | 0 |  |
| `animal-writes/aw-content` | Community dogs letter drive card | Card: community dogs letter drive | `aw-cards` | Cards | yes | — | 0 |  |
| `animal-writes/aw-default-card` | Animal Writes card | Card: standard | `aw-cards` | Cards | yes | patterns/aw-pair.php | 0 |  |
| `animal-writes/aw-lab` | Lab rules campaign card | Card: lab rules campaign | `aw-campaign` | Campaign | yes | — | 0 |  |
| `animal-writes/aw-pair` | Campaign cards row | Campaign cards: row of two | `aw-campaign` | Campaign | yes | front-page.html | 0 |  |
| `animal-writes/aw-sc` | Supreme Court campaign card | Card: Supreme Court campaign | `aw-campaign` | Campaign | yes | patterns/aw-pair.php | 0 |  |
| `animal-writes/aw1-story` | India Writes for Its Community Dogs | Story: India writes for its community dogs | `aw-home` | Home | yes | front-page.html | 0 |  |
| `animal-writes/campaign` | Campaign page (letters, countdown, live count, upload) | Campaign page: letters, countdown, count, upload | `aw-campaign` | Campaign | yes | — | 0 |  |
| `animal-writes/campaign-lab-rules-2026` | Lab rules campaign page (copy of campaign 13848) | Lab rules campaign page (copy) | `aw-campaign` | Campaign | yes | — | 0 | Copy of campaign 13848 (stale): owner decides merge or delete |
| `animal-writes/festive` | Diwali campaign card | Card: Diwali campaign | `aw-campaign` | Campaign | yes | — | 0 |  |
| `animal-writes/find-help` | Find help | (same) | `aw-home` | Home | yes | front-page.html | 0 | Overlaps Need help now |
| `animal-writes/guide-cta` | Guide call to action (campaign) | Call to action: campaign guide | `aw-campaign` | Campaign | yes | — | 0 | Overlaps Rabies card |
| `animal-writes/help-now` | Need help now | (same) | `aw-home, system` | Home, System | yes | front-page.html | 1 | Overlaps Find help |
| `animal-writes/hero` | Hero | (same) | `aw-campaign, aw-home` | Campaign, Home | yes | — | 0 | Hero family of 3: keep |
| `animal-writes/home-share` | Home share | (same) | `aw-home` | Home | no (hidden) | front-page.html | 0 |  |
| `animal-writes/hub-campaigns` | Campaigns list | List: campaigns | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-directory` | Directory list | List: directory | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-library` | Library list | List: library | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-news` | News list | List: news | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-opportunities` | Opportunities list | List: opportunities | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-press` | Press list | List: press | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/hub-resources` | Resources list | List: resources | `aw-hubs` | Lists | no (hidden) | — | 0 |  |
| `animal-writes/learn` | Guides | (same) | `aw-home` | Home | yes | front-page.html | 0 |  |
| `animal-writes/people-about` | People (About) | (same) | `aw-home` | Home | no (hidden) | — | 1 | Hidden; used on About page 58 |
| `animal-writes/people-row` | People and the law row | People: law row | `aw-home` | Home | no (hidden) | front-page.html | 0 | Hidden; may merge with People (About) |
| `animal-writes/rabies-card` | Rabies card | Card: rabies | `aw-campaign` | Campaign | yes | patterns/aw-pair.php | 0 | Overlaps Guide call to action |
| `animal-writes/take-part` | Take part | (same) | `aw-home` | Home | yes | front-page.html | 0 | Overlaps Take part cards (hidden) |
| `animal-writes/take-part-cards` | Take part cards | (same) | `aw-home` | Home | no (hidden) | part: sidebar.html, patterns/take-part.php | 0 | Hidden; used in parts/sidebar.html |
| `animal-writes/volunteer-banner` | Volunteer banner | (same) | `aw-home, system` | Home, System | yes | — | 1 |  |
| `animal-writes/whats-happening` | What's happening | (same) | `aw-home` | Home | yes | front-page.html | 0 |  |
| `kits-by-wugweb/404` | 404 content | Page not found (404) | `kits-components` | Sections | no (hidden) | — | 0 |  |
| `kits-by-wugweb/author-box` | Author box | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/banner` | Banner | (same) | `kits-components` | Sections | yes | — | 6 |  |
| `kits-by-wugweb/bento-help` | Bento: help tiles | Help tiles (grid) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/boxes-three` | Boxes: three | Three boxes | `featured, kits-components` | Featured, Sections | yes | patterns/page-home.php | 0 |  |
| `kits-by-wugweb/boxes-two` | Boxes: two | Two boxes | `featured, kits-components` | Featured, Sections | yes | — | 0 |  |
| `kits-by-wugweb/breadcrumbs` | Breadcrumbs | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/campaign-timeline` | Campaign timeline | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/card-block-lg` | Card: block (large) | Card list: large | `kits-lists` | Lists | yes | — | 0 | Card list family of 6 (block and stacked): keep |
| `kits-by-wugweb/card-block-md` | Card: block (medium) | Card list: medium | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/card-block-sm` | Card: block (small) | Card list: small | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/card-grid` | Card grid — latest | Card grid: latest posts | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/card-slider-latest` | Card slider: latest posts | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/card-stacked-lg` | Card: stacked (large) | Stacked cards: large | `kits-lists` | Lists | yes | — | 0 | Card list family of 6 (block and stacked): keep |
| `kits-by-wugweb/card-stacked-md` | Card: stacked (medium) | Stacked cards: medium | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/card-stacked-sm` | Card: stacked (small) | Stacked cards: small | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/category-hub` | Category hub — category list | Category list | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/comments` | Comments | (same) | `kits-components` | Sections | no (hidden) | — | 0 |  |
| `kits-by-wugweb/cta` | Call to action | (same) | `kits-components` | Sections | yes | patterns/page-home.php | 0 | CTA family: keep |
| `kits-by-wugweb/cta-inline` | Call to action: inline | (same) | `call-to-action, kits-components` | Call to action, Sections | yes | patterns/page-about.php, patterns/page-pricing.php | 0 | CTA family: keep |
| `kits-by-wugweb/data-table` | Data table | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/empty-state` | Empty state | Empty state: no results | `kits-components` | Sections | yes | patterns/card-grid.php, archive.html, home.html, index.html, search.html, tag.html | 0 |  |
| `kits-by-wugweb/faq` | FAQ | (same) | `kits-components` | Sections | yes | patterns/page-pricing.php | 0 | FAQ family of 5: keep |
| `kits-by-wugweb/faq-accordion` | FAQ: accordion | (same) | `kits-components` | Sections | yes | — | 0 | FAQ family of 5: keep |
| `kits-by-wugweb/faq-by-topic` | FAQ: by topic | (same) | `kits-components` | Sections | yes | — | 0 | FAQ family of 5: keep |
| `kits-by-wugweb/faq-schema` | FAQ: with search data | FAQ: with search | `kits-components` | Sections | yes | front-page.html | 0 | FAQ family of 5: keep |
| `kits-by-wugweb/faq-two-column` | FAQ: heading beside questions | (same) | `kits-components` | Sections | yes | — | 0 | FAQ family of 5: keep |
| `kits-by-wugweb/footer-blocks` | Footer: Animal Writes (blocks) | Footer: Animal Writes | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/footer-columns` | Footer: four columns | (same) | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/footer-default` | Footer: default | (same) | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/footer-minimal` | Footer: minimal | (same) | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/footer-social` | Footer: links and social | (same) | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/footer-stacked` | Footer: stacked | (same) | `footer` | Footer | yes | — | 0 | Footer family of 6: keep |
| `kits-by-wugweb/form-contact` | Form: contact | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/header-default` | Header: default | (same) | `header` | Header | yes | — | 0 |  |
| `kits-by-wugweb/hero-centered` | Hero: centred | (same) | `kits-components` | Sections | yes | patterns/page-about.php, patterns/page-home.php, patterns/page-pricing.php | 0 | Hero family of 3: keep |
| `kits-by-wugweb/hero-split` | Hero — split | Hero: split | `kits-components` | Sections | yes | — | 0 | Hero family of 3: keep |
| `kits-by-wugweb/industry-card-slider` | Card slider: industries (dark) | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/lead-list` | Lead + list | Lead text with list | `kits-lists` | Lists | yes | — | 0 |  |
| `kits-by-wugweb/news-panel` | News panel: rows (Source, Date, headline, summary, picture) | News: rows | `kits-components` | Sections | yes | — | 0 | Same content as News: latest stories (static vs Query Loop) |
| `kits-by-wugweb/news-panel-latest` | News panel: latest stories (Query Loop) | News: latest stories | `kits-components` | Sections | yes | — | 0 | Same as News: rows (Query Loop version) |
| `kits-by-wugweb/newsletter` | Newsletter signup | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/page-about` | Page: about starter | Starter page: about | `kits-pages` | Starter pages | yes | — | 0 |  |
| `kits-by-wugweb/page-home` | Page: home starter | Starter page: home | `kits-pages` | Starter pages | yes | — | 0 |  |
| `kits-by-wugweb/page-link` | Page: links starter | Starter page: links | `kits-pages` | Starter pages | yes | — | 0 |  |
| `kits-by-wugweb/page-pricing` | Page: pricing starter | Starter page: pricing | `kits-pages` | Starter pages | yes | — | 0 |  |
| `kits-by-wugweb/portfolio` | Portfolio | (same) | `portfolio, kits-components` | Portfolio, Sections | yes | — | 0 |  |
| `kits-by-wugweb/posts` | Posts: single column | (same) | `posts, kits-lists` | Posts, Lists | yes | — | 0 | Overlaps Posts: ruled rows (same query, different style) |
| `kits-by-wugweb/posts-list` | Posts: ruled rows | (same) | `posts, kits-lists` | Posts, Lists | yes | — | 0 | Overlaps Posts: single column |
| `kits-by-wugweb/pricing-four` | Pricing: four plans | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/pricing-three` | Pricing: three plans | (same) | `kits-components` | Sections | yes | patterns/page-pricing.php | 0 |  |
| `kits-by-wugweb/pricing-two` | Pricing: two plans | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/product-box` | Product box | (same) | `call-to-action, kits-components` | Call to action, Sections | yes | patterns/page-about.php | 0 |  |
| `kits-by-wugweb/progress-bars` | Progress bars | (same) | `featured, kits-components` | Featured, Sections | yes | patterns/page-about.php | 0 |  |
| `kits-by-wugweb/section` | Section | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/social-follow` | Social: follow us | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/social-icons` | Social media: icons | Social icons | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/sources` | Sources | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/sponsored-label` | Sponsored label | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/story-card` | Story card | (same) | `kits-components` | Sections | yes | — | 0 | Same as Story cards: latest posts (static vs Query Loop) |
| `kits-by-wugweb/story-card-latest` | Story cards: latest posts (Query Loop) | Story cards: latest posts | `kits-components` | Sections | yes | — | 0 | Same as Story card (Query Loop version) |
| `kits-by-wugweb/team` | Team: four people | (same) | `team, kits-components` | Team, Sections | yes | patterns/page-about.php | 0 |  |
| `kits-by-wugweb/testimonials` | Testimonials: three cards | (same) | `testimonials, kits-components` | Testimonials, Sections | yes | patterns/page-home.php | 0 |  |
| `kits-by-wugweb/theme-toggle` | Theme Toggle | Theme toggle | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/three-big-actions` | Three big actions | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/topic-card` | Topic card | (same) | `kits-components` | Sections | yes | — | 0 |  |
| `kits-by-wugweb/topic-cards-row` | Topic cards: three in a row | (same) | `kits-components` | Sections | yes | — | 0 |  |

## Core patterns (11)

| Slug | Title | Categories | Note |
|---|---|---|---|
| `core/query-standard-posts` | Standard | query | core, not changed |
| `core/query-medium-posts` | Image at left | query | core, not changed |
| `core/query-small-posts` | Small image and title | query | core, not changed |
| `core/query-grid-posts` | Grid | query | core, not changed |
| `core/query-large-title-posts` | Large title | query | core, not changed |
| `core/query-offset-posts` | Offset | query | core, not changed |
| `core/navigation-overlay` | Navigation Overlay | navigation | core, not changed |
| `core/navigation-overlay-black-bg` | Overlay with black background | navigation | core, not changed |
| `core/navigation-overlay-accent-bg` | Overlay with orange background | navigation | core, not changed |
| `core/navigation-overlay-centered` | Overlay with centered navigation | navigation | core, not changed |
| `core/navigation-overlay-centered-with-extras` | Overlay with site info and CTA | navigation | core, not changed |

## Not patched (code)

- Category labels: site.php:241 and Kits Core.
- `animal-writes/take-action` appears only in old revisions and is not registered: no live break.
- Repo copies of some pattern files differ from staging: sync before any release.
