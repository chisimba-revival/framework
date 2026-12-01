# Automatic source fallback and upload feedback — KengaLearn, 1 December 2026

Grassguide 0.038 includes 0.037 automatic enrichment: verified Kew synonym lookup,
licensed Wikipedia morphology highlights where no Description heading exists,
and bounded Research Grade observation-photo fallback when the iNaturalist taxon
gallery supplies no eligible or commercially compatible photos. Photo licensing,
credits, exact taxon/ID checks, exclusions and per-species NC blocks remain enforced.
Regional taxonomic concepts and manual edits are preserved. New species enter the
normal worker queue; changed matching versions/names revisit cached results without
bypassing provider cooldowns. The pinned GrassBase subset still cannot supply taxa
absent from its licensed source; no NC text was relabelled as CC BY.

Successful uploads return to the species image-card section. Failed saves focus
and scroll to their error while retaining the batch. The reported live attempts
returned HTTP 422; their exact validation reason was unavailable after the user
closed the page. Browser checks verified a real synthetic multipart upload and a
caption-count rejection, with successful navigation and retained failed input.

Real-PDO module suite passed including verified names, ambiguous/regionally distinct
concepts, morphology provenance, photo taxon/grade/credit, exclusions, automatic
new-species queueing, cache invalidation and provider cooldowns. No production
content was used for browser mutations.

Common modules: 62355a078fb7d65cba08b528c54156108205e56a.
Framework: ff24bc29063bd4e525efb67263e2e9015b05e724.
Manifest: 03befbe7ebdafc56dac6c112e3c890f68e3ac5d6fa6673b00c0beff77bbcf2b9
(13,698 files). Operator: /srv/kengalearn/grassguide-synonyms-20261201.

Backup: /srv/kengalearn/backups/shared-20261201-131249. Baseline audit,
production-clone repeated upgrades, live HTTP and full-source audits passed.
All 197 protected tables and site navigation were preserved. The normal worker
restarted, automatically queued 726 provider checks and retains rate-limit handling.
Automated backup now references its new compose file. No phone binary is required.

Live verification: Setaria megaphylla Wikipedia job completed and the public app
catalogue now contains sourced key features and diagnostic text, including height,
broad dark-green leaves and hairy leaf sheaths. The catalogue-wide image pass is
still processing; no claim that all missing-image cases have been resolved.
