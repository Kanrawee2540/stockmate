<?php
require "auth.php";
require "config.php";

$error = "";

// ดึงหมวดหมู่มาใส่ใน dropdown
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $qty    = (int)($_POST['qty'] ?? 0);
    $detail = trim($_POST['detail'] ?? '');
    $cat_id = (int)($_POST['category_id'] ?? 0);

    if ($name === '') {
        $error = "กรุณากรอกชื่อสินค้า";
    } elseif ($qty < 0) {
        $error = "จำนวนต้องไม่ติดลบ";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO products (name, qty, detail, category_id) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$name, $qty, $detail, $cat_id]);

        header("Location: products.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <title>เพิ่มสินค้า</title>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>เพิ่มสินค้า</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>ชื่อสินค้า</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

            <label>จำนวน</label>
            <input type="number" name="qty" min="0" value="<?= (int)($_POST['qty'] ?? 0) ?>">

            <label>หมวดหมู่</label>
            <select name="category_id">
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>รายละเอียด</label>
            <textarea name="detail" rows="3"><?= htmlspecialchars($_POST['detail'] ?? '') ?></textarea>

            <div class="actions">
                <button type="submit">บันทึก</button>
                <a class="btn btn-light" href="products.php">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>