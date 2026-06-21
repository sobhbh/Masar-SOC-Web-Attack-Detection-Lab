# Incident Report

## Incident Details

| Field | Value |
|---|---|
| Incident ID | MASAR-IR-001 |
| Detection source | Splunk Enterprise |
| Primary log source | Apache access log |
| Environment | Authorized local lab |
| Analyst | Mohammad Bassam Al-Sobh |
| Severity | High / Critical — update based on final scope |
| Status | Closed after containment, remediation, and validation |

## Executive Summary

Suspicious requests targeting the Masar web application were identified in Apache logs indexed by Splunk. The activity included unsafe file upload, access to an uploaded server-side script, command injection attempts, reflected XSS, and SQL injection. The uploaded malicious artifact was removed, persistence checks were completed, the application was remediated, and controlled re-testing was performed.

## Indicators

- Requests to `/masar/upload.php`.
- Access to executable files under `/masar/uploads/`.
- Requests to `/masar/cmd.php` containing command separators.
- Requests to `/masar/xss.php` containing script indicators.
- Requests to `/masar/sql.php` containing SQL keywords or Boolean logic.
- Controlled shell listener activity on TCP port `4444`.

## Timeline

| Time | Event | Evidence |
|---|---|---|
| Replace | Initial application browsing | Splunk event / screenshot |
| Replace | Unsafe file uploaded | Apache log / screenshot |
| Replace | Uploaded script accessed | Splunk event |
| Replace | Command injection tested | Apache log / terminal evidence |
| Replace | Interactive shell established | Redacted terminal screenshot |
| Replace | XSS and SQL injection tested | Browser and Splunk evidence |
| Replace | Artifact removed | Administrative terminal evidence |
| Replace | Persistence checks completed | Checklist / notes |
| Replace | Patched application re-tested | Re-test evidence |

## Investigation

Describe the searches used, fields reviewed, time window, client IP, status codes, and how the events were correlated.

## Containment

- Used a trusted administrative session.
- Restricted further use of the compromised upload artifact.
- Preserved relevant screenshots and log evidence.

## Eradication

- Removed the malicious uploaded file.
- Reviewed the upload directory and web root.
- Checked cron jobs, startup mechanisms, and user accounts.

## Recovery

- Deployed patched application files.
- Confirmed normal Apache and Splunk operation.
- Reviewed later logs for recurring indicators.

## Lessons Learned

- Establish logging before testing.
- Keep a vulnerable baseline and patched version in Git.
- Separate evidence collection from cleanup.
- Validate both the patch and the detection.
