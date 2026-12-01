# Species-page unsaved warnings — KengaLearn, 1 December 2026

Grassguide 0.039: image-removal selections no longer mark the page as unsaved;
ordinary forms compare current values with loaded values so reverted edits are clean.
Pending/failed inline view saves retain their separate warning. Renewed CSRF tokens
are propagated to all page forms. No data/schema changes.

Browser fixture verified a species save with all images selected, persisted field,
true unsaved-edit status and cleared status after restoring the original value.
JavaScript syntax and whitespace checks passed. No production records changed by testing.

Common modules: 7535225244fe237c60f538668baf1d6a3fc93645.
Framework: 0b8b4e542c16b44f2bd59aa76d71cba2a50d6772.
Manifest: 7f5dbdb2d041d07785d572078e25ea546bbe62aacccc4f483c91b69c928107ba (13,698 files).

Operator: /srv/kengalearn/grassguide-unsaved-20261201.
Backup: /srv/kengalearn/backups/shared-20261201-134950.
Baseline source checks, isolated repeated upgrade and live HTTP checks passed;
197 protected tables and site navigation preserved. Worker restarted; automated
backup compose reference updated. No phone binary change.

Post-deployment full-source audit passed in both web and worker containers.
