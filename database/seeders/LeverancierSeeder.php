<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Vult de Leverancier tabel (inclusief Quality Street en ContactId voor Opdracht 03)
class LeverancierSeeder extends Seeder
{
    public function run(): void
    {
        $leveranciers = [
            ['Id' => 1, 'Naam' => 'Venco', 'ContactPersoon' => 'Bert van Linge', 'LeverancierNummer' => 'L1029384719', 'Mobiel' => '06-28493827', 'ContactId' => 1],
            ['Id' => 2, 'Naam' => 'Astra Sweets', 'ContactPersoon' => 'Jasper del Monte', 'LeverancierNummer' => 'L1029284315', 'Mobiel' => '06-39398734', 'ContactId' => 2],
            ['Id' => 3, 'Naam' => 'Haribo', 'ContactPersoon' => 'Sven Stalman', 'LeverancierNummer' => 'L1029324748', 'Mobiel' => '06-24383291', 'ContactId' => 3],
            ['Id' => 4, 'Naam' => 'Basset', 'ContactPersoon' => 'Joyce Stelterberg', 'LeverancierNummer' => 'L1023845773', 'Mobiel' => '06-48293823', 'ContactId' => 4],
            ['Id' => 5, 'Naam' => 'De Bron', 'ContactPersoon' => 'Remco Veenstra', 'LeverancierNummer' => 'L1023857736', 'Mobiel' => '06-34291234', 'ContactId' => 5],
            ['Id' => 6, 'Naam' => 'Quality Street', 'ContactPersoon' => 'Johan Nooij', 'LeverancierNummer' => 'L1029234586', 'Mobiel' => '06-23458456', 'ContactId' => 6],
            ['Id' => 7, 'Naam' => 'Hom Ken Food', 'ContactPersoon' => 'Hom Ken', 'LeverancierNummer' => 'L1029234599', 'Mobiel' => '06-23458477', 'ContactId' => null],
        ];

        foreach ($leveranciers as $leverancier) {
            DB::table('Leverancier')->updateOrInsert(
                ['Id' => $leverancier['Id']],
                [
                    'Naam' => $leverancier['Naam'],
                    'ContactPersoon' => $leverancier['ContactPersoon'],
                    'LeverancierNummer' => $leverancier['LeverancierNummer'],
                    'Mobiel' => $leverancier['Mobiel'],
                    'ContactId' => $leverancier['ContactId'],
                    'IsActief' => 1,
                    'Opmerkingen' => null,
                    'DatumAangemaakt' => now(),
                    'DatumGewijzigd' => now(),
                ]
            );
        }
    }
}
