<?php
namespace App\Models;


require_once __DIR__ . '/../Core/Model.php';


use App\Core\Model;
use PDO;


class User extends Model
{
public static function all()
{
$stmt = self::db()->query('SELECT id, nome, email FROM users LIMIT 100');
return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}