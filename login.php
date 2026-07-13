<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/favicon-32x32.png">
    <title>Triply | Logowanie</title>
</head>

<body>
   <?php require_once 'header.php' ?>
    <main class="mainBox" style="min-height: 600px;">

        <section class="logowanie" id="logowanie">
            <section class="logowanieLeft">
                <h2>Logowanie do Triply</h2>
            </section>
            <section class="login">
                <form action="login.php" method="post" id="formularzDoLogowania">
                    <input type="hidden" name="form_type" value="login">
                    <p class="emailLogin">Login lub adres Email</p>
                    <input type="text" name="loginUzytkownika" id="loginUzytkownika" placeholder="Podaj login">
                    <div id="blond1"></div>
                    <p class="haslo">Haslo</p>
                    <input type="password" name="passwordUzytkownika" id="passwordUzytkownika"
                        placeholder="Podaj swoje chaslo">
                    <div id="blond2"></div>
                    <input type="submit" value="Zaloguj" class="przycisk" id="przyciskLogowanie">
                    <p class="lindDoRejestracji">Nie jestes Jeszcze zarejstrowany? <a href="#" id="linkRejestr"> Doloncz
                            do Triply</a></p>
                    <div  id="blondLogowania"></div>
                </form>

            </section>
        </section>
        <section class="rejestracja" id="rejestracja" style="display: none;">
            <section class="rejestracjaLeft">
                <h2>Rejestracja do Triply</h2>
            </section>
            <section class="rejestr" id="rejestr">
                <form action="" method="post" id="formularzRejestracji">
                    <input type="hidden" name="form_type" value="register">
                    <p class="imie">Podaj login</p>
                    <input type="text" name="loginUz" id="loginRejestr" placeholder="Wasz login">
                    <div id="blond3"></div>
                    <p class="nazwisko1">Podaj haslo</p>
                    <input type="password" name="hasloUz" id="hasloUz" placeholder="Wasze haslo">
                    <div id="blond4"></div>
                    <p class="numer">Podaj swój numer</p>
                    <input type="tel" name="telefon" id="telefon" placeholder="+48 xxx xxx xxx">
                    <div id="blond5"></div>
                    <p class="emailRej">Podaj swój adres email</p>
                    <input type="email" name="emailU" id="emailU" placeholder="Wasz email">
                    <div id="blond6"></div>
                    <input type="submit" value="Zarejestruj się" class="przycisk" id="przycsikRejestracja">
                    <p class="linkDoLogowania">Jesteś już zarejestrowany? <a href="#" id="linkDoLog">Zaloguj się</a></p>

                </form>
            </section>
        </section>
         <?php
        $pol = mysqli_connect("localhost", "root", "", "triply");

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $form_type = $_POST["form_type"] ?? null;

            if ($form_type === "login") {

                $login = $_POST["loginUzytkownika"] ?? '';
                $haslo = $_POST["passwordUzytkownika"] ?? '';

                // Sprawdzenie  hasla

                $zapytanieHaslo = mysqli_query($pol, "SELECT Haslo FROM klienci WHERE Login = '$login'");
                $row = mysqli_fetch_assoc($zapytanieHaslo);



                if (!$row) {
                    echo "<script>";
                    echo "var blond = document.getElementById('blondLogowania');";
                    echo "blond.textContent = 'Nie mamy takiego użytkownika sprubujcie ponownie lub zarejestryjcie się';";
                    echo "blond.classList.add('blondLogowania');";
                    echo "</script>";
                    require 'footer.php';
                    exit;
                }

                $hashZBazy = $row["Haslo"];

                if (password_verify($haslo, $hashZBazy)) {
                    header("Location: index.php");
                    exit();
                } else {
                }
            } else if ($form_type === "register") {

                $login = $_POST["loginUz"] ?? '';
                $haslo = $_POST["hasloUz"] ?? '';
                $hash = password_hash($haslo, PASSWORD_DEFAULT);
                $telefon = $_POST["telefon"] ?? '';
                $email = $_POST["emailU"] ?? '';

                $zapytanie1 = mysqli_query($pol, "INSERT INTO klienci (Login, Haslo, Email, numer_telefonu) VALUES ('$login','$hash','$email','$telefon')");
            }
        }
        ?>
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
    <script src="loginRej.js"></script>
</body>

</html>