<?php
include '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

if (isset($_GET['rezervo_id'])) {
    $termin_id = intval($_GET['rezervo_id']);
    mysqli_query($conn, "UPDATE terminet SET statusi = 'I rezervuar' WHERE id = '$termin_id'");
    mysqli_query($conn, "INSERT INTO rezervimet (termin_id, user_id) VALUES ('$termin_id', '$user_id')");
    $msg = "Termini u rezervua me sukses!";
}

if (isset($_GET['anulo_id'])) {
    $termin_id = intval($_GET['anulo_id']);
    mysqli_query($conn, "UPDATE terminet SET statusi = 'I lire' WHERE id = '$termin_id'");
    mysqli_query($conn, "DELETE FROM rezervimet WHERE termin_id = '$termin_id' AND user_id = '$user_id'");
    $msg = "Rezervimi u anulua me sukses!";
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Paneli i Përdoruesit</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <header class="koka">
        <div class="kontejneri koka-brenda">
            <span class="logo">⚽ Mirë se vini, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <nav class="menyja">
                <a href="../../index.php">Pamja Kryesore</a>
                <a href="../logout.php" class="btn-kuq">Dil</a>
            </nav>
        </div>
    </header>

    <main class="kontejneri seksion">
        <?php if ($msg != "") { echo "<p class='njoftim'>$msg</p>"; } ?>

        <h2>Terminet e Lira</h2>
        <div class="tabela-mbajtesi" style="margin-bottom: 30px;">
            <table>
                <tr>
                    <th>Terreni</th>
                    <th>Sporti</th>
                    <th>Çmimi</th>
                    <th>Data</th>
                    <th>Ora</th>
                    <th>Veprim</th>
                </tr>
                <?php
                $te_lira = mysqli_query($conn, "SELECT terminet.*, terrenet.emri_terrenit, terrenet.lloji_sportit, terrenet.cmimi_per_ore FROM terminet JOIN terrenet ON terminet.terreni_id = terrenet.id WHERE terminet.statusi = 'I lire'");
                while ($row = mysqli_fetch_assoc($te_lira)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['emri_terrenit']) ?></td>
                    <td><?= htmlspecialchars($row['lloji_sportit']) ?></td>
                    <td><?= $row['cmimi_per_ore'] ?> €</td>
                    <td><?= $row['data'] ?></td>
                    <td><?= $row['ora'] ?></td>
                    <td><a href="?rezervo_id=<?= $row['id'] ?>" class="btn btn-gjelber btn-vogel">Rezervo</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <h2>Rezervimet e Mia</h2>
        <div class="tabela-mbajtesi">
            <table>
                <tr>
                    <th>Terreni</th>
                    <th>Sporti</th>
                    <th>Data</th>
                    <th>Ora</th>
                    <th>Veprim</th>
                </tr>
                <?php
                $te_miat = mysqli_query($conn, "SELECT terminet.id, terminet.data, terminet.ora, terrenet.emri_terrenit, terrenet.lloji_sportit FROM rezervimet JOIN terminet ON rezervimet.termin_id = terminet.id JOIN terrenet ON terminet.terreni_id = terrenet.id WHERE rezervimet.user_id = '$user_id'");
                while ($m = mysqli_fetch_assoc($te_miat)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($m['emri_terrenit']) ?></td>
                    <td><?= htmlspecialchars($m['lloji_sportit']) ?></td>
                    <td><?= $m['data'] ?></td>
                    <td><?= $m['ora'] ?></td>
                    <td><a href="?anulo_id=<?= $m['id'] ?>" class="btn btn-kuq btn-vogel" onclick="return confirm('A doni ta anuloni?')">Anulo</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </main>
</body>
</html>