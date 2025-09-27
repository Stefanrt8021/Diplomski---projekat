<?php
session_start();
include_once "../config/connection.php";
global $conn;

if (isset($_POST['unosAdresa'])) {

    $korisnik_id = $_SESSION['user']->id;
    $adresa = $_POST['adresa'];
    $postBroj = $_POST['postanskiBroj'];
    $telefon = $_POST['telefonBroj'];
    $grad = $_POST['grad'];

    $upit = "SELECT count(*) as brojadr FROM adresa WHERE korisnik_id = $korisnik_id";
    $priprema = $conn->prepare($upit);
    $priprema->execute();
    $adrese = $priprema->fetch(PDO::FETCH_ASSOC);

    if ($adrese["brojadr"] < 1) {
        if ($adresa != "" && $postBroj != "" && $telefon != "" && $grad != "") {
            $upitKorisnik = "SELECT username, prezime FROM korisnik WHERE id = :korisnik_id";
            $pripremaKorisnik = $conn->prepare($upitKorisnik);
            $pripremaKorisnik->bindParam(":korisnik_id", $korisnik_id);
            $pripremaKorisnik->execute();
            $korisnik = $pripremaKorisnik->fetch();

            $imePrezime = $korisnik->username . " " . $korisnik->prezime;


            if ($adrese['adresa'] == $adresa) {
                echo "Unosite istu adresu, pokusaj ponovo!";
                http_response_code(401);
            } else {

                $upitAdr = "INSERT INTO adresa (korisnik_id, ime_prezime, telefon, adresa, postanski_broj, primarna, grad)
            VALUES (:korisnik_id, :ime_prezime, :telefon, :adresa, :post_broj, 1,  :grad)";
                $priprema = $conn->prepare($upitAdr);
                $priprema->bindParam(":korisnik_id", $korisnik_id);
                $priprema->bindParam(":ime_prezime", $imePrezime);
                $priprema->bindParam(":telefon", $telefon);
                $priprema->bindParam(":adresa", $adresa);
                $priprema->bindParam(":post_broj", $postBroj);
                $priprema->bindParam(":grad", $grad);

                try {
                    $priprema->execute();
                    http_response_code(200);

                } catch (PDOException $e) {
                    echo $e->getMessage();
                }
            }



        } else {
            echo "Morate uneti sva polja!";
            http_response_code(400);

        }
    }else{
        if ($adresa != "" && $postBroj != "" && $telefon != "" && $grad != "") {
        $upitKorisnik = "SELECT username, prezime FROM korisnik WHERE id = :korisnik_id";
        $pripremaKorisnik = $conn->prepare($upitKorisnik);
        $pripremaKorisnik->bindParam(":korisnik_id", $korisnik_id);
        $pripremaKorisnik->execute();
        $korisnik = $pripremaKorisnik->fetch();

        $imePrezime = $korisnik->username . " " . $korisnik->prezime;


        if ($adrese['adresa'] == $adresa) {
            echo "Unosite istu adresu, pokusaj ponovo!";
            http_response_code(401);
        } else {

            $upitAdr = "INSERT INTO adresa (korisnik_id, ime_prezime, telefon, adresa, postanski_broj, primarna, grad)
            VALUES (:korisnik_id, :ime_prezime, :telefon, :adresa, :post_broj, 0,  :grad)";
            $priprema = $conn->prepare($upitAdr);
            $priprema->bindParam(":korisnik_id", $korisnik_id);
            $priprema->bindParam(":ime_prezime", $imePrezime);
            $priprema->bindParam(":telefon", $telefon);
            $priprema->bindParam(":adresa", $adresa);
            $priprema->bindParam(":post_broj", $postBroj);
            $priprema->bindParam(":grad", $grad);

            try {
                $priprema->execute();
                http_response_code(200);

            } catch (PDOException $e) {
                echo $e->getMessage();
            }
        }

    } else {
        echo "Morate uneti sva polja!";
        http_response_code(400);

    }
    }

}
;
if (isset($_POST['checkoutBezAdrese'])) {

    $korisnik_id = $_SESSION['user']->id;
    $korpa = $_POST['korpa'];

    $upit = "SELECT * FROM adresa WHERE korisnik_id = :korisnik_id";
    $priprema = $conn->prepare($upit);
    $priprema->bindParam(":korisnik_id", $korisnik_id);
    $priprema->execute();
    $adresa = $priprema->fetchAll(PDO::FETCH_ASSOC);
    $adresazaslanje = null;
    foreach($adresa as $adr){
        if($adr["primarna"]==1){
            $adresazaslanje = $adr;
        }
    }

    if ($adresazaslanje) {
        $upit = "INSERT INTO korpa VALUES (null, :korisnik_id)";
        $priprema = $conn->prepare($upit);
        $priprema->bindParam(":korisnik_id", $korisnik_id);
        try {
            $priprema->execute();
            $cart_id = $conn->lastInsertId();
            $upitPorudzbina = "INSERT INTO porudzbine (korpa_id, korisnik_id, datum_porudzbine, adresa_id)
            VALUES(:korpa_id, :korisnik_id, now(), :adresa_id)";
            $pripremaPorudzbina = $conn->prepare($upitPorudzbina);
            $pripremaPorudzbina->bindParam(":korpa_id", $cart_id);
            $pripremaPorudzbina->bindParam(":korisnik_id", $korisnik_id);
            // $upit = "SELECT id FROM adresa WHERE korisnik_id = $korisnik_id";
            // $priprema = $conn->prepare($upit);
            // $priprema->execute();
            // $idAdrese = $priprema->fetch();
            $pripremaPorudzbina->bindParam(":adresa_id", $adresazaslanje['id']);

            $pripremaPorudzbina->execute();


            $upit = "INSERT INTO proizvodkorpa VALUES (null, :kolicina, now(), :korpa_id, :proizvod_id, :cena_finalna)";//(null, :korpa_id, :proizvod_id, :kolicina, now())";
            $priprema = $conn->prepare($upit);
            foreach ($korpa as $proizvod) {
                $priprema->bindParam(":korpa_id", $cart_id);
                $priprema->bindParam(":proizvod_id", $proizvod['id']);
                $priprema->bindParam(":kolicina", $proizvod['quantity']);

                $upitPriprema = "select c.cena, po.naziv as popust 
                from cena c inner join
                                popust po on po.id = c.popust_id 
                where c.proizvod_id = :proizvod_id and c.obrada = 0 and now() between c.date_from and
                c.date_to";
                $priprema2 = $conn->prepare($upitPriprema);
                $priprema2->bindParam(":proizvod_id", $proizvod['id']);
                $priprema2->execute();

                $rez2 = $priprema2->fetch();

                $cena = $rez2->cena;
                $popust = $rez2->popust;

                $cenaPopust = $cena - ($cena * $popust / 100);

                $priprema->bindValue(":cena_finalna", $cenaPopust);

                $priprema->execute();
            }
            http_response_code(201);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        header("Content-Type: application/json");
        echo json_encode(["hasAddress" => true]);
    } else {
        header("Content-Type: application/json");
        echo json_encode(["hasAddress" => false]);

    }

}
;

if (isset($_POST['checkout'])) {

    //$korpa = $_POST['korpa'];
    $korpa = $_POST['korpa'];
    $korisnik_id = $_SESSION['user']->id;
    $adresa = $_POST['adresa'];
    $postBroj = $_POST['postBroj'];
    $telefon = $_POST['telefon'];
    $grad = $_POST['grad'];


    $upitKorisnik = "SELECT username, prezime FROM korisnik WHERE id = :korisnik_id";
    $pripremaKorisnik = $conn->prepare($upitKorisnik);
    $pripremaKorisnik->bindParam(":korisnik_id", $korisnik_id);
    $pripremaKorisnik->execute();
    $korisnik = $pripremaKorisnik->fetch();

    $imePrezime = $korisnik->username . " " . $korisnik->prezime;

    $upitAdr = "INSERT INTO adresa (korisnik_id, ime_prezime, telefon, adresa, postanski_broj, primarna, grad)
    VALUES (:korisnik_id, :ime_prezime, :telefon, :adresa, :post_broj, 1,  :grad)";
    $priprema = $conn->prepare($upitAdr);
    $priprema->bindParam(":korisnik_id", $korisnik_id);
    $priprema->bindParam(":ime_prezime", $imePrezime);
    $priprema->bindParam(":telefon", $telefon);
    $priprema->bindParam(":adresa", $adresa);
    $priprema->bindParam(":post_broj", $postBroj);
    $priprema->bindParam(":grad", $grad);

    try {
        $priprema->execute();
        http_response_code(200);

    } catch (PDOException $e) {
        echo $e->getMessage();
    }

    var_dump($korpa);
    $upit = "INSERT INTO korpa VALUES (null, :korisnik_id)";
    $priprema = $conn->prepare($upit);
    $priprema->bindParam(":korisnik_id", $korisnik_id);
    try {
        $priprema->execute();
        $cart_id = $conn->lastInsertId();
        $upitPorudzbina = "INSERT INTO porudzbine (korpa_id, korisnik_id, datum_porudzbine, adresa_id)
        VALUES(:korpa_id, :korisnik_id, now(), :adresa_id)";
        $pripremaPorudzbina = $conn->prepare($upitPorudzbina);
        $pripremaPorudzbina->bindParam(":korpa_id", $cart_id);
        $pripremaPorudzbina->bindParam(":korisnik_id", $korisnik_id);
        $upit = "SELECT id FROM adresa WHERE korisnik_id = $korisnik_id";
        $priprema = $conn->prepare($upit);
        $priprema->execute();
        $idAdrese = $priprema->fetch();
        $pripremaPorudzbina->bindParam(":adresa_id", $idAdrese->id);

        // $imePrezime = $ime." ".$prezime;
        // $pripremaPorudzbina->bindParam(":ime_i_prezime", $imePrezime);
        // $pripremaPorudzbina->bindParam(":telefon", $telefon);
        // $pripremaPorudzbina->bindParam(":adresa", $adresa);
        // $pripremaPorudzbina->bindParam(":grad", $grad);
        // $pripremaPorudzbina->bindParam(":postBroj", $postBroj);
        // $pripremaPorudzbina->bindParam(":napomena", $napomena);

        $pripremaPorudzbina->execute();


        $upit = "INSERT INTO proizvodkorpa VALUES (null, :kolicina, now(), :korpa_id, :proizvod_id, :cena_finalna)";//(null, :korpa_id, :proizvod_id, :kolicina, now())";
        $priprema = $conn->prepare($upit);
        foreach ($korpa as $proizvod) {
            $priprema->bindParam(":korpa_id", $cart_id);
            $priprema->bindParam(":proizvod_id", $proizvod['id']);
            $priprema->bindParam(":kolicina", $proizvod['quantity']);

            $upitPriprema = "select c.cena, po.naziv as popust from cena c inner join
             popust po on c.popust_id = po.id 
             where c.proizvod_id = :proizvod_id";
            $priprema2 = $conn->prepare($upitPriprema);
            $priprema2->bindParam(":proizvod_id", $proizvod['id']);
            $priprema2->execute();

            $rez2 = $priprema2->fetch();

            $cena = $rez2->cena;
            $popust = $rez2->popust;

            $cenaPopust = $cena - ($cena * $popust / 100);

            $priprema->bindValue(":cena_finalna", $cenaPopust);

            $priprema->execute();
        }
        http_response_code(201);
    } catch (PDOException $e) {
        echo $e->getMessage();
    }

}
