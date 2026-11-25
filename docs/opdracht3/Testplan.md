# Testplan - Opdracht 03: Wijzigen Leverancier

## 1. Algemene gegevens
- **Opleiding:** Software Development (IO-SD-2509AB)
- **Vak:** Backend Development (BE-opdracht 03)
- **Datum:** 25-11-2026
- **Auteur:** Student

---

## 2. Inleiding en Doel
Het doel van dit testplan is het verifiëren en valideren van User Story 1 van BE-opdracht 03:
**"Als manager wil ik leveranciergegevens kunnen wijzigen, zodat ik alle leveranciergegevens up-to-date kan houden."**

De scope omvat:
- Server-side paginering op het overzichtsscherm (maximaal 4 records per pagina)
- Tonen van leverancier- en adresgegevens (Wireframe-03)
- Wijzigen van gegevens via het wijzigingsformulier (Wireframe-04)
- Scenario 01: Succesvol doorvoeren van wijzigingen (Astra Sweets)
- Scenario 02: Afhandelen van een technische storing (De Bron)
- Unit-tests voor service-methoden

---

## 3. Testomgeving
- **Framework:** Laravel 11 / PHP 8.4
- **Testframework:** Pest / PHPUnit
- **Database:** MySQL 8.0 (productie) & SQLite in-memory (geautomatiseerde testsuite)
- **Browser:** Google Chrome / Chromium

---

## 4. Testgevallen (Test Cases)

| Test ID | Omschrijving | Pre-conditie | Input / Actie | Verwacht Resultaat |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Overzicht leveranciers met paginering (Wireframe-02) | Ingelogd als manager | Navigeer naar `/wijzigen-leveranciers` | Max 4 leveranciers getoond op pagina 1; pagineringlinks aanwezig; leverancier 5 en 6 zichtbaar op pagina 2 |
| **TC-02** | Leverancier Details scherm (Wireframe-03) | Op overzichtspagina | Klik op pen-icoon bij leverancier Astra Sweets (Id 2) | Scherm toont alle velden (Naam, Contactpersoon, Leveranciernummer, Mobiel, Straatnaam, Huisnummer, Postcode, Stad) en knoppen Wijzig, Terug, Home |
| **TC-03** | Wijzig leveranciergegevens scherm (Wireframe-04) | Op detailscherm Astra Sweets | Klik op knop "Wijzig" | Formulier toont invoervelden gevuld met huidige waarden en knoppen Sla op, Terug, Home |
| **TC-04** | Scenario 01: Wijziging opslaan (Astra Sweets) | Op formulier Astra Sweets | Wijzig Mobiel in `06-39398825`, Straatnaam in `Den Dolderlaan`, klik "Sla op" | Melding "De wijzigingen zijn doorgevoerd" verschijnt; na 3 seconden automatisch doorgestuurd naar Leverancier Details; database bevat nieuwe waarden |
| **TC-05** | Scenario 02: Technische storing (De Bron) | Op formulier De Bron (Id 5) | Wijzig Mobiel in `06-39398825`, klik "Sla op" | Melding "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"; na 3 seconden doorgestuurd naar Details; gegevens NIET gewijzigd |
| **TC-06** | Validatie: Verplichte velden | Op wijzigingsformulier | Maak velden leeg en klik "Sla op" | Validatiefouten getoond per veld; formulier niet verzonden |
| **TC-07** | Unit-test: Postcode validatie | - | Aanroep `isValidDutchPostcode()` met geldige en ongeldige waarden | Retourneert true voor '1067RC', '1045 CB'; false voor '145XC', '0123AB' |
| **TC-08** | Unit-test: Telefoonnummer formattering | - | Aanroep `formatDutchPhoneNumber()` | '0639398825' en '+31639398825' geformatteerd naar '06-39398825' |
