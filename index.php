<?php

require_once 'config/config.php';
require_once 'controllers/MovieController.php';

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/movies' && $method === 'GET') {

    $type = $_GET['type'] ?? 'popular';
    MovieController::list($type);

} elseif (preg_match('#^/movies/(\d+)$#', $path, $matches) && $method === 'GET') {

    $movieId = $matches[1];
    MovieController::getOne($movieId);

} elseif ($path === '/favorites' && $method === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["error" => "Données invalides"]);
        exit;
    }

    $file = 'storage/favorites.json';

    $favorites = [];

    if (file_exists($file)) {
        $favorites = json_decode(file_get_contents($file), true);
    }

    $favorites[] = $data;

    file_put_contents($file, json_encode($favorites, JSON_PRETTY_PRINT));

    http_response_code(201);
    echo json_encode(["message" => "Film ajouté aux favoris"]);

} else {

    http_response_code(404);
    echo json_encode(["error" => "Route inconnue"]);
}