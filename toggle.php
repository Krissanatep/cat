<?php
require "../db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT is_visible FROM catbreeds WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

$newStatus = $row['is_visible'] ? 0 : 1;

$update = $pdo->prepare("UPDATE catbreeds SET is_visible = ? WHERE id = ?");
$update->execute([$newStatus, $id]);

header("Location: index.php");
exit;
