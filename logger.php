<?php
// logger.php - simple app logger
// Usage: require_once __DIR__ . '/logger.php'; log_event($page, $action, $dataArray);

function log_event($page, $action, $data = array()) {
    // Determine IP
    $ip = 'cli';
    if (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] . ',' . $ip;
        }
    } elseif (php_sapi_name() === 'cli') {
        $ip = 'cli';
    }

    $date = date('Y-m-d H:i:s');
    $logdir = __DIR__ . '/logs';
    if (!is_dir($logdir)) {
        @mkdir($logdir, 0755, true);
    }
    $logfile = $logdir . '/' . date('Y-m-d') . '.log';
    $payload = is_array($data) ? $data : ['data' => $data];
    // Sanitize: remove newlines in values
    array_walk_recursive($payload, function(&$v){ $v = preg_replace("/\r|\n/", ' ', (string)$v); });

    $line = sprintf("%s | %s | %s | %s | %s\n",
        $date,
        $ip,
        $page,
        $action,
        json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    );
    @file_put_contents($logfile, $line, FILE_APPEND | LOCK_EX);
}
