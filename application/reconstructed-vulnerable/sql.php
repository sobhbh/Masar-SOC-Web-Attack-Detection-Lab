<?php
require __DIR__ . '/db.php';
$id = $_GET['id'] ?? '';
$rows = [];
$error = '';

if ($id !== '') {
    try {
        $db = get_db();
        // Intentionally vulnerable: raw input changes the SQL statement.
        $sql = 'SELECT id, username, password FROM users WHERE id = ' . $id;
        $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>SQL Injection Lab</title>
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
<h1>Masar Project - SQL Injection Lab</h1>
<div class="notice">Intentionally vulnerable. The included users are synthetic lab records.</div>

<nav>
  <a href="index.php">Home</a>
  <a href="upload.php">File Upload</a>
  <a href="cmd.php">Command Injection</a>
  <a href="xss.php">Reflected XSS</a>
  <a href="sql.php">SQL Injection</a>
</nav>
<hr>

<form method="get">
  <label>Enter User ID: <input name="id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. 1"></label>
  <button type="submit">Search</button>
</form>
<?php if ($error): ?><div class="bad"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($rows): ?>
<h2>Database Results:</h2>
<table><tr><th>ID</th><th>User</th><th>Password</th></tr>
<?php foreach ($rows as $row): ?>
<tr>
<td><?= htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($row['password'], ENT_QUOTES, 'UTF-8') ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body></html>
