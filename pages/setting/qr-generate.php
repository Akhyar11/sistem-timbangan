<?php
if (empty($_GET['id'])) {
    echo "<b>ERROR:</b> Bad request. Required parameters are missing.";
    exit;
} else {
    require_once '../../vendor/phpqrcode/qrlib.php';
    $inputString = $_GET['id'];

    ob_start("callback");
    $debugLog = ob_get_contents();
    ob_end_clean();
    QRcode::png($inputString);
}
?>