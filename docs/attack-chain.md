# Attack Chain

## Scope

Testing was restricted to the local Masar application and its in-scope endpoints:

- `/masar/index.php`
- `/masar/upload.php`
- `/masar/cmd.php`
- `/masar/xss.php`
- `/masar/sql.php`

External systems, destructive actions, and privilege escalation beyond the `www-data` context were outside scope.

## Methodology

The assessment used a black-box approach:

1. Reconnaissance and application mapping.
2. Input-point identification.
3. Manual vulnerability testing.
4. Controlled proof of impact.
5. Evidence collection.
6. Handoff to incident response and remediation.

## Observed Chain

### 1. Reconnaissance

Manual browsing identified forms and input fields across the four vulnerable endpoints.

### 2. Initial Access Through File Upload

The upload function accepted unsafe server-executable content. Accessing the uploaded file confirmed execution in the web-server context.

### 3. Command Execution

The command page passed unsafe user input to the operating system, enabling arbitrary command execution.

### 4. Interactive Access

A controlled shell connection was established on TCP port `4444`, and the session executed as `www-data`.

### 5. Client-Side Injection

The XSS page reflected input without appropriate output encoding, enabling JavaScript execution in the browser.

### 6. Database Injection

The SQL page concatenated user input into a query, enabling unauthorized database-result manipulation.

## Evidence

Public evidence should demonstrate impact without publishing reusable offensive payloads. Redact database records, credentials, private IP addresses, and operational shell code.
