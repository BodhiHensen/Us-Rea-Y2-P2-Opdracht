-- ==================================================================================
-- STORED PROCEDURES (Opdracht 03: Wijzigen leveranciergegevens en overzicht)
-- ==================================================================================

USE `laravel`;

-- Step: 01
-- Goal: Stored Procedure sp_GetLeveranciersOverzichtPaginated
-- Selecteert leveranciers met server-side pagination (limit & offset)
-- **********************************************************************************
DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzichtPaginated;

DELIMITER $$
CREATE PROCEDURE sp_GetLeveranciersOverzichtPaginated(
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT 
        L.Id,
        L.Naam,
        L.ContactPersoon,
        L.LeverancierNummer,
        L.Mobiel
    FROM Leverancier L
    ORDER BY L.Id ASC
    LIMIT p_Limit OFFSET p_Offset;
END $$
DELIMITER ;


-- Step: 02
-- Goal: Stored Procedure sp_GetLeverancierDetailsById
-- Haalt alle velden van Leverancier + Contact op
-- **********************************************************************************
DROP PROCEDURE IF EXISTS sp_GetLeverancierDetailsById;

DELIMITER $$
CREATE PROCEDURE sp_GetLeverancierDetailsById(
    IN p_LeverancierId SMALLINT
)
BEGIN
    SELECT 
        L.Id AS LeverancierId,
        L.Naam,
        L.ContactPersoon,
        L.LeverancierNummer,
        L.Mobiel,
        L.ContactId,
        C.Straat,
        C.Huisnummer,
        C.Postcode,
        C.Stad
    FROM Leverancier L
    LEFT JOIN Contact C ON L.ContactId = C.Id
    WHERE L.Id = p_LeverancierId;
END $$
DELIMITER ;


-- Step: 03
-- Goal: Stored Procedure sp_UpdateLeverancierEnContact
-- Wijzigt Leverancier en bijbehorende Contact gegevens
-- **********************************************************************************
DROP PROCEDURE IF EXISTS sp_UpdateLeverancierEnContact;

DELIMITER $$
CREATE PROCEDURE sp_UpdateLeverancierEnContact(
    IN p_LeverancierId SMALLINT,
    IN p_Naam VARCHAR(50),
    IN p_ContactPersoon VARCHAR(50),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(15),
    IN p_Straat VARCHAR(60),
    IN p_Huisnummer SMALLINT,
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(60)
)
BEGIN
    DECLARE v_ContactId SMALLINT;

    -- Haal ContactId op
    SELECT ContactId INTO v_ContactId
    FROM Leverancier
    WHERE Id = p_LeverancierId;

    -- Update Leverancier
    UPDATE Leverancier
    SET 
        Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel,
        DatumGewijzigd = SYSDATE(6)
    WHERE Id = p_LeverancierId;

    -- Update Contact indien aanwezig
    IF v_ContactId IS NOT NULL THEN
        UPDATE Contact
        SET 
            Straat = p_Straat,
            Huisnummer = p_Huisnummer,
            Postcode = p_Postcode,
            Stad = p_Stad,
            DatumGewijzigd = SYSDATE(6)
        WHERE Id = v_ContactId;
    END IF;
END $$
DELIMITER ;
