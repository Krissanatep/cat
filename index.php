<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "../db.php";

$stmt = $pdo->query("SELECT * FROM catbreeds ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Back-end จัดการสายพันธุ์แมว</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 30px;
        }
        h2 {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #2563eb;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-size: 13px;
        }
        .btn-add { background: #16a34a; }
        .btn-edit { background: #0ea5e9; }
        .btn-del { background: #dc2626; }
        .btn-front { background: #4b5563; }
    </style>
</head>
<body>

<a class="btn btn-front" href="../front_end/index.php">ไปหน้า Front-end</a>
<h2>ระบบจัดการสายพันธุ์แมว (Admin)</h2>
<br>
<a class="btn btn-add" href="add.php">➕ เพิ่มสายพันธุ์</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>ชื่อไทย</th>
        <th>ชื่ออังกฤษ</th>
        <th>สถานะ</th>
        <th>จัดการ</th>
    </tr>
    <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name_th'] ?></td>
        <td><?= $row['name_en'] ?></td>
        <td><?= $row['is_visible'] ? "แสดง" : "ซ่อน" ?></td>
        <td>
            <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>">แก้ไข</a>
            <a class="btn btn-del" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('ลบจริงไหม?')">ลบ</a>
            <a class="button" href="toggle.php?id=<?= $row['id'] ?>">ซ่อน/แสดง</a>

        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
