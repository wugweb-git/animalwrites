# "In the news and guides" — layout options (Cowork, 6 Dec 2026)
Owner, 6 Dec: *"In the news and guides — can this section have any other layout? And why are visuals missing?"*

**The visuals first:** they are not missing from this section, they are **invisible site-wide** — a theme CSS bug, written up in `BUG-card-thumbnails-zero-height.md`. **Fix that before choosing a layout.** Right now every option below would look like the same column of empty grey squares, so the layout cannot be judged.

## What the section is today
`aw-camp-row` holding `kit-card--stacked-md` cards in **one column about 600px wide**, inside a section that is 1200px wide. The right half of the band is empty, and the 112px thumbnail is the smallest image treatment the theme has. The other campaign pages use the same thing, so this is the family's current answer — not a mistake, but not the only option either.

## The options, all built from components the theme already has
**1. Two-column grid of the same cards** — `aw-news-list` / `aw-news-grid` give `repeat(2, 1fr)` from 768px and `repeat(3, 1fr)` from 1200px. Twelve items become six rows instead of twelve, the band stops being half empty, and nothing new is written. **Cheapest change, and my recommendation once the thumbnails work.**

**2. Lead plus list** — the `lead-list` pattern, also the `is-first-page` treatment on `/news/`: the first item runs large with a full-width image, the next three sit beside it as compact rows, the rest follow. Gives the section a focal point and tells the reader which item matters. Use it if there is usually one piece here worth leading with.

**3. Mosaic** — `aw-news-mosaic`, a 7fr/5fr (then 5fr/7fr) split already in the theme. The most editorial of the three. It needs good images in every slot to work, so it is the option most damaged by a weak picture, and I would not choose it until the image pipeline is trustworthy.

**4. Block cards with the image on top** — `kit-card--block-md` in a card grid, rather than a thumbnail beside the text. Images become the dominant element. **Only worth it if the thumbnails are genuinely good**, which the empty boxes have been hiding from everyone.

## What I would do, in order
1. **Fix the zero-height bug.** Nothing can be judged until then.
2. **Look at the section again with images actually showing.** It may simply be fine.
3. If it still reads thin, **take option 1** — two columns, no new components, no new copy.
4. Keep options 2 to 4 for when there is an editorial reason, not a visual one.

**One caution either way:** this section sits near the bottom, after the FAQ. It is proof-of-activity, not a conversion surface — the page's conversions are `call_click` from the who-to-call table and `pin_search` from the district links, both far higher up. **Do not spend the page's visual weight down here.** A calm two-column list is the right ambition; a mosaic competing with the hero is not.
