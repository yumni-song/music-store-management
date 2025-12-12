<?php
// orders.php
include 'db.php';

$sql = "
    SELECT
        s.SaleNum,
        c.CusName,
        m.MuName,
        m.Artist,
        m.Price,
        sh.ShipCompany,
        sh.Status,
        s.Date
    FROM sales s
    JOIN customer  c  ON s.CusNum  = c.CusNum
    JOIN musicinfo m  ON s.MuNum   = m.MuNum
    JOIN shipping  sh ON s.ShipNum = sh.ShipNum
    ORDER BY s.Date;
";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>주문 내역</title>
</head>
<body>
    <h1>주문 내역 (4개 테이블 조인)</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>SaleNum</th>
            <th>고객명</th>
            <th>음반명</th>
            <th>아티스트</th>
            <th>가격</th>
            <th>택배사</th>
            <th>배송상태</th>
            <th>주문일</th>
            <th>작업</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['SaleNum']) ?></td>
            <td><?= htmlspecialchars($row['CusName']) ?></td>
            <td><?= htmlspecialchars($row['MuName']) ?></td>
            <td><?= htmlspecialchars($row['Artist']) ?></td>
            <td><?= htmlspecialchars($row['Price']) ?></td>
            <td><?= htmlspecialchars($row['ShipCompany']) ?></td>
            <td><?= htmlspecialchars($row['Status']) ?></td>
            <td><?= htmlspecialchars($row['Date']) ?></td>
            <td>
                <!-- 삭제 버튼 -->
                <a href="order_delete.php?SaleNum=<?= $row['SaleNum'] ?>"
                    onclick="return confirm('정말 삭제하시겠습니까?');">
                    삭제
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="order_form.php">새 주문 넣기</a></p>
    <p><a href="shipping_update_form.php">배송 상태 변경</a></p>
    <p><a href="index.php">메인으로</a></p>
</body>
</html>
