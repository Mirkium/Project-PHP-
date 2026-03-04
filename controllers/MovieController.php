<?php

require_once __DIR__ . '/../services/TMDBService.php';

class MovieController {

    public static function list($type) {
        try {
            $movies = TMDBService::getMovies($type);
            http_response_code(200);
            if (isset($_GET['sort']) && $_GET['sort'] === 'popularity') {
                usort($movies, fn($a, $b) => $b->popularity <=> $a->popularity);
            }
            echo json_encode($movies);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public static function getOne($id)
    {
        try {
            $movie = TMDBService::getMovieById($id);
            echo json_encode($movie);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}