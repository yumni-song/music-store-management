<?php
// shipping_update_form.php
include 'db.php';

$result = $mysqli->query("
    SELECT ShipNum, ShipCompany, Status
    FROM shipping
    ORDER BY ShipNum;
");
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>배송 상태 변경</title>
</head>
<body>
    <h1>배송 상태 변경</h1>

    <h2>현재 배송 정보</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ShipNum</th>
            <th>택배사</th>
            <th>상태</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['ShipNum']) ?></td>
            <td><?= htmlspecialchars($row['ShipCompany']) ?></td>
            <td><?= htmlspecialchars($row['Status']) ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>상태 변경</h2>
    <form method="post" action="shipping_update.php">
        <p>
            <label>배송 번호(ShipNum): </label>
            <input type="number" name="ShipNum" required>
        </p>
        <p>
            <label>새 상태: </label>
            <select name="Status" required>
                <option value="">-- 상태 선택 --</option>
                <option value="배송준비">배송준비</option>
                <option value="배송중">배송중</option>
                <option value="배송완료">배송완료</option>
                <option value="배송지연">배송지연</option>
            </select>
        </p>
        <p>
            <button type="submit">변경하기</button>
        </p>
    </form>

    <p><a href="orders.php">주문 목록으로</a></p>
    <p><a href="index.php">메인으로</a></p>
</body>
</html>
