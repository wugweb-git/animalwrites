# Style fixes that need the owner (9 Dec 2026)

Companion to `docs/style-token-audit-2026-12-09.md`. These are **not applied**. They change Global Styles (post 24944, both sites) or theme.json, and the owner decides them. Nothing here was written to staging or production.

Staging's CSS-only fixes are in `tools/deploy/mobile-fixes-staging.sh` (not applied by the builder).

## 1. Font list: restore "Inter Fallback"

Global Styles on both sites has dropped the fallback from the font list. theme.json still has it.

Reset the font families in Styles → Typography → Font families to the theme.json values (post 24944 on staging and on production):

| Slug | Exact fontFamily string (theme.json) |
|---|---|
| `base` | `"Inter", "Inter Fallback", system-ui, -apple-system, "Segoe UI", sans-serif` |
| `display` | `"Inter", "Inter Fallback", system-ui, -apple-system, "Segoe UI", sans-serif` |

Owner action: Styles → Reset (the font-family reset), or re-enter the string above. Check that Global Styles and theme.json then match.

## 2. The 29 Nov button edit: keep or revert

Staging Global Styles has a button edit from 29 Nov that theme.json does not have:
- text 16px
- side padding 16px
- a 10px transparent border (the `elements.button.border` in theme.json is `1px solid transparent`)
- an elevation-2 shadow

Also: theme.json's button `css` uses `&:hover, &:focus-visible` and compiles to a broken `{:hover,}` rule. Fixing the selector list is a theme.json change, not a Styles change.

Options:
- **Revert (recommended for mobile tap size):** Styles → Blocks → Button → Reset. The theme.json button then applies: `1px` transparent border, `--wp--preset--spacing--50` side padding. Tap height is then handled by the CSS fix in `site.css` (min-height `--kit-size-control`, 48px, on coarse pointers only).
- **Keep:** move the values into theme.json using presets only (no 10px border, no new tokens). That is a separate change for the owner to approve.

## 3. h1 line-height

Current: `elements.h1.typography.lineHeight` = `var(--kit-h1-leading, 1.06)`.

Option: 1.15 for small screens. Global Styles has one value for all breakpoints, so 1.15 applies everywhere unless it is set in the CSS file as a media query. Recommended: keep 1.06 in Styles and let the owner decide the mobile value in CSS. (The 1.06 is tight for Hindi headings, which the `lang="hi"` fix already gives `line-height: max(1.35, var(--kit-leading-heading))`.)

## 4. Small-size steps

Current clamps (theme.json, `settings.typography.fontSizes`):

| Slug | Current value | At 375px |
|---|---|---|
| caption | `clamp(0.625rem, 0.5682rem + 0.2424vw, 0.75rem)` | 10px–12px |
| label | `clamp(0.75rem, 0.6932rem + 0.2424vw, 0.875rem)` | 12px–14px |
| small | `clamp(0.8125rem, 0.7841rem + 0.1212vw, 0.875rem)` | 13px–14px |
| meta | `var(--kit-meta-size)` | check the variable's value on the live theme |

Proposal: a 13px floor at 375px for caption and label, so the smallest text does not drop below 13px on phones:
- caption: `clamp(0.8125rem, 0.8rem + 0.1vw, 0.8125rem)` (flat 13px)
- label: `clamp(0.8125rem, 0.7841rem + 0.1212vw, 0.875rem)` (13px–14px, same as small)

The owner decides whether caption and label stay separate. Re-measure at 375 after any change.

## 5. Order of work

1. Font list (section 1): restores a fallback, no visual change expected.
2. Button (section 2): decide keep or revert, then re-run the 375 tap-target check.
3. Small-size floor and h1 (sections 3–4): visual change, owner review on staging first.
