# KengaLearn media editor layout — 1 December 2026

Grassguide 0.034 separates Upload photos, Link an image or YouTube video,
and Manage existing images and videos into shared form cards with contextual
instructions. Upload, replacement and removal behaviour is unchanged.
Feature commit 9015a985b; common modules 3271a8855a42fadf3da48f3741cba6a88bab7179;
framework 82f9b114f75a59c0deda3622c86d53d86f0ab440 (documentation-only change
since the previous runtime). Only three grassguide files differ.

Real-PDO fixtures and local browser layout/navigation checks passed. Full live
source audit was clean before deployment. Isolated production-clone upgrade,
repeat upgrade and HTTP checks passed; all 197 protected tables and navigation
were preserved. Production backup: /srv/kengalearn/backups/shared-20261201-121754.
Operator: /srv/kengalearn/grassguide-media-layout-20261201.
Manifest: 08f30adde030d9507ce6cb4830e1aca68879d2ec4ebc79a450c123708d558d3d
(13,695 files). Live verification retains 177 species, 665 free images and 211
commercial images. Checkout remains disabled. Worker restarted and its automated
backup source points to the current compose configuration. No phone update needed.

Post-deployment full-source audits passed in both web and worker containers.
