<?php
namespace App\Core;


use PDO;


class Model
{
protected static $db;


public static function setDB(PDO $pdo)
{
self::$db = $pdo;
}


public static function db()
{
return self::$db;
}
}