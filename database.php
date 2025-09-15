<?php
$host = "127.0.0.1";      
$port = "5432";
$dbname = "smart_home";
$user = "postgres";
$password = "Cruturov069054018";

$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
$dbconn = pg_connect($conn_string);

if (!$dbconn) {
    die("Eroare: " . pg_last_error());
}
?>
