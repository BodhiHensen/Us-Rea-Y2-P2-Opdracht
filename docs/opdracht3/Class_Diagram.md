# Class-Diagram (Klasse-diagram) - Opdracht 03: Wijzigen Leverancier

Het onderstaande UML class-diagram visualiseert de architectuur van de applicatie voor Opdracht 03, inclusief MVC-framework controllers, models, relations, stored procedures en OOP service layer.

```mermaid
classDiagram
    class WijzigenLeverancierController {
        -LeverancierService leverancierService
        +index(Request request) View
        +show(int id) View
        +edit(int id) View
        +update(Request request, int id) View
    }

    class LeverancierService {
        -PDO pdo
        +getLeveranciersPaginated(int page, int perPage) LengthAwarePaginator
        +getLeverancierDetails(int leverancierId) object
        +updateLeverancierDetails(int leverancierId, array data) bool
        +isValidDutchPostcode(string postcode) bool
        +formatDutchPhoneNumber(string phone) string
    }

    class Leverancier {
        +int Id
        +string Naam
        +string ContactPersoon
        +string LeverancierNummer
        +string Mobiel
        +int ContactId
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +contact() BelongsTo
        +productPerLeverancier() HasMany
        +producten() BelongsToMany
    }

    class Contact {
        +int Id
        +string Straat
        +int Huisnummer
        +string Postcode
        +string Stad
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +leverancier() HasOne
    }

    class Product {
        +int Id
        +string Naam
        +string Barcode
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +magazijn() HasOne
        +leveranciers() BelongsToMany
        +allergenen() BelongsToMany
    }

    class Magazijn {
        +int Id
        +int ProductId
        +decimal VerpakkingsEenheid
        +int AantalAanwezig
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +product() BelongsTo
    }

    class Allergeen {
        +int Id
        +string Naam
        +string Omschrijving
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +producten() BelongsToMany
    }

    class ProductPerLeverancier {
        +int Id
        +int LeverancierId
        +int ProductId
        +date DatumLevering
        +int Aantal
        +date DatumEerstVolgendeLevering
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +leverancier() BelongsTo
        +product() BelongsTo
    }

    class ProductPerAllergeen {
        +int Id
        +int ProductId
        +int AllergeenId
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +product() BelongsTo
        +allergeen() BelongsTo
    }

    WijzigenLeverancierController --> LeverancierService : uses
    LeverancierService --> Leverancier : queries / updates
    LeverancierService --> Contact : queries / updates
    Leverancier "1" --> "1" Contact : belongsTo / hasOne
    Leverancier "1" --> "0..*" ProductPerLeverancier : hasMany
    Product "1" --> "0..*" ProductPerLeverancier : hasMany
    Product "1" --> "0..1" Magazijn : hasOne
    Product "1" --> "0..*" ProductPerAllergeen : hasMany
    Allergeen "1" --> "0..*" ProductPerAllergeen : hasMany
```
