// Formularz
var najechanieSamolot = document.getElementById("samolot1");
var najechanieHotele = document.getElementById("hotele1");
var najechanieBilety = document.getElementById("bilety1");

var sekcja1 = document.getElementById("typy");
var sekcja2 = document.getElementById("hotele");
var sekcja3 = document.getElementById("bilety");

function formularz1() {

    sekcja1.style.display = "block";
    sekcja2.style.display = "none";
    sekcja3.style.display = "none";

    najechanieHotele.style.color = "#333";
    najechanieBilety.style.color = "#333";

}
function formularz2() {
    sekcja1.style.display = "none";
    sekcja2.style.display = "block";
    sekcja3.style.display = "none";

    najechanieSamolot.style.color = "#333";
    najechanieBilety.style.color = "#333";
}
function formularz3() {
    sekcja1.style.display = "none";
    sekcja2.style.display = "none";
    sekcja3.style.display = "block";

    najechanieHotele.style.color = "#333";
    najechanieSamolot.style.color = "#333";
}

function samolot() {
    reset();
    najechanieSamolot.style.background = "rgb(255, 255, 255)";
    najechanieSamolot.style.color = "rgb(35, 167, 167)";

    najechanieSamolot.style.borderTopLeftRadius = "15px";
    najechanieSamolot.style.borderTopRightRadius = "15px";

    najechanieSamolot.style.boxShadow = " 0 -2px 10px rgba(0, 0, 0, 0.08)";
}

function hotele() {
    reset();
    najechanieHotele.style.background = "rgb(255, 255, 255)";
    najechanieHotele.style.color = "rgb(35, 167, 167)";

    najechanieHotele.style.borderTopLeftRadius = "15px";
    najechanieHotele.style.borderTopRightRadius = "15px";

    najechanieHotele.style.boxShadow = " 0 -2px 10px rgba(0, 0, 0, 0.08)";
}

function bilety() {
    reset();
    najechanieBilety.style.background = "rgb(255, 255, 255)";
    najechanieBilety.style.color = "rgb(35, 167, 167)";

    najechanieBilety.style.borderTopLeftRadius = "15px";
    najechanieBilety.style.borderTopRightRadius = "15px";

    najechanieBilety.style.boxShadow = " 0 -2px 10px rgba(0, 0, 0, 0.08)";
}
function reset() {
    najechanieSamolot.style.background = "";
    najechanieSamolot.style.color = "";

    najechanieSamolot.style.borderTopLeftRadius = "";
    najechanieSamolot.style.borderTopRightRadius = "";

    najechanieSamolot.style.boxShadow = "";

    najechanieHotele.style.background = "";
    najechanieHotele.style.color = "";

    najechanieHotele.style.borderTopLeftRadius = "";
    najechanieHotele.style.borderTopRightRadius = "15px";

    najechanieHotele.style.boxShadow = "";

    najechanieBilety.style.background = "";
    najechanieBilety.style.color = "";

    najechanieBilety.style.borderTopLeftRadius = "";
    najechanieBilety.style.borderTopRightRadius = "";

    najechanieBilety.style.boxShadow = "";
}
// Slider

var Mal = 1;
var Gre = 1;
var Ara = 1;
var Bal = 1;
var strzalka1 = document.getElementById("strzalka1");
var strzalka2 = document.getElementById("strzalka2");
var strzalka3 = document.getElementById("strzalka3");
var strzalka4 = document.getElementById("strzalka4");

function sliderMaldiwy() {
    var maldiwyBox = document.getElementById("maldiwyBox");

    var image = document.createElement("img");
    image.alt = "Maldiwy" + Mal;
    image.src = 'img/maldiwy/maldiwy' + Mal + '.jpg';
    Mal++;
    if (Mal > 4) {
        Mal = 1;
    }

    maldiwyBox.style.backgroundImage = 'url(' + image.src + ')';

}
function sliderGrecja() {
    var grecjaBox = document.getElementById("grecjaBox");

    var image = document.createElement("img");
    image.alt = "Grecja" + Gre;
    image.src = 'img/grecja/grecja' + Gre + '.png';
    Gre++;
    if (Gre > 4) {
        Gre = 1;
    }

    grecjaBox.style.backgroundImage = 'url(' + image.src + ')';
}

function sliderArabia() {

    var arabiaBox = document.getElementById("arabiaBox");

    var image = document.createElement("img");
    image.alt = "Arabia_Saudyjska" + Ara;
    image.src = 'img/arabia/arabia' + Ara + '.jpg';
    Ara++;

    if (Ara > 4) {
        Ara = 1;
    }

    arabiaBox.style.backgroundImage = 'url(' + image.src + ')';
}

function sliderBali() {
    var baliBox = document.getElementById("baliBox");

    var image = document.createElement("img");
    image.alt = "Bali" + Bal;
    image.src = 'img/bali/bali' + Bal + '.jpg';
    Bal++;

    if (Bal > 4) {
        Bal = 1;
    }

    baliBox.style.backgroundImage = 'url(' + image.src + ')';
}
// Przejscie na strone znajdz swojom wycieczke

function przejscieWycieczki(){
   window.location.href  = "wycieczki.php"
}



// Prejscie na nowom strone Oferty
function przejscieMaldiwy() {
     window.location.href = "maldiwy.php";
}
function przejscieGrecja(){
    window.location.href = "grecja.php";
}
function przejscieArabia(){
    window.location.href = "arabia.php";
}
function przejscieBali(){
    window.location.href = "Bali.php";
}
// przejscie do logowania 
function przejscieLogowanie(){
    window.location.href = "login.php"
}
// przejscie do logowania 
document.getElementById("logowanie").addEventListener("click",przejscieLogowanie);
// Przejscia Oferty
document.getElementById("textMaldiwy").addEventListener("click",przejscieMaldiwy);
document.getElementById("textGrecja").addEventListener("click",przejscieGrecja);
document.getElementById("textArabia").addEventListener("click",przejscieArabia);
document.getElementById("textBali").addEventListener("click",przejscieBali);
// slider
strzalka1.addEventListener("click", sliderMaldiwy);
strzalka2.addEventListener("click", sliderGrecja);
strzalka3.addEventListener("click", sliderArabia);
strzalka4.addEventListener("click", sliderBali);
// Formularz
najechanieSamolot.addEventListener("mouseover", formularz1);
najechanieSamolot.addEventListener("mouseover", samolot);
najechanieHotele.addEventListener("mouseover", formularz2);
najechanieHotele.addEventListener("mouseover", hotele);
najechanieBilety.addEventListener("mouseover", formularz3);
najechanieBilety.addEventListener("mouseover", bilety);
// Przejscie na strone znajdz swojom wycieczke
document.getElementById("przyciskZnajdz").addEventListener("click",przejscieWycieczki);
document.getElementById("przyciskPodbierzTyp").addEventListener("click",przejscieWycieczki);

