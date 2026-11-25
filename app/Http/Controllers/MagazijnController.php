<?php

namespace App\Http\Controllers;

use App\Models\Magazijn;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\View\View;

// Controller voor magazijn, leveringen en allergenen
class MagazijnController extends Controller
{
    // Toon het magazijn overzicht gesorteerd op barcode
    public function index(): View
    {
        $magazijnProducten = Magazijn::with('product')
            ->join('Product', 'Magazijn.ProductId', '=', 'Product.Id')
            ->select('Magazijn.*')
            ->orderBy('Product.Barcode', 'asc')
            ->get();

        return view('magazijn.index', compact('magazijnProducten'));
    }

    // Toon leveringsinformatie van een product
    public function levering(int|string $productId): View
    {
        $product = Product::with(['magazijn', 'productPerLeverancier.leverancier'])->findOrFail($productId);
        $magazijn = $product->magazijn;

        // Check of het product op voorraad is
        $isOutOfStock = is_null($magazijn?->AantalAanwezig) || $magazijn?->AantalAanwezig === 0;

        // Haal leveringen op gesorteerd op leverdatum
        $leveringen = $product->productPerLeverancier()->orderBy('DatumLevering', 'asc')->get();

        // Leveranciergegevens en eerstvolgende leverdatum
        $leverancier = $leveringen->first()?->leverancier;
        $eerstVolgendeLevering = $leveringen->first(fn ($l) => ! is_null($l->DatumEerstVolgendeLevering))?->DatumEerstVolgendeLevering;
        $formattedNextDelivery = $eerstVolgendeLevering ? Carbon::parse($eerstVolgendeLevering)->format('d-m-Y') : null;

        return view('magazijn.levering', compact('product', 'leverancier', 'leveringen', 'isOutOfStock', 'formattedNextDelivery'));
    }

    // Toon allergenen van een product
    public function allergenen(int|string $productId): View
    {
        $product = Product::with(['allergenen' => function ($query) {
            $query->orderBy('Naam', 'asc');
        }])->findOrFail($productId);

        $hasNoAllergens = $product->allergenen->isEmpty();

        return view('magazijn.allergenen', compact('product', 'hasNoAllergens'));
    }
}
