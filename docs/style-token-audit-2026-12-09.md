# Style and token audit (9 Dec 2026)

Read-only audit of the styling system on staging and prod. Nothing was changed on either server, in theme.json, in Global Styles or in any CSS. This is a report and a proposal only. The owner decides and edits. The campaign brand colour token is deferred (owner) and is not proposed here.

Companion file: `docs/style-token-audit-2026-12-09-hardcoded.csv`, with 624 rows of hardcoded values (file, line, property, value, category, nearest token, verdict). It covers both the staging path and the repo path.

## How this was measured

- **Theme data:** `WP_Theme_JSON_Resolver::get_theme_data()`, `get_merged_data()` and `wp_get_global_stylesheet()` were read through wp-cli on both sites. Staging runs kits-by-wugweb 2.2.2; prod runs 2.2.0.
- **Global Styles:** the four `wp_global_styles` posts were read on each site. The active theme's user post is **24944** (`wp-global-styles-kits-by-wugweb`) on both sites. The other three posts (8868 animal-writes, 25164 authentic, 29981 material-design-google) belong to inactive themes and are not applied. 25164 and 29981 are empty.
- **Theme files:** the staging and prod theme folders were copied to a local scratch folder for reading only. Prod's `theme.json` and `assets/site/theme.json` are byte-identical to the repo at `8833620f`. Staging differs, as described below.
- **Renders:** staging Home, Help, one news single, the Lab campaign and the Animal rights campaign were rendered server-side through wp-cli as an anonymous visitor, because staging is behind a login. Each page was loaded in headless Chrome with its real staging CSS at 375, 768 and 1280 px, and computed styles were read for every visible h1–h6, paragraph, meta/small text and button. Inter could not load from a `file://` page because of CORS, so the fallback font was measured. Sizes, weights and line-heights are unaffected; glyph widths are not exact.

---

## 1. Sync check

### 1a. Global Styles (DB) vs theme.json: **not identical on either site**

The owner's rule is that Styles and theme.json are identical. That rule is broken on both sites.

| Key (user post 24944) | theme.json says | Global Styles says | Site | Which is newer | Intentional? |
|---|---|---|---|---|---|
| `settings.typography.fontFamilies.theme[base].fontFamily` | `"Inter", "Inter Fallback", system-ui, …` | `"Inter", system-ui, …` (no `Inter Fallback`) | staging **and** prod | theme.json. "Inter Fallback" was added to the theme after the font list was saved into Styles. | **No.** The font list in Styles is an old copy. A saved `fontFamilies.theme` list *replaces* the theme's list, so the size-adjusted fallback font (`kits-inter-fallback-inline-css`, which exists to stop layout shift) is never used. Generated CSS on both sites: `--wp--preset--font-family--base: "Inter", system-ui, …`. |
| `settings.typography.fontFamilies.theme[display].fontFamily` | same as above | same old copy | staging **and** prod | theme.json | No. Same cause. |
| `styles.blocks.core/button.typography.fontSize` | `var(--wp--preset--font-size--small)` | `16px` (raw px) | staging only | DB (post modified 29 Nov 2026) | Looks like an edit in Styles → Blocks → Button. Not in theme.json. |
| `…core/button.typography.fontFamily` | `inherit` | `var:preset\|font-family\|base` | staging | DB | Same edit |
| `…core/button.typography.fontStyle` | (unset) | `normal` | staging | DB | Same edit |
| `…core/button.spacing.padding` (left/right) | `spacing--50` (24px) | `spacing--40` (16px) | staging | DB | Same edit |
| `…core/button.spacing.padding` (top/bottom) | `0` | `spacing--0` | staging | DB | Same value, different spelling |
| `…core/button.border` | `1px solid transparent` | `10px solid transparent` on all four sides | staging | DB | **Looks accidental.** A 10px transparent border. Theme CSS currently hides it: rendered buttons measure 1px borders. If that CSS changes, every button grows by 20px each way. |
| `…core/button.shadow` | (unset; hover-only shadow in block CSS) | `var:preset\|shadow\|elevation-2` (always on) | staging | DB | Edit in Styles. Rendered: most `.wp-block-button__link` on staging carry the elevation-2 shadow at rest. |
| `styles.css` | (unset) | `""` | both | – | Harmless empty value |

Prod's post 24944 holds only the font list. Staging's post also carries the button block edit. The two posts differ: staging modified 29 Nov, prod 16 Nov.

Inactive post 8868 (old `animal-writes` theme slug) holds a "custom" Inter font family with 18 Google-hosted woff2 files in `uploads/fonts/`. It is not applied to the active theme. Its only cost is the stored files.

### 1b. Staging vs prod: theme data

The effective theme data was compared after the site layer was merged. Prod merges `assets/site/theme.json` through the `wp_theme_json_data_theme` filter. Staging has that filter commented out and holds one flattened `theme.json` at the theme root. The two give the same result except for these keys:

| Key | Prod | Staging |
|---|---|---|
| `styles.elements.button` `:hover/:focus/:focus-visible/:active` | not set | `background: #2E2E2E` (raw hex), text `on-ink`, focus outline `focus` 2px / offset 2px |
| `styles.blocks.core/button` same pseudo-states + `dimensions.minHeight: 44px` | not set | set (44px touch target) |
| `styles.blocks.core/button.typography` | `fontSize: inherit`, `lineHeight: inherit` | `fontSize: small`, `lineHeight: 1` |
| `core/button.variations.kits-brand :hover/:focus` | not set | `background: #e6a900` (raw hex), text `secondary` |
| `kits-secondary`, `kits-ghost` `:hover/:focus` | not set | `secondary` / `on-ink` |
| `styles.blocks.kits/hero` | set (ink background, `--kit-hero-h`) | **missing** |
| `customTemplates` | prod list | staging list differs (the campaign template entries) |

Palette, gradients, duotone, font sizes, spacing, radii, shadows and layout are **identical** between staging and prod.

The staging-only keys are newer than the repo and prod. They are the 44px button and hover-state work. The repo is behind staging here. `kits/hero` was dropped on staging. Whether that was intentional cannot be confirmed: the staging theme folder has no `blocks/hero/block.json` style counterpart.

### 1c. Staging theme files vs repo (style-relevant only)

| File | State |
|---|---|
| `theme.json` | differs (above) |
| `style.css` | differs |
| `assets/css/kit.css` | differs (staging is newer: FAQ row layout of 6 Dec, among other changes) |
| `tokens/tokens.json`, `tokens.compiled.json` | differ. Staging renamed brand colours to `ink #141414, ink-soft #1e1e1e, paper, kraft #efe4cf, kraft-soft #faf6ee, muted #5f5f5f, line #e4ddd0` and dropped the old `red-soft/green/green-soft/whatsapp #15803d` set |
| `css/aw-home.css` (3 lines), `css/aw-single.css` (6), `campaign/css/campaign.css` (55) | differ |
| `css/kits-bento.css`, `styles/dark.json` | **staging only** |
| 60+ `blocks/*/style.css` + `block.json` | staging only (blocks layer not in the repo at this path) |

### 1d. Generated global stylesheet (`wp_get_global_stylesheet()`)

