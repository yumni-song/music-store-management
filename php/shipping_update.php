<?php
// shipping_update.php
include 'db.php';

$shipnum = $_POST['ShipNum'] ?? null;
$status  = $_POST['Status'] ?? '';

if (!$shipnum || !$status) {
    echo "ShipNum 또는 Status가 비어 있습니다.<br>";
    echo "<a href='shipping_update_form.php'>돌아가기</a>";
    exit;
}

$stmt = $mysqli->prepare("
    UPDATE shipping
    SET Status = ?
    WHERE ShipNum = ?
");
$stmt->bind_param("si", $status, $shipnum);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<p>배송 상태가 변경되었습니다. (ShipNum = " . htmlspecialchars($shipnum) . ", Status = " . htmlspecialchars($status) . ")</p>";
} else {
    echo "<p>상태 변경에 실패했습니다. ShipNum을 다시 확인하세요.</p>";
}

$stmt->close();
?>
<p><a href="shipping_update_form.php">다시 상태 변경하기</a></p>
<p><a href="orders.php">주문 목록으로</a></p>
<p><a href="index.php">메인으로</a></p>
