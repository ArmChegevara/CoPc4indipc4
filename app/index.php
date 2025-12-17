<?php
$pdo = new PDO(
    "mysql:host=db;dbname=pc4db;charset=utf8",
    "pc4user",
    "pc4pass"
);

$stmt = $pdo->query("SELECT * FROM users");

foreach ($stmt as $row) {
    echo $row['id'] . " - " . $row['name'] . "<br>";
}
