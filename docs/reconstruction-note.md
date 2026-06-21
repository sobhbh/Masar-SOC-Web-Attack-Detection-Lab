# Reconstruction and Evidence Integrity Note

## What Is Original

The screenshots under `evidence/` are surviving evidence from the original Masar project and show:

- Apache/PHP lab execution on `127.0.0.1`.
- A shell session in the `www-data` context.
- Vulnerable file upload, command injection, reflected XSS, and SQL injection.
- Apache access logs in Splunk.
- Splunk searches for shell, XSS, and SQL injection indicators.
- Secure re-test pages after remediation.

## What Is Reconstructed

The PHP source code under `application/` was recreated after the original source files were no longer available.

The reconstructed code:

- Demonstrates the same four vulnerability categories.
- Matches the visible application behavior where practical.
- Includes a separate remediated version.
- Uses SQLite for portability.

## What Is Unknown

- The original Splunk index name.
- The exact original database engine and schema.
- The exact original PHP implementation.
- The exact timestamps and full incident timeline beyond the screenshots.

These items are not guessed or presented as confirmed facts.

## Confirmed Splunk Metadata

The screenshots support:

```text
source=/var/log/apache2/access.log
sourcetype=access_combined
```
