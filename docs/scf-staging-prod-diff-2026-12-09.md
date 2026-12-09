# SCF: staging to prod diff (9 Dec 2026, read-only)

Source: the two ACF exports the staging audit session made (staging 50 definitions, prod 46). Names and types only; no values. The export folders are not committed (owner to check them for anything sensitive first).

**Rule for any import (owner's "plugin gets first vote" rule and the import tool's no-delete rule):** a staging-to-prod import must not rename a prod key. On prod, DirectoryWeb 1.2.0 reads `aw_*` (`directoryweb_meta_prefix()` returns `aw_`, checked in this repo), so prod keeps `aw_*`. Staging's DirectoryWeb 1.7.0 reads `directoryweb_*` instead, per the staging audit (not in this repo; not checked here), and staging's data is half-migrated across both prefixes. Which name the listing uses long-term is the owner's decision, pending. Until that is decided, no `directoryweb_*` definition is pushed to prod, and no copy or retirement runs on either side. See `docs/scf-plan-removals-2026-12-09.md`.

## Post types and taxonomies

| Item | Staging | Prod | Action |
|---|---|---|---|
| Listing post type | `directoryweb_listing` | `aw_listing` | Keep prod's `aw_listing`. Map with `ACF_LOCATION_MAP=directoryweb_listing=aw_listing`. Do not rename. |
| Card post type | `kits_card` | none | Add only after owner decides it is needed on prod. |
| Plan taxonomies | `planweb_channel`, `planweb_owner`, `planweb_type` | `kits_plan_channel`, `kits_plan_owner`, `kits_plan_type` | Prod names stay. Confirm which key the planweb plugin reads before any change. |
| Media type | none | `kits_media_type` | Taxonomy v2 #2 (retire on prod). Owner decision; not in the import. |
| `aw_campaign` `has_archive` | false | true | Real difference. Owner decision. |
| `aw_legal`, `aw_news`, `aw_opportunity` `has_archive` | false | true | Real difference. Owner decision. |
| `aw_press` `public` | true | false | Real difference. Importing would make prod press public. Owner decision. |

`supports` lists differ only in order on `aw_campaign`, `aw_legal`, `aw_news`, `aw_opportunity`; the sets are the same, so no action.

## Field groups

22 groups exist on both sides (staging `directoryweb_listing_*` groups map to prod `aw_listing_*`).

- **Plugin-owned renames (prod keeps `aw_*`):** the `directoryweb_*` fields in the listing groups (about, address, claimed, hours, online, photos, registrations, and the listing group itself): 44 pairs, plus `directoryweb_email` and `directoryweb_phones` against `aw_email` and `aw_phones`. See `docs/scf-plan-removals-2026-12-09.md`.
- **Prod-only fields (import must keep them; never delete):** `aw_donate_url`, `aw_volunteer_url`, and the registration fields `aw_awbi_code`, `aw_awbi_recognised`, `aw_awbi_renewed`, `aw_awbi_valid`, `aw_darpan_id`, `aw_fcra`, `aw_reg_12a`, `aw_reg_80g`, `aw_reg_act`, `aw_reg_authority`, `aw_reg_date`, `aw_reg_type`, `aw_registration`.
- **Prod field with a blank name** in the registrations group. Investigate before any import; the importer should refuse it.
- **Type difference (owner decision, data risk):** `kits_profile_campaign` and `kits_profile_org` are `post_object` on staging and `number` on prod. An import would change how existing prod values are read. Do not import these two until the owner decides.
- **Staging-only groups (new on prod if the owner approves):** `aw_press`, `kits_campaign`, `aw_listing_registrations_in`, `aw_listing_removed_in`, and `directoryweb_listing` (the plugin's group, retired per the plan).
- **Staging-only field:** `kits_social_about` in the social group.

## Before any apply

1. Owner decides the items marked "owner decision" above.
2. Run the import in dry mode (`ACF_MODE=dry`) against prod with the mapping above, and check it is refused for the blank-name group and the two type changes.
3. Backup of the prod `acf-*` rows outside the web root (the import script does this).
