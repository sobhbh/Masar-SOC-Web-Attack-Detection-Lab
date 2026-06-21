<?php
$host = trim($_GET['host'] ?? '');
$output = '';
$error = '';

if ($host !== '') {
    if (!filter_var($host, FILTER_VALIDATE_IP)) {
        $error = 'Error: Invalid IP address.';
    } else {
        $command = '/bin/ping -c 1 -- ' . escapeshellarg($host) . ' 2>&1';
        $output = shell_exec($command) ?? '';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Secure Ping Tool</title>
<style>
body { font-family: Arial, sans-serif; max-width: 900px; margin: 32px auto; padding: 0 18px; }
nav a { margin-right: 12px; }
form { margin: 18px 0; }
input, button { padding: 6px 8px; }
pre { background: #f4f4f4; padding: 12px; white-space: pre-wrap; }
.notice { padding: 10px; background: #fff3cd; border: 1px solid #ffe69c; }
.good { padding: 10px; background: #d1e7dd; border: 1px solid #badbcc; }
.bad { padding: 10px; background: #f8d7da; border: 1px solid #f5c2c7; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #aaa; padding: 8px; text-align: left; }
</style>
</head>
<body>
<h1>Secure Ping Tool</h1>

<nav>
  <a href="index.php">Home</a>
  <a href="upload.php">File Upload</a>
  <a href="cmd.php">Command Injection</a>
  <a href="xss.php">Reflected XSS</a>
  <a href="sql.php">SQL Injection</a>
</nav>
<hr>

<form method="get">
  <label>IP: <input name="host" value="<?= htmlspecialchars($host, ENT_QUOTES, 'UTF-8') ?>"></label>
  <button type="submit">Ping</button>
</form>
<?php if ($error): ?><div class="bad"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($output): ?><pre><?= htmlspecialchars($output, ENT_QUOTES, 'UTF-8') ?></pre><?php endif; ?>
</body></html>
