<?php
require "auth.php";
require "config.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

// ดึงสินค้าตัวที่จะแก้
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    exit("ไม่พบสินค้า");
}

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$error = "";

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
            "UPDATE products SET name = ?, qty = ?, detail = ?, category_id = ? WHERE id = ?"
        );
        $stmt->execute([$name, $qty, $detail, $cat_id, $id]);

        header("Location: products.php");
        exit;
    }

    // ถ้ามี error ให้แสดงค่าที่เพิ่งกรอกแทนค่าเดิม
    $product['name']        = $name;
    $product['qty']         = $qty;
    $product['detail']      = $detail;
    $product['category_id'] = $cat_id;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <title>แก้ไขสินค้า</title>
</head>
<body>
    <h2>แก้ไขสินค้า</h2>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <label>ชื่อสินค้า</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>">

    <label>จำนวน</label>
    <input type="number" name="qty" min="0" value="<?= (int)$product['qty'] ?>">

    <label>หมวดหมู่</label>
    <select name="category_id">
        <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>รายละเอียด</label>
    <textarea name="detail" rows="3"><?= htmlspecialchars($product['detail'] ?? '') ?></textarea>

    <div class="actions">
                <button type="submit">บันทึก</button>
                <a class="btn btn-light" href="products.php">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>