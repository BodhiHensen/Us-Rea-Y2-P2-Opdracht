<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoredProcedureSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzichtPaginated');
        DB::unprepared('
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
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetLeverancierDetailsById');
        DB::unprepared('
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
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_UpdateLeverancierEnContact');
        DB::unprepared('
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

                SELECT ContactId INTO v_ContactId
                FROM Leverancier
                WHERE Id = p_LeverancierId;

                UPDATE Leverancier
                SET 
                    Naam = p_Naam,
                    ContactPersoon = p_ContactPersoon,
                    LeverancierNummer = p_LeverancierNummer,
                    Mobiel = p_Mobiel,
                    DatumGewijzigd = SYSDATE(6)
                WHERE Id = p_LeverancierId;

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
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetAllergenenOverzichtPaginated');
        DB::unprepared('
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
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetLeverancierGegevensByProductId');
        DB::unprepared('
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
            END
        ');
    }
}
