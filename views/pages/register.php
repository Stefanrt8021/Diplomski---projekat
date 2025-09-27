<div class="login">

    <div class="main-agileits">
        <div class="form-w3agile">
            <h3>Registruj se</h3>
            <form action="#" method="post">
                <div class="key">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <input type="text" name="username" required="" placeholder="Ime" id="registerUsername">
                    <p class="error" id="usernameError"></p>
                    <div class="clearfix"></div>
                </div>
                <div class="key">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <input type="text" name="lastname" required="" placeholder="Prezime" id="registerLastName">
                    <p class="error" id="lastnameError"></p>
                    <div class="clearfix"></div>
                </div>
                <div class="key">
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <input type="text" name="email" required="" placeholder="Email" id="registerEmail">
                    <p class="error" id="emailError"></p>
                    <div class="clearfix"></div>
                </div>
                <div class="key">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <input type="password" name="password" required="" placeholder="Šifra" id="registerPassword">
                    <p class="error" id="passwordError"></p>
                    <div class="clearfix"></div>
                </div>
                <div class="key">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <input type="password" name="Confirm Password" required="" placeholder="Ponovi šifru"
                        id="registerConfirm">
                    <p class="error" id="confirmPasswordError"></p>
                    <div class="clearfix"></div>
                </div>
                <button type="button" id="registerbtn">Registruj se</button>
            </form>

        </div>
    </div>
    <div id="activationModal" class="modal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1050;">
        <div
            style="background:#fff; max-width:400px; margin:100px auto; padding:20px; border-radius:10px; text-align:center;">
            <p id="activationText">Vaš nalog nije aktiviran.</p>
            <button onclick="window.open('https://mailtrap.io/inboxes/3626760/messages'); window.location.reload()"
                id="activBtn" class="btn btn-primary m-2">Otvori MailTrap</button>
            <button onclick="document.getElementById('activationModal').style.display='none'"
                class="btn btn-secondary m-2">Otkaži</button>
        </div>
    </div>
    <div id="modal" class="modal">
        <div class="modal-content">
            <p id="modal-text"></p>
        </div>

    </div>
</div>