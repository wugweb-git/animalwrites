# Where things live (owner rule, 11 Dec 2026)

One rule for production and staging. The theme in git is the merged source for both sites; the database holds only content, menus and reusable blocks.

| What | Lives in | Rule |
|---|---|---|
| Templates (pages, news, campaign, 404) | Git: `themes/kits-by-wugweb/assets/site/templates/` (site), `themes/kits-by-wugweb/templates/` (base) | Theme only. Never saved in the Site Editor. |
| Header, footer, sidebar, newsletter (template parts) | Git: `themes/kits-by-wugweb/assets/site/parts/` | Theme only. A database copy is set to draft after a backup. |
| Patterns (sections inserted into pages) | Git: `themes/kits-by-wugweb/assets/site/patterns/` | Theme only. New sections become pattern files by PR. |
| Theme styles (`theme.json`, tokens, theme CSS) | Git: `assets/site/theme.json`, `tokens/`, `assets/site/css/` | Theme only, unchanged unless the owner says. |
| Saved style changes (Site Editor → Styles) | Database (`wp_global_styles`) | Kept empty. Anything still needed moves into the theme by PR first. |
| Saved styles of themes not in use | Database | Left alone; unused. |
| Custom fields (SCF field groups) | Git: `assets/site/acf-json/` | Plugins keep their own fields. |
| Site code (functions, hubs, blocks) | Git: `assets/site/includes/`, `assets/site/content/`, `inc/`, `themes/kits-by-wugweb/blocks/`, `plugins/*` | By PR. Kits Core code is Boy 1's. |
| Navigation menu | Database (`wp_navigation`) | Copy tracked in git (to add to the drift check). |
| Reusable blocks (`wp_block`) | Database | Kept in step with git through `tools/blocks-import/manifest.json`, keyed by slug, never by ID. Colours use theme palette presets, not hex. Text is left-aligned by default (the preset). |
| Content (pages, posts, news, campaigns, media, listings) | Database and uploads | Covered by backups. Never deleted without asking; unpublish to draft. |

## State on 11 Dec 2026

- **Templates, header, sidebar, patterns:** from the theme on both sites; no database copies.
- **Footer:** from the theme on both sites. Production's database copy (post 37336) was set to draft after a backup (`~/aw-backups/prod-footer-part-20261210-210707/`). Footer text and its 33 links are unchanged, and the `data-menu="footer"` analytics tag is back.
- **Newsletter part:** from the theme on both sites. Staging's database copy (post 35233) was set to draft after a backup (`~/aw-backups/staging-newsletter-part-20261210-210817/`).
- **Staging's theme files on disk lag git** (for example, the footer lacks `data-menu="footer"`, and the newsletter part differs). Bringing staging's theme in line with git is the next merge step.
- **Saved style changes:** production 663 bytes, staging 1,295 bytes. Boy 4 is comparing them with the theme before anything is cleared.
- **Reusable blocks:**
  - The 34 imported blocks (3 Dec) and the 6 staging-only blocks (`list`, `listing`, `listing-2`, `listing-3`, `xff`, `zd`) are kept.
  - They are being recoloured to theme palette presets on staging first; production follows after the owner's check.
  - Backup of the staging rows: `~/aw-blocks-recolour-20261210-205550/`.
- **Kits Core:** never enabled on staging (owner).
