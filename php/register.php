<?php
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$msg = "";
$sukses = "";

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'user';

    if ($username == "" || $password == "") {
        $msg = "Shkruani username dhe fjalëkalim!";
    } else {
        $kontrollo = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($kontrollo) > 0) {
            $msg = "Ky username ekziston tashmë!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $shto = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$hash', '$role')");
            if ($shto) {
                $sukses = "Llogaria e përdoruesit u krijua me sukses! Tani mund të kyçeni.";
            } else {
                $msg = "Gabim gjatë regjistrimit!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regjistrohu - TerrenetSportive KS</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-kutia">
        <div class="karta">
            <div class="auth-tabs">
                <a href="login.php">Kyçu</a>
                <a href="register.php" class="aktiv-tab">Regjistrohu</a>
            </div>

            <h2>Regjistro Llogari Përdoruesi</h2>
            <p class="nentekst">Krijoni llogarinë tuaj të përdoruesit.</p>

            <?php if ($msg != ""): ?>
                <div class="gabim"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
            <?php if ($sukses != ""): ?>
                <div class="njoftim"><?= htmlspecialchars($sukses) ?></div>
            <?php endif; ?>

            <form method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required placeholder="Shkruani username-in">

                <label for="password">Fjalëkalimi:</label>
                <input type="password" id="password" name="password" required placeholder="Shkruani fjalëkalimin">

                <div class="butonat-formularit">
                    <button type="submit" class="btn btn-gjelber" style="width: 100%;">Regjistrohu</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>