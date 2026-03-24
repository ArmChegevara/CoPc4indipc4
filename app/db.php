<?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'books_db';
$user = getenv('DB_USER') ?: 'books_user';
$pass = getenv('DB_PASS') ?: 'books_pass';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
