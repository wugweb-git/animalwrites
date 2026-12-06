# DO NOW — the complete list. Everything is decided. (Cowork, 6 Dec 2026)
Owner: *"please get all things done."* **No questions outstanding. Work top to bottom, report once at the end in `from-cc.md`. If one item fails, park it with the reason and finish the rest.**

**Do NOT rebase or ship Cowork's commit `2d680103` whole** — you have already shipped your own accordion and the images, and five of its seven files are superseded.

## A. Theme — cherry-pick two files from `2d680103`, then the four edits below
1. **`assets/site/includes/item-head.php`** — Sources block on campaigns: `aw_camp_sources_here()`, the `'campaign'` kind, and the `the_content` lift of an H2 "Sources" plus its list. Campaigns deliberately NOT added to `AW_ITEM_TYPES`. `php -l` already passed.
2. **`assets/site/css/aw-single.css`** — the ↗ on external links in a lifted Sources list. **Apply the same one-liner to `aw-single.min.css` by hand.**
3. **FAQ question size (owner: h4 is right).** In `b3a529033f-*.css`, the broad rule forcing `h3` to `--kit-type-h3 !important` catches `.kit-faq-q`. **Add `.kit-faq-q` to that rule's `:not(:where(…))` exclusion** so the FAQ takes the `--kit-type-h4` its own component already declares. Measured effect: 20.96px → 17.48px.
4. **Campaign-brand the buttons (owner overruled the alternative).** One rule: `.aw-camp { --kit-btn-brand-bg: var(--camp-primary); --kit-btn-brand-fg: var(--camp-primary-ink); }`. Applies to **all campaigns**.
5. **Share band:** `aw-camp-end` / `aw-camp-share-kit` background `--kit-color-ink` → `var(--camp-dark, var(--kit-color-ink))`.
6. **After 4 and 5, check white-on-brand contrast per campaign** — animal rights `#1f5f4a` is 7.5:1; confirm lab crimson, SC plum and Diwali ochre. **Under 4.5:1, set that campaign's `--kit-btn-brand-fg`, do not change the palette.**
**Then deploy, and confirm the hashed CSS bundle is rebuilt.**

## B. Content on `/campaigns/animal-rights-india/`
7. **Trim steps 5 and 6.** Step 5 keeps *"Give a written complaint at the police station and keep a copy. Ask for it to be registered as an FIR."* — delete the sentences about s.173(4), the Superintendent and s.175(3). Step 6 keeps *"Keep a copy of every complaint, the FIR or the receipt, and a note of whom you spoke to, on which date, and what they said."* — delete the sentence about AWBI and the district SPCA. **The ladder carries both. No new words.**
8. **Who to call — table keeps only rows with a number**, in this order: **112** · **1962** · **cruelty** (112 · AWBI 0129-2555700, Mon-Fri 9:00-5:30) · **owls and wildlife** (1926 · WCCB). **Delete** the "Vets, rescue groups and animal ambulances" row (the four buttons say it) and the **"Birds"** row (move that link in with the buttons). **Delete the words "(buttons below)".** Keep "What 1962 is and where it runs"; **drop the second footer link**.
9. **Delete the "Related campaigns" block and the `--related` slot.** 0 of 5 other campaigns have one.
10. **Add the "Item: sources" block** to `--updates`, leaving the existing `<h2>Sources</h2>` and list in place — item 1 lifts them in. **Then the same on the lab campaign.**

## C. The other campaigns
12. **FAQ accordion on `/campaigns/rabies-awareness-india/` and `/campaigns/diwali/`** — same converter, dry run first, **text word for word**.
13. **Related cards → a post-template query** on the lab page (items 427-428). Safe now: the thumbnail anchor fix is live.

## The structural rule — RELAXED by the owner, 6 Dec 2026
**The owner has lifted the hard constraint: a new pattern, a new slot name or a deviation from the campaign structure IS allowed — but it is PROPOSED TO THE OWNER FIRST, never invented in passing.**

