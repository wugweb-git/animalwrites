# Staging test kit: campaign port (PR #200)

For the owner or the staging audit session. It installs the 55 theme files of PR #200 onto staging, with a dry run, apply, rollback and render check. This kit was written here but not run: the SSH on this session is read-only, and it has not been pointed at staging.

## Kit identity

- Pinned commit: `ddc5069a6275f411f635593a35ed3c3b3b00d9fa` (PR #200 head at build time). The script refuses to run if that commit is not in the clone.
- Kit hash: printed by every run as `kit hash (payload tar sha256)`. It is the sha256 of the tar built from the pinned commit and `files.txt`.
- If PR #200 gets a new commit (for example the `@package` fix), the kit must be rebuilt with the new `KIT_COMMIT` and a new hash.

## Path mapping

Repo `themes/kits-by-wugweb/<rel>` maps to staging `wp-content/themes/kits-by-wugweb/<rel>`. The first two path parts are stripped. This assumes staging's theme folder is flat, as the owner described. I have not checked staging's layout; the dry run shows NEW, SAME or CHANGED for each file, which is the check.

## Commands

```bash
# Dry run: reads staging, lints, changes nothing
bash docs/staging-campaign-port/apply-campaign-port.sh

# Apply: backs up CHANGED files, installs, then runs the render check
APPLY=1 bash docs/staging-campaign-port/apply-campaign-port.sh

# Rollback: restores CHANGED files, removes NEW files, from the backup named by the apply run
ROLLBACK=campaign-port-<stamp> bash docs/staging-campaign-port/apply-campaign-port.sh

# Render check only
CHECK=1 bash docs/staging-campaign-port/apply-campaign-port.sh
```

For a login-gated staging, set `AW_COOKIE` to a staging session cookie before the render check. Without it, a login-gated staging reports `UNVERIFIED-login-gate`, not `PASS`.

## Transfer

The payload and `files.txt` go to staging as one tar on stdin, into `~/aw-stage/<stamp>/`. Nothing large is passed in the ssh command string (that failed on the first dry run with a broken pipe).

## Checks

1. Local `php -l` on every PHP file in the payload, before anything reaches staging.
2. Staging: `php -l` on the extracted copies in a scratch folder, before anything is installed.
3. Render check (fatal = count of "critical error", "Fatal error", "Parse error" or "Uncaught" in the page):
   - `/` Home (category aw-home)
   - `/campaigns/` (aw-campaign)
   - one published campaign single (aw-campaign), found with WP-CLI
   - `/news/` card list (aw-cards)
   - `/library/` hub list (aw-hubs)
   - a non-existent path, expected 404

The "one page per new pattern category" request is approximated by these four categories. The categories are not new names: the port assigns patterns to aw-home, aw-cards, aw-campaign and aw-hubs, which live already registers. Pattern-level checks are not in this kit.

## Not covered

- Nothing here has been run against staging. The first real run is the owner's or the audit session's.
- Staging behaviour without Kits Core is not tested here. The kit runs on staging, which is the no-Kits-Core path the port was built for, but whether the pages then look right is a visual check the kit does not do.
- The campaign port's `campaign.css` rules are checked by the PR, not by the kit.