1. **Flow-layout margins (the problem from earlier today).** `styles.spacing.blockGap = spacing--50` (24px) produces the rules below on both sites:
   ```
   :root :where(.is-layout-flow) > *        { margin-block-start: var(--wp--preset--spacing--50); margin-block-end: 0 }
   :root :where(.is-layout-constrained) > * { margin-block-start: var(--wp--preset--spacing--50); margin-block-end: 0 }
   :where(.wp-site-blocks) > *              { margin-block-start: … }
   ```
   Every child of any flow or constrained group gets 24px of top margin unless theme CSS removes it. This is by design in core and identical on both sites. A synced block or pattern whose wrapper is a default (flow) group therefore inherits 24px gaps between all of its children. This audit found no other stray gap rules.
2. **Broken rule from block custom CSS.** `styles.blocks.core/button.css` starts with `&:hover, &:focus-visible { … }`. Core does not split a comma list after `&`, so the stylesheet on **both sites** contains:
   ```
   :root :where(.wp-block-button .wp-block-button__link){:hover,}
   :root :where(.wp-block-button .wp-block-button__link:focus-visible ){transform: translateY(-1px); box-shadow: …}
   ```
   The `:hover` lift and shadow from theme.json never apply; only `:focus-visible` works. Hover appears to work today only because theme CSS (`kit.css`) adds its own hover.
3. **Core default palette variables are still printed.** `defaultPalette: false` hides the defaults in the editor, but `--wp--preset--color--black`, `--vivid-red` and 10 more are still emitted. Nothing uses them, and this is core behaviour. Noise only.
4. Staging is the only site with a raw `font-size: 16px` in the global stylesheet. It comes from the Global Styles button edit (1a).

---

## 2. Token inventory

### Colour (theme.json palette, same on both sites)

| Slug | Hex | Name | Role / `--kit-*` alias |
|---|---|---|---|
| `primary` | #FFBE1A | Accent | brand yellow → `--kit-color-accent` |
| `primary-dark` | #0062b8 | Accent ink | **blue, not a dark yellow** → `--kit-color-accent-ink`; link hover |
| `secondary` | #141414 | Ink | dark → `--kit-color-ink`; button bg, headings |
| `foreground` | #1e1e1e | Text | body text → `--kit-color-text` |
| `text-muted` | #5f5f5f | Muted | → `--kit-color-muted` |
| `border` | #e4ddd0 | Line | → `--kit-color-line` |
| `canvas` | #F4F4F4 | Page | page bg → `--kit-color-bg` |
| `surface` | #efe4cf | Surface (kraft) | → `--kit-color-surface` |
| `background` | #FFFFFF | Raised | cards → `--kit-color-raised` |
| `on-ink` | #FFFFFF | On ink | → `--kit-color-on-ink` |
| `focus` | #0062b8 | Focus | same hex as primary-dark |
| `error` / `success` / `warning` | #c8102e / #137a3b / #8a5a00 | | status |
| `error-soft` / `success-soft` / `warning-soft` / `info-soft` | #fff2f4 / #eef8f1 / #fff6e0 / #eaf1fc | | tints |
| `whatsapp` | #1f7a44 | | share |

