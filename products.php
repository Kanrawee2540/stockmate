<?php
require "auth.php";
require "config.php";

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// 1. เขียน SQL: SELECT ชื่อ, จำนวน จากตาราง products
$sql = "SELECT p.id, p.name, p.qty, c.name AS category
        FROM products p
        JOIN categories c ON p.category_id = c.id
        ORDER BY p.qty DESC";
// 2. เตรียมและรันคำสั่ง
$stmt = $pdo->prepare($sql);
$stmt->execute();

// 3. ดึงข้อมูลทั้งหมดเก็บไว้ในตัวแปร
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <title>StockMate</title>
   
</head>
<body>
<div class="container">
    <div class="topbar">
        <h1>StockMate</h1>
        <div>
            <span>สวัสดี <?= htmlspecialchars($_SESSION['username']) ?></span>
            <form method="post" action="logout.php" class="inline">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <button class="btn-light btn-sm">ออกจากระบบ</button>
            </form>
        </div>
    </div>

    <div class="card">
        <a class="btn" href="add.php">+ เพิ่มสินค้า</a>

        <div class="table-wrap">
        <table>
            <tr><th>ชื่อ</th><th>หมวดหมู่</th><th>จำนวน</th><th></th></tr>
            <?php foreach ($items as $row): ?>
            <tr class="<?= $row['qty'] < 5 ? 'low' : '' ?>">
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category'] ?? '') ?></td>
                <td><?= $row['qty'] ?></td>
                <td>
                    <a class="btn btn-light btn-sm" href="edit.php?id=<?= $row['id'] ?>">แก้ไข</a>
                    <form method="post" action="delete.php" class="inline"
                          onsubmit="return confirm('ลบสินค้านี้?')">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button class="btn-danger btn-sm">ลบ</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
    </div>
</div>
</body>
</html>