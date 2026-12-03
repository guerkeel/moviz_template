<?php
    require_once 'libs/pdo.php';
    require_once 'libs/movie.php';
    require_once 'templates/header.php';    
?>

<div class="container">
    <?php if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = $_GET['id'];
        $movie = getMovieById($pdo,$id);
    ?>
        <h1><?= htmlspecialchars($movie['title']) ?></h1>
        <p><strong>Résumé :</strong> <?= htmlspecialchars($movie['summary']) ?></p>
        <p><strong>Date de sortie :</strong> <?= htmlspecialchars($movie['release_date']) ?></p>
    <?php } else { ?>
        <p><strong>Film Introuvable</strong>.</p>
    <?php } ?>
</div>


<?php require_once 'templates/footer.php'; ?>