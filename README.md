# Klantenbeheer - PHP & MySQL

## Over dit project
Voor deze opdracht heb ik een klantenbeheersysteem gemaakt met PHP, MySQL en Bootstrap.
In de webinterface kun je gebruikers toevoegen, bekijken, aanpassen en verwijderen (CRUD).

De applicatie is bedoeld om klantgegevens overzichtelijk te beheren zonder dat je direct in de database hoeft te werken.

## Functies
- Gebruiker toevoegen
- Gebruikerslijst bekijken
- Gebruiker bewerken
- Gebruiker verwijderen
- Zoeken op naam of stad
- Duidelijke feedback na create, update en delete

## Technieken
- PHP (form handling, validatie, includes, sessions)
- MySQL (SELECT, INSERT, UPDATE, DELETE)
- Prepared statements (bescherming tegen SQL-injection)
- CSRF-token controle op formulieren
- Bootstrap 5 voor vormgeving en dataweergave

## Projectstructuur
- `index.php` - overzichtspagina (Read + zoeken)
- `create.php` - gebruiker toevoegen (Create)
- `edit.php` - gebruiker aanpassen (Update)
- `delete.php` - gebruiker verwijderen (Delete)
- `db.php` - databaseverbinding + CSRF-functies
- `assets/theme.css` - kleurthema/styling
- `uploads/` - afbeelding/logo

## Installatie
1. Zet de map in `c:\xampp\htdocs\adresboek`.
2. Start Apache en MySQL in XAMPP.
3. Maak database `adresboek` aan in phpMyAdmin.
4. Maak de tabel `users` aan met onderstaande SQL.
5. Controleer of `db.php` de juiste databasegegevens bevat.
6. Open in browser: `http://localhost/adresboek/index.php`.

## SQL (tabel users)
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    street VARCHAR(150) NOT NULL,
    house_number VARCHAR(10) NOT NULL,
    postal_code VARCHAR(7) NOT NULL,
    city VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL
);
```

## Beveiliging en AVG
- Invoer wordt gevalideerd op de server.
- Database-acties gebruiken prepared statements.
- Formulieren zijn beveiligd met CSRF-token.
- Alleen noodzakelijke gegevens worden gevraagd; telefoonnummer is optioneel.

## Bekende verbeterpunten
- Extra paginering toevoegen bij veel records.
- Bevestiging met modal bij verwijderen.
- Eventueel profielafbeelding per gebruiker toevoegen.

## Auteur
Naam: Nadeem
Klas: IHO25S1B
Datum: 30 maart 2026
