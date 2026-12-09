<?php

use App\Models\User;

// Feature tests voor Opdracht 04: User story 01 (Overzicht Allergenen)
beforeEach(function () {
    $this->seed();
    $this->user = User::factory()->create([
        'rolename' => 'manager',
    ]);
});

test('user story 1: overview displays products with allergens sorted A-Z and paginated max 4 per page (Wireframe-02)', function () {
    $response = $this->actingAs($this->user)->get(route('overzicht-allergenen.index'));

    $response->assertStatus(200);
    $response->assertSee('Overzicht Allergenen');
    $response->assertSee('Drop ninja');
    $response->assertSee('Honingdrop');
    $response->assertSee('Kruis Drop');
    $response->assertSee('Mintnopjes');

    // Page 2 should show next records
    $responsePage2 = $this->actingAs($this->user)->get(route('overzicht-allergenen.index', ['page' => 2]));
    $responsePage2->assertStatus(200);
    $responsePage2->assertSee('Turtles');
});

test('user story 1 scenario 01: filtering by Lactose shows only products containing Lactose', function () {
    // Lactose has Id = 4
    $response = $this->actingAs($this->user)->get(route('overzicht-allergenen.index', ['allergeen_id' => 4]));

    $response->assertStatus(200);
    $response->assertSee('Honingdrop');
    $response->assertSee('Kruis Drop');
    $response->assertSee('Zoute Ruitjes');
    $response->assertSee('Lactose');
    $response->assertDontSee('Mintnopjes');
});

test('user story 1 scenario 02: clicking info icon on Kruis Drop shows supplier contact and address details (Wireframe-03)', function () {
    // Kruis Drop has ProductId = 12, supplied by De Bron (Id = 5)
    $response = $this->actingAs($this->user)->get(route('overzicht-allergenen.leverancier', 12));

    $response->assertStatus(200);
    $response->assertSee('Overzicht Leverancier gegevens');
    $response->assertSee('De Bron');
    $response->assertSee('Remco Veenstra');
    $response->assertSee('06-34291234');
    $response->assertSee('Lunteren');
    $response->assertSee('Leon van Bonstraat');
    $response->assertSee('213');
    $response->assertDontSee('Er zijn geen adresgegevens bekent');
});

test('user story 1 scenario 03: clicking info icon on Drop ninjas shows supplier without address message (Wireframe-04)', function () {
    // Drop ninja's has ProductId = 14, supplied by Hom Ken Food (Id = 7, ContactId = null)
    $response = $this->actingAs($this->user)->get(route('overzicht-allergenen.leverancier', 14));

    $response->assertStatus(200);
    $response->assertSee('Overzicht Leverancier gegevens');
    $response->assertSee('Hom Ken Food');
    $response->assertSee('Hom Ken');
    $response->assertSee('06-23458477');
    $response->assertSee('Er zijn geen adresgegevens bekent');
});
