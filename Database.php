<?php

class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        $dsn = 'sqlite:' . DB_PATH;
        $this->connection = new PDO($dsn, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $this->initializeTables();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    private function initializeTables()
    {
        $this->connection->exec('
            CREATE TABLE IF NOT EXISTS applicants (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                gender TEXT NOT NULL,
                age TEXT NOT NULL,
                education TEXT NOT NULL,
                hukou TEXT NOT NULL,
                address TEXT NOT NULL,
                phone TEXT NOT NULL,
                disability TEXT,
                remark TEXT,
                status TEXT DEFAULT "待面试",
                create_time DATETIME DEFAULT CURRENT_TIMESTAMP,
                videos TEXT
            )
        ');

        try {
            $this->connection->exec('ALTER TABLE applicants ADD COLUMN remark TEXT');
        } catch (Exception $e) {
        }
    }

    public function prepare($sql)
    {
        return $this->connection->prepare($sql);
    }

    public function query($sql)
    {
        return $this->connection->query($sql);
    }

    public function exec($sql)
    {
        return $this->connection->exec($sql);
    }

    public function lastInsertId()
    {
        return (int) $this->connection->lastInsertId();
    }

    public function quote($value)
    {
        return $this->connection->quote($value);
    }

    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
