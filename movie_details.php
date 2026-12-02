<?php
    require_once 'libs/movie.php';
    require_once 'templates/header.php';
    require_once 'movie_details.php';

    $id = $_GET['id'];
    $movie = getMovieByIndex($id);
?>

<?php if ($movie) : ?>
    <h1><?= htmlspecialchars($movie['title']) ?></h1>
    <p><strong>Résumé :</strong> <?= htmlspecialchars($movie['summary']) ?></p>
    <p><strong>Date de sortie :</strong> <?= htmlspecialchars($movie['release_date']) ?></p>
<?php endif; ?>

<a href="index.php">Retour à la liste</a>

<?php require_once 'templates/footer.php'; ?>