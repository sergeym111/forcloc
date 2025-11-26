<?php
class DataBase
{
    private static $instance = null;

    private $connection = null;

    protected function __construct()
    {
        $this->connection = new \PDO(
            'mysql:host=localhost;dbname=field_experiment;charset=utf8',
            'root',
            '12345',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    protected function __clone()
    {

    }

    public function __wakeup()
    {
        throw new \BadMethodCallException('Unable to deserealize database connection');
    }

    public static function getInstance(): DataBase
    {
        if (null === self::$instance) {
            self::$instance = new static();
        }
        return self::$instance;
    }

    public static function connection(): \PDO
    {
        return static::getInstance()->connection;
    }

    public static function lastInsertId(): int
    {
        return intval(static::connection()->lastInsertId());
    }

    public static function get_connection(): \PDO
    {
        return static::connection();
    }
}