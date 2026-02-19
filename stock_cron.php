<?php

set_time_limit(0);

$lockFile = __DIR__ . "/stock_cron.lock";

if (file_exists($lockFile)) {
    exit("Already Running\n");
}

file_put_contents($lockFile, "running");

register_shutdown_function(function () use ($lockFile) {
    if (file_exists($lockFile)) {
        unlink($lockFile);
    }
});

$apiUrl = "https://itdpnandurbar.org/itdp/flutter_api_investeq/stock_update_cron_job_query_re.php"; 


while (true) {

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        file_put_contents(__DIR__ . "/cron_error.log",
            date('Y-m-d H:i:s') . " ERROR: " . curl_error($ch) . "\n",
            FILE_APPEND
        );
    } else {
        file_put_contents(__DIR__ . "/cron_success.log",
            date('Y-m-d H:i:s') . " SUCCESS\n",
            FILE_APPEND
        );
    }

    unset($ch);

    sleep(10);  
}