<?php
include 'php/config.php';
kerko_kyqjen("php/login.php");

$njoftim = "";
$gabim = "";

if (isset($_POST['ruaj_terminin'])) {
    $id_ndryshimit = $_POST['id_ndryshimit'];
    $terreni_id = $_POST['terreni_id'];
    $data = $_POST['data'];
    $ora = $_POST['ora'];
    $statusi = ($_POST['statusi'] == 'I rezervuar') ? 'I rezervuar' : 'I lire';
    $rezervuesi = ($statusi == 'I rezervuar') ? $_POST['rezervuesi'] : '';

    $kontrollo = mysqli_query($conn, "SELECT id FROM terminet WHERE terreni_id = '$terreni_id' AND data = '$data' AND ora = '$ora' AND id != '$id_ndryshimit'");
    if (mysqli_num_rows($kontrollo) > 0) {
        $gabim = "Ky terren është i zënë në këtë datë dhe orë!";
    } else {
        if ($id_ndryshimit > 0) {
            mysqli_query($conn, "UPDATE terminet SET terreni_id='$terreni_id', data='$data', ora='$ora', statusi='$statusi', rezervuesi='$rezervuesi' WHERE id='$id_ndryshimit'");
            $njoftim = "Termini #$id_ndryshimit u përditësua!";
        } else {
            mysqli_query($conn, "INSERT INTO terminet (terreni_id, data, ora, statusi, rezervuesi) VALUES ('$terreni_id', '$data', '$ora', '$statusi', '$rezervuesi')");
            $njoftim = "Termini u shtua në databazë!";
        }
    }
}

$edit_termin = null;
if (isset($_GET['ndrysho_id'])) {
    $id_edit = $_GET['ndrysho_id'];
    $rez_edit = mysqli_query($conn, "SELECT * FROM terminet WHERE id='$id_edit'");
    $edit_termin = mysqli_fetch_assoc($rez_edit);
}

$terrenet_opsione = mysqli_query($conn, "SELECT * FROM terrenet");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto / Ndrysho Termin</title>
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
            <a href="shto_termin.php" class="aktiv">Shto Termin</a>
            <a href="lojtaret.php">Lojtarët</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="php/admin/dashboard.php" class="btn-php">Paneli Admin</a>
            <?php endif; ?>
            <a href="php/logout.php" class="btn-kuq-nav">Dil (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </div>
</header>

<main class="kontejneri seksion" style="max-width: 600px;">
    <div class="karta">
        <h1><?= $edit_termin ? "Ndrysho Terminin #" . $edit_termin['id'] : "Shto Termin të Ri" ?></h1>

        <?php if ($njoftim != ""): ?>
            <div class="njoftim"><?= htmlspecialchars($njoftim) ?></div>
        <?php endif; ?>
        <?php if ($gabim != ""): ?>
            <div class="gabim"><?= htmlspecialchars($gabim) ?></div>
        <?php endif; ?>

        <form id="formulariTerminit" method="POST" action="shto_termin.php">
            <input type="hidden" name="id_ndryshimit" value="<?= $edit_termin ? $edit_termin['id'] : 0 ?>">

            <label for="zgjedhTerrenin">Terreni Sportiv:</label>
            <select id="zgjedhTerrenin" name="terreni_id" required>
                <?php while ($op = mysqli_fetch_assoc($terrenet_opsione)):
                    $selected = ($edit_termin && $edit_termin['terreni_id'] == $op['id']) ? "selected" : "";
                ?>
                    <option value="<?= $op['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars($op['emri_terrenit']) ?> (<?= htmlspecialchars($op['lloji_sportit']) ?> - <?= $op['cmimi_per_ore'] ?>€)
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="fushaDates">Data e Terminit:</label>
            <input type="date" id="fushaDates" name="data" value="<?= $edit_termin ? $edit_termin['data'] : '' ?>">

            <label for="fushaOres">Ora e Fillimit:</label>
            <input type="time" id="fushaOres" name="ora" value="<?= $edit_termin ? $edit_termin['ora'] : '' ?>">

            <label for="zgjedhStatusin">Statusi:</label>
            <select id="zgjedhStatusin" name="statusi">
                <option value="I lire" <?= ($edit_termin && $edit_termin['statusi'] == 'I lire') ? 'selected' : '' ?>>I lirë</option>
                <option value="I rezervuar" <?= ($edit_termin && $edit_termin['statusi'] == 'I rezervuar') ? 'selected' : '' ?>>I rezervuar</option>
            </select>

            <label for="fushaRezervuesit">Emri i Rezervuesit (nëse rezervohet):</label>
            <input type="text" id="fushaRezervuesit" name="rezervuesi" value="<?= $edit_termin ? htmlspecialchars($edit_termin['rezervuesi']) : '' ?>">

            <span class="gabim-inline" id="gabimFormularit"></span>

            <div class="butonat-formularit">
                <button type="submit" name="ruaj_terminin" class="btn btn-gjelber">
                    <?= $edit_termin ? "Përditëso Terminin" : "Ruaj Terminin" ?>
                </button>
                <a href="terminet.php" class="btn btn-errët">Shiko Terminet</a>
            </div>
        </form>
    </div>
</main>

<footer class="fundi">
    <div class="kontejneri">
        <p>© 2026 Rezervimi i Terreneve Sportive — SHML „Gjin Gazulli”.</p>
    </div>
</footer>

<script src="js/app.js"></script>
</body>
</html>