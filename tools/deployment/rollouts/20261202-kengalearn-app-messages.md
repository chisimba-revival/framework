# Grass App messages — 2 December 2026

Grassguide 0.046 adds App messages administration using the shared Announcements
0.417 service. Normal catalogue installation adds Announcements and Notifications
0.1.0, including the registered app-notice table. Public feeds are app-isolated,
paginated and exclude drafts; withdrawal tombstones and revisions preserve device
inboxes safely. No notice is seeded or published. No email or OS push is sent.

App 1.12.0 / code 25 (private repository ac7d077) restores compact header controls,
modernises Settings/Help, and retains notices until explicitly acknowledged.
Read state is device-local. Later/restart preserves unread messages; read notices
remain in Settings → Messages. Existing payments and field records are unchanged.

79 app tests and the full isolated PDO suite passed. Phone-width browser checks
covered Settings/Help, Later/restart, consecutive acknowledgement and retained
read messages. Signed AAB verified; Play upload remains with Derek.

Full-source baseline/candidate verification, repeated clone upgrades and live HTTP
checks passed; all 198 protected existing tables and site navigation preserved.
Web and worker source audits passed, and automated worker backup reference updated.
Public message feed returns a valid empty response. No live announcement sent.

Framework: 72340bb3ba7e24b1027edae0bf3f862733f9a518.
Modules: c24e314051a4309d2a7e89ef1a7f4f752779be0f.
Manifest: aa8ef096a801a71ee8e8c740233d44457527a64afb5a5c2200e01a44b0028ed8.
Operator: /srv/kengalearn/grassguide-messages-20261202.
Backup: /srv/kengalearn/backups/shared-20261202-081623.
Bundle: work/grassguide-messages-20261202/lowveld-grasses-1.12.0-release.aab.
SHA-256: 30b7c4bde7a2102f35a965b1dfee947486c70d0a4019f255e9002e9810d9ad67.
