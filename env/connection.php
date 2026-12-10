<?php
require_once __DIR__ . "/url.php";
$koneksi = mysqli_connect("127.0.0.1", "root", "root", "skid5928_sistem-akademik-sekolah", 3307);
if (!$koneksi) {
	die("Gagal Koneksi: " . mysqli_connect_error());
}
function query($query)
{
	global $koneksi;
	$result = mysqli_query($koneksi, $query);
	$rows = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$rows[] = $row;
	}
	return $rows;
}
