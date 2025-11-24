<?php
namespace App\Controllers;


require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/User.php';


use App\Core\Controller;
use App\Models\User;


class HomeController extends Controller
{
public function index()
{
$users = User::all();
$this->view('home/index', ['users' => $users]);
}
}