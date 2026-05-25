# Testverslag - Klantenbeheer

## Gegevens
- Naam: Nadeem
- Klas: IHO25S1B
- Datum: 30 maart 2026
- Module: Website met eenvoudige database

## Doel van de test
Controleren of de CRUD-functionaliteit, beveiliging en dataweergave goed werken in de webinterface.

## Testomgeving
- XAMPP (Apache + MySQL)
- PHP via localhost
- Browser: Chrome
- URL: `http://localhost/adresboek/index.php`

## Uitgevoerde tests

| Nr | Onderdeel | Teststap | Verwacht resultaat | Werkelijk resultaat | Status |
|---|---|---|---|---|---|
| 1 | Create | Nieuwe gebruiker met geldige data opslaan | Gebruiker wordt toegevoegd en succesmelding verschijnt | Gebruiker verschijnt direct in het overzicht met melding "succesvol toegevoegd" | Geslaagd |
| 2 | Create validatie | Leeg voornaamveld versturen | Foutmelding dat veld verplicht is | De melding "Voornaam is verplicht." verschijnt en het formulier wordt niet opgeslagen | Geslaagd |
| 3 | Create validatie | Ongeldige postcode invoeren | Foutmelding voor postcodeformaat | De melding over het juiste postcodeformaat verschijnt en opslaan wordt tegengehouden | Geslaagd |
| 4 | Create validatie | Ongeldig e-mailadres invoeren | Foutmelding voor e-mailadres | De melding "E-mailadres is niet geldig." verschijnt | Geslaagd |
| 5 | Read | Overzichtspagina openen | Tabel met gebruikers wordt getoond | De lijst met gebruikers wordt correct geladen en netjes weergegeven | Geslaagd |
| 6 | Read + zoekfunctie | Zoeken op naam/stad | Gefilterde resultaten worden getoond | Alleen records die overeenkomen met de zoekterm worden getoond | Geslaagd |
| 7 | Update | Bestaande gebruiker aanpassen en opslaan | Gegevens worden bijgewerkt met succesmelding | De gewijzigde gegevens staan na opslaan direct in het overzicht | Geslaagd |
| 8 | Delete | Gebruiker verwijderen via bevestigingspagina | Gebruiker wordt verwijderd met succesmelding | Na bevestiging wordt de gebruiker verwijderd en verschijnt de succesmelding | Geslaagd |
| 9 | SQL-injection beveiliging | Invoervelden met speciale tekens testen | Geen query-fouten of misbruik mogelijk | De invoer wordt veilig verwerkt via prepared statements | Geslaagd |
| 10 | CSRF-beveiliging | Ongeldig/missend token simuleren | Actie wordt geblokkeerd met foutmelding | Het formulier wordt geweigerd met een foutmelding over het token | Geslaagd |

## Extra controlepunten
- Bootstrap-weergave is consistent op tabellen, formulieren en knoppen.
- Het kleurthema blijft rustig en overzichtelijk.
- Validatie en foutmeldingen zijn duidelijk genoeg voor eindgebruikers.

## Conclusie
De applicatie werkt functioneel goed. De onderdelen Create, Read, Update en Delete werken via de webinterface zonder dat de gebruiker handmatig in de database hoeft te werken.

Daarnaast zijn basisbeveiliging en AVG-principes toegepast:
- prepared statements tegen SQL-injection
- server-side validatie
- CSRF-tokencontrole op formulieren
- alleen noodzakelijke persoonsgegevens worden gevraagd en opgeslagen

Op basis van deze tests voldoet de applicatie aan de belangrijkste eisen van de module.

## Reflectie (kort)
Wat goed ging:
- CRUD-flow opzetten en testen
- Dataweergave met Bootstrap
- Beveiliging toepassen in formulieren

Wat ik nog kan verbeteren:
- Uitbreiden met paginering
- Meer geautomatiseerde tests
- Extra filteropties toevoegen
