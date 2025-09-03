<?php
// تعريف ثابت للتحقق من أن الملف تم تضمينه بشكل صحيح
define('INCLUDED', true);
// تضمين ملف الوظائف
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حاسبة السعر بالليرة</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="container">
        <h2>حاسبة السعر بالليرة</h2>
        <form method="post">
            <input type="hidden" name="action" value="calculate">
            <input type="number" step="0.001" name="exchange_rate" value="<?php echo !empty($history) ? end($history)['exchange_rate'] : ''; ?>" placeholder="سعر الصرف (ل.ت لكل $)" required>
            <input type="number" step="0.001" name="usd_amount" placeholder="المبلغ بالدولار" required>

            <label for="profit">نسبة الربح:</label><br>
            <input type="range" id="profit" name="profit_percent" min="0" max="100" value="20"
                   oninput="updateSliderValue(this.value)">
            <div class="slider-value" id="sliderValue">20%</div>

            <button type="submit">احسب</button>
        </form>

        <?php if (!empty($msg)): ?>
            <div id="notification" class="notification <?= $msgType ?>"><?= $msg ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['calculated'])): ?>
            <div class="result">
                السعر بالليرة مع الربح: <?= number_format(end($history)['final_price'], 0, '.', ',') ?> ل.ت
            </div>
        <?php endif; ?>

        <div class="history">
            <h3>سجل العمليات</h3>
            <?php if (!empty($history)): ?>
                <table>
                    <tr>
                        <th>التاريخ</th>
                        <th>سعر الصرف</th>
                        <th>المبلغ $</th>
                        <th>الربح %</th>
                        <th>السعر النهائي (ل.ت)</th>
                    </tr>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['time']) ?></td>
                            <td><?= htmlspecialchars($row['exchange_rate']) ?></td>
                            <td><?= htmlspecialchars($row['usd_amount']) ?></td>
                            <td><?= htmlspecialchars($row['profit_percent']) ?>%</td>
                            <td><?= htmlspecialchars($row['final_price']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <!-- صف المجموع -->
                    <tr style="font-weight: bold; background-color: #f0f0f0;">
                        <td colspan="2">المجموع الكلي</td>
                        <td>
                            <?= number_format(getTotalUsd($history), 2) ?>
                        </td>
                        <td>-</td>
                        <td>
                            <?= number_format(getTotalPrice($history), 0, '.', ',') ?> ل.ت
                        </td>
                    </tr>
                </table>
            <?php else: ?>
                <p>لا يوجد سجل بعد.</p>
            <?php endif; ?>
        </div>

        <form method="post" style="margin-top:20px;">
            <input type="hidden" name="action" value="clear">
            <input type="password" name="password" placeholder="ادخل كلمة المرور لمسح السجل">
            <button type="submit" style="background:#dc3545;">مسح السجل</button>
        </form>
    </div>
</body>
</html>
