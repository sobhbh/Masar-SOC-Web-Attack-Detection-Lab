# Incident Response

## Investigation Objective

Reconstruct the attack from Apache logs and supporting shell history, identify the malicious artifact, contain the compromise, and validate that the environment was clean before remediation.

## Detection and Analysis

Splunk was used to search Apache access and error logs for:

- Requests to `upload.php`.
- Access to scripts in `/masar/uploads/`.
- Command separators and command-execution indicators in `cmd.php`.
- XSS indicators in `xss.php`.
- SQL injection indicators in `sql.php`.

## Reconstructed Timeline

| Phase | Observed activity |
|---|---|
| Initial access | Browsing and enumeration of Masar pages |
| Exploitation | Unsafe upload, command injection, XSS, and SQL injection |
| Execution | Commands executed in the `www-data` context |
| Post-exploitation | Web root and uploads directory inspected |
| Persistence channel | Uploaded PHP script remained accessible until removal |
| Detection | Apache activity located and correlated in Splunk |
| Containment | Trusted administrative access used for response |
| Eradication | Malicious uploaded artifact removed |
| Recovery | Persistence checks completed and later logs reviewed |
| Validation | Patched application re-tested and searches re-run |

## Containment

Containment actions were performed from a trusted local or administrative session rather than through the compromised web interface.

## Eradication

- Identified the uploaded malicious script in `/var/www/html/masar/uploads/`.
- Removed the artifact.
- Reviewed the web root for unexpected scripts or binaries.
- Checked cron jobs, startup mechanisms, and user accounts for obvious unauthorized changes.

## Recovery

A later Splunk time range was reviewed to confirm that web-shell access and reverse-shell indicators did not continue after cleanup.

## Lessons

- Logging must be configured before testing starts.
- HTTP evidence and endpoint evidence should be correlated.
- A successful containment action must be followed by persistence review.
- Detection rules should be validated both before and after remediation.
