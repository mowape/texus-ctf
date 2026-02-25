<?php
$db_file = __DIR__ . '/db.json';
file_put_contents($db_file, json_encode(["balance" => 0, "promo_used" => false, "flag_purchased" => false]));
header("Location: index.php");
exit;
?>