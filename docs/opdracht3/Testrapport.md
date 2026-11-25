# Testrapport - Opdracht 03: Wijzigen Leverancier

## 1. Algemene gegevens
- **Opleiding:** Software Development (IO-SD-2509AB)
- **Vak:** Backend Development (BE-opdracht 03)
- **Datum:** 25-11-2026
- **Getest door:** Student / Geautomatiseerde Pest testsuite
- **Status:** Succesvol (Alle tests geslaagd)

---

## 2. Testresultaten Overzicht

| Test Suite | Aantal Tests | Geslaagd | Gefaald | Aantal Asserties | Duur |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Feature Tests (Opdracht 03)** | 5 | 5 | 0 | 38 | ~1.2s |
| **Unit Tests (Opdracht 03)** | 2 | 2 | 0 | 12 | ~0.1s |
| **Bestaande Suites (Opdracht 01 & 02 & Auth)** | 35 | 35 | 0 | 154 | ~5.0s |
| **Totaal over de gehele applicatie** | **42** | **42** | **0** | **204** | **~6.2s** |

---

## 3. Detailresultaten per Testgeval (conform Testplan)

### TC-01: Overzicht leveranciers met paginering (Wireframe-02)
- **Status:** PASSED
- **Bevindingen:**
  - Route `/wijzigen-leveranciers` toont maximaal 4 records per pagina (`Venco`, `Astra Sweets`, `Haribo`, `Basset`).
  - Pagina 2 (`?page=2`) toont leverancier 5 en 6 (`De Bron` en `Quality Street`).
  - Server-side paginering links zijn correct aanwezig en functioneel.
  - Pen-icoon aanwezig in een afgebakende knop (`rounded-lg`, border, hover-effect).

### TC-02: Leverancier Details scherm (Wireframe-03)
- **Status:** PASSED
- **Bevindingen:**
  - Route `/wijzigen-leveranciers/2` (Astra Sweets) toont alle 8 vereiste velden:
    - Naam: Astra Sweets
    - Contactpersoon: Jasper del Monte
    - Leveranciernummer: L1029284315
    - Mobiel: 06-39398734
    - Straatnaam: Den Dolderpad
    - Huisnummer: 2
    - Postcode: 1067RC
    - Stad: Utrecht
  - Knoppen `Wijzig`, `Terug` en `Home` aanwezig en juist gepositioneerd.

### TC-03: Wijzig leveranciergegevens scherm (Wireframe-04)
- **Status:** PASSED
- **Bevindingen:**
  - Formulier toont alle invoervelden met de huidige database-waarden als initiële waarde.
  - Knoppen `Sla op`, `Terug` en `Home` zijn aanwezig.

### TC-04: Scenario 01 - Wijziging opslaan (Astra Sweets)
- **Status:** PASSED
- **Bevindingen:**
  - Mobiel gewijzigd naar `06-39398825` en Straatnaam naar `Den Dolderlaan`.
  - Klikken op "Sla op" toont direct het feedbackscherm met de melding: `"De wijzigingen zijn doorgevoerd"`.
  - De teller telt af vanaf 3 seconden en stuurt de gebruiker automatisch door naar de pagina Leverancier Details.
  - Database-verificatie bevestigt dat zowel de tabel `Leverancier` als de tabel `Contact` zijn bijgewerkt en `DatumGewijzigd` is geüpdatet.

### TC-05: Scenario 02 - Technische storing (De Bron)
- **Status:** PASSED
- **Bevindingen:**
  - Bij leverancier De Bron (Id 5) Mobiel gewijzigd naar `06-39398825`.
  - Na klikken op "Sla op" verschijnt de foutmelding:
    `"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"`.
  - Na 3 seconden wordt de gebruiker teruggestuurd naar de details van De Bron.
  - Database-verificatie toont aan dat de gegevens NIET zijn overschreven.

### TC-06: Validatie & Beveiliging
- **Status:** PASSED
- **Bevindingen:**
  - Lege of te lange invoer wordt direct tegengehouden door Laravel Request validation met duidelijke foutmeldingen onder de betreffende invoervelden.
  - CSRF-bescherming (`@csrf`) en HTTP method spoofing (`@method('PUT')`) zijn actief.

### TC-07: Unit-test - Postcode validatie
- **Status:** PASSED
- **Bevindingen:**
  - `LeverancierService::isValidDutchPostcode()` valideert correct Nederlandse 4-cijferige en 2-letterige postcodes met of zonder spatie.

### TC-08: Unit-test - Telefoonnummer formattering
- **Status:** PASSED
- **Bevindingen:**
  - `LeverancierService::formatDutchPhoneNumber()` normaliseert 10-cijferige mobiele nummers en nummers met landcode `+31` consistent naar het formaat `06-xxxxxxxx`.

---

## 4. Conclusie
Alle testgevallen en scenario's van User Story 1 (Scenario 01 & Scenario 02), paginering, wireframe-vereisten en unit-tests voldoen 100% aan de specificaties van BE-opdracht 03.
