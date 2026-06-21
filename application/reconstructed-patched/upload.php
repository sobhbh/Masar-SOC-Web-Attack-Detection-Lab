<?php
$message = '';
$ok = false;

$allowed = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload'])) {
    $file = $_FILES['upload'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Upload failed.';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $message = 'Error: File is larger than 2 MB.';
    } else {
        $original = $file['name'];
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
            $message = 'Error: Only valid JPG, PNG, or GIF images are allowed!';
        } else {
            $safe_name = bin2hex(random_bytes(16)) . '.' . $ext;
            $destination = __DIR__ . '/uploads/' . $safe_name;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $message = 'Upload accepted and stored with a randomized filename.';
                $ok = true;
            } else {
                $message = 'Upload failed.';
            }
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Secure Image Upload</title>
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
<h1>Secure Image Upload</h1>

<nav>
  <a href="index.php">Home</a>
  <a href="upload.php">File Upload</a>
  <a href="cmd.php">Command Injection</a>
  <a href="xss.php">Reflected XSS</a>
  <a href="sql.php">SQL Injection</a>
</nav>
<hr>

<?php if ($message): ?><div class="<?= $ok ? 'good' : 'bad' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="upload" accept=".jpg,.jpeg,.png,.gif" required>
  <button type="submit">Upload Case</button>
</form>
</body></html>
