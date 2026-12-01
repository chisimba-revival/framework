# Uploaded photo report — KengaLearn, 1 December 2026

Grassguide 0.035 adds a private administrator report of stored-file uploads by
species, active/inactive counts, recorded licences, NC import blocking and remaining
active NC images. Scientific names link to editing. Linked/imported images are
excluded from upload counts. Existing licences remain unchanged; CC BY remains
the upload default. No schema, app or rights-policy change.

Feature 64da2c63b; common modules 93fcf85e3e0cb2f9f8a07d2017ab7b0db5c72e43;
framework a4af216371351965721159c0a637ae09f2cf30fc. Manifest
0c3c03c70155244055b90278ee326d7ca6684185c5476d0dd1eb25f3776b372a
(13,696 files). Operator: /srv/kengalearn/grassguide-photo-report-20261201.
Backup: /srv/kengalearn/backups/shared-20261201-122605.

Real-PDO tests passed, including report counts, licence grouping, archive/resume,
NC counts, registered rendered text/edit links and administrator access. Complete
baseline audit found no deployed drift (only the expected new report commit).
Production-clone repeat upgrade and live deployment preserved 197 protected tables
and navigation; HTTP probes passed. Catalogue: 177 species, 675 free and 221
commercial images. Worker restarted; backup compose reference updated.

Post-deployment full-source verification passed in web and worker containers.
