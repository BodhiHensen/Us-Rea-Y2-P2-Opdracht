# Database Specificatie Tabel - Magazijn Jamin (Opdracht 03)

## 1. Product (Stamtabel)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van het product |
| `Naam` | VARCHAR(50) | Nee | - | - | Naam van het product |
| `Barcode` | VARCHAR(20) | Nee | - | - | Unieke barcode van het product |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 2. Allergeen (Stamtabel)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van het allergeen |
| `Naam` | VARCHAR(50) | Nee | - | - | Naam van de allergeen stof |
| `Omschrijving` | VARCHAR(255) | Nee | - | - | Beschrijving van het allergeen effect |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 3. Contact (Stamtabel - Opdracht 03)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van contact/adres record |
| `Straat` | VARCHAR(60) | Nee | - | - | Straatnaam van de leverancier |
| `Huisnummer` | SMALLINT UNSIGNED | Nee | - | - | Huisnummer |
| `Postcode` | VARCHAR(10) | Nee | - | - | Postcode van het adres |
| `Stad` | VARCHAR(60) | Nee | - | - | Vestigingsplaats / stad van de leverancier |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 4. Leverancier (Stamtabel - met FK ContactId)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van de leverancier |
| `Naam` | VARCHAR(50) | Nee | - | - | Bedrijfsnaam leverancier |
| `ContactPersoon` | VARCHAR(50) | Nee | - | - | Naam contactpersoon |
| `LeverancierNummer` | VARCHAR(20) | Nee | - | - | Uniek leveranciernummer (bijv. L1029384719) |
| `Mobiel` | VARCHAR(15) | Nee | - | - | Mobiel telefoonnummer |
| `ContactId` | SMALLINT UNSIGNED | Nee | - | FK -> `Contact(Id)` | Koppeling naar Contact/Adres |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 5. Magazijn (Koppeltabel)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van voorraadrecord |
| `ProductId` | SMALLINT UNSIGNED | Nee | - | FK -> `Product(Id)` | Koppeling naar Product |
| `VerpakkingsEenheid`| DECIMAL(4,1) | Nee | - | - | Verpakkingseenheid in kilogram |
| `AantalAanwezig` | INT UNSIGNED | Ja | NULL | - | Huidige aantal eenheden op voorraad |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 6. ProductPerAllergeen (Koppeltabel)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van koppeling |
| `ProductId` | SMALLINT UNSIGNED | Nee | - | FK -> `Product(Id)` | Koppeling naar Product |
| `AllergeenId` | SMALLINT UNSIGNED | Nee | - | FK -> `Allergeen(Id)` | Koppeling naar Allergeen |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |

---

## 7. ProductPerLeverancier (Koppeltabel)
| Veldnaam | Datatype | Nullable | Default | Sleutel | Omschrijving |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Id` | SMALLINT UNSIGNED | Nee | AUTO_INCREMENT | PK | Unieke identificatie van levering |
| `LeverancierId` | SMALLINT UNSIGNED | Nee | - | FK -> `Leverancier(Id)` | Koppeling naar Leverancier |
| `ProductId` | SMALLINT UNSIGNED | Nee | - | FK -> `Product(Id)` | Koppeling naar Product |
| `DatumLevering` | DATE | Nee | - | - | Datum van de levering |
| `Aantal` | INT UNSIGNED | Nee | - | - | Geleverd aantal eenheden |
| `DatumEerstVolgendeLevering` | DATE | Ja | NULL | - | Verwachte datum eerstvolgende levering |
| `IsActief` | BIT / BOOLEAN | Nee | 1 | - | Indicatie of record actief is |
| `Opmerking` | VARCHAR(250) | Ja | NULL | - | Eventuele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd aanmaken record |
| `DatumGewijzigd` | DATETIME(6) | Nee | SYSDATE(6) | - | Datum/tijd laatste wijziging |
