<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>MeteoHR</title>
</head>
<body>
    <h1>MeteoHR</h1>

    <h2>Opis aplikacije</h2>

    <p>
        Aplikacija koristi MeteoHR/DHMZ XML izvore za dohvat vremenskih podataka.
        Dohvaćeni podaci spremaju se u bazu podataka, a zatim se prikazuju korisniku
        u JSON formatu putem REST API metoda.
    </p>

    <p>
        Aplikacija prati temperature zraka za odabrane gradove, temperature mora
        i vremenska upozorenja.
    </p>

    <p>
        Za temperaturu zraka koristi se polje <strong>naziv</strong> iz tablice
        <strong>gradovi</strong>. Za temperaturu mora koristi se polje
        <strong>morska_postaja</strong>, jer MeteoHR XML za more koristi nazive
        morskih mjernih postaja. Za vremenska upozorenja koristi se polje
        <strong>regija_upozorenja</strong>, jer MeteoHR upozorenja dolaze po širim
        regijama, a ne po pojedinačnim gradovima.
    </p>

    <p>
        Primjer: za grad Rijeku kao morska postaja koristi se Opatija, a za
        Split-Marjan koristi se Split. Ako se želi dodati nova morska postaja,
        ona se unosi kroz CRUD nad gradovima, bez promjene PHP koda.
    </p>

    <p>
        Vremenska upozorenja filtriraju se prema vrijednostima iz polja
        <strong>regija_upozorenja</strong> u tablici <strong>gradovi</strong>.
        Ako se želi dodati nova regija upozorenja, ona se unosi kroz CRUD nad
        gradovima, bez promjene PHP koda.
    </p>

    <h2>MVC arhitektura</h2>

    <p>
        Projekt je izrađen prema MVC arhitekturi.
    </p>

    <ul>
        <li><strong>Model</strong> - klase koje rade s bazom podataka</li>
        <li><strong>View</strong> - prikaz početne stranice i dokumentacije</li>
        <li><strong>Control</strong> - kontroleri koji obrađuju REST zahtjeve</li>
        <li><strong>Util</strong> - pomoćne klase za zahtjeve i dohvat podataka</li>
        <li><strong>AppCore</strong> - glavna klasa koja pokreće odgovarajuću rutu</li>
        <li><strong>routes.inc.php</strong> - konfiguracija REST ruta</li>
    </ul>

    <p>
        Rute su izdvojene u datoteku <strong>routes.inc.php</strong> kako klasa
        <strong>AppCore</strong> ne bi sadržavala veliki if/elseif blok za svaki resurs.
        Time je aplikaciju lakše proširiti novim rutama.
    </p>

    <p>
        Modeli ne stvaraju sami vezu na bazu, nego ju dobivaju kroz konstruktor.
        Time su klase bolje odvojene i lakše za održavanje.
    </p>

    <p>
        Klasa <strong>MeteoDohvat</strong> samo dohvaća i čita XML podatke.
        Popis morskih postaja i regija upozorenja koje se prate čita se iz baze
        preko modela <strong>Grad</strong>, iz polja
        <strong>morska_postaja</strong> i <strong>regija_upozorenja</strong>.
    </p>

    <h2>Dostupni REST resursi</h2>

    <h3>Gradovi</h3>

    <p>
        Resurs <strong>gradovi</strong> služi za administraciju gradova za koje se
        prate temperature zraka. U istom resursu može se upisati i morska postaja
        povezana s gradom te regija upozorenja za filtriranje vremenskih upozorenja.
        Metode POST, PUT i DELETE zahtijevaju autorizaciju.
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Metoda</th>
            <th>URL</th>
            <th>Opis</th>
            <th>Parametri</th>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/gradovi</td>
            <td>Dohvat svih gradova</td>
            <td>Nema</td>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/gradovi/{id}</td>
            <td>Dohvat jednog grada</td>
            <td>id - ID grada</td>
        </tr>
        <tr>
            <td>POST</td>
            <td>/index.php/gradovi</td>
            <td>Dodavanje novog grada</td>
            <td>naziv, morska_postaja, regija_upozorenja, aktivan</td>
        </tr>
        <tr>
            <td>PUT</td>
            <td>/index.php/gradovi/{id}</td>
            <td>Ažuriranje grada</td>
            <td>id, naziv, morska_postaja, regija_upozorenja, aktivan</td>
        </tr>
        <tr>
            <td>DELETE</td>
            <td>/index.php/gradovi/{id}</td>
            <td>Brisanje grada</td>
            <td>id - ID grada</td>
        </tr>
    </table>

    <p>
        Za metode POST, PUT i DELETE potrebno je poslati header:
    </p>

    <pre>Authorization: YOUR_PRIVATE_TOKEN
