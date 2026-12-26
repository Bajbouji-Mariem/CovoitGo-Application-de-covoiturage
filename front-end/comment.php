<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes avis reçus - CovoitGo</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <a class="logo" href="index.php">
        <span class="logo-mark">C</span>
        Covoit<span>Go</span>
    </a>

    <nav class="nav">
        <a href="index.php">Accueil</a>
        <a href="trips.php">Trajets</a>
        <a href="reservations.php">Mes réservations</a>
        <a class="active" href="avis.php">Mes avis</a>
    </nav>

    <div class="header-actions">
        <a class="btn btn-light red-btn" href="logout.php">
            Déconnexion
        </a>
    </div>

</header>


<main class="page-wrap">

    <div class="page-intro">

        <span class="eyebrow">VOTRE ESPACE</span>

        <h1>Mes avis reçus</h1>

        <p>Découvrez les commentaires des passagers sur vos trajets.</p>

    </div>


    <?php if (!empty($errorMessage)): ?>

        <p><?= htmlspecialchars($errorMessage) ?></p>

    <?php else: ?>

        <!-- Statistiques -->

        <section class="reviews-stats">

            <div class="content-card">
                <span>Note moyenne</span>

                <h2>
                    <?= $moyenne !== null
                        ? number_format((float)$moyenne, 1)
                        : "0.0" ?>
                    ⭐ / 5
                </h2>
            </div>

            <div class="content-card">
                <span>Total des avis</span>

                <h2><?= (int)$totalReviews ?></h2>
            </div>

        </section>


        <!-- Commentaires -->

        <section class="content-card reviews-container">

            <h2>Commentaires des passagers</h2>

            <?php if (empty($reviews)): ?>

                <p>Aucun avis pour le moment.</p>

            <?php else: ?>

                <?php foreach ($reviews as $review): ?>

                    <div class="review-card">

                        <div class="review-header">

                            <strong>
                                <?= htmlspecialchars($review["passenger_name"]) ?>
                            </strong>

                            <span class="review-rating">
                                <?= str_repeat("★", (int)$review["rating"]) ?>
                            </span>

                        </div>

                        <small class="review-trip">

                            <?= htmlspecialchars($review["depart_city"]) ?>

                            →

                            <?= htmlspecialchars($review["arrival_city"]) ?>

                        </small>

                        <p class="review-comment">
                            <?= htmlspecialchars($review["avis"]) ?>
                        </p>

                        <small class="review-date">
                            <?= htmlspecialchars($review["date"]) ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>


<footer class="footer">
    <small>© 2026 CovoitGo</small>
</footer>

</body>
</html>