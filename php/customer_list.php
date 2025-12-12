<?php
// customer_list.php
include 'db.php';

$sql = "
    SELECT CusNum, CusName, CusID
    FROM customer
    ORDER BY CusNum;
";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>고객 목록</title>
</head>
<body>
    <h1>고객 목록</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>번호(CusNum)</th>
            <th>이름</th>
            <th>로그인 ID</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['CusNum']) ?></td>
            <td><?= htmlspecialchars($row['CusName']) ?></td>
            <td><?= htmlspecialchars($row['CusID']) ?></td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="index.php">메인으로</a></p>
</body>
</html>
