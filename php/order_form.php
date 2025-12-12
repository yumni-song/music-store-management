<?php
// order_form.php
include 'db.php';

$customers = $mysqli->query("SELECT CusNum, CusName, CusID FROM customer ORDER BY CusNum;");
$music     = $mysqli->query("SELECT MuNum, MuName, Artist FROM musicinfo ORDER BY MuNum;");
$shipping  = $mysqli->query("SELECT ShipNum, ShipCompany, Status FROM shipping ORDER BY ShipNum;");
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>새 주문 넣기</title>
</head>
<body>
    <h1>새 주문 넣기</h1>

    <form method="post" action="order_insert.php">
        <p>
            <label>고객 선택:</label><br>
            <select name="CusNum" required>
                <option value="">-- 고객 선택 --</option>
                <?php while ($c = $customers->fetch_assoc()) { ?>
                    <option value="<?= $c['CusNum'] ?>">
                        [<?= $c['CusNum'] ?>] <?= htmlspecialchars($c['CusName']) ?> (<?= htmlspecialchars($c['CusID']) ?>)
                    </option>
                <?php } ?>
            </select>
        </p>

        <p>
            <label>음반 선택:</label><br>
            <select name="MuNum" required>
                <option value="">-- 음반 선택 --</option>
                <?php while ($m = $music->fetch_assoc()) { ?>
                    <option value="<?= $m['MuNum'] ?>">
                        [<?= $m['MuNum'] ?>] <?= htmlspecialchars($m['MuName']) ?> - <?= htmlspecialchars($m['Artist']) ?>
                    </option>
                <?php } ?>
            </select>
        </p>

        <p>
            <label>배송 선택:</label><br>
            <select name="ShipNum" required>
                <option value="">-- 배송 선택 --</option>
                <?php while ($s = $shipping->fetch_assoc()) { ?>
                    <option value="<?= $s['ShipNum'] ?>">
                        [<?= $s['ShipNum'] ?>] <?= htmlspecialchars($s['ShipCompany']) ?> (<?= htmlspecialchars($s['Status']) ?>)
                    </option>
                <?php } ?>
            </select>
        </p>

        <p>
            <label>주문 날짜 (YYYY-MM-DD, 비워두면 오늘 날짜):</label><br>
            <input type="text" name="Date" placeholder="예: 2025-11-27">
        </p>

        <p>
            <button type="submit">주문 등록</button>
        </p>
    </form>

    <p><a href="orders.php">주문 목록으로</a></p>
    <p><a href="index.php">메인으로</a></p>
</body>
</html>
