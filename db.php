<?php
$db = new PDO('sqlite:' . __DIR__ . '/school.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
if (!$db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='registrations'")->fetchColumn()) {
    $db->exec(file_get_contents(__DIR__ . '/database.sql'));
}
$directions = $db->query('SELECT * FROM directions ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
