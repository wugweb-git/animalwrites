# Hard-coded content inventory, 9 Dec 2026

Read-only. Nothing changed on prod or staging. Goal: find the copy that lives in theme and plugin files, where an editor cannot change it in wp-admin, and propose a home for each piece.

## Scope and method, and what is not covered

- **Theme read from the repo** (`themes/kits-by-wugweb/assets/site/`: templates, parts, patterns, content, includes, campaign). Scanned with a script for text between tags in `patterns/*.php`, `parts/*.html`, `templates/*.html`, and a grep for visible copy in PHP (`<h1>` to `<span>`, `'<p>…'`, phone numbers, dates, counts). About 170 text nodes in patterns, 44 in parts, 3 in templates. Hand-read: the Home hero and help pattern, the footer, the campaign banners, `includes/home.php`, `content/hubs.php`, `content/pages.php`, `includes/item-head.php`, `content/hub-blocks.php`, `content/law-links.php`.
- **Staging's live theme differs from the repo.** Staging has 609 files in `kits-by-wugweb`, the repo has 304. 532 files exist only on staging and 42 have the same path with different content (including `parts/footer.html`, `parts/header.html`, `functions.php`, `patterns/card-*.php`). Staging's `templates/front-page.html` (34 lines, 9 patterns) is not the repo's copy. This inventory uses the repo as the source, with file:line from the repo. Lines on staging may differ. The staging copies need a separate read before any change.
- **Known theme changes outside this inventory (from Boy 2, press work):** `content/bindings.php` has four new `press_*` cases and type-map lines on branch `claude/campaign-templates-8f3b23` (21d732a1), not yet applied on staging. `site.php` has a new require for `robots-tags.php` (tag pagination and `?sort=` noindex), applied on staging. Neither is copied by the prod-to-staging sync, which moves database rows only.
- **mu-plugins `animalwrites-*` are not in the repo.** They were read on staging by grep for visible copy: directoryweb (district helplines, find help, local cards, pin lookup), planweb (admin only; excluded), mailweb (admin/email; excluded), sourceweb (admin; excluded).
- **theme.json:** checked for text strings. None found outside settings keys.
- **Not covered:** `includes/campaign-tools.php` (large, mostly code comments and attributes; visible copy in it was not enumerated line by line), `content/sections.php`, `content/systems.php`, `content/bindings.php`, the campaign CSS/JS. These should be read before a full plan.

## Front page: templates/front-page.html (list only, not planned; Boy 1 owns it)

Staging's live `front-page.html` = `animal-writes/home-hero` + 9 patterns: `help-now`, `find-help`, `people-row`, `aw-pair`, `whats-happening`, `learn`, `animal-law`, `take-part`, `aw1-story`, plus an FAQ block and `home-share`. It has **no `wp:post-content`**. Page 57 is the static front page (`show_on_front` = page, `page_on_front` = 57), so the front page renders from these patterns, not from post 57's content. **Consequence:** the Home-only sync (page 57 post content) changes the database, but the visible front page is built from theme patterns. Check this on staging before relying on the Home sync to change what visitors see.

## Ranked inventory (top 20)

Rank = visibility × how often it changes. Visibility: every page (footer, header) > front page > campaign pages > hubs > single pages. "Synced" = already in the database and editable.

