<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rezervimi_terreneve";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Lidhja me databazën dështoi: " . mysqli_connect_error());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_user = "Enes Pacolli";
$admin_check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$admin_user'");
if ($admin_check && mysqli_num_rows($admin_check) == 0) {
    $admin_hash = password_hash("@enespacolli01", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$admin_user', '$admin_hash', 'admin')");
}

$col_termin = mysqli_query($conn, "SHOW COLUMNS FROM lojtaret LIKE 'termin_id'");
if ($col_termin && mysqli_num_rows($col_termin) == 0) {
    mysqli_query($conn, "ALTER TABLE lojtaret ADD COLUMN termin_id INT NOT NULL DEFAULT 0");
}
$col_ekipi = mysqli_query($conn, "SHOW COLUMNS FROM lojtaret LIKE 'ekipi'");
if ($col_ekipi && mysqli_num_rows($col_ekipi) == 0) {
    mysqli_query($conn, "ALTER TABLE lojtaret ADD COLUMN ekipi VARCHAR(20) NOT NULL DEFAULT 'Ekipi A'");
}

function kerko_kyqjen($login_path = "php/login.php") {
    if (!isset($_SESSION['user_id'])) {
        header("Location: $login_path");
        exit();
    }
}
?>