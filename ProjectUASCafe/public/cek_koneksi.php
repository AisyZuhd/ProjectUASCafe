<?php
// File Debugging untuk cek koneksi via IP
$hostname = gethostname();
$ip_lan = gethostbyname($hostname);

// Coba deteksi IP via exec jika di Windows
$ip_candidates = [];
@exec('ipconfig', $output);
foreach ($output as $line) {
    if (preg_match('/IPv4 Address.*:\s*([\d\.]+)/', $line, $matches)) {
        $ip_candidates[] = $matches[1];
    }
}

echo "<h1>Status Koneksi Server</h1>";
echo "<p><strong>Hostname:</strong> $hostname</p>";
echo "<p><strong>IP LAN Detected:</strong> " . implode(', ', $ip_candidates) . "</p>";
echo "<p><strong>Server Port:</strong> " . $_SERVER['SERVER_PORT'] . "</p>";
echo "<p><strong>Current Host Header:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";
echo "<p><strong>Script Path:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";

echo "<hr>";
echo "<h3>Coba akses file ini menggunakan IP:</h3>";

foreach ($ip_candidates as $ip) {
    if ($ip == '127.0.0.1') continue;
    
    $port = $_SERVER['SERVER_PORT'];
    $url = "http://$ip:$port" . $_SERVER['SCRIPT_NAME'];
    echo "<p><a href='$url'>$url</a> (Klik untuk tes)</p>";
}
?>
