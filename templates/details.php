
<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../libs/movies.php';

// Récupération de l'index dans l'URL
$index = isset($_GET["id"]) ? (int) $_GET["id"] : -1;

// Récupération du film
$movie = getMovieByIndex($index);
?>

<h1>Détails du film</h1>

<?php if ($movie !== null) { ?>

    <h2><?php echo htmlspecialchars($movie["title"]); ?></h2>

    <p>
        <strong>Résumé :</strong>
        <?php echo htmlspecialchars($movie["summary"]); ?>
    </p>

    <p>
        <strong>Date de sortie :</strong>
        <?php echo htmlspecialchars($movie["release_date"]); ?>
    </p>

<?php } else { ?>

    <p>Film introuvable.</p>

<?php } ?>

<a href="moviz_template/index.php">Retour à la liste</a>

<?php
require_once 'footer.php';
?>
