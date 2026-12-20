<?php
include '../config.php';
kerko_kyqjen("../login.php");

if ($_SESSION['role'] != 'admin') {
    header("Location: ../../index.php");
    exit();
}

$msg = "";
if (isset($_POST['shto_terren'])) {
    $emri = $_POST['emri_terrenit'];
    $sporti = $_POST['lloji_sportit'];
    $kapaciteti = $_POST['kapaciteti'];
    $cmimi = $_POST['cmimi_per_ore'];
    if ($emri != "" && $kapaciteti >= 2 && $kapaciteti <= 24 && $cmimi > 0) {
        mysqli_query($conn, "INSERT INTO terrenet (emri_terrenit, lloji_sportit, kapaciteti, cmimi_per_ore) VALUES ('$emri', '$sporti', '$kapaciteti', '$cmimi')");
        $msg = "Terreni u shtua me sukses!";
    }
}

if (isset($_GET['fshij_terren'])) {
    $id = $_GET['fshij_terren'];
    mysqli_query($conn, "DELETE FROM terrenet WHERE id = '$id'");
    header("Location: dashboard.php");
    exit();
}

$terrenet_lista = mysqli_query($conn, "SELECT * FROM terrenet");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paneli i Adminit</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <header class="koka">
        <div class="kontejneri koka-brenda">
            <span class="logo">🛡️ Admin: <?= htmlspecialchars($_SESSION['username']) ?></span>
            <nav class="menyja">
                <a href="../../index.php">Ballina</a>
                <a href="../../terrenet.php">Terrenet</a>
                <a href="../../terminet.php">Terminet</a>
                <a href="../../shto_termin.php">Shto Termin</a>
                <a href="../../lojtaret.php">Lojtarët</a>
                <a href="../logout.php" class="btn-kuq-nav">Dil</a>
            </nav>
        </div>
    </header>

    <main class="kontejneri seksion">
        <h1>Paneli i Administratorit</h1>
        <?php if ($msg != ""): ?>
            <div class="njoftim"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="karta" style="max-width: 550px; margin-bottom: 25px;">
            <h3>+ Shto Terren Sportiv</h3>
            <form method="POST">
                <label>Emri i Terrenit:</label>
                <input type="text" name="emri_terrenit" required>

                <label>Sporti:</label>
                <select name="lloji_sportit">
                    <option value="Futboll">Futboll</option>
                    <option value="Basketboll">Basketboll</option>
                    <option value="Tenis">Tenis</option>
                    <option value="Volejboll">Volejboll</option>
                </select>

                <label>Kapaciteti (2 - 24):</label>
                <input type="number" name="kapaciteti" min="2" max="24" required value="10">

                <label>Çmimi për Orë (€):</label>
                <input type="number" step="0.01" min="0.01" name="cmimi_per_ore" required value="30">

                <div class="butonat-formularit">
                    <button type="submit" name="shto_terren" class="btn btn-gjelber">Ruaj Terrenin</button>
                </div>
            </form>
        </div>

        <h2>Terrenet në Databazë</h2>
        <div class="tabela-mbajtesi">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Emri</th>
                        <th>Sporti</th>
                        <th>Kapaciteti</th>
                        <th>Çmimi</th>
                        <th>Veprim</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($t = mysqli_fetch_assoc($terrenet_lista)): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['emri_terrenit']) ?></td>
                        <td><?= htmlspecialchars($t['lloji_sportit']) ?></td>
                        <td><?= $t['kapaciteti'] ?></td>
                        <td><?= $t['cmimi_per_ore'] ?> €</td>
                        <td><a href="?fshij_terren=<?= $t['id'] ?>" class="btn btn-kuq btn-vogel" onclick="return confirm('A jeni të sigurt?')">Fshij</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>