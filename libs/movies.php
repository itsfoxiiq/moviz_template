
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
    $query = $pdo->prepare("SELECT * FROM movies WHERE id = :id");
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $movie = $query->fetch(PDO::FETCH_ASSOC);

    return $movie;
}

?>
