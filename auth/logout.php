<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../env/url.php";
session_unset();
session_reset();
session_destroy();

$redirectUrl = json_encode(app_url('/auth/login.php'), JSON_UNESCAPED_SLASHES);
echo "<script>
						document.location.href=$redirectUrl;
					</script>";
