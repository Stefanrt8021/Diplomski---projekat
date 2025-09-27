<div class="container mt-5">
  <h2 class="mb-4">Lista porudžbina</h2>
  <br>
  <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once "config/connection.php";


    $porudzbine = $conn->query("SELECT p.id as por_id, p.korpa_id, p.korisnik_id, p.status, p.datum_porudzbine, p.adresa_id, a.* FROM porudzbine p inner join adresa a on p.adresa_id = a.id ORDER BY datum_porudzbine DESC")->fetchAll();
  ?>
  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Kupac</th>
        <th>Datum</th>
        <th>Grad</th>
        <th>Adresa</th>
        <th>Telefon</th>
        <th>Status</th>
        <th>Akcije</th>
      </tr>
    </thead>
    <tbody>
    <?php 
            foreach($porudzbine as $p):
        ?>
      <tr>
       
        <td><?=$p->ime_prezime?></td>
        <td><?=date("d.m.Y.", strtotime($p->datum_porudzbine))?></td>
        <td><?=$p->grad?></td>
        <td><?=$p->adresa?></td>
        <td><?=$p->telefon?></td>
        <td>
          <span class="badge bg-warning"><?=$p->status?></span>
        </td>
        <td>
          <form method="POST" action="#" class="d-inline">
                <select name="status" class="form-select form-select-sm w-auto d-inline">
                    <?php
                        $statusi = ["Primljena","Na čekanju", "U pripremi", "Otpremljeno", "Isporučeno"];
                        foreach($statusi as $s):
                    ?>
                    <option value="<?=$s?>"><?=$s?></option>
                    <?php endforeach;?>
                </select>
          <button type="button" class="btn btn-sm btn-primary ms-2 izmeni_status" data-id="<?=$p->por_id?>">Sačuvaj</button>
          </form>
        </td>
        
      </tr>
      <?php
            endforeach;
        ?>
      <!-- Ostali redovi -->
    </tbody>
  </table>
</div>
<div id="modal" class="modal">
            <div class="modal-content">
                <p id="modal-text"></p>
            </div>
</div>
