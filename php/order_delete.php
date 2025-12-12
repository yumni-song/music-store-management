<?php
// order_delete.php
include 'db.php';

$salenum = $_GET['SaleNum'] ?? null;

if (!$salenum) {
    echo "삭제할 주문 번호가 없습니다.<br>";
    echo "<a href='orders.php'>주문 목록으로</a>";
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM sales WHERE SaleNum = ?");
$stmt->bind_param("i", $salenum);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<p>주문이 삭제되었습니다. (SaleNum = " . htmlspecialchars($salenum) . ")</p>";
} else {
    echo "<p>삭제할 주문을 찾지 못했습니다.</p>";
}

$stmt->close();
?>
<p><a href="orders.php">주문 목록으로</a></p>
<p><a href="index.php">메인으로</a></p>
