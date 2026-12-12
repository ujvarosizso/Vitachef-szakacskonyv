# VitaChef – Vizsgaremek forráskód

A **VitaChef** egy PHP 8 (PDO) és MySQL (`szakacskonyv0\_db`) alapú webalapú receptkezelő, automatikus tápértékszámító, bevásárlólista- és konyhai stopper alkalmazás.



Belépési adatok: felhasználónév: u.kovacsedina@gmail.com  jelszó:December2026+

## Mappa- és fájlszerkezet

* `config.php` – PDO adatbázis-kapcsolat, munkamenet (`session`) indítása és `kotelezo\_bejelentkezes()` hitelesítő segédfüggvény.
* `tapertel\_helper.php` – Beépített tápérték-adatbázis (100 g / 100 ml-re vetítve) és konyhai mértékegység-átszámító függvények.
* `style.css` – Egységes vizuális arculat, változók, navigációs sáv és reszponzív rácsrendszer.
* `bejelentkezes.php` – Felhasználói bejelentkezés jelszó-ellenőrzéssel és jelszó-felfedő szem gombbal.
* `kijelentkezes.php` – Munkamenet lezárása és átirányítás a bejelentkezésre.
* `index.php` – Főmenü élő adatbázis-statisztikákkal és gyorsnavigációs kártyákkal.
* `recept.php` – Receptek listázása, szűrése és részletes nézete (`?id=...`).
* `Recept\_hozzaadas.php` – Új recept felvétele tranzakcióval, dinamikus hozzávalósorokkal és mértékegységekkel.
* `receptek\_kezelese.php` – Meglévő receptek megnyitása és törlése.
* `alapanyagok.php` – Alapanyagok listázása, felvétele és automatikus tápérték-kitöltése.
* `bevasarlolista.php` – Bevásárlólista receptből (adagszorzóval) vagy egyéni tétellel, kipipálással.
* `stopper.php` – Visszaszámláló konyhai stopper előre beállított időkkel.

