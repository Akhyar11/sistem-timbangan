<?php
if (empty($_GET['id'])) {
    echo "<b>ERROR:</b> Bad request. Required parameters are missing.";
    exit;
} else {
    require_once __DIR__ . 'qrlib.php';
    $inputString = $_GET['id'];

    ob_start("callback");
    $codeText = $inputString;
    $debugLog = ob_get_contents();
    ob_end_clean();
    QRcode::png($codeText);
}
