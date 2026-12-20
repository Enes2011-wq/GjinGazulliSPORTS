<?php
include 'php/config.php';
kerko_kyqjen("php/login.php");

$terrenet_rez = mysqli_query($conn, "SELECT * FROM terrenet");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terrenet Sportive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="koka">
        <div class="kontejneri koka-brenda">
            <a href="index.php" class="logo">Gjin Gazulli SPORTS</a>
            <nav class="menyja">
                <a href="index.php" class="">Ballina</a>
                <a href="terrenet.php" class="aktiv">Terrenet</a>
                <a href="terminet.php" class="">Terminet</a>
                <a href="shto_termin.php" class="">Shto Termin</a>
                <a href="lojtaret.php" class="">Lojtarët</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a href="php/admin/dashboard.php" class="btn-php">Paneli Admin</a>
                <?php endif; ?>
                <a href="php/logout.php" class="btn-kuq-nav">Dil (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
            </nav>
        </div>
    </header>
    <main class="kontejneri seksion">
        <h1>Terrenet Sportive</h1>
        <p class="nentekst">Lista e terreneve në databazë.</p>

        <?php if (mysqli_num_rows($terrenet_rez) == 0): ?>
            <p class="teksti-qender">Nuk ka terrene të shtuara ende.</p>
        <?php else: ?>
            <div class="grid-terrenet">
                <?php while ($t = mysqli_fetch_assoc($terrenet_rez)): ?>
                <div class="terren-karta">
                    <span class="etikete"><?= htmlspecialchars($t['lloji_sportit']) ?></span>
                    <h3><?= htmlspecialchars($t['emri_terrenit']) ?></h3>
                    <p>Kapaciteti: <?= $t['kapaciteti'] ?> lojtarë | Çmimi: <?= $t['cmimi_per_ore'] ?> €/orë</p>
                </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="fundi">
        <div class="kontejneri">
            <p>© 2026 Rezervimi i Terreneve Sportive — SHML „Gjin Gazulli”.</p>
        </div>
    </footer>
</body>
</html>