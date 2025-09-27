<?php
include "../../../config/connection.php";
global $conn;

if (isset($_POST['filter']) && isset($_POST['table'])) {
    $filter = $_POST['filter'];
    $table = $_POST['table'];

    $where = "";
    if ($table == "cena") {
        switch ($filter) {
            case "aktivne":
                $where = "WHERE date_from <= NOW() AND date_to >= NOW()";
                break;
            case "uskoro":
                $where = "WHERE date_from <= NOW() AND date_to >= NOW() 
                          AND DATEDIFF(date_to, NOW()) <= 3";
                break;
            case "istekle":
                $where = "WHERE date_to < NOW() AND obrada = 0";
                break;
            case "arhiva":
                $where = "WHERE obrada = 1";
                break;
            case "sve":
            default:
                $where = "";
                break;
        }
    }

    $sql = "SELECT c.id, c.cena, c.date_from, c.date_to, c.obrada,
                                        CONCAT(p.id, ' - ', p.naziv) AS proizvod_id,
                                        c.popust_id
                                        FROM cena c
                                        JOIN proizvod p ON c.proizvod_id = p.id
                                        $where
                                        ORDER BY c.id ASC";
    $result = $conn->query($sql)->fetchAll();

    foreach ($result as $row) {
        echo "<tr>";
        foreach (get_object_vars($row) as $col => $val) {
            echo "<td>{$val}</td>";
        }

        if ($table == "cena") {
            $now = new DateTime();
            $from = new DateTime($row->date_from);
            $to = new DateTime($row->date_to);

            if ($now > $to) {
                $status = "Istekla";
            } elseif ($now >= $from && $now <= $to) {
                $diff = $now->diff($to)->days;
                $status = ($diff <= 3) ? "Ističe uskoro" : "Aktivna";
            } else {
                $status = "Još nije počela";
            }

            echo "<td>{$status}</td>";
        }
        echo "</tr>";
    }
}
?>