- **Default is still the family**, because it is the cheapest thing that works: slots `--hero · --context · --why-it-matters · --how-to-help · --news · --library · --faq · --updates`; existing components (`aw-camp-section`, `aw-camp-grid`, `aw-camp-card` + `card-ico`, `aw-camp-steps`, `aw-camp-ladder`/`tier`, `aw-camp-split` + `art`, `aw-camp-row`/`row-q`, `aw-camp-docs-q`, `aw-camp-share-kit`, `aw-camp-end`, `kit-faq`, `kit-action-card`, `kit-photo-card`); surface alternation and `--kit-space-section` as the family writes them.
- **When something genuinely needs a new class, a new slot or a different structure: stop and ask the owner, in one line, with what it is and where it goes.** Do not build it while the question is open, and do not quietly use an existing component in a way it was not built for instead.
- **Say what it costs.** A new slot means per-slot CSS has to be written for it. A new class means one more thing to keep in step across six campaigns. The owner can weigh that in a sentence; they cannot weigh it if it is not said.
- **Deleting still needs no permission** — removing what duplicates or what only this page has brings it closer to the other five.
- **One thing stays fixed unless the owner reopens it: no date furniture on this page** — no `kit-datecard`, no `kit-dateline`, no countdown (owner, 3 Dec: it behaves like a landing page, not an event).
- **When in doubt and it is not worth asking, match `/campaigns/lab-animals-rules-2026/`.**

## Verify at the end, in one report
`kit-faq-btn` 6 and collapsed on all three campaigns · FAQ question ~17.5px · `FAQPage` 1 with the same `Question` count as before on each · slots 6 · no "Related campaigns" · table 4 rows · `aw-sources` present on animal rights and lab · brand buttons and share band in campaign colour on all six campaigns, each pairing ≥4.5:1 · `/news/` thumbnails visible · campaign news two columns ≥768px.

---
# ROUND 2 — three things on this page, from the owner looking at it live (6 Dec 2026)

## 14. The "Who to call" table is unstyled. My CSS never shipped.
**Confirmed: `grep 'aw-camp .wp-block-table'` on the deployed `campaign.css` returns 0.** The table rules were in the part of Cowork's commit that was superseded. **Add this to `campaign.css`:**
```css
/* Campaign tables: the theme already styles .wp-block-table (kit.css 559-570). These add only what a campaign needs —
   the head in the campaign colour, the card containment every other block on the page has, and a number that never
   breaks mid-digit. */
.aw-camp .wp-block-table { border: var(--kit-border-width) solid var(--kit-color-line); border-radius: var(--kit-radius-card); overflow: hidden; }
.aw-camp .wp-block-table table thead th { background: color-mix(in srgb, var(--camp-mark) 10%, var(--kit-color-surface)); border-bottom-color: var(--camp-mark); }
.aw-camp .wp-block-table table tr:last-child :is(td, th) { border-bottom: 0; }
.aw-camp .wp-block-table td:first-child { white-space: nowrap; font-weight: var(--kit-weight-strong); }
@media (max-width: 600px) { .aw-camp .wp-block-table td:first-child { white-space: normal; } }
.aw-camp .wp-block-table a[href^="tel:"] { display: inline-block; min-height: var(--kit-size-target); line-height: var(--kit-size-target); text-decoration-thickness: var(--kit-underline-thickness-strong); }
.aw-camp .aw-camp-section > .wp-block-buttons { justify-content: flex-start; }
```
**Also still missing from the deployed file (items 585-587): the brand-button token rule and the share band.** Add both:
```css
.aw-camp { --kit-btn-brand-bg: var(--camp-primary); --kit-btn-brand-fg: var(--camp-primary-ink); }
.aw-camp :is(.aw-camp-end, .aw-camp-share-kit) { background-color: var(--camp-dark, var(--kit-color-ink)); }
```

## 15. The Sources list cites Animal Writes as a source. It must not.
**Owner is right.** The block renders correctly — `aw-sources`, `aw-sources-refs`, `is-style-kits-sources` — **the fault is the content it lifts.** Three of the five entries read *"Animal cruelty law in India (Animal Writes: PCA Act section 11…)"*, *"How to report animal cruelty (Animal Writes: BNSS sections 173 and 175)"*, *"Who regulates animal welfare in India (Animal Writes)"*. **We are citing ourselves. Our own pages are related reading, not sources.**
**Rewrite the list to name the primary source, linking to our Library copy where we hold one and to the original otherwise. The two UN entries are already correct and show the pattern:**
- **Prevention of Cruelty to Animals Act, 1960** — sections 3 and 11 *(link: our Library copy)*
- **Bharatiya Nyaya Sanhita, 2023** — section 325 *(Library copy)*
- **Bharatiya Nagarik Suraksha Sanhita, 2023** — sections 173 and 175 *(Library copy)*
- **Constitution of India** — Article 51A(g) *(original)*
- **Animal Welfare Board of India v. A. Nagaraja**, Supreme Court, 7 May 2014 *(Library copy)*
- **Universal Declaration of Human Rights**, United Nations, 10 Dec 1948 *(keep as is)*
**Keep the links to our own guides where they are useful — but in the body or `--updates`, not in Sources.**

