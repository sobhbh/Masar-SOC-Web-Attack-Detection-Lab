# Remediation and Re-Testing

## File Upload

### Vulnerability

The application accepted unsafe files without sufficient server-side validation.

### Remediation

- Allow only explicitly required extensions.
- Verify MIME type using server-side file inspection.
- Generate a random filename.
- Store files outside the web root where practical.
- Block script execution in the upload directory.
- Apply size limits and least-privilege permissions.

### Re-Test

- Attempt to upload disallowed executable extensions.
- Test double extensions.
- Test mismatched MIME types.
- Confirm that an uploaded allowed file cannot be executed as PHP.

## OS Command Injection

### Vulnerability

Untrusted input was passed to a shell command.

### Remediation

- Remove shell execution when possible.
- Use a safe native API instead of a command-line utility.
- Enforce a strict allowlist for expected input such as an IP address or hostname.
- Reject shell metacharacters.
- Use safe argument handling only as defense in depth.

### Re-Test

- Submit separators such as semicolons, pipes, and logical operators.
- Submit URL-encoded variants.
- Confirm that only valid input is accepted.
- Confirm that no command output is returned.

## Reflected XSS

### Vulnerability

User input was reflected into HTML without encoding.

### Remediation

- Apply context-aware output encoding.
- In PHP HTML contexts, use `htmlspecialchars()` with appropriate flags and UTF-8.
- Validate input according to the expected format.
- Consider a Content Security Policy as defense in depth.

### Re-Test

- Submit script tags and encoded variants.
- Test event-handler attributes.
- Confirm the text is displayed as text rather than executed.

## SQL Injection

### Vulnerability

User input was concatenated directly into a SQL statement.

### Remediation

- Use PDO prepared statements.
- Bind parameters.
- Avoid returning passwords or unnecessary columns.
- Use a least-privilege database account.
- Return generic errors to users and log details securely.

### Re-Test

- Submit Boolean-based patterns.
- Submit quote characters.
- Submit UNION-style patterns.
- Confirm that the query structure cannot be modified.
- Confirm that sensitive fields are not displayed.

## Detection Validation

A blocked exploit attempt may still generate a useful detection event. After patching:

1. Run the original controlled test.
2. Confirm the application blocks the exploit.
3. Confirm Splunk still records and identifies the attempt.
4. Document the application result and detection result separately.
