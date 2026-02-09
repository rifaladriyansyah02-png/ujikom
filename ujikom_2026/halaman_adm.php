<?php
session_start();
if(!isset($_SESSION['user']))
{
	header("location: login.php");
	exit();
}
?>

<html>
<head>
	<title>Halaman Admin</title>
	<link rel="stylesheet" href="index.css">
</head>
<body>

	<div align="center">
		<h1>Halaman Admin<h1>
	</div>

	<button>
		<a href="index.php">Kembali</a>
	</button>
	<button><a href="tampil_data.php">Data Pengaduan</a></button>
	<button><a href="tampil_saran.php">Data Saran</a></button>
	<button><a href="logout.php">Logout</a></button>

</body>

</html>