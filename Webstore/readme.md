# Music Store - Instrumenten Webshop

## 🎵 Functionaliteit

Dit is een volledig functionele e-commerce website voor muziekinstrumenten, gebouwd met PHP en MySQL.

### Hoofdkenmerken:

- **🛍️ Productcatalogus**: Browse instrumenten met categorieën, zoekfunctie en filtering
- **👤 Gebruikersaccounts**: Registreer, login, en beheer je persoonlijke informatie
- **🛒 Winkelwagen**: Voeg producten toe, update hoeveelheden, verwijder items
- **💳 Checkout**: Volledige bestellingsafrekening met verzendadres en betaalmethode
- **📋 Bestellingsgeschiedenis**: Bekijk je eerdere orders en hun status
- **🔐 Admin Panel**: Beheer producten, bestellingen en gebruikers

## 📋 Database Setup

1. Importeer het SQL-bestand in je MySQL database:
   ```
   mysql -u root music_store < data/db-setup.sql
   ```

2. Of via phpMyAdmin:
   - Maak een database aan genaamd `music_store`
   - Importeer het bestand `data/db-setup.sql`

## 📁 Mapstructuur

```
music-webstore/
├── classes/              # PHP Classes (Db, Product, Cart, User)
├── inc/                  # Includes (header, footer, bootstrap)
├── css/                  # Stylesheets
├── data/                 # Database setup SQL
├── admin/                # Admin panel
├── images/               # Product images
├── uploads/              # User uploads
├── index.php             # Homepage
├── shop.php              # Product listing
├── product.php           # Product detail
├── cart.php              # Shopping cart
├── checkout.php          # Order checkout
├── account.php           # User account
├── login.php             # Login page
├── signup.php            # Registration
├── logout.php            # Logout
└── readme.md             # This file
```

## 🔧 Configuratie

Bewerk `classes/Db.php` om je databasegegevens in te stellen:

```php
private $host = '127.0.0.1';
private $db = 'music_store';
private $user = 'root';
private $pass = '';
```

## 🚀 Aan de slag

1. **Database opzetten**: Importeer `data/db-setup.sql`
2. **Testgegevens toevoegen**: Voeg categorieën en producten toe via het admin panel
3. **Bezoek de website**: Open `index.php` in je browser
4. **Registreer & test**: Maak een account en test de checkout

## 📝 Admin Functies (in ontwikkeling)

- Producten toevoegen/wijzigen/verwijderen
- Categorieën beheren
- Productafbeeldingen uploaden
- Bestellingen beheren
- Gebruikers beheren

## 🔒 Veiligheid

- Wachtwoorden gehasht met bcrypt
- SQL-injectionbeveiliging met prepared statements
- CSRF-tokenbeveiliging
- HTMLspecialchars() voor XSS-bescherming
- Session-gebaseerde authenticatie

## 📧 Contactgegevens

Voor vragen of ondersteuning:
- E-mail: info@musicstore.nl
- Telefoon: +31 (0) 123 456 789
