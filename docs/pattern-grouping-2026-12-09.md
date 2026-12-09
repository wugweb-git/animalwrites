# Pattern grouping (site layer, 9 Dec 2026)

Scope: staging's site layer only. Kits Core is deferred, so patterns whose categories come from Kits Core code stay as they are. Category slugs do not change; only their plain-English labels do (site.php, `kits_site_pattern_category`).

## 1. Category labels (site layer, done)

| Slug | Label before | Label now |
|---|---|---|
| `aw-campaign` | Animal Writes — Campaign | Campaign |
| `aw-home` | Animal Writes — Home | Home |
| `aw-cards` | Animal Writes — Cards | Cards |
| `aw-hubs` | Animal Writes — Hubs (lists) | Lists |
| `animal-writes` | Animal Writes | Animal Writes (unused on staging) |
| `system` | System | System |

Registered in `assets/site/site.php` (function `kits_site_pattern_category`, hooked on `init`). Labels only; no slug or header changed.

## 2. One or two categories per pattern

Checked against the staging-live copy: every pattern has one category, or two at most (for example `hero`: aw-campaign and aw-home; `help-now`: aw-home and system). No Categories header needs changing in site-layer scope, so the patch makes no category edits this round.

## 3. Deferred: categories come from Kits Core code

60 patterns carry `kits-components`, `kits-lists` or `kits-pages`, which Kits Core and the theme's `inc/blocks.php` register. They are listed here and left alone:

