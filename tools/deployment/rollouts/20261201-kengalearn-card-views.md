# Image-card diagnostic view — KengaLearn, 1 December 2026

Grassguide 0.036 adds image-card view selectors with immediate saves, saving/saved
feedback and explicit retry. The page stays in place and species drafts survive.
Revision checks reject concurrent changes; batch-removal checkbox revisions update
after saving. Only the view changes; file/provenance metadata is retained. Valid
permission evidence follows this classification-only change transactionally;
already stale permission remains stale. Administrator and POST/CSRF checks apply.

Feature f430caa14; common modules 09081aa6eb90571b3f1a55dbbdf5815d4c7f863b;
framework 80a73a0b2e44add8b24e759be52cbddeea5dde34. Manifest
82b19898475e81dd484dcc0e9e92a77002449ae2343fbc5637470ba93cac6496
(13,697 files). Operator: /srv/kengalearn/grassguide-card-views-20261201.
Backup: /srv/kengalearn/backups/shared-20261201-124552.

Real-PDO regression tests passed, including payload/permission preservation,
stale permissions/revisions, ownership, validation and access/method/CSRF checks.
Browser checks confirmed immediate saving, retained drafts, persisted selection,
readable shared form styling and a visible warning for a conflicting tab edit.
The new preview launch found an existing fixture using the loopback port; browser
checks reused that synthetic fixture with current source. No production data was
used for browser mutations.

Complete-source baseline audit, isolated production-clone repeated upgrade and live
HTTP checks passed. All 197 protected tables and navigation were preserved.
Catalogue: 177 species, 675 free and 221 commercial images. Worker restarted and
its automated backup compose reference updated. No phone build is required.

Post-deployment full-source verification passed in web and worker containers.
