# Splunk Detection Searches

The screenshots confirm these values:

```text
source=/var/log/apache2/access.log
sourcetype=access_combined
```

The Splunk index name is not visible in the surviving evidence. Therefore, the portfolio searches use:

```spl
index=*
```

This is intentionally conservative and avoids inventing a value. In a rebuilt lab, replace `index=*` with a dedicated index such as `index=masar_lab`.

## Included Searches

| File | Purpose |
|---|---|
| `01_suspicious_file_upload.spl` | Detect upload activity and access to executable files |
| `02_reflected_xss.spl` | Detect common XSS patterns and encoded variants |
| `03_os_command_injection.spl` | Detect shell metacharacters and command indicators |
| `04_sql_injection.spl` | Detect common SQL injection patterns |
| `05_web_shell_access.spl` | Detect possible command parameters sent to an uploaded script |
| `06_attack_timeline.spl` | Build a chronological view across all lab endpoints |

## Important Note

A pattern match is an investigation lead, not proof of compromise. Production deployment requires URL decoding, field normalization, baselining, allowlists, and correlation with endpoint telemetry.
