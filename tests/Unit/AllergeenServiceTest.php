<?php

use App\Services\AllergeenService;
use Illuminate\Support\Collection;
use Tests\TestCase;

uses(TestCase::class);

// Unit-tests voor AllergeenService class methods (Opdracht 04 Vereiste 5)
describe('AllergeenService unit tests', function () {
    test('hasContactDetails returns true when ContactId and Stad are present and false otherwise', function () {
        $service = new AllergeenService;

        $withContact = (object) [
            'LeverancierId' => 5,
            'NaamLeverancier' => 'De Bron',
            'ContactId' => 5,
            'Stad' => 'Lunteren',
        ];

        $withoutContact = (object) [
            'LeverancierId' => 7,
            'NaamLeverancier' => 'Hom Ken Food',
            'ContactId' => null,
            'Stad' => null,
        ];

        expect($service->hasContactDetails($withContact))->toBeTrue();
        expect($service->hasContactDetails($withoutContact))->toBeFalse();
        expect($service->hasContactDetails(null))->toBeFalse();
    });

    test('formatAllergeenFilterLabel returns the allergen name or default label', function () {
        $service = new AllergeenService;

        $allergenen = new Collection([
            (object) ['Id' => 1, 'Naam' => 'Gluten'],
            (object) ['Id' => 4, 'Naam' => 'Lactose'],
            (object) ['Id' => 5, 'Naam' => 'Soja'],
        ]);

        expect($service->formatAllergeenFilterLabel(4, $allergenen))->toBe('Lactose');
        expect($service->formatAllergeenFilterLabel(5, $allergenen))->toBe('Soja');
        expect($service->formatAllergeenFilterLabel(null, $allergenen))->toBe('Alle allergenen');
        expect($service->formatAllergeenFilterLabel(999, $allergenen))->toBe('Alle allergenen');
    });
});
