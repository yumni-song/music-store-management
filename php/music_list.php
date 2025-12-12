<?php
// music_list.php
include 'db.php';

$sql = "
    SELECT MuNum, MuName, Artist, Price, MuCompany
    FROM musicinfo
    ORDER BY MuNum;
";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>음반 목록</title>
</head>
<body>
    <h1>음반 목록</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>번호(MuNum)</th>
            <th>음반명</th>
            <th>아티스트</th>
            <th>가격</th>
            <th>회사</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['MuNum']) ?></td>
            <td><?= htmlspecialchars($row['MuName']) ?></td>
            <td><?= htmlspecialchars($row['Artist']) ?></td>
            <td><?= htmlspecialchars($row['Price']) ?></td>
            <td><?= htmlspecialchars($row['MuCompany']) ?></td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="index.php">메인으로</a></p>
</body>
</html>
