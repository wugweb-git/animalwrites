# Staging test kit: campaign port (PR #200)

Installs PR #200's theme changes onto staging, with a plan, apply, rollback and before/after render check. Written here; not run against staging. This session's SSH is read-only and not pointed at staging, so the first real run is the audit session's.

## Kit identity

- Kit commit: the commit on branch `claude/campaign-blocks-a64382` that last touched this folder.
- Pinned PR head: `ddc5069a6275f411f635593a35ed3c3b3b00d9fa`. The script refuses to run if this commit or `origin/wordpress-dev` is not in the clone.
- Kit hash: printed on every run, as the sha256 of the package tar. For the pinned head it is `290f98ce92a1a2afb7a189826c91d0f301026e62cfe806130aa167ad88aa169b`.
- If PR #200 gets a new commit, rebuild with a new `KIT_COMMIT` (the `@package` lint fix would do this).

## Path map

- Repo `themes/kits-by-wugweb/assets/site/<rel>` installs to staging `wp-content/themes/kits-by-wugweb/<rel>` (staging's theme is flat).
- Other repo paths (`inc/`, `blocks/`, `functions.php`) keep their path under the theme folder.
- Targets must be unique after mapping; the build stops on a collision.

## What the plan does, file by file

- **NEW**: the file is absent on staging. It is installed whole, after `php -l`.
- **PATCH**: the file exists on staging and differs from the PR. Only the PR's own hunks (`origin/wordpress-dev` to the pinned head) are applied to a scratch copy of the staging file, with zero fuzz. Every hunk must anchor. Then `php -l`. Staging's other content stays as it is.
- **SAME**: identical to the PR version. Nothing done.
- **FAIL**: any hunk does not anchor, a file the PR creates already exists on staging with other content, or `php -l` fails. A single FAIL stops the run before anything is written.

Apply backs up every PATCH target before replacing it, and writes a manifest. Rollback restores PATCH targets from the backup and removes NEW targets.

## Commands

```bash
# Plan only: uploads the package, renders BEFORE, plans every file. Writes nothing.
bash docs/staging-campaign-port/apply-campaign-port.sh

# Apply: plan, then write, then render AFTER and print byte deltas
APPLY=1 bash docs/staging-campaign-port/apply-campaign-port.sh

# Rollback to the backup that an apply run printed
ROLLBACK=campaign-port-<stamp> bash docs/staging-campaign-port/apply-campaign-port.sh
```

## Render check

Runs on staging, in-process through wp-cli, so the login gate does not apply. For each page it prints the output byte count and whether the output contains "fatal error". Pages:

- `/` (Home; the aw-home category)
- `/campaigns/` (aw-campaign)
- one published campaign single (aw-campaign), found with WP-CLI
- `/news/` (card list; aw-cards)
- `/library/` (hub list; aw-hubs)
- a non-existent path, for the 404

The request was "one page per new pattern category". These six pages stand in for it: the port assigns patterns to categories that live already registers, so there is no new category to render on its own. Pattern-by-pattern rendering is not in this kit.

## Local rehearsal (done)

No network. A fake staging tree was built from `origin/wordpress-dev`, flattened the same way, and the same script ran against it with `AW_LOCAL_REHEARSAL=site`:

- Plan: 25 NEW, 30 PATCH, 0 FAIL.
- Apply: all 55 installed files match the PR version byte for byte; all PHP files lint.
- Rollback: all 30 PATCH targets restored from backup; all 25 NEW removed.
- Drift: one line changed inside a hunk on the fake staging `site.php`. The plan failed on `site.php`, nothing was written, and no new files appeared.

The rehearsal's render output is the wp-cli stub's, not real pages. It proves the plan and apply logic, not the rendering.

## Not covered

- Nothing has run against staging.
- The render check measures bytes and fatal errors. It does not check how a page looks.
- Behaviour without Kits Core is what staging runs; whether those pages look right is a visual check the kit does not do.
- `kit.css` and `kit.min.css` are not in the PR's list (held for the owner).
