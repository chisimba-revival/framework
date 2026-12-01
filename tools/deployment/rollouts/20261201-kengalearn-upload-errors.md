# Photo-upload error messages — KengaLearn, 1 December 2026

Grassguide 0.040 separates neutral selection counts from actual upload errors.
Count/size checks run on selection; caption-count checks run before sending.
Files are read before any request; a missing/moved/changed file is named, the batch
is retained, and recovery instructions explain clearing/reselecting. Successfully
read bytes are sent as blobs, so later disk changes do not break the submission.
Server file validation and transactional batch handling remain unchanged.

Browser verified 14 selected photos immediately report the 10-file limit;
2 photos with 1 caption report both counts; moving a selected fixture file names
that file and sends no upload; reselecting existing files retains captions and
successfully uploads both photographs, returning to species image cards.
JavaScript syntax and whitespace checks passed. No production test uploads.

Common modules: 8144339873c94782097f944401a9a377c9cc7106.
Framework: 66367043e8925cf2c56d1c8e25d38909631e9863.
Manifest: 3ce17d59316edc575eb538e523c79361ef1048677754e8778a295cece6f69613 (13,698 files).

Operator: /srv/kengalearn/grassguide-upload-errors-20261201.
Backup: /srv/kengalearn/backups/shared-20261201-143157.
Baseline source checks, isolated repeated upgrade and live HTTP checks passed;
197 protected tables and site navigation preserved. Worker restarted; automated
backup compose reference updated. No phone binary change.

Post-deployment complete-source audit passed in web and worker containers.
