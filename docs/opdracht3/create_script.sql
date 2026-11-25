-- Step: 01
-- Goal: Create a new database laravel
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            25-11-2026      Student                     Opdracht 3 - Wijzigen Leverancier & Contact
-- **********************************************************************************/

-- Check if the database exists
DROP DATABASE IF EXISTS `laravel`;

-- Create a new Database
CREATE DATABASE IF NOT EXISTS `laravel`;

-- Use database laravel
USE `laravel`;


-- ==================================================================================
-- STAMTABELLEN (Tabellen met alleen een Primary Key + extra kolommen)
-- ==================================================================================

-- Step: 02
-- Goal: Create table Product
-- **********************************************************************************
DROP TABLE IF EXISTS Product;

CREATE TABLE IF NOT EXISTS Product
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(50)                     NOT NULL
   ,Barcode             VARCHAR(20)                     NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Product_Id   PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;


-- Step: 03
-- Goal: Fill table Product with data
-- **********************************************************************************
INSERT INTO Product
(
     Naam
    ,Barcode
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     ('Mintnopjes', '8719587231278', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Schoolkrijt', '8719587326713', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Honingdrop', '8719587327836', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Zure Beren', '8719587321441', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Cola Flesjes', '8719587321237', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Turtles', '8719587322245', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Witte Muizen', '8719587328256', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Reuzen Slangen', '8719587325641', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Zoute Rijen', '8719587322739', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Winegums', '8719587327527', 0, 'Wordt niet meer geproduceerd', SYSDATE(6), SYSDATE(6))
    ,('Drop Munten', '8719587322345', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Kruis Drop', '8719587322265', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Zoute Ruitjes', '8719587323256', 1, NULL, SYSDATE(6), SYSDATE(6));


-- Step: 04
-- Goal: Create table Allergeen
-- **********************************************************************************
DROP TABLE IF EXISTS Allergeen;

CREATE TABLE IF NOT EXISTS Allergeen
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(50)                     NOT NULL
   ,Omschrijving        VARCHAR(255)                    NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Allergeen_Id   PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;


-- Step: 05
-- Goal: Fill table Allergeen with data
-- **********************************************************************************
INSERT INTO Allergeen
(
     Naam
    ,Omschrijving
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     ('Gluten', 'Dit product bevat gluten', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Gelatine', 'Dit product bevat gelatine', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Lactose', 'Dit product bevat lactose', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Soja', 'Dit product bevat soja', 1, NULL, SYSDATE(6), SYSDATE(6));


-- Step: 06
-- Goal: Create table Contact (Opdracht 03)
-- **********************************************************************************
DROP TABLE IF EXISTS Contact;

CREATE TABLE IF NOT EXISTS Contact
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Straat              VARCHAR(60)                     NOT NULL
   ,Huisnummer          SMALLINT        UNSIGNED        NOT NULL
   ,Postcode            VARCHAR(10)                     NOT NULL
   ,Stad                VARCHAR(60)                     NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Contact_Id   PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;


-- Step: 07
-- Goal: Fill table Contact with data
-- **********************************************************************************
INSERT INTO Contact
(
     Straat
    ,Huisnummer
    ,Postcode
    ,Stad
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     ('Van Gilslaan', 34, '1045CB', 'Hilvarenbeek', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Den Dolderpad', 2, '1067RC', 'Utrecht', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Fredo Raalteweg', 257, '1236OP', 'Nijmegen', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Bertrand Russellhof', 21, '2034AP', 'Den Haag', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Leon van Bonstraat', 213, '145XC', 'Lunteren', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Bea van Lingenlaan', 234, '2197FG', 'Sint Pancras', 1, NULL, SYSDATE(6), SYSDATE(6));


-- Step: 08
-- Goal: Create table Leverancier (Met ContactId FK)
-- **********************************************************************************
DROP TABLE IF EXISTS Leverancier;

CREATE TABLE IF NOT EXISTS Leverancier
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(50)                     NOT NULL
   ,ContactPersoon      VARCHAR(50)                     NOT NULL
   ,LeverancierNummer   VARCHAR(20)                     NOT NULL
   ,Mobiel              VARCHAR(15)                     NOT NULL
   ,ContactId           SMALLINT        UNSIGNED        NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Leverancier_Id           PRIMARY KEY CLUSTERED(Id)
   ,CONSTRAINT      FK_Leverancier_Contact_Id   FOREIGN KEY (ContactId) REFERENCES Contact(Id)
) ENGINE=InnoDB;


-- Step: 09
-- Goal: Fill table Leverancier with data
-- **********************************************************************************
INSERT INTO Leverancier
(
     Naam
    ,ContactPersoon
    ,LeverancierNummer
    ,Mobiel
    ,ContactId
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     ('Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,('Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6, 1, NULL, SYSDATE(6), SYSDATE(6));


-- ==================================================================================
-- KOPPELTABELLEN (Tabellen met PK + Foreign Keys)
-- ==================================================================================

-- Step: 10
-- Goal: Create table Magazijn
-- **********************************************************************************
DROP TABLE IF EXISTS Magazijn;

CREATE TABLE IF NOT EXISTS Magazijn
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,ProductId           SMALLINT        UNSIGNED        NOT NULL
   ,VerpakkingsEenheid  DECIMAL(4,1)                    NOT NULL
   ,AantalAanwezig      INT             UNSIGNED            NULL    DEFAULT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Magazijn_Id   PRIMARY KEY CLUSTERED(Id)
   ,CONSTRAINT      FK_Magazijn_ProductId_Product_Id  FOREIGN KEY (ProductId) REFERENCES Product(Id)
) ENGINE=InnoDB;


-- Step: 11
-- Goal: Fill table Magazijn with data
-- **********************************************************************************
INSERT INTO Magazijn
(
     ProductId
    ,VerpakkingsEenheid
    ,AantalAanwezig
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     (1, 5.0, 453, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(2, 2.5, 400, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 5.0, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(4, 1.0, 800, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(5, 3.0, 234, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(6, 2.0, 345, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(7, 1.0, 795, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(8, 10.0, 233, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(9, 2.5, 123, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(10, 3.0, NULL, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(11, 2.0, 367, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(12, 1.0, 467, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(13, 5.0, 20, 1, NULL, SYSDATE(6), SYSDATE(6));


-- Step: 12
-- Goal: Create table ProductPerAllergeen
-- **********************************************************************************
DROP TABLE IF EXISTS ProductPerAllergeen;

CREATE TABLE IF NOT EXISTS ProductPerAllergeen
(
    Id                  SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,ProductId           SMALLINT        UNSIGNED        NOT NULL
   ,AllergeenId         SMALLINT        UNSIGNED        NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_ProductPerAllergeen_Id                       PRIMARY KEY CLUSTERED(Id)
   ,CONSTRAINT      FK_ProductPerAllergeen_ProductId_Product_Id     FOREIGN KEY (ProductId) REFERENCES Product(Id)
   ,CONSTRAINT      FK_ProductPerAllergeen_AllergeenId_Allergeen_Id FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id)
) ENGINE=InnoDB;


-- Step: 13
-- Goal: Fill table ProductPerAllergeen with data
-- **********************************************************************************
INSERT INTO ProductPerAllergeen
(
     ProductId
    ,AllergeenId
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     (1, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(1, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(1, 3, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(6, 5, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(9, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(9, 5, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(10, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(12, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(13, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(13, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(13, 5, 1, NULL, SYSDATE(6), SYSDATE(6));


-- Step: 14
-- Goal: Create table ProductPerLeverancier
-- **********************************************************************************
DROP TABLE IF EXISTS ProductPerLeverancier;

CREATE TABLE IF NOT EXISTS ProductPerLeverancier
(
    Id                          SMALLINT        UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,LeverancierId               SMALLINT        UNSIGNED        NOT NULL
   ,ProductId                   SMALLINT        UNSIGNED        NOT NULL
   ,DatumLevering               DATE                            NOT NULL
   ,Aantal                      INT             UNSIGNED        NOT NULL
   ,DatumEerstVolgendeLevering  DATE                                NULL    DEFAULT NULL
   ,IsActief                    BIT                             NOT NULL    DEFAULT 1
   ,Opmerking                   VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt             DateTime(6)                     NOT NULL
   ,DatumGewijzigd              DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_ProductPerLeverancier_Id                            PRIMARY KEY CLUSTERED(Id)
   ,CONSTRAINT      FK_ProductPerLeverancier_LeverancierId_Leverancier_Id  FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id)
   ,CONSTRAINT      FK_ProductPerLeverancier_ProductId_Product_Id          FOREIGN KEY (ProductId) REFERENCES Product(Id)
) ENGINE=InnoDB;


-- Step: 15
-- Goal: Fill table ProductPerLeverancier with data
-- **********************************************************************************
INSERT INTO ProductPerLeverancier
(
     LeverancierId
    ,ProductId
    ,DatumLevering
    ,Aantal
    ,DatumEerstVolgendeLevering
    ,IsActief
    ,Opmerking
    ,DatumAangemaakt
    ,DatumGewijzigd
)
VALUES
     (1, 1, '2023-04-09', 23, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(1, 1, '2023-04-18', 21, '2023-04-25', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(1, 2, '2023-04-09', 12, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(1, 3, '2023-04-10', 11, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(2, 4, '2023-04-14', 16, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(2, 4, '2023-04-21', 23, '2023-04-28', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(2, 5, '2023-04-14', 45, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(2, 6, '2023-04-14', 30, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 7, '2023-04-12', 12, '2023-04-19', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 7, '2023-04-19', 23, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 8, '2023-04-10', 12, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(3, 9, '2023-04-11', 1, '2023-04-18', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(4, 10, '2023-04-16', 24, '2023-04-30', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(5, 11, '2023-04-10', 47, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(5, 11, '2023-04-19', 60, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(5, 12, '2023-04-11', 45, NULL, 1, NULL, SYSDATE(6), SYSDATE(6))
    ,(5, 13, '2023-04-12', 23, NULL, 1, NULL, SYSDATE(6), SYSDATE(6));


-- ==================================================================================
-- STORED PROCEDURES (Opdracht 03: Wijzigen leveranciergegevens en overzicht)
-- ==================================================================================

-- Step: 16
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


-- Step: 17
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


-- Step: 18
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
