# Demo Script - Klantenbeheer Applicatie (2-3 minuten)

## Inleiding (30 seconden)
Goedemorgen/middag. Ik heb een klantenbeheerapplicatie gemaakt met PHP en MySQL. Dit is een webinterface waarmee je contactgegevens kunt toevoegen, zoeken, bewerken en verwijderen. Daarmee laat ik de volledige CRUD-functionaliteit zien.

## Demo 1: Overzichtspagina (30 seconden)
*[Toon index.php in de browser]*

Dit is de startpagina. Je ziet een tabel met alle opgeslagen contacten. Hier kan je zoeken op naam of stad. In de tabel staan onder andere naam, adres, postcode, stad, e-mail en telefoon. Rechts staan de knoppen om te bewerken of te verwijderen.

## Demo 2: Nieuw contact toevoegen (45 seconden)
*[Klik op "Gebruiker toevoegen" / create.php]*

Dit formulier is opgebouwd met standaard HTML en Bootstrap-styling. Alle velden zijn verplicht behalve telefoonnummer; dat is bewust optioneel omdat niet alle gegevens noodzakelijk zijn.

*[Vul testdata in: voornaam, achternaam, straat, huisnummer, postcode, stad, e-mail]*

De postcode moet het formaat 1234AB hebben; dat controleert PHP. Ook het e-mailadres wordt server-side gevalideerd. Dat is belangrijk, omdat je server-side controle niet eenvoudig kunt omzeilen.

*[Klik op Opslaan]*

Succes. De nieuwe gebruiker staat nu in de tabel.

## Demo 3: Bewerken (30 seconden)
*[Klik op Bewerken bij het zojuist gemaakte contact]*

Dit is dezelfde vorm, maar nu voorgevuld met de huidige gegevens. Ik wijzig bijvoorbeeld het telefoonnummer.

*[Wijzig een veld en klik op Opslaan]*

Eerst wordt gecontroleerd of de invoer geldig is. Daarna wordt de UPDATE-query uitgevoerd en zie je de bijgewerkte gegevens terug in de tabel.

## Demo 4: Verwijderen (30 seconden)
*[Klik op Verwijderen]*

Hier vraag ik eerst bevestiging. Je ziet de melding dat verwijderen niet ongedaan kan worden gemaakt. Dat is belangrijk om per ongeluk wissen te voorkomen.

*[Klik op Ja, verwijderen]*

Weg!

## Technische Details (1 minuut)
Waarom heb ik het zo gemaakt?

**Beveiliging:**
- Prepared statements: alle databasequeries gebruiken placeholders zoals `:id` en `:email`. Daardoor is SQL-injection veel moeilijker.
- CSRF-tokens: elk formulier bevat een token dat in PHP wordt gegenereerd. Zonder geldig token wordt de actie geblokkeerd.
- Server-side validatie: invoer wordt op de server gecontroleerd, niet alleen in JavaScript. Dat is betrouwbaarder.

**AVG/Privacy:**
- Telefoonnummer is optioneel, dus er worden niet meer gegevens gevraagd dan nodig.
- Er worden alleen contactgegevens opgeslagen die relevant zijn voor klantenbeheer.
- E-mail is uniek in de database, zodat dubbele gebruikers worden voorkomen.

**Code:**
- `db.php` bevat de databaseverbinding en de CSRF-hulpfuncties.
- Elk CRUD-onderdeel heeft een eigen bestand: `create.php`, `index.php`, `edit.php` en `delete.php`.
- `theme.css` bevat de eigen styling voor de applicatie.

## Afsluiting (30 seconden)
De applicatie voldoet aan de module-eisen: alle CRUD-functies werken, de beveiliging is getest en de interface is overzichtelijk. In het testverslag heb ik tien testgevallen uitgevoerd en die zijn allemaal geslaagd.

Potentiële verbeteringen:
- Paginering als er veel contacten zijn.
- Extra zoekfilters toevoegen.
- Een bevestigingsvenster voor verwijderen verder uitwerken.

Dank je wel!

---

## Tips voor presentatie
- Praat kalm en duidelijk.
- Wijs op het scherm terwijl je iets uitlegt.
- Voer de demo eerst een keer helemaal door zonder te typen, zodat alles soepel loopt.
- Laat zien dat je de keuzes in de code begrijpt, vooral validatie, beveiliging en databasegebruik.
