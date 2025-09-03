<?php
// منع الوصول المباشر للملف
if (!defined('INCLUDED')) {
    die('لا يمكن الوصول المباشر لهذا الملف');
}

$finalPrice = null;
$password = "MK1994mk"; // كلمة السر لمسح السجل
$dataFile = "history.json";

// تحميل البيانات من ملف JSON
$history = [];
if (file_exists($dataFile)) {
    $history = json_decode(file_get_contents($dataFile), true);
    if (!is_array($history)) $history = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'calculate') {
        $exchangeRate = floatval($_POST['exchange_rate']);
        $usdAmount = floatval($_POST['usd_amount']);
        $profitPercent = floatval($_POST['profit_percent']);

        $amountInTry = $usdAmount * $exchangeRate;
        $profit = $amountInTry * ($profitPercent / 100);
        $finalPrice = $amountInTry + $profit;

        // تقريب للأعلى لأقرب رقم يقبل القسمة على 10
        $finalPrice = ceil($finalPrice / 10) * 10;

        // حفظ العملية في السجل
        $history[] = [
            'exchange_rate' => $exchangeRate,
            'usd_amount' => $usdAmount,
            'profit_percent' => $profitPercent,
            'final_price' => $finalPrice,
            'time' => date("Y-m-d H:i:s")
        ];
        file_put_contents($dataFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        // إعادة توجيه لمنع ظهور رسالة إعادة الإرسال
        header("Location: " . $_SERVER['PHP_SELF'] . "?calculated=1");
        exit;
    }

    if (isset($_POST['action']) && $_POST['action'] === 'clear') {
        $enteredPassword = $_POST['password'] ?? '';
        if ($enteredPassword === $password) {
            $history = [];
            file_put_contents($dataFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            header("Location: " . $_SERVER['PHP_SELF'] . "?cleared=1");
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?error=1");
        }
        exit;
    }
}

// رسائل النجاح والخطأ
$msg = '';
$msgType = '';
if (isset($_GET['calculated'])) {
    $msg = "تم إجراء العملية بنجاح ✅";
    $msgType = "success";
} elseif (isset($_GET['cleared'])) {
    $msg = "تم مسح السجل بنجاح ✅";
    $msgType = "success";
} elseif (isset($_GET['error'])) {
    $msg = "كلمة المرور غير صحيحة ❌";
    $msgType = "error";
}

// دالة لحساب المجموع الكلي للدولار
function getTotalUsd($history) {
    return array_sum(array_column($history, 'usd_amount'));
}

// دالة لحساب المجموع الكلي للسعر النهائي
function getTotalPrice($history) {
    return array_sum(array_column($history, 'final_price'));
}
?>