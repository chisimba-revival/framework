# Knowledge Map Markdown export — 3 December 2026

GitHub `main` is the authoritative shared branch again in both repositories.
Framework main fast-forwarded to completed consolidation work; modules main
merged both histories, retaining the newer tested Knowledge Map implementation.
The main-only readability and architecture-guide changes were already included
in the completed implementation. Updated both AGENTS guides and the manifest
builder/deployment guidance to require main. Unfinished Events and private REST
API edits remain untouched in their original working checkouts.

Knowledge Map 1.04 adds Export Markdown and contextual Help: centre title,
clockwise chapters, nested sections, notes and disconnected planning material.
Export uses the saved authorised revision, blocks unsaved edits and never mutates
maps. Existing local browser checks covered download, save/reload, permissions,
stale revisions, Help and desktop/mobile layouts. The user will perform the final
live content-editing review.

Source-manifest tests and JavaScript editor/public-link suites passed after merge.
Six Knowledge Map PHP suites and changed-file lint passed on production's exact
PHP 8.5.13 image. An isolated live-database clone passed repeated upgrades and
home/login/password-reset HTTP checks. Production upgrade preserved all 204
protected tables and site navigation; grasses catalogue checks passed (177 species,
866 noncommercial images and 404 commercial images). Web and Grassguide worker
were recreated against the same complete source release. Worker backup
configuration is byte-identical to the previous recorded file. The final audit
matched all 13,709 source files in both containers to the published manifest,
with no newer shared runtime files and no new application errors in the logs.

Deployed framework: be2e79ba1027c93a09f24c827e4b3421f285a232.
Deployed modules: 86ec0955593bc8fadb6769e997cf1c2894409be1.
Feature commit: 088f366c8; modules history reconciliation: dc8084a56.
Source manifest: 6d8cba52524b3a955a6b78572d2785fb79da05a58f64807cd16f3cd2cbc31724.
Operator: /srv/kengalearn/knowledgemap-markdown-20261203.
Release: /srv/kengalearn/releases/common-dev-20261203-050223/ch.
Backup: /srv/kengalearn/backups/shared-20261203-050223.
Previous release: /srv/kengalearn/releases/common-dev-20261202-081623/ch.

Only Kengalearn was deployed. Other fleet records retain their previous manifests.
For recovery, inspect the retained release and backups; do not restore the database
over subsequent user edits. This change has no schema migration. Follow the
rehearsed source-switch workflow for any further deployment.
