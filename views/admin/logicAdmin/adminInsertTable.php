<?php
include "../../../config/connection.php";
include "functions.php";
global $conn;


if (isset($_POST['insertBtnInsert'])) {
    $table = $_POST['tableI'];
    $data = $_POST['dataI'];

    $json = json_decode($data, true);
    if ($table == "cena" && isset($json['proizvod_id'])) {
        $proizvod_id = $json['proizvod_id'];

        $staraCena = $conn->prepare("SELECT id, date_to FROM cena WHERE proizvod_id = :pid AND obrada = 0");
        $staraCena->execute([':pid' => $proizvod_id]);
        //$stara_id = $staraCena->fetchColumn();
        $stara_id = $staraCena->fetch(PDO::FETCH_ASSOC);

        if ($stara_id) {
            if(strtotime($stara_id['date_to']) > time()){
                echo "Greška: Već postoji aktivna cena za ovaj proizvod koja važi do ". $stara_id['date_to'];
                exit;
            }else{
                $update = $conn->prepare("UPDATE cena SET obrada = 1 WHERE id = :id");
                $update->execute([':id' => $stara_id['id']]);  
            }
            
        }
    }

    $columns = [];
    $values = [];
    
    foreach ($json as $key => $value) {
        $columns[] = $key; // ime kolone
        if ($value != "") {
            $values[] = "'" . $value . "'";
        } else {
            if(!$table == "cena"){
                $values[] = "null";
            }
        }
    }

    $sql = "INSERT INTO $table (" . implode(",", $columns) . ") VALUES (" . implode(",", $values) . ")";
    // $sql = "INSERT INTO $table VALUES (";
    // $sql .= "null,";
    // foreach ($json as $key => $value) {
    //     if ($value != "") {
    //         $sql .= "'" . $value . "',";
    //     } else {
    //         $sql .= "null,";
    //     }
    // }

    // $sql = rtrim($sql, ",");
    // $sql .= ")";
    try {
        $conn->exec($sql);
        echo "Uspesno ste dodali novi red u tabelu $table";
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}

?>