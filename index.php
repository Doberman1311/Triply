<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/favicon-32x32.png" type="png/img">
    <title>Triply</title>
</head>

<body>
    <header class="nagluwek">
        <section class="nagluwekLewy">
            <a href="index.php">
                <img src="img/android-chrome-192x192.png" alt="logo">
            </a>
            <h3>Ttiply</h3>
            <p>Agenstwo turestyczne</p>
        </section>
        <section class="nagluwekSrodkowy">
            <a href="index.php">Strona Gluwna</a>
            <a href="#">Typy</a>
            <a href="#">Gorące tury</a>
            <a href="#">O nas</a>
            <a href="#">Kontakt</a>
        </section>
        <section class="nagluwekPrawy">
            <input type="button" value="Podbierz typ" id="przyciskPodbierzTyp"> <img src="img/serdce.png" alt="logowanie" id="logowanie">
        </section>
    </header>
    <main class="mainBox">
        <section class="baner">
            <section class="lewyBaner">
                <section class="text"><img src="img/samolot.png" alt="wakacje"> Wasze wakacja zaczynają tutaj</section>
                <h1 class="dul">Otwurz świat</h1>
                <h1 class="dul">razem z nami</h1>
                <p>Podbieramy idealne wycieczki w ulubione miejsca świata po ofernym cenam</p>
                <section class="przeciski">
                    <input type="button" value="Znajdz typ" class="przyciskZnajdz" id="przyciskZnajdz">
                    <input type="button" value="Konsultant" class="przyciskKonsultant">
                </section>
            </section>
            <section class="prawyBaner">
                <section class="formularz">
                    <section class="dane">
                        <section class="samolot1" id="samolot1">
                            <img src="img/samolot.png" alt="Typy">
                            <p>Typy</p>
                        </section>
                        <section class="hotele1" id="hotele1">
                            <img src="img/hotel.png" alt="Hotele">
                            <p>Hotele</p>
                        </section>
                        <section class="bilety1" id="bilety1">
                            <img src="img/samolot.png" alt="bilety">
                            <p>Awia Bilety</p>
                        </section>

                    </section>
                    <section class="typy" id="typy">
                        <input type="text" name="skond" id="skond" placeholder="skąd">
                        <input type="text" name="dokond" id="dokond" placeholder="dokąd">
                        <input type="text" name="daty" id="daty" placeholder="daty">
                        <input type="text" name="turysty" id="turysty" placeholder="turysty">
                        <input type="button" value="Podbierz typ" class="przycisk">
                    </section>
                    <section class="hotele" id="hotele">
                        <input type="text" name="nazwaHotelu" id="nazwaHotelu" placeholder="Podaj nazwę hotelu">
                        <input type="number" name="gwiazdkiHotelu" id="gwiazdkiHotelu" placeholder="Podaj ile gwiazdek"
                            min="1" max="5">
                        <input type="button" value="Podbierz Hotel" class="przycisk">
                    </section>
                    <section class="bilety" id="bilety">
                        <input type="text" name="skondBilet" id="skondBilet" placeholder="Podaj miasto">
                        <input type="date" name="datyWyjechania" id="datyWyjechania" placeholder="Podaj datę odlotu">
                        <input type="date" name="datyZwrotu" id="datyZwrotu" placeholder="Podaj datę powrotu">
                        <input type="button" value="Podbierz samolot" class="przycisk">
                    </section>
                </section>
            </section>
        </section>
        <section class="content">
            <section class="nagluwekContent">
                <section class="pionek"></section>
                <h2>Popularne kierunki</h2>
            </section>
            <section class="kierunki">
                <section class="maldiwyBox" id="maldiwyBox">
                    <h2 id="textMaldiwy">Maldiwy</h2>
                    <section class="dol">
                        <h3>od 15 000 zł</h3>
                        <section class="strzalka1" id="strzalka1">&gt</section>
                    </section>
                </section>
                <section class="grecjaBox" id="grecjaBox">
                    <h2 id="textGrecja">Grecja</h2>
                    <section class="dol">
                        <h3>od 8 500 zł</h3>
                        <section class="strzalka2" id="strzalka2">&gt</section>
                    </section>
                </section>
                <section class="arabiaSaudyjskaBox" id="arabiaBox">
                    <h2 id="textArabia">Arabia Saudyjska</h2>
                    <section class="dol">
                        <h3>od 7 000 zł</h3>
                        <section class="strzalka3" id="strzalka3">&gt</section>
                    </section>
                </section>
                <section class="baliBox" id="baliBox">
                    <h2 id="textBali">Bali</h2>
                    <section class="dol">
                        <h3>od 9 500 zł</h3>
                        <section class="strzalka4" id="strzalka4">&gt</section>
                    </section>
                </section>
            </section>
            <section class="nagluwekContent">
                <section class="pionek"></section>
                <h2>Czemu wierają nas</h2>
            </section>
            <section class="my">
                <section class="naszeKierunki">
                    <img src="img/ziemia.png" alt="kierunki">
                    <section class="text1">
                        <h3>Więcej 100 kierunkuw</h3>
                        <p>Zwiedzaj wszystki świat</p>
                    </section>
                </section>
                <section class="ceny">
                    <img src="img/cupon.png" alt="ceny">
                    <section class="text1">
                        <h3>Najlepsze ceny</h3>
                        <p>Gwarancja lepszych propozycji</p>
                    </section>
                </section>
                <section class="niezawiedni">
                    <img src="img/tarcza.png" alt="ochrona">
                    <section class="text1">
                        <h3>Niezawodność</h3>
                        <p>Pracujemy tylko z zaufanymi partnerami</p>
                    </section>
                </section>
                <section class="saport">
                    <img src="img/suport.png" alt="suport">
                    <section class="text1">
                        <h3>Wsparcie 24/7</h3>
                        <p>My zawsze jesteśmy na związku</p>
                    </section>
                </section>
            </section>
            <section class="rabaty">
                <section class="nagluwekContent1">
                    <section class="pionek1"></section>
                    <h2>Gorące wycieczki</h2>
                </section>
                <section class="kierunkiRabaty">
                    <section class="turcjaBox">
                        <section class="zdjecieTurcja">
                            <section class="rabat1">-30%</section>
                        </section>
                        <section class="opis">
                            <h2>Turcja</h2>
                            <section class="dol1">
                                <h3>od 4 500 zł</h3>
                                <section class="cenaByla">6 500 zł</section>
                            </section>
                        </section>

                    </section>
                    <section class="tajlandBox">
                        <section class="zdjecieTajland">
                            <section class="rabat1">-30%</section>
                        </section>
                        <section class="opis">
                            <h2>Tajland</h2>
                            <section class="dol1">
                                <h3>od 5 500 zł</h3>
                                <section class="cenaByla">7 800 zł</section>
                            </section>
                        </section>

                    </section>
                    <section class="chriLankaBox">
                        <section class="zdjecieShriLanka">
                            <section class="rabat1">-30%</section>
                        </section>
                        <section class="opis">
                            <h2>Shri Lanka</h2>
                            <section class="dol1">
                                <h3>od 6 000 zł</h3>
                                <section class="cenaByla">8 500 zł</section>
                            </section>
                        </section>

                    </section>
                    <section class="wietnamBox">
                        <section class="zdjecieWietnam">
                            <section class="rabat1">-30%</section>
                        </section>
                        <section class="opis">
                            <h2>Wietnam</h2>
                            <section class="dol1">
                                <h3>od 5 000 zł</h3>
                                <section class="cenaByla">7 200 zł</section>
                            </section>
                        </section>

                    </section>
                </section>
            </section>
            <section class="opinie">
                <section class="nagluwekContent1">
                    <section class="pionek2"></section>
                    <h2>Opinie klientów</h2>
                </section>
                <section class="klienci">
                    <section class="gura">
                        <section class="anna">
                            <img src="img/avatar.png" alt="Anna Kowalska">
                        </section>
                        <section class="infoAnna">
                            <h4>Anna Kowalska</h4>
                            <p>Turcja, Maj, 2026</p>
                            <img src="img/star.png" alt="gwiazdki">
                            <section class="opinia">
                                <p>Wielkie dziekuję za fajny odpoczynek! Wszystko bylo organizowane na wyższym pożiomie
                                </p>
                            </section>
                        </section>

                    </section>
                    <section class="gura">
                        <section class="wiktor">
                            <img src="img/avatar.png" alt="Wiktor Dzienkow">
                        </section>
                        <section class="infoWiktor">
                            <h4>Wiktor Dzienkow</h4>
                            <p>Arabia Saudyjska,Sierpień, 2025</p>
                            <img src="img/star.png" alt="gwiazdki">
                            <section class="opinia">
                                <p>Profesjonalna praca z klientami. Polecam!</p>
                            </section>
                        </section>
                    </section>
                    <section class="gura">
                        <section class="maria">
                            <img src="img/avatar.png" alt="Maria Devis">
                        </section>
                        <section class="infoMaria">
                            <h4>Maria Devis</h4>
                            <p>Maldiwy,Marc,2026</p>
                            <img src="img/star.png" alt="gwiazdki">
                            <section class="opinia">
                                <p>To było niezapomniany odpoczynek! Jeszcze raz się zwruce do was!</p>
                            </section>
                        </section>
                    </section>
                </section>
            </section>
            <section class="wycieczki">
                <section class="lewyWycieczki">
                    <h3>Jesteś gotowy do nastepnej wycieczki?</h3>
                    <p>Zostaw zgloszenie i my podbierzemy dla was idealną wycieczkę</p>
                </section>
                <section class="prawyWycieczki">
                    <input type="button" value="Podbierz wycieczke    ->">
                </section>
            </section>
        </section>
    </main>
    <footer class="stopkaDolna">
        <section class="lewaStopka">
            <section class="lewySektor">
                <a href="index.php">
                    <img src="img/logo.png" alt="logo">
                </a>
            </section>
            <section class="prawySektor">
                <h3>Triply</h3>
                <p>agencja turestyczna</p>
            </section>
            <p class="text2"> &copy;2026 Triply turistic agent</p>
        </section>
        <section class="srodkowa1">
            <h4>Menu</h4>
            <a href="index.php">Główna</a><br>
            <a href="#">Wycieczki</a><br>
            <a href="#">Kierunki</a><br>
            <a href="#">Gorące wycieczki</a><br>
            <a href="#">O nas</a><br>
            <a href="#">Kontakt</a>
        </section>
        <section class="srodkowa2">
            <h4>Kierunki</h4>
            <a href="#">Turcja</a><br>
            <a href="#">Egipt</a><br>
            <a href="#">Arabia Saudyjska</a><br>
            <a href="#">Tajland</a><br>
            <a href="#">Maldiwy</a><br>
            <a href="#">Grecja</a><br>
        </section>
        <section class="srodkowa3">
            <h4>Kontakt</h4>
            <p>+48 888 777 333</p>
            <a href="mailto:oleksandrkravchuk278@gmail.com">Email</a>
            <p>m. Warszawa, ul.Mickiewicza, 12</p>
        </section>
        <section class="prawaStopka">
            <h4>Nasze Social Media</h4>
            <img src="img/facebook.png" alt="nasz facebook">
            <img src="img/instagram.png" alt="nasz instagram">
            <img src="img/telegram.png" alt="nasz telegram">
        </section>
    </footer>
    <script src="sctipt.js"></script>
</body>
</html>