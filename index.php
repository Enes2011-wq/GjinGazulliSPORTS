<?php
include 'php/config.php';
kerko_kyqjen("php/login.php");

$terminet_rez = mysqli_query($conn, "SELECT terminet.*, terrenet.cmimi_per_ore FROM terminet JOIN terrenet ON terminet.terreni_id = terrenet.id");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ballina - Rezervimi i Terreneve Sportive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="koka">
        <div class="kontejneri koka-brenda">
            <a href="index.php" class="logo">Gjin Gazulli SPORTS</a>
            <nav class="menyja">
                <a href="index.php" class="aktiv">Ballina</a>
                <a href="terrenet.php" class="">Terrenet</a>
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
        <span class="etikete">Mirë se vini, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <h1 style="margin-top: 10px;">Rezervimi i Terreneve Sportive</h1>
        <p class="nentekst">Zgjidhni njërën nga faqet në menynë lart.</p>

        <div class="stat-kutite">
            <div class="stat-kuti">
                <span>Gjithsej Termine</span>
                <strong id="statGjithsej">0</strong>
            </div>
            <div class="stat-kuti">
                <span>Termine të Lira</span>
                <strong id="statTeLira" class="ngjyre-gjelber">0</strong>
            </div>
            <div class="stat-kuti">
                <span>Të Rezervuara</span>
                <strong id="statTeRezervuara" class="ngjyre-blu">0</strong>
            </div>
            <div class="stat-kuti">
                <span>Totali / Mesatarja</span>
                <strong id="statTotali">0 €</strong>
                <small id="statMesatarja">Mesatarja: 0 €</small>
            </div>
        </div>

        <table style="display:none;">
            <tbody id="trupiTabeles">
                <?php while ($r = mysqli_fetch_assoc($terminet_rez)): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?= $r['cmimi_per_ore'] ?></td>
                    <td><?= htmlspecialchars($r['statusi']) ?></td>
                    <td></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <footer class="fundi">
        <div class="kontejneri">
            <p>© 2026 Rezervimi i Terreneve Sportive — SHML „Gjin Gazulli”.</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>