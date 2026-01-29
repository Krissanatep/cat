<?php
require "../db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM catbreeds WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $name_th = $_POST['name_th'];
    $name_en = $_POST['name_en'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];

    $update = $pdo->prepare("
        UPDATE catbreeds 
        SET name_th=?, name_en=?, description=?, image_url=? 
        WHERE id=?
    ");
    $update->execute([$name_th, $name_en, $description, $image_url, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลแมว</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>แก้ไขสายพันธุ์แมว</h2>

<form method="post">
    ชื่อไทย:<br>
    <input type="text" name="name_th" value="<?= $row['name_th'] ?>" required><br><br>

    ชื่ออังกฤษ:<br>
    <input type="text" name="name_en" value="<?= $row['name_en'] ?>" required><br><br>

    รายละเอียด:<br>
    <textarea name="description" rows="5" required><?= $row['description'] ?></textarea><br><br>

    ลิงก์รูปภาพ:<br>
    <input type="text" name="image_url" value="<?= $row['image_url'] ?>" required><br><br>

    <button type="submit" name="submit">บันทึกการแก้ไข</button>
    <a href="index.php">ยกเลิก</a>
</form>

</body>
</html>
