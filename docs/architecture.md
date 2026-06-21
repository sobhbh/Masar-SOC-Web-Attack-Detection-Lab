# Lab Architecture

## Design

The entire lab ran on one Kali Linux virtual machine hosted in VMware Workstation.

The environment contained three logical roles:

1. **Attacker role:** Firefox, cURL, browser developer tools, Netcat, and Linux CLI.
2. **Target role:** Apache and the PHP application under `/var/www/html/masar/`.
3. **SIEM role:** Splunk Enterprise under `/opt/splunk`, monitoring Apache logs.

## Data Flow

```mermaid
flowchart LR
    A[Browser and terminal tools] -->|HTTP requests| B[Apache + Masar PHP application]
    B -->|access.log and error.log| C[Splunk Enterprise]
    C --> D[Searches and detection]
    D --> E[Timeline reconstruction]
    E --> F[Containment and remediation]
    F --> G[Re-testing]
```

## Rationale

A single-host design was used to reduce resource consumption and simplify lab management while retaining logical separation between the attack, target, and monitoring functions.

## Limitations

- No network segmentation.
- No separate Splunk forwarder.
- No endpoint detection and response platform.
- Limited telemetry beyond Apache logs and shell history.
- Not representative of a production enterprise architecture.