Content-Type: application/json</pre>

    <p>Primjer JSON bodyja za dodavanje ili ažuriranje grada:</p>

    <pre>{
  "naziv": "Rijeka",
  "morska_postaja": "Opatija",
  "regija_upozorenja": "Riječka regija",
  "aktivan": 1
}</pre>

    <p>
        Polje <strong>morska_postaja</strong> nije obavezno. Ako je prazno,
        za taj grad se neće spremati temperatura mora. Polje
        <strong>regija_upozorenja</strong> nije obavezno. Ako je prazno,
        upozorenja za tu regiju neće se spremati.
    </p>

    <h3>Temperature zraka</h3>

    <p>
        Resursi za temperature zraka prikazuju podatke koji su prethodno dohvaćeni
        s MeteoHR izvora i spremljeni u bazu podataka. Temperatura zraka sprema se
        za aktivne gradove čiji se naziv poklapa s nazivom iz MeteoHR XML-a.
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Metoda</th>
            <th>URL</th>
            <th>Opis</th>
            <th>Parametri</th>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/temperature-zraka</td>
            <td>Dohvat svih spremljenih temperatura zraka</td>
            <td>Nema</td>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/temperature-zraka/{grad_id}</td>
            <td>Dohvat povijesnih temperatura za jedan grad</td>
            <td>grad_id - ID grada</td>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/trenutne-temperature</td>
            <td>Dohvat zadnje spremljene temperature za svaki grad</td>
            <td>Nema</td>
        </tr>
    </table>

    <h3>Temperature mora</h3>

    <p>
        Resurs za temperature mora prikazuje podatke dohvaćene iz MeteoHR XML izvora
        i spremljene u bazu podataka. Kod spremanja se koriste morske postaje koje
        su unesene u tablici <strong>gradovi</strong> u polju
        <strong>morska_postaja</strong>.
    </p>

    <p>
        To znači da se nova morska postaja može dodati kroz POST ili PUT nad
        resursom gradovi, bez promjene PHP koda.
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Metoda</th>
            <th>URL</th>
            <th>Opis</th>
            <th>Parametri</th>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/temperature-mora</td>
            <td>Dohvat spremljenih temperatura mora</td>
            <td>Nema</td>
        </tr>
    </table>

    <h3>Upozorenja</h3>

    <p>
        Resurs za upozorenja prikazuje osnovne podatke o vremenskim upozorenjima
        dohvaćenima iz MeteoHR CAP XML izvora i spremljenima u bazu podataka.
    </p>

    <p>
        Za svako upozorenje spremaju se samo osnovni podaci: područje, događaj i opis.
        Kod spremanja se koriste regije koje su unesene u tablici
        <strong>gradovi</strong> u polju <strong>regija_upozorenja</strong>.
        Broj upozorenja ovisi o aktualnim podacima iz MeteoHR izvora.
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Metoda</th>
            <th>URL</th>
            <th>Opis</th>
            <th>Parametri</th>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/upozorenja</td>
            <td>Dohvat spremljenih vremenskih upozorenja u JSON formatu</td>
            <td>Nema</td>
        </tr>
    </table>

    <h3>Dohvat podataka s MeteoHR izvora</h3>

    <p>
        Ovaj resurs dohvaća podatke s MeteoHR/DHMZ XML izvora i sprema ih u bazu podataka.
        Dohvaćaju se temperature zraka, temperature mora i vremenska upozorenja.
        Temperature zraka spremaju se za aktivne gradove čiji se naziv poklapa
        s MeteoHR XML-om. Temperature mora spremaju se za morske postaje upisane
        u polje <strong>morska_postaja</strong>, a upozorenja se spremaju za
        regije upisane u polje <strong>regija_upozorenja</strong>.
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Metoda</th>
            <th>URL</th>
            <th>Opis</th>
            <th>Parametri</th>
        </tr>
        <tr>
            <td>GET</td>
            <td>/index.php/dohvati-podatke</td>
            <td>Dohvat podataka s MeteoHR izvora i spremanje u bazu</td>
            <td>Nema</td>
        </tr>
    </table>

    <p>
        Ova metoda se može pokretati jednom dnevno. Nakon dohvata, podaci se čitaju iz baze
        putem ostalih REST metoda.
    </p>

    <h2>Tok podataka</h2>

    <pre>
MeteoHR XML izvor
        ↓
MeteoDohvat.class.php
        ↓
MeteoDohvatController.class.php
        ↓
Baza podataka
        ↓
REST API metode
        ↓
JSON odgovor
    </pre>

    <h2>Gradovi u bazi</h2>

    <?php if (empty($gradovi)): ?>
        <p>Nema unesenih gradova.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Naziv</th>
                <th>Morska postaja</th>
                <th>Regija upozorenja</th>
                <th>Status</th>
            </tr>
            <?php foreach ($gradovi as $grad): ?>
                <tr>
                    <td><?php echo htmlspecialchars($grad['naziv']); ?></td>
                    <td>
                        <?php
                        if (isset($grad['morska_postaja']) && $grad['morska_postaja'] != '') {
                            echo htmlspecialchars($grad['morska_postaja']);
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if (isset($grad['regija_upozorenja']) && $grad['regija_upozorenja'] != '') {
                            echo htmlspecialchars($grad['regija_upozorenja']);
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php if ($grad['aktivan'] == 1): ?>
                            aktivan
                        <?php else: ?>
                            neaktivan
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h2>Testiranje</h2>

    <p>
        Projekt sadrži jednostavne testove u mapi <strong>tests</strong>.
    </p>

    <ul>
        <li><strong>GradTest.php</strong> - testira model Grad i metodu dohvatiSve()</li>
        <li><strong>FakeGradTest.php</strong> - koristi lažne podatke bez spajanja na bazu</li>
    </ul>

    <p>Pokretanje testova u XAMPP okruženju:</p>

    <pre>
cd C:\xampp\htdocs\MeteoHR
C:\xampp\php\php.exe tests/GradTest.php
C:\xampp\php\php.exe tests/FakeGradTest.php
    </pre>
</body>
</html>
