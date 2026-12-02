# Guided Grass App subscriptions — 2 December 2026

Grassguide 0.043 retains the app-return preference through sign-in, shows the
account being connected, and offers a package-targeted return to the Android app.
The callback carries no credentials and grants no access; secret polling and
server-side purchase verification remain authoritative. Older clients retain
manual return behaviour. Google Play checkout stays enabled.

App 1.10.2 / code 21 adds Get Premium, live annual pricing before sign-in, and a
single Subscribe journey that resumes checkout after account approval. Cancellation,
errors, restore and existing premium accounts have explicit paths. App commit
2e40342 is backed up on private main and codex/lowveld-field-guide branches.
70 app tests, the full isolated PDO suite, narrow-screen layout, and signed Android
bundle/debug builds passed. Real Play checkout/return still needs phone testing
once code 21 is uploaded to the internal track; no actual purchase was performed.

Framework: ed728cca5fe77945fb77352ee0c7b3686b6c20d2
Modules: 8b3b84b3c7b26373b2f3cd18744f3f11b2ac4f80
Manifest: 883e5f63383d612894e3b06f3213eec563270dfe5a1e6a42eb5f59561bc35a17 (13699 files).
Operator: /srv/kengalearn/grassguide-subscribe-20261202.
Backup: /srv/kengalearn/backups/shared-20261202-062317.
Full baseline verification, repeated isolated upgrades, public HTTP checks and
protected-data checks passed; all 197 protected tables and navigation preserved.
Web and worker restarted; automated backup worker reference updated, preserving
Google Play secret backup coverage.

Bundle: work/grassguide-subscribe-20261202/lowveld-grasses-1.10.2-release.aab
SHA-256: b5713507a69cae1e11442c43911a4c35424775fcd878e94687e131ca76d9c8e3
