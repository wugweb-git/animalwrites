# Visuals brief: /campaigns/animal-rights-india/ — the owner supplies the images (Cowork, 4 Dec 2026)
**Owner, 4 Dec:** *"not another logo — i will use some image of my own"* and *"share the prompt of the visuals, i will get it done."* The seal I drew is deleted. **No logo, no mark, no icon set.** Below is what each slot needs, then prompts you can paste straight into any image tool.

## The frames the theme gives you — these are fixed, read off the CSS
| Slot | Container | Ratio | Radius | Behaviour | Export at least |
|---|---|---|---|---|---|
| **Hero** | `aw-camp-hero` (cover block) | full-bleed, **min-height 660px** at ≥1200px, 560px below | — | **A 70% dark scrim already sits over it** and the headline sits on top | **2400 × 1400** |
| **Slot 2 art** | `aw-camp-art` inside `aw-camp-split`, right column (**42%** of a 1200px container ≈ 450px) | **4 : 3**, hard-cropped | 12px | `object-fit: cover`, `--camp-mark` shows behind while it loads | **1600 × 1200** |
| **Section cards** (optional) | `kit-card-media` | **4 : 3** | 12px | cropped, centred | **1200 × 900** |
| **Share / OG** | `rank_math_facebook_image` | **1.91 : 1** | — | cropped by each platform | **1200 × 630** |

**Three things that will bite if ignored.** (1) **The crop is centre-weighted and hard** — anything important within ~12% of any edge will be cut at some viewport. Keep the subject centred with air around it. (2) **The hero carries a 70% dark overlay**, so a dark or busy photo turns to mud there — choose a hero image with a bright, simple area where the headline lands (upper-left). (3) **Mobile stacks the split**, so the slot-2 image is full width at ~390px — it must still read at small size, which rules out fine detail and small text in the image.

## What the images must not contain
No identifiable person's face without consent; no logos, wordmarks or uniforms of real organisations; **no injured, bleeding, emaciated or distressed animals** — this is a rights-and-duty page, not a shock campaign, and the audience arriving here is looking for what to do; no text baked into the image (it cannot be translated, resized or read by a screen reader); nothing that implies a government endorsement we do not have.

## The prompts
Paste as-is. Each ends with the technical constraints the frame needs.

### 1 — Hero (2400 × 1400, lands under a 70% dark scrim)
> A calm documentary photograph of an ordinary Indian street in soft early-morning light. A healthy community dog rests on warm paving in the middle distance; an everyday streetscape behind — shutters, a scooter, a tree throwing dappled shade. Natural daylight, unsaturated colours, no harsh flash. Nobody's face is visible. No text, no signage with readable words, no logos. Calm and matter-of-fact, not sentimental and not distressing. Composition: the left third kept open and relatively bright and uncluttered so white headline text can sit over it; the dog placed right of centre. Wide landscape framing with generous space around the subject. Photographic, 3:2 or wider, high detail, 2400 × 1400 or larger.

### 2 — Slot 2, the law section (1600 × 1200, 4:3, hard-cropped, appears beside the Article 51A(g) text)
> A quiet still-life photograph suggesting law and everyday duty in India: a weathered wooden desk or a stone ledge with a plain bound book open on it, a pair of reading glasses, and soft daylight from a window to one side. Muted greens and warm neutrals; deep forest green accents if any colour is strong. No readable text on the page, no title on the book's spine, no logos, no people's faces. Centred composition with clear space around the subject so a centre crop cannot lose it. Shallow but not extreme depth of field. Calm, archival, unsentimental. 4:3 landscape, 1600 × 1200 or larger.

**An alternative for slot 2 if you would rather it carried animals than law:** 
> A documentary photograph of a person's hands, seen from behind or above so no face is visible, setting down a steel bowl of water at the edge of an Indian street in the early morning; a community dog approaching in soft focus. Natural light, muted colours, dignified and ordinary. No logos, no readable text, no distress. Centred, generous margins, 4:3 landscape, 1600 × 1200 or larger.

### 3 — Share / Open Graph (1200 × 630)
> The same street scene as the hero, framed wider and brighter, with the left half kept visually simple. Daylight, natural colours, a healthy community dog and an ordinary Indian street. No people's faces, no text, no logos. 1.91:1 landscape, 1200 × 630.

**If you generate rather than photograph**, add to any prompt: *photorealistic, natural lighting, no illustration or painterly style, no watermark, no text, no logo, anatomically correct animal.* Check hands and paws before using — generators get both wrong.

## What I need back with each file
1. **Alt text, written by you**, describing what is in the picture, not what it means. "A street dog resting on paving in morning light" — not "compassion in action".
2. **Where it came from** — your own photograph, a licence, or the generator used. It goes in the page's Sources and in the Media Library description.
3. **If it is a real place**, the city, so the caption can say so.
**No image goes on the page without alt text.** That is the one hard rule here.

## Until the images exist — the placeholder
**Owner, 4 Dec: use the current picture as the placeholder.** Slot 2 points at the hero photo already on the page, **Media Library id 8747, "A street dog lying on patterned paving"**, with its existing alt text. `aw-camp-art` crops it to 4:3 itself, so **no copy is uploaded and no file is re-cropped** — swapping in the real image later is one attachment change.
**Known cost of this:** the same photograph appears twice, hero and slot 2. Fine as a placeholder, **not fine as the finished page** — at that point it reads as a mistake rather than a motif. It is recorded so it is not forgotten.
If an image slot is ever left genuinely empty, `aw-camp-art` falls back to a flat `--camp-mark` panel, so nothing breaks either way.
