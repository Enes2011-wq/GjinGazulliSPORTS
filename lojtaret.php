<?php
include 'php/config.php';
kerko_kyqjen("php/login.php");

$terminet_rez = mysqli_query($conn, "
    SELECT terminet.id, terminet.data, terminet.ora, terminet.statusi, terminet.rezervuesi,
           terrenet.emri_terrenit, terrenet.kapaciteti
    FROM terminet
    JOIN terrenet ON terminet.terreni_id = terrenet.id
    ORDER BY terminet.data ASC, terminet.ora ASC
");

$termin_id = isset($_GET['termin_id']) ? $_GET['termin_id'] : 0;
if ($termin_id == 0 && mysqli_num_rows($terminet_rez) > 0) {
    $first = mysqli_fetch_assoc($terminet_rez);
    $termin_id = $first['id'];
    mysqli_data_seek($terminet_rez, 0);
}

$termin_aktiv = null;
if ($termin_id > 0) {
    $q = mysqli_query($conn, "
        SELECT terminet.*, terrenet.emri_terrenit, terrenet.lloji_sportit, terrenet.kapaciteti
        FROM terminet
        JOIN terrenet ON terminet.terreni_id = terrenet.id
        WHERE terminet.id = '$termin_id'
    ");
    $termin_aktiv = mysqli_fetch_assoc($q);
}

$msg = "";
$gabim = "";

if ($termin_aktiv) {
    $kapaciteti_total = $termin_aktiv['kapaciteti'];
    $limit_ekipi = $kapaciteti_total / 2;

    if (isset($_POST['shto_lojtar'])) {
        $emri = $_POST['emri_lojtarit'];
        $ekipi = ($_POST['ekipi'] == 'Ekipi B') ? 'Ekipi B' : 'Ekipi A';

        $nr_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lojtaret WHERE termin_id = '$termin_id'"))['c'];
        $nr_ekipi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lojtaret WHERE termin_id = '$termin_id' AND ekipi = '$ekipi'"))['c'];

        if ($emri == "") {
            $gabim = "Shkruani emrin e lojtarit!";
        } elseif ($nr_total >= $kapaciteti_total) {
            $gabim = "Është arritur limiti maksimal i lojtarëve ($kapaciteti_total) për këtë termin!";
        } elseif ($nr_ekipi >= $limit_ekipi) {
            $gabim = "$ekipi ka arritur limitin maksimal prej $limit_ekipi lojtarësh!";
        } else {
            mysqli_query($conn, "INSERT INTO lojtaret (termin_id, ekipi, emri_lojtarit) VALUES ('$termin_id', '$ekipi', '$emri')");
            $msg = "Lojtari u shtua te $ekipi për këtë termin!";
        }
    }

    if (isset($_GET['fshij_lojtar'])) {
        $lid = $_GET['fshij_lojtar'];
        mysqli_query($conn, "DELETE FROM lojtaret WHERE id = '$lid' AND termin_id = '$termin_id'");
        header("Location: lojtaret.php?termin_id=$termin_id");
        exit();
    }

    $lojtaret_a = mysqli_query($conn, "SELECT * FROM lojtaret WHERE termin_id = '$termin_id' AND ekipi = 'Ekipi A' ORDER BY id ASC");
    $lojtaret_b = mysqli_query($conn, "SELECT * FROM lojtaret WHERE termin_id = '$termin_id' AND ekipi = 'Ekipi B' ORDER BY id ASC");
    $count_a = mysqli_num_rows($lojtaret_a);
    $count_b = mysqli_num_rows($lojtaret_b);
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lojtarët sipas Terminit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="koka">
    <div class="kontejneri koka-brenda">
        <a href="index.php" class="logo">Gjin Gazulli SPORTS</a>
        <nav class="menyja">
            <a href="index.php">Ballina</a>
            <a href="terrenet.php">Terrenet</a>
            <a href="terminet.php">Terminet</a>
            <a href="shto_termin.php">Shto Termin</a>
            <a href="lojtaret.php" class="aktiv">Lojtarët</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="php/admin/dashboard.php" class="btn-php">Paneli Admin</a>
            <?php endif; ?>
            <a href="php/logout.php" class="btn-kuq-nav">Dil (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </div>
</header>

<main class="kontejneri seksion">
    <h1>Lojtarët sipas Terminit</h1>

    <form method="GET" action="lojtaret.php" class="karta" style="margin-bottom: 20px;">
        <label for="termin_id">Zgjidh Terminin:</label>
        <div class="rresht-inline">
            <select id="termin_id" name="termin_id" onchange="this.form.submit()">
                <?php while ($t = mysqli_fetch_assoc($terminet_rez)): ?>
                    <option value="<?= $t['id'] ?>" <?= ($t['id'] == $termin_id) ? 'selected' : '' ?>>
                        #<?= $t['id'] ?> — <?= htmlspecialchars($t['emri_terrenit']) ?> | <?= $t['data'] ?> <?= $t['ora'] ?> (<?= $t['statusi'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <?php if (!$termin_aktiv): ?>
        <div class="karta"><p class="nentekst">Nuk ka termine të regjistruara në databazë.</p></div>
    <?php else: ?>
        <div class="karta" style="margin-bottom: 20px;">
            <h3>Termini #<?= $termin_aktiv['id'] ?>: <?= htmlspecialchars($termin_aktiv['emri_terrenit']) ?></h3>
            <p class="nentekst">
                Data: <strong><?= $termin_aktiv['data'] ?></strong> |
                Ora: <strong><?= $termin_aktiv['ora'] ?></strong> |
                Kapaciteti total: <strong><?= $kapaciteti_total ?></strong> (max <?= $limit_ekipi ?> për ekip) |
                Rezervuesi: <strong><?= $termin_aktiv['rezervuesi'] != '' ? htmlspecialchars($termin_aktiv['rezervuesi']) : '-' ?></strong>
            </p>

            <?php if ($msg != ""): ?><div class="njoftim"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
            <?php if ($gabim != ""): ?><div class="gabim"><?= htmlspecialchars($gabim) ?></div><?php endif; ?>

            <form method="POST" class="rresht-inline" style="flex-wrap: wrap;">
                <select name="ekipi" style="max-width: 160px;">
                    <option value="Ekipi A">Ekipi A (<?= $count_a ?>/<?= $limit_ekipi ?>)</option>
                    <option value="Ekipi B">Ekipi B (<?= $count_b ?>/<?= $limit_ekipi ?>)</option>
                </select>
                <input type="text" name="emri_lojtarit" placeholder="Emri dhe mbiemri i lojtarit..." required style="flex:1; min-width:200px;">
                <button type="submit" name="shto_lojtar" class="btn btn-gjelber">Shto Lojtar</button>
            </form>
        </div>

        <div class="grid-terrenet">
            <div class="karta">
                <h3>Ekipi A (<?= $count_a ?> / <?= $limit_ekipi ?>)</h3>
                <ul class="lista-lojtareve">
                    <?php $i = 1; while ($la = mysqli_fetch_assoc($lojtaret_a)): ?>
                        <li>
                            <span><?= $i++ ?>. <?= htmlspecialchars($la['emri_lojtarit']) ?></span>
                            <a href="lojtaret.php?termin_id=<?= $termin_id ?>&fshij_lojtar=<?= $la['id'] ?>" class="btn btn-kuq btn-vogel">Hiq</a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <div class="karta">
                <h3>Ekipi B (<?= $count_b ?> / <?= $limit_ekipi ?>)</h3>
                <ul class="lista-lojtareve">
                    <?php $i = 1; while ($lb = mysqli_fetch_assoc($lojtaret_b)): ?>
                        <li>
                            <span><?= $i++ ?>. <?= htmlspecialchars($lb['emri_lojtarit']) ?></span>
                            <a href="lojtaret.php?termin_id=<?= $termin_id ?>&fshij_lojtar=<?= $lb['id'] ?>" class="btn btn-kuq btn-vogel">Hiq</a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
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