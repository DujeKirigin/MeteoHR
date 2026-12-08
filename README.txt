MeteoHR

Opis projekta

MeteoHR je serverska aplikacija koja koristi otvorene MeteoHR/DHMZ XML izvore za pracenje vremenskih podataka.

Aplikacija dohvaca podatke s vanjskog MeteoHR izvora, sprema ih u MySQL bazu podataka i zatim ih prikazuje u JSON formatu preko REST API metoda.

Aplikacija omogucuje:

- pracenje temperature zraka za odabrane gradove
- prikaz povijesnih podataka temperature zraka
- prikaz trenutnih temperatura zraka
- prikaz temperature mora
- prikaz vremenskih upozorenja
- administraciju gradova kroz CRUD metode
- unos morske postaje povezane s gradom
- unos regije upozorenja povezane s gradom
- autorizaciju za dodavanje, izmjenu i brisanje gradova

Aplikacija je konfigurirana za pracenje pet odabranih obalnih gradova:

- Dubrovnik
- Rijeka
- Split-Marjan
- Sibenik
- Zadar

Tablica gradovi je glavna administracijska tablica preko koje se odredjuje sto aplikacija prati.

Za temperaturu zraka koristi se polje naziv iz tablice gradovi.
Za temperaturu mora koristi se polje morska_postaja iz tablice gradovi.
Za vremenska upozorenja koristi se polje regija_upozorenja iz tablice gradovi.

Primjer pocetnih podataka:

- Dubrovnik -> morska postaja Dubrovnik -> regija upozorenja Dubrovacka regija
- Rijeka -> morska postaja Opatija -> regija upozorenja Rijecka regija
- Split-Marjan -> morska postaja Split -> regija upozorenja Splitska regija
- Sibenik -> morska postaja Sibenik -> regija upozorenja Sjeverna Dalmacija
- Zadar -> morska postaja Zadar -> regija upozorenja Sjeverna Dalmacija

Ovo je napravljeno zato sto MeteoHR XML izvori ne koriste uvijek iste nazive za sve vrste podataka.
Temperatura zraka dolazi po gradovima ili meteoroloskim postajama.
Temperatura mora dolazi po morskim mjernim postajama.
Upozorenja dolaze po sirim regijama i podrucjima.

Ako se zeli dodati nova morska postaja ili nova regija upozorenja, ona se upisuje kao podatak kroz CRUD nad gradovima, bez promjene PHP koda.

Podaci se ne prikazuju direktno iz vanjskog API-ja korisniku. Prvo se spremaju u bazu podataka, a zatim se citaju iz baze preko REST API metoda.


Arhitektura aplikacije

Projekt je izradjen prema MVC arhitekturi.

MVC dijelovi:

- model - klase za rad s bazom podataka
- view - prikaz pocetne stranice i dokumentacije
- control - kontroleri koji obradjuju REST zahtjeve
- util - pomocne klase za zahtjeve i dohvat podataka
- AppCore.class.php - glavna klasa koja pokrece rute
- routes.inc.php - konfiguracija REST ruta

Rute su izdvojene u datoteku routes.inc.php kako AppCore ne bi imao veliki if/elseif blok za svaki resurs.
Na taj nacin AppCore ostaje jednostavniji i lakse se prosiruje novim rutama.

Modeli ne stvaraju sami vezu na bazu, nego vezu dobivaju kroz konstruktor.
Time su klase bolje odvojene i smanjuje se ovisnost o konkretnoj implementaciji baze.

MeteoDohvat.class.php samo dohvaca i cita XML podatke s MeteoHR izvora.
Odluku o tome koji se gradovi, morske postaje i regije upozorenja prate ne donosi MeteoDohvat, nego se ti podaci citaju iz baze preko modela Grad.


Struktura projekta

MeteoHR/
MeteoHR/index.php
MeteoHR/README.md
MeteoHR/meteohr.sql

MeteoHR/system/
MeteoHR/system/AppCore.class.php
MeteoHR/system/core.functions.php
MeteoHR/system/config.inc.php
MeteoHR/system/options.inc.php
MeteoHR/system/routes.inc.php

MeteoHR/system/model/
MeteoHR/system/model/MySQLiDatabase.class.php
MeteoHR/system/model/Grad.class.php
MeteoHR/system/model/TemperaturaZraka.class.php
MeteoHR/system/model/TemperaturaMora.class.php
MeteoHR/system/model/Upozorenje.class.php

