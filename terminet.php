<?php
include 'php/config.php';
kerko_kyqjen("php/login.php");

$njoftim = "";

if (isset($_POST['rezervo_termin'])) {
    $id = $_POST['termin_id'];
    $emri = $_POST['rezervuesi'];
    if ($emri != "") {
        mysqli_query($conn, "UPDATE terminet SET statusi='I rezervuar', rezervuesi='$emri' WHERE id='$id'");
        header("Location: lojtaret.php?termin_id=$id");
        exit();
    } else {
        $njoftim = "Shkruani emrin e rezervuesit!";
    }
}

if (isset($_GET['liro_id'])) {
    $id = $_GET['liro_id'];
    mysqli_query($conn, "UPDATE terminet SET statusi='I lire', rezervuesi='' WHERE id='$id'");
    $njoftim = "Termini #$id u lirua!";
}

if (isset($_GET['fshij_id']) && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $id = $_GET['fshij_id'];
    mysqli_query($conn, "DELETE FROM terminet WHERE id='$id'");
    $njoftim = "Termini #$id u fshi!";
}

$terminet_rez = mysqli_query($conn, "
    SELECT terminet.*, terrenet.emri_terrenit, terrenet.lloji_sportit, terrenet.kapaciteti, terrenet.cmimi_per_ore,
           (SELECT COUNT(*) FROM lojtaret WHERE lojtaret.termin_id = terminet.id) AS nr_lojtareve
    FROM terminet
    JOIN terrenet ON terminet.terreni_id = terrenet.id
    ORDER BY terminet.data ASC, terminet.ora ASC
");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orari i Termineve</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="koka">
    <div class="kontejneri koka-brenda">
        <a href="index.php" class="logo">Gjin Gazulli SPORTS</a>
        <nav class="menyja">
            <a href="index.php">Ballina</a>
            <a href="terrenet.php">Terrenet</a>
            <a href="terminet.php" class="aktiv">Terminet</a>
            <a href="shto_termin.php">Shto Termin</a>
            <a href="lojtaret.php">Lojtarët</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="php/admin/dashboard.php" class="btn-php">Paneli Admin</a>
            <?php endif; ?>
            <a href="php/logout.php" class="btn-kuq-nav">Dil (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </div>
</header>

<main class="kontejneri seksion">
    <h1>Orari i Termineve</h1>

    <div class="filtra-rreshti">
        <input type="text" id="kutiaKerkimit" placeholder="Kërko sipas terrenit, datës ose rezervuesit...">
        <select id="filtriSportit">
            <option value="Te gjitha">Të gjitha sportet</option>
            <option value="Futboll">Futboll</option>
            <option value="Basketboll">Basketboll</option>
            <option value="Tenis">Tenis</option>
            <option value="Volejboll">Volejboll</option>
        </select>
        <select id="filtriStatusit">
            <option value="Te gjitha">Të gjitha statuset</option>
            <option value="I lire">I lirë</option>
            <option value="I rezervuar">I rezervuar</option>
        </select>
    </div>

    <?php if ($njoftim != ""): ?>
        <div class="njoftim"><?= htmlspecialchars($njoftim) ?></div>
    <?php endif; ?>

    <div class="tabela-mbajtesi">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Terreni</th>
                    <th>Sporti</th>
                    <th>Data</th>
                    <th>Ora</th>
                    <th>Çmimi</th>
                    <th>Statusi</th>
                    <th>Rezervuesi</th>
                    <th>Lojtarë</th>
                    <th>Veprime</th>
                </tr>
            </thead>
            <tbody id="trupiTabeles">
                <?php while ($row = mysqli_fetch_assoc($terminet_rez)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['emri_terrenit']) ?></td>
                    <td><?= htmlspecialchars($row['lloji_sportit']) ?></td>
                    <td><?= $row['data'] ?></td>
                    <td><?= $row['ora'] ?></td>
                    <td><?= $row['cmimi_per_ore'] ?> €</td>
                    <td>
                        <?php if ($row['statusi'] == 'I lire'): ?>
                            <span class="status-lire">I lire</span>
                        <?php else: ?>
                            <span class="status-rezervuar">I rezervuar</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['rezervuesi'] != '' ? htmlspecialchars($row['rezervuesi']) : '-' ?></td>
                    <td><?= $row['nr_lojtareve'] ?> / <?= $row['kapaciteti'] ?></td>
                    <td>
                        <div class="veprime-kutia">
                            <?php if ($row['statusi'] == 'I lire'): ?>
                                <form method="POST" action="terminet.php" style="display:flex; gap:5px; align-items:center;">
                                    <input type="hidden" name="termin_id" value="<?= $row['id'] ?>">
                                    <input type="text" name="rezervuesi" placeholder="Emri..." required style="width:110px; padding:5px 8px; font-size:0.8rem;">
                                    <button type="submit" name="rezervo_termin" class="btn btn-gjelber btn-vogel">Rezervo</button>
                                </form>
                            <?php else: ?>
                                <a href="lojtaret.php?termin_id=<?= $row['id'] ?>" class="btn btn-gjelber btn-vogel">Lojtarët</a>
                                <a href="terminet.php?liro_id=<?= $row['id'] ?>" class="btn btn-portokalli btn-vogel">Liro</a>
                            <?php endif; ?>

                            <a href="shto_termin.php?ndrysho_id=<?= $row['id'] ?>" class="btn btn-blu btn-vogel">Ndrysho</a>

                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <a href="terminet.php?fshij_id=<?= $row['id'] ?>" class="btn btn-kuq btn-vogel" onclick="return confirm('A jeni të sigurt?')">Fshij</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <p id="mesazhiBosh" class="teksti-qender fshehur">Nuk u gjet asnjë termin.</p>
</main>

<footer class="fundi">
    <div class="kontejneri">
        <p>© 2026 Rezervimi i Terreneve Sportive — SHML „Gjin Gazulli”.</p>
    </div>
</footer>

<script src="js/app.js"></script>
</body>
</html>