| Pattern | Categories | Kind |
|---|---|---|
| `kits-by-wugweb/404` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/author-box` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/banner` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/bento-help` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/boxes-three` | `featured, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/boxes-two` | `featured, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/breadcrumbs` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/campaign-timeline` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/card-block-lg` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-block-md` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-block-sm` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-grid` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-slider-latest` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/card-stacked-lg` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-stacked-md` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/card-stacked-sm` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/category-hub` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/comments` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/cta-inline` | `call-to-action, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/cta` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/data-table` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/empty-state` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/faq-accordion` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/faq-by-topic` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/faq-schema` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/faq-two-column` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/faq` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/form-contact` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/hero-centered` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/hero-split` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/industry-card-slider` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/lead-list` | `kits-lists` | only Kits Core categories |
| `kits-by-wugweb/news-panel-latest` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/news-panel` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/newsletter` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/page-about` | `kits-pages` | only Kits Core categories |
| `kits-by-wugweb/page-home` | `kits-pages` | only Kits Core categories |
| `kits-by-wugweb/page-link` | `kits-pages` | only Kits Core categories |
| `kits-by-wugweb/page-pricing` | `kits-pages` | only Kits Core categories |
| `kits-by-wugweb/portfolio` | `portfolio, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/posts-list` | `posts, kits-lists` | mixed with a core or site category |
| `kits-by-wugweb/posts` | `posts, kits-lists` | mixed with a core or site category |
| `kits-by-wugweb/pricing-four` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/pricing-three` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/pricing-two` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/product-box` | `call-to-action, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/progress-bars` | `featured, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/section` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/social-follow` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/social-icons` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/sources` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/sponsored-label` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/story-card-latest` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/story-card` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/team` | `team, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/testimonials` | `testimonials, kits-components` | mixed with a core or site category |
| `kits-by-wugweb/theme-toggle` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/three-big-actions` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/topic-card` | `kits-components` | only Kits Core categories |
| `kits-by-wugweb/topic-cards-row` | `kits-components` | only Kits Core categories |

## 4. Hidden from the inserter

Template-only means: used by a template or part, and no content embeds it (from the staging database, today).

- **Hidden now:** `animal-writes/aw-pair` (Campaign cards: row of two). Used only by `templates/front-page.html`; 0 posts. Header changed from `Inserter: yes` to `no`.
- **Candidate, not hidden (needs your yes):** `kits-by-wugweb/faq-schema`. Used only by `templates/front-page.html`; 0 posts. Its header has no Inserter line (the default is visible), and it depends on Kits Core's Accordion markup, so the change belongs with the Kits Core work.
- **Not template-only:** `kits-by-wugweb/empty-state` is used by five templates and by the card-grid pattern, so it stays visible.
- **Already hidden (13):** 404, comments, home-share, the seven hub lists, people-about, people-row, take-part-cards.

## 5. Duplicates: merge recommendations (none merged)

| Pair or family | Recommendation |
|---|---|
| News: rows (`news-panel`) and News: latest stories (`news-panel-latest`) | Keep the Query Loop version; retire the static rows once nothing embeds them. Deferred (Kits Core category). |
| Story card (`story-card`) and Story cards: latest posts (`story-card-latest`) | Same as news: keep the Query Loop version. Deferred. |
| Posts: single column (`posts`) and Posts: ruled rows (`posts-list`) | Keep both as style choices; no merge. Deferred. |
| Campaign page (`campaign`) and Lab rules campaign page copy (`campaign-lab-rules-2026`) | Merge candidate: the copy is a stale duplicate of campaign 13848. Owner decides merge or delete. |
| Find help (`find-help`) and Need help now (`help-now`) | Merge candidate: same purpose on Home; pick one. |
| Rabies card (`rabies-card`) and Guide call to action (`guide-cta`) | Merge candidate: both campaign CTAs. |
| People (About) (`people-about`) and People: law row (`people-row`) | Both hidden; merge candidate if the About page is rebuilt. |
| Take part (`take-part`) and Take part cards (`take-part-cards`, hidden) | Keep the visible one; the hidden one stays for the sidebar part. |
| FAQ family: FAQ, accordion, by topic, with search, heading beside questions | Five variants: keep. Deferred. |
| Hero family: Hero, Hero: centred, Hero: split | Three layouts: keep. |
| CTA family: Call to action, inline, Product box | Keep; different purposes. Deferred (Kits Core categories). |
| Footer family: six variants | Keep; they are the owner's footer choices. |
| Card lists: block (large, medium, small) and stacked (large, medium, small) | Keep; two layouts at three sizes. Deferred. |

## 6. Concrete proposal (supersedes the deferral in section 3)

The owner's grouping is now applied to every pattern. `docs/pattern-categories-2026-12-09.tsv` gives each of the 97 theme patterns one category, or two at most, using site-layer categories only. The Kits Core registrations (`kits-components`, `kits-lists`, `kits-pages`) are not changed or removed; the patterns just stop using them, so those registrations are no longer needed by this theme's patterns.

Categories (slug, label, registered in `assets/site/site.php`):

| Slug | Label | Status |
|---|---|---|
| `aw-home` | Home | existing |
| `aw-campaign` | Campaign | existing |
| `aw-hero` | Hero | new |
| `aw-cards` | Cards | existing |
| `aw-hubs` | Lists | existing |
| `aw-help` | Help | new |
| `aw-news` | News & library | new |
| `aw-starter` | Starter pages | new |
| `aw-header-footer` | Header & footer | new |
| `aw-sections` | Sections | new |
| `call-to-action` | Call to action | core |
| `system` | System | existing |
| `team`, `testimonials` | Team, Testimonials | core, unchanged |

No "Directory" category is used: the directory list patterns are hidden and sit in Lists, so registering an empty category would only add a label to the inserter.

Duplicates stay in the same category, so the inserter shows them together. Merges are still listed in section 5 for the owner to decide.

Apply order on staging: (1) deploy `site.php`, so the new labels exist; (2) run the TSV with `rename-titles-staging.sh apply`. A Categories line that names an unregistered slug would show the raw slug, so the order matters.

## 7. Kits labels on staging (9 Dec 2026)

Staging still registers `kits-components` ("Kits: Components"), `kits-lists` ("Kits: Lists") and `kits-pages` ("Kits: Pages") from the theme's `inc/blocks.php`. Kits Core is not coming back, so these labels are changed here in the theme, slugs kept:

| Slug | Label before | Label now |
|---|---|---|
| `kits-components` | Kits: Components | Building blocks |
| `kits-lists` | Kits: Lists | Lists |
| `kits-pages` | Kits: Pages | Starter pages |

The repo copy of `inc/blocks.php` has only the first two lines; staging has all three. `relabel-kits-categories-staging.sh` treats the pages line as optional. After section 6 is applied, no pattern uses these three slugs, so the labels only matter for any pattern added later.

Apply order on staging:
1. `sh tools/patterns/relabel-kits-categories-staging.sh apply <THEME_DIR>` (anchored, backup in `$HOME/aw-kits-labels-<STAMP>/`; rollback printed on success).
2. Deploy `site.php` (new labels and the six new categories).
3. `sh tools/patterns/rename-titles-staging.sh apply <THEME_DIR> docs/pattern-categories-2026-12-09.tsv` (97 rows; backup in `$HOME/aw-pattern-names-<STAMP>/`).
4. Check the Patterns screen: no "Kits:" label, and the aw-* labels read Campaign, Home, Cards, Lists, Hero, Help, News & library, Starter pages, Header & footer, Sections.

The TSV's `aw-pair` row no longer changes Inserter; staging already has `Inserter: no`.
