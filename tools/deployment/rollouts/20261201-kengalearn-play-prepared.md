# KengaLearn Play integration — prepared, not deployed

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

NOT DEPLOYED. Automatic approval review rejected the live worker stop/release
switch because current authorisation was preparation. Ask Derek to approve
that concrete live update before running it. Existing KengaLearn deployment
uses shared locks and needs no sudo (root SSH and sudo unavailable). Do not
bypass the deployment rejection.

After approval: use staged deploy.py then start-worker.py as existing deployment
user; review logs and full web/worker manifest, update automated-backup worker
compose reference and fleet record. The staged worker adds Play reconciliation
and passes only the two named Google configuration variables from web to worker.
Checkout remains off: actual service account, storage key, Play product/base plan
and licence-tester transactions are still pending. Never claim a real purchase
has passed. See grassapp GOOGLE_PLAY_SETUP.md and payment-service/GOOGLE_PLAY.md.
Google verification uses polling, not RTDN; independent lifetime access retained.
