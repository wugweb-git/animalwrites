# The three open items on /campaigns/animal-rights-india/ (Cowork, 6 Dec 2026)
Verified in the browser on the live page. **Note on method: I wrote the checklist these are measured against, so this is the author checking their own work** — `ui-consistency:verifying` asks for a separate checker and none was dispatched. Read it as that.

---
# 1. Why the FAQ is not an accordion
**Because it is not the theme's accordion at all. It is Rank Math's FAQ block.**

The page renders:
```html
<div id="rank-math-faq" class="rank-math-block">
  <div class="rank-math-list-item">
    <h3 class="rank-math-question">Do animals have legal rights in India?</h3>
    <div class="rank-math-answer"><p>…</p></div>
```
Plain divs. **No button, no `aria-expanded`, no `aria-controls`, nothing collapsible** — there is no mechanism to fold, so no CSS or JS will make it behave like one.

The theme's component, live on `/campaigns/supreme-court-stray-dogs/`, is:
```html
<section class="kit-faq" id="faq" data-faq="aw_campaign">
  <div class="kit-faq-item">
    <h3 class="kit-faq-q">
      <button type="button" class="kit-faq-btn" id="kit-faq-q1"
              aria-expanded="true" aria-controls="kit-faq-a1">…</button>
    </h3>
    <div class="kit-faq-a" id="kit-faq-a1" role="region" aria-labelledby="kit-faq-q1"><p>…</p></div>
```
**`aria-expanded="true"` is the default**, so it is open and readable with JavaScript off — the requirement from the UI spec, already satisfied by the existing component.

**The schema objection does not hold.** Both pages carry exactly one `FAQPage` with **6 `Question` entries** — the SC page with **zero** `rank-math-block` markup. So the visible markup and the structured data are independent here: swapping to `kit-faq` **does not cost the schema**, and a live page proves it.

**Fix:** replace the Rank Math FAQ block with the `kit-faq` markup copied from the SC page, keeping the Rank Math FAQ *data* on the post so the schema keeps emitting. Six items, same questions and answers, no copy change.

---
# 2. The missing thumbnails — diagnosed, and my first fix was wrong
The images are fine: HTTP **200**, `naturalWidth` 320, `complete: true`. They render at **112 × 0**.

**The chain, measured:**
```
FIGURE.kit-card-media   position:relative   112 × 96   <- height comes from FLEX STRETCH, not an explicit height
  A                     height:100%         112 × 0    <- percentage of an indefinite height -> auto -> 0
    IMG                 position:absolute   112 × 0    <- height:100% of 0
```
The card is `display:flex` with `align-items:stretch`, and the figure is `align-self:stretch !important; flex:0 0 clamp(88px,…)`. **Its 96px comes from stretching, so it is not a definite height** — and the anchor's `height:100%` has nothing to resolve against. It falls back to auto; its only child is out of flow; so it collapses to 0 and takes the image with it.

**Empirical proof:** forcing `height:96px` on the anchor renders the image at 96px instantly.

**I was wrong first time.** My earlier note said to add `position:absolute; inset:0` to the anchor. **It did not work** — the theme *already* has an anchor rule, and its selector carries an ID (`:is(.kit-card, #kits-card-weight)`) which outranks anything added later without one:
```css
.kit-card[class*="kit-card--stacked"]:has(> .kit-card-media):is(.kit-card, #kits-card-weight) > .kit-card-media > a{
  display:block; position:relative; width:100%; height:100%;   /* <- height:100% is the bug */
}
```
**The correct fix is to edit that existing rule**, not to add a new one:
```css
  display:block; position:absolute; inset:0;   /* replaces position:relative; height:100% */
```
Verified live in the browser: **20 card images, 16 at zero height before, 0 after.**

**Scope — this is site-wide, not this page.** `/news/` **13 of 13 thumbnails invisible — the whole news archive**; `/library/` 20; `/campaigns/rabies-awareness-india/` 25; homepage 12; `/resources/` 12; this page 16; lab 7. `/directory/` unaffected.
**Check after:** `/news/` (stacked-md), `/library/` (stacked-sm), homepage, a campaign page, and one card below 767px where the stacked cards change shape.

---
# 3. "In the news and guides" — the layout
**Today:** 16 items in **one ~600px column inside a 917px band**, so roughly a third of the width is empty, and the thumbnail is the theme's smallest treatment.

**Tested live, two columns** — `repeat(2, minmax(0,1fr))` with `--kit-space-grid` gutters, one column below 768px. 16 items become 8 rows, the band fills, nothing new is written. The theme already does exactly this in `aw-news-list` / `aw-news-grid`.

**One thing that only showed up by rendering it:** at 446px per card **the meta row clips** — "Campaigns and Civi…", "Gui…", "13 Nov 202". Letting the chips wrap fixes the clipping but makes two-line chips and ragged card heights.
**The clean answer, tested: hide the category chips in this section and keep the date plus the single type chip.** Zero clipping, uniform card heights. The categories were not doing any work in a campaign-page list — the reader is scanning titles.
```css
.aw-camp-slot--news .wp-block-post-template{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--kit-space-4) var(--kit-space-grid);}
.aw-camp-slot--news .wp-block-post-template > li{margin:0;max-width:none;}
.aw-camp-slot--news .kit-tag--category{display:none;}
@media (max-width:767px){.aw-camp-slot--news .wp-block-post-template{grid-template-columns:minmax(0,1fr);}}
```
**Do item 2 before this.** Any layout judged with invisible thumbnails is judged blind — and it is also possible that one column reads fine once the pictures are there. Screenshots of all three states are with the owner.

**And a caution on ambition:** this section sits below the FAQ. It is proof-of-activity, not a conversion surface — the page converts through the who-to-call table (`call_click`) and the district links (`pin_search`), both far higher. Two calm columns is the right ceiling here; a mosaic competing with the hero is not.