| # | file:line (repo) | content | shown on | changes | proposed home | synced? |
|---|---|---|---|---|---|---|
| 1 | `parts/footer.html:12-14` | Helplines **112** and **1962** with labels; "Find helplines near you" | every page | rare, but the numbers must be right | SCF options page (helpline numbers, one place) | no |
| 2 | `parts/footer.html:4-31` | Footer nav and labels: Directory, News, Resources, Library, FAQ, Claim your listing, Opportunities, Adoption, Campaigns, About, Media & PR, Contact, Register as Volunteer, Legal & Trust, Editorial Policy, Corrections, Privacy, Terms, Disclaimer; `contact@animalwrites.in` | every page | rare | WordPress navigation (`wp_navigation`), edited in the Site Editor | no |
| 3 | `parts/footer.html:32-35` | "© 2026 Animal Writes", "Made with … for India's animals", "Powered by Wugweb" | every page | yearly (the year is typed) | copyright year computed in code (`date('Y')`); the tagline stays in code | no |
| 4 | `parts/header.html:4-8` | "Search", "Contact us" | every page | rare | keep in code (structural) | no |
| 5 | `patterns/help-now.php:19-37` | "Animal in trouble?", "Emergency … 112", "Mobile vet", "Cruelty complaints", "Report cruelty", "Find a vet", "Find an organisation" (7 tiles) | front page (via template) | low-medium | **already a DB block: wp_block 12750 "Need help now"** on staging Home. Two copies exist; pick one (see notes) | partly (12750) |
| 6 | `patterns/home-hero-default.php:17-36` | H1 "Help for India's animals, in one place.", lede with `{{count}}` `{{states}}` placeholders, buttons "Emergency · 112", "Animal helpline · 1962", "Mobile vet units", `{{ribbon}}` | front page | low (counts are live) | counts stay computed; H1 and buttons → SCF field on Home or the Home page content | no |
| 7 | `includes/home.php:284` | "Need help for an animal now? **Find help near you**" (hard-coded paragraph in Home campaign band) | front page | low | SCF field on the campaign band, or keep (helper copy) | no |
| 8 | `patterns/find-help.php` + mu-plugin `directoryweb/includes/find-help.php:338-350` | "Find help near you", "Animal welfare organisations, Gaushalas and government…", "All states and districts" | front page; /directory/ | low | the Home section copy lives in post 57 on staging; the mu-plugin copy is structural → keep in code, move the lede to a field | partly (Home post 57 has the section) |
| 9 | mu-plugin `directoryweb/includes/district-helplines.php:174` | "An animal in danger right now: call 112 first." and the district helpline list (lines 94-153) | Directory pages | low | SCF options (helpline data) | no |
| 10 | `patterns/aw1-story.php:25-112` | Community dogs story: "2.5 lakh letters", "10,000+ citizens", "50+ cities", timeline dates 1 Nov 2025 … 2 Dec 2025 | front page (`aw1-story`), campaign page | low-medium (counts change) | campaign post content / `aw_campaign_metric` (the counter already exists in DB) | no |
| 11 | `patterns/banner-supreme-court.php:21-33` | "SMWP (C) 5/2025", "Next hearing: order awaited", "The next hearing was set in the judgment of 19 May 2026 (para 114)…", "Court No. 2" | front page, campaign | **high** (litigation changes) | campaign meta: `aw_camp_status` / outcome fields (DB), not the pattern | no |
| 12 | `patterns/banner-lab-rules.php:21-57` | Lab rules banner: "Labs could soon approve their own animal experiments", draft rules text, "Objections … have closed", image URLs under `/wp-content/uploads/2026/11/` | front page, campaign 13848 | **high** (decision awaited) | campaign 13848 meta and post (already a DB campaign); remove the pattern copy once Home reads the DB | partly (campaign 13848 exists) |
| 13 | `patterns/banner-diwali.php:21-49` | "8 Nov 2026", "Diwali is loud…", "Diwali has passed…", "Who to call" | front page (seasonal) | seasonal, then stale | campaign post (DB); retire after the season | no |
| 14 | `patterns/banner-community-dogs.php:20-24` | "India Writes for Its Community Dogs", "29 November 2025", "7 Nov 2025 removal order", campaign lede | campaign page, front page | low (closed campaign) | campaign meta (DB) | partly (campaign exists) |
| 15 | `patterns/campaign.php:16-38` | Campaign template copy: "How to take part", "Write your letter", "Post it… Speed Post", "Count it", "Letter templates", "Questions", "Add a question" | every campaign page | low, same for all campaigns | keep in code (structural); the campaign-specific lines in DB | no |
| 16 | `patterns/rabies-card.php:19`, `patterns/banner-rabies.php:21-28` | Rabies first aid: "Wash it under running water with soap for 15 minutes…", "Rabies injection: timing and cost", "Stop rabies. It's preventable." | front page, rabies campaign | low (medical guidance; review date) | a guide post (editorial, dated), linked from the card | no |
| 17 | `patterns/latest.php:18-33`, `learn.php:18-20`, `whats-happening.php:18-20`, `animal-law.php:18-20` | Home section heads: "Latest news", "Guides", "The law, in plain words", "What's happening for animals across India…", "All news/guides/law" | front page | low | keep in code (structural section heads); or SCF on the section | no |
| 18 | `parts/newsletter.html:3-4` and `patterns/take-part-cards.php:21-22` | "Get Animal Writes updates", "News, important developments and practical guides — no spam." (**the same copy in two files**) | every page (newsletter part) | rare | one source: newsletter part only | no |
| 19 | `patterns/take-part-covers.php:17,27,32`, `patterns/volunteer-banner.php:20-24` | "Volunteer … Register as a volunteer", "Run an organisation? Claim your listing. Keep phone, hours and services updated. Free." | front page | low | SCF options or CTA block (DB) | no |
| 20 | `content/hubs.php:537-543`, `content/hubs.php:561, 596, 601` | Empty states ("No stories in this category yet.", "No open opportunities…", "No organisations match…"); "More campaigns for animals"; "Also useful"; "Bring a campaign to Animal Writes…" | hub pages | low | empty states: keep in code (structural); the CTA copy → SCF options | no |

