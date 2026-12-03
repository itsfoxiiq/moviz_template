<?php
try
{
    $pdo = new PDO("mysql:dbname=ipssi_moviz_2016;host=localhost;charset=utf8mb4", "root", "");
}
catch (Exception $e)
{
        die('Erreur : ' . $e->getMessage());
}
?>
 