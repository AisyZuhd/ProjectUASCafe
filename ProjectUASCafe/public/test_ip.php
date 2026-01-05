<?php
echo "Host Name: " . gethostname() . "\n";
echo "Host By Name: " . gethostbyname(gethostname()) . "\n";
echo "Server Addr: " . $_SERVER['SERVER_ADDR'] . "\n";
$out = [];
exec('ipconfig', $out);
echo implode("\n", $out);

require_once '../config/config.php';
echo "\n\nDetected BASEURL: " . BASEURL . "\n";
