# UI spec: /campaigns/animal-rights-india/ — layout against the theme's real components (Cowork, 4 Dec 2026)
**Owner, 4 Dec, in chat:** *"get back to ui of new page / use blocks from import or make new layout — load all skills to help design it"* and *"you can invent if you dont find."*
Run through `ui-consistency:finding-patterns`. **Sized as a refactor across one page's regions, so the whole phase.** Reference: the **Diwali** campaign, named by the owner on 3 Dec (level 3). Family: the five other live campaign pages. Nothing below invents a component where the theme already has one — and the two places it does invent are marked.

## The headline finding: this page has no campaign palette at all
`aw-camp-tokens.css` defines a `--camp-*` token block for **`.aw-camp--diwali`, `.aw-camp--lab-rules`, `.aw-camp--sc-stray-dogs` and `.aw-camp--community-dogs`. There is no `.aw-camp--animal-rights` block** (and none for rabies either). The page carries the modifier class and inherits defaults, which is exactly why it reads as having no colour or branding of its own. **This is one CSS block, and it is the single highest-value change on the page.**

**OWNER'S DECISIONS, 4 Dec (all three answered in chat):** palette **forest green**, slot 2 art **a new illustration**, slots **renamed and merged to six**.

**The palette — forest green, contrast checked by me:**
```css
.aw-camp--animal-rights{
  --camp-primary:#1f5132;      /* 9.2:1 on white — AAA for body AND for white text on it */
  --camp-primary-ink:#ffffff;
  --camp-accent:#143620;       /* 13.3:1 on white */
  --camp-mark:var(--camp-primary);
  --camp-on-mark:#ffffff;
  --camp-deep:var(--camp-accent);
  --camp-dark:#111a13;
  --camp-meta:#46524a;
  --camp-cream:#f1f6f1;
  --camp-surface:var(--kit-color-bg);
}
```
At 9.2:1 the CTA, the dark band and body text on cream all pass without per-element adjustment. **One honest caution the owner should know:** green is the most-used colour in this sector, so this page will look less distinct *against other animal-welfare sites* than teal would have — but it is clearly distinct **within our own set** (ochre, crimson, plum), which is what the token block is for.

**For dark mode**, the illustration flips to `--camp-primary:#9ecbae` on `#111a13` (tested, 8.4:1). Add it to whatever dark-mode block the theme already uses; do not hard-code the light green.

## Slot 2 art — the owner supplies the media
The seal I drew is **deleted** (owner, 4 Dec: *"not another logo"*). The frames, the prompts and the alt-text rule are in **`VISUALS-BRIEF-animal-rights.md`**. **The page does not wait on them. Owner, 4 Dec: use the current picture as the placeholder.** So slot 2 takes the hero photo already on the page — Media Library **id 8747, "A street dog lying on patterned paving"**, with its existing alt text — cropped to 4:3 by `aw-camp-art`'s own `object-fit: cover`. **Do not upload a copy and do not re-crop the file**: point the block at 8747 and let the container crop it, so swapping in the owner's image later is one attachment change and nothing else.
**One caution:** the same photograph then appears twice on the page, in the hero and in slot 2. That is acceptable as a placeholder and **not acceptable as the finished page** — it reads as a mistake rather than a motif. Mark it in the page notes so it is not forgotten once the real image exists.

## The checklist — each line with the count that settled it
Counted over the five family members by grouped search on the rendered pages.

