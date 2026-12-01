# KengaLearn Play integration — deployed 1 December 2026

App 1.10.0/code 19, commit 3225946, pushed to private grassapp main and feature
branch. Signed AAB and debug APK in local work/grassguide-play-20261201.
63 app tests pass; signed bundle verified. Upload key and recovery settings are
outside Git under work/private/grassapp-signing, backed up with verified hashes
to the existing backup server at /opt/chisimba-backup/private/grassapp-signing.

Backend: grassguide 0.033, payment-service 1.038; module feature b691ed171,
common f41cdd081b608ec7a17ff7dadb7d4d1ba952ad5e. Framework runtime candidate
31948f29be56115d4ed5cb53dc6bae89537e5ccd. Full manifest
3f18f33be1d20a5ab46a8eec17926b97043efbf7ef181364f24c934374d53f0c, 13,695 files.
Operator staged at /srv/kengalearn/grassguide-play-20261201. Complete source
audit clean; real-PDO tests, existing provider tests, browser approval and app
premium dialogue checks passed. Production-clone upgrade and repeat preserved
195 business tables; both new tables created; checkout disabled; HTTP probes pass.

Derek explicitly approved deployment on 1 December. Live deployment completed
using the established shared-lock procedure as the existing deployment user.
Pre-deployment backup: /srv/kengalearn/backups/shared-20261201-043548.
All 195 protected tables and site navigation remained unchanged. Feed retains
177 species, 659 free and 208 commercial-edition images. Both new tables exist;
checkout remains disabled. Homepage/login/reset smoke checks pass.

Full-source audits passed in web and restarted worker (13,695 files each).
Unauthenticated billingconfig POST returns 401; reconciliation reports Google
Play not configured. The worker now includes reconciliation and passes only
the two named Google configuration variables from web. Automated backup
source.json now references this release's worker.compose.json.

Actual Google service account, storage key, product/base plan and licence-tester
transactions remain pending. No real purchase has been tested. See grassapp
GOOGLE_PLAY_SETUP.md and payment-service/GOOGLE_PLAY.md. Verification uses
polling, not RTDN; independent lifetime access is retained.
