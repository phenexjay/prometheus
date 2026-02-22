<?php

namespace App\Core;

class Logger
{
    public static function error(string $message): void
    {
        $config = require __DIR__ . '/../../config/config.php';

        $logPath = $config['log_path'] ?? __DIR__ . '/../../storage/logs/app.log';

        $date = date('Y-m-d H:i:s');
        $entry = "[$date] ERROR: $message\n";

        file_put_contents($logPath, $entry, FILE_APPEND);
    }
}
