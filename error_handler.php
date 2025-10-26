    <?php
    // error_handler.php — simple file logger for backend errors

    function log_error($message) {
        $log_file = __DIR__ . '/error_log.txt';
        $date = date('Y-m-d H:i:s');
        $entry = "[$date] $message" . PHP_EOL;
        file_put_contents($log_file, $entry, FILE_APPEND | LOCK_EX);
    }
    ?>
