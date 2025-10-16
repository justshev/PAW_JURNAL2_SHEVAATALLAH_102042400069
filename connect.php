<?php
// host
$host = "localhost";

// username
$username = "root";

// password
$pass = "";

// database name
$db = "tugasmodul2";

// port
$port = 3306;

// connect to db
$conn = mysqli_connect($host, $username, $pass, $db, $port);

// if cant connect
if (!$conn) {
  die("Koneksi Gagal: " . mysqli_connect_error());
}

// set charset to match table definition
mysqli_set_charset($conn, 'utf8mb4');
