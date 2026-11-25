<?php

namespace App\Http\Controllers;

use App\Services\LeverancierService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller voor Wijzigen Leveranciers (Opdracht 03)
class WijzigenLeverancierController extends Controller
{
    public function __construct(
        protected LeverancierService $leverancierService
    ) {}

    // Wireframe-02: Overzicht leveranciers met server-side pagination (max 4 per pagina)
    public function index(Request $request): View
    {
        $page = (int) $request->get('page', 1);
        $leveranciers = $this->leverancierService->getLeveranciersPaginated($page, 4);

        return view('wijzigen-leverancier.index', compact('leveranciers'));
    }

    // Wireframe-03: Leverancier Details tonen
    public function show(int $id): View
    {
        $leverancier = $this->leverancierService->getLeverancierDetails($id);

        if (! $leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        return view('wijzigen-leverancier.show', compact('leverancier'));
    }

    // Wireframe-04: Wijzig Leveranciergegevens formulier
    public function edit(int $id): View
    {
        $leverancier = $this->leverancierService->getLeverancierDetails($id);

        if (! $leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        return view('wijzigen-leverancier.edit', compact('leverancier'));
    }

    // Wijzigingen opslaan (Scenario 01 & Scenario 02)
    public function update(Request $request, int $id): View
    {
        $validated = $request->validate([
            'Naam' => ['required', 'string', 'max:50'],
            'ContactPersoon' => ['required', 'string', 'max:50'],
            'LeverancierNummer' => ['required', 'string', 'max:20'],
            'Mobiel' => ['required', 'string', 'max:15'],
            'Straatnaam' => ['required', 'string', 'max:60'],
            'Huisnummer' => ['required', 'integer', 'min:1'],
            'Postcode' => ['required', 'string', 'max:10'],
            'Stad' => ['required', 'string', 'max:60'],
        ]);

        try {
            $this->leverancierService->updateLeverancierDetails($id, $validated);

            // Scenario 01: Succesmelding + 3 seconden redirect naar Leverancier Details
            return view('wijzigen-leverancier.feedback', [
                'leverancierId' => $id,
                'isSuccess' => true,
                'message' => 'De wijzigingen zijn doorgevoerd',
                'targetUrl' => route('wijzigen-leveranciers.show', $id),
            ]);
        } catch (\Throwable $e) {
            // Scenario 02: Storing melding + 3 seconden redirect naar Leverancier Details
            return view('wijzigen-leverancier.feedback', [
                'leverancierId' => $id,
                'isSuccess' => false,
                'message' => 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens',
                'targetUrl' => route('wijzigen-leveranciers.show', $id),
            ]);
        }
    }
}
