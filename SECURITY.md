# Security

The Hitsteps Analytics package adds one asynchronous Hitsteps tracking script to
eligible public HTML pages of a MODX Revolution 3.x site. It stores no visitor
data on the MODX site and exposes no private data outside the configured
Hitsteps destination.

## Scope

- The package adds one system plugin, one namespace and one policy file under
  `core/components/hitstepsanalytics/`. It adds no endpoints, database tables,
  Manager pages or cookie handling of its own.
- Tracking stays off until the installer opts in with a valid site code. The
  site code is validated to a strict 32-hexadecimal form with an optional
  short suffix, or a `code=` URL containing that full value, so the emitted
  tag URL cannot be turned into an arbitrary script origin.
- The plugin skips MODX Manager, non-GET/HEAD requests, responses whose MIME
  type is not HTML, excluded path prefixes, disabled tracking and pages that
  already carry a matching Hitsteps loader.

## Reporting

Report security issues to the maintainers listed in README.md or through
https://www.hitsteps.com/contact.php. Do not open a public issue with security
details until the report is resolved.