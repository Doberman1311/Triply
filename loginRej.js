// Przejscie pomiedzy logowaniem
var sekcjaLog = document.getElementById("logowanie");
var sekcjaRejestr = document.getElementById("rejestracja");

var linkDoRejesrt = document.getElementById("linkRejestr");
var linkDoLog = document.getElementById("linkDoLog");
function doRejestracji(e) {
    e.preventDefault();
    sekcjaLog.style.display = "none";
    sekcjaRejestr.style.display = "flex";
}
function doLogowania(e) {
    e.preventDefault();
    sekcjaLog.style.display = "flex";
    sekcjaRejestr.style.display = "none";
}
// Walidajca


function walidujLogin() {

    var login = document.getElementById("loginUzytkownika").value;
    var login1 = document.getElementById("loginUzytkownika");
    var blondLogin = document.getElementById("blond1");

    const loginFormula = /^[a-zA-Z][a-zA-Z0-9._-]{2,19}$/;
    if (!loginFormula.test(login)) {
        blondLogin.textContent = "Login musi zaczynać się wielką literą i mieć 3-20 znaków."
        return false;
    } else {
        blondLogin.textContent = "";
        login1.style.border = "1px solid #ddd";
    }
    return true;
}
function walidujHaslo() {
    var haslo = document.getElementById("passwordUzytkownika").value;
    var haslo1 = document.getElementById("passwordUzytkownika");
    var blondHaslo = document.getElementById("blond2");

    if (haslo.length < 8) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Za krótkie haslo";
        blondHaslo2.textContent = "Za krótkie haslo";
        return false;
    }
    else if (haslo.length > 20) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Za dlugie haslo";
        return false;
    }
    else if (!/[a-z]/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać malą litere";
        return false;
    } else if (!/[A-Z]/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać duzą litere";
        return false;
    } else if (!/\d/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać 1 cyfre";
        return false;
    }
    else {
        blondHaslo.textContent = "";
        haslo1.style.border = "1px solid #ddd";
    }
    return true;
}

// Zatrzymanie formularza jesli jest pusty 

function zatryzmanieFormularzaLogin(e) {
    var login = document.getElementById("loginUzytkownika").value.trim();
    var haslo = document.getElementById("passwordUzytkownika").value.trim();

    var login1 = document.getElementById("loginUzytkownika");
    var haslo1 = document.getElementById("passwordUzytkownika");

    if (haslo == "" || login == "") {
        e.preventDefault();
        if (login === "") {
            login1.style.border = "1px solid red";
        }
        if (haslo === "") {
            haslo1.style.border = "1px solid red";
        }

        return;
    }

    if (!walidujLogin() || !walidujHaslo()) {
        e.preventDefault();
    }
}
function zatryzmanieFormularzaRejestracja(e) {
    var login = document.getElementById("loginRejestr").value.trim();
    var haslo = document.getElementById("hasloUz").value.trim();
    var telefon = document.getElementById("telefon").value.trim();
    var email = document.getElementById("emailU").value.trim();

    var login1 = document.getElementById("loginRejestr");
    var haslo1 = document.getElementById("hasloUz");
    var telefon1 = document.getElementById("telefon");
    var email1 = document.getElementById("emailU");

    if (login == "" || haslo == "" || telefon == "" || email == "") {
        e.preventDefault();
        if (login === "") {
            login1.style.border = "solid 1px red";
        }
        if (haslo === "") {
            haslo1.style.border = "1px solid red";
        }
        if (telefon === "") {
            telefon1.style.border = "1px solid red";
        }
        if (email === "") {
            email1.style.border = "1px solid red";
        }

        return;
    }
    if (!walidujEmailRehestr() || !walidujHasloRejestrt() || !walidujLoginRejestrt() || !walidujTelRejestr()) {
        e.preventDefault();
    }
}


function walidujLoginRejestrt() {
    var login = document.getElementById("loginRejestr").value;
    var login1 = document.getElementById("loginRejestr");
    var blondLogin = document.getElementById("blond3");

    const loginFormula = /^[a-zA-Z][a-zA-Z0-9._-]{2,19}$/;
    if (!loginFormula.test(login)) {
        blondLogin.textContent = "Login musi zaczynać się wielką literą i mieć 3-20 znaków."
        return false;
    } else {
        blondLogin.textContent = "";
        login1.style.border = "1px solid #ddd";
    }
    return true;

}

function walidujHasloRejestrt() {
    var haslo = document.getElementById("hasloUz").value;
    var haslo1 = document.getElementById("hasloUz");
    var blondHaslo = document.getElementById("blond4");

    if (haslo.length < 8) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Za krótkie haslo";
        return false;
    }
    else if (haslo.length > 20) {

        blondHaslo.textContent = "";
        blondHaslo.textContent = "Za dlugie haslo";
        return false;
    }
    else if (!/[a-z]/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać malą litere";
        return false;
    } else if (!/[A-Z]/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać duzą litere";
        return false;
    } else if (!/\d/.test(haslo)) {
        blondHaslo.textContent = "";
        blondHaslo.textContent = "Haslo musi zawierać 1 cyfre";
        return false;
    }
    else {
        blondHaslo.textContent = "";
        haslo1.style.border = "1px solid #ddd";
    }
    return true;
}

function walidujTelRejestr() {
    var numer = document.getElementById("telefon").value;
    var numer1 = document.getElementById("telefon");
    var blondTelefon = document.getElementById("blond5");

    const telefonFormula = /^\+48\s?\d{3}\s?\d{3}\s?\d{3}$/;

    if (!telefonFormula.test(numer)) {
        blondTelefon.textContent = "";
        blondTelefon.textContent = "Niepoprawny format";
        return false;
    } else {
        blondTelefon.textContent = "";
        numer1.style.border = "1px solid #ddd";
    }
    return true;
}

function walidujEmailRehestr() {
    var email = document.getElementById("emailU").value;
    var email1 = document.getElementById("emailU");
    var blondEmail = document.getElementById("blond6");

    const emailFormula = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailFormula.test(email)) {
        blondEmail.textContent = "";
        blondEmail.textContent = "Nieprawidlowy format email"
        return false;
    } else {
        blondEmail.textContent = "";
        email1.style.border = "1px solid #ddd";
    }
    return true;
}

// Przycisk podebranie wycieczki

function przyciskPodbierzTyp() {
    window.location.href = "wycieczki.php";
}

// Zatrzymanie formularza jesli jest pusty 
document.getElementById("formularzRejestracji").addEventListener("submit", zatryzmanieFormularzaRejestracja);
document.getElementById("formularzDoLogowania").addEventListener("submit", zatryzmanieFormularzaLogin);
// Walidacja
// Logowanie
document.getElementById("loginUzytkownika").addEventListener("blur", walidujLogin);
document.getElementById("passwordUzytkownika").addEventListener("blur", walidujHaslo);
// Rejestracja
document.getElementById("loginRejestr").addEventListener("blur", walidujLoginRejestrt);
document.getElementById("hasloUz").addEventListener("blur", walidujHasloRejestrt);
document.getElementById("telefon").addEventListener("blur", walidujTelRejestr);
document.getElementById("emailU").addEventListener("blur", walidujEmailRehestr);

// Przejscie pomiedzy logowaniem
linkDoRejesrt.addEventListener("click", doRejestracji);
linkDoLog.addEventListener("click", doLogowania);

// Przycisk podebranie wycieczki
document.getElementById("PodebranieWycieczkiLogin").addEventListener("click", przyciskPodbierzTyp);

