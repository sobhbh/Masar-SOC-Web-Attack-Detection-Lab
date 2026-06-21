# Evidence Inventory

These screenshots are original surviving evidence from the authorized Masar lab.

| File | Description |
|---|---|
| `01-lab-reverse-shell-session.png` | Local listener and shell session running as `www-data` |
| `02-splunk-apache-log-ingestion.png` | Apache events visible in Splunk |
| `03-vulnerable-file-upload.png` | Vulnerable upload page |
| `04-vulnerable-command-injection.png` | Command injection returning the web-server account |
| `05-vulnerable-reflected-xss.png` | Reflected XSS execution |
| `06-vulnerable-sql-injection-redacted.png` | SQL injection returning multiple records; demo passwords redacted |
| `07-splunk-shell-indicators.png` | Splunk search for shell-related indicators |
| `08-splunk-attack-timeline.png` | Chronological web activity in Splunk |
| `09-splunk-xss-events.png` | XSS requests in Apache logs |
| `10-splunk-sql-injection-events.png` | SQL injection requests in Apache logs |
| `11-remediation-editing.png` | Editing PHP pages during remediation |
| `12-patched-file-upload.png` | Patched upload validation |
| `13-patched-command-injection.png` | Invalid command-injection input rejected |
| `14-patched-xss.png` | Safe welcome page after output encoding |
| `15-patched-sql-injection.png` | Prepared-query result with passwords hidden |

See [`../docs/evidence-gallery.md`](../docs/evidence-gallery.md) for the rendered gallery and captions.
