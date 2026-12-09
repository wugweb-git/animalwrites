# Hard-coded content inventory, 9 Dec 2026 (rev 2: staging's live files)

Read-only. Nothing changed on prod or staging. Goal: find copy that lives in theme and plugin code where an editor cannot change it, and say where each piece should live and which copy wins when two exist.

Rev 1 was built from the repo. This rev uses staging's live files (the owner's copy, taken into `docs/staging-live/live.tgz`, not committed). Line numbers are from the live files.

## Source and coverage

- **Live theme:** `themes/kits-by-wugweb/` at the theme root (575 files). The repo's `assets/site/` folder is an older snapshot of the same layer: 113 of its files differ from live. Do not use it as the source.
- **Live mu-plugins:** `animalwrites-directoryweb`, `kits-core`, `sourceweb`, `planweb`, `mailweb`, `rankweb`, `insightweb`. Read by grep for visible copy only.
- **Read in full:** `includes/campaign-tools.php` (1,611 lines), `content/sections.php` (400 lines).
- **Scanned, not read in full:** the 382 text nodes in live `patterns/`, `parts/`, `templates/`; `content/*.php` and `includes/*.php` by grep; `blocks/*/render.php` by grep for copy.
- **Database copies:** checked on staging with read-only queries (`wp_posts`, `wp_options`, `wp_navigation`). Matches are listed per item.
- **Excluded:** front-page items, per the owner's decision (Home becomes page 57 content; Boy 1 builds it). See the section "Excluded: front page".

## Corrections to rev 1

1. **wp_block 12750 is not a copy of the "Need help now" text.** Its content is `<!-- wp:pattern {"slug":"animal-writes/help-now"} /-->`. It is a pointer to the theme pattern, so the theme file is the only copy of the words. Editing 12750 changes nothing. (Rev 1 said it was a duplicate; that was wrong.)
2. **The footer is a block, not a part.** `parts/footer.html` renders `wp:kits/footer`, which renders the pattern `kits-by-wugweb/footer-blocks` (set in `blocks/footer/render.php:9`).
3. **The header navigation is inline in the part.** `parts/header.html` holds twelve `navigation-link` items as markup. `wp_navigation` post 35150 is empty (22 bytes), so the nav has no database copy.

## Which copy wins: the rule used below

- A **database copy** that an editor can change (post content, campaign meta, term description, option) wins over a **code default**. The code default stays only as a fallback.
- A **theme pattern or part** that is the only copy stays as the source until it is moved; move it to a DB field or a synced pattern in one step, not by copying.
- **UI labels** (buttons, form labels, error messages, empty-state words) stay in code. They are structural and translated.
- **Facts that change** (dates, counts, hearing dates, helpline numbers, case numbers) belong in the database, never in code.

## Top 20 (front page excluded)

Rank = visibility × how often it changes. "DB copy" = a copy in the database; "code copy" = another copy in theme or plugin code.

