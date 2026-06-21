# Penetration Test Summary

## Engagement

**Target:** Masar PHP web application  
**Environment:** Authorized local Kali Linux VM  
**Methodology:** Black-box web application testing  
**Tester:** Mohammad Bassam Al-Sobh

## Scope

In scope:

- `/masar/index.php`
- `/masar/upload.php`
- `/masar/cmd.php`
- `/masar/xss.php`
- `/masar/sql.php`

Out of scope:

- External systems
- Destructive testing
- Unauthorized privilege escalation
- Production data

## Executive Summary

The assessment identified four intentionally introduced vulnerabilities. Unrestricted file upload and OS command injection allowed server-side command execution in the web-server context. Reflected XSS allowed browser-side script execution, and SQL injection affected database confidentiality.

## Findings

| ID | Finding | Severity | Status after remediation |
|---|---|---:|---|
| MASAR-01 | Unrestricted File Upload | Critical | Re-test required / update |
| MASAR-02 | OS Command Injection | Critical | Re-test required / update |
| MASAR-03 | Reflected XSS | High | Re-test required / update |
| MASAR-04 | SQL Injection | Critical | Re-test required / update |

## Evidence Requirements

For each finding, add:

- A sanitized screenshot.
- Request timestamp.
- Affected endpoint.
- Expected behavior.
- Observed behavior.
- Impact.
- Recommended remediation.
- Re-test result.

## Overall Risk

The combination of unrestricted file upload and command injection represented the highest risk because it provided multiple paths from a web request to operating-system command execution.
