# Google Play credentials — 1 December 2026

Installed the user-created Kenga App Payments service account on KengaLearn.
No application source, database records or checkout settings changed.

- Private files: `/srv/kengalearn/shared/secrets/google-play/`; service account
  mounted read-only at `/var/data/google-play/service-account.json`, owned by
  www-data, mode 0400. Runtime env mode 0600 contains the stable receipt key.
- Main compose includes the private env file and credential mount. Previous
  compose saved as `compose.before-google-play-20261201.yml`.
- Web recreated under the shared release lock. Worker recreated using
  `python3 /srv/kengalearn/grassguide-nc-default-20261201/start-worker.py kengalearn`;
  it inherits the credential mount and both Google Play environment variables.
- Both runtimes, checked as www-data, successfully authenticated and listed
  subscriptions for `org.chisimba.lowveldgrasses`. Result was an empty list.
  Billing remains disabled; expected product `grass_premium`, base plan `annual`.
- Web healthy and public homepage HTTP 200. No real purchase tested.
- Both secret files backed up to the existing backup server under
  `/opt/chisimba-backup/private/google-play`, byte hashes verified. Local protected
  recovery copies are outside repositories at `work/private/google-play`.
  Automated source capture now includes this private directory in operations.tar.

Operator scripts: `/srv/kengalearn/grassguide-play-credentials-20261201`.
Next: create and activate the subscription/base plan, enable checkout, and run
licence-tester purchase/restore/lifecycle checks before public monetisation.
Never regenerate the receipt encryption key during deployment.
