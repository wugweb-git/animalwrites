# Bento tiles for /campaigns/animal-rights-india/, built from the lab page's components (Cowork, 6 Dec 2026)
Owner, 6 Dec: bento layout and style for the new page — icons, box sizes, image overlays, tiles — **referring to the lab page**, and specifically to *"The pain scale decides who says yes"*.

## First, the two short answers
**The accordion: no objection whatsoever.** It is specced in `FAQ-accordion-and-news-layout.md` and queued as the job straight after the thumbnail fix. Everything I wrote about Rank Math was the *cause*, not an argument against. **It is going in.**

**What makes the pain-scale section work** is not decoration. It is one idea carried by four parts: a **gauge** (a bar that fills 25 / 50 / 75 / 100 %), **a tile that darkens** as the gauge rises, **a "who decides" chip with an icon**, and **an image bled to the tile's edges**. The reader sees the escalation before reading a word. That is the thing worth copying — not the look.

## What already exists, and what does not
Checked in the stylesheets, not assumed:
- **`campaign.css` — the file this page loads — already has the ladder**, unscoped: `.aw-camp-ladder` (1 column, 2 from 768px, **4 from 1200px**), `.aw-camp-tier`, `--fill` 25/50/75/100, `.aw-camp-tier-bar`, `.aw-camp-tier-who` and its `.is-ext` variant. **So the structure costs nothing.**
- **What is missing from `campaign.css`** is exactly the part that makes it look bento: the **tinted tile** (`--tint` 0/16/36/56 % with padding, card radius and a `color-mix` background) and **`.aw-camp-tier-art`**, the image bled to the tile edges (`width: calc(100% + 2 × space-5)`, negative margins, `aspect-ratio: 4/3`, `object-fit: cover`).
- Those live only in **`campaign-lab.css`**, which is a **frozen copy taken on 2 Nov 2026 by the owner's instruction** and served to the lab page alone.

**So the port is about ten lines, and it is safe.** The lab page does not load `campaign.css` at all, so **copying those rules into `campaign.css` cannot touch the frozen page.** Copy; do not move, and do not edit `campaign-lab.css`.

## The content that earns this treatment
A gauge is only honest if something really escalates. On this page one thing does: **what you do when the first step fails, and who has the authority at each step.** It is the same shape as the lab page's "who says yes", which is why the component fits rather than being borrowed for decoration.

| Tier | Heading | Who decides (chip + icon) | The line |
|---|---|---|---|
| `--1`, fill 25% | **Call** | Police or 112 · `kit-ico--phone` | Any emergency where a person or an animal is in danger. Nothing in writing yet. |
| `--2`, fill 50% | **Complain in writing** | The police station · `kit-ico--legal` | A written complaint, a copy kept, and ask for it to be registered as an FIR. |
| `--3`, fill 75% | **Escalate** | Superintendent of Police, then the Magistrate · `kit-ico--landmark` · **`is-ext`** | If the police will not register it: section 173(4) by post, then section 175(3) with an affidavit. |
| `--4`, fill 100% | **Go outside the police** | AWBI and the district SPCA, chaired by the District Collector · `kit-ico--building` · **`is-ext`** | A parallel route that does not depend on the station that refused you. |

**`is-ext` on tiers 3 and 4 is doing real work**: on the lab page it marks "someone outside the lab decides". Here it marks the same thing — the point where authority leaves the police station. Same signal, same component, honest reuse.

**Heading for the section:** *"If the first step fails, these are the next ones"*, with an `aw-camp-lede` under it. Place it inside `--how-to-help`, directly after the six numbered steps, before the who-to-call table. The steps say what to do; the ladder says what to do when that does not work.

## The markup, copied from the live lab page
```html
<ol class="aw-camp-ladder">
  <li class="aw-camp-tier aw-camp-tier--1">
    <span class="aw-camp-tier-bar" aria-hidden="true"></span>
    <h3>Call</h3>
    <p class="aw-camp-tier-who"><span class="kit-ico kit-ico--phone" aria-hidden="true"></span>Police or 112</p>
    <p class="aw-camp-tier-ex">Any emergency where a person or an animal is in danger. Nothing in writing yet.</p>
    <img class="aw-camp-tier-art" src="…" alt="" width="800" height="600" loading="lazy" decoding="async">
  </li>
  …tiers 2, 3, 4; add is-ext to .aw-camp-tier-who on 3 and 4…
</ol>
```
**Section wrapper:** `aw-camp-section aw-camp-dark` — the tint ladder is designed against the dark band and the bar's unfilled track is a white alpha, which disappears on white.
**`alt=""` is correct**: the tile's heading and text carry the meaning; the art is decorative, and giving it alt text would make a screen reader read the same thing twice.

## Images — four tiles, 4:3, and the owner is supplying them
**Placeholder until then:** leave the `<img>` out entirely. The tile keeps its tint, bar, chip and text and still reads as a bento — it simply has no picture. **Do not fill it with the hero photo**; the same image four times is worse than none, and worse than one.
**Export 1600 × 1200 (4:3).** They are bled to the tile edge and cropped by `object-fit: cover`, so keep the subject centred with air around it. At 1200px+ each tile is roughly a quarter of the band — small — so **one clear subject per image, no fine detail, no text in the picture.**

**Prompts, one per tier:**
1. **Call** — *A documentary photograph of a hand holding an ordinary mobile phone at arm's length on an Indian street in daylight, the screen angled away so nothing on it is readable. Muted natural colours, deep green tones if any colour dominates. No faces, no logos, no readable text. Centred subject, generous margins. 4:3 landscape, 1600 × 1200.*
2. **Complain in writing** — *A still-life photograph of a handwritten complaint on plain paper on a worn wooden desk, a pen resting across it, soft daylight from one side. The handwriting is not legible. No letterhead, no logos, no readable words, no faces. Centred, calm, archival. 4:3 landscape, 1600 × 1200.*
3. **Escalate** — *A quiet photograph of a stack of sealed envelopes and a paper file tied with string on a plain surface, soft directional daylight, muted greens and warm neutrals. No addresses, no stamps with readable text, no logos, no faces. Centred with clear margins. 4:3 landscape, 1600 × 1200.*
4. **Go outside the police** — *A photograph of a plain institutional corridor or a stone government-building colonnade in India, early light, nobody present. Architectural and neutral — no signage with readable words, no emblems, no crests, no logos, nothing implying a specific department. Centred, wide, calm. 4:3 landscape, 1600 × 1200.*

**The constraint that matters on tier 4:** no emblem, crest or departmental signage. A real insignia would imply an endorsement by that body, which we do not have.
**Each image needs alt text from the owner for the Media Library** even though `alt=""` is used in the tile, so the file is findable later.

## Also worth taking from the lab page, in the same pass
- **`wp-block-cover` for two of the four "why it matters" cards** — the lab page has 18 covers; this page has them only in the hero. Varying two of four tiles to image-behind-text with the campaign overlay is what gives the lab band its uneven bento rhythm.
- **Do not take `kit-people-bento`.** It is the profile/About component (tiles in two widths, three shades). Using it here is repurposing a people component, and I would want the owner's word first.

## Order
1. Thumbnail anchor fix. 2. FAQ accordion. 3. Two-column news. 4. **Port the tint and `tier-art` rules into `campaign.css`, then build the ladder.** 5. The two cover tiles. 6. Images when the owner has them — the ladder ships without them.
