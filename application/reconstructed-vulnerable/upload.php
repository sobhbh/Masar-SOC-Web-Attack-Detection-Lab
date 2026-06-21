<?php
$message = '';
$link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload'])) {
    $name = basename($_FILES['upload']['name']);
    $destination = __DIR__ . '/uploads/' . $name;

    // Intentionally vulnerable: no extension, MIME, size, or execution checks.
    if (move_uploaded_file($_FILES['upload']['tmp_name'], $destination)) {
        $message = 'Uploaded to: uploads/' . $name;
        $link = 'uploads/' . rawurlencode($name);
    } else {
        $message = 'Upload failed.';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Vuln File Upload</title>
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
<h1>Vuln 1: File Upload</h1>
<div class="notice">Intentionally vulnerable. Run only on localhost in an isolated lab.</div>

<nav>
  <a href="index.php">Home</a>
  <a href="upload.php">File Upload</a>
  <a href="cmd.php">Command Injection</a>
  <a href="xss.php">Reflected XSS</a>
  <a href="sql.php">SQL Injection</a>
</nav>
<hr>

<?php if ($message): ?>
<p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if ($link): ?>
<p><a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">Open uploaded file</a></p>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="upload" required>
  <button type="submit">Upload</button>
</form>
</body></html>