## 16 — CORRECTED. I was wrong: every source gets a favicon. Build it.
**My earlier claim that icons are profile-only was wrong, and the owner is right to reject it.** The icon does **not** come from the profile's structured rows — it comes from **`aw_favicon_url( $host )`**, a general host-keyed helper in `plugins/sourceweb/includes/attribution.php` (290) that is already used across the theme for any URL: `hub-blocks.php` 705, `also-reported.php` 34, InsightWeb's `referrer-icons.php`. **Nothing about it is profile-specific.**

**Implement it on the lifted Sources list, mirroring `also-reported.php` 33-37 exactly:**
In `aw_block_item_sources()`, after `do_blocks( $refs )` and before the markup is returned, run the refs HTML through a `DOMDocument` pass:
- for each `<li>`, take the **first `<a href>`**;
- `$host = function_exists('aw_host') ? aw_host($url) : wp_parse_url($url, PHP_URL_HOST);`
- `$icon = $host && function_exists('aw_favicon_url') ? aw_favicon_url($host) : '';`
- **prepend** to the `<li>`:
  `$icon ? '<img class="kit-src-icon aw-src-icon" src="…" alt="" width="16" height="16" loading="lazy" decoding="async">'` **else the letter fallback already in the codebase**: `'<span class="kit-src-icon kit-src-icon--letter aw-src-icon aw-src-icon--letter" aria-hidden="true">' . mb_strtoupper( mb_substr( $name, 0, 1 ) ) . '</span>'`
- **Every row gets a mark — favicon where the host resolves, initial letter where it does not. No row without one.**
- The classes are the ones the profile already uses, so **the existing CSS styles them with no new rules.**

**Apply it to the guide branch too** — guides lift the same way and have the same gap.

**Order with item 15:** rewrite the Sources content first (primary sources, external links, no "Animal Writes" as a source), then this — once the links point at `indiacode.nic.in`, `sci.gov.in`, `un.org`, `awbi.gov.in`, the favicons resolve and the list looks like the reference.

## Order for round 2: **14 (CSS) → 15 (Sources content) → 16 (favicons) → re-check.**

## 17. The share image on THIS page is still the old generic one. Fix it.
**`og:image` and `twitter:image` on `/campaigns/animal-rights-india/` both point at `2026/10/aw-category-street-dog-share-1080.jpg`** — a generic category image from before this page existed. **The owner supplied images; none of them is being used for the share card, which is the one image most people see before they ever reach the page.**
**I have cut one from the owner's hero photo and committed it: `image/ready/share-animal-rights-india-1200x628.webp`** — 1200 × 628 (1.91:1), 123 KB, cropped to keep the dog right of centre and the street open on the left so a platform's own text overlay has somewhere to sit.
**Import it and set `rank_math_facebook_image` / `rank_math_twitter_image` on post 38079.** Alt text: *A street dog resting on paving in the shade of a tree on an Indian street in morning light.*

## 18. Accounting for every file the owner sent — 8 of 10 now used
- **Used:** `Type1` → hero · `type2` → law art · `01`-`04` → the four bento tiers · `fad1d599` → the cover card · **the new 1200 × 628 crop → the share card (item 17).**
- **`614b009d` is byte-identical to `type2`.** Duplicate, nothing to use.
- **`e0697c68` and `fe4e05ab` are 2 × 2 contact sheets of the same four tiles** the owner already sent individually at full size. Nothing to use — the separate files are larger and better.
- **`d1228c3d` and `ef8f0fa1` are two more framings of the SAME subject as the cover card** (dog against a sunlit wall). **Held as spares, deliberately not placed:** three near-identical photographs of one dog in one band reads as a mistake, not a motif. **If the owner wants them used, the honest place is as a swap for the cover card, not as additions beside it.**

## 19. DEFECT: "Find help near you" uses Diwali's classes, and the stylesheet is not loaded
**`aw-festive-ico` ×4 and `aw-festive-tips` ×1 are in the markup of this page. `aw-festive.css` is NOT among the stylesheets this page loads** (it loads `campaign.css`, `campaign-record.css`, `aw-camp-marks.css`, `aw-camp-tokens.css`, `aw-share.css`). **So those five elements are rendering unstyled** — they were copied from the Diwali campaign, whose stylesheet does load there.
**Fix: replace them with the campaign-neutral equivalents** — `kit-ico` for the icons (already used beside them on this page) and a plain list or `aw-camp-note` for the tips. **Do not load `aw-festive.css` here** — it is Diwali's seasonal stylesheet and would bring its palette with it.

