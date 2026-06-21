<?php
function get_db(): PDO {
    $path = __DIR__ . '/lab.sqlite';
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        username TEXT NOT NULL,
        password TEXT NOT NULL
    )');
    $count = (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
        $stmt = $db->prepare('INSERT INTO users (id, username, password) VALUES (?, ?, ?)');
        $stmt->execute([1, 'admin', 'TrainingOnly-01']);
        $stmt->execute([2, 'omar', 'TrainingOnly-02']);
    }
    return $db;
}