MeteoHR/system/view/
MeteoHR/system/view/index.tpl.php

MeteoHR/system/control/
MeteoHR/system/control/IndexPage.class.php
MeteoHR/system/control/GradController.class.php
MeteoHR/system/control/TemperaturaZrakaController.class.php
MeteoHR/system/control/TemperaturaMoraController.class.php
MeteoHR/system/control/UpozorenjeController.class.php
MeteoHR/system/control/MeteoDohvatController.class.php

MeteoHR/system/util/
MeteoHR/system/util/RequestHandler.class.php
MeteoHR/system/util/MeteoDohvat.class.php

MeteoHR/tests/
MeteoHR/tests/GradTest.php
MeteoHR/tests/FakeGradTest.php


Opis vaznijih datoteka

Model

MySQLiDatabase.class.php - spajanje na bazu podataka
Grad.class.php - rad s tablicom gradovi, CRUD metode, dohvat morskih postaja i dohvat regija upozorenja
TemperaturaZraka.class.php - rad s tablicom temperature_zraka
TemperaturaMora.class.php - rad s tablicom temperature_mora
Upozorenje.class.php - rad s tablicom upozorenja

Control

IndexPage.class.php - prikaz pocetne stranice
GradController.class.php - REST metode za gradove
TemperaturaZrakaController.class.php - REST metode za temperature zraka
TemperaturaMoraController.class.php - REST metoda za temperature mora
UpozorenjeController.class.php - REST metoda za upozorenja
MeteoDohvatController.class.php - dohvat podataka s MeteoHR XML izvora i spremanje u bazu

Util

RequestHandler.class.php - citanje HTTP metode, URL-a, JSON bodyja i autorizacijskog tokena
MeteoDohvat.class.php - dohvat i citanje podataka iz MeteoHR XML izvora


Baza podataka

Baza podataka napravljena je pomocu phpMyAdmina.

Koristi se MySQL baza: meteohr

Glavne tablice:

gradovi
temperature_zraka
temperature_mora
upozorenja

Tablica gradovi sadrzi:

- id
- naziv
- morska_postaja
- regija_upozorenja
- aktivan
- vrijeme_unosa

Polje naziv koristi se za temperaturu zraka.
Polje morska_postaja koristi se za temperaturu mora.
Polje regija_upozorenja koristi se za vremenska upozorenja.
Polja morska_postaja i regija_upozorenja nisu obavezna. Ako su prazna, za taj grad se nece spremati temperatura mora ili upozorenja za tu regiju.

Primjer SQL strukture tablice gradovi:

CREATE TABLE IF NOT EXISTS gradovi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(100) NOT NULL,
    morska_postaja VARCHAR(100) NULL,
    regija_upozorenja VARCHAR(100) NULL,
    aktivan TINYINT(1) NOT NULL DEFAULT 1,
    vrijeme_unosa DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

Primjer pocetnih podataka:

INSERT INTO gradovi (naziv, morska_postaja, regija_upozorenja, aktivan)
VALUES
('Dubrovnik', 'Dubrovnik', 'Dubrovacka regija', 1),
('Rijeka', 'Opatija', 'Rijecka regija', 1),
('Split-Marjan', 'Split', 'Splitska regija', 1),
('Sibenik', 'Sibenik', 'Sjeverna Dalmacija', 1),
('Zadar', 'Zadar', 'Sjeverna Dalmacija', 1);

Tablica temperature_zraka povezana je s tablicom gradovi preko stranog kljuca grad_id.
Jedan grad moze imati vise spremljenih temperatura zraka, pa se tako cuvaju povijesni podaci.

Tablica temperature_mora nije povezana stranim kljucem s tablicom gradovi jer MeteoHR more XML koristi posebne morske mjerne postaje.
Povezivanje se radi logicki preko vrijednosti morska_postaja iz tablice gradovi.

Tablica upozorenja nije povezana stranim kljucem s tablicom gradovi jer MeteoHR upozorenja dolaze po regijama.
Povezivanje se radi logicki preko vrijednosti regija_upozorenja iz tablice gradovi.

Tablica upozorenja sprema osnovne podatke o vremenskim upozorenjima:

- id
- podrucje
- dogadjaj
- opis

