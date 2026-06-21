# Repository Completion Checklist

## Completed

- [x] Add original project screenshots.
- [x] Redact visible demo passwords from the public SQL screenshot.
- [x] Confirm Apache source path from Splunk evidence.
- [x] Confirm `access_combined` sourcetype from Splunk evidence.
- [x] Avoid guessing the missing Splunk index.
- [x] Add reconstructed vulnerable and patched PHP applications.
- [x] Label reconstructed code honestly.
- [x] Add Splunk detection searches.
- [x] Add incident-response and re-test documentation.

## Before Publishing

- [ ] Review every screenshot one final time for personal tabs or unrelated information.
- [ ] Run the reconstructed vulnerable version only on localhost.
- [ ] Test the patched version on Kali.
- [ ] Confirm all Markdown images render on GitHub.
- [ ] Review the Git history before pushing.
- [ ] Do not add a real web shell or reverse-shell payload.
- [ ] Add a repository description and topics.

## Suggested Description

> SOC and web security lab using Apache logs and Splunk to detect file upload, command injection, XSS, and SQL injection, followed by remediation and re-testing.

## Suggested Topics

`cybersecurity` `soc` `siem` `splunk` `incident-response` `detection-engineering` `web-security` `php-security` `apache-logs` `dfir` `devsecops`
