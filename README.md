# Masar SOC Web Attack Detection Lab

![Project](https://img.shields.io/badge/Project-SOC%20%7C%20SIEM%20%7C%20AppSec-blue)
![SIEM](https://img.shields.io/badge/SIEM-Splunk-black)
![Platform](https://img.shields.io/badge/Platform-Kali%20Linux-informational)
![Evidence](https://img.shields.io/badge/Evidence-Original%20Screenshots-success)
![Code](https://img.shields.io/badge/Application-Reconstructed-orange)

An end-to-end web security portfolio project covering **attack simulation, Apache log analysis, Splunk detection, incident response, remediation, and re-testing**.

The original lab was completed by **Mohammad Bassam Al-Sobh** during the **Masar Program** at the **National Cyber Security Center** as part of cybersecurity and cloud computing field training.

> **Integrity note:** The screenshots are original surviving project evidence. The PHP application source code was later reconstructed from the screenshots and documentation because the original source files were no longer available. The reconstructed code is clearly labeled and is not presented as the exact original source.

<p align="center">
  <img src="assets/architecture.svg" alt="Masar lab architecture" width="900">
</p>

## Project Overview

The lab used a deliberately vulnerable PHP application hosted by Apache and monitored through Splunk Enterprise. It demonstrated the complete security lifecycle:

1. Build an isolated web security lab.
2. Test four intentionally vulnerable endpoints.
3. Ingest Apache access logs into Splunk.
4. Detect suspicious activity and reconstruct the attack timeline.
5. Contain the compromise and remove malicious artifacts.
6. Apply secure coding fixes.
7. Re-test the application and confirm the detections.

## Confirmed Environment

| Component | Confirmed or documented value |
|---|---|
| Virtualization | VMware Workstation |
| Operating system | Kali Linux |
| Web server | Apache HTTP Server |
| Application path | `/var/www/html/masar/` |
| SIEM | Splunk Enterprise |
| Splunk path | `/opt/splunk` |
| Splunk web port | `8000` |
| Apache source | `/var/log/apache2/access.log` |
| Apache sourcetype | `access_combined` |
| Splunk index | Unknown in surviving evidence; searches use `index=*` |
| Original database engine | Unknown |
| Reconstructed application database | SQLite |

## Security Scenarios

| Endpoint | Scenario | Demonstrated impact |
|---|---|---|
| `upload.php` | Unrestricted file upload | Server-side executable content could be uploaded |
| `cmd.php` | OS command injection | Commands executed as `www-data` |
| `xss.php` | Reflected cross-site scripting | Browser-side script execution |
| `sql.php` | SQL injection | Unauthorized retrieval of multiple user records |

## Evidence Highlights

### Command Execution as the Web-Server User

![Command injection evidence](evidence/04-vulnerable-command-injection.png)

### Splunk Detection of Shell Indicators

![Splunk shell indicator search](evidence/07-splunk-shell-indicators.png)

### Secure Re-Test After Remediation

![Secure re-test](evidence/15-patched-sql-injection.png)

The complete screenshot set is documented in [`docs/evidence-gallery.md`](docs/evidence-gallery.md).

## Detection Engineering

The repository includes Splunk searches for:

- Suspicious file upload and executable-file access.
- Reflected XSS indicators.
- OS command injection indicators.
- SQL injection indicators.
- Possible web-shell access.
- A combined endpoint timeline.

Example:

```spl
index=* sourcetype=access_combined source="/var/log/apache2/access.log"
"/masar/cmd.php"
| eval raw_lower=lower(_raw)
| where match(raw_lower, "(%3b|;|%26%26|&&|%7c|\||nc(%20|\+)|bash(%20|\+)-i|/bin/bash|whoami|uname(%20|\+)-a)")
| eval detection_name="OS Command Injection Attempt"
| table _time host source clientip method uri_path status detection_name _raw
| sort 0 _time
```

See [`detections/splunk/`](detections/splunk/).

## Incident Response Workflow

- Reviewed Apache events in Splunk.
- Correlated file upload, command execution, XSS, and SQL injection activity.
- Reconstructed the chronological attack flow.
- Used a trusted administrative session for containment.
- Removed the uploaded malicious artifact.
- Checked common persistence locations.
- Applied fixes to the four PHP pages.
- Re-tested the patched application.
- Confirmed that attempted attacks remained visible in the logs.

## Remediation Summary

| Finding | Main remediation |
|---|---|
| Unrestricted file upload | Extension and MIME allowlist, randomized filenames, size limit, blocked PHP execution |
| OS command injection | Strict IP validation and safe argument handling |
| Reflected XSS | Context-aware output encoding with `htmlspecialchars()` |
| SQL injection | Prepared statements, numeric validation, and hidden password fields |

## Reconstructed Application

The application directory contains:

```text
application/
├── reconstructed-vulnerable/
└── reconstructed-patched/
```

The code is a transparent educational reconstruction. It is useful for repeating the lab and showing a vulnerable-versus-patched diff, but it should not be described as the original exact code.

Read [`application/README.md`](application/README.md) and [`docs/reconstruction-note.md`](docs/reconstruction-note.md).

## Repository Structure

```text
Masar-SOC-Web-Attack-Detection-Lab/
├── application/
│   ├── reconstructed-vulnerable/
│   └── reconstructed-patched/
├── assets/
├── config/
├── detections/splunk/
├── docs/
│   ├── architecture.md
│   ├── attack-chain.md
│   ├── evidence-gallery.md
│   ├── incident-response.md
│   ├── reconstruction-note.md
│   └── remediation-and-retest.md
├── evidence/
├── reports/
├── sample-data/
├── DISCLAIMER.md
├── PROJECT_CHECKLIST.md
├── SECURITY.md
└── UPLOAD_TO_GITHUB.md
```

## Skills Demonstrated

- SOC and SIEM investigation
- Splunk search and detection engineering
- Apache log analysis
- Incident timeline reconstruction
- Web application penetration testing
- Vulnerability assessment
- Incident containment and eradication
- Secure PHP development
- Remediation validation and re-testing
- Linux administration
- Technical security reporting

## Ethical Use

Use this material only on systems you own or have explicit authorization to test. The vulnerable version must remain isolated and bound to localhost.

## Author

**Mohammad Bassam Al-Sobh**  
GitHub: [sobhbh](https://github.com/sobhbh)  
B.Sc. Cybersecurity — Ajloun National University  
Masar Program — National Cyber Security Center
