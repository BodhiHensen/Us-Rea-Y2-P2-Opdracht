<?php

use App\Models\Contact;
use App\Models\Leverancier;
use App\Models\User;

// Feature tests voor Opdracht 03: User story 01 (Wijzigen leverancier)
beforeEach(function () {
    $this->seed();
    $this->user = User::factory()->create([
        'rolename' => 'manager',
    ]);
});

test('user story 1: supplier overview has pagination with max 4 records per page (Wireframe-02)', function () {
    $response = $this->actingAs($this->user)->get(route('wijzigen-leveranciers.index'));

    $response->assertStatus(200);
    $response->assertSee('Overzicht leveranciers');
    $response->assertSee('Venco');
    $response->assertSee('Bert van Linge');
    $response->assertSee('Astra Sweets');
    $response->assertSee('Haribo');
    $response->assertSee('Basset');

    // Page 1 has 4 records, 5th and 6th records should be on page 2
    $responsePage2 = $this->actingAs($this->user)->get(route('wijzigen-leveranciers.index', ['page' => 2]));
    $responsePage2->assertStatus(200);
    $responsePage2->assertSee('De Bron');
    $responsePage2->assertSee('Quality Street');
});

test('wireframe-03: displays supplier and contact details', function () {
    // Astra Sweets (Id: 2)
    $response = $this->actingAs($this->user)->get(route('wijzigen-leveranciers.show', 2));

    $response->assertStatus(200);
    $response->assertSee('Leverancier Details');
    $response->assertSee('Astra Sweets');
    $response->assertSee('Jasper del Monte');
    $response->assertSee('L1029284315');
    $response->assertSee('06-39398734');
    $response->assertSee('Den Dolderpad');
    $response->assertSee('2');
    $response->assertSee('1067RC');
    $response->assertSee('Utrecht');
    $response->assertSee('Wijzig');
    $response->assertSee('Terug');
    $response->assertSee('Home');
});

test('wireframe-04: edit form contains supplier and contact values', function () {
    // Astra Sweets (Id: 2)
    $response = $this->actingAs($this->user)->get(route('wijzigen-leveranciers.edit', 2));

    $response->assertStatus(200);
    $response->assertSee('Wijzig Leveranciergegevens');
    $response->assertSee('Astra Sweets');
    $response->assertSee('Jasper del Monte');
    $response->assertSee('L1029284315');
    $response->assertSee('06-39398734');
    $response->assertSee('Den Dolderpad');
    $response->assertSee('1067RC');
    $response->assertSee('Utrecht');
    $response->assertSee('Sla op');
});

test('user story 1 scenario 01: successful supplier and address update with 3-second redirect (Astra Sweets)', function () {
    // Astra Sweets initial values
    $leverancier = Leverancier::findOrFail(2);
    $contact = Contact::findOrFail($leverancier->ContactId);
    expect($leverancier->Mobiel)->toBe('06-39398734');
    expect($contact->Straat)->toBe('Den Dolderpad');

    // Submit update with new Mobiel and Straatnaam
    $response = $this->actingAs($this->user)->put(route('wijzigen-leveranciers.update', 2), [
        'Naam' => 'Astra Sweets',
        'ContactPersoon' => 'Jasper del Monte',
        'LeverancierNummer' => 'L1029284315',
        'Mobiel' => '06-39398825',
        'Straatnaam' => 'Den Dolderlaan',
        'Huisnummer' => 2,
        'Postcode' => '1067RC',
        'Stad' => 'Utrecht',
    ]);

    // Shows success message and 3 second redirect
    $response->assertStatus(200);
    $response->assertSee('De wijzigingen zijn doorgevoerd');
    $response->assertSee('3');
    $response->assertSee(route('wijzigen-leveranciers.show', 2));

    // Check database values updated
    $leverancier->refresh();
    $contact->refresh();
    expect($leverancier->Mobiel)->toBe('06-39398825');
    expect($contact->Straat)->toBe('Den Dolderlaan');
});

test('user story 1 scenario 02: technical error on update shows message and 3-second redirect (De Bron)', function () {
    // De Bron initial values
    $leverancier = Leverancier::findOrFail(5);
    $initialMobiel = $leverancier->Mobiel;

    // Submit update for De Bron
    $response = $this->actingAs($this->user)->put(route('wijzigen-leveranciers.update', 5), [
        'Naam' => 'De Bron',
        'ContactPersoon' => 'Remco Veenstra',
        'LeverancierNummer' => 'L1023857736',
        'Mobiel' => '06-39398825',
        'Straatnaam' => 'Leon van Bonstraat',
        'Huisnummer' => 213,
        'Postcode' => '145XC',
        'Stad' => 'Lunteren',
    ]);

    // Shows error message and 3 second redirect
    $response->assertStatus(200);
    $response->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
    $response->assertSee('3');
    $response->assertSee(route('wijzigen-leveranciers.show', 5));

    // Value should not have been updated
    $leverancier->refresh();
    expect($leverancier->Mobiel)->toBe($initialMobiel);
});
