-- ==================================================================================
-- STORED PROCEDURES (Opdracht 04: Overzicht Allergenen & Leverancier Gegevens)
-- ==================================================================================

USE `laravel`;

DROP PROCEDURE IF EXISTS sp_GetAllergenenOverzichtPaginated;

DELIMITER $$
CREATE PROCEDURE sp_GetAllergenenOverzichtPaginated(
    IN p_AllergeenId SMALLINT,
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT 
        P.Id AS ProductId,
        P.Naam AS NaamProduct,
        A.Naam AS NaamAllergeen,
        A.Omschrijving,
        M.AantalAanwezig
    FROM ProductPerAllergeen PPA
    INNER JOIN Product P ON PPA.ProductId = P.Id
    INNER JOIN Allergeen A ON PPA.AllergeenId = A.Id
    LEFT JOIN Magazijn M ON P.Id = M.ProductId
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR A.Id = p_AllergeenId)
    ORDER BY P.Naam ASC, A.Naam ASC
    LIMIT p_Limit OFFSET p_Offset;
END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeverancierGegevensByProductId;

DELIMITER $$
CREATE PROCEDURE sp_GetLeverancierGegevensByProductId(
    IN p_ProductId SMALLINT
)
BEGIN
    SELECT DISTINCT
        L.Id AS LeverancierId,
        L.Naam AS NaamLeverancier,
        L.ContactPersoon,
        L.Mobiel,
        L.ContactId,
        C.Stad,
        C.Straat,
        C.Huisnummer
    FROM ProductPerLeverancier PPL
    INNER JOIN Leverancier L ON PPL.LeverancierId = L.Id
    LEFT JOIN Contact C ON L.ContactId = C.Id
    WHERE PPL.ProductId = p_ProductId
    LIMIT 1;
END $$
DELIMITER ;
