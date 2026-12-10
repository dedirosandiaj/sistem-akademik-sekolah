<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/url.php";
if (($_SESSION["login"] ?? "") !== "login") {
    header("location:" . app_url("/auth/login.php"));
    exit;
}
$id_user = $_SESSION["id"];
$GetUser = query("SELECT * FROM tb_user WHERE id = '$id_user'")[0];