Kod novog dohvata podataka temperature zraka i temperature mora se nadodaju u bazu kao povijesni podaci.
Upozorenja se osvjezavaju tako da se stara upozorenja obrisu i spreme nova aktualna upozorenja.


REST API metode

Gradovi

GET    /index.php/gradovi
GET    /index.php/gradovi/{id}
POST   /index.php/gradovi
PUT    /index.php/gradovi/{id}
DELETE /index.php/gradovi/{id}

Metode POST, PUT i DELETE zahtijevaju autorizaciju.

Headeri:

Authorization: YOUR_PRIVATE_TOKEN
Content-Type: application/json

Primjer JSON bodyja za dodavanje grada:

{
    "naziv": "Crikvenica",
    "morska_postaja": "Crikvenica",
    "regija_upozorenja": "Rijecka regija",
    "aktivan": 1
}

Primjer JSON bodyja za azuriranje grada:

{
    "naziv": "Rijeka",
    "morska_postaja": "Opatija",
    "regija_upozorenja": "Rijecka regija",
    "aktivan": 1
}

Polje morska_postaja moze biti prazno ako se za taj grad ne prati temperatura mora.
Polje regija_upozorenja moze biti prazno ako se za taj grad ne prate upozorenja za posebnu regiju.


Temperature zraka

GET /index.php/temperature-zraka
GET /index.php/temperature-zraka/{grad_id}
GET /index.php/trenutne-temperature

GET /index.php/temperature-zraka
Dohvat svih spremljenih temperatura zraka.

GET /index.php/temperature-zraka/{grad_id}
Dohvat povijesnih temperatura za jedan grad.

GET /index.php/trenutne-temperature
Dohvat zadnje spremljene temperature za svaki grad.

Kod dohvata podataka s MeteoHR izvora temperatura zraka sprema se samo za aktivne gradove iz tablice gradovi ciji se naziv poklapa s nazivom iz MeteoHR XML-a.


Temperature mora

GET /index.php/temperature-mora

Ova metoda dohvaca spremljene temperature mora iz baze podataka.

Kod dohvata podataka s MeteoHR izvora aplikacija cita sve temperature mora iz XML-a, zatim iz baze dohvaca morske postaje iz polja morska_postaja i sprema samo one postaje koje su unesene u tablici gradovi.

Dodavanje nove morske postaje ne zahtijeva promjenu koda. Dovoljno je dodati ili azurirati grad i upisati vrijednost u polje morska_postaja.


Upozorenja

GET /index.php/upozorenja

Ova metoda dohvaca spremljena vremenska upozorenja iz baze podataka.

Upozorenja dolaze iz MeteoHR CAP XML izvora. Spremaju se samo osnovni podaci:

- podrucje
- dogadjaj
- opis

Kod dohvata podataka aplikacija cita sva upozorenja iz MeteoHR CAP XML izvora, zatim iz baze dohvaca regije iz polja regija_upozorenja i sprema samo upozorenja za regije koje su unesene u tablici gradovi.

Dodavanje nove regije upozorenja ne zahtijeva promjenu koda. Dovoljno je dodati ili azurirati grad i upisati vrijednost u polje regija_upozorenja.

Broj upozorenja ovisi o aktualnim podacima iz MeteoHR izvora.


Dohvat podataka s MeteoHR izvora

GET /index.php/dohvati-podatke

Ova metoda dohvaca podatke s MeteoHR/DHMZ XML izvora i sprema ih u bazu podataka.

Dohvacaju se:

- temperature zraka
- temperature mora
- vremenska upozorenja

Kod dohvata se dogadja sljedece:

- temperature zraka spremaju se za aktivne gradove ciji se naziv poklapa s MeteoHR XML-om
- temperature mora spremaju se za morske postaje upisane u polje morska_postaja
- upozorenja se spremaju za regije upisane u polje regija_upozorenja

Metoda se moze pokretati jednom dnevno.


Tok podataka

MeteoHR XML izvor
|
MeteoDohvat.class.php
|
MeteoDohvatController.class.php
|
Baza podataka
|
REST API metode
|
JSON odgovor


Autorizacija

Aplikacija koristi jednostavnu autorizaciju preko Authorization headera.
Autorizacija je potrebna za metode koje mijenjaju gradove:

POST /index.php/gradovi
PUT /index.php/gradovi/{id}
DELETE /index.php/gradovi/{id}

