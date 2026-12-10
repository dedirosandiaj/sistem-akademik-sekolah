<?php
require_once __DIR__ . "/url.php";
// session_start();
if (($_SESSION["role"] ?? "") !== "siswa") {
    $redirectUrl = json_encode(app_url('/?pages=404'), JSON_UNESCAPED_SLASHES);
    echo "  <script>
    		    document.location.href=$redirectUrl;
    	    	</script>";
    exit;
}
