# Staging

`staging.animalwrites.in`: a private test copy of the live site. It runs the same code as live and a copy of live's
database. **That copy keeps live's personal data** (users, FluentCRM contacts, MailWeb's mailbox, stored tokens), so it is
never indexed, only signed-in users can see it, and it sends no email and makes no outside requests. The guard that
does this is the must-use plugin `aw-staging-guard.php` (`tools/staging/staging-guard.php` in this repo), not a plugin.

**Status (28 Nov 2026):** staging holds a full copy of live's database taken that day, with live's code, themes and
plugins copied over it. The Kits plugins and the Kits theme on staging are a newer test build, see "Level with live" below.
Its `aw_deploy` is a detached checkout of `origin/wordpress` at `415e4ad`, the same commit as live that day; it follows no staging
branch, and there is none (the old `ux-audit` branch, which the checkout tracked from 15 Oct until 11 Nov, is deleted on
GitHub). The hPanel Git setting for staging could not be read from the server. Deploys still go `wordpress-dev` → Deploy
check → `wordpress` (live); staging is not part of that chain (owner, 24 Oct: `docs/pending.md`, "Decided: never /
dropped"). The one-time hPanel steps at the end are the original plan, not what is in use.

## Refresh from live, for before/after checks (owner, 11 Nov 2026)
The staging site lives in `~/domains/staging.animalwrites.in/public_html` (not under the live folder). Refresh it
with `tools/staging/refresh.sh [git-ref]`, run on the server. That copy keeps live's personal data, so:
- `tools/staging/staging-guard.php` goes in first as a must-use plugin: no email, no outside requests, noindex,
  signed-in users only. It is on when `AW_STAGING` is set in staging's `wp-config.php` (the script's first step, so
  it holds while the imported database still has live's address), or when the host starts with `staging.`.
- WordPress cron is off (`DISABLE_WP_CRON`); MailWeb (live mailbox) and UpdraftPlus (remote backups) are off.
- Pictures load from live's address; nothing is written to live.
- The code is `origin/wordpress` (live) unless a ref is given. For a 0-difference check: refresh, record each page
  type, check out the branch in staging's `aw_deploy`, record again, compare.
`tools/staging/copy-db.sh` is the older copy that removes personal data; it does not set up plugins or the guard.

## Level with live, 28 Nov 2026 (owner)
Staging had last been refreshed on 11 Nov. On 28 Nov it was brought level with live in steps; what it is now:
- **Database: a full copy of live's** (153 live tables, taken 11:43 UTC; staging's own 5 extra tables were left). The
  live address in the data was replaced with `https://staging.animalwrites.in` (about 164,000 replacements, `guid`
  columns skipped), `blog_public` is 0, UpdraftPlus is switched off (live has it on), and WordPress core, `wp-config.php`
  and the guard were not touched. Users and password hashes are live's (the same four logins, the same passwords work).
  Live kept moving after the dump, so counts differ slightly (for example 395 more attachments on live). **The copy keeps
  live's personal data and stored tokens;** the guard blocks mail and every outside request, and WordPress cron is off.
- **Code:** WordPress core, `wp-admin`, `wp-includes`, `aw_deploy`, every theme and plugin copied from live
  (checksums: 0 differing files). `.htaccess` is live's without the redirects to `https://animalwrites.in`. `ads.txt` and the
  `pwa-amp-*` files are copied with the host changed. Not copied: `wp-config.php` (staging keeps its own database and
  `AW_STAGING`), the backup config file with live's credentials, logs and cache folders.
- **Kits test build (not live's code):** the seven Kits plugins are the `d073f5e` build as real folders (not the
  symlinks into `aw_deploy` that live has), with the seven site layers in `wp-content/mu-plugins/animalwrites-*`; the Kits
  theme is 2.2.2 without the site's `assets/site/` layer, because that layer fatals with the plugin layers
  (`aw_post_types()` is declared twice). So staging's pages do not yet look like live's. Rolling back:
  `~/aw-release/rollback-d073f5e.sh`.
- **Uploads:** only the files the pages showed on 28 Nov were copied, plus later additions; live's uploads are 4.4 GB.
- **Undo:** files `~/aw-backups/staging-files-before-d073f5e-20261128-1657.tgz`; database before the full copy
  `~/aw-backups/staging-db-before-db-sync-20261128-1141.sql.gz`; live's dump that was imported
  `~/aw-backups/prod-db-for-staging-sync-20261128-1141.sql.gz` (it holds personal data: delete it when not needed).
Full report: `docs/staging-check-2026-11-28.md` in the Kits repo. A real refresh (`refresh.sh`) would replace the
database with live's again, so run it only when current content is wanted, and check the guard and `AW_STAGING` are still in
place afterwards.

## One-time setup in hPanel (owner) — the original plan, not in use
1. **Subdomain:** Websites → animalwrites.in → Domains → Subdomains → create `staging` (folder `public_html/staging`).
2. **WordPress files:** install WordPress in that folder (Auto Installer), with its own new database. Note nothing.
3. **Git:** Advanced → Git → add the repository `wugweb-git/animalwrites`, branch `staging`,
   folder `public_html/staging/aw_deploy`, with auto-deployment on (same as the live site's `wordpress` branch).
Then link the themes and plugins, copy the database (`tools/staging/copy-db.sh`) and switch
the deploy check to: `wordpress-dev` → checks → `staging` → checks and screenshots on staging → `wordpress` (live).
