<?php

namespace App\Services;

use App\Models\Allergeen;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PDO;

// Service klasse voor Overzicht Allergenen met Stored Procedures en PDO (Opdracht 04)
class AllergeenService
{
    protected ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    protected function getPdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = DB::connection()->getPdo();
        }

        return $this->pdo;
    }

    /**
     * Haalt alle allergenen op voor de keuzelijst
     */
    public function getAllAllergenen(): Collection
    {
        return Allergeen::orderBy('Naam', 'asc')->get();
    }

    /**
     * Haalt producten met allergenen op met server-side pagination (max 4 per pagina),
     * gesorteerd A-Z op naam product en optioneel gefilterd op allergeenId
     */
    public function getAllergenenOverzichtPaginated(?int $allergeenId = null, int $page = 1, int $perPage = 4): LengthAwarePaginator
    {
        $offset = ($page - 1) * $perPage;
        $filterId = $allergeenId ?? 0;
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            try {
                $stmt = $this->getPdo()->prepare('CALL sp_GetAllergenenOverzichtPaginated(?, ?, ?)');
                $stmt->bindValue(1, $filterId, PDO::PARAM_INT);
                $stmt->bindValue(2, $perPage, PDO::PARAM_INT);
                $stmt->bindValue(3, $offset, PDO::PARAM_INT);
                $stmt->execute();
                $items = $stmt->fetchAll(PDO::FETCH_OBJ);
                $stmt->closeCursor();

                $totalQuery = DB::table('ProductPerAllergeen as ppa')
                    ->join('Product as p', 'ppa.ProductId', '=', 'p.Id')
                    ->join('Allergeen as a', 'ppa.AllergeenId', '=', 'a.Id');

                if ($filterId > 0) {
                    $totalQuery->where('a.Id', $filterId);
                }

                $total = (int) $totalQuery->count();

                return new LengthAwarePaginator(
                    $items,
                    $total,
                    $perPage,
                    $page,
                    ['path' => request()->url(), 'query' => request()->query()]
                );
            } catch (\Throwable $e) {
                // Fallback naar QueryBuilder
            }
        }

        $query = DB::table('ProductPerAllergeen as ppa')
            ->join('Product as p', 'ppa.ProductId', '=', 'p.Id')
            ->join('Allergeen as a', 'ppa.AllergeenId', '=', 'a.Id')
            ->leftJoin('Magazijn as m', 'p.Id', '=', 'm.ProductId')
            ->select(
                'p.Id as ProductId',
                'p.Naam as NaamProduct',
                'a.Naam as NaamAllergeen',
                'a.Omschrijving',
                'm.AantalAanwezig'
            )
            ->orderBy('p.Naam', 'asc')
            ->orderBy('a.Naam', 'asc');

        if ($filterId > 0) {
            $query->where('a.Id', $filterId);
        }

        return $query->paginate($perPage, ['*'], 'page', $page)->appends(request()->query());
    }

    /**
     * Haalt leverancier gegevens op voor een product via Stored Procedure / PDO
     */
    public function getLeverancierGegevensByProductId(int $productId): ?object
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            try {
                $stmt = $this->getPdo()->prepare('CALL sp_GetLeverancierGegevensByProductId(?)');
                $stmt->bindValue(1, $productId, PDO::PARAM_INT);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_OBJ);
                $stmt->closeCursor();

                if ($result) {
                    return $result;
                }
            } catch (\Throwable $e) {
                // Fallback naar QueryBuilder
            }
        }

        return DB::table('ProductPerLeverancier as ppl')
            ->join('Leverancier as l', 'ppl.LeverancierId', '=', 'l.Id')
            ->leftJoin('Contact as c', 'l.ContactId', '=', 'c.Id')
            ->where('ppl.ProductId', $productId)
            ->select(
                'l.Id as LeverancierId',
                'l.Naam as NaamLeverancier',
                'l.ContactPersoon',
                'l.Mobiel',
                'l.ContactId',
                'c.Stad',
                'c.Straat',
                'c.Huisnummer'
            )
            ->first();
    }

    /**
     * Controleert of de leverancier adresgegevens heeft (Scenario 02 vs Scenario 03)
     */
    public function hasContactDetails(?object $leverancier): bool
    {
        if ($leverancier === null) {
            return false;
        }

        return ! empty($leverancier->ContactId) && ! empty($leverancier->Stad);
    }

    /**
     * Geeft een leesbaar label terug voor het geselecteerde allergeenfilter
     */
    public function formatAllergeenFilterLabel(?int $allergeenId, Collection $allergenen): string
    {
        if (! $allergeenId) {
            return 'Alle allergenen';
        }

        $found = $allergenen->firstWhere('Id', $allergeenId);

        return $found ? $found->Naam : 'Alle allergenen';
    }
}