Second layer, `kits-v42.css` (generated): `--neutral-0…10` (#FFFFFF … #000000) and named `--color-*` (peach #E54F30, yellow, ash and others). Third layer, `kit-tokens.css` (generated, 290 custom properties): `--kit-color-*` point at the presets, with **stale hardcoded fallbacks** (`#191919, #2E2E2E, #636363, #DFDFDF, #fef2f2, #15803d, #f0fdf4`). These match the old palette, not the current one. They never show while the presets exist, but they are drift.

Campaign layer, `campaign/css/aw-camp-tokens.css`: nine `--camp-*` roles (primary, primary-ink, surface, accent, mark, on-mark, deep, dark, meta, plus light/cream/art-bg). The defaults point at `--kit-*`. Each campaign overrides them with raw hex: Lab #a3122f/#6b0f22/#1d1418/#5e4c51, Diwali #a14a05/#6e3203/#1b1636, SC stray dogs #3a1730/#5c4654/#fbeee7, community dogs in `campaign-record.css`. Lab keeps a "frozen copy" in `campaign-lab.css` (owner).

**Gradients:** none in theme.json (`defaultGradients: false`, no theme gradients). All 31 gradients live in CSS (§5).
**Duotone:** none.

### Typography

- **Families:** `base` and `display`, both Inter (variable 100–900, self-hosted `assets/fonts/inter/inter-latin.woff2`). The two slugs are identical today. Global Styles overrides both (1a).
- **Weights in use:** 400 body, 500 buttons/nav/meta, 600 h3–h6, 700 h1/h2, 800 (`--kit-weight-display`) on some campaign and home headings. Tokens: `--kit-weight-regular 400 / medium 500 / strong 600 / bold 700 / display 800`.
- **Type scale** (`fluid: false`; each size is a hand-written clamp; px values at 375 → 1280):

| Slug | Name | Size | 375px | 1280px |
|---|---|---|---|---|
| `caption` | Caption | clamp(.625rem … .75rem) | 10 | 12 |
| `label` | XS | clamp(.75rem … .875rem) | 12 | 14 |
| `meta` | Meta | `var(--kit-meta-size)` | 12 | 13 |
| `small` | Small | clamp(.8125rem … .875rem) | 13 | 14 |
| `medium` | Base | clamp(.9375rem … 1rem) | 15 | 16 |
| `large` | Lead | clamp(1rem … 1.125rem) | 16 | 18 |
| `h5` (`--…--h-5`) | Placard | 1rem | 16 | 16 |
| `x-large` | H4 | clamp(1.0625rem … 1.125rem) | 17 | 18 |
| `2-x-large` | H3 | clamp(1.25rem … 1.375rem) | 20 | 22 |
| `3-x-large` | H2 | clamp(1.5rem … 1.75rem) | 24 | 28 |
| `4-x-large` | H1 | clamp(2rem … 3rem) | 32 | 48 |
| `display` | Display | clamp(3rem … 6rem) | 48 | 96 |

- **Line-heights:** body 1.6; `custom.line-height` sm 1.5 / md 1.5 / lg 1.55 / heading 1.15. Headings use `--kit-hN-leading` with fallbacks: h1 1.06, h2–h4 1.2, h5 1.35, h6 1.2. `--kit-leading-body 1.6 / heading 1.2 / display 1.06`.
- **Letter-spacing:** body −0.006em; h1 −0.035em, h2/h3 −0.02em, h4–h6 −0.01em (`--kit-hN-tracking`).
- **Elements:** `heading` (display family, colour `secondary`), h1–h6 sizes as above, **but h4, h5 and h6 all use `x-large`**. `link` inherits, is underlined, and hovers to `primary-dark` with no underline. `button`: secondary bg, on-ink text, pill radius, 500 weight, padding 0 / spacing-50. `caption`: label size, 500, muted.

### Spacing, layout, radius, shadow and other effects

- **Spacing:** `0, 10 (4px), 20 (8), 30 (12), 40 (16), 50 (24), 60 (32), 70 (40), 80 (48), section` (= `--kit-space-section-base`: 48/70/96). Alias layer: `--s-*`, then `--kit-space-1…9`.
- **Layout:** contentSize 1200px, wideSize 1200px. `custom.kits.layout` says content 720 / wide 1200. **The two contradict each other.**
- **Radius:** `control 8px, card 12px, media 12px, pill 9999px`. CSS-only extras: `--kit-radius-hair 2px, mark 3px, xs 4px, hero (= media)`.
- **Shadow presets:** `elevation-1, elevation-2, elevation-3, offset` (brand offset, `--kit-offset` 8px; a second definition sets it to 14px). Mirrored as `--kit-elevation-*`.
- **Opacity:** **no tokens.** 73 raw `opacity` values (§4).
- **Blur and backdrop-filter:** **none anywhere** in the theme CSS. The only `filter` is `grayscale(1)` (7×, campaign document images and the news hero). A `drop-shadow` filter appears once on Lab tier bars.
- **Overlay:** `--kit-overlay: color-mix(ash 60%, transparent)` and `--kit-action-scrim-mix: 78%` exist. Most image overlays use their own `color-mix` percentages (§5).
- **Motion:** `--kit-motion-fast 120ms / base 200ms / slow 320ms / ease / lift −3px`.
- **z-index:** `--kit-z-header 40 / sticky 50 / overlay 100` exist, but 40 raw z-index values bypass them.
- **`--wp--custom--*`:** `line-height.*`, `kits.card.padding/gap`, `kits.layout.content/wide`.

---

## 3. Font hierarchy as rendered (staging)

Body text is 15px at 375, 15.5px at 768 and 16px at 1280, line-height 1.6, on every page. **No page renders an h4, h5 or h6.** The scale in practice is h1/h2/h3 plus fixed 18px card titles.

At 1280 (375 in brackets):

| Page | h1 | h2 | h3 | Card titles (h3) | Meta / small |
|---|---|---|---|---|---|
| Home | **48/700, lh 1.2** [32]: the h1 is the *campaign band title* | 28/700 [24]; **two h2 at 48px (one at 800)** | 22/600 [20]; **one h3 at 28px** (people banner) | 18/600 fixed | `time` 12px fixed; small 12.8px |
| Help | 48/700, lh 1.06 [32] | 28/700 [24] | 22/600 [20] | 18/600 [17] | small 12.8px |
| News single | 48/700 [32] | 28/700; **one h2 at 22px** ("Volunteer") | **18/700** (700, not 600) | – | `time` 12px and 14px |
| Lab campaign | 48/**800**, lh 1.05 [32] | 28/700 [24] | 22/600 but **20px fixed at 375 and 768** (campaign CSS) | 18/600 | `time` 12px |
| Animal rights | 48/700 [32] | 28/700 [24] | 22/600 [20] | 18/600 | `time` 12px |

Where it jumps or collides:

1. **Home h1 is the campaign band, not the page title.** The hero "Not strays. Ours." is in the content, but the only rendered h1 is `aw-camp-band-title`. Two h2 elements ("Help for India's animals…", "India Writes for Its Community Dogs") are 48px, the same size as the h1, and one is heavier (800). Visually there are three h1-sized headings.
2. **h4 = h5 = h6 = 18px** (`x-large`), and h4 is 18px, the same as Lead (`large`) at desktop. The `h5` "Placard" preset (16px) exists but no element uses it.
3. **Card titles are a fixed 18px** on every page and do not scale with the h3 preset. At 375 they sit 2px below an h3 (20px), so the hierarchy is nearly flat on mobile.
4. **Heading weight drifts:** Lab h1 800 vs 700 elsewhere; news-single h3 700 vs 600 elsewhere; Home h2 800 vs 700.
5. **Heading line-height drifts:** Home h1 1.2, other h1s 1.06, Lab h1 1.05. Lab h3 1.2 and 1.3 vs 1.25 elsewhere.
6. **Five small sizes within 2px:** caption 12, `time`/meta 12 (fixed px), small 12.8 (the preset says 14, see below), meta 13, label 14. Readers cannot tell them apart.
7. **The Styles UI does not control the small and lead sizes.** Theme CSS forces `.has-small-font-size{font-size:var(--kit-type-sm)!important}`, and `--kit-type-sm` uses a different clamp above 768. Styles → Typography → Small says 13–14px; the page shows 12–13px. `.has-large-font-size` is also forced to the muted colour with `!important`.
8. **Buttons:** rendered sizes are 14, 16 and 18px at heights 44, 46, 48 and 52 across pages. The Global Styles button size (16px) is overridden by CSS in most places.

---

## 4. Hardcoded values audit

Scope: every non-minified CSS file in the staging theme, 624 hits. Every row is in the CSV. Totals: 191 colours, 137 colour token *definitions* (legitimate), 22 colour fallbacks inside `var()`, 78 font sizes, 73 opacity, 40 z-index, 31 gradients, 27 radius, 37 literal box-shadows, 10 background images, 7 filters.

| Cluster | Where (main files) | Value(s) | Nearest token | Verdict |
|---|---|---|---|---|
| White | aw-camp-band-aw.css, aw-listing.css, aw-sc-card.css, aw-single.css, campaign-lab.css (25×) | `#fff` | `on-ink` / `background` | **Use existing token** (`--kit-color-on-ink` on dark, `--kit-color-raised` on cards) |
| Black | campaign-*.css, aw-single.css (24×) + `#0000` (6×) | `#000` | mostly in `mask`/`-webkit-mask` (the mask colour) | **Legitimately local** for masks. Check the 3 non-mask uses. |
| SC plum | aw-camp-tokens.css, aw-sc-card.css, aw-share.css, campaign-lab.css | `#3a1730` and `rgb(58 23 48 / …)` | `--camp-primary` (SC) | Use `var(--camp-primary)` outside the tokens file (campaign token decision deferred) |
| SC yellows | aw-sc-card.css, campaign-lab.css, campaign.css | `#fde9b0`, `#b06a10`, `#f4e8ee`, `#fbeee7` | `warning-soft`, `warning`, `--camp-cream` | Propose `--camp-*` roles (local to campaign) |
| Lab crimson | aw-camp-band-aw.css, aw-share.css, campaign-lab.css | `#a3122f`, `rgb(40 4 14 / .28)`, `rgb(29 20 24 / .85)` | `--camp-primary` / `--camp-dark` | Use the campaign variables, not repeated hex |
| Button hover | theme.json (staging) | `#2E2E2E`, `#e6a900` | `--neutral-8` (not a preset); no "accent hover" preset | **Propose tokens** `secondary-hover`, `primary-hover` (see §6) |
| Block styles | blocks/*/style.css (staging only) | `#f6c453, #e8590c, #d92d3a, #b01c24, #c0202a, #96212a, #c42d39, #d63a46, #101012, #2d3b2f` | primary / error / secondary | **Review:** 10 one-off reds, yellows and darks in block CSS, outside every token layer |
| Ink scrims and overlays | aw-home.css, kits-bento.css (duplicated), aw-single.css, site.css | `color-mix(ink 25/78/85/88/92%, transparent)` | `--kit-overlay` (60%), `--kit-action-scrim-mix` (78%) | **Propose** `--kit-scrim-strong` / `--kit-scrim-soft` (two steps) |
| White glass | campaign-lab.css, campaign-record*.css | `rgb(255 255 255 / .1, .15, .16, .4, .45, .55, .8)` | none | **Propose** `--kit-on-ink-line` (≈ .16) and `--kit-on-ink-muted` (≈ .8); keep the rest local |
| Literal shadows | campaign-lab.css, campaign-record.css, aw-sc-card.css, kit.css | `0 6px 16px -4px rgb(20 20 20 / 45%)`, `0 18px 40px rgb(40 4 14 / .28)`, `0 1.5rem 3rem -1.5rem rgb(58 23 48/.45)`, … (37) | elevation-1/2/3 | Neutral ones → **use elevation-2/3**. Campaign-tinted ones stay local. |
| Font sizes | style.css (blocks), campaign-lab.css, campaign.css, aw-listing.css + dw-listing.css, kit.css | `.9375rem` (9×), `1rem` (8×), `16px !important` (forms, 3×), `1.4em` (icons), big clamps for stats (`clamp(5rem…8.5rem)`, `clamp(4.5rem,14vw,8.5rem)`) | medium, h5, display | `.9375rem`/`1rem` → **use `medium`/`h5`**. `16px !important` on fields is **legit** (iOS zoom, already `--kit-field-text-size`). Stat clamps: **propose `stat` preset** or keep local. |
| Ghost size tokens | aw-listing.css, aw-single.css, aw-volunteer.css, campaign*.css, aw-directory.css | `var(--kit-type-lg, 1.125rem)`, `--kit-type-h, 1.25rem`, `--kit-type-small, .875rem`, `--kit-radius-md/sm, 8px`, `--kit-radius-card-lg, 1.5rem`, `--kit-color-primary` | **undefined**, so the fallback always renders | **Rename** to the real tokens: `--kit-type-lead`, `--kit-type-h3`, `--kit-type-sm`, `--kit-radius-control`, `--kit-color-accent` |
| Opacity | kit.css (17), campaign-lab.css (14), campaign.css (10) | 0.35, .5, .6, .8, .82, .85, .88, .9 (plus 0/1 for states) | none | 0/1 legit. **Propose** 3 steps (`--kit-opacity-muted .8`, `-faint .6`, `-ghost .35`) for the rest. |
| z-index | aw-single.css, aw-directory.css, kit.css, kits-bento.css, site.css | −2, −1, 0, 1, 2, 3, 20 | `--kit-z-header 40 / sticky 50 / overlay 100` | Values from −2 to 3 are **local stacking** (fine). **Use `--kit-z-*`** for the two `20`s (aw-directory.css:59, site.css:300). |
| Radius | campaign-lab.css, campaign.css, kit.css | `999px` (9×), `2px`, `4px`, `16px`, `1.25rem`, `1.5rem` | `pill`, `--kit-radius-hair/xs`, `card` | `999px` → **`pill`**. 2/4px → `--kit-radius-hair/xs`. 16px/1.25rem/1.5rem → decide: `card` (12) or a new `card-lg`. |
| Duplicated files | `css/aw-listing.css` = `css/dw-listing.css` (byte-identical); `aw-home.css` ↔ `kits-bento.css` share gradients; `campaign-lab.css` ↔ `campaign.css` mostly the same rules (Lab frozen copy, owner) | – | – | Not a token issue, but every hardcoded value is counted twice |

---

## 5. Backgrounds and effects

| Treatment | Defined in | Value | Token? | In Styles → Blocks? |
|---|---|---|---|---|
| Page | theme.json `styles.color.background` | `canvas` #F4F4F4 | ✔ preset | ✔ root |
| Card | theme.json `core/group` variation `kits-card` | `background` + `border` + `card` radius | ✔ | ✔ (block style variation) |
| Ink section | `styles/colours/ink.json` (section style `kits-colours-ink`), also `core/post-content` variation | `secondary` / `on-ink` | ✔ | ✔ |
| `.aw-camp-white` | campaign-lab.css:182 | `--kit-color-raised` | ✔ via `--kit` | ✘ CSS class |
| `.aw-camp-grey` | campaign-lab.css:183 | `--kit-color-bg` | ✔ | ✘ |
| `.aw-camp-dark` | campaign-lab.css:184 | `--camp-dark` (per campaign hex) | campaign var | ✘ |
| `.aw-camp-tint` | campaign-lab.css:531 | `color-mix(--camp-primary 7%, #fff)` | partial (`#fff` raw) | ✘ |
| `.aw-camp-paper`, community-dogs band | campaign-record.css:66 | `--dg-band` | local var | ✘ |
| Hero / cover scrim | kits-bento.css:62–63, 109; aw-home.css:93, 187–188; aw-festive.css:13 | `linear-gradient(color-mix(ink var(--kit-action-scrim-mix) …))`, `to top, ink 88% …` | half (mix % raw) | ✘ (`core/cover` overlay is set per block) |
| Bento tiles (glass) | kits-bento.css:23–24, aw-home.css:148–149 | `linear-gradient(180deg, on-ink 7%/9% → transparent)` | colour ✔, % raw | ✘ |
| Yellow tiles | kits-bento.css:41–42, aw-home.css:166–167 | `linear-gradient(accent 82%/74% → on-ink)` | colour ✔, % raw | ✘ |
| News hero overlay | aw-single.css:91, 332 | `transparent 25% → camp-dark 85%`; `to top, ink 92%` | partial | ✘ |
| Lab card / doc images | campaign-lab.css:242–256 | `filter: grayscale(1); opacity .8/.85` | ✘ | ✘ |
| Lab tier bar | campaign-lab.css:38, 310 | `linear-gradient(camp-line, rgb(255 255 255/.16))`, `drop-shadow(… rgb(255 255 255/.55))` | ✘ | ✘ |
| SC page background art | campaign-lab.css:90, campaign.css:157 | `var(--camp-cream) url(…/img/campaigns/supreme…)` | – | ✘ (legitimately local) |
| Page gradient | site.css:10 | `linear-gradient(180deg, --kit-color-bg → --kit-color-canvas)` | ✔ both | ✘. Note: these two are the same colour, so the gradient is flat |
| Shadows at rest | GS button (staging), kit cards on hover via block CSS | elevation-2 | ✔ | ✔ button (DB only), post-template, cover (`css` key) |
| Blur / backdrop-filter | – | **none** | – | – |

Summary: the core surfaces (page, card, ink) are tokenised and mapped to Styles. Every campaign section tone, every image overlay and every gradient lives in CSS only, with raw mix percentages.

---

## 6. Proposal (for the owner to edit; nothing applied)

### 6a. Restore Styles = theme.json (do first; no visual change except the fallback font)

1. **Global Styles → fonts:** remove `settings.typography.fontFamilies` from user post 24944 on **both** sites (Styles → Typography → reset font families), so the theme's list with `"Inter Fallback"` applies again. Visual effect: none once Inter has loaded; less layout shift before it loads.
2. **Global Styles → Button (staging only):** decide whether the 29 Nov edit (16px, 16px side padding, 10px transparent border, shadow at rest) is wanted.
   - If wanted, move it into theme.json `styles.blocks.core/button`, using presets (`small`/`medium`, not `16px`), and **drop the 10px border**, which looks accidental.
   - If not wanted, reset Styles → Blocks → Button.
   - Either way, post 24944 ends empty and identical on both sites.
3. **Port the staging-only theme.json keys into the repo** (44px buttons, hover/focus states), or drop them, so that repo, staging and prod hold one theme.json. Decide about `kits/hero` (present on prod, missing on staging).
4. **Lock the Style variations.** Selecting *Forest*, *Slate* or *Dark* under Appearance → Styles → Browse writes a whole palette into Global Styles. Forest and Slate still carry the old palette (#191919/#2E2E2E/#DFDFDF). Under the "identical and immutable" rule, the owner may want them removed from the theme, or at least their palettes updated.

### 6b. Token additions and renames (theme.json)

| # | Change | Why |
|---|---|---|
| 1 | Fix `core/button.css`: write `&:hover { … } &:focus-visible { … }` as two rules instead of `&:hover, &:focus-visible` | the hover rule is broken in the generated CSS on both sites |
| 2 | Set `h5` → `var:preset\|font-size\|h5` and `h6` → `medium` (or `label` uppercase); leave h4 on `x-large` | removes h4 = h5 = h6 |
| 3 | Add palette `secondary-hover` (#2E2E2E) and `primary-hover` (#e6a900) | they are raw hex in theme.json button states today |
| 4 | Add `settings.custom.opacity` `{muted: .8, faint: .6, ghost: .35}` → `--wp--custom--opacity--*` (no new shadow presets needed; elevation-1/2/3 cover the neutral cases) | 73 raw opacities |
| 5 | Add `settings.custom.scrim` `{soft: 25%, base: 60%, strong: 88%}` (or reuse `--kit-overlay`) | 8+ overlay mixes with raw percentages |
| 6 | Add `settings.custom.on-ink` `{line: rgb(255 255 255 / .16), muted: rgb(255 255 255 / .8)}` | repeated white-glass values |
| 7 | Optional font-size `stat` (clamp 4.5rem…8.5rem) | the campaign stat numbers repeat the same clamp 4× |
| 8 | Bring `custom.kits.layout.content` (720px) and `layout.contentSize` (1200px) into agreement | they contradict each other |
| 9 | Regenerate `kit-tokens.css` so its `var()` fallbacks match the palette (#141414, #1e1e1e, #5f5f5f, #e4ddd0, #fff2f4, #137a3b, #eef8f1, #1f7a44) | stale fallbacks |
| 10 | Rename ghost variables in CSS: `--kit-type-lg → --kit-type-lead`, `--kit-type-h → --kit-type-h3`, `--kit-type-small → --kit-type-sm`, `--kit-radius-md/sm → --kit-radius-control`, `--kit-color-primary → --kit-color-accent` | they are undefined today, so the fallbacks render |

### 6c. Hardcoded values to replace (no look change; values are equal)

- `#fff` → `var(--wp--preset--color--on-ink)` (text on dark) or `var(--wp--preset--color--background)` (surfaces), 25×.
- `999px` → `var(--wp--preset--border-radius--pill)`, 9×. `2px/4px` radius → `--kit-radius-hair/xs`.
- `.9375rem` → `var(--wp--preset--font-size--medium)` *only where the clamp is acceptable* (it is 15px at 375 and 16px at 1280, so this is a small change at desktop; check each case). `1rem` → `var(--wp--preset--font-size--h-5)`.
- z-index `20` → `var(--kit-z-header)` where the element is a header-level layer.
- Neutral literal shadows → `var(--wp--preset--shadow--elevation-2|3)` *after a visual check* (they are close but not equal).
- Stale `var(--x, #hex)` fallbacks in `blocks/*/style.css` → drop the fallback.
- Leave as they are: mask `#000`, form-field `16px !important`, local z-index −2…3, `opacity: 0/1` state toggles, campaign-specific tints (deferred with the campaign brand token).

### 6d. What belongs in Styles → Blocks (theme.json `styles.blocks`)

| Block / style | Now | Move to |
|---|---|---|
| Button (`core/button` + `kits-brand/secondary/ghost`) | split across theme.json, the GS DB edit and kit.css hover | theme.json only: size, padding, min-height 44px, radius, hover/focus colours, shadow on hover |
| Card (`core/group` `kits-card`) | theme.json ✔, plus `.kit-card` CSS | keep. `.kit-card` CSS should read the same `--wp--custom--kits--card--*` |
| Card title (`core/post-title` in query loops) | fixed 18px in CSS | a `core/post-title` variation `kits-card-title` → `x-large` |
| Post date / meta | `core/post-date` = label ✔; `time` elements 12px raw in CSS | `meta` preset everywhere |
| Campaign section tones (`aw-camp-white/grey/dark/tint`) | CSS classes | `core/group` block style variations (`kits-tone-white`, `-grey`, `-dark`) using `background` / `canvas` / `secondary`. The campaign tint waits for the deferred campaign token. |
| Cover scrim | per-block overlay + CSS gradients | `core/cover` style variation using the `scrim` custom tokens |
| Separator, list `kits-sources`, paragraph `kits-label/note` | theme.json ✔ | keep |

### 6e. Order of work (each step leaves the look unchanged)

1. **Read-only snapshot:** export post 24944 from both sites, so it can be restored.
2. **Fix the broken `&:hover,` rule** (theme.json only). Hover already works through kit.css, so nothing visible changes.
3. **Sync theme.json:** repo ← staging keys (6a.3). Deploy through the normal Deploy check, so that prod = staging = repo.
4. **Empty Global Styles post 24944** on both sites (6a.1–2). Check Home, Help, a news single and both campaigns at 375/768/1280 against the renders in this audit.
5. **Add tokens** (6b 3–8). Additions only; no CSS uses them yet.
6. **Replace equal-value hardcodes** (6c), file by file, starting with the shared kit CSS, then site CSS, then campaign CSS. Leave Lab's frozen copy until the owner says.
7. **Remove `!important` preset overrides** (`.has-small-font-size`, `.has-large-font-size`) once `--kit-type-sm` equals the `small` preset. This is a visible change of about 1px at ≥768 and needs the owner's yes.
8. **Fix the hierarchy** (h5/h6 presets, card titles, Home h1/h2 sizes, heading weight 800/700 drift). These are visible changes and need the owner's yes.

---

## Part 2: mobile-first, accessibility and Android app (scope addition, 9 Dec 2026)

**Primary target:** 375px in an Android WebView. **Method:** the same staging renders, loaded in headless Chrome with mobile emulation (375×800, DPR 2, touch on), then:
- each visible text node walked for its real colour against its real backdrop;
- each focusable element focused in script;
- every tap target measured;
- the 320px reflow tested;
- every font size doubled, to stand in for Android's system font scale at 200%.

**Skills used:**
- `web-quality-accessibility` for the WCAG 2.2 AA criteria and thresholds;
- `wp-block-themes` for the order in which Global Styles, theme.json and theme CSS take effect.

`sleek-design-mobile-apps` was loaded but only drives an external design service, so it was not used. Nothing was sent outside.

### A. Typography at 375 first

| Measure at 375 | Value | Verdict |
|---|---|---|
| Body | 15px / 24px (1.6), Inter 400, −0.006em | Good. Android's guide is ≥14sp body; 1.6 suits long reading. |
| Measure (chars per line) | ~343px column ÷ ~7.5px per char ≈ **45–48 ch** | Good (45–75). Desktop single pages cap at `--kit-measure: 68ch`. |
| h1 | 32px / 700, lh 1.06 (34px); Home 1.2, Lab 800 / 1.05 | Size is fine. **lh 1.06 is too tight for two-line titles on a phone** (and for Devanagari, below). |
| h2 | 24px / 700, lh 1.2 | Good |
| h3 | 20px / 600, lh 1.25; Lab 20px fixed | Good |
| Card titles (h3) | 18px / 600, fixed | **Only 2px below h3 and equal to h4 to h6.** The hierarchy flattens on phones. |
| Small text | caption 10, label 12, meta 12, small 13, `time` 12 (px) | **12px is the real floor.** Measured minimums were never below 12px, but 46 paragraphs on Animal rights and 39 on Lab are 12px (card meta and excerpts). Android's minimum readable size is ~12sp, so 12px is the floor, not a size to repeat at volume. The `caption` preset (10px at 375) exists and is below the floor. |
| Ratio per step | 12 → 13 → 15 → 16 → 17 → 18 → 20 → 24 → 32 | **Seven sizes sit between 12 and 18px.** Readers can't tell them apart: the scale is dense at the small end and jumps from 24 to 32. |
| Letter-spacing | h1 −0.035em, h2/h3 −0.02em | Fine for Latin at 32px. Too tight at 24px and below on low-DPI Android screens. Wrong for Devanagari (below). |
| Fluid sizing | Hand-written clamps; `fluid: false`. `.has-small-font-size` is overridden by `--kit-type-sm` (a different clamp) with `!important` | Works, but the Styles UI does not set what renders (§3 item 7) |

**Hindi / Devanagari.** 9 published items contain Devanagari: 4 posts (13798, 17307, 17308, 20472) and 5 directory listings with Hindi in the **title** (18093, 18117, 18201, 18248, 18316). Only 2 of the 9 mark it with `lang="hi"`.
- The theme ships **only `inter-latin.woff2`** (48 KB). Devanagari falls back to the system font, which is Noto Sans Devanagari on Android. That is acceptable, but:
  1. Inter's negative tracking (−0.02 to −0.035em) is applied to Devanagari headings. That squeezes conjuncts and matras.
  2. h1 lh 1.06 clips the upper matras (ि ी ें) and lower marks (ु ृ) on two-line Hindi titles. Listing titles are h1.
  3. Mixed Latin/Devanagari titles render in two fonts with different x-heights.
- Fix (CSS-only): `:lang(hi), :where(h1,h2,h3):has(:lang(hi)) { letter-spacing: 0; line-height: 1.35 }`, and mark Hindi text with `lang="hi"` at source (content). A real fix for listing titles needs `lang` in the listing template (owner/content).

**Font loading on mobile.** One preloaded file (`inter-latin.woff2`, 48 KB, variable 100–900, `font-display: swap`) on every page. That is a light cost. However, the "Inter Fallback" metric-matched face is defined (`kits-inter-fallback-inline-css`) but **never used**, because Global Styles drops it from the font stack (§1a). So every first visit shifts layout when Inter swaps in.

### B. Accessibility, WCAG 2.2 AA (staging, 375)

**Contrast: token pairs** (ratio; ✘ = fails 4.5:1 for normal text):

| text \ bg | background #FFF | canvas #F4F4F4 | surface #efe4cf | secondary #141414 | primary #FFBE1A | soft tints |
|---|---|---|---|---|---|---|
| foreground #1e1e1e | 16.7 | 15.2 | 13.2 | ✘ 1.1 | 10.0 | 14.7–15.5 |
| secondary #141414 | 18.4 | 16.8 | 14.6 | – | 11.1 | 16.2–17.1 |
| text-muted #5f5f5f | 6.4 | 5.8 | 5.1 | ✘ **2.9** | ✘ 3.8 | 5.6–5.9 |
| primary-dark #0062b8 (link hover) | 6.1 | 5.6 | 4.9 | ✘ 3.0 | ✘ 3.7 | 5.4–5.7 |
| error #c8102e | 5.9 | 5.4 | 4.7 | ✘ 3.1 | ✘ 3.5 | 5.2–5.5 |
| success #137a3b | 5.4 | 4.9 | ✘ **4.30** | ✘ 3.4 | ✘ 3.3 | 4.8–5.0 |
| warning #8a5a00 | 5.9 | 5.4 | 4.7 | ✘ 3.1 | ✘ 3.6 | 5.2–5.5 |
| primary #FFBE1A (yellow as text) | ✘ 1.7 | ✘ 1.5 | ✘ 1.3 | 11.1 | – | ✘ ~1.5 |
| on-ink #FFF | – | – | – | 18.4 | ✘ 1.7 | – |

- White on `whatsapp` 5.4, on `error` 5.9, on `success` 5.4, on `primary-dark` 6.1: all pass.
- **Rules the palette implies:**
  - `text-muted`, status colours and `primary-dark` must never sit on `secondary` (ink) or `primary` (yellow).
  - `success` must not sit on `surface`.
  - Yellow is never text on light backgrounds.
  - The CSS already uses `color-mix(on-ink …)` for muted text on dark. Keep that; there is no "muted on ink" token, and one would help (`on-ink-muted` ≈ white at 0.8 = 11.9:1).
- **Non-text (1.4.11, 3:1 needed):**
  - `border` #e4ddd0 is **1.35:1 on white and 1.23:1 on canvas**. Fine for decorative card edges, but it must not be the only edge of a control. Fields use `--kit-field-border` = `--neutral-5` #7D7D7D (≈4.1:1). That passes.
  - Focus `#0062b8`: 6.1 on white, 5.6 on canvas, 4.9 on kraft. On ink it is only **3.0:1**, right at the limit. Dark sections switch the focus colour to yellow (`.kit-dark { --kit-color-focus: yellow }`, 11.1:1). Good.

**Contrast: campaign tones and overlays:**

| Pair | Lab | Diwali | SC stray dogs | Community dogs |
|---|---|---|---|---|
| campaign primary on white / grey / tint | 7.8 / 7.1 / 6.9 | 6.0 / 5.5 / 5.4 | 15.6 / 14.2 / 13.7 | **#ffa500: never text** (2.0 on white) |
| white on campaign primary | 7.8 | 6.0 | 15.6 | ✘ **1.97** (uses ink text, 9.3: OK) |
| white on `--camp-dark` | 18.0 | 17.3 | 15.6 | – |
| white @0.8 opacity on dark | 11.7 | 11.3 | 10.4 | – |
| `--camp-meta` on white / grey / tint | 8.0 / 7.3 / 7.0 | 8.5 / 7.7 / 7.6 | 8.5 / 7.8 / 7.5 | – |

- SC status dot `#b06a10` on `#fde9b0`: 3.55. Decorative only. OK as a graphic; fails if it is ever text.
- **Image overlays, worst case (white area of the photo behind the text):**
  - ink scrim 25% → white text **1.7** ✘;
  - 60% → 4.8 (just passes);
  - 78% → 9.2; 85–92% → 11.9–14.9.
  - Core cover `dim-60` with `foreground` (Home hero) → **4.4** ✘ for normal-size text. The Home hero's caption-size line ("India Writes for Its Community Dogs…", 10–12px) sits on that cover.
  - site.css:290 uses the 25% scrim. It is safe only while no text sits on the light part of the photo.
  - The probe found **30 text nodes on images on Home, 11 on Lab and 4 on Animal rights**. Their contrast depends on the photo and needs a visual check per image.
- **Measured failures on rendered pages:** none on Home, Help, news single or Animal rights (after resolving `color-mix()` backgrounds). Lab has one: a 12px white date "16 Oct 2026" whose computed backdrop is white. It is probably a timeline label positioned over the dark band, so it needs a visual check.

**Focus visible (2.4.7) and not obscured (2.4.11):**
- Every focusable element checked (up to 80 per page) shows a ring: either its own 3px outline, or the ring on the card or tile around it (`:has(:focus-visible)`). **Pass.**
- **Risk:** the fixed bottom bars sit over the lower 60–70px of the screen: `.kit-sticky-help` (z 50) on phones, `.aw-sticky-cta` on campaigns, `.aw-help-bar` (sticky) on Help.
  - `scroll-padding-bottom` is set for the campaign CTAs, but not for `.kit-sticky-help` or `.aw-help-bar`.
  - When the Android keyboard opens, the WebView resizes and the bars ride up with it. The focused newsletter or letter-tool field can then be covered.
  - Nothing in the theme hides the bars while a field has focus. There is no `visualViewport` or `interactive-widget` handling.

**Target size (2.5.8 AA 24px; Android 48dp):**

| Target | Size at 375 | AA 24 | Android 48dp |
|---|---|---|---|
| Footer social icons (5 per page, every page) | **22×22** | ✘ | ✘ |
| Footer "Wugweb (external site)" credit | 64×**19** | ✘ (not inline in a sentence) | ✘ |
| Help: "Injured street dog / Injured bird / Wild animal" links | 88–137×**20** | ✘ unless the whole tile is the target | ✘ |
| News: "Read the original ↗", "World Wildlife Day 2026" | 128×22, 226×23 | ✘ | ✘ |
| Lab: rule chips (`aw-rule-chip`) | ×**28** | ✔ | ✘ |
| Buttons (`.wp-block-button__link`), follow/share buttons | ×**44** | ✔ | ✘ (44 < 48) |
| Header small button | ×46 | ✔ | ✘ |
| Find-help buttons, form submit | ×48 | ✔ | ✔ |

`--kit-size-target` is 44px (iOS HIG). For an Android-first app, **48px** is the target.

**Other checks:**
- **Heading order (1.3.1):** no skipped levels on any page. Each page has one h1. On Home that h1 is the campaign band, not the page's own title (§3).
- **Link text (2.4.4):** no empty or generic link text ("read more", "here") found. External links carry "(external site)" / "(opens in a new tab)". **Pass.**
- **Images:** 0 `<img>` without `alt`. `<html lang="en-IN">` is set.
- **Reflow (1.4.10):** no horizontal scroll at 375 or 320. **Pass.**
- **Text resize 200% (1.4.4) / Android font scale:** with every font size doubled at 375, there is still no horizontal overflow. But text is clipped by `overflow: hidden` / `line-clamp`: 42 elements on Home, 13 on Help, 44 on news, 75 on Lab, 102 on Animal rights. Examples: card meta rows (dates), `kit-tag-text` chips, card excerpts (`kit-minicard-line`), and the Home campaign band ("Decision awaited · letter"). Card excerpts are also reachable through their link, but **dates, tags and the band status lose content**. That is a 1.4.4 failure at large Android font scale.
- **Reduced motion (2.3.3):** 85 `prefers-reduced-motion` blocks, and view transitions are gated. **But** the theme.json block `css` (button lift, `core/cover` lift, `core/post-template` card lift, `core/image` 1.02 zoom) is printed by Global Styles **without** a reduced-motion guard.
- **Hover on touch:** the same theme.json hover rules are not wrapped in `@media (hover: hover)`. The theme CSS uses that guard 304 times. On Android a tap can leave a card "lifted" (sticky hover).
- **Dark mode:** no `prefers-color-scheme` anywhere. `styles/dark.json` (staging) is a manual style variation only. Android "force dark" in WebView may auto-darken the site unpredictably unless the app disables it.

### C. Capacitor / Android app UX

**Capacitor config: not found.** There is no `capacitor.config.*`, `android/` folder, `AndroidManifest.xml` or `@capacitor` dependency in this repo (all worktrees), on the staging or prod server, or in the sibling Animal Writes folders. Other projects on this Mac (ikan2, musiclinkd-app) have Capacitor configs, but they are different apps and were not used. **Ask the owner where the app project lives.** Until then, everything below is what the *website* does that the app shell will inherit.

| Topic | What the site does today | Problem in an Android WebView | Fix |
|---|---|---|---|
| Safe areas | `env(safe-area-inset-*)` is used 24× (sticky help bar, campaign CTAs, mobile menu top/bottom) | The viewport meta is `width=device-width, initial-scale=1`, **without `viewport-fit=cover`**, so every `env(safe-area-inset-*)` resolves to 0. The sticky header has no top inset. On Android 15+ (edge-to-edge enforced), the app must either pad natively or the page needs `viewport-fit=cover`. | Add `viewport-fit=cover` (theme `wp_head`; CSS/PHP, not theme.json). Add `padding-top: env(safe-area-inset-top)` to the sticky header. Or set Capacitor's Android edge-to-edge/margins option in the app config (owner/app). |
| Status bar / theme colour | No `<meta name="theme-color">` | Chrome/PWA and the Capacitor status bar default to white or grey, not the brand ink/yellow | Add `theme-color` #141414 (or #F4F4F4) and set Capacitor StatusBar to match |
| PWA / offline | No `<link rel="manifest">`, no service worker registered. Leftover `pwa-amp-manifest.json`, `pwa-amp-sw.js` and `pwa-amp-sw.html` at the web root on staging and prod, from an old "pwa-for-wp" plugin (not active), with an icon URL under that plugin | No offline page and no install prompt. The stray files are dead weight and may confuse audits. | Decide PWA vs Capacitor-only. Remove or replace the stray `pwa-amp-*` files (owner; server change). A minimal offline fallback page matters for a help site ("Call 112/1962" must work offline). |
| 100vh vs dvh | No `100vh`. Uses `100svh` (hero height) and `100dvh` (mobile menu) | Correct | Keep |
| Tap highlight / `:active` | `-webkit-tap-highlight-color` set in only 2 places; `:active` styles in 64 rules (help bar has a scale press state) | Android's default grey/blue tap flash shows on most links and cards, on top of the theme's own pressed states | Set `-webkit-tap-highlight-color: transparent` globally **only where** a visible `:active` style exists |
| Overscroll | `overscroll-behavior: contain` on the menu, directory and campaign drawers | Fine. The body keeps the default glow. | Optional `overscroll-behavior-y: none` on `html` inside the app only |
| Sticky bars vs keyboard | Fixed bottom bars with hide-on-scroll JS; nothing reacts to the keyboard | Bars ride up over the focused field (2.4.11) | Hide `.kit-sticky-help`, `.aw-sticky-cta` and `.aw-help-bar` while `body:has(input:focus, textarea:focus, select:focus)` (CSS-only). Or use `interactive-widget=resizes-visual` in the viewport meta. |
| Hardware back button | No handling in the theme (expected) | Must be handled in the app: Capacitor `App.addListener('backButton')` → `history.back()`, else exit | App config/code (owner) |
| `tel:` and external links | Help uses `tel:` links (112, 1962, helplines). External links open in a new tab. | In a WebView, `tel:` and `target=_blank` do nothing unless the app forwards them (Capacitor allowNavigation / Browser plugin / intent handling) | App config: route `tel:`, `mailto:`, `whatsapp:` and external hosts to the system |
| Font scaling | Fonts in rem/clamp, so they follow `textZoom` | WebView `textZoom` follows the system font size, depending on the app's WebView settings. At 200%, dates, tags and the campaign band clip (B). | Fix the clipping (CSS). Decide `textZoom` behaviour in the app. |
| Dark mode | None | WebView may force-darken | App: disable algorithmic darkening, or ship real dark tokens later |
| Hover | 304 `@media (hover: hover)` guards in CSS; theme.json block hovers unguarded | Sticky hover after a tap on cards, covers and buttons | Wrap theme.json block `css` hovers in `@media (hover: hover)` (theme.json; owner) |

### D. Ranked fix list (mobile and a11y blockers first)

| # | Issue | Evidence | Fix | Where | Effort |
|---|---|---|---|---|---|
| 1 | Safe-area insets are dead (`env()` = 0) | Viewport meta has no `viewport-fit=cover`; 24 `env()` uses; sticky header has no top inset | Add `viewport-fit=cover` + header `padding-top: env(safe-area-inset-top)` (or native insets in the app) | CSS/PHP (`wp_head`) + app | S |
| 2 | Sticky bottom bars cover focused fields when the keyboard is open | `.kit-sticky-help` fixed, z 50; `.aw-sticky-cta`; `.aw-help-bar` sticky; no keyboard handling | Hide the bars on `:has(:focus)` in a field; add `scroll-padding-bottom` for help bars | CSS-only | S |
| 3 | Text clipped at large Android font sizes | 200% text: 42–102 clipped elements per page (dates, tags, campaign band status) | Drop `overflow: hidden` / fixed heights on meta rows, chips and the band; allow wrap; line-clamp only on excerpts | CSS-only | M |
| 4 | Tap targets under 24px | Footer social 22×22 (every page); credit 64×19; Help tile links ×20; news source links ×22–23 | 44–48px minimum on social and credit; make the Help tiles the target; pad source links | CSS-only | S |
| 5 | Targets under Android 48dp | Buttons ×44, follow/share ×44, chips ×28, header ×46 | `--kit-size-target: 48px` (and chips ≥40 with spacing) | CSS token (`kit-tokens`) | S |
| 6 | No offline fallback; stray PWA files | No manifest/SW; `pwa-amp-*` files at root (staging + prod) | Offline page with helplines (app or SW); remove the stray files | App + server (owner) | M |
| 7 | `tel:` / external links / back button in the app | No Capacitor config found | Route `tel:` / `mailto:` / externals to the system; back button → history | App config (owner) | S–M |
| 8 | Home hero caption on a 60% dim cover: 4.4:1 worst case | `dim-60` foreground cover; caption-size text over the photo | Dim 70% or a bottom scrim ≥78% behind text; caption ≥ small | Block setting (content) + CSS | S |
| 9 | "Inter Fallback" unused → layout shift on every first visit | Global Styles font list drops it (both sites) | Reset the Styles font families | **Global Styles (owner)** | XS |
| 10 | Hover lift and zoom ignore reduced motion, and stick after a tap | theme.json block `css` on button, cover, post-template, image | Wrap in `@media (hover:hover) and (prefers-reduced-motion:no-preference)`; fix the `&:hover,` rule | **theme.json (owner)** | S |
| 11 | Devanagari: negative tracking + tight h1 line-height; 7 of 9 items lack `lang="hi"` | 9 items; 5 Hindi listing titles are h1 | `:lang(hi)` tracking 0 / lh ≥1.35; add `lang` at source | CSS + content (owner) | S |
| 12 | Small sizes too dense; 12px used at volume; 10px `caption` preset | 46× 12px paragraphs (Animal rights), 39× (Lab); 7 sizes between 12 and 18px | Floor at 13px (meta/label) on phones; retire `caption` or set it to 12; merge label/small/meta | **theme.json presets (owner)** + CSS | M |
| 13 | Card titles = h4 = h5 = h6 = 18px; flat hierarchy at 375 | §3 | Card titles use the `x-large` preset (17px at 375, 18 at 1280) instead of a fixed 18px; raise the h3 preset floor to 21–22px at 375 so h3 clears card titles; h5 → the 16px `h5` preset, h6 → `medium` | **theme.json (owner)** | S |
| 14 | h1 line-height 1.06 on two-line phone titles | h1 32/34px | h1 lh 1.15 below 768 | theme.json/CSS | XS |
| 15 | `text-muted`/status on ink and `success` on kraft fail contrast | Table B | Document the pair rules; add `on-ink-muted` | theme.json token (owner) | XS |
| 16 | No `theme-color`; no dark-mode policy | Head has neither | Add `theme-color`; disable WebView force-dark in the app | PHP + app | XS |
| 17 | Global tap highlight | 2 rules only | `-webkit-tap-highlight-color: transparent` where `:active` exists | CSS-only | XS |
| 18 | Lab 12px white date on a computed white backdrop | Lab, 375, 1:1 measured | Visual check; set an explicit backdrop | CSS | XS |

Part 1's sync items (§6a: Global Styles reset, the 10px button border, porting staging's theme.json) remain prerequisites for every theme.json row above.

## Questions for the owner

1. Global Styles button edit on staging (29 Nov: 16px text, 16px side padding, **10px transparent border**, shadow at rest): keep it (move it into theme.json) or reset it?
2. May the font list saved in Styles be reset on both sites, so the theme's "Inter Fallback" applies?
3. Staging-only theme.json keys (44px buttons, hover/focus colours) and the missing `kits/hero` style: is staging the truth, to be ported into the repo?
4. Style variations *Forest*, *Slate* and *Dark* can overwrite the palette from Appearance → Styles in one click. Remove them, update them, or leave them?
5. Home: should the campaign band title stay the page's only h1, and should the two 48px h2 headings stay h1-sized?
6. h5/h6: use the existing `h5` "Placard" (16px) and `medium` presets, or keep all three at 18px?
7. Content width: is it 720px (`custom.kits.layout.content`) or 1200px (`layout.contentSize`)?
8. May `.has-small-font-size` / `.has-large-font-size` stop overriding the Styles presets? Small text would grow about 1px at ≥768.
9. Where does the Android (Capacitor) app project live? It is not in this repo or on the server, so the config (edge-to-edge, status bar, back button, `tel:`/external link routing, textZoom, force-dark) could not be checked.
10. Is the app Capacitor-only, or should the site also be a PWA (manifest + offline page with the helplines)? And may the stray `pwa-amp-*` files at the web root be removed?
11. Tap target standard: 48px (Android) instead of today's 44px?
12. Smallest text on phones: is 13px the floor (retiring the 10px `caption` preset and most 12px meta)?
