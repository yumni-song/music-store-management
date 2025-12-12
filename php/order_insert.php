<?php
// order_insert.php
include 'db.php';

$cusnum  = $_POST['CusNum'] ?? null;
$munum   = $_POST['MuNum'] ?? null;
$shipnum = $_POST['ShipNum'] ?? null;
$dateStr = $_POST['Date'] ?? '';

if (!$cusnum || !$munum || !$shipnum) {
    echo "필수 값이 비어 있습니다. <a href='order_form.php'>돌아가기</a>";
    exit;
}

// 날짜가 비어 있으면 오늘 날짜 사용
if (trim($dateStr) === '') {
    $date = date('Y-m-d');
} else {
    $date = $dateStr; 
}

$stmt = $mysqli->prepare("
    INSERT INTO sales (CusNum, MuNum, Date, ShipNum)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("iisi", $cusnum, $munum, $date, $shipnum);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<p>주문이 성공적으로 등록되었습니다.</p>";
    echo "<p><a href='orders.php'>주문 목록 보기</a></p>";
} else {
    echo "<p>주문 등록에 실패했습니다.</p>";
    echo "<p><a href='order_form.php'>다시 시도</a></p>";
}

$stmt->close();
?>
<p><a href="index.php">메인으로</a></p>
