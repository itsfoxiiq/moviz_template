
<?php

function getMovies() {

    $movies = [
        [
            "titre" => "Inception",
            "synopsis" => "Un voleur spécialisé dans l'extraction de secrets entre dans les rêves.",
            "date de sortie" => "2010"
        ],
        [
            "titre" => "Interstellar",
            "synopsis" => "Une équipe part explorer l'espace pour trouver une nouvelle planète habitable.",
            "date de sortie" => "2014"
        ],
        [
            "titre" => "Titanic",
            "synopsis" => "Une histoire d'amour à bord du célèbre paquebot Titanic.",
            "date de sortie" => "1997"
        ]
    ];

    return $movies;
}

function getMovieByIndex($index) {

    $movies = getMovies();

    return $movies[$index] ;
}

?>
