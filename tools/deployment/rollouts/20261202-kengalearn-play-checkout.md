# Grass App checkout enabled — 2 December 2026

User approved retaining Google's final South African customer price of
ZAR 149.99/year (bulk input had been tax-exclusive). Verified via Google API:
`grass_premium` / `annual`, ACTIVE, P1Y, ZA new subscribers allowed, ZAR 149.99.

Enabled `GRASS_PLAY_ENABLED=TRUE` through the registered dbsysconfig service;
fresh-request verification confirms billing enabled and Google access working.
No source deployment or app rebuild. Existing authorised payment-test account
is active and has no Grass App premium grant; lifetime access was untouched.

Licence-testing list was saved by the user on 1 December. Actual purchase,
acknowledgement, restore and lifecycle verification remain pending on phone.
Only proceed with a Google test payment method, not a real bank card.
Operational check/enable script: local `work/grassguide-play-test-20261202/prepare.php`.
Rollback: set `GRASS_PLAY_ENABLED=FALSE` through System Configuration.
