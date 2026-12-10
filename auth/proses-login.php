<?php
session_start();
require_once "../env/connection.php";

$username = mysqli_escape_string($koneksi, $_POST["username"] ?? "");
$password = mysqli_escape_string($koneksi, $_POST["password"] ?? "");

$check = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username = '$username'");

if (!$check) {
    die("Query login gagal: " . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, "UTF-8"));
}

if (mysqli_num_rows($check) === 1) {
    $result = mysqli_fetch_assoc($check);
    if (password_verify($password, $result["password"])) {
        $id = $result["id"];
        $username = $result["username"];
        $role = $result["role"];
        $status = $result["status"];
        // var_dump($status);
        // die;


        $_SESSION["id"] = $id;
        $_SESSION["username"] = $username;
        $_SESSION["role"] = $role;
        $_SESSION["login"] = "login";

        if ($status === "0") {
            $redirectUrl = json_encode(app_url('/auth/login.php?pesan=deactive'), JSON_UNESCAPED_SLASHES);
            echo "  <script>
            document.location.href=$redirectUrl;
            </script>";
            return false;
        } elseif ($status === "1") {
            $redirectUrl = json_encode(app_url('/?pages=dashboard'), JSON_UNESCAPED_SLASHES);
            echo "  <script>
            document.location.href=$redirectUrl;
            </script>";
            return false;
        }

        // header("location:../../../?pages=dashboard");
    } else {
        header("location:" . app_url("/auth/login.php?pesan=wrong"));
        exit;
    }
} else {
    header("location:" . app_url("/auth/login.php?pesan=unregitered"));
    exit;
}
