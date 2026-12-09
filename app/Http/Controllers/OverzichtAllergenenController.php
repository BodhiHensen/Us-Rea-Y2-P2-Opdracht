<?php

namespace App\Http\Controllers;

use App\Services\AllergeenService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller voor Overzicht Allergenen (Opdracht 04)
class OverzichtAllergenenController extends Controller
{
    public function __construct(
        protected AllergeenService $allergeenService
    ) {}

    // Wireframe-02: Overzicht Allergenen met keuzelijst, Maak selectie en server-side pagination (max 4 per pagina)
    public function index(Request $request): View
    {
        $selectedAllergeenId = $request->filled('allergeen_id') ? (int) $request->input('allergeen_id') : null;
        $page = (int) $request->get('page', 1);

        $allergenen = $this->allergeenService->getAllAllergenen();
        $producten = $this->allergeenService->getAllergenenOverzichtPaginated($selectedAllergeenId, $page, 4);

        return view('overzicht-allergenen.index', compact('allergenen', 'producten', 'selectedAllergeenId'));
    }

    // Wireframe-03 / Wireframe-04: Overzicht leverancier gegevens van een product
    public function leverancier(int $productId): View
    {
        $leverancier = $this->allergeenService->getLeverancierGegevensByProductId($productId);

        if (! $leverancier) {
            abort(404, 'Leverancier gegevens niet gevonden voor dit product.');
        }

        $hasContactDetails = $this->allergeenService->hasContactDetails($leverancier);

        return view('overzicht-allergenen.leverancier', compact('leverancier', 'hasContactDetails'));
    }
}
