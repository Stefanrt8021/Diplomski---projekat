<?php
global $conn;
$id = $_SESSION['user']->id;
$sql = "SELECT * FROM korisnik WHERE id = $id";
$rezultat = $conn->query($sql)->fetch();
?>
<div class="profile">
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <img class="rounded-circle mt-5" width="150px" src="assets/<?= $rezultat->naziv_src ?>">
                    <span class="text-black-50"><?= $rezultat->email ?></span>
                    <span> </span>
                    <input type="file" name="file" id="ChangePhoto" />

                </div>
            </div>
            <div class="col-md-5 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-center">Informacije profila</h4>
                    </div>
                    <?php
                    $upit = "SELECT a.*, (SELECT count(*) from adresa where korisnik_id = :korisnik_id_count) as broj_adresa
                    FROM adresa a
                    WHERE a.korisnik_id = :korisnik_id";
                    $priprema = $conn->prepare($upit);
                    $priprema->bindParam("korisnik_id_count", $id);
                    $priprema->bindParam("korisnik_id", $id);
                    $priprema->execute();
                    $adresa = $priprema->fetchAll(PDO::FETCH_ASSOC);
                    if (count($adresa) >= 2) {

                        $disabled = true;

                    } else {
                        $disabled = false;
                    }
                    foreach ($adresa as $adr) {
                        if ($adr['primarna'] == 1) {
                            $primarnaAdresa = $adr;
                        }
                    }
                    ?>

                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Ime</label><span
                                class="form-control"><?= $rezultat->username . " " . $rezultat->prezime ?></span></div>
                        <div class="col-md-12"><label class="labels">Email</label><span
                                class="form-control"><?= $rezultat->email ?></span></div>
                        <div class="col-md-12"><label class="labels">Adresa</label><input class="form-control"
                                value="<?= htmlspecialchars($primarnaAdresa['adresa'] ?? '') ?>" id="adresaUnos"></div>
                        <div class="col-md-12"><label class="labels">Grad</label><input class="form-control"
                                value="<?= htmlspecialchars($primarnaAdresa['grad'] ?? '') ?>" id="gradUnos"></div>
                        <div class="col-md-12"><label class="labels">Telefon</label><input class="form-control"
                                value="<?= htmlspecialchars($primarnaAdresa['telefon'] ?? '') ?>" id="telefonUnos">
                        </div>
                        <div class="col-md-12"><label class="labels">Poštanski broj</label><input class="form-control"
                                value="<?= htmlspecialchars($primarnaAdresa['postanski_broj'] ?? '') ?>"
                                id="postalUnos"></div>
                        <button id="btnAdr"
                            style="display: inline-block; margin: 3%; padding:5px; background-color: rgb(99, 39, 120); color: white;  border-radius: 5px"
                            <?= ($disabled == true) ? 'disabled' : '' ?>>Sačuvaj adresu </button>
                        <?php foreach ($adresa as $adr): ?>
                            <label for="" style="display: <?= (count($adresa)<=1)?'none':''?>;">
                            <input type="radio" name="primarna_adresa" value="<?= $adr['id'] ?>" <?= ($adr['primarna'] == 1) ? 'checked' : '' ?> onchange="promeniPrimarnu(this.value)">
                            <?= htmlspecialchars($adr['adresa']) ?>
                            </label>
                        <?php endforeach; ?>
                        <?php if (count($adresa) >= 2): ?>
                            <p style="color: red;">Dostigli ste maksimalan broj adresa (2). Nije moguće dodati još.</p>
                        <?php elseif(count($adresa)== 1): ?>
                            <p>Možete uneti jos jednu adresu (maksimalno 2).</p>
                        <?php else:?>
                            <p>Možete uneti maksimalno 2 adrese.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
            <div class="col-md-4" id="changePass">
                <div class="p-3 py-5">
                    <h4 class="mb-3">Promeni lozinku</h4>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="labels">Trenutna lozinka</label>
                            <input type="text" id="oldPassword" class="form-control"
                                placeholder="Unesi trenutnu lozinku" value="">
                        </div>
                        <div class="col-md-12">
                            <label class="labels">Nova lozinka</label>
                            <input type="text" id="newPassword" class="form-control" placeholder="Unesi novu lozinku"
                                value="">
                        </div>
                        <div class="col-md-12">
                            <label class="labels">Potvrdi lozinku</label>
                            <input type="text" id="confirmPassword" class="form-control"
                                placeholder="Potvrdi novu lozinku" value="">
                        </div>
                        <div class="mt-5 text-center">
                            <button class="btn btn-primary profile-button" name="changePasswordBtn"
                                id="changePasswordBtn" type="button">Sačuvaj lozinku</button>
                        </div>
                        <div id="modal" class="modal">
                            <div class="modal-content">
                                <p id="modal-text"></p>
                            </div>

                        </div>
                    </div>


                </div>


            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h1>Tvoje porudžbine
                </h1>
                <?php
                $sql = "SELECT id FROM korpa WHERE korisnik_id = $id";
                $rezultat = $conn->query($sql)->fetchAll();
                if ($rezultat == null)
                    echo "<h3 style='align:center'>\n\n\nNemate poručenih proizvoda!</h3>";
                foreach ($rezultat as $red):
                    $korpa_id = $red->id;
                    $sql = "SELECT *, naziv FROM proizvodkorpa
                    inner join proizvod p on proizvod_id = p.id WHERE korpa_id = $korpa_id";
                    $rezultat2 = $conn->query($sql)->fetchAll();



                    ?>
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Proizvod</th>
                                <th>Datum</th>
                                <th>Kolicina</th>
                                <th>Cena/komad</th>‚
                                <th>Status posiljke</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $total = 0;
                            foreach ($rezultat2 as $red2):

                                $proizvod_id = $red2->proizvod_id;
                                // $sql2 = "select pk.id, c.cena, po.naziv as popust from proizvodkorpa pk
                                // inner join proizvod p on pk.proizvod_id = p.id
                                // inner join cena c on p.id = c.proizvod_id
                                // inner join popust po on p.popust_id = po.id
                                // where p.id = $proizvod_id";
                        
                                $sql = "SELECT cena_finalna, pz.status FROM proizvodkorpa pk
                             INNER JOIN porudzbine pz on pk.korpa_id = pz.korpa_id 
                             WHERE proizvod_id = $proizvod_id";
                                $rezultat3 = $conn->query($sql)->fetch();
                                // if($rezultat3->popust != "0"){
                                //     $cena = $rezultat3->cena;
                                //     $popust = $rezultat3->popust;
                                //     $popustCena = $cena - ($cena * $popust/100);
                                // }
                        

                                $cena = $rezultat3->cena_finalna;


                                $total += $cena * $red2->kolicina;
                                ?>
                                <tr>
                                    <td><?= $red2->naziv ?></td>
                                    <td><?php echo date("d.m.Y.", strtotime($red2->date_order)) ?></td>
                                    <td><?= $red2->kolicina ?></td>
                                    <td><?= $cena ?></td>
                                    <td><?= $rezultat3->status ?></td>
                                <tr>

                                <?php endforeach; ?>

                            <tr>
                                <td colspan="3">Ukupno</td>
                                <td><?= $total ?></td>
                            </tr>



                        </tbody>
                    </table>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<script>
    function showModalPor(message) {
    var modal = document.getElementById("modal");
    var modalText = document.getElementById("modal-text");

    modalText.textContent = message;

    modal.style.display = "block";
    setTimeout(function () {
        modal.style.display = "none";
    }, 1500);
}
    function promeniPrimarnu(adresaId) {
        fetch('models/primeni_primarnu.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'adresa_id=' + encodeURIComponent(adresaId)
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showModalPor("Promenjena adresa za slanje!");
                    setTimeout(function(){
                        window.location.reload();
                    }, 1500);
                    // Ovde možeš dodati osvežavanje stranice ili dinamičko ažuriranje ako hoćeš
                    // location.reload();
                } else {
                    alert('Greška: ' + data.message);
                }
            })
            .catch(error => {
                alert('Došlo je do greške prilikom promene adrese.');
                console.error(error);
            });
    }
</script>