<?php
session_start();

// ----- LOGOUT -----
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: counter.php");
    exit();
}

// ----- PROSES LOGIN -----
$pesan = "";
if (isset($_POST['username'])) {
    if ($_POST['username'] === "admin" && $_POST['password'] === "123") {
        $_SESSION['login'] = true;
        $_SESSION['user']  = "admin";

        // hitung jumlah login pakai cookie
        if (isset($_COOKIE['login_count'])) {
            $n = (int)$_COOKIE['login_count'] + 1;
        } else {
            $n = 1;
        }
        setcookie('login_count', $n, time() + 30 * 24 * 3600, '/');
        $_SESSION['jumlah'] = $n;

        header("Location: counter.php");
        exit();
    } else {
        $pesan = "Login gagal";
    }
}
?>

<?php if (isset($_SESSION['login'])) { ?>

    <h2>Selamat datang, <?php echo $_SESSION['user']; ?></h2>
    <p>Anda sudah login sebanyak <?php echo $_SESSION['jumlah']; ?> kali.</p>
    <a href="counter.php?logout=1">Logout</a>

<?php } else { ?>

    <h2>Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
    <p style="color:red"><?php echo $pesan; ?></p>
    <p>Username: admin, Password: 123</p>

<?php } ?>