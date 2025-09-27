<?php
include "../config/connection.php";
global $conn;
$sql="SELECT p.*, prv.*, c.*, s.*, (c.cena - (c.cena * po.naziv /100 )) as cena_popust FROM proizvod p inner join cena c on p.id=c.proizvod_id inner join popust po on po.id = c.popust_id inner join slika s on p.id=s.proizvod_id inner join proizvodvelicina prv on prv.proizvod_id = p.id GROUP BY p.id";
$rezultat=$conn->query($sql)->fetchAll();
echo json_encode($rezultat);
?>
