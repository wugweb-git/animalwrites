# Live (before) against staging (after), 1 Dec 2026

`live-2026-12-01-before.json`: read only from live's public REST (`/wp/v2/taxonomies`, `/wp/v2/types`, each taxonomy route with `per_page=100&hide_empty=false`). Only REST-visible taxonomies and types are in it, and `planweb_*` terms need a login, so live shows 0 for them.
`staging-2026-12-01-after.json`: `tools/scf/dump-schema.php` on staging after the SCF imports (including `kits_media_type`).

## Known: staging is the Kits build, or already hand-edited (not defects)
| Line | Live | Staging | Why |
|---|---|---|---|
| Listing type | `aw_listing` | `directoryweb_listing` | Kits build names; the JSON in git uses `aw_listing` |
| Object types of `category`, `post_tag`, `kits_animal` | `aw_listing` | `directoryweb_listing` | same |
| `kits_content_type` object types | no `page` | `page` added | owner added it by hand on staging; the JSON in git has it |
| `kits_content_type` terms | 24 | 26 | staging: Page, Form, Survey, Timeline, Profile added; Notification and Volunteer removed by hand |
| `kits_media_group` terms | 13 | 17 | staging: five usage terms added, Document removed |
| `planweb_*` terms | 0 (REST needs login) | 5, 11, 5 | not readable anonymously on live; unknown |
| Types only on staging | | `aw_press`, `directoryweb_claim`, SCF and Ads types | `aw_press` has REST off on live; the rest are not REST types |
| `kits_media_type` | absent | present, not in REST | new in this PR |
| `rest_base` | `kits_animal` etc. | `false` in the dump | the dump shows the unset default; WordPress uses the taxonomy name, same route |

## Everything else
Same taxonomy names, same object types for `kits_campaign_link`, `kits_place`, `kits_source`, `kits_media_group`, `planweb_*`, `nav_menu`, `wp_pattern_category`; same term counts for `category` (20), `post_tag` (53), `kits_animal` (14), `kits_campaign_link` (5), `kits_source` (537), `kits_place` (820), `wp_pattern_category` (2).
Items tagged per term are not compared: staging's dump holds the term total only.
