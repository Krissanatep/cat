<?php
require "../db.php";

$keyword = $_GET['q'] ?? "";

if ($keyword != "") {
    $stmt = $pdo->prepare("SELECT * FROM catbreeds WHERE is_visible=1 AND name_th LIKE :q ORDER BY id DESC");
    $stmt->execute(['q' => "%$keyword%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM catbreeds WHERE is_visible=1 ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Cat Breeds Gallery</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f2f4f8;
    margin: 0;
    padding: 20px;
}
.topbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.admin-btn {
    background:#1d4ed8;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    font-size:15px;
    font-weight:bold;
}
.search-box input {
    padding:8px 14px;
    border-radius:20px;
    border:1px solid #ccc;
}
h1 { text-align:center; }

.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:20px;
}
.card {
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}
.card img {
    width:100%;
    height:180px;
    object-fit:cover;
}
.info { padding:15px; }
.detail-btn {
    margin-top:10px;
    background:#16a34a;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    border:none;
    cursor:pointer;
}

/* Popup */
.modal {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.6);
}
.modal-content {
    background:white;
    width:500px;
    max-width:90%;
    margin:80px auto;
    border-radius:10px;
    padding:20px;
    position:relative;
}
.close {
    position:absolute;
    right:15px;
    top:10px;
    cursor:pointer;
    font-size:18px;
}
</style>
</head>
<body>

<div class="topbar">
    <a class="admin-btn" href="../back_end/index.php">⬅ กลับไป Admin</a>
    <form class="search-box" method="get">
        <input type="text" name="q" placeholder="ค้นหาชื่อแมว..." value="<?= htmlspecialchars($keyword) ?>">
    </form>
</div>

<h1>🐱 แกลเลอรีสายพันธุ์แมว</h1>

<div class="grid">
<?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<div class="card">
    <img src="<?= $row['image_url'] ?>">
    <div class="info">
        <h3><?= $row['name_th'] ?></h3>
        <small><?= $row['name_en'] ?></small>
        <p><?= mb_substr($row['description'],0,80) ?>...</p>
        <button class="detail-btn"
        onclick='openModal(
            <?= json_encode($row["name_th"]) ?>,
            <?= json_encode($row["name_en"]) ?>,
            <?= json_encode($row["description"]) ?>,
            <?= json_encode($row["image_url"]) ?>
        )'>ดูรายละเอียด</button>
    </div>
</div>
<?php } ?>
</div>

<div class="modal" id="detailModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">✖</span>
        <h2 id="mNameTh"></h2>
        <h4 id="mNameEn"></h4>
        <img id="mImg" style="width:100%;border-radius:8px;margin:10px 0;">
        <p id="mDesc"></p>
    </div>
</div>

<script>
function openModal(th,en,desc,img){
    mNameTh.innerText = th;
    mNameEn.innerText = en;
    mDesc.innerText = desc;
    mImg.src = img;
    detailModal.style.display = "block";
}
function closeModal(){
    detailModal.style.display = "none";
}
</script>

</body>
</html>
