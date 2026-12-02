# Account-free Play purchases — 2 December 2026

Payment Service 1.039 adds purchase-only device credentials and a reusable mobile
purchase orchestrator. Grassguide 0.045 exposes checkout configuration, verifies
receipts and serves premium content without website registration. Google Play
email addresses are not used. Device credentials are random, securely held by the
Android app and hashed server-side; receipt tokens retain encrypted storage.

Restoration recovers paid content, never private account identity or synced data.
Existing account-linked purchases and independent lifetime grants remain intact.
Purchase-only users keep local field records; connected accounts retain cloud sync.
The app discloses that Play does not back up those local records. Subscribe checks
owned purchases automatically before opening a new checkout. Server verification,
acknowledgement retries, bounded offline access and NC content cleanup remain.

App commit 2567ee9 (private main and feature branch), version 1.11.0 / code 23.
74 app tests and the full isolated PDO fixture pass, including anonymous purchase,
restore, receipt isolation, legacy restore, holds and replacement. Shared client
matches its Payment Service source. Signed bundle verified. Browser preview checked
account-free wording and non-overlapping mobile controls; Play checkout still needs
a physical licence-tester purchase after internal-track upload. No payment made.

Full baseline and candidate manifests verified; repeated isolated upgrades and
live HTTP checks passed. All 197 pre-existing protected tables and navigation
preserved. New registered table: tbl_payment_play_devices. Web and worker restarted;
automated worker backup reference updated; Google access and active plan verified.
Public fresh-request checks: premiumstatus and billingconfig 200 without login;
invalid receipt 422; private sync and premium catalogue denied without authority.

Framework: bf87a8f44b0bf1990408e364fba02355a70661ca.
Modules: 13ea3d9e4a36f6fd7ca0a5c9b864c3e3083923ae.
Manifest: 0506ec03471a911e200e24fd9869c8b24caad23d8a4c094e0af1af719baf0998.
Operator: /srv/kengalearn/grassguide-accountfree-20261202.
Backup: /srv/kengalearn/backups/shared-20261202-072129.
Bundle: work/grassguide-accountfree-20261202/lowveld-grasses-1.11.0-release.aab
SHA-256: da2629a33a3e492fd35f8a1723e5130eab1148605e49db1148d9c955d3d14255.
