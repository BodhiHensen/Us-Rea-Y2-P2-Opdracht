<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Vult de Contact tabel met testdata (Opdracht 03)
class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacten = [
            ['Id' => 1, 'Straat' => 'Van Gilslaan', 'Huisnummer' => 34, 'Postcode' => '1045CB', 'Stad' => 'Hilvarenbeek'],
            ['Id' => 2, 'Straat' => 'Den Dolderpad', 'Huisnummer' => 2, 'Postcode' => '1067RC', 'Stad' => 'Utrecht'],
            ['Id' => 3, 'Straat' => 'Fredo Raalteweg', 'Huisnummer' => 257, 'Postcode' => '1236OP', 'Stad' => 'Nijmegen'],
            ['Id' => 4, 'Straat' => 'Bertrand Russellhof', 'Huisnummer' => 21, 'Postcode' => '2034AP', 'Stad' => 'Den Haag'],
            ['Id' => 5, 'Straat' => 'Leon van Bonstraat', 'Huisnummer' => 213, 'Postcode' => '145XC', 'Stad' => 'Lunteren'],
            ['Id' => 6, 'Straat' => 'Bea van Lingenlaan', 'Huisnummer' => 234, 'Postcode' => '2197FG', 'Stad' => 'Sint Pancras'],
        ];

        foreach ($contacten as $contact) {
            DB::table('Contact')->updateOrInsert(
                ['Id' => $contact['Id']],
                [
                    'Straat' => $contact['Straat'],
                    'Huisnummer' => $contact['Huisnummer'],
                    'Postcode' => $contact['Postcode'],
                    'Stad' => $contact['Stad'],
                    'IsActief' => 1,
                    'Opmerkingen' => null,
                    'DatumAangemaakt' => now(),
                    'DatumGewijzigd' => now(),
                ]
            );
        }
    }
}
