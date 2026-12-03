
<?php

// Fonction qui retourne les films
function getMovies(PDO $pdo) {

    $query = $pdo->query("SELECT * FROM movies");
    $query -> execute();
    $movies = $query->fetchAll(PDO::FETCH_ASSOC);

    return $movies;
}


// Fonction qui retourne un film selon son index
function getMovieById(int $id, PDO $pdo) {
    $movies = getMovies($pdo);

    foreach ($movies as $key => $movie) {
        if ($key === $id) {
            return $movie;
        }
    }

    return null;
}

?>