| # | Position | The family's answer | This page now | Do | Settled by |
|---|---|---|---|---|---|
| 1 | Campaign palette | a `--camp-*` block per modifier, **4 of 4 slotted campaigns** | **none defined** | add the forest-green block above | level 4 + owner's choice, 4 Dec |
| 2 | Slot vocabulary | `hero → context → why-it-matters → how-to-help → news → library → faq/next-steps → updates`; `--context` **4/5**, `--why-it-matters` **4/5**, `--how-to-help` **4/5**, `--news` **4/5**, `--library` **4/5**, `--updates` 3/5 | invents `--act`, `--what-you-can-do`, `--who-to-call`, `--law`, `--related`, `--sources` | rename to the family's vocabulary (per-slot CSS hangs off these names, so the invented ones get no slot styling) | level 4, 4 of 5 |
| 3 | Hero | `aw-camp-hero-summary` **3/5**, `aw-camp-hero-cols` 2/5, a visual in the hero 3/5 | bare cover, plus a hand-tuned `min-height:660px;aspect-ratio:unset` | two columns: standfirst + a summary panel; drop the hand-tuned height | level 4 for the summary; the inline override is the page's own |
| 4 | Ordered sequence | `aw-camp-steps` **3/5** (Diwali, rabies, SC) | none, though "If an animal is being hurt, in order" **is** a sequence | move that content into `aw-camp-steps` | level 4, 3 of 5 |
| 5 | FAQ | `kit-faq` accordion with `kit-faq-btn` **2/5** (SC, community dogs); `aw-camp-faq-cols` 3/5 | `aw-camp-faq-cols` | **switch to `kit-faq`** | the owner asked for an accordion (level 3) **and** a real component exists — no new code |
| 6 | Illustrated split | `aw-camp-art` **3/5**, always inside `aw-camp-split` | has `aw-camp-split`, **no `aw-camp-art`** | add the art | level 4 — and this is the owner's "more visuals" |
| 7 | Date furniture | `kit-datecard` 3/5, `kit-dateline` 3/5 | none | **keep none** | owner, 3 Dec: no timer, no date chip, behave like a normal landing page (level 3). **Recorded as excluded so nobody re-adds it.** |
| 8 | Figure numbers | `aw-camp-metric` **1/5** (community dogs only) | none | **propose only** — not a convention | level 7; offered, not imposed |
| 9 | Action and photo cards | `kit-action-card` ×3 and `kit-photo-card` ×3 on **5 of 5, this page included** | already present | nothing | already conformant — correcting my 3 Dec error |
| 10 | Share block | `aw-camp-share-kit` **5/5** | present since 4 Dec | nothing | done |
| 11 | "Who to call" table | `kit-table` is defined in the theme but used **0 times** anywhere | one raw `<table>` and one `<dl>` | keep the table, style it with `kit-table` | **first use in the project** — see *What I invent* |
| 12 | In-content imagery | 14-41 images in the content body (SC 14, Diwali 21, lab 26, rabies 41) | **18** | mid-range, not starved — the gap is *where*, not how many: no hero visual, no split art | measured |

## The layout, slot by slot
Only components that exist, except where marked **NEW**.

1. **`--hero`** · `aw-camp-hero` + `aw-camp-hero-cols` + `aw-camp-hero-summary`. Left: H1, standfirst, one `kit-btn is-style-kits-brand` (takes `--camp-primary` once the block exists). Right: `aw-camp-hero-summary` as a `aw-camp-ghost` panel with the three things the page answers — the duty, the offence, the number to call. Keep the existing photo (id 8747) as the cover. **Remove `min-height:660px;aspect-ratio:unset`** and let the cover's own block support set the height, as Diwali does.
2. **`--context`** (was `--law`) · `aw-camp-section aw-camp-white` + `aw-camp-split` **with `aw-camp-art`**. Left: Article 51A(g) and the 1960 Act in prose. Right: the art — see the art note below.
3. **`--why-it-matters`** · `aw-camp-section aw-camp-grey` + `aw-camp-lede`, then `aw-camp-grid` of `aw-camp-card` with `aw-camp-card-ico`. Four cards, the existing icon set (`kit-ico--legal`, `kit-ico--helpline`, `kit-ico--paw`, `kit-ico--landmark`).
4. **`--how-to-help`** (absorbs `--act` and `--what-you-can-do`) · `aw-camp-steps` for the ordered "if an animal is being hurt" sequence, then the existing `kit-actions` / `kit-action-card` trio beneath. One slot, not three — the family has one.
5. **Who to call** · stays inside `--how-to-help` as the table, with `kit-table`. It is genuinely tabular (who → what they do → number), so a table is right; `tel:` links on every number, since locality is what converts.
6. **`--faq`** · `kit-faq` accordion. **Three hard requirements:** the FAQPage JSON-LD stays (the Q&A is visibly shown, so it remains legitimate); the items must render **open and readable with JavaScript off**; `kit-faq-btn` keeps its `aria-expanded` and `aria-controls` as SC and community dogs already have them. Copy the markup from `/campaigns/supreme-court-stray-dogs/` rather than writing new.
7. **`--news`** · `aw-camp-row` / `aw-camp-row-q` + `aw-camp-tint` — already correct.
8. **`--library`** · `aw-camp-docs-q` — already correct.
9. **`--updates`** · `aw-camp-share-kit` + `aw-camp-end` — already correct. The `--related` and `--sources` content folds in here, as the other five do.

## The art for slot 2 — and the honest constraint
`aw-camp-art` is the theme's own illustrated panel; Diwali uses it twice, lab and rabies once each. **What goes inside it is a media decision I cannot make from here:** we may not use a photograph of a public figure, and stock imagery of distressed animals is both a welfare-ethics problem and off-brand. Three options, cheapest first:
- **a) Reuse** — an existing Media Library illustration or motif (`--camp-motif` already exists as a token). No new asset, no approval.
- **b) A typographic panel** — Article 51A(g) set as display type on `--camp-cream`, the way a placard reads. Costs nothing, carries the campaign colour, and is the most on-brand for a law page.
- **c) A new illustration** — commissioned or generated; needs the owner's yes and a licence trail.
**My recommendation is (b).** It is the only one that needs no asset, no licence and no approval, and on a page about duties in law a quoted clause *is* the image.

