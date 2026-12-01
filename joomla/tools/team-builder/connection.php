<?php
require_once dirname(__DIR__, 2) . '/configuration.php';

function connectBuilder(): PDO
{
    static $connection;
    if ($connection === null) {
        $config = new JConfig();
        $address = parse_url('tcp://' . $config->host);
        $host = trim($address['host'], '[]');
        $port = $address['port'] ?? 3306;
        $connection = new PDO(
            "mysql:host=$host;port=$port;dbname={$config->db};charset=utf8mb4",
            $config->user,
            $config->password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }

    return $connection;
}

function champDb(): PDO { return connectBuilder(); }
function compDb(): PDO { return connectBuilder(); }
