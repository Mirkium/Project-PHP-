<?php

class TMDBService {

    public static function getMovies($type) {
        $url = TMDB_BASE_URL . "/movie/$type?api_key=" . TMDB_API_KEY . "&language=fr-FR";

        $response = @file_get_contents($url);

        if ($response === FALSE) {
            throw new Exception("Erreur lors de l'appel à TMDB");
        }

        return json_decode($response, true);
    }

    public static function getMovieById($id)
    {
        $url = TMDB_BASE_URL . "/movie/$id?api_key=" . TMDB_API_KEY . "&language=fr-FR";

        $response = file_get_contents($url);

        if ($response === false) {
            throw new Exception("Film introuvable");
        }

        return json_decode($response, true);
    }
}