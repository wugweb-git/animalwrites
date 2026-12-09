# Campaign breadcrumb fix for staging (built 9 Dec 2026, not run on the server)

Symptom: on Type 2 campaign pages (e.g. /campaigns/diwali/, /campaigns/animal-rights-india/) the trail reads "· › Campaign Hub › <title>". The first crumb has no visible label.

## What causes it (read-only check of staging, RankWeb 2.7.0)

- The trail is not in the template. Type 2 (`campaign/templates/type-2.html`) and the header part have no breadcrumb. RankWeb places the trail before the page title.
- **The "·" is the Home crumb.** RankWeb draws Home as an icon. `rankweb_icon('home')` resolves to `includes/core/icons.php`, whose icon set has no `home` entry, and an unknown name draws a plain dot (`<circle r="1">`). The Home link has `aria-label="Home"` but no visible text.
- **"Campaign Hub" links to the home page.** The campaign post type has no archive, so RankWeb's `rankweb_hub_url('aw_campaign')` falls back to `home_url('/')`.

RankWeb has no filter for its icon set or its hub URL, so neither can be fixed in the plugin from the theme.

## What the fix does (theme only, no plugin change)

`inc/breadcrumb-fix.php`, loaded by one `require` in `functions.php`:

1. Rank Math filter `rank_math/frontend/breadcrumb/items` at priority 30 (after RankWeb's 20): on a campaign page, the crumb after Home links to the published `/campaigns/` page. The label stays "Campaign Hub".
2. An inline style on the front end: `.rankweb-crumbs-home svg{display:none}` and `.rankweb-crumbs-home a::before{content:"Home"}`. The word Home shows; the dot goes.

## Run order (orchestrator)

```bash
bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh               # dry run: preflight only
APPLY=1 bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh       # apply; backup dir printed
bash docs/staging-breadcrumb-fix/checks-breadcrumb.sh                  # read-only render check
ROLLBACK=breadcrumb-fix-YYYYMMDD-HHMMSS bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh
```

The render check confirms, server-side: the inline style is registered, the Home crumb is present, and the Campaign Hub link is `/campaigns/` for Diwali (23202) and Animal rights in India (38079). Whether "Home" is visible at the right size needs a signed-in browser check on /campaigns/diwali/.

## Not fixed here

- The campaign hub label "Campaign Hub" is kept. The menu says "Campaigns"; rename only if the owner asks.
- The root cause (RankWeb's missing `home` icon, and no archive for `aw_campaign`) is a RankWeb bug to report upstream.

## Accessibility review (skills: web-quality-accessibility, ui-ux-pro-max)

- The Home word is added by CSS on a link that already has `aria-label="Home"`; the icon is `aria-hidden`. The label is not duplicated for screen readers. Stop-gap until RankWeb is fixed upstream.
- The trail keeps `nav` with `aria-label="Breadcrumb"` and `aria-current="page"` on the last crumb.
- Still to check in a signed-in browser: the word "Home" at 375 px and 1280 px, and that the crumb links keep 24×24 px targets (`web-quality-accessibility` 2.5.8).
