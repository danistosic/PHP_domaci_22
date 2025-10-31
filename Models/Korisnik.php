<?php

require_once "Baza.php";

class Korisnik extends Baza
{
    public function register($email, $password)
    {   

        // $this -> Korisnik i Baza
        // $this->sql - pozivamo varijablu $sql iz klase korisnik ili Baza
        // $this->sql->query pozivamo metodu query iz varijable $sql
        $password = password_hash($password, PASSWORD_BCRYPT);
        $email = $this->sql->real_escape_string($email);
        $password = $this->sql->real_escape_string($password);
        $this->sql->query("INSERT INTO korisnici (email, sifra) VALUES ('$email', '$password')");


    }

    public function emailExists($email)
    {
        $email = $this->sql->real_escape_string($email);
        $result = $this->sql->query("SELECT * FROM korisnici WHERE email = '$email' ");

        // Ako smo dobili vise od 0 korisnika, vrati true
        if($result->num_rows > 0)
        {
            return true;
        }
        else { // Ako je 0
            return false;
        }
    }

    public function delete($email)
    {
        $email = $this->sql->real_escape_string($email);

        $this->sql->query("DELETE FROM korisnici WHERE email = '$email'");

    }

    // $userEmail - email korisnika kojeg zelimo trenutno promjeniti
    // $email - nova email adresa
    public function update($userEmail, $email, $password)
    {   
        $password = password_hash($password, PASSWORD_BCRYPT);
        $email = $this->sql->real_escape_string($email);
        $password = $this->sql->real_escape_string($password);
        $userEmail = $this->sql->real_escape_string($userEmail);

        $this->sql->query("UPDATE korisnici SET email = '$email', sifra = '$password' WHERE email = '$userEmail' ");

    }
}
