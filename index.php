<?php

require_once "Models/Korisnik.php";

$korisnik = new Korisnik();

$email = "nestodrugo@gmail.com";

$korisnik->delete("tomaredstar@gmail.com");

// Pronadji korisnika sa email: nekimail@gmail.com
// Promijeni mu email adresu u: danys@gmail.com
// Promjeni lozinku u: 1233221
$korisnik->update("danys@gmail.com", "danys@gmail.com", "1233221");


// Iz klase korisnik pozovi funkciju "emailExists" i proslijedi joj $email koji smo definirali na liniji 7
if($korisnik->emailExists($email) === false) // Ako je rezultat false (korisnik ne postoji!)
{
    $korisnik->register($email, "askdihhkak");  // registriraj korisnika
}
else  // ako korisnik vec postoji
{
    die("Vec postoji korisnik sa ovom email adresom u bazi!");  // izbaci poruku
}