## What I invent, and what I do not
The owner allowed inventing where nothing exists. Two places qualify, and both are small:
- **The `.aw-camp--animal-rights` token block.** New CSS, but it is the pattern every other campaign already follows — invention in content only, not in form.
- **First use of `kit-table`.** The class is defined in the theme and used nowhere. Using it is not new code; it is the first instance. If it turns out under-specified when applied, that is a theme fix, not a page fix.
Everything else on this page is an existing component. **I am not proposing a single new class beyond those two.**

## Answered by the owner, 4 Dec — these are now instructions, not questions
1. **Palette: forest green `#1f5132`.** Settled.
2. **Slot 2 art: a new illustration.** Drawn and delivered — `assets/duty-seal-51Ag.svg`.
3. **Slots: rename and merge to six.** Settled; the layout section is the mapping.
4. **Still open:** figure numbers (line 8) stay off until sourced numbers exist, and CC should confirm the regrouping against the real block tree before moving blocks. No new visible text is proposed, so the Campaign Content Standard gate is not triggered.

## Superseded question list
1. **The teal (`#0f5c52`)** — the one judgement call. Say if you want a different hue and I will re-check the contrast.
2. **The art for slot 2** — a, b or c above.
3. **Figure numbers (line 8)** — worth it only if we have sourced numbers. We do not currently, and an unsourced figure does not go on a page.
4. Slots 2, 4 and 6 move existing copy between sections. **No new visible text is proposed here**, so the Campaign Content Standard's approval gate is not triggered — but confirm you want the regrouping before CC moves blocks.

## Cost and limits of this pass
Opened 6 theme and CSS files and 6 rendered pages; ran 11 grouped searches; read this skill's `SKILL.md` and `words.md` was **not** opened (the tree notation was taken from the skill body). **I could not read the page's block markup in the editor** — WordPress content lives in the database and I have no write or editor access, so everything above is read off the **rendered HTML** plus the theme source. Block attribute names in the editor may differ from the classes I matched. CC should confirm against the actual block tree before moving anything.

---

# The UX/UI build, in full (4 Dec 2026)
Media is the owner's and lands later. Everything below is structure, content order and behaviour, written against the theme's real tokens.

## A. Section rhythm — the page's spine
The family alternates surfaces so a reader can feel where one subject ends. This page currently runs long stretches of the same ground.
**Order and surface, six slots:**
1. `--hero` — cover, full-bleed
2. `--context` — `aw-camp-white`
3. `--why-it-matters` — `aw-camp-grey`
4. `--how-to-help` — `aw-camp-white` (the heaviest slot: steps, the table, the action cards)
5. `--news` + `--library` — `aw-camp-tint`
6. `--updates` — share and close
Vertical rhythm is `--kit-space-section`: **48px mobile, 70px from 768, 96px from 1200.** Do not hand-set section padding; the class carries it.

