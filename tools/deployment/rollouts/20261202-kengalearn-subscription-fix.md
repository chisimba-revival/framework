# Subscription request fix — 2 December 2026

A fresh public connectbegin request returned 503 because grassguidebilling used
static grassguideinput validation without loading that class. Earlier integrated
tests preloaded it. Grassguide 0.044 explicitly loads the helper in init; a separate
fresh-process test now covers connection creation and invalid input.

The full isolated PDO suite and 70 app tests pass. Repeated upgrade rehearsal and
live deployment preserve 197 protected tables and navigation. The public HTTP
connectbegin and connectpoll now return 200; approval URLs retain app_return and
exclude the polling secret. No sign-in or purchase was approved by these probes.

App c363507, version 1.10.3 / code 22, places status directly beneath purchase
buttons and scrolls progress/errors into view. Server-unavailable messages no
longer imply the user is offline. Signed bundle built and verified; phone testing
and internal Play upload remain user steps. The server fix works with 1.10.2.

Operator: /srv/kengalearn/grassguide-subscribe-fix-20261202.
Backup: /srv/kengalearn/backups/shared-20261202-065014.
Framework: f697d95b2f78fea566bdddde9cf395d53d6bb6de.
Modules: 1ad10f8127b9275f716b9955c9fdedddc567d685.
Manifest: 61cac2598f1e375601ae583ffd0612dd805c67fda5c933f8bf0b6843a0f1675e.
Web and worker restarted; automated worker backup reference updated.
Bundle: work/grassguide-subscribe-fix-20261202/lowveld-grasses-1.10.3-release.aab
SHA-256: cb9f5794a25f9117e5f30699caacfea769f0fdc9bf849c00d734cff891d96fc9.
