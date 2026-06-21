<!doctype html>
<html><head><meta charset="utf-8"><title>Masar Secure Lab</title>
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
<h1>Masar Project - Patched Web Lab</h1>
<div class="good">Reconstructed secure version used to demonstrate remediation and re-testing.</div>

<nav>
  <a href="index.php">Home</a>
  <a href="upload.php">File Upload</a>
  <a href="cmd.php">Command Injection</a>
  <a href="xss.php">Reflected XSS</a>
  <a href="sql.php">SQL Injection</a>
</nav>
<hr>

<ul>
  <li>File uploads restricted to verified images.</li>
  <li>IP input validated before ping execution.</li>
  <li>User-controlled output encoded.</li>
  <li>Database access uses prepared statements and hides passwords.</li>
</ul>
</body></html>
