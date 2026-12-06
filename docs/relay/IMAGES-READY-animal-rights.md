# Images: every file mapped to its slot, with alt text (Cowork, 6 Dec 2026)
All in `image/` in the repo root. **I have opened and checked every one.** Alt text below is written from what is actually in each picture — use it as is, or overwrite it.

## Use these — eight files
| Slot | File | Size | Alt text |
|---|---|---|---|
| **Hero** (cover, 70%→55% scrim) | `Type1.png` | 1642 × 958 | *A street dog resting on paving in the shade of a tree on an Indian street in morning light* |
| **Slot 2, the law section** (`aw-camp-art`, 4:3) | `type2.png` | 1448 × 1086 | *An open book and a pair of reading glasses on a weathered stone ledge in dappled daylight* |
| **Bento tier 1 — Call** | `01_mobile_phone.png` | 1600 × 1200 | *A hand holding a mobile phone on a tree-lined street* |
| **Bento tier 2 — Complain in writing** | `02_handwritten_paper.png` | 1600 × 1200 | *A handwritten page and a pen on a wooden table* |
| **Bento tier 3 — Escalate** | `03_envelopes_and_file.png` | 1600 × 1200 | *Two envelopes beside a paper file tied with string* |
| **Bento tier 4 — Go outside the police** | `04_stone_colonnade.png` | 1600 × 1200 | *An empty stone colonnade opening onto trees* |
| **Cover card 1 — the duty** | `fad1d599-6b0c-4be4-bdcc-0390796fd915.png` | 1448 × 1086 | *A street dog lying against a sunlit wall beside a potted plant* |
| **(spare hero/OG crop if wanted)** | `d1228c3d-…png` or `ef8f0fa1-…png` | 1448 × 1086 | same subject, alternate framings |

**`alt=""` is what goes on the four bento tiles in the markup** — the tier heading and text already carry the meaning, so alt text there would make a screen reader say it twice. **The alt text above goes in the Media Library** so the files are findable.

## Ignore these — they are not needed
- **`e0697c68-….png` and `fe4e05ab-….png` (and their " (1)" copies): 2 × 2 contact sheets of the four tiles.** The owner mentioned slicing one image into four — **no slicing is needed. The four individual tiles already exist at full size** (`01`–`04`, 1600 × 1200 each), which is better than any slice: a quarter of a 1448px sheet is only 724 × 543.
- **`614b009d-….png` is byte-identical to `type2.png`.** Duplicate.
- `.DS_Store`.

## Two honest notes
1. **The hero is under-size: 1642 × 958 against the 2400 × 1400 asked for.** At 1440 CSS px full-bleed on a 2× screen it wants about 2880. **Use it — it is far better than what is live — but it will be soft on a retina display.** Re-render later at the larger size with the same prompt.
2. **Cover card 2 was not supplied** (hands setting down a water bowl). **Build the "why it matters" band with one cover card and three plain cards** rather than repeating card 1 — a repeated photo in the same band reads as a mistake.

## What I checked on each
Every image: no identifiable face, no legible text or signage, no logo, no emblem or crest, no distressed animal. The phone screen is turned away. The handwriting is not legible as words. The colonnade carries no signage. **All pass.** The three dog variants were rendered at real card size with the overlay before choosing `fad1d599`: its dog sits clear of the text block, where the other two sit partly behind the heading.

## One adjustment to make when the cover card goes in
The campaign overlay as currently specced is too heavy for these photographs — rendered at card size, the dog nearly disappears. **Use a bottom-weighted gradient rather than a flat tint**: transparent at the top through to about 85% `--camp-dark` at the bottom, so the picture survives in the upper half and the text stays readable at the foot.
