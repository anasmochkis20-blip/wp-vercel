<?php
ob_start();
require 'main.php';

$log = "VISIT FROM " . $_SERVER['REMOTE_ADDR'] . "\n";
$fp = @fopen("/tmp/logs.txt", "a");
if ($fp) {
    fwrite($fp, $log);
    fclose($fp);
}

header("Location: auth/index.php");
exit;
