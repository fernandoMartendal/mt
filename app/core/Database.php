<?php

class Database
{
    private static $connection;

    public static function connect()
    {
        if (!self::$connection) {
            $config = require __DIR__ . '/../../config/database.php';

            try {
                self::$connection = new mysqli(
                    $config['host'],
                    $config['user'],
                    $config['password'],
                    $config['database'],
                    (int) ($config['port'] ?? 3306)
                );
            } catch (mysqli_sql_exception $exception) {
                error_log('Database connection exception: ' . $exception->getMessage());
                http_response_code(500);
                die('Erro interno de conexao.');
            }

            if (self::$connection->connect_error) {
                error_log('Database connection error: ' . self::$connection->connect_error);
                http_response_code(500);
                die('Erro interno de conexao.');
            }

            if (!self::$connection->set_charset('utf8mb4')) {
                error_log('Database charset error: ' . self::$connection->error);
                http_response_code(500);
                die('Erro interno de conexao.');
            }
        }

        return self::$connection;
    }
}
