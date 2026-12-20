<?php
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$msg = "";
if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $pyetje = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $rreshti = mysqli_fetch_assoc($pyetje);

    if ($rreshti && password_verify($password, $rreshti['password'])) {
        $_SESSION['user_id'] = $rreshti['id'];
        $_SESSION['username'] = $rreshti['username'];
        $_SESSION['role'] = $rreshti['role'];

        header("Location: ../index.php");
        exit();
    } else {
        $msg = "Username ose fjalëkalimi i gabuar!";
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyçu - TerrenetSportive KS</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-kutia">
        <div class="karta">
            <div class="auth-tabs">
                <a href="login.php" class="aktiv-tab">Kyçu</a>
                <a href="register.php">Regjistrohu</a>
            </div>

            <h2>Kyçu në Sistem</h2>
            <p class="nentekst">Duhet të keni llogari për të parë faqen kryesore.</p>

            <?php if ($msg != ""): ?>
                <div class="gabim"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <form method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required placeholder="Shkruani username-in">

                <label for="password">Fjalëkalimi:</label>
                <input type="password" id="password" name="password" required placeholder="Shkruani fjalëkalimin">

                <div class="butonat-formularit">
                    <button type="submit" class="btn btn-gjelber" style="width: 100%;">Kyçu</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>