Also noted, lower in the list: `templates/single.html:4` "Apply" (opportunity apply button), `templates/404.html` and `category.html` (shortcodes, structural), `patterns/hub-press.php:17-18` ("No coverage yet. Written about Animal Writes? Send us the link."), mu-plugin `local-cards.php:60-62` and `directoryweb-local-card.php:50-81` ("Volunteer near you", contact buttons), `pin-lookup.php:131` ("PIN code"), mu-plugin `sources` and `district-helplines` chips. All structural; keep in code unless the owner wants them editable.

## Notes for the owner

1. **Two "Need help now" sections.** wp_block 12750 (synced, DB) and the theme pattern `help-now` (front-page template) carry the same band. Staging's Home post 57 has the block, but the front page template renders the pattern. Decide which one is live before editing either. Changing 12750 also changes Help (see the earlier Home note).
2. **Front page source of truth.** The front-page template renders theme patterns, not page 57's content. Any editor change in page 57 is invisible on the front page today. This is the root cause of most "I can't change it" cases on Home.
3. **Helpline numbers (112, 1962)** appear in the footer, the Home hero, the help band, the district helplines and the find-help copy. One options field would cover all of them.
4. **Staging theme differs from the repo** (see scope). Re-run this inventory against staging's live files before planning changes.

## Pattern rules that limit the proposed homes (wp-block-themes, wp-patterns)

- **Pattern files run PHP once, at registration, not at render** (wp-patterns guardrail 3). Any `{{count}}`, `{{states}}` or `{{ribbon}}` placeholder in `home-hero-default.php` and any `date(...)` or `get_posts()` in a pattern is filled when the pattern is registered, so it is not live. Values that must stay current (counts, campaign dates, hearing dates) belong in the database (campaign meta, options, Query Loop), not in a pattern file.
- **Patterns are block markup only** (guardrail 1). Copy inside `<p>` or `<span>` tags written by hand in a pattern is static. The only editor-facing homes for it are block attributes, a synced pattern (`wp_block`), or a template part. This is why items 5, 12 and 18 go to synced blocks or the DB, not to a new pattern.
- **Templates reference patterns** (wp-block-themes, templates/patterns). `templates/front-page.html` is a list of `wp:pattern` slugs, so the front-page order and content come from the theme, which matches the finding in note 2.
- **Parts are not nested** (wp-block-themes). The footer and newsletter are single-level template parts, so a footer change applies to every page with no per-page copy.
- **Preset slugs and text domain:** the copy in patterns uses no preset slugs that were checked against `theme.json` in this inventory. Re-check before moving any item into a pattern.
- **Not verified:** the staging copies of these patterns and parts, which may differ from the repo (see scope).

## Proposed order (for the owner to decide; not planned here)

1. Helpline numbers and the footer nav into one options page and the Site Editor navigation (items 1, 2, 3, 18). Highest visibility, low risk.
2. Campaign copy that changes (items 10–14) into campaign meta/posts, starting with the Supreme Court banner (11), which changes most.
3. Decide the front-page source of truth (notes 1–2), then move Home copy (items 5–8, 19) to one place. Boy 1 is planning the front page; do not start this before that plan exists.
4. Structural copy (items 4, 15, 17, 20) stays in code unless the owner asks for it to be editable.