Token se nalazi u datoteci options.inc.php.


Sigurnost

Za prikaz podataka na pocetnoj stranici koristi se funkcija:

htmlspecialchars()

Kod rada s bazom koriste se osnovne provjere i ciscenje korisnickog unosa.

Metode za dodavanje, azuriranje i brisanje gradova zasticene su autorizacijskim tokenom.


SOLID principi

Projekt je organiziran tako da postuje osnovne SOLID principe.

Single Responsibility Principle

Klase imaju jasno odvojene odgovornosti.
Modeli rade s bazom podataka.
Kontroleri obradjuju REST zahtjeve.
MeteoDohvat.class.php dohvaca i cita XML podatke.
View prikazuje HTML dokumentaciju.

Open/Closed Principle

Rute su izdvojene u routes.inc.php, pa se nova ruta moze dodati bez mijenjanja AppCore logike.
Za morske postaje popis se cita iz baze preko polja morska_postaja, pa se nova morska postaja dodaje kroz podatke i CRUD, bez promjene MeteoDohvat klase.
Za regije upozorenja popis se cita iz baze preko polja regija_upozorenja, pa se nova regija dodaje kroz podatke i CRUD, bez promjene MeteoDohvatController klase.

Liskov Substitution Principle

Projekt ne koristi nasljedjivanje, pa nema situacije gdje bi podklasa mogla pogresno zamijeniti roditeljsku klasu.

Interface Segregation Principle

Projekt ne koristi veliki zajednicki interface koji bi sve kontrolere tjerao na nepotrebne metode.
Svaki kontroler ima samo metode koje mu trebaju.

Dependency Inversion Principle

Modeli i kontroleri ne stvaraju sami vezu na bazu.
Veza na bazu se stvara u index.php i prosljedjuje dalje kroz konstruktore.


Upute za postavljanje

Kopirati projekt u XAMPP htdocs mapu.
Pokrenuti Apache i MySQL u XAMPP Control Panelu.
Otvoriti phpMyAdmin.
Kreirati bazu podataka pod nazivom: meteohr
Uvesti SQL export baze meteohr.sql.
Otvoriti aplikaciju u browseru: http://localhost/MeteoHR/index.php


Testiranje

Projekt sadrzi dva testa u mapi: tests/
To su GradTest.php i FakeGradTest.php

Pokretanje testova u XAMPP okruzenju:

cd C:\xampp\htdocs\MeteoHR
C:\xampp\php\php.exe tests/GradTest.php
C:\xampp\php\php.exe tests/FakeGradTest.php

GradTest.php
Testira model Grad i provjerava vraca li metoda dohvatiSve() niz podataka.

FakeGradTest.php
Koristi laznu klasu FakeGrad i testira rad bez spajanja na stvarnu bazu.

REST API metode testirane su pomocu browsera i Thunder Clienta.

Testirane su metode za:

- gradove
- temperature zraka
- trenutne temperature
- temperature mora
- upozorenja
- dohvat podataka s MeteoHR izvora


Primjeri koristenja

Dohvat svih gradova:
http://localhost/MeteoHR/index.php/gradovi

Dodavanje grada:
http://localhost/MeteoHR/index.php/gradovi

Dohvat trenutnih temperatura zraka:
http://localhost/MeteoHR/index.php/trenutne-temperature

Dohvat povijesnih temperatura za jedan grad:
http://localhost/MeteoHR/index.php/temperature-zraka/1

Dohvat temperatura mora:
http://localhost/MeteoHR/index.php/temperature-mora

Dohvat upozorenja:
http://localhost/MeteoHR/index.php/upozorenja

Dohvat i spremanje podataka s MeteoHR izvora:
http://localhost/MeteoHR/index.php/dohvati-podatke


Napomena

Podaci se ne prikazuju direktno korisniku iz vanjskog MeteoHR izvora.

Prvo se dohvat podataka sprema u bazu podataka, a zatim se podaci prikazuju kroz REST API metode u JSON formatu.

Na taj nacin aplikacija cuva povijesne podatke i omogucuje prikaz trenutnih i prethodno spremljenih vrijednosti.

Ako se obrisu svi gradovi iz baze, aplikacija ih nece automatski vratiti iz koda.
Pocetni gradovi su pocetni podaci u bazi i nalaze se u SQL exportu.