## 20. Section-by-section branding — what each one can take
All of these are `--camp-*` token work in `campaign.css`, no new components:
- **"Read the law" (`--library`)** — `kit-count` and `kit-more` carry the count and the "read more" link. **Brand the link and its arrow with `--camp-primary`.** Section stays `aw-camp-white`.
- **"In the news and guides" (`--news`)** — `kit-ed-head` and `kit-ed-more` ("All guides →"). **Brand `kit-ed-more` and its arrow with `--camp-primary`.** Section stays `aw-camp-grey`.
- **"Find help near you"** — after item 19, brand the icons with `--camp-primary` and the band with the campaign surface.
- **"Who to call"** — item 14 (table head tint, card containment, campaign buttons). **Still not deployed.**
- **"Sources"** — heading and the Editorial-policy / Report-a-mistake links take `--camp-primary`; favicons are item 16.
- **"Share this page"** — `aw-camp-tint aw-camp-open`; the band is item 14's `--camp-dark` rule. **Still not deployed.**
**One rule covers most of it:** `.aw-camp :is(.kit-more, .kit-ed-more, .aw-sources-links) a { color: var(--camp-primary); }` plus the icon colour. Propose anything beyond that to the owner first (the relaxed structural rule).

## 21. Photographs still wanted — the owner has offered more. Ask for these three.
1. **A second "Why it matters" cover card.** The three dog-against-a-wall frames are the same subject, so only one can be used. **Needed: a different subject entirely** — *"A photorealistic documentary photograph of two pairs of hands seen from above setting down a steel water bowl at the kerb of an Indian street in early morning, no faces visible, a dog approaching in soft focus behind. The subject sits in the lower half; the upper half is plain ground or wall so text can be laid over it. Muted colours, warm neutrals, deep forest green where a colour dominates. No faces, no logos, no readable text or signage, no emblem, no distressed animals. 1600 × 1200, 4:3 landscape."*
2. **"Find help near you"** (after item 19) — *"A photorealistic photograph of an ordinary Indian neighbourhood street seen slightly from above, early light, a few shopfronts and a tree, nobody identifiable. Calm and wide, with clear space in the upper half. No faces, no logos, no readable signage, no emblem. 1600 × 900."*
3. **"Read the law" band** — *"A photorealistic still-life of a stack of plain bound volumes on a stone ledge in side light, no titles or lettering visible on any spine, muted neutrals and deep green. Centred with generous margins. No faces, no logos, no readable text, no emblem. 1600 × 1200, 4:3."*

## 22. Cross-navigation block — it ALREADY exists. Do not build a new one.
**`animal-writes/item-more`, title "Item: more", is registered in `hub-blocks.php` and is in the inserter.** `aw_block_item_more()` renders *"up to two groups of three items (Library, Resources and News; a third, 'Guides on this', for hand-linked guides)"* as `<div class="aw-more">` with `aw-more-group` / `aw-more-head`, styled by `aw-single.css`. **That is the cross-nav the owner is describing, already built and already in the gallery.**
**Why it is not on the campaign pages: the same gate the Sources block had.** `aw_block_item_more()` opens with `if ( ! aw_item_here( $id ) ... )`, and campaigns are not in `AW_ITEM_TYPES`.
**Fix is the one already proven on Sources (now upstream):** let it through for campaigns — `if ( ! aw_item_here( $id ) && ! aw_camp_sources_here( $id ) )` — and give `aw_item_more_groups()` a campaign case that returns the groups a campaign should cross-link to (Library documents and Resources for its own topic). **One gate and one case; no new block, no new class, nothing added to the gallery.**
**Then place "Item: more" in `--updates` on every campaign**, which also replaces the hand-written "Related campaigns" that was deleted from the animal-rights page — this time maintained by a query rather than by hand.

## 23. Homepage hero — the block exists too
**`kits/hero` is a registered block** (`themes/kits-by-wugweb/blocks/hero/block.json`, title "Hero", category Design) and the homepage already renders `wp-block-kits-hero` ×2 plus `kit-hero` ×3. Its description states the intent plainly: *"height, colours, padding, border and shadow are block supports, so they are set in Styles (Blocks > Hero) for every hero, or on one hero in the editor."*
**So there is nothing to build for the homepage hero either — it is a block, in the gallery, with its own supports.** What the campaign pages use instead is a core `wp-block-cover` with `aw-camp-hero` on it, which is why the animal-rights hero needed a hand-set `min-height` and a scrim override.
**Proposal for the owner (do not act without a yes): move the campaign heroes onto `kits/hero` as well.** It would give every campaign hero the same supports the homepage hero has, and remove the per-page overrides. **It touches all six campaigns and the owner's relaxed structural rule says to ask first — so ask.**
