
<?php

// Fonction qui retourne les films
function getMovies() {

    $movies = [
        [
            "title" => "Inception",
            "summary" => "Un voleur spécialisé dans l'extraction de secrets entre dans les rêves.",
            "release_date" => "2010"
        ],
        [
            "title" => "Interstellar",
            "summary" => "Une équipe part explorer l'espace pour trouver une nouvelle planète habitable.",
            "release_date" => "2014"
        ],
        [
            "title" => "Titanic",
            "summary" => "Une histoire d'amour à bord du célèbre paquebot Titanic.",
            "release_date" => "1997"
        ]
    ];

    return $movies;
}


// Fonction qui retourne un film selon son index
function getMovieByIndex(int $index) {
    $movies = getMovies();

    foreach ($movies as $key => $movie) {
        if ($key === $index) {
            return $movie;
        }
    }

    return null;
}

?>
