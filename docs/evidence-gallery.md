# Evidence Gallery

The following screenshots are surviving evidence from the original authorized lab. A vulnerable SQL screenshot was redacted to remove demo passwords.

## Lab Execution and Initial Access

### Shell Session in the Web-Server Context

![Reverse shell session](../evidence/01-lab-reverse-shell-session.png)

The terminal shows Apache setup activity, a local listener on TCP port `4444`, and a shell executing as `www-data`.

### Splunk Apache Log Ingestion

![Splunk Apache log ingestion](../evidence/02-splunk-apache-log-ingestion.png)

Apache access events are visible in Splunk.

## Vulnerability Evidence

### Unrestricted File Upload

![Vulnerable file upload](../evidence/03-vulnerable-file-upload.png)

### OS Command Injection

![OS command injection](../evidence/04-vulnerable-command-injection.png)

The injected command returned the identity of the `www-data` account.

### Reflected XSS

![Reflected XSS](../evidence/05-vulnerable-reflected-xss.png)

### SQL Injection

![SQL injection redacted](../evidence/06-vulnerable-sql-injection-redacted.png)

The screenshot demonstrates unauthorized retrieval of multiple records. Demo passwords were redacted in the public evidence copy.

## Splunk Detection Evidence

### Shell Indicators

![Splunk shell indicators](../evidence/07-splunk-shell-indicators.png)

### Attack Timeline

![Splunk attack timeline](../evidence/08-splunk-attack-timeline.png)

### XSS Events

![Splunk XSS events](../evidence/09-splunk-xss-events.png)

### SQL Injection Events

![Splunk SQL injection events](../evidence/10-splunk-sql-injection-events.png)

## Remediation and Re-Test Evidence

### Editing the PHP Pages

![Remediation editing](../evidence/11-remediation-editing.png)

### File Upload Blocked

![Patched file upload](../evidence/12-patched-file-upload.png)

### Command Injection Blocked

![Patched command injection](../evidence/13-patched-command-injection.png)

### XSS Output Encoded

![Patched XSS](../evidence/14-patched-xss.png)

### SQL Injection Blocked and Password Hidden

![Patched SQL injection](../evidence/15-patched-sql-injection.png)
