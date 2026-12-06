# Lab campaign UI, related-card thumbnails, and the Sources block (Cowork, 6 Dec 2026)
Owner's four questions, answered from the live pages and the theme source.

## 0. Why the FAQ is not an accordion — the direct answer
**Not a design decision. The questions were put in the wrong place at build time.**
The accordion renders **only from the page's own FAQ store**, placed by the **"Item: FAQ" block** (`aw_block_item_faq` → `aw_faq_print_once()` → `aw_faq_html()`), or automatically after content on ordinary pages. This page has its questions in a **Rank Math FAQ block** instead, so the store is empty, `aw_faq_html()` returns nothing, and there is no accordion to show — the Rank Math block simply fills the hole with plain divs. The design exists and is live on `/campaigns/supreme-court-stray-dogs/`. **Nothing had to be designed or built; the wrong block was used.** Conversion plan: `FAQ-accordion-and-news-layout.md`.

## 1. The lab page: background overlay and bento — we already do both, more than the new page does
Counted on the live pages:
| | Lab | Animal rights |
|---|---|---|
| `wp-block-cover` (image behind text, with overlay) | **18** | 22 |
| Varied tile sizes | `aw-camp-grid` + a wide dark tile with the image bled in, beside narrow white tiles; plus `aw-camp-ladder` / `aw-camp-tier` ×24 in a 4-column ladder, and `aw-camp-compare` | `aw-camp-grid` only |
**So the lab page is the *more* adventurous of the two.** Its "What the draft does" band is precisely the bento idea — a wide dark tile carrying a bled-in image next to smaller plain tiles.

**Where it does not use the overlay is the hero**, and that looks deliberate rather than lazy: the lab hero is a **solid crimson band** with the image framed beneath. White on `#a3122f` is a **fixed, guaranteed contrast**; a scrim over a photograph is not — it moves with every image swap. The animal-rights page took the opposite bet (cover hero, 70% scrim), which is why that hero needs a hero image chosen for a bright, simple upper-left.
**Worth saying plainly: the overlay hero is the riskier pattern, not the better one.** If the two should match, the safer direction is the lab's, not the other way round.

**A true bento component does exist** — `kit-people-bento` / `kit-pb-tiles`, tiles in **two widths and three shades (ink, soft, photo)**. But it is a **people** component (profiles and About), not a general layout. Using it for campaign content means repurposing it, which is the one item here I would ask the owner about before building.

## 2. Related cards: they are hardcoded, and the news below them is not
On the lab page, the "Read the full guide" cards are **7 handwritten `<article class="kit-card">` with `<img class="kit-card-img">`, not inside any query block.**
- **Each image was chosen by hand.** It will **not** follow the target post's featured image if that changes, and a new related guide has to be added by hand, in HTML, in the page content.
- Meanwhile the **news and library sections on the same page are queried** (12 `wp-block-post` with `wp-post-image`), where the thumbnail maps from the featured image automatically.
- **So one page runs two systems**, and only one of them maintains itself.
**The fix is to replace the handwritten list with a query (post template)** so the thumbnails map from the featured image like everything else.
**One irony to know before doing it:** those hardcoded images are rendering **precisely because they are not wrapped in a link** — they are the only card images on the site untouched by the zero-height anchor bug. **Convert them to a query and they will go blank too, until the anchor fix is in.** Do the anchor fix first.

## 3. Sources: yes, there is a designed block, and neither campaign page uses it
**It exists:** `animal-writes/item-sources`, `assets/site/includes/item-head.php` section 6 — renders `<section class="aw-sources">` with the publisher, issuer or study, the original document, notes, the Editorial policy link and Report a mistake. It has a **profile variant** (`aw-sources--profile`), and `profile.php` says so in as many words: *"The profile's sources as the list inside the site's Sources block (item-head.php)"*. **That is the Vishakha profile the owner remembers.**
There is also a lighter option: a registered block **style** `kits-sources` ("Sources") for `core/list`.

**What the campaign pages actually have:** a hand-written `<h2>Sources</h2>` followed by a plain `<ul class="wp-block-list">`.
Counted live: **`aw-sources` 0, `item-sources` 0, `is-style-kits-sources` 0 — on both the lab page and the animal-rights page.**
**So the designed component is being bypassed on both.** The campaign pages lose the publisher favicon, the issuer line, the link to the original, and the Editorial policy and Report-a-mistake links that the rest of the site carries — which is also where the site's credibility signals live.

**Which to use:** the full `item-sources` block if campaigns should carry the same credibility furniture as items and profiles (my recommendation, and it is what the owner is pointing at); the `kits-sources` list style if only the visual treatment is wanted and the extra links would be noise on a campaign.

## Order, so nothing is done twice
1. **The anchor fix** (`BUG-card-thumbnails-zero-height.md`) — everything else depends on it.
2. **FAQ conversion** to the accordion.
3. **Two-column news layout.**
4. **Related cards: handwritten → query.** After 1, never before.
5. **Sources block** on both campaign pages — owner picks full block or list style.
6. **Bento for campaigns** — ask first; `kit-people-bento` is a people component.
