<?php
require "../db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO CatBreeds
    (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible)
    VALUES (:name_th, :name_en, :description, :characteristics, :care_instructions, :image_url, :is_visible)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name_th' => $_POST['name_th'],
        ':name_en' => $_POST['name_en'],
        ':description' => $_POST['description'],
        ':characteristics' => $_POST['characteristics'],
        ':care_instructions' => $_POST['care_instructions'],
        ':image_url' => $_POST['image_url'],
        ':is_visible' => $_POST['is_visible']
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสายพันธุ์แมว</title>
</head>
<body>

<h2>เพิ่มสายพันธุ์แมว</h2>

<form method="post">
    ชื่อไทย: <input type="text" name="name_th" required><br><br>
    ชื่ออังกฤษ: <input type="text" name="name_en" required><br><br>
    คำอธิบาย: <textarea name="description" required></textarea><br><br>
    ลักษณะ: <textarea name="characteristics"></textarea><br><br>
    การดูแล: <textarea name="care_instructions"></textarea><br><br>
    URL รูปภาพ: <input type="text" name="image_url"><br><br>

    สถานะแสดงผล:
    <select name="is_visible">
        <option value="1">แสดง</option>
        <option value="0">ซ่อน</option>
    </select><br><br>

    <button type="submit">บันทึกข้อมูล</button>
</form>

<a href="index.php">← กลับหน้ารายการ</a>

</body>
</html>
