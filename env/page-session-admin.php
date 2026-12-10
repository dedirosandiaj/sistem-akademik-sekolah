<?php
require_once __DIR__ . "/url.php";
if (($_SESSION["role"] ?? "") !== "admin" && ($_SESSION["role"] ?? "") !== "kepsek") {
    $redirectUrl = json_encode(app_url('/?pages=404'), JSON_UNESCAPED_SLASHES);
    echo "  <script>
    		    document.location.href=$redirectUrl;
    	    	</script>";
    exit;
}
