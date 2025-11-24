<?php
namespace App\Core;


class Controller
{
protected function view($path, $data = [])
{
extract($data);
$viewFile = __DIR__ . '/../Views/' . $path . '.php';
if (!file_exists($viewFile)) {
throw new \Exception("View not found: {$viewFile}");
}
ob_start();
require $viewFile;
$content = ob_get_clean();
require __DIR__ . '/../Views/layout.php';
}
}