<?php

use App\Services\LeverancierService;
use Tests\TestCase;

uses(TestCase::class);

// Unit-tests voor LeverancierService class methods (Opdracht 03 Vereiste 5)
describe('LeverancierService unit tests', function () {
    test('isValidDutchPostcode correctly validates Dutch zip codes', function () {
        $service = new LeverancierService;

        // Geldige Nederlandse postcodes
        expect($service->isValidDutchPostcode('1067RC'))->toBeTrue();
        expect($service->isValidDutchPostcode('1045 CB'))->toBeTrue();
        expect($service->isValidDutchPostcode('2034ap'))->toBeTrue();
        expect($service->isValidDutchPostcode('1236 OP'))->toBeTrue();

        // Ongeldige postcodes
        expect($service->isValidDutchPostcode('0123AB'))->toBeFalse(); // Begint met 0
        expect($service->isValidDutchPostcode('145XC'))->toBeFalse();  // Maar 3 cijfers
        expect($service->isValidDutchPostcode('12345'))->toBeFalse();  // Geen letters
        expect($service->isValidDutchPostcode('ABCD12'))->toBeFalse(); // Verkeerde volgorde
    });

    test('formatDutchPhoneNumber correctly formats mobile numbers', function () {
        $service = new LeverancierService;

        // 06 nummers normaliseren
        expect($service->formatDutchPhoneNumber('0639398825'))->toBe('06-39398825');
        expect($service->formatDutchPhoneNumber('06-39398825'))->toBe('06-39398825');
        expect($service->formatDutchPhoneNumber('+31639398825'))->toBe('06-39398825');
        expect($service->formatDutchPhoneNumber('06 39 39 88 25'))->toBe('06-39398825');

        // Overige nummers
        expect($service->formatDutchPhoneNumber('0201234567'))->toBe('0201234567');
    });
});