| # | Live file:line | Content | Shown on | Changes | Proposed home | Duplicate of | Copy that wins |
|---|---|---|---|---|---|---|---|
| 1 | `patterns/footer-blocks.php:24, 28, 63, 93, 97, 147, 169` | Tagline, `contact@animalwrites.in`, "Find helplines near you", footer links (Volunteer, Campaigns…), "© 2026 Animal Writes", "Powered by Wugweb" | every page | the year yearly; links rarely | footer links → `wp_navigation` (Site Editor); email and tagline → an options field; year computed in code | no DB copy (navigation is empty); helplines also in `blocks/help/render.php` (item 3) | the options field once created; until then, this file |
| 2 | `parts/header.html` (twelve `navigation-link` items: Directory, Campaigns, News, Library, Media & PR, Opportunities, Get help, Resources, About, Volunteer, Contact, Search) | Header menu labels and URLs | every page | rare | `wp_navigation` | none | `wp_navigation` once created |
| 3 | `blocks/help/render.php:16-19` | Helpline cards: "Emergency" 112, "Mobile vet" 1962, "Animal Welfare Board of India" 0129-2555700, with notes | every page where the help block sits | low, but the numbers must be right | options field (national numbers); the block reads it | `mu-plugins/animalwrites-directoryweb/includes/district-helplines.php:174` ("call 112 first"); `content/block-states.php:220-222` is a demo and stays; DB option `aw_district_helplines` holds district numbers | the options field; district numbers stay in `aw_district_helplines` |
| 4 | `parts/newsletter.html:2` (block attributes: "Get Animal Writes updates", "News, important developments and practical guides — no spam.") | Newsletter band heading and line | every page | rare | block attributes are editable in the Site Editor; keep | `patterns/take-part-cards.php:57` repeats the line (Home band: front-page item) | `parts/newsletter.html`; the Home copy should drop its own line |
| 5 | `includes/campaign-tools.php:1019-1029` (`aw_side_default_card`): "Help for India's animals, in one place.", "Helplines, vets and rescue groups near you, and the law in plain words.", button "Find help", image attachment 8747 (line 1022) | Sidebar card when no campaign is open | every page with the sidebar, while no campaign is open | low; the code's own comment (line 1017) says the words come from the pattern | the card's words → the `aw-default-card` pattern or a DB option; the image → a Site Editor image | `patterns/aw-default-card.php:20-24` (same words; front-page item) and `patterns/hero.php:20, 24` | the pattern copy; the code should call it, not repeat it |
| 6 | `includes/campaign-tools.php:346-395` (lab branch) and `:396-449` (default letter tool): "Choose your grounds", "Sign it", "Check and send", "Send with Gmail", "Email app", "Copy letter", "Did you send it?" (385, 438), "Thank you. Your objection is on its way to **CCSEA**." (391, 444) | Letter tool on every campaign page | every campaign page, all of the action period | high during an action | UI labels stay in code; the "Thank you … CCSEA" line → a campaign field (default CCSEA) so other campaigns can say their own | none verified: campaign 13848 has no "Your objection is on its way" line and no "Share this page" text (checked on staging) | the code labels; the thank-you line from the campaign, when set |
| 7 | `includes/campaign-tools.php:49-52, 339, 672, 1042, 1063`: the slug `lab-animals-rules-2026` checked in five places (a page-specific fork in shared code); `patterns/campaign-lab-rules-2026.php` ("Title: Lab rules campaign page (copy of campaign 13848)") | Lab rules campaign page | the lab page; decision pending | high (decision awaited) | the campaign's content in the database; the fork → one campaign setting (`aw_campaign_frozen`), not a slug check; the pattern retired once the page reads from the DB (owner decides; the page was kept frozen on 2 Nov) | DB: campaign 13848 post content (the full copy) | campaign 13848 (DB) wins; the pattern is a copy of it |
| 8 | `includes/campaign-tools.php:587` (band defaults: "Send your objection", "Read what the rules say"), `:598-603` ("Latest campaign", "Objections closed on …", "See what happens next and read the rules.", "What happens next"), `:560, 572-576` (phone bar: "Send your objection", "%d day to go", "Last day today") | Campaign band (home) and phone bar (every campaign) | every campaign page; the band on Home | medium | campaign meta or shortcode attributes in the campaign's content (DB); the code words stay as the fallback | not yet checked per campaign: whether campaign content sets these attributes | the campaign's own attributes once set; code default until then |
| 9 | `includes/campaign-tools.php:1401-1448` (share kit: "Share this page" at 1423; heading and line from block attributes at 1440-1446) | Share section, every campaign and Home | every campaign page | low | button label stays in code; heading and line are block attributes (already) | DB: campaigns 23225 and 38079 each contain a static "Share this page" (checked on staging); the block is dynamic, so the static copies go stale | the block and the code label; remove the static copies from campaign content |
| 10 | `includes/campaign-tools.php:1385-1389` (`aw_follow_accounts`): Instagram, Threads, X, Facebook, LinkedIn URLs | "Follow us" on every share section | every campaign page, Home | rare (new accounts) | the DB option `aw_elsewhere` already holds the same five; code keeps only the fallback | DB: option `aw_elsewhere` (same URLs) | `aw_elsewhere` (DB) |
| 11 | `content/sections.php:14-19` (`AW_SECTION_DESC`: one line per section; line 19 is marked "OWNER to approve") | Archive band line for news, legal, guides, campaigns, opportunities, organisations | every archive page | low | term description (DB) first, then this table as fallback (the code already does this, line 111) | `mu-plugins/animalwrites-directoryweb/includes/copy.php:40` repeats the organisations line | the term description (DB), then `AW_SECTION_DESC`; remove the copy in `copy.php` |
| 12 | `content/hubs.php:488` (empty states: "No stories…", "No updates match…", "No guides match…", "No open opportunities…", "No organisations match…", "No coverage yet…"), `:509` ("More campaigns for animals"), `:541` ("Also useful"), `:546` ("Bring a campaign to Animal Writes…") | Hub and archive empty states and CTAs | hub pages | low | empty states stay in code (structural); CTAs → options | `patterns/hub-press.php:41` repeats "No coverage yet." | the code (one copy: drop the pattern's copy) |
| 13 | Find help UI in three places: `content/sections.php:340-398` (`aw_find_help`), `mu-plugins/animalwrites-directoryweb/includes/directoryweb-find-help.php:68-109` and `includes/find-help.php:338-350` ("Find help near you", "All states and districts", "Animal welfare organisations, Gaushalas and government…", "Search", "Use my location", "Claim or update your listing", "Browse all states") | Directory search bar and the states list | Directory and archive pages; Home (front-page use excluded) | medium | one implementation: the mu-plugin (Directory owner); the theme shortcode calls it | DB: page 28162 "Help an animal now" (title checked on staging); the earlier scan found matching section text there | the mu-plugin; remove the theme copy and the static copy in 28162 |
| 14 | `mu-plugins/animalwrites-directoryweb/includes/district-helplines.php:94-174` ("Emergency", "All numbers", "An animal in danger right now: call 112 first.", source notes) | District helpline cards on Directory pages | every Directory place page | low (text); the data changes often | the data is already in DB option `aw_district_helplines` (234 entries); the code strings stay | DB: option `aw_district_helplines` (234 entries, checked on staging) | DB for numbers; code for the labels |
| 15 | `patterns/rabies-card.php:25` ("Wash it under running water with soap for 15 minutes, then go to a hospital the same day…"), `patterns/banner-rabies.php` | Rabies first-aid card | rabies campaign page; card placement not verified | low; medical, needs a review date | guide post 125 (DB), linked from the card | DB: guide post 125 ("Rabies facts from the WHO: how it spreads and how to prevent it") and campaign 31896 ("Rabies is 100% preventable: First aid…") cover the same advice (titles checked on staging; wording not compared) | the guide post (DB); the card links to it |
| 16 | `includes/campaign-tools.php:103, 552, 869` (outcome labels: Pending, Achieved, Partially achieved, Not achieved, Inconclusive; "Outcome:") | Outcome line in a closed campaign | closed campaign pages | rare | keep in code (an enum with fixed labels) | none | code |
| 17 | `includes/campaign-tools.php:998-1004` ("Decision awaited", "What happens next", "Get the decision first", "Take part", "Current campaign", "%d days left") | Sidebar campaign card | every page while a campaign is open | medium | labels stay in code; the state and the decision come from the campaign's DB state | `patterns/campaign-lab-rules-2026.php:18` repeats "Decision awaited · letters still going in" | code labels; status from the DB |
| 18 | `includes/campaign-tools.php:301, 304` (letter defaults "Sir/Madam," and "Yours faithfully,") | Letter salutation and sign-off | every campaign letter | rare | keep as defaults; the campaign sets its own | none | the campaign's attributes; default in code |
| 19 | `content/sections.php:129-131` (campaign archive tiles: three hard-coded `/wp-content/uploads/2026/10/aw1-*.jpeg`) | Archive image tiles for the campaigns archive | campaigns archive | low | the campaign's own featured images instead of fixed upload paths | none | the featured image; remove the fixed paths |
| 20 | `includes/campaign-tools.php:1022` (attachment 8747) and DB option `aw_default_share_image` (set on staging; a 6-character string, value not recorded here) | Default sidebar image and default share image | sidebar, link previews | rare | one default-image setting (options) | `aw_default_share_image` may name a different image from 8747 (not compared) | confirm with owner which image is the default; then one setting |

Admin copy (`includes/campaign-tools.php:802-894`: box titles, field labels, "How this campaign works") is not visible to readers and is left out of the ranking.

## Notes

- **Duplicated copy in more than one file:** "Find help near you" (item 13 and the excluded front-page pattern) and "Help for India's animals, in one place." (item 5 and the excluded pattern and hero) each exist in several files. Each needs one owner.
- **The lab page (item 7) is frozen on purpose** (owner, 2 Nov 2026). Moving it to the database is a decision for the owner, not a cleanup.
- **Stored copies that will drift:** static "Share this page" text in campaigns 23225 and 38079 (checked on staging). Remove it when the dynamic block is used.
- **Helpline numbers** (112, 1962, 0129-2555700) appear in several places: `blocks/help/render.php`, the excluded `help-now` pattern, `block-states.php` (demo) and `district-helplines.php`. One options field should feed the first two.

## Excluded: front page (Boy 1)

Per the owner's decision, these are listed, not planned: `templates/front-page.html` and its patterns: `home-hero-default` and `hero` (H1 "Help for India's animals, in one place."), `help-now` (wp_block 12750 is a pointer to it), `find-help`, `people-row`, `aw-pair` (Supreme Court card), `whats-happening`, `learn`, `animal-law`, `take-part` and `take-part-cards` (the newsletter line, item 4), `aw1-story` ("2.5 lakh", "10,000+", dates 1 Nov to 2 Dec 2025; the same figures are in campaign 8 and page 57), `home-share`, the FAQ band, and the Home campaign line in `includes/home.php:142` ("Need help for an animal now?"). Page 57 holds the Home copy in the database; the front page renders the patterns, so Boy 1's work decides the single source.

## Known theme changes outside this inventory

Boy 2 (press work): `content/bindings.php` has four `press_*` cases on branch `claude/campaign-templates-8f3b23` (21d732a1), not yet applied on staging. `site.php` has a new require for `robots-tags.php`, applied on staging. Neither is copied by the prod-to-staging sync, which moves database rows only.

## Owner decisions needed

1. Lab page (item 7): keep the frozen pattern until the action closes, or move the page to the database now.
2. Whether the campaign "Thank you … CCSEA" line becomes a campaign field (item 6).
3. The default sidebar image (items 5 and 20): attachment 8747 or the value in option `aw_default_share_image`.
4. Where the helpline numbers live (item 3): one options field for all.
5. Whether the Directory's find-help code (item 13) is the one implementation.