## B. The hero
- `aw-camp-hero` cover with `aw-camp-hero-cols` (**58 / 42**, the theme's own split, nowrap from 768px).
- **Remove `min-height:660px; aspect-ratio:unset`.** `--kit-hero-min` is already **560px** and **660px from 1200px** — the hand-set value is duplicating a token and will drift from it.
- Left: H1 at `--kit-type-h1` (clamps 2rem → 3rem), then a standfirst at `--kit-type-lead`, then **two buttons**: primary `is-style-kits-brand` (takes `--camp-primary`) and one `aw-camp-ghost`.
- Right: `aw-camp-hero-summary` (`max-width: 36ch`, already in the CSS) carrying the three things the page answers — **the duty, the offence, the number**. Not a paragraph; three short lines.
- The 70% scrim is already on the cover. **Do not darken the image further in the block**; adjust the scrim if it is not enough.

## C. Which CTA, and why this one
The page's realistic conversions are **`pin_search`** and **`call_click`** — not `objection_sent` (no live consultation) and not `newsletter_optin` (which the owner has taken off the table for now).
- **Primary CTA → the district finder** (`pin_search`). 3 Dec established district pages convert at **19-37%** against **2.9%** on generic resources, so the fastest thing this page can do for a reader is get them to their own district.
- **Secondary (ghost) → "What the law says"**, an in-page jump to `--context`.
- **`call_click` is earned by the table in section E**, not by a button.

## D. `--how-to-help` — the ordered sequence
The copy "If an animal is being hurt, in order" is already a sequence written as prose. Move it into **`aw-camp-steps`** (used by Diwali, rabies and SC). Each step: a short imperative heading, one sentence, and where a step has a number or a form, the link sits inside the step, not after the list.
Below the steps, the existing `kit-actions` / `kit-action-card` trio stays as it is.

## E. The "Who to call" table — the engagement surface
Three columns: **who → what they do → the number.** Style with `kit-table`.
- **Every number is a `tel:` link**, never plain text. `--kit-size-target` is **44px**; the tap target must meet it, so a bare number in a tight table row is not enough — give the link padding.
- `--kit-table-min` is **34rem**, so below ~545px the table scrolls sideways. **That is the wrong behaviour for a column of phone numbers.** On mobile, stack each row into a block — who (strong), what (muted, `--kit-type-sm`), then the number as a full-width `kit-btn--sm` with `kit-ico--phone`. This is the one place worth a few lines of page CSS, and it is where `call_click` will come from.
- Put this table **immediately after the steps**, not at the end of the page.

## F. FAQ — `kit-faq`, copied not rebuilt
Take the markup from `/campaigns/supreme-court-stray-dogs/`. Three requirements:
1. **FAQPage JSON-LD stays** — the Q&A is visibly shown, so it remains legitimate under our own rule.
2. **Open and readable with JavaScript off.** Use the pattern those pages already use; do not ship a JS-only accordion.
3. Keep `aria-expanded` and `aria-controls` on `kit-faq-btn`, and the heading inside the button so the list is navigable by headings.

## G. Responsive behaviour, at the theme's real breakpoints
**768px** and **1200px** — nothing custom.
- Below 768: everything stacks; `aw-camp-split` and `aw-camp-hero-cols` become one column; the table becomes the stacked block in E; gutter is **16px** (`--kit-space-gutter`), rising to 32px then 48px.
- 768-1199: split goes 58/42 nowrap; cards two across (`--kit-card-columns: 2`).
- 1200+: cards three across; hero min-height 660px; grid gap 32px.
- **Check the hero headline at 390px.** `--kit-type-h1` tops out at 3rem, and a long H1 over a photo is where this layout most often breaks.

## H. Accessibility — one real problem to fix
- **Focus rings.** `--kit-color-focus` is **#0062b8**, a mid-blue. Against the forest-green band (`#1f5132`) that is roughly **1.6:1** — effectively invisible, and the dark band is exactly where the primary CTA lives. **Set a campaign focus colour on dark surfaces** (`--camp-on-mark`, i.e. white) rather than letting the global blue ride. `--kit-focus-width` is 3px with a 2px offset; keep both.
- Contrast is otherwise fine: `#1f5132` is **9.2:1** on white and white on it is the same.
- One H1 only. Each slot opens with an H2; nothing skips a level.
- The table gets a real `<caption>` or an `aria-label`; the stacked mobile version must keep the who/what relationship readable in order.
- Every image needs alt text from the owner — see `VISUALS-BRIEF-animal-rights.md`.

## I. Content order, and what it is for
Hero (what this is) → **context** (the law, in two paragraphs, not six) → **why it matters** (four cards) → **how to help** (steps, then the table, then the action cards) → **news + library** (proof we keep at it) → **updates** (share).
**The deliberate change:** the law currently sits high and long. A reader arriving on "animal rights in india" wants to know what they can *do*; the law is the evidence, not the lede. Context stays second but **tightens to two paragraphs**, with the detail moved into the existing library links.

## J. Internal links — up and down
- **Up** to the national layer: `/resources/how-to-report-animal-cruelty/`, `/resources/animal-cruelty-law-india/`, `/library/animal-cruelty-police-complaint-template/`, `/resources/who-to-call-for-an-animal-emergency/`.
- **Down** to our own district pages for the reader's state — this is the `pin_search` path and the reason the page exists in the funnel.
- **Across** to the 13 live state complaint guides. The page currently links 19 directory pages; keep them but make the state guides explicit where they exist.

## K. Order of work — stop and look after the first item
1. **The `.aw-camp--animal-rights` token block.** One CSS block. Most of the perceived change.
2. **`kit-faq`**, copied from the SC page.
3. **The slot rename and merge**, eleven to six.
4. **`aw-camp-steps`** and the hero summary; remove the hand-set hero height.
5. **The table**, with the stacked mobile treatment and `tel:` targets.
6. **The focus-ring fix** on dark surfaces.
7. **Images**, whenever the owner has them. Nothing above waits on them.
