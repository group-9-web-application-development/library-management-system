<?php

class Database
{
    private static $connection = null;

    public static function connection()
    {
        if (self::$connection === null) {
            self::$connection = require __DIR__ . '/../configs/connectdatabase.php';
        }

        return self::$connection;
    }
}
